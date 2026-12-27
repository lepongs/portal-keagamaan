<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Data tampilan publik sementara untuk frontend portal.
 * Satu titik data ini dapat diganti dengan Eloquent (News, Announcements,
 * ReligiousEvents) setelah modul backend diaktifkan.
 */
class PortalData
{
    public static function site(): array
    {
        return [
            'name' => 'Universitas Islam Madani',
            'short_name' => 'UI Madani',
            'tagline' => 'Berilmu, Berakhlak, Berkemajuan',
            'address' => 'Jl. Cendekia Madani No. 99, Sleman, D.I. Yogyakarta 55281',
            'phone' => '(0274) 550-1299',
            'email' => 'humas@uimadani.ac.id',
        ];
    }

    public static function heroSlides(): array
    {
        return [
            [
                'image' => asset('images/hero_campus_1.jpg'),
                'alt' => 'Suasana pelataran kampus Universitas Islam Madani di pagi hari',
                'title' => 'Memadukan Kedalaman Tradisi Islam & Inovasi Sains Modern',
                'description' => 'Pusat keunggulan pendidikan tinggi keagamaan yang melahirkan cendekiawan berintegritas moral dan berdaya saing global.',
            ],
            [
                'image' => asset('images/hero_campus_2.jpg'),
                'alt' => 'Kegiatan diskusi ilmiah mahasiswa di perpustakaan Universitas Islam Madani',
                'title' => 'Ekosistem Riset Kolaboratif & Kajian Turats Nusantara',
                'description' => 'Didukung fasilitas perpustakaan digital modern dan bimbingan ulama serta akademisi terkemuka.',
            ],
        ];
    }

    public static function rector(): array
    {
        return [
            'name' => 'Prof. Dr. KH. Ahmad Fauzi, M.Ag.',
            'short_name' => 'Prof. Dr. KH. Ahmad Fauzi',
            'title' => 'Rektor Universitas Islam Madani',
            'portrait' => asset('images/rector_portrait.jpg'),
            'quote' => 'Ilmu pengetahuan yang sejati adalah cahaya yang menuntun akal menuju kebenaran dan melembutkan hati dalam pengabdian kepada umat.',
            'bio' => 'Berdiri sejak 1998, UIM memadukan khazanah turats klasik dengan riset sains modern dalam ekosistem akademik yang religius.',
        ];
    }

    public static function stats(): array
    {
        return [
            ['value' => '8', 'label' => 'Fakultas'],
            ['value' => '12.4K', 'label' => 'Mahasiswa'],
            ['value' => 'Unggul', 'label' => 'BAN-PT'],
        ];
    }

