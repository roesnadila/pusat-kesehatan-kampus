# PRD — Portal Pusat Kesehatan Kampus (Project 32)

## 1. Identitas Proyek

| Atribut | Nilai |
| --- | --- |
| Mata Kuliah | Praktik Web (Semester III — Teknik Informatika) |
| Dosen Pengampu | Arifin Noor Asyikin |
| Nama Mahasiswa | Roesnadila Rizkyah |
| Nomor Absen / Project | 32 |
| Nama Institusi | Pusat Kesehatan Kampus |
| Nama Website | Portal Pusat Kesehatan Kampus |
| Modul Khusus | Jadwal Layanan dan Artikel Kesehatan |
| Tabel Modul Khusus | `health_services` (didampingi `health_articles`) |
| Stack Wajib | Laravel 13, PHP 8.3+, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase (online), Supabase Storage, Vercel, Git & GitHub |

---

## 2. Latar Belakang & Tujuan

Pusat Kesehatan Kampus membutuhkan sebuah portal informasi berbasis web yang fokus sepenuhnya pada pelayanan kesehatan bagi mahasiswa dan civitas akademika — bukan portal universitas atau politeknik umum.

Tujuan sistem:
1. Menyediakan informasi layanan kesehatan, jadwal praktik dokter/petugas kesehatan, lokasi, dan status keaktifan layanan secara real-time dari database.
2. Menyediakan artikel edukasi kesehatan yang terstruktur, berkategori, memiliki halaman detail berbasis slug unik, dan dapat dicari oleh pengunjung.
3. Menampilkan profil pusat kesehatan (sejarah, visi-misi, tujuan pelayanan, struktur organisasi), fasilitas kesehatan, pengumuman, dan informasi kontak operasional.
4. Menyediakan dashboard admin/editor yang aman dengan pemisahan hak akses (RBAC) untuk mengelola seluruh konten, pengguna, dan media gambar.
5. Menjalankan aplikasi secara end-to-end dari lokal (MySQL) hingga online (PostgreSQL Supabase + Supabase Storage + Vercel) dengan pengujian otomatis (PHPUnit/Pest Feature Tests).

---

## 3. Target Pengguna & Peran (Roles)

| Peran | Deskripsi | Hak Akses Utama |
| --- | --- | --- |
| **Pengunjung Publik** | Mahasiswa, dosen, tenaga kependidikan | Melihat seluruh halaman publik, mencari artikel kesehatan, melihat filter/jadwal layanan, membaca detail artikel/layanan/pengumuman. |
| **Admin (`admin`)** | Kepala/Pengelola TI Pusat Kesehatan Kampus | Akses penuh seluruh dashboard: statistik, manajemen pengguna & role, jadwal layanan, artikel kesehatan, pengumuman, fasilitas, hero slide & media gambar, serta profil sendiri. |
| **Editor (`editor`)** | Staf administrasi/humas kesehatan kampus | Akses terbatas sesuai PRD: mengelola jadwal layanan (`health_services`), artikel kesehatan (`health_articles`), pengumuman (`announcements`), fasilitas (`facilities`), serta profil sendiri. **Ditolak (HTTP 403 Forbidden)** saat mengakses manajemen pengguna (`users`), hero slides, dan manajemen galeri gambar sistem. |

---

## 4. Ruang Lingkup Fitur

### 4.1 Halaman Publik
1. **Beranda (`/`)**
   - Navbar responsif (desktop & mobile 360 px) dengan identitas *Pusat Kesehatan Kampus*.
   - Hero section / slider dinamis dari tabel `hero_slides` (fallback rapi bila kosong).
   - Sambutan Kepala Pusat Kesehatan.
   - Ringkasan informasi layanan kesehatan unggulan.
   - Jadwal layanan terbaru/aktif dari tabel `health_services`.
   - Artikel kesehatan terbaru yang berstatus `published` dari tabel `health_articles`.
   - Ringkasan fasilitas kesehatan dari tabel `facilities`.
   - Pengumuman terbaru dari tabel `announcements`.
   - Footer rapi berisi ringkasan institusi, tautan cepat, kontak darurat/operasional.
2. **Profil (`/profil`)**
   - Sejarah Pusat Kesehatan Kampus.
   - Visi dan Misi.
   - Tujuan Pelayanan.
   - Struktur Organisasi.
