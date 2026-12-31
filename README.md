# Portal Universitas Islam Madani (UIM)

Aplikasi web **Portal Universitas Berbasis Keagamaan** yang dibangun dengan **Laravel 13** untuk menyajikan informasi akademik dan dakwah kampus secara publik, dilengkapi **Dashboard Admin** untuk pengelolaan berita, pengumuman, agenda kajian keagamaan, dan pengguna berbasis peran (*role-based access control*).

---

## Fitur Utama

### Halaman Publik
- **Beranda** (`/`) — Hero slider, sambutan/amanat Rektor, informasi berita & pengumuman terkini, dan sorotan agenda kajian keagamaan.
- **Berita Kampus** (`/berita`, `/berita/{slug}`) — Daftar berita dengan filter kategori, paginasi, gambar utama, dan URL slug unik.
- **Pengumuman** (`/pengumuman`, `/pengumuman/{slug}`) — Daftar pengumuman aktif dengan paginasi, gambar/banner, dan halaman detail.
- **Agenda Kajian Keagamaan** (`/agenda-kajian`, `/agenda-kajian/{slug}`) — Modul khusus jadwal kajian dengan:
  - Pencarian penceramah, judul, atau lokasi (*case-insensitive* via `whereLike` / `ILIKE` di PostgreSQL).
  - Filter kategori (*Kajian Rutin, Tabligh Akbar, Majelis Dhuha, Tafsir & Hadits, Fiqih Muamalah, Tasawuf & Akhlak*) dan status (*Akan Datang, Berlangsung, Selesai*).
  - Tampilan kartu dan tabel (interaktif dengan Alpine.js) serta dukungan gambar/poster kajian.
- **Profil Universitas** (`/profil`) — Visi & misi keagamaan, program studi, dan fasilitas kampus.

### Dashboard Admin (`/admin`)
- Autentikasi login/logout (`/login`, `/logout`).
- **CRUD Berita** (`/admin/news`) — Lengkap dengan kategori, slug unik otomatis, pencarian, dan unggah gambar.
- **CRUD Pengumuman** (`/admin/announcements`) — Status aktif/nonaktif, pencarian, dan unggah gambar.
- **CRUD Agenda Kajian** (`/admin/events`) — Penceramah, tanggal & waktu, lokasi, kategori, status, pencarian, dan unggah gambar/poster.
- **Manajemen Pengguna** (`/admin/users`) — Pengelolaan akun dan penetapan role (`admin` / `editor`).

### Hak Akses (Role)
| Role | Akses |
|---|---|
| **Admin** | Akses penuh ke seluruh modul dashboard, termasuk Manajemen Pengguna (`/admin/users`). |
| **Editor** | Dapat mengelola Berita, Pengumuman, dan Agenda Kajian. Akses ke `/admin/users` ditolak (`HTTP 403`). |

---

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Frontend:** Blade Components, Tailwind CSS v4, Alpine.js 3, Vite 7
- **Database:** SQLite (pengembangan lokal/test) & PostgreSQL (Supabase)
- **Penyimpanan Gambar:** Laravel `public` disk (fallback lokal) & **Supabase Storage** (S3-compatible via `league/flysystem-aws-s3-v3`)
- **Deployment:** Vercel Container Runtime menggunakan Docker (`Dockerfile.vercel`) dengan **FrankenPHP / Caddy**

---

## Struktur Database

Lima tabel utama:
1. `users` — akun pengguna dan kolom `role` (`admin` / `editor`).
2. `categories` — kategori berita (`name`, `slug`).
3. `news` — artikel berita (`title`, `slug`, `content`, `image`, `category_id`, `user_id`).
4. `announcements` — pengumuman (`title`, `slug`, `content`, `image`, `is_active`).
5. `religious_events` — agenda kajian (`title`, `slug`, `speaker`, `event_date`, `location`, `image`, `description`, `category`, `status`).

> Jika database belum dimigrasi atau masih kosong, halaman publik otomatis menggunakan data demo dari `App\Support\PortalData` sebagai fallback.

---

## Struktur Direktori Penting