    public static function news(): Collection
    {
        return collect([
            [
                'id' => 1,
                'slug' => 'wisuda-angkatan-xxiv-kukuhkan-1240-sarjana-berprestasi',
                'title' => 'Wisuda Angkatan XXIV Kukuhkan 1.240 Sarjana Berprestasi',
                'excerpt' => 'Sebanyak 312 wisudawan meraih predikat cumlaude dan siap mengabdi di berbagai sektor keumatan.',
                'content' => 'Universitas Islam Madani menyelenggarakan Upacara Wisuda Angkatan XXIV di Aula Utama Kampus dengan mengukuhkan 1.240 sarjana dan pascasarjana. Rektor UIM, Prof. Dr. KH. Ahmad Fauzi, M.Ag., menegaskan bahwa keilmuan yang diperoleh harus diamalkan untuk kemaslahatan umat dan bangsa. Sebanyak 312 wisudawan meraih predikat cumlaude, sementara 48 wisudawan menerima penghargaan alumnus teladan bidang riset dan pengabdian masyarakat.',
                'image' => asset('images/news_graduation.jpg'),
                'category' => 'Akademik',
                'date' => '2026-12-24 09:00:00',
                'author' => 'Biro Humas UIM',
            ],
            [
                'id' => 2,
                'slug' => 'hibah-riset-integrasi-sains-al-quran-tahun-2027',
                'title' => 'Hibah Riset Integrasi Sains & Al-Qur’an Tahun 2027',
                'excerpt' => 'Lembaga Penelitian UIM membuka pendanaan bagi 45 proposal unggulan dosen dan mahasiswa.',
                'content' => 'Lembaga Penelitian dan Pengabdian Masyarakat UIM membuka skema Hibah Riset Integrasi Sains dan Al-Qur’an untuk tahun anggaran 2027. Program ini menyediakan pendanaan bagi 45 proposal unggulan dari dosen dan mahasiswa pascasarjana yang mengkaji dialog antara wahyu dan temuan empiris. Pendaftaran dibuka hingga 15 Januari 2027 melalui sistem riset terpadu kampus.',
                'image' => asset('images/news_research.jpg'),
                'category' => 'Riset',
                'date' => '2026-12-21 10:30:00',
                'author' => 'Lembaga Penelitian UIM',
            ],
            [
                'id' => 3,
                'slug' => 'peresmian-pusat-studi-turats-manuskrip-nusantara',
                'title' => 'Peresmian Pusat Studi Turats & Manuskrip Nusantara',
                'excerpt' => 'Menghadirkan lebih dari 1.800 koleksi digital manuskrip ulama Nusantara abad ke-17 hingga 19.',
                'content' => 'Pusat Studi Turats dan Manuskrip Nusantara resmi beroperasi di Gedung Perpustakaan Pusat UIM. Fasilitas ini menyimpan lebih dari 1.800 koleksi digital manuskrip ulama Nusantara dari abad ke-17 hingga ke-19 yang telah terdigitalisasi bersama mitra arsip nasional. Peneliti dan mahasiswa dapat mengakses katalog melalui portal perpustakaan digital kampus.',
                'image' => asset('images/news_mosque.jpg'),
                'category' => 'Keagamaan',
                'date' => '2026-12-18 08:15:00',
                'author' => 'Biro Humas UIM',
            ],
            [
                'id' => 4,
                'slug' => 'kolaborasi-uim-pesantren-mitra-penguatan-karakter-santri',
                'title' => 'Kolaborasi UIM & Pesantren Mitra Perkuat Karakter Santri',
                'excerpt' => 'Program pertukaran pengajar dan kelas terbuka menjangkau 32 pondok pesantren mitra di Jawa dan Sumatra.',
                'content' => 'UIM menjalin perluasan kerja sama dengan 32 pondok pesantren mitra untuk program penguatan karakter dan pendampingan akademik santri. Kegiatan meliputi pertukaran pengajar, kelas terbuka daring, serta pendampingan persiapan studi lanjut bagi santri kelas XII.',
                'image' => asset('images/hero_campus_2.jpg'),
                'category' => 'Keagamaan',
                'date' => '2026-12-15 13:00:00',
                'author' => 'Direktorat Kemahasiswaan',
            ],
            [
                'id' => 5,
                'slug' => 'uim-raih-akreditasi-unggul-untuk-semua-program-studi',
                'title' => 'UIM Raih Akreditasi Unggul untuk Seluruh Program Studi',
                'excerpt' => 'Capaian ini menegaskan komitmen kampus terhadap mutu pembelajaran berbasis nilai keislaman.',
                'content' => 'Badan Akreditasi Nasional Perguruan Tinggi menetapkan status Akreditasi Unggul untuk seluruh program studi di lingkungan Universitas Islam Madani. Evaluasi mencakup tata kelola, kualitas lulusan, riset, serta layanan kemahasiswaan yang berbasis nilai-nilai keislaman.',
                'image' => asset('images/hero_campus_1.jpg'),
                'category' => 'Akademik',
                'date' => '2026-12-11 09:45:00',
                'author' => 'Biro Humas UIM',
            ],
            [
                'id' => 6,
                'slug' => 'symposium-internasional-etika-ai-dalam-pendidikan-islam',
                'title' => 'Simposium Internasional Etika AI dalam Pendidikan Islam',
                'excerpt' => 'Akademisi dari tujuh negara membahas pemanfaatan kecerdasan artifisial yang berlandaskan akhlak.',
                'content' => 'Fakultas Tarbiyah dan Keguruan menyelenggarakan simposium internasional yang menghadirkan akademisi dari tujuh negara. Diskusi berfokus pada kerangka etika pemanfaatan kecerdasan artifisial dalam pembelajaran Islam, perlindungan data mahasiswa, dan penguatan literasi digital berakhlak.',
                'image' => asset('images/news_research.jpg'),
                'category' => 'Riset',
                'date' => '2026-12-08 14:20:00',
                'author' => 'Fakultas Tarbiyah',
            ],
            [
                'id' => 7,
                'slug' => 'pengabdian-masyarakat-uim-di-desa-mitra-sleman',
                'title' => 'Program Pengabdian Masyarakat UIM di Desa Mitra Sleman',
                'excerpt' => 'Tim dosen dan mahasiswa menggelar layanan kesehatan, pendampingan UMKM, dan kelas tahfidz.',
                'content' => 'Sebanyak 120 dosen dan mahasiswa UIM terjun ke Desa Mitra Sleman dalam rangkaian program pengabdian masyarakat semester ganjil. Kegiatan mencakup layanan kesehatan gratis, pendampingan digital UMKM, serta pembukaan kelas tahfidz Al-Qur’an untuk anak-anak.',
                'image' => asset('images/hero_campus_1.jpg'),
                'category' => 'Pengabdian',
                'date' => '2026-12-04 07:30:00',
                'author' => 'Lembaga Pengabdian Masyarakat',
            ],
            [
                'id' => 8,
                'slug' => 'pembukaan-beasiswa-tahfidz-30-juz-semester-genap',
                'title' => 'Pembukaan Beasiswa Tahfidz 30 Juz Semester Genap',
                'excerpt' => 'Kuota 75 beasiswa penuh bagi mahasiswa penghafal Al-Qur’an dari seluruh fakultas.',
                'content' => 'Yayasan Pendidikan Madani membuka pendaftaran Beasiswa Tahfidz 30 Juz untuk Semester Genap 2026/2027. Sebanyak 75 penerima akan memperoleh keringanan biaya pendidikan penuh serta pendampingan hafalan bersama pengasuh pesantren mitra.',
                'image' => asset('images/news_mosque.jpg'),
                'category' => 'Kemahasiswaan',
                'date' => '2026-12-01 11:00:00',
                'author' => 'Biro Kemahasiswaan',
            ],
        ]);
    }

