<?php

return [
    'name' => 'Portal Pusat Kesehatan Kampus',
    'short_name' => 'Pusat Kesehatan Kampus',
    'tagline' => 'Layanan Kesehatan Kampus Terpercaya untuk Civitas Akademika',
    'description' => 'Pusat layanan kesehatan resmi kampus yang menyediakan pelayanan poli umum, poli gigi, konseling kesehatan mental, P3K, serta edukasi kesehatan bagi mahasiswa dan civitas akademika.',
    'address' => 'Gedung Layanan Kesehatan Kampus Lt. 1, Jl. Pendidikan Sehat No. 32, Kompleks Kampus Terpadu',
    'city' => 'Banjarmasin, Kalimantan Selatan 70123',
    'phone' => '(0511) 555-0132',
    'emergency_phone' => '(0511) 555-0199',
    'email' => 'layanan@pusatkesehatankampus.ac.id',
    'hours' => [
        ['day' => 'Senin – Kamis', 'time' => '08.00 – 16.00 WITA'],
        ['day' => 'Jumat', 'time' => '08.00 – 15.00 WITA'],
        ['day' => 'Sabtu', 'time' => '08.00 – 12.00 WITA (Poli Umum & P3K)'],
        ['day' => 'Minggu & Hari Libur', 'time' => 'Siaga P3K Terjadwal'],
    ],
    'head' => [
        'name' => 'dr. Nadia Larasati, M.Kes.',
        'role' => 'Kepala Pusat Kesehatan Kampus',
        'photo' => 'images/kepala-klinik.jpg',
        'greeting' => 'Selamat datang di Portal Pusat Kesehatan Kampus. Kami berkomitmen menghadirkan layanan kesehatan yang ramah, cepat, dan mudah diakses oleh seluruh mahasiswa dan civitas akademika. Melalui portal ini, Anda dapat memantau jadwal praktik tenaga kesehatan, menemukan informasi fasilitas, serta membaca artikel edukasi untuk menjaga kebugaran selama masa studi.',
    ],
    'organization' => [
        ['name' => 'dr. Nadia Larasati, M.Kes.', 'role' => 'Kepala Pusat Kesehatan Kampus', 'unit' => 'Pimpinan & Koordinasi Layanan'],
        ['name' => 'dr. Raka Mahendra', 'role' => 'Dokter Umum Koordinator', 'unit' => 'Poli Umum & Surat Keterangan Sehat'],
        ['name' => 'drg. Aditya Pratama', 'role' => 'Dokter Gigi', 'unit' => 'Poli Kesehatan Gigi & Mulut'],
        ['name' => 'Ratna Dewi, M.Psi., Psikolog', 'role' => 'Psikolog Klinis', 'unit' => 'Konseling Kesehatan Mental'],
        ['name' => 'Ns. Siska Wulandari, S.Kep.', 'role' => 'Koordinator Keperawatan & P3K', 'unit' => 'Tindakan, P3K & Imunisasi'],
        ['name' => 'apt. Dini Rahmawati, S.Farm.', 'role' => 'Apoteker Penanggung Jawab', 'unit' => 'Apotek Mini & Edukasi Obat'],
    ],
    'article_categories' => [
        'Kesehatan Mental',
        'Gizi & Pola Hidup',
        'Pencegahan',
        'P3K',
        'Kesehatan Gigi',
        'Kebugaran & Tidur',
    ],
    'service_days' => [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
    ],
];
