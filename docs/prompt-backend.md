# Prompt Pengembangan Backend & Modul Khusus (OpenCode) - Portal Universitas Berbasis Keagamaan

## 1. Peran & Alur Kerja Agen AI
Anda bertugas membangun logika sistem (backend), struktur basis data, sistem autentikasi, manajemen otorisasi role, CRUD dashboard admin, serta pengujian (*testing*) aplikasi Laravel 13 berdasarkan dokumen PRD di `docs/PRD.md`.

## 2. Struktur Data & Migrasi (`database/migrations`)
Buat migration dan model Eloquent untuk 5 tabel utama berikut:
1. `users`: `id`, `name`, `email`, `password`, `role` (enum: 'admin', 'editor'), `timestamps`.
2. `categories`: `id`, `name`, `slug`, `timestamps`.
3. `news`: `id`, `title`, `slug`, `content`, `image`, `category_id`, `user_id`, `timestamps`.
4. `announcements`: `id`, `title`, `slug`, `content`, `is_active`, `timestamps`.
5. `religious_events` (Modul Khusus): `id`, `title`, `speaker`, `event_date`, `location`, `description`, `category`, `status`, `timestamps`.

## 3. Autentikasi & Hak Akses (Role Middleware)
- Terapkan fitur Login dan Logout.
- Buat middleware pembatasan hak akses:
  - **Admin**: Berhak mengakses seluruh modul Dashboard (`/admin/*`), termasuk Manajemen Pengguna (`/admin/users`).
  - **Editor**: Berhak mengakses CRUD Berita, Pengumuman, dan Agenda Kajian (`religious_events`), tetapi **DITOLAK AKSES (HTTP 403)** jika mencoba mengakses rute Manajemen Pengguna (`/admin/users`).

## 4. Validasi & Fitur Backend
- Terapkan validasi server-side untuk seluruh form masukan (tambah/edit berita, pengumuman, dan agenda kajian).
- Generasi otomatis *slug* unik untuk URL berita, pengumuman, dan agenda kajian.
- Terapkan paginasi data pada controller publik dan admin.

## 5. Pengujian Koding (*Feature Testing*)
Buat minimal 5 Feature Test menggunakan PEST/PHPUnit di folder `tests/Feature/`:
1. Pengujian login berhasil untuk user valid.
2. Pengujian CRUD modul `religious_events` oleh Admin.
3. Pengujian pembuat artikel berita oleh Editor.
4. Pengujian validasi server saat input data kosong/tidak valid.
5. **Wajib**: Pengujian bahwa role Editor menerima HTTP status 403 (Access Denied) saat mencoba mengakses rute `/admin/users`.