    public static function announcements(): Collection
    {
        return collect([
            [
                'id' => 1,
                'slug' => 'seleksi-beasiswa-tahfidz-30-juz-semester-genap-2026-2027',
                'title' => 'Seleksi Beasiswa Tahfidz 30 Juz Semester Genap 2026/2027',
                'excerpt' => 'Pendaftaran daring dibuka hingga 10 Januari 2027 melalui portal kemahasiswaan UIM.',
                'content' => 'Diberitahukan kepada seluruh mahasiswa aktif UIM bahwa pendaftaran Seleksi Beasiswa Tahfidz 30 Juz Semester Genap 2026/2027 dibuka mulai 26 Desember 2026 hingga 10 Januari 2027. Berkas persyaratan diunggah melalui portal kemahasiswaan, meliputi surat keterangan hafalan dari pengasuh pesantren atau dosen pembimbing. Pengumuman seleksi dijadwalkan pada 20 Januari 2027.',
                'image' => asset('images/hero_campus_2.jpg'),
                'category' => 'Beasiswa',
                'date' => '2026-12-26 08:00:00',
                'is_active' => true,
            ],
            [
                'id' => 2,
                'slug' => 'jadwal-pengisian-krs-perwalian-online-mahasiswa-aktif',
                'title' => 'Jadwal Pengisian KRS & Perwalian Online Mahasiswa Aktif',
                'excerpt' => 'Wajib diselesaikan sebelum 18 Januari 2027 bersama dosen pembimbing akademik.',
                'content' => 'Pengisian Kartu Rencana Studi (KRS) dan perwalian akademik Semester Genap 2026/2027 dilaksanakan secara daring melalui portal akademik mulai 2 Januari hingga 18 Januari 2027. Mahasiswa wajib berkonsultasi dengan dosen pembimbing akademik sebelum melakukan validasi KRS.',
                'image' => asset('images/hero_campus_1.jpg'),
                'category' => 'Akademik',
                'date' => '2026-12-22 10:00:00',
                'is_active' => true,
            ],
            [
                'id' => 3,
                'slug' => 'pembukaan-jalur-prestasi-pesantren-mitra-tahun-2027',
                'title' => 'Pembukaan Jalur Prestasi & Pesantren Mitra Tahun 2027',
                'excerpt' => 'Bebas biaya pendaftaran bagi santri berprestasi dari pondok pesantren mitra.',
                'content' => 'Panitia Penerimaan Mahasiswa Baru 2027 membuka Jalur Prestasi dan Jalur Pesantren Mitra. Calon mahasiswa dari pondok pesantren mitra dan peraih prestasi akademik atau keagamaan memperoleh pembebasan biaya pendaftaran serta jalur seleksi terpisah.',
                'image' => asset('images/news_graduation.jpg'),
                'category' => 'Admisi',
                'date' => '2026-12-19 09:00:00',
                'is_active' => true,
            ],
            [
                'id' => 4,
                'slug' => 'libur-akademik-dan-jadwal-pelaksanaan-ujian-akhir-semester',
                'title' => 'Libur Akademik & Jadwal Pelaksanaan Ujian Akhir Semester',
                'excerpt' => 'Ujian berlangsung 4–16 Januari 2027, kuliah kembali pada 25 Januari 2027.',
                'content' => 'Diberitahukan bahwa Ujian Akhir Semester Ganjil 2026/2027 dilaksanakan pada 4–16 Januari 2027. Selanjutnya libur akademik berlaku hingga 24 Januari 2027 dan perkuliahan Semester Genap dimulai pada 25 Januari 2027.',
                'image' => asset('images/news_research.jpg'),
                'category' => 'Akademik',
                'date' => '2026-12-16 14:00:00',
                'is_active' => true,
            ],
            [
                'id' => 5,
                'slug' => 'pembaruan-kartu-tanda-mahasiswa-dan-akses-perpustakaan',
                'title' => 'Pembaruan Kartu Tanda Mahasiswa & Akses Perpustakaan',
                'excerpt' => 'Pencetakan KTM baru dapat diajukan melalui layanan kemahasiswaan mulai 5 Januari.',
                'content' => 'Layanan pembaruan Kartu Tanda Mahasiswa (KTM) dan aktivasi akses perpustakaan digital dibuka mulai 5 Januari 2027. Mahasiswa dapat mengajukan permohonan daring dengan melampirkan foto terbaru dan bukti registrasi semester aktif.',
                'image' => asset('images/hero_campus_2.jpg'),
                'category' => 'Layanan',
                'date' => '2026-12-12 08:30:00',
                'is_active' => true,
            ],
            [
                'id' => 6,
                'slug' => 'pemberitahuan-pelaksanaan-shalat-jumat-berjamaah-kampus',
                'title' => 'Pelaksanaan Shalat Jumat Berjamaah & Kajian Ba’da Jumat',
                'excerpt' => 'Kajian singkat usai shalat Jumat di Masjid Agung Al-Madani dibuka untuk masyarakat umum.',
                'content' => 'Shalat Jumat berjamaah di Masjid Agung Al-Madani dilaksanakan setiap pekan pukul 12.00 WIB, dilanjutkan kajian ba’da Jumat oleh pengasuh dan ulama tamu. Warga masyarakat sekitar kampus dipersilakan mengikuti tanpa pendaftaran.',
                'image' => asset('images/news_mosque.jpg'),
                'category' => 'Keagamaan',
                'date' => '2026-12-09 11:00:00',
                'is_active' => true,
            ],
        ]);
    }

