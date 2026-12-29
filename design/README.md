# Ekspor Desain Google Stitch — Portal Pusat Kesehatan Kampus (Project 32)

Folder ini menyimpan seluruh **14 layar desain HTML** yang diekspor langsung dari **Google Stitch** melalui **Stitch MCP** pada Antigravity IDE.

## Status Koneksi MCP & Proyek Aktif
- **Server MCP**: `StitchMCP` — **Terhubung** (diverifikasi ulang `2026-12-30`)
- **Proyek Aktif**: `projects/14889181075042787878` (**Portal Pusat Kesehatan Kampus (Project 32)**)
- **Tautan Kanvas**: https://stitch.google.com/projects/14889181075042787878 *(buka dengan akun Google pemilik `StitchMCP`)*
- **Visibilitas / Kepemilikan**: `PRIVATE` / `RESTRICTED` (`OWNER`, tidak diubah)
- **Design System**: `assets/13500043094832519433` — Biru Medis (`#0369A1`), Hijau Kesehatan (`#059669`), Latar Putih (`#FFFFFF`), Font `Plus Jakarta Sans`
- **Jumlah Node di Kanvas**: **18 node** (`1 Design System` + `14 layar final/revisi` + `3 layar sebelum revisi`)
- **Bukti JSON MCP**: [`docs/bukti-stitch-mcp.json`](../docs/bukti-stitch-mcp.json)
- *Proyek lain pengguna (`projects/7639557456342611228` dan `projects/5547280638827858428`) tetap dibiarkan utuh tanpa dihapus atau diubah.*

## Daftar Lengkap 14 Layar yang Diekspor ke `design/`

| No | File HTML | Screen ID | Halaman | Perangkat | Status / Revisi | Posisi Kanvas (x, y) |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | `beranda-desktop.html` | `b950af8017934cd096368586fa7223bc` | Beranda | Desktop (1366 px) | Awal | `(0, 0)` |
| 2 | `beranda-mobile.html` | `4bca521a31c542399716fd28c237aa6f` | Beranda | Mobile (360 px) | Awal | `(2656, 0)` |
| 3 | `profil-desktop.html` | `8145c1d78a53440d92917890ab8331d8` | Profil | Desktop (1366 px) | Awal | `(3532, 0)` |
| 4 | `jadwal-layanan-revisi-1.html` | `66d4a4c6dc084fddbbd3e6ce209a295b` | Jadwal & Layanan Kesehatan | Desktop (1366 px) | **Revisi 1** | `(6188, 0)` |
| 5 | `jadwal-layanan-mobile.html` | `d65cae05c1bd4c2d98f4c9d9963b5cb9` | Jadwal & Layanan Kesehatan | Mobile (360 px) | Awal | `(8844, 0)` |
| 6 | `artikel-kesehatan.html` | `b1a526d077394237aaf09def67760a68` | Artikel & Edukasi Kesehatan | Desktop (1366 px) | Awal | `(9720, 0)` |
| 7 | `artikel-kesehatan-mobile.html` | `35e3fa2902eb47c5b7165e93cb1ad84e` | Artikel & Edukasi Kesehatan | Mobile (360 px) | Awal | `(12376, 0)` |
| 8 | `detail-artikel-revisi-3.html` | `6d594d30f0ab4cb7a43254dea7f5bac2` | Detail Artikel Kesehatan | Desktop (1366 px) | **Revisi 3 Awal** | `(13252, 0)` |
| 9 | `fasilitas-desktop.html` | `20aff685f6a84024b5d4d6e634923b30` | Fasilitas Kesehatan | Desktop (1366 px) | Awal | `(15908, 0)` |
| 10 | `kontak-desktop.html` | `ea6cb5c08c23470c88bff1965e01e432` | Kontak & Jam Operasional | Desktop (1366 px) | Awal | `(18564, 0)` |
| 11 | `login-admin.html` | `06c03588b71f4f31851f4a75504ed2fa` | Login Dashboard Admin | Desktop (1366 px) | Awal | `(21220, 0)` |
| 12 | `dashboard-admin-revisi-2.html` | `c9903bdcc535422d98f1f8da8b5f534b` | Dashboard Admin | Desktop (1366 px) | **Revisi 2** | `(23876, 0)` |
| 13 | `detail-artikel-revisi-3-final-desktop.html` | `d8280bc698f64c9c9a465d1a6afb1a53` | Detail Artikel Kesehatan | Desktop (1366 px) | **Revisi 3 Final** | `(26543, 0)` |
| 14 | `detail-artikel-revisi-3-final-mobile.html` | `a4c543ebb58644a7826cde0d5a592223` | Detail Artikel Kesehatan | Mobile (360 px) | **Revisi 3 Final** | `(29200, 0)` |

## Layar Pembanding (Sebelum Revisi) di Baris Bawah Kanvas
Agar perbandingan *sebelum vs sesudah revisi* mudah dilihat dan di-screenshot langsung di Stitch:
- `4635db885f3e4588a1160487dc259276` — **Jadwal & Layanan Kesehatan (Sebelum Revisi 1)** di `(6188, 2236)`
- `fce166ef119247849e553f0794722fd3` — **Detail Artikel Kesehatan (Sebelum Revisi 3)** di `(13252, 3580)`
- `56efe662a3a54b6cb68170dbdbc34bfd` — **Dashboard Admin (Sebelum Revisi 2)** di `(23887, 1870)`

## Catatan Screenshot PNG & API Key
- Tangkapan layar visual kanvas untuk laporan PDF dapat diambil langsung dari proyek aktif di https://stitch.google.com/projects/14889181075042787878 menggunakan akun pemilik.
- Untuk **Tugas 5 (API Key Stitch)**: buka halaman pengaturan API Key di Stitch pada akun pemilik, lalu ambil tangkapan layar dengan nilai key **disamarkan/blur**. Jangan pernah menyimpan API key asli di repository Git atau mengirimkannya lewat chat.
