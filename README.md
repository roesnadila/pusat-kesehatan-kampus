# Portal Pusat Kesehatan Kampus (Project 32)

Aplikasi web resmi **Portal Pusat Kesehatan Kampus** untuk memenuhi ketentuan **UAS Praktik Web (Project 32)** — fokus penuh pada layanan kesehatan mahasiswa dan civitas akademika (bukan portal universitas/politeknik umum).

| Identitas | Keterangan |
| --- | --- |
| Nama | Roesnadila Rizkyah |
| No. Absen / Project | 32 |
| Institusi | Pusat Kesehatan Kampus |
| Nama Website | Portal Pusat Kesehatan Kampus |
| Modul Khusus | Jadwal Layanan (`health_services`) & Artikel Kesehatan (`health_articles`) |
| Dosen Pengampu | Arifin Noor Asyikin |
| URL Online (Vercel) | [https://pusat-kesehatan-kampus.vercel.app](https://pusat-kesehatan-kampus.vercel.app) |
| Repository GitHub | [https://github.com/roesnadila/pusat-kesehatan-kampus](https://github.com/roesnadila/pusat-kesehatan-kampus) |

---

## Teknologi Wajib

- **Backend**: Laravel 13 (`v13.49.0`) + PHP 8.3 (`8.3.35`)
- **Frontend**: Blade Template + Tailwind CSS v4 + Alpine.js + Vite 8
- **Font**: `Plus Jakarta Sans`
- **Database Lokal**: MySQL 8.0 / MariaDB (XAMPP / Laragon)
- **Database Produksi**: PostgreSQL via Supabase (**Data API nonaktif**)
- **Media Storage Produksi**: Supabase Storage (via `league/flysystem-aws-s3-v3`, disk `s3`)
- **Deployment**: Vercel (`vercel-php@0.7.4`)
- **Version Control**: Git & GitHub
- **Desain & AI Tooling**: Google Stitch + Stitch MCP (`design/`), OpenCode `v2.5.1`, Antigravity IDE

Daftar lengkap pustaka tercatat pada [`libraries.txt`](libraries.txt).

---

## Fitur yang Sudah Selesai

### A. Halaman Publik
- **Beranda (`/`)**: Navbar sticky responsif, hero slider dinamis (`hero_slides`), sambutan Kepala Pusat Kesehatan, layanan kesehatan unggulan, jadwal layanan terbaru (`health_services`), artikel kesehatan terbaru (`health_articles`), fasilitas kesehatan (`facilities`), pengumuman (`announcements`), CTA darurat, dan footer rapi.
- **Profil (`/profil`)**: Sejarah, visi & misi, tujuan pelayanan, dan struktur organisasi.
- **Layanan Kesehatan (`/layanan` & `/layanan/{slug}`)** — *Modul Khusus*: Pencarian, dropdown filter hari & status, pill filter hari cepat (*Revisi 1 Stitch*), statistik ringkas, badge status Aktif/Tidak Aktif, paginasi, dan halaman detail.
- **Artikel Kesehatan (`/artikel` & `/artikel/{slug}`)** — *Modul Khusus*: Artikel unggulan, pencarian kata kunci, filter kategori, grid 3 kolom, paginasi, dan halaman detail lengkap + artikel terkait.
- **Fasilitas (`/fasilitas`)**: Foto, deskripsi, lokasi, kapasitas, dan paginasi.
- **Pengumuman (`/pengumuman` & `/pengumuman/{slug}`)**: Pencarian, penanda penting, paginasi, dan detail.
- **Kontak (`/kontak`)**: Alamat, telepon & darurat P3K, email resmi, jam operasional, panduan kunjungan.

### B. Dashboard Admin & RBAC (`/admin`)
- **Autentikasi**: Login (`/login`), logout (`POST /logout`), session regeneration, proteksi CSRF, hashing password Laravel.
- **Dua Role**:
  - **Admin (`admin`)**: Akses penuh seluruh modul termasuk Manajemen Pengguna (`/admin/users`), Hero Slide (`/admin/hero-slides`), dan Manajemen Gambar (`/admin/media`).
  - **Editor (`editor`)**: Mengelola `health_services`, `health_articles`, `announcements`, `facilities`, dan profil sendiri. **Wajib ditolak HTTP 403 Forbidden** saat membuka `/admin/users*`, `/admin/hero-slides*`, dan `/admin/media*`.
- **Upload Gambar Aman**: Validasi `image|mimes:jpg,jpeg,png,webp|max:2048`, preview langsung Alpine.js, hapus file lama saat diganti atau record dihapus, abstraksi disk `public` (lokal) ↔ `s3` (Supabase Storage) via `App\Support\MediaStorage`.

---

## Struktur Direktori Dokumentasi & Desain

- `docs/PRD.md` — Product Requirements Document
- `AGENTS.md` — Aturan arsitektur & keamanan untuk agen AI
- `docs/prompt-desain.md` — Prompt desain Google Stitch
- `docs/revisi-desain.md` — Catatan iterasi dan 2 revisi desain Stitch
- `docs/prompt-frontend.md` — Prompt implementasi frontend Blade
- `docs/prompt-backend.md` — Prompt implementasi backend Laravel 13
- `docs/panduan-laporan-dan-video.md` — Panduan laporan PDF, checklist screenshot, dan naskah video 5–8 menit
- `design/` — Ekspor HTML dari Google Stitch via Stitch MCP
- `libraries.txt` — Daftar seluruh pustaka/dependensi

---

## Instalasi Lokal (Windows / Laragon / MySQL)

1. Pastikan menggunakan **PHP 8.3+**:
   ```powershell
   $php = "C:\laragon\bin\php\php-8.3.35-Win32-vs16-x64\php.exe"
   & $php -v
   ```
2. Salin `.env.example` ke `.env`, lalu sesuaikan database MySQL lokal:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pusat_kesehatan_kampus
   DB_USERNAME=root
   DB_PASSWORD=
   MEDIA_DISK=public
   ```
3. Buat database MySQL `pusat_kesehatan_kampus` di Laragon/phpMyAdmin.
4. Instal dependensi & bangun aset:
   ```powershell
   & $php -d extension=zip "C:\ProgramData\ComposerSetup\bin\composer.phar" install
   npm install
   npm run build
   ```
5. Siapkan app key, symlink storage, migrasi, dan seeder:
   ```powershell
   & $php artisan key:generate
   & $php artisan storage:link
   & $php artisan migrate --seed
   ```
6. Jalankan server lokal:
   ```powershell
   & $php artisan serve
   ```
   Buka `http://127.0.0.1:8000`.

---

## Akun Uji Lokal (Seeder)

> **Peringatan Keamanan**: Akun di bawah ini hanya untuk pengujian lokal. Untuk produksi online di Vercel, override `SEED_ADMIN_PASSWORD` dan `SEED_EDITOR_PASSWORD` melalui environment variable atau ubah password langsung setelah login.

| Role | Email | Password Default Lokal | Hak Akses |
| --- | --- | --- | --- |
| Admin | `admin@puskesmas-kampus.test` | `AdminKampus#32` | Seluruh modul termasuk `/admin/users`, `/admin/hero-slides`, `/admin/media` |
| Editor | `editor@puskesmas-kampus.test` | `EditorKampus#32` | Konten & modul khusus (`layanan`, `artikel`, `pengumuman`, `fasilitas`, `profil`); HTTP 403 di manajemen pengguna |

---

## Pengujian Otomatis (`php artisan test`)

```powershell
& "C:\laragon\bin\php\php-8.3.35-Win32-vs16-x64\php.exe" artisan test
```

Suite pengujian (`tests/Feature/`) mencakup:
1. `PublicPagesTest` — Seluruh halaman publik HTTP 200, draft tidak tampil di publik, pencarian & filter layanan/artikel bekerja.
2. `AuthenticationAndRbacTest` — Guest diarahkan ke `/login`, Admin berhasil login ke dashboard, akun nonaktif ditolak, **Editor mendapat HTTP 403 Forbidden** di `/admin/users`, `/admin/hero-slides`, `/admin/media`, serta proteksi anti-hapus diri sendiri Admin.
3. `HealthServiceCrudTest` — CRUD lengkap jadwal layanan (`health_services`), validasi server & slug unik, akses Editor.
4. `HealthArticleCrudTest` — Upload gambar artikel, penghapusan file lama saat diganti/dihapus, dan penolakan file non-gambar.

---

## Panduan Migrasi Supabase (PostgreSQL + Storage) & Deployment Vercel

### 1. Siapkan Supabase (Tugas 10)
1. Buat proyek baru di [supabase.com](https://supabase.com) (region `ap-southeast-1` / Singapore).
2. Buka **Project Settings → Data API** → **Nonaktifkan Data API** (*Disable Data API*) dan simpan screenshot sebagai bukti.
3. Buka **Storage** → buat bucket publik baru bernama `pusat-kesehatan-media`.
4. Buka **Storage Settings → S3 Access Keys** → buat Access Key & Secret Key (jangan simpan ke Git!).
5. Buka **Connect → Session Pooler** → catat host, port (`5432`), database (`postgres`), dan username (`postgres.<PROJECT_REF>`).

### 2. Migrasi Database & Media ke Supabase (Tugas 11)
Jalankan dari terminal lokal dengan mengisi environment variable sesi (atau sementara di `.env` lokal yang **tidak** di-commit):
```powershell
& $php artisan migrate --seed --force
& $php artisan media:sync-storage --disk=s3
```

### 3. Deploy ke Vercel (Tugas 12)
1. Push repository ke GitHub (pastikan `.env` tidak ikut ter-commit).
2. Import repository di [vercel.com](https://vercel.com).
3. Tambahkan **Environment Variables** di Vercel Dashboard:
   - `APP_KEY` (dari `php artisan key:generate --show`)
   - `APP_URL` (`https://<nama-proyek>.vercel.app`)
   - `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT=5432`, `DB_DATABASE=postgres`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE=require`
   - `MEDIA_DISK=s3`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_URL`, `AWS_USE_PATH_STYLE_ENDPOINT=true`
4. Klik **Deploy**, lalu uji seluruh halaman publik, HTTPS, login Admin/Editor, 403 Editor di `/admin/users`, serta CRUD online.

---

## Checklist 12 Tugas UAS

| No | Tugas | Status |
| --- | --- | --- |
| 1 | PRD di `docs/PRD.md` | Selesai dan sudah diuji |
| 2 | `AGENTS.md` dan `docs/prompt-desain.md` | Selesai dan sudah diuji |
| 3 | Akun & proyek Google Stitch | Selesai (screenshot daftar proyek perlu diambil manual) |
| 4 | Desain Stitch + minimal 2 kali revisi | Selesai — **3 revisi tercatat** (`docs/revisi-desain.md`; screenshot UI perlu diambil manual) |
| 5 | API Key Stitch (disamarkan) | Menunggu screenshot manual pengguna (jangan taruh di repo) |
| 6 | MCP Stitch & ekspor ke `design/` | Selesai — **12 file HTML** diekspor di `design/` (`docs/bukti-stitch-mcp.json`) |
| 7 | OpenCode (`v2.5.1`), Laravel 13 (`v13.49.0`), & Git | Selesai — pushed ke [GitHub](https://github.com/roesnadila/pusat-kesehatan-kampus) |
| 8 | Prompt frontend & halaman publik | Selesai dan sudah diuji (desktop 1366 px & mobile 360 px) |
| 9 | Prompt backend, migration, auth, RBAC, CRUD & feature test | Selesai dan sudah diuji (`MySQL 8.0.30` & `php artisan test` 14/14 PASS) |
| 10 | Proyek Supabase & Data API nonaktif | Selesai — `pusat-kesehatan-media` (`rgctbofxjxrtrixtcepv`), Data API **nonaktif**, bukti `docs/screenshots/14-supabase-dashboard-data-api-off.png` |
| 11 | Migrasi MySQL → PostgreSQL Supabase & Storage | Selesai dan teruji — 14 tabel PostgreSQL aktif, 14 gambar di bucket publik `pusat-kesehatan-media/seed/`, bukti `docs/screenshots/16-supabase-storage-bucket.png` |
| 12 | Deploy ke Vercel & uji online | Selesai dan teruji — live di [https://pusat-kesehatan-kampus.vercel.app](https://pusat-kesehatan-kampus.vercel.app) (publik, Admin, Editor 403, CRUD & Storage S3 teruji), bukti `docs/screenshots/17-vercel-live-url.png` |