    public static function eventCategories(): array
    {
        return [
            ['name' => 'Kajian Rutin', 'slug' => 'kajian-rutin'],
            ['name' => 'Tabligh Akbar', 'slug' => 'tabligh-akbar'],
            ['name' => 'Majelis Dhuha', 'slug' => 'majelis-dhuha'],
            ['name' => 'Tafsir & Hadits', 'slug' => 'tafsir-hadits'],
            ['name' => 'Fiqih Muamalah', 'slug' => 'fiqih-muamalah'],
            ['name' => 'Tasawuf & Akhlak', 'slug' => 'tasawuf-akhlak'],
        ];
    }

    public static function events(): Collection
    {
        return collect([
            [
                'id' => 1,
                'slug' => 'tadabbur-surah-al-hujurat-etika-akademik-tabayyun',
                'title' => 'Tadabbur Surah Al-Hujurat: Etika Akademik & Tabayyun',
                'speaker' => 'Prof. Dr. KH. Ahmad Fauzi, M.Ag.',
                'event_date' => '2026-12-28 08:30:00',
                'end_time' => '10:30',
                'location' => 'Masjid Agung Al-Madani',
                'description' => 'Kajian tafsir tematik membahas adab berilmu, etika perbedaan pendapat di lingkungan akademik, dan pentingnya tabayyun sebelum menyebarkan informasi.',
                'category' => 'Tafsir & Hadits',
                'category_slug' => 'tafsir-hadits',
                'status' => 'akan_datang',
            ],
            [
                'id' => 2,
                'slug' => 'ekonomi-syariah-akad-digital-kontemporer',
                'title' => 'Ekonomi Syariah & Akad Digital Kontemporer',
                'speaker' => 'Ust. Dr. H. Ridwan Kamil, M.E.I.',
                'event_date' => '2026-12-29 13:00:00',
                'end_time' => '15:00',
                'location' => 'Auditorium Ibn Khaldun',
                'description' => 'Diskusi hukum ekonomi syariah atas transaksi digital, kontrak pintar, dan perlindungan konsumen dalam layanan keuangan modern.',
                'category' => 'Fiqih Muamalah',
                'category_slug' => 'fiqih-muamalah',
                'status' => 'akan_datang',
            ],
            [
                'id' => 3,
                'slug' => 'muhasabah-akhir-tahun-menata-niat-menuntut-ilmu',
                'title' => 'Muhasabah Akhir Tahun: Menata Niat Menuntut Ilmu',
                'speaker' => 'Nyai Hj. Siti Aminah, M.A.',
                'event_date' => '2026-12-31 19:30:00',
                'end_time' => '21:00',
                'location' => 'Aula Utama Fakultas Ushuluddin',
                'description' => 'Majelis tazkiyah dan evaluasi diri menjelang pergantian tahun untuk menyegarkan niat dalam menuntut ilmu dan pengabdian.',
                'category' => 'Tasawuf & Akhlak',
                'category_slug' => 'tasawuf-akhlak',
                'status' => 'akan_datang',
            ],
            [
                'id' => 4,
                'slug' => 'syarah-kitab-riyadhus-shalihin-bab-keutamaan-ilmu',
                'title' => 'Syarah Kitab Riyadhus Shalihin: Bab Keutamaan Ilmu',
                'speaker' => 'Dr. H. Yusuf Mansyur, Lc., M.A.',
                'event_date' => '2027-01-02 05:30:00',
                'end_time' => '06:45',
                'location' => 'Masjid Agung Al-Madani',
                'description' => 'Kajian rutin pagi hari mengupas keutamaan ilmu, adab pembelajar, dan amalan yang menyertai penuntut ilmu.',
                'category' => 'Tafsir & Hadits',
                'category_slug' => 'tafsir-hadits',
                'status' => 'akan_datang',
            ],
            [
                'id' => 5,
                'slug' => 'majelis-dhuha-berkah-rezeki-dan-syukur',
                'title' => 'Majelis Dhuha: Berkah Rezeki & Syukur Sehari-hari',
                'speaker' => 'Ust. H. Muhammad Syarifuddin, Lc.',
                'event_date' => '2026-12-27 07:15:00',
                'end_time' => '08:15',
                'location' => 'Pelataran Masjid Agung Al-Madani',
                'description' => 'Majelis Dhuha mingguan yang memadukan tausiyah singkat, doa, dan salat Dhuha berjamaah bagi civitas akademika.',
                'category' => 'Majelis Dhuha',
                'category_slug' => 'majelis-dhuha',
                'status' => 'berlangsung',
            ],
            [
                'id' => 6,
                'slug' => 'kajian-rutin-tahfidz-tadarus-ashar',
                'title' => 'Kajian Rutin Tahfidz & Tadarus Ashar',
                'speaker' => 'Ustadhah Hj. Maryam Az-Zahra, M.Pd.',
                'event_date' => '2026-12-27 15:30:00',
                'end_time' => '16:30',
                'location' => 'Ruang Tahfidz Putri, Gedung Al-Qur’an',
                'description' => 'Pendampingan hafalan dan tadarus Al-Qur’an bersama santri dan mahasiswa penghafal di lingkungan kampus.',
                'category' => 'Kajian Rutin',
                'category_slug' => 'kajian-rutin',
                'status' => 'berlangsung',
            ],
            [
                'id' => 7,
                'slug' => 'tabligh-akbar-peran-ulama-dalam-pembangunan-peradaban',
                'title' => 'Tabligh Akbar: Peran Ulama dalam Pembangunan Peradaban',
                'speaker' => 'KH. Prof. Dr. H. Abdul Karim, M.Ag.',
                'event_date' => '2027-01-09 08:00:00',
                'end_time' => '11:30',
                'location' => 'Lapangan Utama Kampus UIM',
                'description' => 'Himpunan keagamaan skala kampus mengangkat tema kepemimpinan ulama, pendidikan akhlak, dan kontribusi umat bagi peradaban.',
                'category' => 'Tabligh Akbar',
                'category_slug' => 'tabligh-akbar',
                'status' => 'akan_datang',
            ],
            [
                'id' => 8,
                'slug' => 'kajian-rutin-fiqih-ibadah-praktis',
                'title' => 'Kajian Rutin Fiqih Ibadah Praktis',
                'speaker' => 'Dr. H. Asrori Ahmad, M.H.I.',
                'event_date' => '2026-12-25 19:00:00',
                'end_time' => '20:30',
                'location' => 'Aula Fakultas Syariah',
                'description' => 'Pembahasan permasalahan ibadah sehari-hari berdasarkan sumber primer fiqih dengan pendekatan kontekstual.',
                'category' => 'Kajian Rutin',
                'category_slug' => 'kajian-rutin',
                'status' => 'selesai',
            ],
            [
                'id' => 9,
                'slug' => 'majelis-dhuha-penutup-semester-ganjil',
                'title' => 'Majelis Dhuha Penutup Semester Ganjil',
                'speaker' => 'Ust. Drs. H. Imam Supardi, M.Ag.',
                'event_date' => '2026-12-24 07:00:00',
                'end_time' => '08:15',
                'location' => 'Masjid Agung Al-Madani',
                'description' => 'Majelis Dhuha bersama dosen dan mahasiswa sebagai penutup rangkaian aktivitas keagamaan semester ganjil.',
                'category' => 'Majelis Dhuha',
                'category_slug' => 'majelis-dhuha',
                'status' => 'selesai',
            ],
            [
                'id' => 10,
                'slug' => 'tabligh-akbar-wisuda-akhlak-alumni-bermanfaat',
                'title' => 'Tabligh Akbar Wisuda: Alumni Bermanfaat untuk Umat',
                'speaker' => 'Prof. Dr. KH. Ahmad Fauzi, M.Ag.',
                'event_date' => '2027-01-16 08:30:00',
                'end_time' => '11:00',
                'location' => 'Aula Utama Kampus UIM',
                'description' => 'Pertemuan akbar wisudawan angkatan XXIV dengan pimpinan kampus untuk mengukuhkan komitmen pengabdian pascawisuda.',
                'category' => 'Tabligh Akbar',
                'category_slug' => 'tabligh-akbar',
                'status' => 'akan_datang',
            ],
        ]);
    }

