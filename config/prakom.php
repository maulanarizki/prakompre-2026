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

    'session_packs' => [
        'session_1' => [
            'key' => 'session_1',
            'number' => 1,
            'short_label' => 'Sesi 1 SKB Full',
            'title' => 'Sesi 1: Simulasi Full #1',
            'tier' => 'dasar',
            'tier_label' => 'Dasar & Menengah',
            'description' => 'Gabungan proporsional 6 Pokok Materi SKB Prakom (IT Enterprise, MLTI, Pengelolaan Data, Manrisk TI, Infrastruktur TI, SI & Multimedia). Soal unik tiap sesi.',
        ],
        'session_2' => [
            'key' => 'session_2',
            'number' => 2,
            'short_label' => 'Sesi 2 SKB Full',
            'title' => 'Sesi 2: Simulasi Full #2',
            'tier' => 'dasar',
            'tier_label' => 'Menengah & Kasus',
            'description' => 'Latihan penuh 100 soal unik lintas 6 Pokok Materi dengan penekanan skenario operasional layanan, basis data, jaringan, dan keamanan.',
        ],
        'session_3' => [
            'key' => 'session_3',
            'number' => 3,
            'short_label' => 'Sesi 3 SKB Full',
            'title' => 'Sesi 3: Simulasi Full #3',
            'tier' => 'dasar',
            'tier_label' => 'Komprehensif',
            'description' => 'Tryout lengkap 100 soal unik mencakup pengayaan evaluasi SPBE, SQL modern, Zero Trust, cloud-native, dan rekayasa perangkat lunak.',
        ],
        'session_4' => [
            'key' => 'session_4',
            'number' => 4,
            'short_label' => 'Sesi 4 SKB Full (HOTS)',
            'title' => 'Sesi 4: Simulasi Full #4 (HOTS Kasus)',
            'tier' => 'hots',
            'tier_label' => 'HOTS • Anti-Tebak',
            'description' => 'Studi kasus implementasi & komparasi konsep ketat lintas 6 materi dengan pengecoh simetris serta pembahasan detail seluruh opsi A–E.',
        ],
        'session_5' => [
            'key' => 'session_5',
            'number' => 5,
            'short_label' => 'Sesi 5 SKB Full (HOTS)',
            'title' => 'Sesi 5: Simulasi Full #5 (HOTS Teknis)',
            'tier' => 'hots',
            'tier_label' => 'HOTS • Kalkulasi & Trace',
            'description' => 'Analisis kueri SQL & isolasi, kalkulasi CIDR/RAID/SLA/risiko ALE/multimedia, troubleshooting jaringan, serta pembahasan menyeluruh tiap opsi.',
        ],
        'session_6' => [
            'key' => 'session_6',
            'number' => 6,
            'short_label' => 'Sesi 6 SKB Full (HOTS)',
            'title' => 'Sesi 6: Simulasi Full #6 (Tryout Akbar)',
            'tier' => 'hots',
            'tier_label' => 'HOTS • Regulasi & Multi-Domain',
            'description' => 'Uji ketahanan akhir berstandar CAT BKN pada batas kewenangan Ahli Pertama, SPBE/SDI/UU PDP/BSSN, dan trade-off arsitektur enterprise.',
        ],
        'session_7' => [
            'key' => 'session_7',
            'number' => 7,
            'short_label' => 'Sesi 7 SKB (CPNS 2024 #1)',
            'title' => 'Sesi 7: Simulasi CPNS 2024 #1 (Proporsional BKN)',
            'tier' => 'cpns_2024',
            'tier_label' => 'CPNS 2024 • Proporsional 25/50/25',
            'description' => 'Komposisi realistis CAT BKN CPNS 2024 (25% Konsep Anti-Tebak, 50% Kasus Instansi, 25% HOTS) lintas 6 Pokok Materi + kewenangan Prakom & SPBE/SDI secara teracak.',
        ],
        'session_8' => [
            'key' => 'session_8',
            'number' => 8,
            'short_label' => 'Sesi 8 SKB (CPNS 2024 #2)',
            'title' => 'Sesi 8: Simulasi CPNS 2024 #2 (Operasional & FR)',
            'tier' => 'cpns_2024',
            'tier_label' => 'CPNS 2024 • Kasus Operasional & FR',
            'description' => 'Menyerupai pola FR SKB 2024: kueri SQL/normalisasi, subnetting/routing/firewall, layanan ITIL/SLA, PermenPANRB 5/2020 & UU PDP, serta SDLC/OWASP/GIS teracak.',
        ],
        'session_9' => [
            'key' => 'session_9',
            'number' => 9,
            'short_label' => 'Sesi 9 SKB (CPNS 2024 #3)',
            'title' => 'Sesi 9: Simulasi CPNS 2024 #3 (Gladi Bersih Nasional)',
            'tier' => 'cpns_2024',
            'tier_label' => 'CPNS 2024 • Gladi Bersih Akhir',
            'description' => 'Gladi bersih berstandar CAT BKN (100 soal acak tanpa bocoran label topik & batas waktu ~54 detik/soal) memadukan teori cepat, skenario analitis, dan kalkulasi presisi.',
        ],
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
