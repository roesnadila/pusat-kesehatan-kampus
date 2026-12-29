# Prompt Google Stitch — Portal Pusat Kesehatan Kampus (Project 32)

Dokumen ini merekam seluruh prompt perancangan UI/UX yang digunakan pada **Google Stitch** (terhubung melalui **Stitch MCP** pada proyek `projects/14889181075042787878`, Design System `assets/13500043094832519433`).

## Konteks Produk & Tema Visual
- **Nama Website**: Portal Pusat Kesehatan Kampus
- **Fokus Institusi**: Pusat Kesehatan Kampus khusus layanan kesehatan mahasiswa dan civitas akademika (bukan portal universitas atau politeknik umum).
- **Palet Warna**:
  - Biru Medis Primer: `#0369A1` / `#0284C7` (navigasi, aksen utama, header sidebar/footer `#0C4A6E`).
  - Hijau Kesehatan Sekunder: `#059669` / `#10B981` (indikator aktif, status sehat, CTA pendukung).
  - Latar Utama: Putih bersih `#FFFFFF`, permukaan kartu `#F8FAFC`, tint lembut `#F0F9FF` / `#ECFDF5`.
- **Tipografi**: `Plus Jakarta Sans`.
- **Target Responsif**: Desktop **1366 px** dan Mobile **360 px**.

---

## 1. Prompt Awal Seluruh Halaman Utama

### Beranda Desktop (1366 px)
> Desain halaman Beranda web desktop (1366 px) untuk Portal Pusat Kesehatan Kampus dalam bahasa Indonesia (fokus murni Pusat Kesehatan Kampus). Gunakan palet biru medis (`#0369A1 / #0284C7`) dan hijau kesehatan (`#059669 / #10B981`) di atas latar putih bersih (`#FFFFFF`), font Plus Jakarta Sans. Susunan: (1) Navbar sticky; (2) Hero section split layout dengan badge buka hari ini, judul besar, 2 CTA, foto klinik, kartu status mini; (3) Sambutan Kepala Pusat Kesehatan; (4) Grid 4 layanan kesehatan unggulan; (5) Tabel jadwal layanan terbaru; (6) Grid 3 artikel kesehatan terbaru; (7) Grid 4 fasilitas kesehatan; (8) Grid 3 pengumuman terbaru; (9) Footer biru gelap `#0C4A6E`.

### Profil Desktop (1366 px)
> Desain halaman Profil web desktop (1366 px) untuk Portal Pusat Kesehatan Kampus dengan header gradien lembut, breadcrumb, bagian Sejarah 2 kolom, kartu Visi (`#F0F9FF`) dan Misi (`#ECFDF5`), grid 4 Tujuan Pelayanan, serta grid 3×2 Struktur Organisasi tenaga kesehatan.

### Jadwal & Layanan Kesehatan Desktop (1366 px)
> Desain halaman Jadwal Layanan Kesehatan desktop (1366 px) dengan breadcrumb, 3 kartu statistik ringkas (Total Jenis Layanan, Layanan Aktif, Tenaga Kesehatan), bar pencarian dan filter hari/status, tabel responsif jadwal layanan (nama layanan, petugas, hari/jam, lokasi, badge Aktif/Tidak Aktif, tombol Detail), paginasi, dan banner darurat P3K.

### Artikel & Edukasi Kesehatan Desktop (1366 px)
> Desain halaman Artikel Kesehatan desktop (1366 px) dengan kolom pencarian, pill filter kategori, 1 artikel unggulan horizontal 2 kolom, grid 3 kolom kartu artikel terbaru (rasio 16:10, kategori, tanggal, judul, excerpt, tautan baca), dan paginasi.

### Detail Artikel Kesehatan Desktop (1366 px)
> Desain halaman Detail Artikel Kesehatan desktop (1366 px) dengan lebar nyaman baca ~800 px, breadcrumb, badge kategori hijau, tanggal & penulis, gambar utama 16:9, paragraf lega, kotak callout tips praktis, tombol kembali & lihat jadwal konsultasi, serta grid 3 artikel terkait.

### Fasilitas Kesehatan Desktop (1366 px)
> Desain halaman Fasilitas Kesehatan desktop (1366 px) dengan grid 2×2 kartu fasilitas besar (`rounded-3xl`), foto 16:10, judul, deskripsi, pill lokasi biru lembut dan kapasitas hijau lembut, paginasi, serta CTA kontak kunjungan.

### Kontak & Jam Operasional Desktop (1366 px)
> Desain halaman Kontak & Jam Operasional desktop (1366 px) dengan grid 4 kartu info kontak (Alamat, Telepon/Darurat, Email, Siaga Darurat) dan layout 2 kolom (tabel Jam Operasional & Panduan Kunjungan Cepat 4 langkah).

