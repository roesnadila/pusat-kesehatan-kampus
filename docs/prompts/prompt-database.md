# Prompt Database, Migrasi Supabase PostgreSQL & Storage — Project 32

Dokumen ini mencatat prompt dan instruksi terstruktur yang digunakan pada tahap **database lokal (MySQL)**, **migrasi ke PostgreSQL Supabase**, dan **konfigurasi Supabase Storage (S3-compatible)**. **Tidak ada password, S3 Secret Key, atau kredensial asli yang dicantumkan.**

## 1. Prompt Rancangan Skema & Kompatibilitas Lintas Database
> Rancang migration, model, factory, dan seeder Laravel 13 untuk Portal Pusat Kesehatan Kampus (Project 32) dengan minimal 4 tabel utama selain `users`, yaitu:
> - `users` (tambahkan kolom `role` string `admin`/`editor`, `is_active` boolean, `phone` nullable)
> - `health_services` (tabel modul khusus: `id`, `name`, `slug` unik, `description`, `staff_name`, `staff_role`, `service_day`, `start_time`, `end_time`, `location`, `extension`, `status`, `created_by` FK, timestamps)
> - `health_articles` (`id`, `title`, `slug` unik, `category`, `excerpt`, `content`, `image`, `author_id` FK, `published_at`, `status`, timestamps)
> - `announcements` (`id`, `title`, `slug` unik, `summary`, `content`, `image`, `is_pinned`, `published_at`, `status`, `created_by` FK, timestamps)
> - `facilities` (`id`, `name`, `slug` unik, `description`, `location`, `capacity`, `image`, `is_active`, `sort_order`, timestamps)
> - `hero_slides` (`id`, `title`, `subtitle`, `image`, `cta_label`, `cta_url`, `sort_order`, `is_active`, timestamps)
>
> Pastikan seluruh migration dan query pencarian kompatibel dengan **MySQL 8.0 (lokal)**, **SQLite (PHPUnit)**, dan **PostgreSQL (Supabase produksi)**. Hindari tipe kolom `ENUM` khusus MySQL dan gunakan ekspresi `LOWER(...) LIKE ?` untuk pencarian case-insensitive.

## 2. Prompt Persiapan Proyek Supabase & Keamanan Data API
> Periksa proyek Supabase aktif **`pusat-kesehatan-media`** (`rgctbofxjxrtrixtcepv`, region `ap-southeast-1`):
> 1. Pastikan **Table Editor** (`public`) aman sebelum migrasi (tidak menghapus data pengguna yang sudah ada).
> 2. Pastikan fitur **Data API** dalam keadaan **NONAKTIF (OFF)** sesuai ketentuan dosen, sehingga tidak ada endpoint REST publik `/rest/v1/` yang mengekspos tabel database.
> 3. Catat detail **Session Pooler** non-rahasia (`host`, `port`, `database`, `username`) untuk koneksi PostgreSQL Laravel (`DB_SSLMODE=require`).
> 4. Buat bucket publik **`pusat-kesehatan-media`** pada **Supabase Storage** (`Public: ON`).
> 5. Siapkan endpoint protokol S3 (`https://<PROJECT_REF>.storage.supabase.co/storage/v1/s3`) dan arahkan `MEDIA_DISK=s3` melalui `league/flysystem-aws-s3-v3`.
> 6. Jangan pernah meminta atau mencetak password database maupun S3 Secret Access Key di chat atau Git.

## 3. Prompt Migrasi Data & Sinkronisasi Media
> 1. Uji koneksi PostgreSQL Supabase menggunakan file lokal `.env.production` (terabaikan oleh `.gitignore`).
> 2. Jalankan migrasi dan seeder produksi dengan aman:
>    ```powershell
>    php artisan migrate --seed --force --env=production
>    ```
> 3. Unggah seluruh 14 aset gambar lokal (`public/images/*.jpg`) ke bucket publik `pusat-kesehatan-media/seed/` di Supabase Storage menggunakan Artisan command `App\Console\Commands\SyncMediaToStorageCommand` (`php artisan media:sync-storage --disk=s3 --env=production`).
> 4. Verifikasi jumlah baris pada seluruh tabel (`users=2, health_services=8, health_articles=6, announcements=4, facilities=4, hero_slides=3`) dan pastikan URL publik gambar mengembalikan `HTTP 200 OK`.
> 5. Pastikan fallback password di `DatabaseSeeder.php` memeriksa string kosong (`is_string($pw) && $pw !== ''`) agar `env('SEED_ADMIN_PASSWORD')` kosong tidak menghasilkan hash string kosong.

## 4. Ringkasan Hasil Terverifikasi
- **MySQL 8.0.30 Lokal**: Database `pusat_kesehatan_kampus`, 9 migration sukses, data seed lengkap.
- **PostgreSQL Supabase**: 14 tabel aktif di schema `public`, Data API **Nonaktif**.
- **Supabase Storage**: 14 file `.jpg` terunggah di `pusat-kesehatan-media/seed/`, URL publik `HTTP 200 OK`.