    public static function statusMeta(): array
    {
        return [
            'akan_datang' => [
                'label' => 'Akan Datang',
                'class' => 'bg-light-primary-container text-light-on-primary-container',
                'dot' => 'bg-light-primary',
            ],
            'berlangsung' => [
                'label' => 'Berlangsung',
                'class' => 'bg-gold-soft text-on-gold-soft',
                'dot' => 'bg-brand-gold',
            ],
            'selesai' => [
                'label' => 'Selesai',
                'class' => 'bg-light-surface-container text-light-on-surface-variant',
                'dot' => 'bg-light-outline',
            ],
        ];
    }

    public static function statusLabel(string $status): string
    {
        return self::statusMeta()[$status]['label'] ?? ucfirst(str_replace('_', ' ', $status));
    }

    public static function statusClass(string $status): string
    {
        return self::statusMeta()[$status]['class'] ?? 'bg-light-surface-container text-light-on-surface-variant';
    }

    public static function statusDot(string $status): string
    {
        return self::statusMeta()[$status]['dot'] ?? 'bg-light-outline';
    }

    public static function formatDate(string $date, bool $long = false): string
    {
        return Carbon::parse($date)->locale('id')->isoFormat($long ? 'D MMMM YYYY' : 'D MMM YYYY');
    }

