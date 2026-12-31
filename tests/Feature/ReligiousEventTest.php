<?php

namespace Tests\Feature;

use App\Models\ReligiousEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReligiousEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_melakukan_crud_agenda_kajian(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'title' => 'Kajian Rutin Akhlak Mahasiswa',
            'speaker' => 'Ust. Ahmad Fauzi',
            'event_date' => '2027-02-10 08:30:00',
            'location' => 'Masjid Agung Al-Madani',
            'description' => 'Pembahasan adab mahasiswa dalam menuntut ilmu di perguruan tinggi Islam.',
            'category' => 'Kajian Rutin',
            'status' => 'akan_datang',
        ];

        $this->actingAs($admin)
            ->post(route('admin.events.store'), $payload)
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('religious_events', [
            'title' => $payload['title'],
            'slug' => 'kajian-rutin-akhlak-mahasiswa',
            'speaker' => $payload['speaker'],
            'status' => 'akan_datang',
        ]);

        $event = ReligiousEvent::firstWhere('slug', 'kajian-rutin-akhlak-mahasiswa');

        $this->get('/agenda-kajian/'.$event->slug)
            ->assertOk()
            ->assertSee('Kajian Rutin Akhlak Mahasiswa')
            ->assertSee('Ust. Ahmad Fauzi');

        $this->actingAs($admin)
            ->get(route('admin.events.edit', $event))
            ->assertOk()
            ->assertSee('Kajian Rutin Akhlak Mahasiswa');

        $this->actingAs($admin)
            ->put(route('admin.events.update', $event), [
                ...$payload,
                'title' => 'Kajian Rutin Akhlak & Adab Mahasiswa',
                'status' => 'selesai',
            ])
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('religious_events', [
            'id' => $event->id,
            'title' => 'Kajian Rutin Akhlak & Adab Mahasiswa',
            'slug' => 'kajian-rutin-akhlak-adab-mahasiswa',
            'status' => 'selesai',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.events.destroy', $event))
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseMissing('religious_events', ['id' => $event->id]);
        $this->get('/agenda-kajian/kajian-rutin-akhlak-adab-mahasiswa')->assertNotFound();
    }

    public function test_slug_agenda_kajian_otomatis_unik_untuk_judul_sama(): void
    {
        $admin = User::factory()->admin()->create();
        $payload = [
            'title' => 'Majelis Dhuha Berkah',
            'speaker' => 'Ust. Ridwan',
            'event_date' => '2027-03-01 07:00:00',
            'location' => 'Pelataran Masjid',
            'description' => 'Majelis dhuha mingguan bersama civitas akademika.',
            'category' => 'Majelis Dhuha',
            'status' => 'akan_datang',
        ];

        $this->actingAs($admin)->post(route('admin.events.store'), $payload)->assertRedirect();
        $this->actingAs($admin)->post(route('admin.events.store'), $payload)->assertRedirect();

        $this->assertDatabaseHas('religious_events', ['slug' => 'majelis-dhuha-berkah']);
        $this->assertDatabaseHas('religious_events', ['slug' => 'majelis-dhuha-berkah-2']);
    }

    public function test_pencarian_agenda_kajian_publik_dan_admin_tidak_peka_huruf_besar_kecil(): void
    {
        $admin = User::factory()->admin()->create();

        ReligiousEvent::create([
            'title' => 'Fiqih Muamalah Kontemporer',
            'speaker' => 'Prof. Dr. KH. Ahmad Fauzi, M.Ag.',
            'event_date' => '2027-04-01 08:30:00',
            'location' => 'Masjid Agung Al-Madani',
            'description' => 'Kajian hukum transaksi modern.',
            'category' => 'Fiqih Muamalah',
            'status' => 'akan_datang',
        ]);

        ReligiousEvent::create([
            'title' => 'Tasawuf & Tazkiyatun Nafs',
            'speaker' => 'Nyai Hj. Siti Aminah, M.A.',
            'event_date' => '2027-04-02 19:30:00',
            'location' => 'Aula Fakultas Ushuluddin',
            'description' => 'Majelis penyucian hati.',
            'category' => 'Tasawuf & Akhlak',
            'status' => 'akan_datang',
        ]);

        $this->get('/agenda-kajian?q=ahmad+fauzi')
            ->assertOk()
            ->assertSee('Fiqih Muamalah Kontemporer')
            ->assertDontSee('Tasawuf &amp; Tazkiyatun Nafs', false);

        $this->actingAs($admin)
            ->get(route('admin.events.index', ['q' => 'fiqih']))
            ->assertOk()
            ->assertSee('Fiqih Muamalah Kontemporer')
            ->assertDontSee('Tasawuf &amp; Tazkiyatun Nafs', false);
    }

    public function test_admin_dapat_mengunggah_dan_menghapus_gambar_agenda_kajian(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.events.store'), [
                'title' => 'Tabligh Akbar Ramadhan',
                'speaker' => 'Prof. Dr. KH. Ahmad Fauzi, M.Ag.',
                'event_date' => '2027-05-01 08:30:00',
                'location' => 'Masjid Agung Al-Madani',
                'image' => UploadedFile::fake()->image('poster-kajian.jpg'),
                'description' => 'Tabligh akbar menyambut bulan suci Ramadhan bersama seluruh civitas akademika.',
                'category' => 'Tabligh Akbar',
                'status' => 'akan_datang',
            ])
            ->assertRedirect(route('admin.events.index'));

        $event = ReligiousEvent::firstWhere('slug', 'tabligh-akbar-ramadhan');

        $this->assertNotNull($event);
        $this->assertNotNull($event->image);
        Storage::disk('public')->assertExists($event->image);

        $this->get('/agenda-kajian/'.$event->slug)
            ->assertOk()
            ->assertSee($event->image);

        $this->actingAs($admin)
            ->delete(route('admin.events.destroy', $event))
            ->assertRedirect(route('admin.events.index'));

        Storage::disk('public')->assertMissing($event->image);
    }
}
