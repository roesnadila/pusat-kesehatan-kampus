# Ekspor Desain Google Stitch — Portal Pusat Kesehatan Kampus (Project 32)

Folder ini menyimpan seluruh **12 layar desain HTML** yang diekspor langsung dari **Google Stitch** melalui **Stitch MCP** pada Antigravity IDE.

## Status Koneksi MCP & Proyek Aktif
- **Server MCP**: `StitchMCP` — **Terhubung**
- **Proyek Aktif**: `projects/14889181075042787878` (**Portal Pusat Kesehatan Kampus (Project 32)**)
- **Design System**: `assets/13500043094832519433` — Biru Medis (`#0369A1`), Hijau Kesehatan (`#059669`), Latar Putih (`#FFFFFF`), Font `Plus Jakarta Sans`
- **Bukti JSON MCP**: [`docs/bukti-stitch-mcp.json`](../docs/bukti-stitch-mcp.json)
- *Proyek lain pengguna (`projects/7639557456342611228` dan `projects/5547280638827858428`) tetap dibiarkan utuh tanpa dihapus.*

## Daftar Lengkap 12 Layar yang Diekspor ke `design/`

| No | File HTML | Screen ID | Halaman | Perangkat | Revisi |
| --- | --- | --- | --- | --- | --- |
| 1 | `beranda-desktop.html` | `b950af8017934cd096368586fa7223bc` | Beranda | Desktop (1366 px) | Awal |
| 2 | `beranda-mobile.html` | `4bca521a31c542399716fd28c237aa6f` | Beranda | Mobile (360 px) | Awal |
| 3 | `profil-desktop.html` | `8145c1d78a53440d92917890ab8331d8` | Profil | Desktop (1366 px) | Awal |
| 4 | `jadwal-layanan-revisi-1.html` | `66d4a4c6dc084fddbbd3e6ce209a295b` | Jadwal & Layanan Kesehatan | Desktop (1366 px) | **Revisi 1** |
| 5 | `jadwal-layanan-mobile.html` | `d65cae05c1bd4c2d98f4c9d9963b5cb9` | Jadwal & Layanan Kesehatan | Mobile (360 px) | Awal |
| 6 | `artikel-kesehatan.html` | `b1a526d077394237aaf09def67760a68` | Artikel & Edukasi Kesehatan | Desktop (1366 px) | Awal |
| 7 | `artikel-kesehatan-mobile.html` | `35e3fa2902eb47c5b7165e93cb1ad84e` | Artikel & Edukasi Kesehatan | Mobile (360 px) | Awal |
| 8 | `detail-artikel-revisi-3.html` | `6d594d30f0ab4cb7a43254dea7f5bac2` | Detail Artikel Kesehatan | Desktop (1366 px) | **Revisi 3** |
| 9 | `fasilitas-desktop.html` | `20aff685f6a84024b5d4d6e634923b30` | Fasilitas Kesehatan | Desktop (1366 px) | Awal |
| 10 | `kontak-desktop.html` | `ea6cb5c08c23470c88bff1965e01e432` | Kontak & Jam Operasional | Desktop (1366 px) | Awal |
| 11 | `login-admin.html` | `06c03588b71f4f31851f4a75504ed2fa` | Login Dashboard Admin | Desktop (1366 px) | Awal |
| 12 | `dashboard-admin-revisi-2.html` | `c9903bdcc535422d98f1f8da8b5f534b` | Dashboard Admin | Desktop (1366 px) | **Revisi 2** |

## Catatan Screenshot PNG Resolusi Penuh & API Key
- Ekspor PNG resolusi tinggi langsung via MCP `download_file` melebihi batas frame JSON-RPC (`2560×9678 px`). Oleh karena itu seluruh kode HTML diekspor lengkap melalui MCP, dan untuk bukti visual laporan PDF Anda dapat mengambil screenshot langsung dari proyek aktif di https://stitch.withgoogle.com.
- Untuk **Tugas 5 (API Key Stitch)**: buka halaman pengaturan API Key di Stitch, buat/lihat key Anda, lalu ambil tangkapan layar dengan key **disamarkan**. Jangan pernah menyimpan API key asli di repository Git atau mengirimkannya lewat chat.