    public static function formatTime(string $start, ?string $end = null): string
    {
        $startTime = Carbon::parse($start)->format('H:i');

        return $end ? "{$startTime} – {$end} WIB" : "{$startTime} WIB";
    }

    public static function profile(): array
    {
        return [
            'vision' => 'Menjadi perguruan tinggi Islam unggul yang melahirkan cendekiawan berintegritas, berakhlakul karimah, dan berkontribusi bagi peradaban umat.',
            'missions' => [
                'Menyelenggarakan pendidikan tinggi yang memadukan ilmu wahyu dan ilmu alam secara terintegrasi.',
                'Membangun karakter mahasiswa berbasis akhlakul karimah, disiplin ilmu, dan kepedulian sosial.',
                'Mengembangkan riset integratif yang menjawab tantangan umat, bangsa, dan perkembangan zaman.',
                'Memperluas pengabdian masyarakat dan kerja sama strategis dengan pesantren serta institusi global.',
            ],
            'programs' => [
                ['name' => 'S1 Ilmu Al-Qur’an dan Tafsir', 'faculty' => 'Fakultas Ushuluddin', 'degree' => 'S1'],
                ['name' => 'S1 Hukum Ekonomi Syariah', 'faculty' => 'Fakultas Syariah', 'degree' => 'S1'],
                ['name' => 'S1 Pendidikan Agama Islam', 'faculty' => 'Fakultas Tarbiyah', 'degree' => 'S1'],
                ['name' => 'S1 Komunikasi dan Penyiaran Islam', 'faculty' => 'Fakultas Dakwah', 'degree' => 'S1'],
                ['name' => 'S1 Teknik Informatika', 'faculty' => 'Fakultas Sains & Teknologi', 'degree' => 'S1'],
                ['name' => 'S1 Ekonomi Syariah', 'faculty' => 'Fakultas Ekonomi & Bisnis', 'degree' => 'S1'],
                ['name' => 'S1 Psikologi Islam', 'faculty' => 'Fakultas Psikologi', 'degree' => 'S1'],
                ['name' => 'S2 Magister Pendidikan Islam', 'faculty' => 'Pascasarjana', 'degree' => 'S2'],
            ],
            'facilities' => [
                ['name' => 'Masjid Agung Al-Madani', 'description' => 'Pusat ibadah dan majelis ilmu dengan kapasitas 2.500 jamaah.', 'icon' => 'mosque'],
                ['name' => 'Perpustakaan Digital & Turats', 'description' => 'Koleksi 1.800 manuskrip digital dan akses jurnal internasional.', 'icon' => 'local_library'],
                ['name' => 'Auditorium Ibn Khaldun', 'description' => 'Ruang kuliah umum, simposium, dan tabligh akbar.', 'icon' => 'auditorium'],
                ['name' => 'Laboratorium Sains & AI', 'description' => 'Fasilitas riset integrasi sains, data, dan kecerdasan artifisial.', 'icon' => 'science'],
                ['name' => 'Asrama & Pondok Mahasiswa', 'description' => 'Hunian berbasis nilai keislaman dengan pembimbingan hafalan.', 'icon' => 'apartment'],
                ['name' => 'Pusat Layanan Kemahasiswaan', 'description' => 'Bimbingan akademik, beasiswa, kesehatan, dan pengembangan bakat.', 'icon' => 'groups'],
            ],
        ];
    }
}
