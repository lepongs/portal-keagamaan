# Prompt Pengembangan Frontend (OpenCode) - Portal Universitas Berbasis Keagamaan

## 1. Peran & Alur Kerja Agen AI
Anda adalah AI Full-Stack Web Developer berpengalaman yang bertugas membangun tampilan antarmuka (frontend) untuk Portal Universitas Berbasis Keagamaan.
Gunakan berkas rancangan antarmuka yang tersimpan di dalam folder `design/` dan instruksi PRD di `docs/PRD.md` sebagai acuan utama layout dan komponen.

## 2. Stack Teknologi Wajib
- **Template Engine**: Laravel Blade Components (`resources/views/`).
- **Styling**: Tailwind CSS (pastikan kelas utility konsisten dan presisi dengan desain di folder `design/`).
- **Interaktivitas**: Alpine.js (untuk komponen dinamis seperti modal, dropdown navigasi, dan filter kategori kajian).

## 3. Komponen Halaman Publik
Buat dan tata komponen antarmuka publik berikut:
1. **Header & Navigation Bar**:
   - Logo institusi keagamaan.
   - Menu utama: Beranda, Berita, Pengumuman, Agenda Kajian, Profil.
   - Tombol "Login Admin".
   - Responsive hamburger menu untuk tampilan mobile.
2. **Hero Banner & Sambutan**:
   - Banner foto kegiatan kampus keagamaan.
   - Kata sambutan Rektor/Pimpinan institusi.
3. **Profil Kampus**:
   - Visi-Misi keagamaan.
   - Daftar Program Studi & Fasilitas Kampus.
4. **Berita Terkini & Pengumuman**:
   - Kartu berita dan pengumuman dengan paginasi.
   - Mendukung format URL berbasis *slug*.
5. **Modul Khusus: Agenda Kajian & Kegiatan Keagamaan (`religious_events`)**:
   - Tampilan kartu/tabel jadwal kegiatan keagamaan (nama acara, penceramah/narasumber, tanggal & waktu, lokasi/ruangan).
   - Filter kategori kajian (seperti Kajian Rutin, Tabligh Akbar, Majelis Dhuha).
   - Badge status pelaksanaan (Akan Datang, Berlangsung, Selesai).
6. **Footer**:
   - Alamat & kontak resmi institusi.
   - Tautan cepat dan akun media sosial.

## 4. Ketentuan Responsivitas Layar
Pastikan seluruh antarmuka yang dihasilkan **responsif dan presisi** pada dua ukuran layar wajib:
- **Mobile Width**: 360 px (tampilan rapat, menu hamburger aktif, kartu vertikal).
- **Desktop Width**: 1366 px (tampilan penuh multi-kolom, grid rapi).