3. **Layanan Kesehatan (`/layanan`) & Detail (`/layanan/{slug}`)** — *Modul Khusus*
   - Daftar jenis layanan dari `health_services` dengan pencarian, filter hari/status, dan paginasi.
   - Menampilkan nama layanan, nama petugas/tenaga kesehatan, hari pelayanan, jam mulai–selesai, lokasi, keterangan, dan badge status (`Aktif` / `Tidak Aktif`).
   - Halaman detail layanan (`/layanan/{slug}`) menampilkan informasi lengkap, jadwal, lokasi, deskripsi, dan tombol kembali/layanan terkait.
4. **Artikel Kesehatan (`/artikel`) & Detail (`/artikel/{slug}`)** — *Modul Khusus*
   - Daftar artikel berstatus `published` dengan gambar, judul, ringkasan (`excerpt`), kategori, tanggal publikasi, pencarian kata kunci, filter kategori, dan paginasi.
   - Halaman detail artikel (`/artikel/{slug}`) menampilkan gambar, metadata lengkap, isi artikel, dan daftar artikel terkait.
5. **Fasilitas (`/fasilitas`)**
   - Daftar fasilitas kesehatan dengan foto, nama, lokasi/kapasitas, dan deskripsi lengkap (paginasi).
6. **Pengumuman (`/pengumuman`) & Detail (`/pengumuman/{slug}`)**
   - Daftar pengumuman resmi terbaru dari pusat kesehatan dengan pencarian & paginasi.
   - Halaman detail pengumuman berbasis slug unik.
7. **Kontak (`/kontak`)**
   - Alamat lengkap pusat kesehatan kampus.
   - Nomor telepon & kontak layanan darurat kampus.
   - Email resmi.
   - Jam operasional pelayanan.

### 4.2 Dashboard Admin (`/admin`)
- Autentikasi login (`/login`) & logout (`POST /logout`) menggunakan session Laravel + CSRF protection.
- Pengguna belum login yang mengakses `/admin` atau sub-halamannya diarahkan ke `/login`.
- **Dashboard Statistik (`/admin`)**: ringkasan jumlah jadwal layanan aktif/total, artikel terbit/draft, pengumuman, fasilitas, pengguna (khusus admin), tabel jadwal terbaru & artikel terbaru.
- **Manajemen Jadwal Layanan (`/admin/layanan`)** — Admin & Editor: CRUD lengkap, pencarian, filter status/hari, paginasi, validasi server, auto-generate slug unik.
- **Manajemen Artikel Kesehatan (`/admin/artikel`)** — Admin & Editor: CRUD lengkap, upload gambar (validasi tipe & ukuran, hapus gambar lama saat diganti/dihapus), pencarian, filter kategori/status, paginasi, slug unik, tanggal publikasi.
- **Manajemen Pengumuman (`/admin/pengumuman`)** — Admin & Editor: CRUD lengkap, slug unik, prioritas/status, upload lampiran gambar opsional, paginasi.
- **Manajemen Fasilitas (`/admin/fasilitas`)** — Admin & Editor: CRUD lengkap, upload foto fasilitas (hapus file lama saat diganti/dihapus), paginasi, slug unik.
- **Manajemen Hero Slide (`/admin/hero-slides`)** — Admin Only (Editor → 403): CRUD slide beranda, urutan tampil, status aktif, upload gambar banner.
- **Manajemen Gambar / Media (`/admin/media`)** — Admin Only (Editor → 403): Daftar terpusat gambar dari artikel, fasilitas, pengumuman, dan hero slides untuk inspeksi ukuran/disk & penghapusan aman (hanya file yatim/tidak terpakai atau reset gambar).
- **Manajemen Pengguna (`/admin/users`)** — Admin Only (Editor → **HTTP 403 Forbidden**): CRUD pengguna, pengaturan role (`admin` / `editor`), reset password opsional, proteksi agar admin tidak menghapus dirinya sendiri.
- **Profil Saya (`/admin/profil`)** — Admin & Editor: Edit nama, email, dan ganti password dengan validasi password saat ini.

---

## 5. Rancangan Database

Minimal 4 tabel utama selain `users`. Proyek ini menggunakan **5 tabel utama selain `users`**:

### 5.1 `users`
| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint PK | Auto increment |
| `name` | string(100) | Nama lengkap |
| `email` | string(150) unique | Email login |
| `email_verified_at` | timestamp nullable | Verifikasi email |
| `password` | string | Password ter-hash (bcrypt/Argon2) |
| `role` | string(20) default `'editor'` | `'admin'` atau `'editor'` |
| `is_active` | boolean default true | Status akun |
| `remember_token` | string nullable | Remember me |
| `created_at`, `updated_at` | timestamp | Timestamps |

