# Prompt Desain — Portal Pusat Kesehatan Kampus (Project 32)

Prompt ini disusun berdasarkan `docs/PRD.md` untuk digunakan di **Google Stitch** (melalui antarmuka web dan Stitch MCP).

## Konteks Produk & Gaya Visual
- **Nama Website**: Portal Pusat Kesehatan Kampus
- **Fokus Institusi**: Pusat Kesehatan Kampus khusus pelayanan kesehatan mahasiswa dan civitas akademika (bukan portal universitas atau politeknik umum).
- **Tema Visual**: Kesehatan kampus modern, bersih, ramah, terpercaya, lega (*generous whitespace*).
- **Palet Warna Wajib**:
  - Biru Medis Primer: `#0369A1` (aksen utama, tombol primer, link aktif, header sidebar) dan `#0284C7` (hover/gradien).
  - Hijau Kesehatan Sekunder: `#059669` (badge aktif, CTA kesehatan, aksen gradien biru–hijau) dan `#10B981` (indikator status aktif/buka).
  - Latar Utama: Putih bersih `#FFFFFF` dengan variasi permukaan `#F8FAFC` dan tint biru-hijau sangat lembut `#F0F9FF` / `#ECFDF5`.
  - Teks Utama: `#0F172A`, teks sekunder `#475569`, border `#E2E8F0`.
- **Tipografi**: `Plus Jakarta Sans` (display bold, body regular mudah dibaca, label semibold).
- **Komponen**: Sudut membulat lembut (`rounded-xl` / `rounded-2xl`), shadow halus (`shadow-sm`), ikon garis medis yang konsisten, badge status jelas (`Aktif` hijau, `Tidak Aktif` abu/merah).

---

## Prompt Layar 1 — Beranda Desktop (1366 px)

