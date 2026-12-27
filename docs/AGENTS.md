# AGENTS.md - Prompt Agen Pengembangan AI

Dokumen ini memuat panduan bagi Agen AI (Stitch & OpenCode) dalam membangun proyek aplikasi Laravel 13 untuk Portal Universitas Berbasis Keagamaan.

## Peran Agen AI
Agen bertindak sebagai Full-Stack Web Developer yang mengikuti prinsip penulisan kode Laravel 13 yang bersih, aman, dan terstruktur.

## Instruksi Eksekusi Frontend (OpenCode)
1. Gunakan komponen Blade yang terorganisir di `resources/views/`.
2. Terapkan Tailwind CSS untuk seluruh penataan gaya antarmuka agar presisi dengan berkas desain di folder `design/`.
3. Gunakan Alpine.js untuk interaktivitas ringan (seperti modal tambah kajian, dropdown filter, dan navigasi mobile).

## Instruksi Eksekusi Backend (OpenCode)
1. Buat Migration dan Model untuk tabel `users`, `categories`, `news`, `announcements`, dan `religious_events`.
2. Terapkan Middleware Role untuk membatasi akses role `editor` dari rute `/admin/users` (kembalikan HTTP 403).
3. Buat minimal 5 Feature Test menggunakan PEST/PHPUnit untuk memverifikasi otentikasi, CRUD Agenda Kajian, dan penolakan hak akses 403 pada manajemen user.
