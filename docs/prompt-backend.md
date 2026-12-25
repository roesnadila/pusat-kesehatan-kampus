# Prompt Backend — Portal Pusat Kesehatan Kampus (Project 32)

Prompt ini disusun berdasarkan `docs/PRD.md` untuk membangun database, autentikasi, otorisasi role (RBAC), CRUD dashboard admin/editor, manajemen media gambar, validasi server-side, keamanan, dan pengujian otomatis pada **Laravel 13**.

## Instruksi Implementasi Backend
> Bangun backend lengkap untuk Portal Pusat Kesehatan Kampus (Project 32) di Laravel 13 (PHP 8.3+) yang kompatibel dengan **MySQL (lokal)** dan **PostgreSQL Supabase (produksi)**:
>
> 1. **Skema Database (Migrations, Models, Factories, Seeders)** — 5 tabel utama selain `users`:
>    - `users`: tambah kolom `role` (`admin` / `editor`, default `editor`) dan `is_active` (boolean, default `true`).
>    - `health_services` (modul khusus): `id`, `name`, `slug` (unique), `description`, `staff_name`, `staff_role`, `service_day`, `start_time`, `end_time`, `location`, `extension`, `status` (`active`/`inactive`), `created_by` FK, timestamps.
>    - `health_articles` (modul khusus): `id`, `title`, `slug` (unique), `category`, `excerpt`, `content`, `image`, `author_id` FK, `published_at`, `status` (`draft`/`published`), timestamps.
>    - `announcements`: `id`, `title`, `slug` (unique), `summary`, `content`, `image`, `is_pinned`, `published_at`, `status`, `created_by` FK, timestamps.
>    - `facilities`: `id`, `name`, `slug` (unique), `description`, `location`, `capacity`, `image`, `is_active`, `sort_order`, timestamps.
>    - `hero_slides`: `id`, `title`, `subtitle`, `image`, `cta_label`, `cta_url`, `sort_order`, `is_active`, timestamps.
>    - Hindari sintaks khusus MySQL (seperti `ENUM` atau `LIKE` case-sensitive mentah); gunakan `LOWER(...) LIKE ?` agar pencarian bekerja identik di MySQL, SQLite (testing), dan PostgreSQL.
>
> 2. **Seeder Realistis** (`DatabaseSeeder`):
>    - 1 akun **Admin** (`admin@puskesmas-kampus.test`) dan 1 akun **Editor** (`editor@puskesmas-kampus.test`) dengan password uji yang terdokumentasi di `README.md` (jangan gunakan password produksi).
>    - 8 jadwal layanan kesehatan (`health_services`), 6 artikel kesehatan (`health_articles`, minimal 5 published + 1 draft), 4 pengumuman (`announcements`), 4 fasilitas (`facilities`), 3 hero slide (`hero_slides`).
>
> 3. **Autentikasi & Otorisasi RBAC**:
>    - Login (`GET /login`, `POST /login`) dan Logout (`POST /logout`) dengan session regeneration & CSRF protection.
>    - Middleware `auth` melindungi seluruh `/admin/*` (guest diarahkan ke `/login`).
>    - Middleware `EnsureUserHasRole` (`role:admin`) melindungi `/admin/users*`, `/admin/hero-slides*`, dan `/admin/media*` sehingga akun `editor` wajib mendapat **HTTP 403 Forbidden**.
>    - Akun `editor` diizinkan mengelola: `health_services`, `health_articles`, `announcements`, `facilities`, dan profil sendiri.
>
> 4. **Dashboard Admin (`/admin`)**:
>    - Sesuai **Revisi 2 Stitch**: sidebar biru gelap `#0C4A6E`, badge role `ADMIN`/`EDITOR`, penanda badge mini `ADMIN` di kelompok Sistem, kartu statistik, ringkasan status layanan aktif vs tidak aktif, artikel berdasarkan kategori + ringkasan Terbit vs Draft, tabel jadwal layanan terbaru + tombol `+ Tambah Layanan`, dan daftar artikel terbaru + tombol `+ Tulis Artikel`.
>    - CRUD penuh + pencarian + filter + paginasi + validasi server + slug unik otomatis untuk:
>      - `/admin/layanan` (`health_services`)
>      - `/admin/artikel` (`health_articles`)
>      - `/admin/pengumuman` (`announcements`)
>      - `/admin/fasilitas` (`facilities`)
>      - `/admin/hero-slides` (`hero_slides` — Admin only)
>      - `/admin/media` (Manajemen gambar terpusat — Admin only)
>      - `/admin/users` (Manajemen pengguna & role — Admin only, proteksi cegah hapus diri sendiri)
>      - `/admin/profil` (Update nama, email, ganti password)
>
> 5. **Media & Keamanan Upload**:
>    - Buat helper `App\Support\MediaStorage` berbasis `Storage::disk(config('filesystems.media_disk'))` (default `public` di lokal, `s3` untuk Supabase Storage di produksi).
>    - Validasi file gambar (`image`, `mimes:jpg,jpeg,png,webp`, `max:2048`).
>    - Hapus file lama dari disk ketika gambar diganti atau record dihapus (jika bukan file seed default yang dipakai ulang atau saat record dihapus penuh).
>
> 6. **Feature Tests (`tests/Feature/`)**:
>    - Minimal 5 test wajib (buat lebih lengkap):
>      1. Halaman publik dapat diakses (HTTP 200) & draft tidak tampil di publik.
>      2. Admin berhasil login & melihat dashboard statistik.
>      3. Guest ditolak ketika mengakses `/admin` (redirect ke `/login`).
>      4. Admin dapat menambah, melihat, mengedit, dan menghapus data `health_services` (termasuk validasi & slug unik).
>      5. Editor mendapat **HTTP 403 Forbidden** saat mengakses `/admin/users` (dan `/admin/hero-slides`, `/admin/media`).
>      6. Editor dapat mengelola jadwal layanan & artikel kesehatan.
>      7. Pencarian artikel & filter layanan bekerja dengan benar.
>      8. Upload gambar artikel menyimpan file ke disk dan menghapus file lama saat diganti/dihapus.
>    - Jalankan `php artisan test` dan pastikan seluruh test PASS 100%.
