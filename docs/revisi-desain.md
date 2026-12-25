# Catatan Revisi Desain Google Stitch — Portal Pusat Kesehatan Kampus (Project 32)

- **Proyek Stitch Aktif**: `Portal Pusat Kesehatan Kampus (Project 32)` (`projects/14889181075042787878`)
- **Design System**: `Pusat Kesehatan Kampus Theme` (`assets/13500043094832519433`)
- **Acuan Prompt**: [`docs/prompt-desain.md`](prompt-desain.md)
- **Bukti Integrasi MCP**: [`docs/bukti-stitch-mcp.json`](bukti-stitch-mcp.json)

## Daftar Layar Lengkap (12 Ekspor HTML di `design/`)
- **Desktop (1366 px)**: Beranda, Profil, Jadwal & Layanan Kesehatan *(Revisi 1)*, Artikel & Edukasi Kesehatan, Detail Artikel Kesehatan *(Revisi 3)*, Fasilitas Kesehatan, Kontak & Jam Operasional, Login Dashboard Admin, Dashboard Admin *(Revisi 2)*.
- **Mobile (360 px)**: Beranda Mobile, Jadwal & Layanan Kesehatan Mobile, Artikel & Edukasi Kesehatan Mobile.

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

## Revisi 3 — Halaman Detail Artikel Kesehatan (Desktop)
- **Screen Sebelum**: `fce166ef119247849e553f0794722fd3`
- **Screen Sesudah**: `6d594d30f0ab4cb7a43254dea7f5bac2` (`design/detail-artikel-revisi-3.html`)
- **Ringkasan Prompt Revisi**:
  > *"Tingkatkan kenyamanan baca dan utilitas pada halaman Detail Artikel Kesehatan. (1) Tambahkan pill estimasi waktu baca ('4 menit baca') di baris metadata. (2) Tambahkan bar aksi ringkas 'Bagikan Artikel' (Salin Tautan, WhatsApp). (3) Pertegas border kiri hijau kesehatan (#059669) dan ikon info pada kotak callout konseling. (4) Jaga kenyamanan jarak antar paragraf."*
- **Hasil Perubahan**: Metadata artikel memuat estimasi waktu baca, tersedia bar aksi bagikan artikel (salin tautan & WhatsApp), dan kotak callout info konseling lebih menonjol namun tetap bersih.

---

## Penyelarasan ke Implementasi Laravel 13 + Blade
Seluruh hasil **Revisi 1**, **Revisi 2**, dan **Revisi 3** telah diterapkan langsung ke template Blade (`resources/views/pages/services/index.blade.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/layouts/admin.blade.php`, dan `resources/views/pages/articles/show.blade.php`).