### Login Dashboard Admin Desktop (1366 px)
> Desain halaman Login Dashboard Admin terpusat bersih (tampilan guest tanpa sidebar) berlatar gradien lembut biru-putih-hijau, logo portal, kartu login `rounded-2xl` (email, password dengan ikon mata, ingat saya, tombol solid biru), catatan akses terbatas Admin & Editor (HTTP 403), dan tautan kembali ke beranda.

### Dashboard Admin Desktop (1366 px)
> Desain halaman Dashboard Admin desktop (1366 px) dengan sidebar kiri biru gelap (`#0C4A6E`), badge role, menu berkelompok (Utama, Konten, Sistem, Akun), topbar bersih, 4 kartu statistik utama, 2 panel ringkasan (status layanan aktif vs tidak aktif & artikel berdasarkan kategori), tabel jadwal layanan terbaru, dan daftar artikel terbaru.

### Layar Mobile (360 px)
- **Beranda Mobile (360 px)**: App bar ringkas + hamburger, hero vertikal + 2 tombol full-width, sambutan, grid 2 kolom layanan, kartu jadwal vertikal, artikel vertikal, fasilitas/pengumuman, footer ringkas.
- **Jadwal Layanan Mobile (360 px)**: 3 stat box ringkas, pencarian + pill hari cepat, kartu layanan vertikal + tombol detail full-width, paginasi, banner darurat.
- **Artikel Kesehatan Mobile (360 px)**: Pencarian, pill kategori, kartu unggulan vertikal, daftar artikel terbaru vertikal, paginasi, footer ringkas.

---

## 2. Prompt Revisi Desain (3 Kali Revisi Tercatat)

### Revisi 1 — Jadwal & Layanan Kesehatan (`4635db88...` → `66d4a4c6...`)
> Revisi 1: Perkuat keterbacaan dan kemudahan filter pada halaman Jadwal & Layanan Kesehatan. (1) Tambahkan deretan pill filter hari cepat di bawah kolom pencarian (Semua Hari, Senin, Selasa, Rabu, Kamis, Jumat, Sabtu) dengan style aktif biru medis (#0369A1). (2) Tambahkan indikator titik hijau berkedip lembut pada badge status "Aktif" dan badge merah lembut jelas pada "Tidak Aktif". (3) Perjelas kolom Lokasi Ruangan dengan ikon map pin biru dan nomor ekstensi ruangan kecil di bawahnya. (4) Pastikan header tabel tetap kontras tinggi dengan latar #F0F9FF dan teks #0C4A6E.

### Revisi 2 — Dashboard Admin (`56efe662...` → `c9903bdc...`)
> Revisi 2: Sempurnakan Dashboard Admin untuk kejelasan RBAC Admin vs Editor dan kesiapan implementasi Blade + Tailwind. (1) Pada sidebar kiri di kelompok Sistem (Hero Slide, Manajemen Gambar, Manajemen Pengguna), tambahkan penanda badge mini "Admin" untuk menegaskan menu khusus admin yang mengembalikan 403 bagi Editor. (2) Tambahkan ringkasan mini jumlah "Terbit" vs "Draft" pada panel Artikel Berdasarkan Kategori. (3) Pertegas tombol "+ Tambah Layanan" (biru solid #0369A1) dan "+ Tulis Artikel" (hijau solid #059669) serta tambahkan kolom "Terakhir Diperbarui" tipis pada tabel Jadwal Layanan Terbaru. (4) Pastikan seluruh kartu memiliki shadow halus dan spasi konsisten.

### Revisi 3 — Detail Artikel Kesehatan (`fce166ef...` → `6d594d30...`)
> Revisi 3: Tingkatkan keterbacaan dan utilitas pada halaman Detail Artikel Kesehatan. (1) Tambahkan pill estimasi waktu baca ("4 menit baca") di samping tanggal publikasi dan penulis. (2) Tambahkan bar aksi ringkas "Bagikan Artikel" (Salin Tautan, WhatsApp) yang halus di atas bar tombol bawah. (3) Pertegas border kiri hijau kesehatan (#059669) dan ikon info pada kotak callout "Kapan Waktu Tepat Memanfaatkan Layanan Konseling?". (4) Pastikan seluruh teks, tombol, dan jarak antar paragraf tetap lega dan selaras dengan tema biru-hijau-putih.

---

## 3. Hasil Ekspor MCP Stitch
Seluruh **12 layar desain HTML** diekspor ke folder `design/` dan metadata terverifikasi disimpan pada [`docs/bukti-stitch-mcp.json`](../bukti-stitch-mcp.json).