### 5.2 `health_services` (Tabel Modul Khusus)
| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint PK | Auto increment |
| `name` | string(150) | Nama jenis layanan kesehatan |
| `slug` | string(180) unique | Slug unik untuk halaman detail publik |
| `description` | text | Keterangan lengkap layanan |
| `staff_name` | string(120) | Nama dokter / tenaga kesehatan |
| `staff_role` | string(100) nullable | Profesi (Dokter Umum, Dokter Gigi, Perawat, dll.) |
| `service_day` | string(100) | Hari pelayanan (mis. Senin – Jumat) |
| `start_time` | time | Jam mulai |
| `end_time` | time | Jam selesai |
| `location` | string(150) | Ruangan / gedung pelayanan |
| `status` | string(20) default `'active'` | `'active'` atau `'inactive'` |
| `created_by` | bigint FK nullable → `users.id` (nullOnDelete) | Pembuat data |
| `created_at`, `updated_at` | timestamp | Timestamps |

### 5.3 `health_articles`
| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint PK | Auto increment |
| `title` | string(200) | Judul artikel |
| `slug` | string(220) unique | Slug unik |
| `category` | string(80) | Kategori (Pencegahan, Gizi, Kesehatan Mental, P3K, dll.) |
| `excerpt` | text | Ringkasan singkat |
| `content` | longText | Isi artikel lengkap |
| `image` | string(255) nullable | Path file gambar di Storage |
| `author_id` | bigint FK nullable → `users.id` (nullOnDelete) | Penulis / penginput |
| `published_at` | timestamp nullable | Tanggal publikasi |
| `status` | string(20) default `'draft'` | `'draft'` atau `'published'` |
| `created_at`, `updated_at` | timestamp | Timestamps |

### 5.4 `announcements`
| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint PK | Auto increment |
| `title` | string(200) | Judul pengumuman |
| `slug` | string(220) unique | Slug unik |
| `summary` | text nullable | Ringkasan singkat |
| `content` | longText | Isi pengumuman |
| `image` | string(255) nullable | Gambar opsional di Storage |
| `is_pinned` | boolean default false | Tanda penting / disematkan |
| `published_at` | timestamp nullable | Tanggal tayang |
| `status` | string(20) default `'published'` | `'draft'` atau `'published'` |
| `created_by` | bigint FK nullable → `users.id` (nullOnDelete) | Pembuat |
| `created_at`, `updated_at` | timestamp | Timestamps |

### 5.5 `facilities`
| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint PK | Auto increment |
| `name` | string(150) | Nama fasilitas |
| `slug` | string(180) unique | Slug unik |
| `description` | text | Deskripsi fasilitas |
| `location` | string(150) nullable | Lokasi ruangan |
| `capacity` | string(80) nullable | Kapasitas / ketersediaan |
| `image` | string(255) nullable | Path foto fasilitas di Storage |
| `is_active` | boolean default true | Status tampil |
| `sort_order` | unsignedInteger default 0 | Urutan tampil |
| `created_at`, `updated_at` | timestamp | Timestamps |

### 5.6 `hero_slides`
| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint PK | Auto increment |
| `title` | string(160) | Judul utama banner |
| `subtitle` | text nullable | Subjudul / deskripsi pendek |
| `image` | string(255) nullable | Gambar banner di Storage |
| `cta_label` | string(60) nullable | Label tombol aksi |
| `cta_url` | string(255) nullable | Tujuan tautan tombol |
| `sort_order` | unsignedInteger default 0 | Urutan tampil |
| `is_active` | boolean default true | Status tampil |
| `created_at`, `updated_at` | timestamp | Timestamps |

---

## 6. Identitas Visual & UX

- **Tema**: Pusat Kesehatan Kampus yang bersih, ramah, modern, dan terpercaya.
- **Palet Warna**:
  - Biru Medis Primer: `#0369A1` / `#0284C7` (navigasi, aksen utama, tautan, header admin)
  - Hijau Kesehatan Sekunder: `#059669` / `#10B981` (badge aktif, status sehat, CTA pendukung, gradien halus biru–hijau)
  - Latar Utama: `#FFFFFF` (putih bersih) dan `#F8FAFC` / `#F0F9FF` (permukaan kartu/section ringan)
  - Teks Utama: `#0F172A` (slate gelap) dan `#475569` (slate sekunder)
  - Status Bahaya/Nonaktif: `#DC2626` (merah lembut untuk peringatan/hapus)