```text
portal-keagamaan/
├── app/
│   ├── Http/Controllers/Admin/   # Controller CRUD dashboard admin
│   ├── Http/Controllers/Portal/  # Controller halaman publik & autentikasi
│   ├── Http/Requests/            # Validasi server-side (FormRequest)
│   ├── Models/                   # Model Eloquent & trait HasUniqueSlug
│   └── Support/                  # ImageUploader, PortalContent, PortalData
├── database/
│   ├── migrations/               # Skema database
│   └── seeders/                  # DatabaseSeeder (akun & data contoh)
├── design/                       # Hasil ekspor desain Google Stitch & DESIGN.md
├── docs/                         # PRD dan catatan prompt pengembangan
├── resources/views/              # Template & komponen Blade (public, admin, ui)
├── routes/                       # portal.php & admin.php
├── tests/Feature/                # Pengujian otomatis (PHPUnit)
├── Caddyfile                     # Konfigurasi server FrankenPHP/Caddy
├── Dockerfile.vercel             # Multi-stage build untuk Vercel
└── vercel.json                   # Konfigurasi layanan container Vercel
```

---

## Instalasi & Menjalankan di Lokal

1. **Masuk ke direktori aplikasi:**
   ```bash
   cd portal-keagamaan
   ```

2. **Pasang dependensi PHP & JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Salin dan atur konfigurasi environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Untuk pengembangan lokal dengan SQLite, biarkan `DB_CONNECTION=sqlite`. Untuk PostgreSQL (Supabase), isi kredensial `DB_*` sesuai proyek Supabase Anda.

4. **Jalankan migrasi, seeder, dan storage link:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Build aset frontend atau jalankan mode pengembangan:**
   ```bash
   # Mode development (server Laravel + Vite + queue + log)
   composer run dev

   # Atau build produksi
   npm run build
   ```

### Akun Default (Seeder)
> Segera ubah kata sandi pada lingkungan produksi.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@uimadani.ac.id` | `password` |
| Editor | `editor@uimadani.ac.id` | `password` |

---

## Unggah Gambar & Supabase Storage

Modul **Berita**, **Pengumuman**, dan **Agenda Kajian** mendukung unggah gambar format **JPG, PNG, atau WebP** (maksimal **2 MB**) melalui `App\Support\ImageUploader`:
- **Lokal (fallback):** tersimpan di `storage/app/public` (memerlukan `php artisan storage:link`).
- **Produksi (Vercel):** otomatis menggunakan **Supabase Storage** (disk `supabase`) apabila paket `league/flysystem-aws-s3-v3` terpasang dan seluruh variabel berikut terisi:

```env
SUPABASE_STORAGE_KEY=<S3 Access Key ID>
SUPABASE_STORAGE_SECRET=<S3 Secret Access Key>
SUPABASE_STORAGE_BUCKET=portal-media
SUPABASE_STORAGE_REGION=ap-southeast-1
SUPABASE_STORAGE_ENDPOINT=https://<project-ref>.storage.supabase.co/storage/v1/s3
SUPABASE_STORAGE_URL=https://<project-ref>.supabase.co/storage/v1/object/public/portal-media
```

Pastikan bucket di Supabase dibuat dengan akses **Public** agar URL gambar dapat ditampilkan langsung di halaman publik.

---

## Deployment ke Vercel

Proyek ini dikonfigurasi untuk **Vercel Container Runtime** melalui `vercel.json`, `Dockerfile.vercel`, dan `Caddyfile`:
- Tahap build Docker membangun aset Vite (`npm run build`), memasang dependensi Composer (`--no-dev`), lalu menjalankan aplikasi dengan FrankenPHP.
- Pastikan konfigurasi berikut diatur di **Vercel → Settings → Environment Variables**:
  - `APP_KEY`
  - `APP_ENV=production`
  - `APP_DEBUG=false`
  - `APP_URL=https://<domain-anda>.vercel.app`
  - `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE=require`
  - Seluruh variabel `SUPABASE_STORAGE_*` agar berkas unggahan tersimpan permanen.
- `bootstrap/app.php` dan `app/Providers/AppServiceProvider.php` sudah dikonfigurasi dengan `trustProxies(at: '*')` serta `URL::forceScheme('https')` pada environment `production` agar aset Vite/CSS dimuat melalui HTTPS.

---

## Pengujian

Jalankan seluruh pengujian fitur menggunakan:

```bash
php artisan test
```

Pengujian mencakup autentikasi, otorisasi role (`Editor` ditolak `403` pada `/admin/users`), validasi input, CRUD Berita/Pengumuman/Agenda Kajian (termasuk unggah & hapus gambar), pencarian *case-insensitive*, paginasi, dan halaman publik.

---

## Referensi Dokumentasi

- [docs/PRD.md](docs/PRD.md) — Dokumen kebutuhan produk (Product Requirement Document)
- [design/DESIGN.md](design/DESIGN.md) — Sistem desain **Madani Academic** (warna, tipografi, komponen, layout)
