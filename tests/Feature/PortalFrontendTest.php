<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortalFrontendTest extends TestCase
{
    public function test_beranda_menampilkan_hero_sambutan_berita_dan_agenda_kajian(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Universitas Islam Madani')
            ->assertSee('Amanat Rektor')
            ->assertSee('Berita &amp; Pengumuman Terkini', false)
            ->assertSee('Agenda Kajian Keagamaan')
            ->assertSee('Akan Datang')
            ->assertSee('Login Admin');
    }

    public function test_halaman_berita_mendukung_slug_dan_paginasi(): void
    {
        $this->get('/berita')->assertOk()->assertSee('Wisuda Angkatan XXIV');

        $this->get('/berita?page=2')->assertOk()->assertSee('Menampilkan 7–8 dari 8 entri');

        $this->get('/berita/wisuda-angkatan-xxiv-kukuhkan-1240-sarjana-berprestasi')
            ->assertOk()
            ->assertSee('Wisuda Angkatan XXIV Kukuhkan 1.240 Sarjana Berprestasi');

        $this->get('/berita/slug-tidak-tersedia')->assertNotFound();
    }

    public function test_halaman_pengumuman_mendukung_slug(): void
    {
        $this->get('/pengumuman')->assertOk()->assertSee('Seleksi Beasiswa Tahfidz');

        $this->get('/pengumuman/seleksi-beasiswa-tahfidz-30-juz-semester-genap-2026-2027')
            ->assertOk()
            ->assertSee('Pendaftaran daring dibuka hingga 10 Januari 2027');
    }

    public function test_agenda_kajian_dapat_difilter_kategori_status_dan_narasumber(): void
    {
        $this->get('/agenda-kajian?kategori=tabligh-akbar')
            ->assertOk()
            ->assertSee('Tabligh Akbar: Peran Ulama')
            ->assertDontSee('Tadabbur Surah Al-Hujurat');

        $this->get('/agenda-kajian?status=berlangsung')
            ->assertOk()
            ->assertSee('Majelis Dhuha: Berkah Rezeki')
            ->assertDontSee('Muhasabah Akhir Tahun');

        $this->get('/agenda-kajian?q=Ridwan')
            ->assertOk()
            ->assertSee('Ekonomi Syariah &amp; Akad Digital Kontemporer', false)
            ->assertDontSee('Muhasabah Akhir Tahun');
    }

    public function test_profil_menampilkan_visi_program_studi_dan_fasilitas(): void
    {
        $this->get('/profil')
            ->assertOk()
            ->assertSee('Visi &amp; Misi Keagamaan', false)
            ->assertSee('S1 Ilmu Al-Qur’an dan Tafsir')
            ->assertSee('Masjid Agung Al-Madani');
    }

    public function test_halaman_login_dapat_diakses(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk Portal Akademik');
    }
}