> Desain halaman Beranda web desktop (1366 px) untuk **Portal Pusat Kesehatan Kampus**, sebuah website resmi klinik dan pusat layanan kesehatan bagi mahasiswa dan civitas akademika (bukan website universitas/politeknik umum). Gunakan bahasa Indonesia. Tema modern, bersih, dan terpercaya dengan palet warna utama biru medis (#0369A1 / #0284C7) dan hijau kesehatan (#059669 / #10B981) di atas latar putih bersih (#FFFFFF), font Plus Jakarta Sans.
>
> Susunan section dari atas ke bawah:
> 1. **Navbar sticky**: Logo ikon medis biru-hijau + teks "Pusat Kesehatan Kampus", menu navigasi (Beranda, Profil, Layanan, Artikel, Fasilitas, Pengumuman, Kontak), dan tombol CTA "Login Admin".
> 2. **Hero Section**: Split layout / banner foto layanan medis kampus yang hangat & terang dengan overlay biru-hijau lembut, judul utama besar "Layanan Kesehatan Kampus Terpercaya untuk Civitas Akademika", subjudul singkat, 2 tombol aksi ("Lihat Jadwal Layanan" warna biru solid, "Baca Artikel Kesehatan" outline), serta badge jam buka hari ini dan kartu mini ringkas (Dokter Siaga, 08.00–16.00, Ruang Poli Umum).
> 3. **Sambutan Kepala Pusat Kesehatan**: Layout 2 kolom (foto profil kepala klinik di kiri, kutipan sambutan hangat, nama dokter & jabatan, serta tautan "Selengkapnya tentang Profil" di kanan).
> 4. **Layanan Kesehatan Unggulan**: Grid 3–4 kartu bersih dengan ikon medis (Poli Umum, Poli Gigi, Konseling Kesehatan Mental, P3K & Darurat) disertai deskripsi singkat dan link ke detail layanan.
> 5. **Jadwal Layanan Terbaru (Modul Khusus)**: Tabel atau daftar kartu jadwal bersih menampilkan nama layanan, nama dokter/tenaga kesehatan, hari & jam pelayanan, lokasi ruang, dan badge status "Aktif" (hijau) / "Tidak Aktif" (merah/abu), dilengkapi tombol "Lihat Semua Jadwal".
> 6. **Artikel Kesehatan Terbaru (Modul Khusus)**: Grid 3 kartu artikel edukasi lengkap dengan foto thumbnail, badge kategori (Gizi, Kesehatan Mental, Pencegahan), tanggal publikasi, judul, ringkasan singkat, dan tombol "Baca Selengkapnya".
> 7. **Fasilitas Kesehatan**: Grid 3–4 kartu dengan foto ruang klinik, ruang tindakan/P3K, ruang konseling, dan apotek mini kampus.
> 8. **Pengumuman Terbaru**: Daftar/grid ringkas 3 kartu pengumuman resmi kampus terkait jadwal vaksinasi, pemeriksaan berkala, dan jam layanan libur.
> 9. **Footer**: Latar biru gelap elegan (#0C4A6E) dengan logo, deskripsi singkat, navigasi cepat, alamat kampus, telepon darurat, email, jam operasional, dan hak cipta "Portal Pusat Kesehatan Kampus".

---

## Prompt Layar 2 — Halaman Jadwal Layanan Kesehatan (Desktop)

> Desain halaman **Jadwal Layanan Kesehatan** desktop (1366 px) untuk Portal Pusat Kesehatan Kampus dalam bahasa Indonesia, menggunakan palet biru medis (#0369A1), hijau kesehatan (#059669), latar putih (#FFFFFF), font Plus Jakarta Sans, navbar & footer konsisten dengan halaman Beranda.
>
> Elemen halaman:
> 1. Header halaman dengan breadcrumb (Beranda / Layanan Kesehatan), judul besar "Jadwal & Layanan Kesehatan", dan deskripsi singkat.
> 2. Bar filter & pencarian: input pencarian nama layanan atau nama dokter, dropdown filter hari pelayanan (Semua Hari, Senin, Selasa, Rabu, Kamis, Jumat, Sabtu), filter status (Semua, Aktif, Tidak Aktif), dan tombol Reset.
> 3. Ringkasan cepat dalam 3 kartu statistik kecil (Total Layanan, Layanan Aktif Hari Ini, Tenaga Kesehatan Bertugas).
> 4. Grid kartu &/atau tabel responsif jadwal layanan menampilkan: ikon/jenis layanan, nama layanan, nama petugas/dokter beserta profesi, hari dan jam pelayanan, lokasi ruang, keterangan singkat, badge status Aktif (hijau) / Tidak Aktif, dan tombol "Lihat Detail".
> 5. Paginasi rapi di bagian bawah dan banner CTA kotak info kontak darurat medis kampus.

---

## Prompt Layar 3 — Halaman Artikel Kesehatan & Detail (Desktop)

> Desain halaman **Artikel Kesehatan** desktop (1366 px) untuk Portal Pusat Kesehatan Kampus dalam bahasa Indonesia, palet biru medis (#0369A1) dan hijau kesehatan (#059669), latar putih (#FFFFFF), font Plus Jakarta Sans.
>
> Elemen halaman:
> 1. Header halaman dengan breadcrumb (Beranda / Artikel Kesehatan), judul "Artikel & Edukasi Kesehatan", dan deskripsi.
> 2. Kolom pencarian artikel + filter pill kategori (Semua, Pencegahan, Gizi & Pola Hidup, Kesehatan Mental, P3K, Kesehatan Gigi).
> 3. Satu artikel utama unggulan (featured card horizontal 2 kolom dengan gambar besar, badge kategori, judul besar, ringkasan, tanggal publikasi, tombol baca).
> 4. Grid 3 kolom kartu artikel terbaru dengan gambar rasio 16:10, kategori, tanggal, judul, excerpt 2 baris, tombol "Baca Artikel".
> 5. Paginasi rapi di bagian bawah.

---

## Prompt Layar 4 — Dashboard Admin (Desktop)

> Desain halaman **Dashboard Admin** desktop (1366 px) untuk Portal Pusat Kesehatan Kampus dalam bahasa Indonesia, palet biru medis (#0369A1), hijau kesehatan (#059669), latar abu sangat terang (#F8FAFC) dengan kartu putih (#FFFFFF), font Plus Jakarta Sans.
>
> Elemen halaman:
> 1. **Sidebar kiri tetap**: Logo "Pusat Kesehatan Kampus", badge role "Admin", navigasi berkelompok: Dashboard; Konten (Jadwal Layanan, Artikel Kesehatan, Pengumuman, Fasilitas); Sistem (Hero Slide, Manajemen Gambar, Manajemen Pengguna); Akun (Profil Saya, Lihat Website, Logout).
> 2. **Topbar bersih**: Judul halaman "Dashboard Ringkasan", search cepat, tombol "Lihat Website", dan profil admin (avatar inisial, nama, role Admin).
> 3. **4 Kartu Statistik Utama**: Total Jadwal Layanan (ikon kalender medis, biru), Artikel Terbit (ikon dokumen, hijau), Pengumuman Aktif (ikon megaphone, biru-muda), Total Pengguna (ikon user, emerald) dengan indikator angka besar dan subtitle singkat.
> 4. **Panel Grafik / Ringkasan Layanan**: Status layanan aktif vs tidak aktif dan distribusi kategori artikel (bersih, sederhana).
> 5. **Tabel Jadwal Layanan Terbaru**: Kolom Layanan, Petugas, Hari & Jam, Lokasi, Status badge (Aktif/Tidak Aktif), dan tombol aksi Edit/Hapus, disertai tombol "+ Tambah Layanan".
> 6. **Daftar Artikel Terbaru**: Thumbnail kecil, judul, kategori, status (Terbit/Draft), tanggal.

---

## Prompt Layar 5 — Beranda Mobile (360 px)

> Desain versi **Mobile (lebar 360 px)** untuk halaman Beranda **Portal Pusat Kesehatan Kampus** dalam bahasa Indonesia, menggunakan palet biru medis (#0369A1) dan hijau kesehatan (#059669) di latar putih (#FFFFFF), font Plus Jakarta Sans.
>
> Pastikan tidak ada elemen terpotong atau overflow horizontal:
> 1. App bar mobile ringkas: logo ikon medis + "Pusat Kesehatan Kampus" dan tombol hamburger menu.
> 2. Hero vertikal rapi: badge jam buka, judul utama terbaca jelas, deskripsi singkat, 2 tombol full-width ("Lihat Jadwal Layanan", "Baca Artikel Kesehatan"), dan foto klinik.
> 3. Sambutan kepala pusat kesehatan tersusun vertikal dengan foto lingkaran kecil.
> 4. Daftar kartu layanan kesehatan (2 kolom ringkas atau 1 kolom lega).
> 5. Kartu jadwal layanan terbaru yang mudah discan (nama layanan, dokter, jam, badge Aktif).
> 6. Kartu artikel kesehatan terbaru vertikal.
> 7. Kartu fasilitas dan pengumuman ringkas.
> 8. Footer ringkas berisi alamat, telepon, email, dan jam operasional.

---

## Rencana Revisi (Minimal 2 Kali di Google Stitch)
1. **Revisi 1**: Memperkuat kontras biru–hijau, menambahkan filter hari & lokasi yang lebih jelas serta indikator status "Buka/Aktif" di jadwal layanan, dan memperjelas tombol navigasi utama di Beranda.
2. **Revisi 2**: Menyempurnakan tampilan Dashboard Admin (pemisahan grup menu Admin vs Editor, tombol aksi cepat "+ Tambah Layanan" & "+ Tulis Artikel", ringkasan status aktif/nonaktif & artikel terbit/draft yang lebih bersih serta siap diimplementasikan dengan Blade + Tailwind CSS).
