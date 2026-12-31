<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use App\Models\ReligiousEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementAndPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_dapat_mengelola_pengumuman_dan_status_aktifnya(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.announcements.store'), [
                'title' => 'Jadwal Ujian Akhir Semester',
                'content' => "Ujian dilaksanakan pada 4–16 Januari 2027.\n\nMahasiswa wajib memeriksa jadwal masing-masing.",
                'is_active' => true,
            ])
            ->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::firstWhere('slug', 'jadwal-ujian-akhir-semester');
        $this->assertNotNull($announcement);

        $this->get('/pengumuman/jadwal-ujian-akhir-semester')->assertOk()->assertSee('Jadwal Ujian Akhir Semester');

        $this->actingAs($editor)
            ->put(route('admin.announcements.update', $announcement), [
                'title' => 'Jadwal Ujian Akhir Semester (Diperbarui)',
                'content' => 'Jadwal ujian diperbarui menjadi 6–18 Januari 2027.',
                'is_active' => false,
            ])
            ->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'slug' => 'jadwal-ujian-akhir-semester-diperbarui',
            'is_active' => false,
        ]);

        $this->get('/pengumuman')->assertOk()->assertDontSee('Jadwal Ujian Akhir Semester (Diperbarui)');
    }

    public function test_paginasi_berjalan_pada_controller_publik_dan_admin(): void
    {
        $admin = User::factory()->admin()->create();
        News::factory(12)->create();
        ReligiousEvent::factory(12)->create();
        Announcement::factory(12)->create();

        $this->get('/berita')->assertOk()->assertSee('Menampilkan 1–6 dari 12 entri');
        $this->get('/berita?page=2')->assertOk()->assertSee('Menampilkan 7–12 dari 12 entri');
        $this->get('/agenda-kajian')->assertOk()->assertSee('Menampilkan 1–6 dari 12 entri');
        $this->get('/pengumuman')->assertOk()->assertSee('Menampilkan 1–6 dari 12 entri');

        $this->actingAs($admin)->get(route('admin.news.index'))->assertOk()->assertSee('Menampilkan 1–10 dari 12 entri');
        $this->actingAs($admin)->get(route('admin.news.index', ['page' => 2]))->assertOk()->assertSee('Menampilkan 11–12 dari 12 entri');
        $this->actingAs($admin)->get(route('admin.events.index'))->assertOk()->assertSee('Menampilkan 1–10 dari 12 entri');
    }

    public function test_beranda_menggunakan_data_database_yang_telah_di_seed(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('Wisuda Angkatan XXIV')
            ->assertSee('Seleksi Beasiswa Tahfidz')
            ->assertSee('Agenda Kajian Keagamaan')
            ->assertSee('Tadabbur Surah Al-Hujurat');

        $this->get('/berita/wisuda-angkatan-xxiv-kukuhkan-1240-sarjana-berprestasi')
            ->assertOk()
            ->assertSee('Administrator UIM');

        $this->get('/pengumuman/seleksi-beasiswa-tahfidz-30-juz-semester-genap-2026-2027')
            ->assertOk()
            ->assertSee('10 Januari 2027');
    }

    public function test_filter_agenda_kajian_publik_menggunakan_data_database(): void
    {
        ReligiousEvent::factory()->create([
            'title' => 'Tabligh Akbar Khusus Mahasiswa',
            'speaker' => 'KH. Abdul Karim',
            'category' => 'Tabligh Akbar',
            'status' => 'akan_datang',
        ]);
        ReligiousEvent::factory()->create([
            'title' => 'Majelis Dhuha Pagi',
            'speaker' => 'Ust. Ridwan',
            'category' => 'Majelis Dhuha',
            'status' => 'berlangsung',
        ]);

        $this->get('/agenda-kajian?kategori=tabligh-akbar')
            ->assertOk()
            ->assertSee('Tabligh Akbar Khusus Mahasiswa')
            ->assertDontSee('Majelis Dhuha Pagi');

        $this->get('/agenda-kajian?status=berlangsung')
            ->assertOk()
            ->assertSee('Majelis Dhuha Pagi')
            ->assertDontSee('Tabligh Akbar Khusus Mahasiswa');

        $this->get('/agenda-kajian?q=Abdul%20Karim')
            ->assertOk()
            ->assertSee('Tabligh Akbar Khusus Mahasiswa')
            ->assertDontSee('Majelis Dhuha Pagi');
    }

    public function test_editor_dapat_mengunggah_dan_menghapus_gambar_pengumuman(): void
    {
        Storage::fake('public');

        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.announcements.store'), [
                'title' => 'Pengumuman Beasiswa Tahfidz',
                'content' => 'Pendaftaran beasiswa dibuka mulai 10 Januari 2027 untuk seluruh mahasiswa.',
                'image' => UploadedFile::fake()->image('pengumuman.jpg'),
                'is_active' => true,
            ])
            ->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::firstWhere('slug', 'pengumuman-beasiswa-tahfidz');

        $this->assertNotNull($announcement);
        $this->assertNotNull($announcement->image);
        Storage::disk('public')->assertExists($announcement->image);

        $this->get('/pengumuman/'.$announcement->slug)
            ->assertOk()
            ->assertSee($announcement->image);

        $this->actingAs($editor)
            ->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'));

        Storage::disk('public')->assertMissing($announcement->image);
    }
}
