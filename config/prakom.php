<?php

return [
    'allow_public_registration' => (bool) env('ALLOW_PUBLIC_REGISTRATION', false),

    'modules_source_path' => env('PRAKOM_MODULES_SOURCE', base_path('../Modul Pranata Komputer Ahli Pertama')),
    'skb_pdf_source_path' => env('PRAKOM_SKB_PDF_SOURCE', base_path('../5457_Materi-Pokok-SKB-dengan-CAT-Pengadaan-CPNS-TA-2024.pdf')),
    'benchmarks_source_path' => env('PRAKOM_BENCHMARKS_SOURCE', base_path('referensiskdskbprakom')),

    'formation' => [
        'title' => 'Pranata Komputer Ahli Pertama',
        'agency' => 'Badan Pusat Statistik (BPS) — Kantor Regional Jawa Timur',
        'short_agency' => 'BPS Kanreg Jawa Timur',
        'year' => 2026,
        'target_appointment_year' => 2027,
        'type' => 'UMUM',
        'quota' => 18,
        'skb_multiplier' => 3,
        'age_range' => '18 - 35 tahun',
        'salary_estimate' => 'Golongan III/a (Sesuai Ketentuan CPNS BPS)',
        'min_ipk' => 2.75,
        'syllabus_ref' => 'MenPANRB No. B/5457/M.SM.01.00/2024 (No. 404)',
    ],

    'passing_grade_2026_umum' => [
        'twk' => 65,
        'tiu' => 80,
        'tkp' => 166,
        'max_twk' => 150,
        'max_tiu' => 175,
        'max_tkp' => 225,
        'max_total' => 550,
    ],

    'weights' => [
        'skd' => 0.40,
        'skb_total' => 0.60,
        'skb_cat_share' => 1.00,        // 100% Full CAT BKN (tanpa wawancara, psikotes, maupun tes praktik)
        'skb_cat_effective' => 0.60,
    ],

    'official_links' => [
        [
            'title' => 'Portal SSCASN BKN',
            'url' => 'https://sscasn.bkn.go.id/',
            'description' => 'Portal resmi pendaftaran seleksi CASN Nasional 2026 dan konfirmasi penggunaan nilai SKD 2024.',
        ],
        [
            'title' => 'Portal Resmi BPS RI (Info CASN: casn.bps.go.id saat dibuka)',
            'url' => 'https://www.bps.go.id/id',
            'description' => 'Kanal utama Badan Pusat Statistik untuk pengumuman resmi formasi dan informasi kelembagaan.',
        ],
        [
            'title' => 'BPS Provinsi Jawa Timur',
            'url' => 'https://jatim.bps.go.id/id',
            'description' => 'Portal resmi Badan Pusat Statistik wilayah Provinsi Jawa Timur (lokasi target 18 formasi).',
        ],
        [
            'title' => 'Pusdiklat BPS RI',
            'url' => 'https://pusdiklat.bps.go.id/',
            'description' => 'Pusat Pendidikan dan Pelatihan BPS selaku instansi pembina Jabatan Fungsional Pranata Komputer.',
        ],
        [
            'title' => 'JDIH Badan Pusat Statistik',
            'url' => 'https://jdih.bps.go.id/public/',
            'description' => 'Akses peraturan resmi BPS termasuk pedoman uji kompetensi & kamus kompetensi teknis Pranata Komputer.',
        ],
        [
            'title' => 'Portal Satu Data Indonesia',
            'url' => 'https://data.go.id/',
            'description' => 'Referensi implementasi Perpres 39/2019 tentang Satu Data Indonesia dan tata kelola data nasional.',
        ],
    ],
];
