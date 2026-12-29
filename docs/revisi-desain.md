# Catatan Revisi Desain Google Stitch — Portal Pusat Kesehatan Kampus (Project 32)

- **Proyek Stitch Aktif**: `Portal Pusat Kesehatan Kampus (Project 32)` (`projects/14889181075042787878`)
- **Design System**: `Pusat Kesehatan Kampus Theme` (`assets/13500043094832519433`)
- **Acuan Prompt**: [`docs/prompt-desain.md`](prompt-desain.md)
- **Bukti Integrasi MCP**: [`docs/bukti-stitch-mcp.json`](bukti-stitch-mcp.json)

## Daftar Layar Lengkap (14 Ekspor HTML di `design/` — 18 Node di Kanvas Stitch)
- **Desktop (1366 px)**: Beranda, Profil, Jadwal & Layanan Kesehatan *(Revisi 1)*, Artikel & Edukasi Kesehatan, Detail Artikel Kesehatan *(Revisi 3 Awal & Revisi 3 Final)*, Fasilitas Kesehatan, Kontak & Jam Operasional, Login Dashboard Admin, Dashboard Admin *(Revisi 2)*.
- **Mobile (360 px)**: Beranda Mobile, Jadwal & Layanan Kesehatan Mobile, Artikel & Edukasi Kesehatan Mobile, Detail Artikel Kesehatan *(Revisi 3 Final Mobile)*.
- **Layar Pembanding Sebelum Revisi (dipertahankan di kanvas)**: Jadwal & Layanan Kesehatan *(Sebelum Revisi 1)*, Dashboard Admin *(Sebelum Revisi 2)*, Detail Artikel Kesehatan *(Sebelum Revisi 3)*.

---

## Revisi 1 — Halaman Jadwal & Layanan Kesehatan (Desktop)
- **Screen Sebelum**: `4635db885f3e4588a1160487dc259276`
- **Screen Sesudah**: `66d4a4c6dc084fddbbd3e6ce209a295b` (`design/jadwal-layanan-revisi-1.html`)
- **Ringkasan Prompt Revisi**:
  > *"Perkuat keterbacaan dan kemudahan filter pada halaman Jadwal & Layanan Kesehatan. (1) Tambahkan deretan pill filter hari cepat (Semua Hari, Senin–Sabtu) aktif biru #0369A1. (2) Tambahkan indikator titik hijau berkedip lembut pada badge Aktif dan merah lembut jelas pada Tidak Aktif. (3) Perjelas kolom Lokasi Ruangan dengan ikon map pin biru dan nomor ekstensi kecil. (4) Header tabel kontras tinggi latar #F0F9FF dan teks #0C4A6E."*
- **Hasil Perubahan**: Filter pill hari cepat tampil jelas di bawah form pencarian, status Aktif/Tidak Aktif mudah dipindai, lokasi ruangan memuat ikon pin biru + nomor ekstensi, dan header tabel ber-kontras tinggi.

---

## Revisi 2 — Halaman Dashboard Admin (Desktop)
- **Screen Sebelum**: `56efe662a3a54b6cb68170dbdbc34bfd`
- **Screen Sesudah**: `c9903bdcc535422d98f1f8da8b5f534b` (`design/dashboard-admin-revisi-2.html`)
- **Ringkasan Prompt Revisi**:
  > *"Sempurnakan Dashboard Admin untuk kejelasan RBAC Admin vs Editor. (1) Tambahkan badge mini 'Admin' pada kelompok menu Sistem (Hero Slide, Manajemen Gambar, Manajemen Pengguna). (2) Tambahkan ringkasan 'Terbit' vs 'Draft' pada panel Artikel Berdasarkan Kategori. (3) Pertegas tombol '+ Tambah Layanan' (#0369A1) dan '+ Tulis Artikel' (#059669) serta kolom 'Terakhir Diperbarui'. (4) Konsistenkan shadow-sm dan padding kartu."*