- **Tipografi**: `Plus Jakarta Sans` (mudah dibaca di desktop dan mobile).
- **Responsivitas**: Diuji rapi tanpa overflow horizontal pada lebar **360 px** (mobile) dan **1366 px** (desktop).

---

## 7. Keamanan & Validasi

1. Seluruh form menggunakan validasi server-side Laravel (Form Request / `$request->validate()`).
2. CSRF token wajib pada seluruh form `POST`, `PUT`, `PATCH`, `DELETE`.
3. Password disimpan dengan `Hash::make()` (cast `hashed`).
4. Middleware `auth` melindungi seluruh route `/admin/*`.
5. Middleware `role:admin` melindungi `/admin/users*`, `/admin/hero-slides*`, dan `/admin/media*` sehingga user dengan role `editor` menerima **HTTP 403 Forbidden**.
6. Slug unik divalidasi di server dan memiliki constraint `unique` di database (MySQL dan PostgreSQL).
7. Upload gambar dibatasi tipe (`jpg,jpeg,png,webp`) dan ukuran maksimal `2048 KB` (2 MB), disimpan via disk Laravel (`public` lokal, `s3`/Supabase Storage online).
8. File gambar lama otomatis dihapus dari Storage ketika diganti atau record dihapus.
9. Tidak ada `.env`, `APP_KEY`, password, atau API key yang di-commit ke GitHub.

---

## 8. Strategi Pengujian Otomatis

Minimal 5 Feature Test wajib dijalankan dengan `php artisan test` (seluruhnya harus PASS):
1. Seluruh halaman publik (`/`, `/profil`, `/layanan`, `/layanan/{slug}`, `/artikel`, `/artikel/{slug}`, `/fasilitas`, `/pengumuman`, `/pengumuman/{slug}`, `/kontak`) mengembalikan HTTP 200.
2. Admin berhasil login ke `/admin` dan melihat dashboard statistik.
3. Pengguna belum login (guest) ditolak dan diarahkan ke `/login` saat mengakses `/admin` dan resource admin.
4. Admin dapat menambah, melihat, mengubah, dan menghapus jadwal layanan (`health_services`) termasuk validasi input & slug unik.
5. Editor menerima **HTTP 403 Forbidden** saat mengakses halaman manajemen pengguna (`/admin/users`).
6. Pengujian tambahan: Editor dapat mengelola `health_services` dan `health_articles`, pencarian artikel publik bekerja, upload gambar artikel & penghapusan file lama berfungsi, serta halaman draft tidak tampil di publik.

---

## 9. Deployment & Migrasi Online

1. **Lokal**: MySQL 8.0 / MariaDB + `FILESYSTEM_DISK=public` + Vite build.
2. **Supabase**: Buat proyek baru, **nonaktifkan Data API** sesuai instruksi dosen, jalankan `migrate --seed` ke PostgreSQL Supabase, buat bucket public Supabase Storage (akses S3-compatible).
3. **Git & GitHub**: Push kode bersih tanpa `.env`/secret.
4. **Vercel**: Deploy menggunakan runtime PHP serverless (`api/index.php`, `vercel.json`), set seluruh environment variables di dashboard Vercel, pastikan HTTPS, asset CSS/JS, login admin/editor, dan CRUD online berjalan normal.

---

## 10. Kriteria Selesai (Definition of Done)

- [ ] Seluruh 12 tahapan praktikum memiliki bukti pengerjaan nyata (tidak direkayasa).
- [ ] PRD, `AGENTS.md`, prompt desain/frontend/backend, dan catatan revisi tersimpan di `docs/`.
- [ ] Desain Google Stitch diekspor ke `design/` dengan minimal 2 revisi tercatat.
- [ ] Proyek Laravel 13 berjalan dengan PHP 8.3+, database 5+ tabel selain `users`, dan data seeder lengkap.
- [ ] Seluruh halaman publik & dashboard admin terhubung database nyata, responsif di 360 px & 1366 px.
- [ ] Hak akses Admin vs Editor berjalan benar (Editor 403 di manajemen pengguna).
- [ ] `php artisan test` lulus 100% (minimal 5 feature tests).
- [ ] Migrasi ke PostgreSQL Supabase + Supabase Storage berhasil (Data API nonaktif).
- [ ] URL Vercel online aktif dan seluruh fitur utama teruji di internet.
- [ ] `libraries.txt`, `README.md`, dan bahan laporan PDF/video simulasi 5–8 menit siap digunakan.
