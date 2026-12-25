# Panduan Bahan Laporan PDF & Video Simulasi (5–8 Menit)

Dokumen ini disusun untuk memudahkan penyusunan laporan akhir dan video demo sesuai `Soal UAS WEB 3C TI.docx`.

## 1. Penamaan & Isi Laporan PDF
- **Nama file yang disarankan**: `Laporan_UAS_WEB_ROESNADILA_RIZKYAH_C030325136.pdf` *(sesuaikan kembali NIM bila berbeda).*
- **Struktur Bab Laporan**:
  1. **Sampul & Identitas**: Mata kuliah WEB, Dosen Pengampu Arifin Noor Asyikin, Nama Roesnadila Rizkyah, No. Absen / Project 32, Institusi Pusat Kesehatan Kampus.
  2. **Ringkasan Proyek & Modul Khusus**: Tujuan portal, modul khusus *Jadwal Layanan* (`health_services`) & *Artikel Kesehatan* (`health_articles`), stack wajib (Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL, PostgreSQL Supabase, Supabase Storage, Vercel).
  3. **Tugas 1 — PRD (`docs/PRD.md`)**: Lampirkan ringkasan ruang lingkup, tabel database, RBAC, dan kriteria selesai.
  4. **Tugas 2 — `AGENTS.md` & `docs/prompt-desain.md`**: Cuplikan aturan agen dan prompt desain.
  5. **Tugas 3–5 — Google Stitch**:
     - Tangkapan layar halaman daftar proyek Stitch (`Portal Pusat Kesehatan Kampus (Project 32)`).
     - Tangkapan layar seluruh desain + bukti **2 kali revisi** (mengacu `docs/revisi-desain.md`).
     - Tangkapan layar halaman Stitch API Key dengan **key disamarkan**.
  6. **Tugas 6 — Stitch MCP & Ekspor `design/`**: Hasil perintah `list_projects` dan screenshot isi folder `design/`.
  7. **Tugas 7 — OpenCode, Laravel 13, & Git**: Screenshot hasil `opencode --version` (`v2.5.1`), `php -v` (`8.3.35`), `php artisan --version` (`13.49.0`), dan repositori GitHub.
  8. **Tugas 8 — Prompt Frontend & Halaman Publik**: Ringkasan `docs/prompt-frontend.md` + screenshot seluruh halaman publik pada **1366 px (desktop)** dan **360 px (mobile)**.
  9. **Tugas 9 — Prompt Backend, Database, RBAC, CRUD & Testing**: Ringkasan `docs/prompt-backend.md`, struktur migrasi & seeder, screenshot login/dashboard/CRUD/HTTP 403 Editor, dan hasil `php artisan test`.
  10. **Tugas 10 — Proyek Supabase**: Screenshot dashboard proyek Supabase dan bukti **Data API Nonaktif**.
  11. **Tugas 11 — Migrasi PostgreSQL & Supabase Storage**: Screenshot tabel di Table Editor, output `php artisan migrate --seed`, dan file gambar di bucket Supabase Storage.
  12. **Tugas 12 — Deployment Vercel & Pengujian Online**: URL Vercel aktif, link GitHub, bukti uji fitur publik & admin/editor online (akun uji dikirim **terpisah**, jangan ditulis password asli di PDF publik).

---

## 2. Daftar Screenshot Wajib di `docs/screenshots/`
- [ ] `01-stitch-projects.png` — Halaman daftar proyek Google Stitch
- [ ] `02-stitch-revisi-1.png` — Halaman Jadwal Layanan (sebelum/sesudah Revisi 1)
- [ ] `03-stitch-revisi-2.png` — Dashboard Admin (sebelum/sesudah Revisi 2)
- [ ] `04-stitch-api-key-masked.png` — API Key Stitch **disamarkan**
- [ ] `05-desktop-1366-beranda.png` — Beranda 1366 px
- [ ] `06-desktop-1366-layanan.png` — Jadwal Layanan 1366 px
- [ ] `07-desktop-1366-artikel.png` — Artikel Kesehatan 1366 px
- [ ] `08-mobile-360-beranda.png` — Beranda 360 px
- [ ] `09-mobile-360-layanan.png` — Jadwal Layanan 360 px
- [ ] `10-admin-dashboard.png` — Dashboard Admin
- [ ] `11-admin-crud-layanan.png` — Form/tabel CRUD Jadwal Layanan
- [ ] `12-editor-403-users.png` — Halaman HTTP 403 Forbidden saat Editor membuka `/admin/users`
- [ ] `13-phpunit-pass.png` — Output `php artisan test` lulus semua
- [ ] `14-supabase-dashboard-data-api-off.png` — Dashboard Supabase (Data API nonaktif)
- [ ] `15-supabase-table-editor.png` — Table Editor PostgreSQL
- [ ] `16-supabase-storage-bucket.png` — Bucket gambar di Supabase Storage
- [ ] `17-vercel-live-url.png` — Halaman website online di URL Vercel

---

## 3. Naskah Video Simulasi YouTube (Durasi Target: 6–7 Menit)

| Waktu | Segmen | Poin yang Ditunjukkan |
| --- | --- | --- |
| 0:00 – 0:45 | **Pembukaan** | Perkenalan nama, NIM, Project 32 (Portal Pusat Kesehatan Kampus), modul khusus *Jadwal Layanan & Artikel Kesehatan*, dan arsitektur singkat. |
| 0:45 – 1:45 | **PRD, Stitch & MCP** | Tunjukkan `docs/PRD.md`, `AGENTS.md`, proyek Stitch dengan 2 revisi (`docs/revisi-desain.md`), serta hasil ekspor di `design/`. |
| 1:45 – 3:00 | **Tour Halaman Publik (Desktop & Mobile)** | Jelajahi URL Vercel online: Beranda (slider hero, sambutan, jadwal, artikel, fasilitas, pengumuman), Profil, Layanan (coba filter pill hari & pencarian + detail), Artikel (pencarian, kategori, detail), Fasilitas, Pengumuman, Kontak, lalu resize/DevTools ke **360 px**. |
| 3:00 – 4:15 | **Login Admin & CRUD Modul Khusus** | Login sebagai **Admin**, tampilkan statistik dashboard, tambah/edit/hapus jadwal layanan (`health_services`), upload gambar artikel baru (`health_articles`), verifikasi tampil di halaman publik & gambar tersimpan di Supabase Storage. |
| 4:15 – 5:15 | **RBAC Editor & Pengujian Keamanan** | Logout, login sebagai **Editor**, buka `/admin/layanan` (berhasil), lalu buka `/admin/users` → tunjukkan **HTTP 403 Forbidden**. |
| 5:15 – 6:15 | **Penjelasan Kode & Testing** | Tunjukkan singkat `EnsureUserHasRole.php`, `MediaStorage.php`, migration kompatibel PostgreSQL, dan hasil `php artisan test`. |
| 6:15 – 6:45 | **Supabase, Vercel & Penutup** | Tunjukkan sekilas Table Editor Supabase (Data API nonaktif), Supabase Storage, repositori GitHub bersih tanpa `.env`, lalu penutup. |

- Status upload YouTube: **Unlisted** atau **Public**.
