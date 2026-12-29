# Prompt Integrasi GitHub & Deployment Vercel — Project 32

Dokumen ini mencatat prompt, aturan keamanan, dan tahapan konfigurasi yang digunakan untuk **version control Git/GitHub**, **konfigurasi production Laravel 13 pada Vercel**, serta **pengujian online end-to-end**. **Tidak ada secret, token, password, atau `APP_KEY` yang dicantumkan.**

## 1. Prompt Keamanan Repository Git & GitHub
> 1. Audit seluruh file sebelum commit: pastikan `.env`, `.env.local`, `.env.production`, `.vercel`, `database/*.sqlite`, `vendor/`, dan `node_modules/` masuk `.gitignore`.
> 2. Pindai source code agar tidak ada API key, password produksi, `APP_KEY`, atau private key yang ter-commit.
> 3. Buat repository publik kosong di GitHub (`https://github.com/roesnadila/pusat-kesehatan-kampus`) dan push branch `main` dari lokal.
> 4. Konfirmasi hasil `git ls-files` hanya menampilkan `.env.example` (template kosong tanpa secret).

## 2. Prompt Konfigurasi Production Laravel 13 untuk Vercel
> Siapkan konfigurasi serverless PHP 8.3 untuk deployment Laravel 13 di Vercel:
> 1. Buat `api/index.php` yang menyiapkan direktori writable di `/tmp` (`/tmp/views`, `/tmp/storage/framework/*`, `/tmp/storage/logs`), mengarahkan `VIEW_COMPILED_PATH=/tmp/views`, lalu meneruskan request ke `public/index.php`.
> 2. Buat `vercel.json` dengan:
>    - `"buildCommand": "npm run build"`
>    - `"outputDirectory": "public"`
>    - `"functions": { "api/index.php": { "runtime": "vercel-php@0.7.4" } }`
>    - Routing statis untuk `/build/(.*)`, `/images/(.*)`, `/favicon.ico`, `/robots.txt`, serta fallback `/(.*) -> /api/index.php`.
>    - Env runtime serverless: `APP_ENV=production`, `APP_DEBUG=false`, `CACHE_STORE=array`, `SESSION_DRIVER=cookie`, `LOG_CHANNEL=stderr`, dan path cache ke `/tmp/*.php`.
> 3. Buat `.vercelignore` untuk mengecualikan `/docs`, `/design`, `/tests`, `/node_modules`, `/vendor`, `.env*`, dan file lokal tidak diperlukan.
> 4. Pastikan `bootstrap/app.php` memanggil `$middleware->trustProxies(at: '*')` dan `AppServiceProvider` memaksa skema HTTPS di environment production / Vercel.
> 5. Hapus `/public/build` dari `.gitignore` agar aset CSS/JS Vite terlayani mulus.

## 3. Prompt Pengiriman Environment Variables & Deployment
> 1. Login Vercel CLI (`vercel login`) melalui otorisasi perangkat di browser.
> 2. Hubungkan proyek lokal dengan Vercel (`vercel link --yes --project pusat-kesehatan-kampus`) dan tautkan ke repo GitHub `roesnadila/pusat-kesehatan-kampus`.
> 3. Kirim seluruh environment variables produksi dari `.env.production` lokal ke Vercel menggunakan stdin pipe (`vercel env add <KEY> production --force --sensitive` untuk `APP_KEY`, `DB_PASSWORD`, `AWS_ACCESS_KEY_ID`, dan `AWS_SECRET_ACCESS_KEY`) tanpa pernah menampilkan nilainya di log/chat.
> 4. Jalankan deployment produksi (`vercel --prod --yes`).

## 4. Prompt Pengujian Online End-to-End
> Uji langsung URL produksi `https://pusat-kesehatan-kampus.vercel.app`:
> 1. Cek seluruh 9 halaman publik pada desktop `1366 px` dan 3 halaman utama pada mobile `360 px` (HTTP 200, HTTPS/HSTS, CSS/JS 200, 0 error konsol, 0 gambar rusak, 0 overflow horizontal).
> 2. Cek bahwa gambar artikel/fasilitas/hero dimuat dari `rgctbofxjxrtrixtcepv.supabase.co/storage/v1/object/public/pusat-kesehatan-media/seed/...`.
> 3. Uji redirect guest `/admin` → `/login`, login Admin, Dashboard Statistik, CRUD nyata tambah layanan (`Uji Online Sementara`) → verifikasi tampil di `/layanan/uji-online-sementara` (HTTP 200) → hapus bersih melalui modal konfirmasi.
> 4. Cek halaman `/admin/media` menampilkan disk aktif `S3 (Supabase Storage)`.
> 5. Login sebagai Editor, cek `/admin/layanan` (HTTP 200), dan pastikan `/admin/users` mengembalikan **HTTP 403 Forbidden**.
