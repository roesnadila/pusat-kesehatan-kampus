# Prompt Frontend — Portal Pusat Kesehatan Kampus (Project 32)

Prompt ini disusun berdasarkan `docs/PRD.md` dan hasil ekspor desain Google Stitch di folder `design/` untuk membangun seluruh antarmuka publik menggunakan **Laravel 13 Blade**, **Tailwind CSS**, dan **Alpine.js**.

## Aturan Desain & Konsistensi
- Fokus murni pada **Portal Pusat Kesehatan Kampus** (bukan politeknik/universitas umum).
- Palet warna: Biru Medis (`#0369A1`, `#0284C7`, `#0C4A6E`), Hijau Kesehatan (`#059669`, `#10B981`, `#ECFDF5`), Latar Putih Bersih (`#FFFFFF`, `#F8FAFC`, `#F0F9FF`).
- Font: `Plus Jakarta Sans` (Google Fonts).
- Ikon: SVG heroicons / garis medis bersih dan ringan (tidak bergantung CDN berat).
- Responsif tanpa overflow horizontal pada lebar **360 px** (mobile) dan **1366 px** (desktop).
- Seluruh konten utama diambil secara dinamis dari database Eloquent (tanpa data statis hardcoded untuk jadwal, artikel, fasilitas, pengumuman, dan hero slide).

## Instruksi Implementasi Blade
> Bangun seluruh halaman publik Portal Pusat Kesehatan Kampus dengan Laravel 13 Blade, Tailwind CSS v4/v3, dan Alpine.js sesuai `docs/PRD.md` dan referensi HTML di folder `design/`:
> 1. Layout utama `resources/views/layouts/public.blade.php` dengan navbar sticky responsif (menu mobile Alpine.js: Beranda, Profil, Layanan, Artikel, Fasilitas, Pengumuman, Kontak, tombol Login Admin / Dashboard bila sudah login) dan footer biru gelap `#0C4A6E`.
> 2. **Beranda (`/`)**: Hero slider dinamis Alpine.js dari `hero_slides` (overlay biru-hijau, badge jam buka, CTA "Lihat Jadwal Layanan" & "Baca Artikel Kesehatan"), sambutan Kepala Pusat Kesehatan, 4 layanan unggulan, jadwal layanan terbaru dari `health_services` (status badge Aktif berkedip lembut / Tidak Aktif merah lembut), 3 artikel kesehatan terbaru dari `health_articles`, 4 fasilitas dari `facilities`, 3 pengumuman terbaru dari `announcements`, dan CTA kontak darurat.
> 3. **Profil (`/profil`)**: Sejarah Pusat Kesehatan Kampus, Visi dan Misi, Tujuan Pelayanan, serta Struktur Organisasi yang rapi.
> 4. **Layanan Kesehatan (`/layanan`) & Detail (`/layanan/{slug}`)**: Kartu statistik ringkas, form pencarian layanan/petugas, dropdown filter hari & status, **pill filter hari cepat** (Semua Hari, Senin–Sabtu) sesuai **Revisi 1 Stitch**, tabel responsif (desktop) & kartu ringkas (mobile) lengkap dengan ikon map pin lokasi, badge status Aktif/Tidak Aktif, paginasi Laravel, dan halaman detail berbasis slug unik.
> 5. **Artikel Kesehatan (`/artikel`) & Detail (`/artikel/{slug}`)**: Pencarian kata kunci, filter pill kategori, 1 artikel unggulan horizontal, grid 3 kolom artikel terbaru (gambar 16:10, kategori, tanggal, excerpt, link detail), paginasi, serta halaman detail artikel lengkap dengan artikel terkait.
> 6. **Fasilitas (`/fasilitas`)**: Grid foto fasilitas kesehatan dari `facilities` dengan lokasi, kapasitas, deskripsi, dan paginasi.
> 7. **Pengumuman (`/pengumuman`) & Detail (`/pengumuman/{slug}`)**: Pencarian pengumuman, penanda disematkan/penting, paginasi, dan halaman detail berbasis slug unik.
> 8. **Kontak (`/kontak`)**: Alamat lengkap, telepon & kontak darurat, email resmi, jam operasional, dan panduan menuju lokasi klinik.
> 9. Pastikan gambar menggunakan `MediaStorage::url()` sehingga otomatis membaca disk lokal `public` maupun `s3` (Supabase Storage).