- **Hasil Perubahan**: Pembatasan hak akses RBAC terlihat jelas di sidebar, ringkasan status artikel terbit/draft lebih informatif, dan aksi utama CRUD lebih tegas.

---

## Revisi 3 — Halaman Detail Artikel Kesehatan (Desktop & Mobile)
- **Screen Sebelum Revisi (asli dipertahankan)**: `fce166ef119247849e553f0794722fd3` — label kanvas: **`Detail Artikel Kesehatan (Sebelum Revisi 3)`** di `(13252, 3580)`
- **Screen Revisi 3 Awal (dipertahankan)**: `6d594d30f0ab4cb7a43254dea7f5bac2` (`design/detail-artikel-revisi-3.html`) — label kanvas: **`Detail Artikel Kesehatan - Portal Pusat Kesehatan Kampus (Revisi 3 Awal)`** di `(13252, 0)`
- **Screen Revisi 3 Final — Desktop (baru)**: `d8280bc698f64c9c9a465d1a6afb1a53` (`design/detail-artikel-revisi-3-final-desktop.html`) — label kanvas: **`Detail Artikel Kesehatan (Revisi 3 Final - Desktop) - Portal Pusat Kesehatan Kampus`** di `(26543, 0)`
- **Screen Revisi 3 Final — Mobile 360 px (baru)**: `a4c543ebb58644a7826cde0d5a592223` (`design/detail-artikel-revisi-3-final-mobile.html`) — label kanvas: **`Detail Artikel Kesehatan (Revisi 3 Final - Mobile) - Portal Pusat Kesehatan Kampus`** di `(29200, 0)`
- **Ringkasan Peningkatan Revisi 3 Awal**:
  > *"Tingkatkan kenyamanan baca dan utilitas: pill estimasi waktu baca ('4 menit baca'), bar aksi 'Bagikan Artikel' (Salin Tautan, WhatsApp), dan border kiri hijau kesehatan (#059669) + ikon info pada kotak callout konseling."*
- **Ringkasan Peningkatan Revisi 3 Final (Desktop & Mobile)**:
  > *"Pembaruan menyeluruh dari layar asli `fce166ef...`: (1) Breadcrumb lengkap; (2) Hierarki judul H1 extrabold besar (40–44px desktop / 26–28px mobile) dengan badge kategori hijau lembut `#ECFDF5` dan lead paragraph pembuka; (3) Kartu penulis (`Dr. Nadia Rahma, M.Psi. — Psikolog Klinis`) dengan badge `Ditinjau Tenaga Medis`, tanggal publikasi, estimasi waktu baca, serta tombol Bagikan/Cetak; (4) Gambar utama 16:9 `rounded-2xl` lengkap dengan caption resmi; (5) Tata letak editorial 2 kolom desktop (kolom baca 65–72 karakter + sidebar sticky Daftar Isi, info layanan konseling, & Bagikan) dan accordion Daftar Isi pada mobile 360px; (6) Subjudul H2 bernomor beraksen garis biru `#0369A1`, ceklis hijau, blockquote `#F0F9FF`, dan callout hijau `#ECFDF5` border kiri `#059669`; (7) Section Artikel Terkait 3 kartu seragam 16:10 latar `#F8FAFC` dan footer `#0C4A6E`."*
- **Hasil Perubahan**: Seluruh aspek keterbacaan, tipografi, hierarki judul, gambar utama, info penulis, tanggal publikasi, kategori, artikel terkait, serta responsivitas desktop & mobile meningkat jelas sambil tetap mempertahankan versi sebelum revisi dan Revisi 3 Awal di kanvas Google Stitch.

---

## Penyelarasan ke Implementasi Laravel 13 + Blade
Seluruh hasil **Revisi 1**, **Revisi 2**, dan **Revisi 3** telah diterapkan langsung ke template Blade (`resources/views/pages/services/index.blade.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/layouts/admin.blade.php`, dan `resources/views/pages/articles/show.blade.php`).
