# Product Requirement Document (PRD) - Portal Universitas Berbasis Keagamaan

## 1. Ringkasan Proyek
Portal ini dibangun untuk menyajikan informasi akademik dan keagamaan resmi institusi, serta menyediakan modul khusus pengelolaan Agenda Kajian dan Jadwal Kegiatan Keagamaan Kampus.

## 2. Fitur Publik
Halaman publik dirancang responsif pada resolusi mobile (360 px) dan desktop (1366 px):
- **Hero & Sambutan**: Header dinamis dan kata sambutan pimpinan/Rektor institusi.
- **Profil Kampus**: Visi-misi keislaman/keagamaan, daftar program studi, dan fasilitas kampus.
- **Informasi Terkini**: Berita kampus dan pengumuman dengan sistem paginasi serta slug unik pada URL.
- **Modul Khusus (Agenda Kajian & Kegiatan Keagamaan)**: Halaman daftar kegiatan kajian publik yang dilengkapi dengan filter kategori kajian (misal: Kajian Rutin, Tabligh Akbar, Majelis Dhuha), pencarian narasumber/penceramah, dan status pelaksanaan.
- **Footer**: Informasi kontak resmi, tautan cepat, dan media sosial institusi.

## 3. Fitur Admin (Dashboard)
Akses manajemen data belakang (CRUD) berbasis otentikasi:
- **Manajemen Berita & Pengumuman**: Tambah, ubah, hapus, dan publikasikan berita serta pengumuman kampus.
- **Manajemen Agenda Kajian (`religious_events`)**: Pengelolaan data kajian (judul kajian, penceramah/narasumber, tanggal & waktu, lokasi/ruangan, deskripsi, dan status).
- **Manajemen Pengguna (User Management)**: Pengelolaan akun pengguna dan penetapan role.

## 4. Hak Akses (Role)
Aplikasi memiliki dua tingkatan hak akses:
- **Admin**: Akses penuh ke seluruh modul dashboard, termasuk Manajemen Pengguna dan konfigurasi sistem.
- **Editor**: Akses terbatas hanya untuk mengelola konten berita, pengumuman, dan agenda kajian (`religious_events`); dilarang mengakses Manajemen Pengguna (ditolak dengan respons HTTP 403).

## 5. Rancangan Struktur Data
Sistem menggunakan 5 tabel utama:
1. `users`: id, name, email, password, role ('admin'/'editor'), timestamps.
2. `categories`: id, name, slug, timestamps.
3. `news`: id, title, slug, content, image, category_id, user_id, timestamps.
4. `announcements`: id, title, slug, content, is_active, timestamps.
5. `religious_events` (Tabel Modul Khusus): id, title, speaker, event_date, location, description, category, status, timestamps.

## 6. Kriteria Selesai (Definition of Done)
- Seluruh validasi data diproses di sisi server.
- Konten berita, pengumuman, dan agenda kajian menggunakan slug unik.
- Minimal 5 feature test berhasil dijalankan (`php artisan test`), mencakup pengujian role Editor ditolak (403) saat mengakses manajemen pengguna.
- Terintegrasi dengan database PostgreSQL di Supabase dan Supabase Storage untuk berkas gambar.
