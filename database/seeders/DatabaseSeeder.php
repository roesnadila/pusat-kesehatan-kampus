<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\HealthArticle;
use App\Models\HealthService;
use App\Models\HeroSlide;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = env('SEED_ADMIN_PASSWORD');
        $adminPassword = is_string($adminPassword) && $adminPassword !== '' ? $adminPassword : 'AdminKampus#32';

        $editorPassword = env('SEED_EDITOR_PASSWORD');
        $editorPassword = is_string($editorPassword) && $editorPassword !== '' ? $editorPassword : 'EditorKampus#32';

        $admin = User::updateOrCreate(
            ['email' => 'admin@puskesmas-kampus.test'],
            [
                'name' => 'dr. Nadia Larasati (Admin)',
                'password' => Hash::make($adminPassword),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'phone' => '081255500132',
                'email_verified_at' => now(),
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@puskesmas-kampus.test'],
            [
                'name' => 'Ns. Siska Wulandari (Editor)',
                'password' => Hash::make($editorPassword),
                'role' => User::ROLE_EDITOR,
                'is_active' => true,
                'phone' => '081255500145',
                'email_verified_at' => now(),
            ]
        );

        // Hero Slides (3 slides)
        $slides = [
            [
                'title' => 'Layanan Kesehatan Kampus Terpercaya untuk Civitas Akademika',
                'subtitle' => 'Akses pemeriksaan dokter umum, kesehatan gigi, konseling psikologi, dan layanan P3K dengan cepat, ramah, dan terintegrasi langsung di lingkungan kampus.',
                'image' => 'images/hero-klinik.jpg',
                'cta_label' => 'Lihat Jadwal Layanan',
                'cta_url' => '/layanan',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Pemeriksaan Rutin & Surat Keterangan Sehat Cepat',
                'subtitle' => 'Cek tekanan darah, skrining kesehatan berkala, dan penerbitan surat keterangan sehat untuk kebutuhan magang, KKN, serta kegiatan kemahasiswaan.',
                'image' => 'images/hero-pemeriksaan.jpg',
                'cta_label' => 'Jelajahi Fasilitas',
                'cta_url' => '/fasilitas',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Edukasi Kesehatan & Kesejahteraan Mental Mahasiswa',
                'subtitle' => 'Baca panduan praktis seputar manajemen stres akademik, gizi seimbang, pola tidur sehat, dan pertolongan pertama langsung dari tenaga kesehatan kampus.',
                'image' => 'images/hero-edukasi.jpg',
                'cta_label' => 'Baca Artikel Kesehatan',
                'cta_url' => '/artikel',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::updateOrCreate(['title' => $slide['title']], $slide);
        }

        // Health Services (8 layanan — modul khusus)
        $services = [
            [
                'name' => 'Poli Umum',
                'slug' => 'poli-umum',
                'description' => 'Pemeriksaan kesehatan umum, diagnosis awal, konsultasi keluhan ringan hingga sedang, pemberian resep obat dasar, dan rujukan medis lanjutan ke fasilitas kesehatan tingkat berikutnya.',
                'staff_name' => 'dr. Nadia Larasati, M.Kes.',
                'staff_role' => 'Dokter Umum',
                'service_day' => 'Senin – Jumat',
                'start_time' => '08:00:00',
                'end_time' => '15:30:00',
                'location' => 'Ruang Poli 1 (Lantai 1)',
                'extension' => 'Ext. 101',
                'status' => HealthService::STATUS_ACTIVE,
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Poli Gigi & Mulut',
                'slug' => 'poli-gigi-dan-mulut',
                'description' => 'Pemeriksaan kesehatan gigi berkala, pembersihan karang gigi (scaling) ringan, penambalan sementara, serta edukasi kebersihan rongga mulut bagi mahasiswa dan staf.',
                'staff_name' => 'drg. Aditya Pratama',
                'staff_role' => 'Dokter Gigi',
                'service_day' => 'Senin, Rabu, Jumat',
                'start_time' => '09:00:00',
                'end_time' => '14:00:00',
                'location' => 'Ruang Poli Gigi (Lantai 1)',
                'extension' => 'Ext. 102',
                'status' => HealthService::STATUS_ACTIVE,
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Konseling Kesehatan Mental',
                'slug' => 'konseling-kesehatan-mental',
                'description' => 'Layanan konseling tatap muka yang aman dan rahasia untuk membantu mahasiswa mengelola stres akademik, kecemasan, adaptasi perkuliahan, dan keseimbangan hidup.',
                'staff_name' => 'Ratna Dewi, M.Psi., Psikolog',
                'staff_role' => 'Psikolog Klinis',
                'service_day' => 'Selasa & Kamis',
                'start_time' => '09:00:00',
                'end_time' => '15:00:00',
                'location' => 'Ruang Konseling Tenang (Lantai 2)',
                'extension' => 'Ext. 201',
                'status' => HealthService::STATUS_ACTIVE,
                'created_by' => $editor->id,
            ],
            [
                'name' => 'P3K & Gawat Darurat Kampus',
                'slug' => 'p3k-dan-gawat-darurat-kampus',
                'description' => 'Penanganan pertama cedera ringan hingga sedang, perawatan luka, observasi awal, stabilisasi pasien, dan koordinasi ambulans rujukan untuk kondisi darurat di area kampus.',
                'staff_name' => 'Ns. Siska Wulandari, S.Kep.',
                'staff_role' => 'Perawat Koordinator',
                'service_day' => 'Senin – Sabtu',
                'start_time' => '08:00:00',
                'end_time' => '16:00:00',
                'location' => 'Ruang Tindakan & P3K (Lantai 1)',
                'extension' => 'Ext. 109',
                'status' => HealthService::STATUS_ACTIVE,
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Surat Keterangan Sehat',
                'slug' => 'surat-keterangan-sehat',
                'description' => 'Pemeriksaan fisik dasar meliputi tekanan darah, tinggi/berat badan, tes buta warna, serta penerbitan surat keterangan sehat untuk magang, KKN, lomba, dan syarat administrasi.',
                'staff_name' => 'dr. Raka Mahendra',
                'staff_role' => 'Dokter Umum',
                'service_day' => 'Senin – Jumat',
                'start_time' => '08:30:00',
                'end_time' => '14:30:00',
                'location' => 'Ruang Poli 2 (Lantai 1)',
                'extension' => 'Ext. 104',
                'status' => HealthService::STATUS_ACTIVE,
                'created_by' => $editor->id,
            ],
            [
                'name' => 'Konsultasi Gizi Mahasiswa',
                'slug' => 'konsultasi-gizi-mahasiswa',
                'description' => 'Konseling pola makan seimbang ramah kantong mahasiswa, pengukuran indeks massa tubuh (IMT), dan panduan nutrisi harian untuk menunjang konsentrasi belajar dan kebugaran.',
                'staff_name' => 'Fitriani Putri, S.Gz.',
                'staff_role' => 'Ahli Gizi',
                'service_day' => 'Rabu & Jumat',
                'start_time' => '10:00:00',
                'end_time' => '14:00:00',
                'location' => 'Ruang Edukasi Gizi (Lantai 2)',
                'extension' => 'Ext. 203',
                'status' => HealthService::STATUS_ACTIVE,
                'created_by' => $editor->id,
            ],
            [
                'name' => 'Pelayanan Obat & Apotek Mini',
                'slug' => 'pelayanan-obat-dan-apotek-mini',
                'description' => 'Penyerahan obat sesuai resep dokter pusat kesehatan kampus, vitamin dasar, serta edukasi cara penggunaan dan penyimpanan obat yang aman oleh apoteker bertugas.',
                'staff_name' => 'apt. Dini Rahmawati, S.Farm.',
                'staff_role' => 'Apoteker',
                'service_day' => 'Senin – Jumat',
                'start_time' => '08:00:00',
                'end_time' => '16:00:00',
                'location' => 'Loket Apotek Mini (Lantai 1)',
                'extension' => 'Ext. 105',
                'status' => HealthService::STATUS_ACTIVE,
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Layanan Vaksinasi & Imunisasi Musiman',
                'slug' => 'layanan-vaksinasi-dan-imunisasi-musiman',
                'description' => 'Program vaksinasi influenza dan imunisasi pendukung berkala bagi civitas akademika. Saat ini sedang menunggu jadwal distribusi batch terbaru dari dinas kesehatan.',
                'staff_name' => 'Ns. Bagus Setiawan, S.Kep.',
                'staff_role' => 'Perawat Vaksinator',
                'service_day' => 'Sabtu',
                'start_time' => '08:30:00',
                'end_time' => '12:00:00',
                'location' => 'Ruang Imunisasi (Lantai 2)',
                'extension' => 'Ext. 205',
                'status' => HealthService::STATUS_INACTIVE,
                'created_by' => $admin->id,
            ],
        ];

        foreach ($services as $service) {
            HealthService::updateOrCreate(['slug' => $service['slug']], $service);
        }

        // Health Articles (6 artikel — 5 published, 1 draft)
        $articles = [
            [
                'title' => 'Menjaga Kesehatan Mental Mahasiswa di Tengah Padatnya Tugas Akademik',
                'slug' => 'menjaga-kesehatan-mental-mahasiswa-di-tengah-padatnya-tugas-akademik',
                'category' => 'Kesehatan Mental',
                'excerpt' => 'Kenali tanda kelelahan akademik sejak dini dan terapkan langkah praktis manajemen waktu, teknik relaksasi napas, serta kapan waktu tepat memanfaatkan konseling kampus.',
                'content' => "Masa perkuliahan sering kali menghadirkan tekanan ganda: tenggat tugas, ujian, organisasi, hingga adaptasi lingkungan baru. Menjaga kesehatan mental sama pentingnya dengan menjaga kesehatan fisik agar mahasiswa tetap fokus dan produktif.\n\nLangkah pertama yang dapat dilakukan adalah mengenali sinyal tubuh seperti sulit tidur berkepanjangan, mudah tersinggung, kehilangan motivasi belajar, atau sakit kepala berulang. Jangan abaikan tanda-tanda ini karena tubuh sedang meminta jeda.\n\nBuatlah jadwal harian yang realistis dengan membagi tugas besar menjadi bagian kecil. Sisipkan istirahat singkat 10–15 menit setiap 60–90 menit belajar, lakukan latihan pernapasan dalam (4-4-4), serta jaga komunikasi dengan teman maupun keluarga.\n\nJika keluhan terasa mengganggu aktivitas sehari-hari selama lebih dari dua minggu, segera kunjungi layanan Konseling Kesehatan Mental di lantai 2 Pusat Kesehatan Kampus. Seluruh sesi bersifat aman, suportif, dan terjaga kerahasiaannya.",
                'image' => 'images/artikel-mental.jpg',
                'author_id' => $admin->id,
                'published_at' => now()->subDays(2),
                'status' => HealthArticle::STATUS_PUBLISHED,
            ],
            [
                'title' => 'Panduan Gizi Seimbang Hemat untuk Anak Kos dan Mahasiswa Aktif',
                'slug' => 'panduan-gizi-seimbang-hemat-untuk-anak-kos-dan-mahasiswa-aktif',
                'category' => 'Gizi & Pola Hidup',
                'excerpt' => 'Tips sederhana menyusun menu harian bernutrisi lengkap tanpa menguras anggaran bulanan agar daya tahan tubuh dan konsentrasi kuliah tetap optimal.',
                'content' => "Keterbatasan waktu dan anggaran sering membuat mahasiswa memilih makanan cepat saji setiap hari. Padahal, gizi seimbang sangat bisa diwujudkan dengan bahan sederhana dan terjangkau.\n\nGunakan prinsip isi piringku: setengah bagian piring berisi sayuran dan buah segar, seperempat karbohidrat kompleks seperti nasi merah atau kentang, dan seperempat protein seperti telur, tempe, tahu, ikan, atau ayam.\n\nBiasakan membawa botol minum sendiri untuk memenuhi kebutuhan 2 liter air per hari dan kurangi minuman manis kemasan berlebih. Siapkan camilan sehat seperti pisang, kacang rebus, atau roti gandum untuk menemani kelas panjang.\n\nApabila Anda memiliki target kesehatan khusus, manfaatkan jadwal Konsultasi Gizi Mahasiswa setiap Rabu dan Jumat di Pusat Kesehatan Kampus.",
                'image' => 'images/artikel-gizi.jpg',
                'author_id' => $editor->id,
                'published_at' => now()->subDays(5),
                'status' => HealthArticle::STATUS_PUBLISHED,
            ],
            [
                'title' => 'Pentingnya Imunisasi dan Skrining Kesehatan Berkala di Lingkungan Kampus',
                'slug' => 'pentingnya-imunisasi-dan-skrining-kesehatan-berkala-di-lingkungan-kampus',
                'category' => 'Pencegahan',
                'excerpt' => 'Interaksi padat di ruang kelas dan laboratorium meningkatkan risiko penularan infeksi ringan. Skrining rutin dan imunisasi menjadi langkah pencegahan paling efektif.',
                'content' => "Aktivitas akademik melibatkan pertemuan banyak orang dalam ruangan tertutup setiap hari. Kondisi ini membuat pencegahan penyakit menular seperti influenza menjadi prioritas bersama.\n\nPemeriksaan kesehatan berkala minimal satu kali setahun membantu mendeteksi gangguan sejak tahap awal, mulai dari tekanan darah, anemia ringan, hingga keluhan penglihatan yang sering mengganggu proses belajar.\n\nSelain skrining, biasakan etika batuk, mencuci tangan dengan sabun setelah dari fasilitas umum, serta menggunakan masker bila sedang mengalami gejala flu. Pastikan juga istirahat cukup dan segera memeriksakan diri ke Poli Umum jika demam berlanjut lebih dari dua hari.",
                'image' => 'images/artikel-vaksin.jpg',
                'author_id' => $admin->id,
                'published_at' => now()->subDays(9),
                'status' => HealthArticle::STATUS_PUBLISHED,
            ],
            [
                'title' => 'Langkah Dasar Pertolongan Pertama (P3K) Saat Cedera Ringan di Kampus',
                'slug' => 'langkah-dasar-pertolongan-pertama-p3k-saat-cedera-ringan-di-kampus',
                'category' => 'P3K',
                'excerpt' => 'Ketahui prosedur penanganan awal untuk luka gores, keseleo saat olahraga, maupun pingsan ringan sebelum petugas medis kampus tiba di lokasi.',
                'content' => "Cedera ringan seperti luka tergores, terkilir di lapangan olahraga, atau pusing hingga hampir pingsan saat upacara dapat terjadi kapan saja di lingkungan kampus.\n\nUntuk luka gores ringan, bersihkan tangan terlebih dahulu, bilas luka dengan air bersih mengalir, keringkan lembut dengan kasa steril, lalu oleskan cairan antiseptik dan tutup dengan plester bersih.\n\nPada kasus keseleo, terapkan prinsip RICE: Rest (istirahatkan area cedera), Ice (kompres dingin 15–20 menit), Compression (balut elastis tidak terlalu ketat), dan Elevation (posisikan lebih tinggi dari jantung).\n\nApabila korban mengalami pendarahan hebat, tidak sadar, atau sesak napas, segera hubungi nomor darurat P3K Pusat Kesehatan Kampus di (0511) 555-0199.",
                'image' => 'images/artikel-p3k.jpg',
                'author_id' => $editor->id,
                'published_at' => now()->subDays(12),
                'status' => HealthArticle::STATUS_PUBLISHED,
            ],
            [
                'title' => 'Kebiasaan Kecil Menjaga Kesehatan Gigi dan Mulut Selama Masa Kuliah',
                'slug' => 'kebiasaan-kecil-menjaga-kesehatan-gigi-dan-mulut-selama-masa-kuliah',
                'category' => 'Kesehatan Gigi',
                'excerpt' => 'Sakit gigi dapat mengganggu fokus belajar dan kualitas istirahat. Simak jadwal sikat gigi yang benar dan manfaat pemeriksaan rutin setiap enam bulan.',
                'content' => "Konsumsi kopi manis, minuman bersoda, dan kebiasaan begadang sering membuat mahasiswa lupa menjaga kebersihan gigi dan mulut. Plak yang menumpuk berisiko memicu gigi berlubang serta radang gusi.\n\nSikatlah gigi dua kali sehari selama minimal dua menit—setelah sarapan dan tepat sebelum tidur malam—menggunakan pasta gigi berfluoride. Lengkapi dengan berkumur air putih setelah minum kopi atau makanan manis.\n\nLakukan pemeriksaan dan pembersihan karang gigi rutin setiap enam bulan sekali di Poli Gigi & Mulut Pusat Kesehatan Kampus setiap Senin, Rabu, dan Jumat.",
                'image' => 'images/artikel-gigi.jpg',
                'author_id' => $admin->id,
                'published_at' => now()->subDays(16),
                'status' => HealthArticle::STATUS_PUBLISHED,
            ],
            [
                'title' => 'Draf: Strategi Memperbaiki Kualitas Tidur Setelah Pekan Ujian',
                'slug' => 'strategi-memperbaiki-kualitas-tidur-setelah-pekan-ujian',
                'category' => 'Kebugaran & Tidur',
                'excerpt' => 'Artikel panduan pemulihan jam biologis tubuh setelah begadang ujian agar kebugaran dan daya ingat kembali prima di semester berikutnya.',
                'content' => "Setelah melewati pekan ujian yang padat, banyak mahasiswa mengalami pergeseran jam tidur. Artikel ini masih dalam proses penyuntingan akhir oleh tim dokter dan psikolog kampus sebelum dipublikasikan ke portal publik.",
                'image' => 'images/artikel-tidur.jpg',
                'author_id' => $editor->id,
                'published_at' => null,
                'status' => HealthArticle::STATUS_DRAFT,
            ],
        ];

        foreach ($articles as $article) {
            HealthArticle::updateOrCreate(['slug' => $article['slug']], $article);
        }

        // Facilities (4 fasilitas)
        $facilities = [
            [
                'name' => 'Ruang Pemeriksaan Poli Umum',
                'slug' => 'ruang-pemeriksaan-poli-umum',
                'description' => 'Ruang konsultasi dokter umum yang bersih, ber-AC, dan dilengkapi tempat tidur pemeriksaan, tensimeter digital, stetoskop, serta alat skrining kesehatan dasar.',
                'location' => 'Lantai 1 — Ruang 101 & 102',
                'capacity' => '2 ruang pemeriksaan aktif',
                'image' => 'images/fasilitas-poli.jpg',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Ruang Tindakan & P3K Darurat',
                'slug' => 'ruang-tindakan-dan-p3k-darurat',
                'description' => 'Dilengkapi peralatan pertolongan pertama lengkap, bed observasi, oksigen portabel, lemari obat steril, dan tandu evakuasi untuk respon cepat kejadian darurat kampus.',
                'location' => 'Lantai 1 — Ruang 109 (Akses Langsung)',
                'capacity' => '3 bed observasi',
                'image' => 'images/fasilitas-p3k.jpg',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Ruang Konseling Kesehatan Mental',
                'slug' => 'ruang-konseling-kesehatan-mental',
                'description' => 'Ruangan privat kedap suara dengan suasana tenang, pencahayaan hangat alami, dan tata ruang nyaman guna mendukung sesi konseling psikologis yang aman dan rahasia.',
                'location' => 'Lantai 2 — Ruang 201',
                'capacity' => '1–3 orang (privat)',
                'image' => 'images/fasilitas-konseling.jpg',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Apotek Mini Kampus',
                'slug' => 'apotek-mini-kampus',
                'description' => 'Unit layanan kefarmasian internal yang menyediakan obat dasar sesuai resep dokter klinik, vitamin penunjang stamina, dan perlengkapan P3K standar dengan pengawasan apoteker.',
                'location' => 'Lantai 1 — Loket Timur',
                'capacity' => 'Pelayanan cepat 1 loket',
                'image' => 'images/fasilitas-apotek.jpg',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['slug' => $facility['slug']], $facility);
        }

        // Announcements (4 pengumuman)
        $announcements = [
            [
                'title' => 'Jadwal Skrining Kesehatan Berkala Mahasiswa Baru & Aktif',
                'slug' => 'jadwal-skrining-kesehatan-berkala-mahasiswa',
                'summary' => 'Pemeriksaan tekanan darah, IMT, dan konsultasi kesehatan dasar gratis dibuka setiap Selasa dan Kamis sepanjang bulan ini.',
                'content' => "Pusat Kesehatan Kampus menyelenggarakan program skrining kesehatan berkala gratis bagi seluruh mahasiswa aktif dan civitas akademika.\n\nPemeriksaan meliputi pengecekan tekanan darah, berat badan, tinggi badan, indeks massa tubuh (IMT), serta konsultasi singkat bersama dokter umum.\n\nSilakan datang langsung ke Gedung Layanan Kesehatan Kampus Lantai 1 setiap hari Selasa dan Kamis pukul 08.30 – 14.00 WITA dengan membawa kartu identitas kampus.",
                'is_pinned' => true,
                'published_at' => now()->subDays(1),
                'status' => Announcement::STATUS_PUBLISHED,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Informasi Pembaruan Jam Layanan Poli Gigi Hari Jumat',
                'slug' => 'pembaruan-jam-layanan-poli-gigi-hari-jumat',
                'summary' => 'Mulai pekan depan, pelayanan Poli Gigi pada hari Jumat beroperasi pukul 09.00 – 11.30 WITA dan dilanjutkan pukul 13.00 – 14.00 WITA.',
                'content' => "Sehubungan dengan penyesuaian waktu istirahat hari Jumat, layanan Poli Gigi & Mulut akan membuka pendaftaran pagi hingga pukul 11.00 WITA.\n\nPasien dianjurkan memeriksa ketersediaan jadwal terbaru di halaman Layanan Kesehatan sebelum berkunjung. Untuk keadaan darurat nyeri hebat, layanan P3K tetap siaga.",
                'is_pinned' => false,
                'published_at' => now()->subDays(4),
                'status' => Announcement::STATUS_PUBLISHED,
                'created_by' => $editor->id,
            ],
            [
                'title' => 'Pembukaan Pendaftaran Sesi Konseling Kesehatan Mental Semester Ini',
                'slug' => 'pembukaan-sesi-konseling-kesehatan-mental-semester-ini',
                'summary' => 'Mahasiswa dapat berkonsultasi dengan psikolog klinis secara gratis setiap Selasa dan Kamis di Ruang Konseling Lantai 2.',
                'content' => "Pusat Kesehatan Kampus kembali membuka kuota layanan konseling kesehatan mental individu maupun diskusi kelompok kecil untuk mendukung kesejahteraan psikologis selama perkuliahan.\n\nKunjungi meja resepsionis atau hubungi nomor layanan (0511) 555-0132 untuk konfirmasi ketersediaan slot sesi.",
                'is_pinned' => false,
                'published_at' => now()->subDays(7),
                'status' => Announcement::STATUS_PUBLISHED,
                'created_by' => $editor->id,
            ],
            [
                'title' => 'Pemberitahuan Sementara: Penjadwalan Ulang Vaksinasi Musiman',
                'slug' => 'penjadwalan-ulang-vaksinasi-musiman',
                'summary' => 'Layanan vaksinasi influenza sedang dalam masa persiapan batch baru dan status jadwal sementara ditandai Tidak Aktif.',
                'content' => "Mohon maaf atas ketidaknyamanan yang terjadi. Layanan Vaksinasi & Imunisasi Musiman saat ini berstatus sementara Tidak Aktif sambil menunggu konfirmasi distribusi stok vaksin terbaru.\n\nJadwal pembukaan kembali akan segera diumumkan melalui halaman Pengumuman dan Layanan Kesehatan portal ini.",
                'is_pinned' => false,
                'published_at' => now()->subDays(11),
                'status' => Announcement::STATUS_PUBLISHED,
                'created_by' => $admin->id,
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::updateOrCreate(['slug' => $announcement['slug']], $announcement);
        }
    }
}
