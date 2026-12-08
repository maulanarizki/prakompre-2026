<?php

return [
    // ==================== SESSION 4 (16 soal): Studi Kasus Implementasi & Komparasi Konsep Ketat ====================
    [
        'session_pack' => 'session_4',
        'stem' => 'BPS sedang memodernisasi sistem pelaporan survei harga konsumen agar terhubung dengan portal publik dan sistem keuangan internal. Tim arsitek telah merampungkan pemetaan aktor dan alur validasi berjenjang pada Fase B TOGAF ADM, tetapi muncul perdebatan apakah penentuan spesifikasi server Kubernetes dan skema cloud harus dilakukan sebelum merancang model entitas data logis serta katalog antarmuka aplikasi. Berdasarkan ketergantungan fase TOGAF ADM, keputusan arsitektur yang paling tepat adalah...',
        'options' => [
            'A' => 'Menetapkan rancangan entitas data dan antarmuka aplikasi pada Fase C terlebih dahulu sebagai dasar penentuan kapasitas teknologi pada Fase D',
            'B' => 'Menetapkan spesifikasi klaster server pada Fase D terlebih dahulu sebagai acuan tim pengembang menyusun struktur entitas data dan antarmuka',
            'C' => 'Menyusun rencana migrasi proyek dan kontrak implementasi pada Fase F–G terlebih dahulu sebelum memodelkan struktur entitas data dan aplikasi',
            'D' => 'Mengulang siklus mulai dari Preliminary Phase karena penambahan antarmuka aplikasi menuntut penyesuaian prinsip arsitektur secara menyeluruh',
            'E' => 'Mengintegrasikan spesifikasi perangkat keras, model entitas data, dan rancangan kapasitas teknologi ke dalam Fase A agar disahkan bersamaan',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam siklus TOGAF Architecture Development Method (ADM), **Fase C (Information Systems Architectures: Data & Application)** berada tepat setelah Fase B (Business Architecture) dan sebelum **Fase D (Technology Architecture)**. Struktur entitas data logis (*Data Architecture*) serta layanan dan antarmuka pertukaran sistem (*Application Architecture*) harus ditetapkan lebih dulu untuk menerjemahkan kebutuhan proses bisnis menjadi kebutuhan pemrosesan, penyimpanan, latensi, dan keamanan yang menjadi masukan langsung bagi perancangan infrastruktur teknologi di Fase D.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Menentukan infrastruktur Fase D sebelum Fase C menyebabkan perancangan teknologi bersifat spekulatif (*technology-driven*) tanpa dasar beban data dan pola integrasi aplikasi dari Fase C.
- **Opsi C:** Fase F (*Migration Planning*) dan Fase G (*Implementation Governance*) justru bergantung pada *Gap Analysis* dan *Building Blocks* yang dihasilkan dari Fase B, C, dan D, bukan mendahuluinya.
- **Opsi D:** Penambahan kebutuhan antarmuka dikelola secara kontinu melalui *Requirements Management* di pusat siklus ADM tanpa perlu membatalkan prinsip dasar pada *Preliminary Phase*.
- **Opsi E:** Fase A (*Architecture Vision*) hanya menghasilkan visi tingkat tinggi dan *Statement of Architecture Work* untuk mendapat persetujuan awal, bukan tempat merinci skema data maupun spesifikasi klaster infrastruktur.

**Poin Kunci Ujian:** Alur ketergantungan inti TOGAF ADM selalu bergerak berurutan dari Business (Fase B) → Data & Application (Fase C) → Technology (Fase D) yang disinkronkan melalui Requirements Management.
MD,
        'source_ref' => 'TOGAF Standard ADM Phase B, C, D & Requirements Management',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Saat merancang arsitektur sistem statistik sektoral, tim BPS mengambil standar protokol autentikasi OAuth 2.0/OIDC umum dari Architecture Repository, memadukannya dengan referensi arsitektur layanan publik pemerintahan nasional, lalu menyusun rancangan modul validasi kuesioner mikrodata khas BPS. Dalam konsep Enterprise Continuum pada TOGAF, pergerakan klasifikasi artefak dari standar umum menuju desain spesifik instansi tersebut menggambarkan pergeseran pada sumbu...',
        'options' => [
            'A' => 'Implementation Governance menuju Preliminary Phase melalui penataan ulang blok bangunan di dalam Standards Information Base',
            'B' => 'Organization-Specific Architecture menuju Foundation Architecture guna menyeragamkan seluruh proses bisnis instansi secara global',
            'C' => 'Solutions Continuum menuju Architecture Continuum melalui abstraksi produk fisik menjadi model konsep logis organisasi',
            'D' => 'Transition Architecture menuju Baseline Architecture sebagai langkah penyelarasan kondisi sasaran ke dalam portofolio eksisting',
            'E' => 'Architecture Continuum dari Foundation, Common Systems, dan Industry Architecture menuju Organization-Specific Architecture',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
**Enterprise Continuum** dalam TOGAF mengelompokkan aset arsitektur (*Architecture Continuum*) dan solusi (*Solutions Continuum*) dari tingkat paling generik/abstrak hingga paling spesifik organisasi: dimulai dari **Foundation Architectures** (prinsip & standar dasar universal seperti OAuth/HTTP), bergerak ke **Common Systems Architectures** (pola umum seperti keamanan atau manajemen dokumen), **Industry Architectures** (referensi sektor tertentu seperti pemerintahan/SPBE atau statistik), hingga **Organization-Specific Architectures** (arsitektur khusus untuk misi dan kebutuhan unik suatu instansi seperti validasi mikrodata BPS).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Implementation Governance* (Fase G) dan *Preliminary Phase* adalah fase siklus ADM yang mengawal kepatuhan implementasi serta menata kapabilitas awal, bukan spektrum klasifikasi generik-ke-spesifik dalam *Enterprise Continuum*.
- **Opsi B:** Arah pergerakan pada skenario adalah dari standar generik (*Foundation*) ke rancangan khusus instansi (*Organization-Specific*), bukan membalik arah menuju penyeragaman global.
- **Opsi C:** Abstraksi menuju konsep di *Architecture Continuum* berbeda dari skenario yang justru mengkhususkan standar umum hingga ke tingkat organisasi, dan realisasi fisik bergerak dari *Architecture* ke *Solutions Continuum*.
- **Opsi D:** Pergerakan dari *Transition Architecture* ke *Baseline Architecture* membalik arah evolusi arsitektur pada Fase E/F serta tidak menjelaskan klasifikasi tingkat spesialisasi pada *Enterprise Continuum*.

**Poin Kunci Ujian:** Sumbu kanan-kiri TOGAF Architecture Continuum berurutan: Foundation → Common Systems → Industry → Organization-Specific Architecture.
MD,
        'source_ref' => 'TOGAF Standard — Enterprise Continuum & Architecture Repository',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Pada tahap inisiasi proyek integrasi data registrasi sosial ekonomi lintas instansi, muncul resistensi dari pengelola data daerah yang khawatir sistem baru menambah beban entri ganda, sementara pimpinan menginginkan kejelasan manfaat bisnis sebelum menyetujui Statement of Architecture Work. Untuk memetakan tingkat kekuasaan serta kepentingan para pemangku kepentingan sekaligus memvalidasi kebutuhan bisnis konkret pada Fase A TOGAF ADM, kombinasi teknik yang paling tepat diterapkan adalah...',
        'options' => [
            'A' => 'Technical Reference Model dan Architecture Repository untuk memetakan daftar perangkat lunak serta standar teknologi bisnis',
            'B' => 'Stakeholder Management Matrix dan teknik Business Scenarios untuk memetakan pengaruh aktor serta menguji masalah bisnis',
            'C' => 'Consolidated Gaps Matrix dan Architecture Definition Increments untuk memetakan paket solusi bisnis dan transisi layanan',
            'D' => 'Architecture Compliance Assessment dan teknik Dispensation Review untuk memetakan tingkat kepatuhan teknis unit kerja',
            'E' => 'Implementation Factor Matrix dan teknik Gap Analysis untuk memetakan risiko proyek serta kesenjangan anggaran bisnis',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Pada **Fase A (Architecture Vision)** TOGAF ADM, dua teknik kunci untuk menyelaraskan ekspektasi organisasi sebelum mengesahkan *Statement of Architecture Work* adalah **Stakeholder Management Matrix** (memetakan pemangku kepentingan berdasarkan matriks *Power vs Interest* beserta strategi komunikasinya) dan **Business Scenarios** (teknik terstruktur untuk mengidentifikasi permasalahan bisnis nyata, aktor, lingkungan, dan hasil bisnis yang diharapkan sehingga kekhawatiran entri ganda tervalidasi sejak awal).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *TRM* dan *Architecture Repository* berperan menyimpan taksonomi standar teknologi (terutama acuan Fase D), bukan instrumen pemetaan pengaruh aktor maupun validasi masalah bisnis di Fase A.
- **Opsi C:** *Consolidated Gaps, Solutions, and Dependencies Matrix* dan *Architecture Definition Increments* merupakan artefak **Fase E** (*Opportunities and Solutions*), setelah domain B–D rampung.
- **Opsi D:** *Architecture Compliance Assessment* dan *Dispensation Review* dijalankan pada **Fase G** (*Implementation Governance*) saat proyek implementasi berjalan, bukan pada tahap inisiasi visi.
- **Opsi E:** *Implementation Factor Matrix* digunakan pada Fase E/F untuk menilai faktor implementasi, sementara *Gap Analysis* membandingkan *Baseline* vs *Target* pada Fase B–D, bukan mengurai resistensi pemangku kepentingan di Fase A.

**Poin Kunci Ujian:** Fase A TOGAF ADM mengandalkan Stakeholder Map Matrix dan teknik Business Scenarios untuk mengunci komitmen pemangku kepentingan dan validitas visi bisnis.
MD,
        'source_ref' => 'TOGAF ADM Phase A — Stakeholder Management & Business Scenarios',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Hasil evaluasi tata kelola TI di sebuah lembaga menunjukkan bahwa Dewan Pengarah telah menetapkan piagam prinsip dan kerangka tata kelola TI organisasi. Namun, Direktur TI belum menjabarkannya menjadi struktur organisasi TI operasional, pembagian peran manajerial, serta mekanisme pengelolaan kebijakan teknis harian. Di sisi lain, unit pengawas internal belum melakukan tinjauan independen atas efektivitas sistem pengendalian intern TI. Pemetaan objektif COBIT 2019 yang tepat atas tiga kondisi tersebut secara berurutan adalah...',
        'options' => [
            'A' => 'APO01 telah ditetapkan di level tata kelola, EDM01 belum dijalankan di level manajemen, dan BAI11 memantau pengendalian internal',
            'B' => 'EDM02 telah ditetapkan di level tata kelola, DSS01 belum menyusun kerangka manajemen TI, dan MEA03 mengelola pengendalian vendor',
            'C' => 'EDM01 telah ditetapkan di level tata kelola, APO01 belum dijalankan di level manajemen, dan MEA02/MEA04 belum terpenuhi',
            'D' => 'APO02 telah ditetapkan di level tata kelola, EDM03 belum menyusun struktur manajemen TI, dan DSS06 menjalankan audit eksternal',
            'E' => 'MEA01 telah ditetapkan di level tata kelola, BAI01 belum membentuk peran manajemen TI, dan EDM05 melakukan evaluasi pengendalian',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
COBIT 2019 memisahkan secara ketat peran **Governing Body (EDM)** dan **Management (APO/BAI/DSS/MEA)**:
1. Penetapan prinsip dan kerangka tata kelola oleh Dewan Pengarah merupakan cakupan **EDM01 (Ensured Governance Framework Setting and Maintenance)** yang sudah berjalan.
2. Penerjemahan arahan tata kelola menjadi struktur organisasi TI, pembagian peran, dan kebijakan manajemen TI operasional merupakan tanggung jawab manajemen pada **APO01 (Managed I&T Management Framework)** yang belum dijalankan.
3. Peninjauan independen efektivitas sistem pengendalian intern dan pemberian jaminan objektif merupakan ranah **MEA02 (Managed System of Internal Control)** dan **MEA04 (Managed Assurance)**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Terbalik antara EDM01 (domain *Governance* di level dewan, bukan manajemen) dan APO01 (domain *Management* yang justru belum berjalan), serta BAI11 berkaitan dengan *Managed Projects* bukan audit internal.
- **Opsi B:** EDM02 fokus pada *Benefits Delivery*, DSS01 pada *Managed Operations*, dan MEA03 pada kepatuhan regulasi eksternal (bukan pengelolaan vendor yang ada di APO10).
- **Opsi D:** APO02 adalah *Managed Strategy* oleh manajemen (bukan dewan pengarah), EDM03 adalah *Risk Optimization*, dan DSS06 mengelola kontrol proses bisnis operasional (bukan audit eksternal independen).
- **Opsi E:** MEA01 adalah pemantauan kinerja dan kesesuaian oleh manajemen, BAI01 mengelola program proyek, dan EDM05 mengelola keterlibatan pemangku kepentingan di level dewan.

**Poin Kunci Ujian:** EDM01 menetapkan kerangka tata kelola di tingkat pimpinan/dewan, APO01 mengelola kerangka manajemen TI operasional, sementara MEA02 & MEA04 mengawal kontrol internal dan assurance independen.
MD,
        'source_ref' => 'COBIT 2019 Governance and Management Objectives (EDM01, APO01, MEA02, MEA04)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Peluncuran portal pengolahan data survei baru berjalan mulus dari sisi fungsionalitas kode, tetapi dua bulan setelah go-live mayoritas petugas daerah tetap kembali memakai aplikasi lama karena belum memahami manfaat perubahan serta tidak tersedia pendampingan adopsi kerja. Selain itu, saat hari peluncuran sempat terjadi kegagalan layanan akibat tidak dilakukannya verifikasi kesiapan operasional dan ketiadaan prosedur fallback teknis. Kedua kelemahan tersebut dalam COBIT 2019 secara berurutan merupakan kegagalan pada objektif...',
        'options' => [
            'A' => 'APO07 (Managed Human Resources) untuk adopsi pegawai dan DSS02 (Managed Service Requests) untuk prosedur fallback teknis',
            'B' => 'BAI02 (Managed Requirements Definition) untuk adopsi pegawai dan APO11 (Managed Quality) untuk verifikasi kesiapan rilis',
            'C' => 'EDM05 (Managed Stakeholder Engagement) untuk adopsi pegawai dan DSS04 (Managed Continuity) untuk uji penerimaan produksi',
            'D' => 'BAI05 (Managed Organizational Change) untuk adopsi pegawai dan BAI07 (Change Acceptance and Transitioning) untuk transisi rilis',
            'E' => 'BAI08 (Managed Knowledge) untuk adopsi pegawai dan BAI09 (Managed Assets) untuk pengelolaan rencana fallback peluncuran',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Dua masalah yang tampak serupa tentang "perubahan" sebenarnya ditangani oleh objektif COBIT 2019 yang berbeda:
1. Rendahnya adopsi petugas, resistensi perilaku, dan kurangnya kesiapan budaya kerja merupakan kegagalan **BAI05 (Managed Organizational Change)** yang berfokus pada dimensi manusia dan perubahan organisasi (selaras model ADKAR: *Awareness, Desire, Knowledge, Ability, Reinforcement*).
2. Kegagalan saat *go-live* akibat absennya verifikasi kesiapan operasional, uji penerimaan akhir, serta *fallback/backout plan* teknis sebelum memindahkan perubahan ke lingkungan produksi merupakan kegagalan **BAI07 (Managed I&T Change Acceptance and Transitioning)**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** APO07 berfokus pada siklus kepegawaian/kompetensi SDM TI secara umum, sementara DSS02 menangani tiket permintaan dan insiden pengguna setelah operasional rutin berjalan.
- **Opsi B:** BAI02 berhenti pada pendefinisian kebutuhan dan studi kelayakan di awal pengembangan, bukan pasca-pengembangan maupun transisi rilis.
- **Opsi C:** EDM05 berada pada tingkat tata kelola pelaporan dewan, sedangkan DSS04 berfokus pada *Business Continuity Plan/DRP* terhadap bencana, bukan *cutover acceptance* perubahan sistem.
- **Opsi E:** BAI08 mengelola repositori pengetahuan, sedangkan BAI09 mengelola siklus hidup aset fisik/lisensi TI.

**Poin Kunci Ujian:** Bedakan BAI05 (kesiapan manusia/budaya organisasi), BAI06 (kontrol permintaan perubahan teknis), dan BAI07 (uji penerimaan, cutover, backout plan, dan transisi ke produksi).
MD,
        'source_ref' => 'COBIT 2019 Management Objectives — BAI05, BAI06, BAI07',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sebuah lembaga statistik nasional mengadopsi terobosan pemrosesan citra satelit berbasis machine learning sebagai pendorong utama perubahan arah layanan, sehingga membuka produk statistik pertanian real-time yang mengubah strategi bisnis lembaga dan menuntut penyesuaian struktur organisasi serta alur kerja lapangan. Dalam Strategic Alignment Model (SAM) oleh Henderson dan Venkatraman, perspektif penyelarasan strategis yang tergambar pada kasus tersebut adalah...',
        'options' => [
            'A' => 'Strategy Execution karena strategi bisnis yang telah mapan langsung diterjemahkan menuju penataan infrastruktur sistem informasi internal',
            'B' => 'Technology Transformation karena strategi bisnis eksternal mendorong pemilihan strategi TI serta penyelarasan arsitektur teknologi',
            'C' => 'Service Level Perspective karena strategi TI diarahkan langsung untuk membangun kapabilitas operasi internal guna memuaskan pelanggan',
            'D' => 'Operational Integration karena penyelarasan berfokus pada koordinasi infrastruktur organisasi dan infrastruktur TI di ranah internal',
            'E' => 'Competitive Potential karena kapabilitas strategi TI baru dimanfaatkan untuk memicu transformasi strategi bisnis dan struktur organisasi',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
**Strategic Alignment Model (SAM)** oleh Henderson & Venkatraman mendefinisikan empat perspektif penyelarasan lintas empat domain (*Business Strategy, IT Strategy, Organizational Infrastructure & Processes, I/S Infrastructure & Processes*). Perspektif **Competitive Potential** mengambil **IT Strategy** sebagai *driver* (penggerak awal): kapabilitas TI mutakhir membuka peluang atau mengubah **Business Strategy** (menciptakan produk/layanan baru), yang selanjutnya menentukan penyesuaian **Organizational Infrastructure & Processes**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Strategy Execution* dimulai dari *Business Strategy* → *Organizational Infrastructure* → *I/S Infrastructure* (TI sekadar mengikuti struktur organisasi).
- **Opsi B:** *Technology Transformation* berawal dari *Business Strategy* → *IT Strategy* → *I/S Infrastructure* (strategi bisnis menjadi pendorong awal teknologi, bukan *IT Strategy* yang memicu perubahan strategi bisnis serta struktur organisasi).
- **Opsi C:** *Service Level* bergerak dari *IT Strategy* → *I/S Infrastructure* → *Organizational Infrastructure*, melewati domain *Business Strategy* dan fokus pada penyediaan layanan TI berkelas dunia.
- **Opsi D:** Tidak ada perspektif bernama *Operational Integration* sebagai jalur 3-domain resmi SAM; hubungan horizontal antara kedua infrastruktur internal merupakan bagian dari *Functional Integration* operasional.

**Poin Kunci Ujian:** Kenali 4 jalur SAM: Strategy Execution (BS→OI→ISI), Technology Transformation (BS→ITS→ISI), Competitive Potential (ITS→BS→OI), dan Service Level (ITS→ISI→OI).
MD,
        'source_ref' => 'Henderson & Venkatraman — Strategic Alignment Model (SAM)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Lima tahun silam, modul asisten virtual berbasis AI untuk konsultasi data statistik masih berupa purwarupa riset berisiko tinggi yang belum menentukan kelancaran operasional harian instansi. Kini modul tersebut menjadi kanal utama diseminasi layanan publik yang sangat menentukan kinerja organisasi sekaligus keunggulan layanan masa depan. Sementara itu, sistem pengajuan cuti pegawai internal tetap wajib berjalan stabil namun telah menjadi utilitas standar tanpa nilai pembeda strategis. Dalam McFarlan Strategic Grid, pergeseran dan posisi kedua sistem tersebut yang tepat adalah...',
        'options' => [
            'A' => 'Asisten AI bergeser dari High Potential menjadi Strategic, sedangkan sistem cuti berada pada kuadran Support',
            'B' => 'Asisten AI bergeser dari Support menjadi Key Operational, sedangkan sistem cuti berada pada kuadran Turnaround',
            'C' => 'Asisten AI bergeser dari Key Operational menjadi Support, sedangkan sistem cuti berada pada kuadran Strategic',
            'D' => 'Asisten AI bergeser dari Strategic menjadi High Potential, sedangkan sistem cuti berada pada kuadran Key Operational',
            'E' => 'Asisten AI bergeser dari Factory menjadi Support, sedangkan sistem cuti berada pada kuadran High Potential',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam **McFarlan Strategic Grid**:
1. **High Potential (Turnaround):** Aplikasi inovatif/eksperimental dengan ketergantungan operasional saat ini masih rendah, tetapi berpotensi besar menciptakan nilai strategis masa depan (posisi awal purwarupa AI). Ketika sukses diadopsi menjadi tulang punggung operasional sekaligus penentu daya saing/nilai masa depan, ia bergeser menjadi **Strategic**.
2. **Support:** Aplikasi dengan dampak operasional relatif tidak kritis terhadap misi inti bisnis dan dampak strategis masa depan rendah (misalnya sistem cuti/administrasi standar yang tidak menjadi pembeda layanan publik).

**Mengapa Opsi Lain Salah:**
- **Opsi B:** *Key Operational* hanya menopang operasi saat ini tanpa menjadi pembeda strategis masa depan, sedangkan *Turnaround* adalah nama lain *High Potential* (tidak tepat untuk sistem cuti rutin).
- **Opsi C:** Membalik arah siklus hidup portofolio; sistem yang menjadi kanal utama penentu masa depan justru masuk *Strategic*, bukan *Support*.
- **Opsi D:** Arah evolusi wajar inovasi yang berhasil adalah dari *High Potential* ke *Strategic*, bukan mundur dari *Strategic* ke *High Potential*.
- **Opsi E:** *Factory* adalah nama lain kuadran *Key Operational*, sedangkan sistem cuti rutin tidak memiliki potensi inovasi masa depan seperti kuadran *High Potential*.

**Poin Kunci Ujian:** Siklus alami inovasi sukses pada McFarlan Grid bergerak dari High Potential (Turnaround) → Strategic → Key Operational (Factory) → Support seiring komoditisasi teknologi.
MD,
        'source_ref' => 'McFarlan Application Portfolio Strategic Grid — Modul IT Enterprise',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Dalam pembangunan Sistem Informasi Geospasial Sensus, seorang arsitek merancang dua artefak terpisah: (1) Entity Relationship Diagram logis berstruktur 3NF yang merepresentasikan entitas wilayah kerja statistik dari sudut pandang perancang sistem (Designer); dan (2) diagram penempatan node server beserta konfigurasi alamat jaringan antar-zona dari sudut pandang pengembang teknologi (Builder). Pada matriks 6x6 Zachman Framework, kedua artefak tersebut masing-masing terletak pada sel...',
        'options' => [
            'A' => 'Row 2 (Owner) kolom How untuk ERD logis dan Row 1 (Planner) kolom Who untuk konfigurasi jaringan node server',
            'B' => 'Row 3 (Designer) kolom What untuk ERD logis dan Row 4 (Builder) kolom Where untuk topologi jaringan node server',
            'C' => 'Row 4 (Builder) kolom Why untuk ERD logis dan Row 3 (Designer) kolom When untuk topologi jaringan node server',
            'D' => 'Row 3 (Designer) kolom When untuk ERD logis dan Row 5 (Subcontractor) kolom How untuk topologi jaringan node server',
            'E' => 'Row 5 (Subcontractor) kolom Who untuk ERD logis dan Row 4 (Builder) kolom Why untuk topologi jaringan node server',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Matriks 6×6 **Zachman Framework** memadukan 6 baris perspektif (*Row 1 Planner/Contextual, Row 2 Owner/Conceptual, Row 3 Designer/Logical, Row 4 Builder/Physical, Row 5 Subcontractor/Detailed, Row 6 Functioning Enterprise*) dengan 6 kolom pertanyaan (*What/Data, How/Function, Where/Network, Who/People, When/Time, Why/Motivation*):
1. **ERD Logis (Designer/System Model)** mendeskripsikan data pada perspektif logis perancang → **Row 3 (Designer) × Kolom What (Data)**.
2. **Penempatan Node Server & Jaringan Fisik (Builder/Technology Model)** mendeskripsikan lokasi serta konektivitas infrastruktur fisik → **Row 4 (Builder) × Kolom Where (Network)**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Kolom *How* memodelkan proses/fungsi dan *Who* memodelkan aktor organisasi, sementara *Planner/Owner* berada pada tingkat konseptual/kontekstual, bukan rancangan logis dan fisik.
- **Opsi C:** Kolom *Why* memuat motivasi/aturan bisnis dan *When* memuat jadwal/kejadian waktu; keduanya keliru untuk model data logis dan topologi jaringan fisik.
- **Opsi D:** Meski *Row 3 (Designer)* tepat untuk perancang sistem, kolom *When* memetakan waktu/jadwal (bukan ERD logis), dan *How* pada *Row 5* memuat spesifikasi program rinci, bukan lokasi node jaringan.
- **Opsi E:** *Row 5 (Subcontractor)* memuat definisi skema/kode produk mendetail pada kolom *Who* (keliru untuk data), dan pada *Row 4 (Builder)* kolom *Why* memuat aturan kontrol teknologi, bukan lokasi topologi jaringan.

**Poin Kunci Ujian:** Hafalkan pasangan kolom Zachman: What = Data, How = Function, Where = Network, Who = People, When = Time, Why = Motivation; serta barisnya: Planner → Owner → Designer → Builder → Subcontractor → Functioning Enterprise.
MD,
        'source_ref' => 'Zachman Enterprise Architecture Framework',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Setelah menuntaskan arsitektur domain B, C, dan D dalam TOGAF ADM, tim arsitek BPS perlu memisahkan pekerjaan antara Fase E (Opportunities and Solutions) dan Fase F (Migration Planning) agar tidak tumpang tindih. Manakah pembagian luaran kerja dan tanggung jawab yang paling akurat membedakan aktivitas pada Fase E dan Fase F?',
        'options' => [
            'A' => 'Fase E merancang skema basis data fisik dan protokol jaringan, sedangkan Fase F menyusun visi arsitektur awal organisasi',
            'B' => 'Fase E melakukan audit kepatuhan kontrak implementasi proyek, sedangkan Fase F menyusun arsitektur teknologi jaringan sasaran',
            'C' => 'Fase E menyusun Consolidated Gaps Matrix serta Transition Architectures awal, sedangkan Fase F memfinalisasi Migration Plan',
            'D' => 'Fase E menyusun dokumen visi arsitektur awal organisasi, sedangkan Fase F memetakan aktor dan proses bisnis dasar instansi',
            'E' => 'Fase E menetapkan Standards Information Base secara permanen, sedangkan Fase F memantau perubahan pasca-implementasi',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Dalam TOGAF ADM:
- **Fase E (Opportunities and Solutions)** mengonsolidasikan hasil *Gap Analysis* lintas domain B–D ke dalam *Consolidated Gaps, Solutions, and Dependencies Matrix*, mengevaluasi opsi implementasi (*make, buy, reuse*), mengelompokkan paket kerja (*work packages*), serta merumuskan *Transition Architectures* dan *Architecture Roadmap* awal.
- **Fase F (Migration Planning)** memprioritaskan proyek berdasarkan analisis nilai bisnis, biaya, ketergantungan, dan faktor risiko (*Implementation Factor Assessment & Deduction Matrix*), memfinalisasi *Architecture Roadmap*, serta menghasilkan **Implementation and Migration Plan** yang siap disahkan oleh pimpinan dan tim proyek.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Perancangan data fisik dan protokol jaringan dilakukan pada Fase C/D, sedangkan visi arsitektur awal merupakan luaran Fase A.
- **Opsi B:** Audit kepatuhan kontrak implementasi (*Compliance Assessment*) dilaksanakan pada Fase G, sedangkan arsitektur teknologi jaringan sasaran disusun pada Fase D.
- **Opsi D:** Dokumen visi arsitektur awal merupakan luaran Fase A (*Architecture Vision*), sedangkan pemetaan aktor dan proses bisnis dasar instansi berada pada Fase B (*Business Architecture*).
- **Opsi E:** *Standards Information Base* dikelola di *Architecture Repository* sejak awal siklus, dan pemantauan perubahan teknologi pasca-implementasi adalah tugas Fase H.

**Poin Kunci Ujian:** Fase E menjawab "apa paket solusi, opsi pengadaan, dan arsitektur transisinya", sedangkan Fase F menjawab "urutan prioritas, estimasi biaya-risiko, dan rencana migrasi finalnya".
MD,
        'source_ref' => 'TOGAF ADM Phase E (Opportunities & Solutions) & Phase F (Migration Planning)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Pada dokumen RACI proyek pembaruan gerbang API SPBE, ditemukan tiga penetapan peran: (1) Kepala Tim Pengembang ditunjuk sebagai Responsible (R) pembuat kode sekaligus Accountable (A) pemberi otorisasi akhir kelayakan rilis produksi pada BAI07; (2) Kepala Bagian Hukum dan Kepala Pusat Data sama-sama diberi tanda A pada aktivitas pengesahan kebijakan akses data; dan (3) unit pemilik proses bisnis tidak dicantumkan sebagai Consulted maupun Informed saat penjadwalan penghentian layanan sementara. Pelanggaran prinsip tata kelola RACI pada kasus ini adalah...',
        'options' => [
            'A' => 'Satu aktivitas wajib memiliki dua Accountable sebagai kontrol ganda serta melibatkan pemilik bisnis sebagai Responsible',
            'B' => 'Peran C dan I bagi pemilik bisnis bersifat opsional pada jadwal pemeliharaan karena komunikasi melekat pada unit TI',
            'C' => 'Penetapan dua Accountable untuk pemilik bisnis diperbolehkan selama tim pengembang terdaftar minimal sebagai Informed',
            'D' => 'Penyatuan R dan A melanggar pemisahan tugas, dua A melanggar akuntabilitas tunggal, dan absennya C/I melewatkan pemilik bisnis',
            'E' => 'Kesalahan hanya pada kurangnya jumlah peran Responsible, sedangkan dua Accountable sah bagi pemilik bisnis dan unit TI',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Ketiga poin pada skenario melanggar prinsip baku RACI dan pengendalian tata kelola (*COBIT 2019*):
1. Pembuat perubahan (*Responsible*) tidak boleh sekaligus menjadi pemberi persetujuan akhir kelayakan rilis (*Accountable*) karena melanggar **Segregation of Duties (SoD)** pada gerbang kendali mutu dan perubahan (BAI06/BAI07).
2. Aturan baku RACI mewajibkan setiap aktivitas memiliki **tepat satu Accountable (A)** agar tidak terjadi kekaburan akuntabilitas keputusan; menunjuk dua pihak sebagai A menyalahi aturan ini.
3. Penjadwalan penghentian layanan berdampak langsung pada operasional instansi, sehingga pemilik proses bisnis wajib dilibatkan sebagai **Consulted (C)** saat penentuan jendela waktu dan/atau **Informed (I)** sebelum eksekusi.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Setiap aktivitas dalam matriks RACI harus memiliki tepat satu (bukan dua) pemegang peran *Accountable*, dan pelibatan pemilik bisnis pada penjadwalan layanan dilakukan lewat peran C/I, bukan menjadi R pelaksana teknis.
- **Opsi B:** Melewatkan komunikasi C/I ke pemilik proses bisnis melanggar prinsip keterlibatan pemangku kepentingan (EDM05) dan manajemen perubahan operasional (BAI06).
- **Opsi C:** Penunjukan dua A tetap melanggar aturan akuntabilitas tunggal RACI meskipun peran *Informed* telah diisi oleh tim pengembang.
- **Opsi E:** Sebaliknya, jumlah peran *Responsible* boleh lebih dari satu orang, sedangkan peran *Accountable* mutlak hanya boleh satu pihak.

**Poin Kunci Ujian:** Aturan emas RACI: tepat 1 Accountable (A), minimal 1 Responsible (R), jaga Segregation of Duties antara eksekutor dan pemberi persetujuan akhir pada kontrol kritis, serta libatkan unit terdampak lewat C/I.
MD,
        'source_ref' => 'COBIT 2019 RACI Chart Rules & Segregation of Duties',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Pimpinan BPS mencatat skor kepuasan pengguna aplikasi diseminasi data menurun drastis karena permintaan pembaruan fitur memakan waktu tiga bulan, meskipun uptime server mencapai 99,9%. Penelusuran akar masalah mengungkap bahwa mayoritas pengembang belum menguasai arsitektur microservices dan otomasi pengujian. Bila disusun ke dalam peta strategi IT Balanced Scorecard (Van Grembergen) untuk membalikkan kondisi tersebut, alur hubungan sebab-akibat dari pemicu dasar hingga dampak strategis organisasi yang benar adalah...',
        'options' => [
            'A' => 'Corporate Contribution memicu Operational Excellence lalu mendorong Future Orientation dan berakhir pada User Orientation',
            'B' => 'User Orientation memicu Corporate Contribution lalu mendorong Future Orientation dan berakhir pada Operational Excellence',
            'C' => 'Operational Excellence memicu Future Orientation lalu mendorong Corporate Contribution dan berakhir pada User Orientation',
            'D' => 'Corporate Contribution memicu User Orientation lalu mendorong Operational Excellence dan berakhir pada Future Orientation',
            'E' => 'Future Orientation memicu Operational Excellence lalu mendorong User Orientation dan berakhir pada Corporate Contribution',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Dalam **IT Balanced Scorecard (IT BSC)** oleh Van Grembergen, logika hubungan sebab-akibat (*cause-and-effect*) bergerak dari fondasi kapabilitas internal menuju nilai akhir organisasi:
1. **Future Orientation** (peningkatan kompetensi SDM dalam *microservices* dan otomasi pengujian) →
2. **Operational Excellence** (siklus pengembangan, integrasi, dan rilis fitur menjadi jauh lebih cepat dan andal) →
3. **User Orientation** (pengguna memperoleh fitur baru tepat waktu sehingga kepuasan meningkat) →
4. **Corporate Contribution** (tercapainya nilai bisnis dan misi strategis diseminasi data nasional BPS secara optimal).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Corporate Contribution* adalah tujuan akhir (*lagging outcome*), bukan pemicu awal dari sisi pembelajaran dan kapabilitas SDM.
- **Opsi B:** Peningkatan kepuasan pengguna tidak dapat muncul lebih dulu sebelum kapabilitas SDM (*Future Orientation*) dan keandalan proses rilis (*Operational Excellence*) dibenahi.
- **Opsi C:** Efisiensi operasi yang baik justru merupakan hasil dari kesiapan SDM/teknologi (*Future Orientation*), bukan pemicunya.
- **Opsi D:** Membalik sepenuhnya alur peta strategi dari hasil puncak menuju fondasi pembelajaran.

**Poin Kunci Ujian:** Rantai sebab-akibat IT BSC Van Grembergen: Future Orientation → Operational Excellence → User Orientation → Corporate Contribution.
MD,
        'source_ref' => 'Van Grembergen — IT Balanced Scorecard Cause-and-Effect Chain',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Saat proyek aplikasi survei memasuki Fase G TOGAF ADM, tim pengembang tetap menggunakan mesin basis data NoSQL komersial berbayar alih-alih standar PostgreSQL yang tercantum dalam Standards Information Base (SIB) instansi karena alasan keterbatasan waktu. Hasil Architecture Compliance Assessment menyatakan proyek berstatus Non-Conformant. Langkah tata kelola yang paling sesuai dengan mekanisme Architecture Governance TOGAF oleh Architecture Board adalah...',
        'options' => [
            'A' => 'Menerbitkan Architecture Dispensation berbatas waktu dengan mitigasi risiko serta jadwal migrasi kembali ke standar SIB',
            'B' => 'Memperbarui standar PostgreSQL di dalam SIB untuk proyek tersebut melalui mekanisme Architecture Change Management Fase H',
            'C' => 'Melanjutkan implementasi dengan mencatat penyimpangan di Governance Log sebagai kelanjutan Architecture Contract pada Fase G',
            'D' => 'Menyesuaikan lingkup basis data pada Architecture Definition Document di Fase C agar selaras dengan produk NoSQL terpilih',
            'E' => 'Menyusun Transition Architecture tambahan di Fase E guna menjembatani penggunaan basis data NoSQL sebelum evaluasi siklus ADM',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam **Architecture Governance (TOGAF Fase G)**, ketika sebuah proyek terbukti *Non-Conformant* pada *Architecture Compliance Review* namun memiliki alasan operasional atau tenggat waktu yang sangat mendesak, *Architecture Board* dapat menempuh prosedur **Architecture Dispensation** (pengecualian resmi yang terdokumentasi). Dispensasi tidak bersifat permanen maupun tanpa syarat: wajib diberi batas waktu jelas (*time-bound*), memuat analisis risiko (*vendor lock-in*/biaya), rencana mitigasi, serta komitmen jadwal pemenuhan standar (*remediation/migration plan*) kembali ke SIB.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Mekanisme Fase H (*Architecture Change Management*) ditujukan untuk pembaruan arsitektur strategis/standar korporat berbasis justifikasi bisnis jangka panjang, bukan untuk melegalkan penyimpangan jadwal satu proyek ke dalam SIB.
- **Opsi C:** Sekadar mencatat status *Non-Conformant* ke *Governance Log* tanpa batas waktu dispensasi, rencana mitigasi, dan komitmen migrasi balik tidak memenuhi pengendalian kepatuhan *Architecture Contract*.
- **Opsi D:** *Architecture Definition Document* pada Fase C dirancang berbasis kebutuhan bisnis dan standar organisasi, bukan diubah mundur untuk menyesuaikan pemilihan produk sepihak tim pengembang.
- **Opsi E:** *Transition Architecture* di Fase E merupakan rancangan tahapan nilai bisnis arsitektur sebelum Fase G dimulai, bukan instrumen persetujuan pengecualian standar di tengah implementasi proyek.

**Poin Kunci Ujian:** Penyimpangan standar arsitektur pada TOGAF Fase G ditangani lewat Architecture Dispensation resmi (terukur, berbatas waktu, disertai rencana mitigasi dan migrasi balik), bukan perubahan paksa SIB atau pembiaran log.
MD,
        'source_ref' => 'TOGAF Standard — Architecture Compliance Review & Dispensation (Phase G)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'BPS memerlukan sistem pengolahan mikrodata sensus yang memuat data rahasia responden (dilindungi Undang-Undang Statistik), menggunakan metode imputasi statistik khusus yang tidak tersedia di perangkat lunak pasar, serta wajib terhubung langsung dengan jaringan internal melalui Jaringan Intra Pemerintah. Berdasarkan analisis strategi pengadaan Make vs Buy vs Rent (SaaS) dan ketentuan SPBE, opsi arsitektur pengadaan yang paling dapat dipertanggungjawabkan adalah...',
        'options' => [
            'A' => 'Menyewa sistem Cloud SaaS publik terakreditasi standar global untuk mempercepat peluncuran oleh tim internal BPS',
            'B' => 'Mengembangkan sistem mandiri berbasis komponen internal sebagai Aplikasi Khusus SPBE pada infrastruktur terkendali',
            'C' => 'Membeli sistem perangkat lunak statistik komersial lalu melakukan kustomisasi internal sesuai alur imputasi khusus BPS',
            'D' => 'Mengadopsi modul Aplikasi Umum SPBE lintas instansi lalu memodifikasi struktur basis datanya bagi mikrodata sensus',
            'E' => 'Mendelegasikan pembangunan sistem khusus kepada penyedia eksternal dengan skema sewa kelola di infrastruktur vendor',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Dalam analisis **Make vs Buy vs Rent (SaaS)** yang dipadukan dengan Perpres 95/2018:
- Opsi **Make (pengembangan mandiri / kustomisasi terkelola di atas komponen open-source)** unggul apabila proses bisnis sangat unik dan strategis (metode imputasi statistik khusus), memiliki SDM internal kompeten, serta mengolah data sangat rahasia yang menuntut kedaulatan penuh di infrastruktur pemerintah/PDN melalui Jaringan Intra Pemerintah.
- Secara regulasi SPBE, karena sistem melayani kebutuhan spesifik fungsi statistik BPS dan bukan kesamaan proses administrasi umum lintas K/L, sistem tersebut didaftarkan sebagai **Aplikasi Khusus SPBE** setelah mendapat pertimbangan kelayakan/clearance.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Cloud SaaS* publik multi-tenant meskipun tersertifikasi tetap menimbulkan tantangan kedaulatan yurisdiksi data, kerahasiaan mikrodata berdasarkan UU Statistik, serta keterbatasan integrasi ke Jaringan Intra Pemerintah dan fleksibilitas algoritma unik.
- **Opsi C:** Perangkat lunak COTS komersial berisiko menimbulkan ketergantungan vendor (*vendor lock-in*) dan pembatasan kustomisasi mendalam pada logika imputasi statistik yang sangat spesifik.
- **Opsi D:** *Aplikasi Umum SPBE* ditujukan untuk proses bisnis sejenis lintas instansi (seperti persuratan/kepegawaian), bukan untuk dimodifikasi guna pengolahan mikrodata sensus yang eksklusif menjadi tugas BPS.
- **Opsi E:** Menempatkan data mikro sensus sensitif di infrastruktur sewa kelola milik vendor eksternal mengurangi kendali langsung atas kedaulatan dan keamanan infrastruktur pemerintah.

**Poin Kunci Ujian:** Pilih Make (Aplikasi Khusus SPBE pada infrastruktur terkendali) saat proses bisnis unik/diferensiator inti dan kerahasiaan/kedaulatan data bersifat mutlak.
MD,
        'source_ref' => 'Modul IT Enterprise BPS (Make vs Buy vs Rent) & Perpres 95/2018',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Dalam audit tata kelola portofolio dan investasi TI instansi, auditor mencatat tiga kesenjangan: (1) pimpinan pengarah tidak memiliki mekanisme evaluasi pasca-implementasi untuk memastikan manfaat penghematan proyek benar-benar tercapai sesuai business case; (2) pengelola TI kesulitan membandingkan, menyeleksi, dan menghentikan proyek yang berkinerja rendah di tengah keterbatasan dana tahunan; dan (3) biaya listrik pusat data serta lisensi bersama belum dialokasikan secara transparan ke masing-masing unit pengguna. Ketiga temuan ini secara berurutan berkaitan dengan objektif COBIT 2019...',
        'options' => [
            'A' => 'EDM03 (Risk Optimization), BAI01 (Managed Programs), dan APO09 (Service Agreements)',
            'B' => 'APO02 (Managed Strategy), BAI11 (Managed Projects), dan DSS01 (Managed Operations)',
            'C' => 'EDM02 (Benefits Delivery), APO05 (Managed Portfolio), dan APO06 (Budget and Costs)',
            'D' => 'EDM04 (Resource Optimization), APO03 (Architecture), dan BAI09 (Managed Assets)',
            'E' => 'MEA01 (Performance Monitoring), APO07 (Human Resources), dan DSS06 (Controls)',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Pemetaan presisi berdasarkan **COBIT 2019**:
1. Memastikan pencapaian nilai dan realisasi manfaat investasi sesuai *business case* di tingkat pengarah/dewan merupakan tujuan **EDM02 (Ensured Benefits Delivery)**.
2. Mengevaluasi, memprioritaskan, mendanai ulang, atau menghentikan inisiatif/program dalam satu kesatuan portofolio investasi agar optimal sesuai kapasitas dana berada pada **APO05 (Managed Portfolio)**.
3. Mengelola anggaran TI, akuntansi biaya, serta model alokasi biaya (*chargeback/showback*) listrik dan lisensi antar-unit berada pada **APO06 (Managed Budget and Costs)**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** EDM03 berfokus pada optimasi risiko, BAI01 mengelola eksekusi sekumpulan proyek dalam program, dan APO09 mengelola SLA/OLA layanan.
- **Opsi B:** APO02 merumuskan strategi TI, BAI11 mengelola eksekusi proyek tunggal, dan DSS01 mengelola operasi harian TI.
- **Opsi D:** EDM04 fokus pada optimasi alokasi kapabilitas sumber daya secara makro di level tata kelola, APO03 fokus pada arsitektur enterprise, dan BAI09 pada inventarisasi aset.
- **Opsi E:** MEA01 memantau kinerja operasional dan kesesuaian manajemen, APO07 pada pengelolaan SDM, dan DSS06 pada kontrol transaksi proses bisnis.

**Poin Kunci Ujian:** Realisasi manfaat di level governance = EDM02; seleksi & penyeimbangan portofolio = APO05; penganggaran & alokasi biaya (chargeback/showback) = APO06.
MD,
        'source_ref' => 'COBIT 2019 Governance and Management Objectives — EDM02, APO05, APO06',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Dalam menata dokumen arsitektur BPS menggunakan hierarki Architecture Partitioning pada TOGAF, pimpinan membedakan tiga lapis dokumen: lapis pertama menetapkan visi dan arah arsitektur jangka panjang seluruh korporasi BPS; lapis kedua merinci arsitektur terpadu khusus untuk klaster layanan Statistik Ekonomi dan Harga dalam horizon menengah; dan lapis ketiga merinci implementasi kapabilitas tunggal untuk sistem pengumpulan harga produsen. Lapis kedua pada hierarki granularitas arsitektur TOGAF tersebut dikenal sebagai...',
        'options' => [
            'A' => 'Foundation Architecture karena memuat prinsip umum perangkat keras lintas seluruh industri',
            'B' => 'Solution Architecture karena berfokus pada rancangan implementasi teknis satu modul aplikasi',
            'C' => 'Capability Architecture karena merinci satu kenaikan kapabilitas fungsional jangka pendek',
            'D' => 'Segment Architecture karena memodelkan arsitektur operasional bagi suatu area bisnis spesifik',
            'E' => 'Technology Reference Model karena berisi daftar protokol komunikasi dan perangkat lunak baku',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
TOGAF membagi tingkatan granularitas *Enterprise Architecture* melalui **Architecture Partitioning** menjadi tiga level utama:
1. **Strategic Architecture:** Memberikan arahan strategis jangka panjang bagi seluruh organisasi secara menyeluruh (lapis pertama).
2. **Segment Architecture:** Menyediakan model operasi lebih rinci untuk area bisnis, portofolio program, atau domain fungsional spesifik dalam jangka menengah (lapis kedua: klaster Statistik Ekonomi dan Harga).
3. **Capability Architecture:** Memodelkan secara rinci bagaimana organisasi mewujudkan atau meningkatkan satu kapabilitas tertentu sebagai dasar *Solution Architecture* proyek (lapis ketiga).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Foundation Architecture* adalah lapisan paling generik pada *Architecture Continuum*, bukan partisi area bisnis spesifik instansi.
- **Opsi B:** *Solution Architecture* berfokus pada desain teknis implementasi satu proyek/solusi tertentu, setingkat atau di bawah *Capability Architecture*, bukan payung klaster area bisnis.
- **Opsi C:** *Capability Architecture* merujuk pada lapis ketiga dalam skenario (satu kapabilitas sistem pengumpulan harga produsen), bukan klaster program area bisnis.
- **Opsi E:** *TRM* adalah taksonomi layanan platform teknologi dan standar teknis, bukan partisi arsitektur area bisnis.

**Poin Kunci Ujian:** Hierarki kedalaman partisi arsitektur TOGAF: Strategic Architecture (korporat) → Segment Architecture (area bisnis/program) → Capability Architecture (kapabilitas spesifik/increment).
MD,
        'source_ref' => 'TOGAF Standard — Architecture Partitioning (Strategic, Segment, Capability)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Audit tata kelola mendapati empat bidang teknis di instansi diam-diam memakai formulir cloud eksternal gratisan untuk menghimpun data responden lapangan karena layanan penyediaan kuesioner daring unit TI resmi membutuhkan waktu antrean tiga minggu. Bila unit TI hanya memblokir domain formulir tersebut di firewall tanpa membenahi akar penyebabnya, tim teknis dikhawatirkan beralih memakai jaringan seluler pribadi yang makin sulit diawasi. Pendekatan tata kelola konstruktif (enabling governance) yang paling tepat untuk menuntaskan Shadow IT tersebut adalah...',
        'options' => [
            'A' => 'Memformalkan alat survei eksternal yang sudah dipakai unit kerja ke dalam katalog layanan resmi di Architecture Repository',
            'B' => 'Mengalihkan wewenang pengadaan perangkat lunak survei ke masing-masing bidang teknis dengan pelaporan inventaris tahunan',
            'C' => 'Menerapkan pembatasan akses firewall dan inspeksi lalu lintas untuk mengarahkan unit teknis kembali ke antrean layanan resmi',
            'D' => 'Membatasi cakupan pengawasan Shadow IT hanya pada aplikasi yang terhubung langsung dengan basis data produksi utama instansi',
            'E' => 'Menilai risiko beban kerja Shadow IT, menyediakan platform survei self-service cepat yang aman, lalu memigrasikan data resmi',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Fenomena **Shadow IT** umumnya dipicu oleh kesenjangan antara kecepatan kebutuhan bisnis dan kelincahan layanan TI resmi (*agility gap*). Sesuai prinsip tata kelola modern (*COBIT APO03/APO09/APO12* & *ITIL 4*), solusi represif sepihak tidak efektif. Langkah konstruktif meliputi:
1. Melakukan penemuan (*discovery*), klasifikasi sensitivitas data, dan penilaian risiko (APO12/APO13).
2. Memperbaiki katalog layanan dan SLA pengadaan internal dengan menyediakan platform *self-service* terstandar dan cepat (APO09).
3. Melakukan *onboarding* atau migrasi terarah atas data resmi dari alat liar ke sistem institusi yang terlindungi DLP, SSO, dan enkripsi.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Memformalkan langsung alat cloud eksternal ke katalog layanan tanpa asesmen keamanan, privasi responden, dan integrasi kontrol data melanggar prinsip APO13 dan keamanan SPBE.
- **Opsi B:** Desentralisasi pengadaan perangkat lunak dengan sekadar pelaporan inventaris tahunan tetap menyisakan celah *silo*, duplikasi biaya, dan risiko kebocoran data sepanjang tahun berjalan.
- **Opsi C:** Pengetatan firewall semata tanpa membenahi antrean layanan resmi yang memakan tiga minggu hanya akan mendorong pengguna memakai koneksi pribadi di luar pengawasan TI.
- **Opsi D:** Data responden lapangan di alat eksternal tetap berstatus aset informasi instansi yang berisiko bocor secara hukum dan reputasi meskipun tidak terhubung langsung ke basis data produksi utama.

**Poin Kunci Ujian:** Mitigasi Shadow IT terbaik memadukan asesmen risiko/klasifikasi data, penyediaan alternatif layanan internal yang cepat (self-service), serta migrasi terkelola.
MD,
        'source_ref' => 'COBIT 2019 APO09, APO12, APO13 & Tata Kelola Shadow IT',
        'difficulty' => 'sulit',
    ],

    // ==================== SESSION 5 (16 soal): Teknis Mendalam, Kalkulasi & Troubleshooting ====================
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah proyek otomasi validasi data survei memerlukan investasi awal pada Tahun 0 sebesar Rp500 juta. Proyek diproyeksikan menghasilkan arus kas penghematan operasional bersih setiap akhir tahun selama 3 tahun berturut-turut: Tahun 1 = Rp220 juta, Tahun 2 = Rp242 juta, dan Tahun 3 = Rp266,2 juta. Dengan tingkat diskonto (discount rate) 10% per tahun, berapakah Net Present Value (NPV) proyek tersebut dan bagaimana kesimpulan kelayakannya?',
        'options' => [
            'A' => 'NPV sebesar Rp228,2 juta dan layak dijalankan karena penghematan nominal melampaui biaya awal',
            'B' => 'NPV sebesar Rp162,0 juta dan layak dijalankan karena pengembalian tercapai sebelum tahun ketiga',
            'C' => 'NPV sebesar Rp100,0 juta dan proyek layak dijalankan karena nilai sekarang manfaat melampaui biaya awal',
            'D' => 'NPV sebesar minus Rp100,0 juta dan ditolak karena arus kas tahun pertama di bawah investasi awal',
            'E' => 'NPV sebesar Rp600,0 juta dan layak dijalankan karena faktor diskonto menurunkan beban biaya proyek',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Rumus **Net Present Value (NPV)** adalah jumlah nilai sekarang (*Present Value*) dari arus kas bersih tahun ke-t dikurangi investasi awal:
`NPV = [CF1 / (1 + r)^1] + [CF2 / (1 + r)^2] + [CF3 / (1 + r)^3] - I0`
Dengan `r = 10% = 0,10` dan `I0 = 500 juta`:
- `PV Tahun 1 = 220 / 1,10 = Rp200,0 juta`
- `PV Tahun 2 = 242 / (1,10)^2 = 242 / 1,21 = Rp200,0 juta`
- `PV Tahun 3 = 266,2 / (1,10)^3 = 266,2 / 1,331 = Rp200,0 juta`
- `Total PV Arus Kas Masuk = 200 + 200 + 200 = Rp600,0 juta`
- `NPV = 600,0 - 500,0 = +Rp100,0 juta`
Karena `NPV > 0` (+Rp100,0 juta), investasi layak dijalankan secara finansial.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Rp228,2 juta (`220 + 242 + 266,2 - 500`) adalah hasil keliru karena menjumlahkan arus kas nominal tanpa mendiskontokan nilai waktu uang.
- **Opsi B:** Rp162,0 juta (`728,2 / 1,1 - 500`) keliru karena mendiskontokan total arus kas 3 tahun dengan faktor pangkat 1 saja (`1,1`), bukan pangkat bertingkat `1,1`, `1,21`, dan `1,331`.
- **Opsi D:** Menghasilkan tanda negatif akibat pembalikan pengurangan `500 - 600` serta penolakan keliru hanya berdasarkan arus kas Tahun 1.
- **Opsi E:** Rp600,0 juta merupakan nilai *Total Present Value* arus kas masuk sebelum dikurangi investasi awal sebesar Rp500 juta.

**Poin Kunci Ujian:** Selalu diskontokan tiap arus kas tahunan dengan faktor `(1 + r)^t` sesuai tahunnya sebelum dikurangi investasi awal Tahun 0 (`NPV = Total PV - I0`).
MD,
        'source_ref' => 'Modul IT Enterprise BPS — Analisis Kelayakan Investasi TI (NPV)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "BPS membandingkan Total Cost of Ownership (TCO) selama 4 tahun antara dua opsi infrastruktur pusat data aplikasi sensus:\n- Skema On-Premise: pembelian server dan lisensi awal Rp480 juta; biaya instalasi dan migrasi awal Rp40 juta; listrik, pendingin, dan pemeliharaan hardware Rp60 juta per tahun (Tahun 1–4); serta biaya dekomisioning di akhir Tahun 4 sebesar Rp20 juta.\n- Skema Cloud IaaS: biaya setup dan migrasi awal Rp50 juta; langganan komputasi dan penyimpanan Rp150 juta per tahun (Tahun 1–4); serta biaya pelatihan tim operasi cloud Rp30 juta sekali pada Tahun 1.\n(Abaikan nilai waktu uang). Berapakah selisih TCO 4 tahun dan opsi mana yang lebih efisien secara biaya?",
        'options' => [
            'A' => 'Selisih Rp100 juta dengan Skema Cloud IaaS lebih efisien karena TCO On-Premise Rp780 juta sedangkan Cloud IaaS Rp680 juta',
            'B' => 'Selisih Rp120 juta dengan Skema Cloud IaaS lebih efisien karena TCO On-Premise Rp720 juta sedangkan Cloud IaaS Rp600 juta',
            'C' => 'Selisih Rp100 juta dengan Skema On-Premise lebih efisien karena biaya langganan cloud terus berulang setiap tahun',
            'D' => 'Selisih Rp130 juta dengan Skema On-Premise lebih efisien karena komponen biaya awal setup cloud tidak dapat dikapitalisasi',
            'E' => 'Selisih Rp40 juta dengan Skema Cloud IaaS lebih efisien karena biaya instalasi awal tidak termasuk komponen perhitungan TCO',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
**Total Cost of Ownership (TCO)** mencakup seluruh biaya akuisisi, implementasi, operasional berulang, pelatihan, hingga dekomisioning selama siklus hidup 4 tahun:
1. **TCO On-Premise (4 tahun):**
   `480 (beli server/lisensi) + 40 (instalasi/migrasi) + (4 × 60 operasional/pemeliharaan) + 20 (dekomisioning)`
   `= 480 + 40 + 240 + 20 = Rp780 juta`
2. **TCO Cloud IaaS (4 tahun):**
   `50 (setup/migrasi) + (4 × 150 langganan cloud) + 30 (pelatihan tim)`
   `= 50 + 600 + 30 = Rp680 juta`
3. **Selisih TCO:** `780 - 680 = Rp100 juta` (Skema **Cloud IaaS lebih hemat Rp100 juta**).

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Angka Rp720 juta (`480 + 240`) dan Rp600 juta (`4 × 150`) salah karena mengabaikan biaya instalasi/migrasi, pelatihan, dan biaya dekomisioning aset yang merupakan bagian wajib TCO.
- **Opsi C:** Besar selisihnya benar Rp100 juta, tetapi terbalik menyimpulkan On-Premise lebih efisien padahal `Rp780 juta > Rp680 juta`.
- **Opsi D:** Menghitung keliru komponen biaya satu kali (*one-time cost*) serta membalik kesimpulan efisiensi tanpa dasar perhitungan TCO.
- **Opsi E:** Biaya instalasi, migrasi, dan setup awal justru wajib dihitung dalam TCO; pengabaian angka `40` dan `20` vs `50` dan `30` menghasilkan selisih semu.

**Poin Kunci Ujian:** TCO wajib menjumlahkan seluruh biaya siklus hidup: CapEx/Akuisisi + Implementasi/Migrasi + Pelatihan + OpEx Tahunan × Durasi + Biaya Dekomisioning.
MD,
        'source_ref' => 'Modul IT Enterprise BPS — Total Cost of Ownership (TCO)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah proyek sistem integrasi API membutuhkan investasi awal Tahun 0 sebesar Rp300 juta. Arus kas masuk bersih proyek tercatat sebesar Rp132 juta pada Tahun 1, Rp145,2 juta pada Tahun 2, Rp159,72 juta pada Tahun 3, dan Rp146,41 juta pada Tahun 4. Dengan tingkat diskonto (discount rate) 10% per tahun, berapakah Discounted Payback Period proyek tersebut?',
        'options' => [
            'A' => '2,14 tahun karena akumulasi arus kas nominal telah mencapai Rp300 juta tak lama setelah Tahun 2 berakhir',
            'B' => '3,00 tahun karena seluruh investasi awal baru tertutupi penuh tepat pada penutupan buku akhir Tahun 3',
            'C' => '2,25 tahun karena sisa investasi sebesar Rp30 juta berhasil ditutup tepat pada seperempat pertama Tahun 3',
            'D' => '2,75 tahun karena nilai sekarang arus kas Tahun 3 mengalami penurunan akibat faktor pembagi diskonto',
            'E' => '2,50 tahun karena kumulatif PV Tahun 2 sebesar Rp240 juta dan sisa Rp60 juta lunas di tengah Tahun 3',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Pada **Discounted Payback Period**, setiap arus kas masuk didiskontokan terlebih dahulu dengan `r = 10%` sebelum diakumulasikan untuk menutup investasi awal Rp300 juta:
- `PV Tahun 1 = 132 / 1,10 = Rp120,0 juta` (Kumulatif PV = Rp120,0 juta)
- `PV Tahun 2 = 145,2 / (1,10)^2 = 145,2 / 1,21 = Rp120,0 juta` (Kumulatif PV = Rp240,0 juta)
- `PV Tahun 3 = 159,72 / (1,10)^3 = 159,72 / 1,331 = Rp120,0 juta` (Kumulatif PV = Rp360,0 juta, melewati Rp300 juta)
Sisa investasi awal yang belum tertutup setelah Tahun 2: `300 - 240 = Rp60,0 juta`.
Fraksi waktu yang dibutuhkan pada Tahun 3: `60,0 / 120,0 = 0,50 tahun`.
Jadi **Discounted Payback Period = 2 + 0,50 = 2,50 tahun** (2 tahun 6 bulan).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** `2,14 tahun` adalah hasil *Simple Payback Period* tanpa diskonto (`132 + 145,2 = 277,2`; sisa `22,8 / 159,72 ≈ 0,14`), bukan *Discounted Payback Period*.
- **Opsi B:** 3,00 tahun merupakan pembulatan kasar ke akhir tahun penuh, mengabaikan interpolasi proporsional pada tahun pengembalian.
- **Opsi C:** Keliru menghitung sisa investasi Tahun 2 sebagai Rp30 juta dengan pembagi Rp120 juta.
- **Opsi D:** Salah mendiskontokan Tahun 3 atau keliru membagi sisa investasi terhadap arus kas nominal alih-alih nilai sekarang Tahun 3.

**Poin Kunci Ujian:** Discounted Payback Period = Tahun sebelum lunas + (Sisa Investasi Belum Tertutup ÷ PV Arus Kas Tahun Berikutnya), selalu lebih lama daripada Simple Payback Period.
MD,
        'source_ref' => 'Modul IT Enterprise BPS — Discounted Payback Period',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Diketahui jaringan aktivitas proyek arsitektur integrasi SPBE (durasi dalam minggu):\n- A (Analisis Proses Bisnis): durasi 4, pendahulu -\n- B (Pemodelan Data): durasi 6, pendahulu A\n- C (Desain Antarmuka): durasi 3, pendahulu A\n- D (Integrasi API): durasi 5, pendahulu B\n- E (Pengembangan Frontend): durasi 4, pendahulu C\n- F (UAT dan Go-Live): durasi 2, pendahulu D dan E\nManakah jalur kritis, total durasi minimum proyek, serta nilai Total Float dan Free Float aktivitas C?",
        'options' => [
            'A' => 'Jalur kritis A-C-E-F berdurasi 13 minggu, Total Float C bernilai 0 minggu, dan Free Float C bernilai 4 minggu',
            'B' => 'Jalur kritis A-B-D-F berdurasi 17 minggu, Total Float C bernilai 4 minggu, dan Free Float C bernilai 0 minggu',
            'C' => 'Jalur kritis A-B-D-F berdurasi 17 minggu, Total Float C bernilai 4 minggu, dan Free Float C bernilai 4 minggu',
            'D' => 'Jalur kritis A-B-D-F berdurasi 17 minggu, Total Float C bernilai 0 minggu, dan Free Float C bernilai 0 minggu',
            'E' => 'Jalur kritis A-C-E-F berdurasi 17 minggu, Total Float C bernilai 2 minggu, dan Free Float C bernilai 2 minggu',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Hitung durasi seluruh jalur proyek:
- Jalur 1 (`A-B-D-F`): `4 + 6 + 5 + 2 = 17 minggu` (jalur terpanjang = **Jalur Kritis**).
- Jalur 2 (`A-C-E-F`): `4 + 3 + 4 + 2 = 13 minggu`.

Lakukan *Forward Pass* (`ES, EF`) dan *Backward Pass* (`LS, LF`):
- `A`: ES=0, EF=4 | LS=0, LF=4
- `B`: ES=4, EF=10 | LS=4, LF=10
- `C`: ES=4, EF=7
- `D`: ES=10, EF=15 | LS=10, LF=15
- `E`: ES=7, EF=11 | LS=11, LF=15 (karena `F` memiliki LS=15, LF=17)
- `C` (lanjutan): LF(C) = LS(E) = 11, maka LS(C) = 11 - 3 = 8.

Maka untuk aktivitas `C`:
- **Total Float C** = `LS(C) - ES(C) = 8 - 4 = 4 minggu` (juga selisih `17 - 13 = 4 minggu` sebelum menunda proyek).
- **Free Float C** = `ES(penerus E) - EF(C) = 7 - 7 = 0 minggu` (penundaan sekecil apa pun pada C langsung menggeser jadwal mulai tercepat E dari minggu 7).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Jalur kritis adalah jalur terpanjang (17 minggu), bukan terpendek (13 minggu), dan *Free Float* tidak pernah lebih besar daripada *Total Float*.
- **Opsi C:** Nilai `4 minggu` adalah *Total Float* dan *Free Float* milik aktivitas `E` (`ES(F) - EF(E) = 15 - 11 = 4`), sedangkan *Free Float* milik `C` bernilai `0 minggu`.
- **Opsi D:** Aktivitas `C` tidak berada di jalur kritis sehingga memiliki *Total Float* sebesar `4 minggu`, bukan `0`.
- **Opsi E:** Durasi `A-C-E-F` hanya 13 minggu dan angka `2` tidak berasal dari perhitungan *Forward/Backward Pass* yang benar.

**Poin Kunci Ujian:** Total Float (`LS - ES`) mengukur kelonggaran terhadap akhir proyek, sedangkan Free Float (`min(ES penerus) - EF`) mengukur kelonggaran sebelum menggeser ES aktivitas penerus langsung (`Free Float <= Total Float`).
MD,
        'source_ref' => 'Manajemen Proyek TI — Critical Path Method (CPM) & COBIT BAI11',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Sebuah proyek migrasi arsitektur data memiliki dua aktivitas berurutan di jalur kritis yang diestimasi dengan metode PERT (Program Evaluation and Review Technique):\n- Aktivitas 1 (Ekstraksi dan Pembersihan Skema): Optimis (O) = 6 hari, Paling Mungkin (M) = 9 hari, Pesimis (P) = 24 hari.\n- Aktivitas 2 (Uji Integrasi API Lintas Layanan): Optimis (O) = 2 hari, Paling Mungkin (M) = 5 hari, Pesimis (P) = 26 hari.\nBerapakah durasi harapan gabungan (Te) serta simpangan baku proyek gabungan untuk kedua aktivitas sekuensial tersebut?",
        'options' => [
            'A' => 'Durasi harapan gabungan 14 hari dengan simpangan baku proyek sebesar 7 hari',
            'B' => 'Durasi harapan gabungan 19 hari dengan simpangan baku proyek sebesar 7 hari',
            'C' => 'Durasi harapan gabungan 22 hari dengan simpangan baku proyek sebesar 5 hari',
            'D' => 'Durasi harapan gabungan 19 hari dengan simpangan baku proyek sebesar 5 hari',
            'E' => 'Durasi harapan gabungan 19 hari dengan simpangan baku proyek sebesar 25 hari',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Pada metode **PERT**, rumus durasi harapan `Te = (O + 4M + P) / 6` dan simpangan baku aktivitas `sigma = (P - O) / 6`:
1. **Aktivitas 1:**
   `Te1 = (6 + 4×9 + 24) / 6 = (6 + 36 + 24) / 6 = 66 / 6 = 11 hari`
   `sigma1 = (24 - 6) / 6 = 18 / 6 = 3 hari` → `Varians1 = 3^2 = 9`
2. **Aktivitas 2:**
   `Te2 = (2 + 4×5 + 26) / 6 = (2 + 20 + 26) / 6 = 48 / 6 = 8 hari`
   `sigma2 = (26 - 2) / 6 = 24 / 6 = 4 hari` → `Varians2 = 4^2 = 16`
3. **Gabungan Jalur Kritis Sekuensial:**
   `Te_total = 11 + 8 = 19 hari`
   Simpangan baku gabungan harus dihitung lewat penjumlahan **varians**, bukan penjumlahan langsung simpangan baku:
   `sigma_total = sqrt(Varians1 + Varians2) = sqrt(9 + 16) = sqrt(25) = 5 hari`.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** `14 hari` merupakan hasil penjumlahan rata-rata sederhana nilai `M` (`9 + 5`), bukan rata-rata tertimbang PERT, sekaligus keliru menjumlahkan `3 + 4 = 7`.
- **Opsi B:** Jebakan paling klasik PERT: `7 hari` muncul akibat menjumlahkan langsung `sigma1 + sigma2 = 3 + 4`, padahal yang dijumlahkan secara linier adalah variansnya (`9 + 16`).
- **Opsi C:** `22 hari` berasal dari rata-rata aritmetika `(O + M + P) / 3` (`13 + 11`? atau salah bobot), bukan pembobotan `(O + 4M + P) / 6`.
- **Opsi E:** `25` adalah nilai **varians gabungan** (`sigma^2 = 9 + 16`), belum diakarkan menjadi simpangan baku (`5 hari`).

**Poin Kunci Ujian:** Di PERT, durasi harapan dijumlahkan langsung (`Te1 + Te2`), tetapi simpangan baku proyek wajib melalui akar jumlah varians: `sqrt(sigma1^2 + sigma2^2)`.
MD,
        'source_ref' => 'Manajemen Proyek TI — PERT Three-Point Estimation & Variance',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Pada akhir bulan ke-4 proyek pembangunan Data Warehouse SPBE (total anggaran BAC = Rp1,2 miliar dengan durasi rencana 12 bulan), laporan kinerja Earned Value Management menunjukkan Planned Value (PV) = Rp400 juta, Earned Value (EV) = Rp320 juta, dan Actual Cost (AC) = Rp400 juta. Dengan asumsi laju efisiensi biaya saat ini berlanjut hingga proyek tuntas (EAC = BAC / CPI), status kinerja dan perkiraan total biaya penyelesaian proyek (EAC) adalah...',
        'options' => [
            'A' => 'Proyek tepat jadwal (SPI = 1,00) tetapi boros biaya (CPI = 0,80) dengan perkiraan biaya akhir EAC Rp1,5 miliar',
            'B' => 'Proyek terlambat (SPI = 0,80) tetapi hemat biaya (CPI = 1,25) dengan perkiraan biaya akhir EAC Rp960 juta',
            'C' => 'Proyek tepat anggaran karena AC sama dengan PV sebesar Rp400 juta sehingga proyeksi EAC tetap Rp1,2 miliar',
            'D' => 'Proyek terlambat (SPI = 0,80) dan boros (CPI = 0,80) dengan perkiraan biaya akhir EAC Rp1,28 miliar',
            'E' => 'Proyek terlambat (SPI = 0,80) dan boros biaya (CPI = 0,80) dengan perkiraan biaya akhir EAC Rp1,5 miliar',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Hitung indeks kinerja berbasis **Earned Value (EV)**:
- `SPI = EV / PV = 320 / 400 = 0,80` (karena `< 1,0`, progres proyek **terlambat** dibanding rencana).
- `CPI = EV / AC = 320 / 400 = 0,80` (karena `< 1,0`, biaya proyek **boros / melebihi anggaran** terhadap output yang dihasilkan).
- `EAC = BAC / CPI = 1.200 juta / 0,80 = Rp1.500 juta = Rp1,5 miliar` (proyeksi pembengkakan biaya sebesar Rp300 juta).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menyamakan `AC = PV` sebagai tanda tepat jadwal adalah keliru; perbandingan jadwal selalu menggunakan `EV / PV` (`0,80`), bukan `AC / PV`.
- **Opsi B:** Membalik pembilang dan penyebut `CPI` menjadi `AC / EV = 1,25` sehingga salah menyimpulkan proyek hemat biaya (`EAC = Rp960 juta`).
- **Opsi C:** Membandingkan `AC` dengan `PV` tanpa `EV` adalah kesalahan klasik manajemen proyek tradisional; uang habis sesuai rencana (`Rp400 juta`), tetapi output baru selesai senilai `Rp320 juta`.
- **Opsi D:** Angka `Rp1,28 miliar` keliru menggunakan rumus `BAC + (AC - EV)` (`1.200 + 80`) alih-alih rumus tren `BAC / CPI` yang disyaratkan pada skenario.

**Poin Kunci Ujian:** Pada EVM, EV selalu menjadi pembilang bagi CPI (`EV/AC`) dan SPI (`EV/PV`); nilai `< 1` berarti kinerja buruk (boros/terlambat), dan `EAC = BAC / CPI`.
MD,
        'source_ref' => 'Manajemen Proyek TI — Earned Value Management (EVM) & COBIT BAI11',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Auditor tata kelola TI menilai tingkat kapabilitas objektif APO12 (Managed Risk) menggunakan skala Capability Level COBIT 2019 (0–5 berbasis CMMI) dan memperoleh temuan berikut:\n- Kriteria Level 1 (praktik dasar identifikasi dan analisis risiko berjalan menghasilkan daftar risiko): Fully Achieved (92%).\n- Kriteria Level 2 (perencanaan, pemantauan, dan pelaporan tanggung jawab di tingkat unit): Partially Achieved (42%).\n- Kriteria Level 3 (kebijakan standar risiko organisasi dan dokumentasi aset proses seragam): Largely Achieved (78%).\nBerdasarkan aturan penilaian kapabilitas COBIT 2019, skor Capability Level yang sah ditetapkan untuk APO12 adalah...",
        'options' => [
            'A' => 'Capability Level 1, karena Level 2 belum mencapai status Largely sehingga proses tertahan dari kenaikan Level 2 dan 3',
            'B' => 'Capability Level 3, karena rata-rata persentase ketiga level proses mencapai 70,7% melebihi ambang Largely Achieved',
            'C' => 'Capability Level 2, karena skor Level 3 sebesar 78% dapat mengompensasi kekurangan pemantauan proses di Level 2',
            'D' => 'Capability Level 0, karena status Partially Achieved pada satu level proses menetapkan skor keseluruhan tetap di Level 0',
            'E' => 'Capability Level 2,5, karena skema CMMI COBIT 2019 mengizinkan level pecahan sesuai bobot masing-masing atribut proses',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam skema evaluasi kapabilitas **COBIT 2019 (berbasis CMMI)**, penilaian memakai empat kategori persentase:
- `Not Achieved (N)`: `< 15%`
- `Partially Achieved (P)`: `15% – 50%`
- `Largely Achieved (L)`: `> 50% – 85%`
- `Fully Achieved (F)`: `> 85% – 100%`

Aturan penentuan level bersifat berjenjang dan prasyarat (*cumulative prerequisite*): suatu Capability Level `k` hanya dinyatakan tercapai apabila level `k` dan **seluruh level di bawahnya (`1 .. k-1`)** minimal berstatus **Largely Achieved (`> 50%`)** atau **Fully Achieved (`> 85%`)**. Karena Level 2 baru berstatus **Partially Achieved (42%)** dan belum mencapai ambang *Largely Achieved*, proses tertahan di **Capability Level 1** serta tidak boleh mengklaim Level 2 maupun Level 3 meskipun dokumen kebijakan Level 3 tercatat 78%.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Penilaian kapabilitas tidak menggunakan rata-rata aritmetika lintas level; kekurangan di level prasyarat langsung menahan kenaikan level proses.
- **Opsi C:** Kelebihan skor di level lebih tinggi tidak dapat mengompensasi celah di level prasyarat di bawahnya (kebijakan formal di kertas tanpa kontrol pengelolaan unit adalah contoh *paper compliance*).
- **Opsi D:** Ambang batas lulus suatu level di COBIT 2019 adalah minimal *Largely Achieved* (`> 50%`), sedangkan Level 1 telah mencapai 92% (*Fully Achieved*), sehingga proses sah meraih Level 1 dan bukan turun ke Level 0.
- **Opsi E:** Skor Capability Level COBIT 2019 selalu berupa bilangan bulat `0, 1, 2, 3, 4, atau 5`, tidak mengenal angka pecahan seperti `2,5`.

**Poin Kunci Ujian:** Capability Level COBIT 2019 mensyaratkan status minimal Largely Achieved (>50%) secara berurutan dari Level 1; kegagalan di satu level memblokir level di atasnya.
MD,
        'source_ref' => 'COBIT 2019 Performance Management — Capability Levels & Rating Scale',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah instansi pengolah data publik memiliki profil Design Factors COBIT 2019 sebagai berikut: (1) porsi besar pengembangan aplikasi dialihdayakan ke pihak ketiga dan infrastruktur memakai cloud publik (DF8 Sourcing Model); (2) metode pengembangan menerapkan Agile/DevOps dengan rilis mingguan (DF9 Implementation Methods); (3) beroperasi di lingkungan ancaman siber tinggi (DF5 Threat Landscape); dan (4) terikat regulasi ketat perlindungan data pribadi serta audit SPBE (DF6 Compliance Requirements). Kombinasi objektif manajemen yang paling tepat diprioritaskan target Capability Level-nya berdasarkan profil tersebut adalah...',
        'options' => [
            'A' => 'EDM04, APO04, BAI09, DSS06, dan MEA02 untuk mengoptimalkan sumber daya cloud, inovasi, aset, dan keamanan siber',
            'B' => 'APO10, APO09, BAI03, BAI06/BAI07, APO12/APO13, DSS05, dan MEA03 untuk mengawal vendor, SLA, Agile, siber, dan kepatuhan',
            'C' => 'APO06, BAI05, DSS01, DSS03, dan MEA04 untuk mengawal anggaran cloud, adopsi Agile, operasi, risiko siber, dan assurance',
            'D' => 'EDM02, APO07, BAI08, DSS02, dan MEA01 untuk mengawal manfaat investasi, SDM Agile, pengetahuan, insiden, dan kinerja',
            'E' => 'APO02, BAI01, BAI04, DSS04, dan MEA02 untuk mengawal strategi cloud, program, kapasitas, kontinuitas, dan kontrol intern',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Dalam **COBIT 2019 Design Guide**, keempat *Design Factors* tersebut secara langsung mendorong prioritas objektif spesifik:
- **DF8 (Outsourced/Cloud):** Meningkatkan urgensi **APO10 (Managed Vendors)** dan **APO09 (Managed Service Agreements)** untuk mengendalikan SLA dan kontrak pihak ketiga.
- **DF9 (Agile/DevOps):** Mendorong penguatan **BAI03 (Managed Solutions Identification & Build)**, **BAI06 (Managed I&T Changes)**, dan **BAI07 (Managed I&T Change Acceptance & Transitioning)** agar rilis cepat tetap terkendali.
- **DF5 (High Threat Landscape):** Menaikkan target kapabilitas **APO12 (Managed Risk)**, **APO13 (Managed Security)**, dan **DSS05 (Managed Security Services)**.
- **DF6 (High Compliance Requirements):** Mengangkat prioritas **MEA03 (Managed Compliance with External Requirements)**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** EDM04 (optimasi sumber daya), APO04 (inovasi), BAI09 (aset), DSS06 (kontrol proses bisnis), dan MEA02 (pengendalian intern) bukan sasaran utama yang dipicu langsung oleh *outsourcing*, rilis *Agile*, ancaman siber tinggi, dan kepatuhan eksternal.
- **Opsi C:** APO06 (anggaran), BAI05 (perubahan organisasi), DSS01/DSS03 (operasi dan problem), serta MEA04 (assurance) tidak menyasar kendali kontrak vendor (APO10), perubahan rilis (BAI06/BAI07), keamanan (APO13/DSS05), dan kepatuhan hukum (MEA03).
- **Opsi D:** EDM02, APO07, BAI08, DSS02, dan MEA01 bersifat pendukung umum, tetapi belum memprioritaskan objektif inti kontrak pihak ketiga, keamanan siber, dan kepatuhan regulasi eksternal.
- **Opsi E:** APO02 (strategi), BAI01 (program), BAI04 (kapasitas), dan DSS04 (kontinuitas) penting bagi keandalan umum, namun tidak menangkap pemicu langsung DF5/DF6/DF8/DF9 seperti APO10, BAI06, APO13, dan MEA03.

**Poin Kunci Ujian:** Hubungkan tiap COBIT Design Factor dengan objektif pemicunya: Sourcing → APO09/APO10; Agile/DevOps → BAI03/BAI06/BAI07; Threat → APO12/APO13/DSS05; Compliance → MEA03.
MD,
        'source_ref' => 'COBIT 2019 Design Guide — Tailoring Governance System via Design Factors',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Dengan pagu anggaran investasi TI terbatas maksimal Rp700 juta, komite portofolio mengevaluasi empat proyek independen yang tidak dapat dipecah (indivisible):\n- Proyek W: Biaya Rp500 juta, PV Manfaat Rp660 juta (NPV +Rp160 juta, PI = 1,32)\n- Proyek X: Biaya Rp400 juta, PV Manfaat Rp540 juta (NPV +Rp140 juta, PI = 1,35)\n- Proyek Y: Biaya Rp350 juta, PV Manfaat Rp455 juta (NPV +Rp105 juta, PI = 1,30)\n- Proyek Z: Biaya Rp200 juta, PV Manfaat Rp262 juta (NPV +Rp62 juta, PI = 1,31)\nUntuk memaksimalkan total NPV dalam batas anggaran Rp700 juta, kombinasi proyek yang wajib dipilih adalah...",
        'options' => [
            'A' => 'Proyek X dan Y karena keduanya memberikan total nilai sekarang manfaat tinggi dengan kontribusi NPV sebesar Rp245 juta',
            'B' => 'Proyek X dan Z karena Proyek X mencatat Profitability Index tertinggi (1,35) dalam batas pagu Rp700 juta dengan NPV Rp202 juta',
            'C' => 'Proyek Y dan Z karena menggunakan porsi pagu Rp550 juta dari Rp700 juta serta memberi manfaat bersih kumulatif Rp167 juta',
            'D' => 'Proyek W dan Z karena memanfaatkan penuh pagu Rp700 juta dan menghasilkan total NPV tertinggi sebesar Rp222 juta',
            'E' => 'Proyek W saja karena proyek tunggal dalam pagu Rp700 juta ini memberi manfaat NPV individu terbesar yakni Rp160 juta',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Dalam kondisi **capital rationing** (pagu anggaran ketat Rp700 juta) pada proyek yang tidak dapat dipecah (*indivisible*), pemeringkatan *Profitability Index (PI)* saja tidak selalu menghasilkan kombinasi optimal bila menyisakan anggaran menganggur. Uji seluruh kombinasi layak (`Total Biaya <= Rp700 juta`):
- `W + Z`: Biaya `500 + 200 = Rp700 juta` → Total NPV = `160 + 62 = Rp222 juta` (**Maksimum**).
- `X + Z`: Biaya `400 + 200 = Rp600 juta` → Total NPV = `140 + 62 = Rp202 juta`.
- `Y + Z`: Biaya `350 + 200 = Rp550 juta` → Total NPV = `105 + 62 = Rp167 juta`.
- `W` saja: Biaya `Rp500 juta` → Total NPV = `Rp160 juta`.
- `X + Y`: Biaya `400 + 350 = Rp750 juta` (Melebihi pagu Rp700 juta, tidak layak).

Maka kombinasi optimal adalah **Proyek W dan Z** dengan total NPV **Rp222 juta**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Kombinasi X + Y membutuhkan Rp750 juta sehingga melanggar batas pagu anggaran Rp700 juta.
- **Opsi B:** Jebakan pemeringkatan serakah (*greedy by PI*): memilih PI tertinggi (X = 1,35) menyisakan Rp300 juta yang hanya cukup untuk Z (Rp200 juta), menyisakan Rp100 juta menganggur dan total NPV hanya Rp202 juta.
- **Opsi C:** Menyisakan Rp150 juta anggaran menganggur dan total NPV hanya Rp167 juta, jauh di bawah opsi optimal Rp222 juta.
- **Opsi E:** Memilih W saja menyia-nyiakan sisa pagu Rp200 juta yang seharusnya dapat mendanai Proyek Z untuk menambah NPV sebesar Rp62 juta.

**Poin Kunci Ujian:** Untuk proyek indivisible di bawah pagu anggaran ketat, selalu uji kombinasi feasible dengan total NPV terbesar, jangan langsung berhenti pada ranking PI tertinggi.
MD,
        'source_ref' => 'Manajemen Portofolio TI — Capital Rationing, NPV & Profitability Index',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Pada Fase C dan D TOGAF ADM, tim arsitek menyusun Gap Analysis Matrix yang membandingkan komponen Baseline Architecture pada sumbu baris dengan Target Architecture pada sumbu kolom. Dalam tabel tersebut ditemukan tiga kondisi: (1) aplikasi Entry-Desktop-V1 tercatat pada baris Baseline tetapi tidak memiliki padanan pada kolom Target; (2) komponen API-Gateway-SPBE muncul pada kolom Target tetapi kosong pada baris Baseline; dan (3) layanan LDAP-Identity tercatat pada baris Baseline sekaligus kolom Target dengan peningkatan integrasi SSO. Status kesenjangan ketiga komponen tersebut secara berurutan adalah...',
        'options' => [
            'A' => 'Eliminated untuk Entry-Desktop-V1, New untuk API-Gateway-SPBE, dan Retained untuk LDAP-Identity',
            'B' => 'New untuk Entry-Desktop-V1, Eliminated untuk API-Gateway-SPBE, dan Retired untuk LDAP-Identity',
            'C' => 'Retained untuk Entry-Desktop-V1, Replaced untuk API-Gateway-SPBE, dan Eliminated untuk LDAP-Identity',
            'D' => 'New untuk Entry-Desktop-V1, Retained untuk API-Gateway-SPBE, dan Eliminated untuk LDAP-Identity',
            'E' => 'Replaced untuk Entry-Desktop-V1, Retained untuk API-Gateway-SPBE, dan New untuk LDAP-Identity',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam teknik **Gap Analysis Matrix** TOGAF ADM (Baris = *Baseline Architecture*, Kolom = *Target Architecture*):
1. Komponen yang ada di *Baseline* tetapi tidak ada di *Target* merupakan komponen yang dihapus/dipensiunkan (**Eliminated / Retired**) → *Entry-Desktop-V1*.
2. Komponen yang ada di *Target* tetapi belum ada di *Baseline* merupakan komponen baru yang harus dibangun atau diadakan (**New**) → *API-Gateway-SPBE*.
3. Komponen yang muncul di kedua sisi (*Baseline* dan *Target*) merupakan komponen yang dipertahankan, ditingkatkan, atau diganti versinya (**Retained / Enhanced**) → *LDAP-Identity*.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Membalik pengertian kolom *Target* dan baris *Baseline* antara *New* dan *Eliminated*, serta keliru menyebut *LDAP-Identity* sebagai *Retired*.
- **Opsi C:** Komponen yang absen di *Target* tidak mungkin berstatus *Retained* (dipertahankan).
- **Opsi D:** Seluruh pemetaan tertukar posisi antara *Baseline* dan *Target*.
- **Opsi E:** *API-Gateway-SPBE* tidak ada pada kondisi eksisting sehingga tidak dapat berstatus *Retained*, dan *LDAP-Identity* sudah ada sejak awal sehingga bukan *New*.

**Poin Kunci Ujian:** Pada Gap Analysis Matrix TOGAF: ada di Baseline tapi absen di Target = Eliminated; ada di Target tapi absen di Baseline = New; ada di keduanya = Retained/Enhanced.
MD,
        'source_ref' => 'TOGAF Standard — Gap Analysis Matrix Technique (Phase B, C, D)',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Sebuah instansi pusat memperoleh skor indeks domain Evaluasi SPBE berdasarkan PermenPANRB Nomor 59 Tahun 2020 sebagai berikut:\n- Domain 1 Kebijakan Internal SPBE (bobot 13%): indeks 4,00\n- Domain 2 Tata Kelola SPBE (bobot 25%): indeks 3,60\n- Domain 3 Penerapan Manajemen SPBE (bobot 16,5%): indeks 2,00\n- Domain 4 Layanan SPBE (bobot 45,5%): indeks 4,00\nBerapakah nilai Indeks SPBE gabungan dan predikat evaluasi yang sah diperoleh instansi tersebut?",
        'options' => [
            'A' => 'Indeks SPBE sebesar 3,40 predikat Baik karena rata-rata hitung keempat domain berada di bawah batas 3,50',
            'B' => 'Indeks SPBE sebesar 3,57 predikat Baik karena batas minimal predikat Sangat Baik dimulai pada indeks 3,80',
            'C' => 'Indeks SPBE sebesar 3,57 predikat Sangat Baik karena skor tertimbang melampaui ambang batas minimal 3,50',
            'D' => 'Indeks SPBE sebesar 3,65 predikat Sangat Baik karena Domain Kebijakan dan Layanan diberi bobot yang setara',
            'E' => 'Indeks SPBE sebesar 3,40 predikat Cukup karena indeks Domain Manajemen 2,00 menurunkan seluruh predikat',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Berdasarkan **PermenPANRB Nomor 59 Tahun 2020**, Indeks SPBE dihitung sebagai rata-rata tertimbang keempat domain:
- `Domain 1 (Kebijakan, 13%): 0,13 × 4,00 = 0,520`
- `Domain 2 (Tata Kelola, 25%): 0,25 × 3,60 = 0,900`
- `Domain 3 (Manajemen, 16,5%): 0,165 × 2,00 = 0,330`
- `Domain 4 (Layanan, 45,5%): 0,455 × 4,00 = 1,820`
- **Total Indeks SPBE** = `0,520 + 0,900 + 0,330 + 1,820 = 3,570` (**3,57**).

Rentang predikat resmi PermenPANRB 59/2020:
- `< 1,8`: Kurang
- `1,8 – < 2,6`: Cukup
- `2,6 – < 3,5`: Baik
- `3,5 – < 4,2`: **Sangat Baik** (3,57 masuk rentang ini!)
- `4,2 – 5,0`: Memuaskan

**Mengapa Opsi Lain Salah:**
- **Opsi A:** `3,40` merupakan jebakan rata-rata aritmetika tanpa bobot (`(4,00 + 3,60 + 2,00 + 4,00) / 4`), padahal Domain Layanan memiliki bobot dominan 45,5%.
- **Opsi B:** Perhitungan indeksnya tepat `3,57`, tetapi batas bawah predikat *Sangat Baik* adalah `3,50` (bukan `3,80`), sehingga predikat yang benar adalah *Sangat Baik*.
- **Opsi D:** Menghitung bobot tidak sesuai ketentuan baku 13%, 25%, 16,5%, dan 45,5% dari PermenPANRB 59/2020.
- **Opsi E:** Salah menghitung skor gabungan menjadi `3,40` dan juga keliru membaca rentang predikat *Cukup* (`1,8 – < 2,6`).

**Poin Kunci Ujian:** Rumus Indeks SPBE (PermenPANRB 59/2020): 13% Kebijakan + 25% Tata Kelola + 16,5% Manajemen + 45,5% Layanan; batas predikat Baik >= 2,6, Sangat Baik >= 3,5, Memuaskan >= 4,2.
MD,
        'source_ref' => 'PermenPANRB No. 59 Tahun 2020 — Rumus Indeks & Predikat Evaluasi SPBE',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Unit TI menetapkan bobot empat perspektif IT Balanced Scorecard (IT BSC): Corporate Contribution 35%, User Orientation 25%, Operational Excellence 25%, dan Future Orientation 15%. Pada akhir kuartal, skor capaian masing-masing perspektif (skala 0–100) berturut-turut adalah 80, 60, 88, dan 40. Berapakah skor total tertimbang IT BSC kuartal tersebut dan perspektif mana yang menjadi titik rapuh pendorong kapabilitas jangka panjang?',
        'options' => [
            'A' => 'Skor total tertimbang 67,0 dengan titik rapuh pada Corporate Contribution karena bobot penilaiannya paling tinggi dibanding perspektif lain',
            'B' => 'Skor total tertimbang 71,0 dengan titik rapuh pada Operational Excellence karena efisiensi harian menjadi penentu utama biaya pusat data',
            'C' => 'Skor total tertimbang 68,5 dengan titik rapuh pada User Orientation karena persepsi pengguna langsung menurunkan skor akhir kuartal berjalan',
            'D' => 'Skor total tertimbang 75,0 dengan titik rapuh pada Future Orientation yang dampaknya pada skor akhir masih tertahan oleh bobot rendah',
            'E' => 'Skor total tertimbang 71,0 dengan titik rapuh pada Future Orientation karena skor 40 mengancam keberlanjutan inovasi dan SDM TI',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Hitung skor total tertimbang **IT Balanced Scorecard (IT BSC)**:
- `Corporate Contribution = 35% × 80 = 28,0`
- `User Orientation = 25% × 60 = 15,0`
- `Operational Excellence = 25% × 88 = 22,0`
- `Future Orientation = 15% × 40 = 6,0`
- **Total Skor Tertimbang** = `28,0 + 15,0 + 22,0 + 6,0 = 71,0`.

Secara diagnostik, **Future Orientation** mencatat skor terendah jauh (`40`). Meskipun bobotnya hanya 15% sehingga dampaknya terhadap skor kuartal ini tampak kecil, *Future Orientation* adalah indikator pemicu (*leading foundation*) bagi kompetensi SDM, riset arsitektur, dan kesiapan teknologi yang akan menentukan keandalan *Operational Excellence* serta *User Orientation* pada tahun-tahun mendatang.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** `67,0` adalah rata-rata aritmetika tanpa bobot (`(80 + 60 + 88 + 40) / 4`), dan *Corporate Contribution* justru memiliki skor baik (`80`).
- **Opsi B:** Skor totalnya benar `71,0`, tetapi *Operational Excellence* justru mencapai nilai tertinggi (`88`), bukan titik rapuh.
- **Opsi C:** Nilai `68,5` tidak berasal dari bobot yang ditetapkan pada soal, dan meskipun *User Orientation* (`60`) perlu ditingkatkan, fondasi pendorong kapabilitas jangka panjang terlemah adalah *Future Orientation* (`40`).
- **Opsi D:** Menghitung skor keliru (`75,0`) dan menafsirkan terbalik bahwa bobot kecil berarti tidak penting, padahal perspektif inilah fondasi sebab-akibat peta strategi TI.

**Poin Kunci Ujian:** Pada IT BSC, skor rendah pada Future Orientation (leading indicator SDM & inovasi) sering tertutup oleh bobotnya yang lebih kecil, namun paling mengancam keberlanjutan kapabilitas jangka panjang.
MD,
        'source_ref' => 'Van Grembergen — IT Balanced Scorecard Measurement & Diagnostics',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah kementerian menghabiskan 18 bulan menyusun dokumen cetak biru Enterprise Architecture setebal 600 halaman pada Fase B–D TOGAF ADM secara tertutup tanpa melibatkan pemilik layanan bisnis ataupun tim pengembang proyek. Saat memasuki Fase E–G, sebagian besar rancangan sudah usang, tidak sesuai kebutuhan lapangan, dan ditolak oleh unit teknis. Dalam praktik TOGAF ADM, akar kegagalan arsitektur (sering disebut Ivory Tower Architecture) tersebut paling tepat didiagnosis sebagai kesalahan dalam...',
        'options' => [
            'A' => 'Menjalankan proses Requirements Management secara kontinu yang memecah fokus perancangan Fase B–D hingga akhir siklus',
            'B' => 'Mengabaikan pendekatan ADM iteratif berbasis partisi bertahap serta kurangnya pelibatan stakeholder sejak Fase A',
            'C' => 'Memasukkan Solution Building Block secara rinci sejak Preliminary Phase sebelum Architecture Board resmi terbentuk',
            'D' => 'Memusatkan penyusunan peta jalan arsitektur pada Fase F sehingga tidak terhubung dengan Baseline Repository awal',
            'E' => 'Menyerahkan pengawasan kepatuhan proyek pada Fase G kepada Architecture Board sehingga menambah gerbang persetujuan',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Fenomena **Ivory Tower Architecture** (arsitektur menara gading yang tebal, lambat, dan terputus dari realitas implementasi) terjadi akibat menjalankan TOGAF ADM secara kaku seperti model air terjun (*waterfall*) sekali jadi untuk seluruh korporasi tanpa **ADM Iteration** dan **Architecture Partitioning** (*time-boxed capability increments*), serta gagal melibatkan pemilik layanan dan tim pelaksana sejak Fase A melalui komunikasi visi dan *Stakeholder Management*.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Requirements Management* yang dinamis justru mencegah arsitektur menjadi usang; masalah pada kasus ini adalah ketiadaan validasi kebutuhan berkelanjutan, bukan kelebihan prosesnya.
- **Opsi C:** Penetapan *Solution Building Block* fisik di awal bukan penyebab skenario; masalahnya adalah isolasi dan durasi perencanaan B–D yang monolitik selama 18 bulan.
- **Opsi D:** Penyusunan peta jalan pada Fase F secara metodologis memang mengacu pada *Baseline Architecture* di *Repository*; akar masalah skenario terletak pada isolasi dan tidak adanya iterasi sejak Fase A–D.
- **Opsi E:** *Architecture Board* pada Fase G berfungsi mengawal kepatuhan implementasi agar sejalan dengan kebutuhan bisnis; pembentukannya bukan penyebab gagalnya relevansi desain Fase B–D.

**Poin Kunci Ujian:** TOGAF ADM dirancang untuk dijalankan secara iteratif dan terpartisi (Capability/Segment increments) dengan pelibatan intensif stakeholder, bukan penyusunan dokumen monolitik tertutup berbulan-bulan.
MD,
        'source_ref' => 'TOGAF Standard — Applying Iteration to the ADM & Stakeholder Engagement',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Pimpinan BPS menetapkan bahwa kepatuhan terhadap Undang-Undang Statistik dan Satu Data Indonesia serta keandalan layanan publik digital selama sensus nasional menjadi prioritas utama pemangku kepentingan. Dalam kerangka COBIT 2019 Goals Cascade, tim tata kelola memetakan tuntutan tersebut ke Enterprise Goals (EG03 dan EG06) dan menurunkannya melalui Alignment Goals (AG01, AG05, AG07) sebelum menetapkan prioritas objektif APO/DSS/MEA. Alasan metodologis utama mengapa Goals Cascade wajib dilalui alih-alih langsung memilih 40 objektif secara serentak adalah...',
        'options' => [
            'A' => 'Menyeragamkan target Capability Level seluruh 40 objektif agar tingkat kematangan tata kelola tumbuh seimbang di tiap domain',
            'B' => 'Memusatkan fokus implementasi pada domain APO dan DSS saja karena keduanya paling dekat dengan operasi layanan harian',
            'C' => 'Mengganti matriks Balanced Scorecard dengan daftar prioritas proyek BAI11 agar selaras langsung dengan eksekusi proyek',
            'D' => 'Menjamin keterlusuran logis dari kebutuhan stakeholder hingga prioritas objektif melalui pemetaan P/S yang terukur',
            'E' => 'Menggunakan Design Factors untuk menetapkan target Capability Level 5 pada seluruh objektif manajemen sejak tahun pertama',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
**COBIT 2019 Goals Cascade** menerjemahkan *Stakeholder Drivers & Needs* secara bertahap: ke **13 Enterprise Goals (EG)** pada empat dimensi Balanced Scorecard → ke **13 Alignment Goals (AG)** → ke **40 Governance & Management Objectives** melalui matriks hubungan **Primary (P)** dan **Secondary (S)**. Mekanisme ini memastikan adanya **keterlusuran (*traceability*)** yang objektif agar sumber daya organisasi fokus memprioritaskan objektif yang paling berdampak pada pencapaian misi instansi, bukan mengejar semua 40 objektif secara membabi buta.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Prinsip *Tailored to Enterprise Needs* justru menekankan bahwa tiap objektif memiliki target *Capability Level* berbeda sesuai bobot prioritas *Goals Cascade*, bukan disamaratakan ke seluruh 40 objektif.
- **Opsi B:** Pembatasan hanya pada domain APO dan DSS melewatkan objektif pengarah EDM, pembangunan proyek BAI, serta kepatuhan regulasi MEA03.
- **Opsi C:** *Goals Cascade* tetap memerlukan matriks empat dimensi BSC (Finansial, Pelanggan, Internal, Pertumbuhan) untuk menghubungkan kebutuhan bisnis ke seluruh domain tata kelola, bukan hanya BAI11.
- **Opsi E:** Memaksakan Level 5 untuk seluruh 40 objektif tidak realistis secara biaya-manfaat dan bertentangan dengan mekanisme prioritas *Goals Cascade* dan *Design Factors*.

**Poin Kunci Ujian:** COBIT 2019 Goals Cascade (Stakeholder Needs → 13 EG → 13 AG → 40 Objectives lewat relasi P/S) menjamin akuntabilitas dan keterlusuran prioritas tata kelola TI terhadap tujuan organisasi.
MD,
        'source_ref' => 'COBIT 2019 Framework — Goals Cascade Mechanism',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Tim kajian pengadaan menilai tiga kandidat Solution Building Block (SBB) untuk platform integrasi data statistik dengan Weighted Scoring Model (skala 1–10; bobot: Keamanan dan Kedaulatan Data 40%, Biaya Siklus Hidup 25%, Interoperabilitas API 20%, Kecepatan Implementasi 15%):\n- Solusi Alpha (Custom Build): Keamanan 9, Biaya 6, API 9, Kecepatan 4\n- Solusi Beta (COTS Lisensi): Keamanan 7, Biaya 5, API 7, Kecepatan 8\n- Solusi Gamma (Cloud SaaS): Keamanan 5, Biaya 9, API 9, Kecepatan 9\nBerdasarkan skor tertimbang, berapakah nilai tiap kandidat dan solusi mana yang direkomendasikan?",
        'options' => [
            'A' => 'Solusi Gamma unggul dengan skor rata-rata 8,00 dibanding Alpha 7,00 dan Beta 6,75 termasuk aspek kedaulatan data',
            'B' => 'Solusi Gamma unggul dengan skor tertimbang 7,60 dibanding Alpha 7,30 dan Beta 6,65 berdasar bobot biaya dan API',
            'C' => 'Solusi Beta unggul dengan skor tertimbang 7,25 karena bobot kecepatan implementasi dan kedaulatan data seimbang',
            'D' => 'Solusi Alpha meraih skor tertimbang 7,30 di bawah Gamma 7,40 akibat penalti bobot rendah pada kecepatan rilis',
            'E' => 'Solusi Alpha unggul dengan skor tertimbang 7,50 mengalahkan Gamma 7,40 dan Beta 6,65 karena bobot kedaulatan data',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Hitung skor tertimbang masing-masing SBB dengan mengalikan nilai tiap kriteria terhadap bobotnya (`0,40; 0,25; 0,20; 0,15`):
- **Solusi Alpha (Custom Build):**
  `(0,40×9) + (0,25×6) + (0,20×9) + (0,15×4) = 3,60 + 1,50 + 1,80 + 0,60 = 7,50`
- **Solusi Beta (COTS Lisensi):**
  `(0,40×7) + (0,25×5) + (0,20×7) + (0,15×8) = 2,80 + 1,25 + 1,40 + 1,20 = 6,65`
- **Solusi Gamma (Cloud SaaS):**
  `(0,40×5) + (0,25×9) + (0,20×9) + (0,15×9) = 2,00 + 2,25 + 1,80 + 1,35 = 7,40`

**Solusi Alpha** meraih skor tertinggi (**7,50**) karena keunggulan pada kriteria Keamanan & Kedaulatan Data (bobot terbesar 40%) dan kesetaraan pada Interoperabilitas API (9) mampu mengimbangi kecepatan implementasi awal yang lebih lambat.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** `8,00`, `7,00`, dan `6,75` merupakan rata-rata sederhana tanpa bobot (`32/4`, `28/4`, `27/4`) yang melanggar ketentuan *Weighted Scoring Model*.
- **Opsi B:** Menghitung keliru skor Gamma menjadi `7,60` dan Alpha menjadi `7,30` tanpa mengalikan bobot `0,40` dan `0,20` secara presisi.
- **Opsi C:** Skor Beta sebenarnya hanya `6,65`, terendah di antara ketiga kandidat.
- **Opsi D:** Skor Alpha yang benar adalah `7,50` (bukan `7,30` yang muncul jika skor API Alpha salah dimasukkan 8 alih-alih 9), sehingga Alpha lebih tinggi daripada Gamma (`7,40`).

**Poin Kunci Ujian:** Dalam Weighted Scoring Model, kriteria berbobot tinggi (seperti Keamanan 40%) dapat membalikkan peringkat dari rata-rata polos; pastikan setiap perkalian bobot dihitung cermat.
MD,
        'source_ref' => 'TOGAF Phase E (Solutions Evaluation) & Modul IT Enterprise BPS',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Pada pertengahan pelaksanaan proyek integrasi portal statistik, Manajer Proyek memutuskan mengganti mekanisme otorisasi API dari standar OAuth 2.0/OIDC instansi menjadi API Key statis agar mengejar tenggat sprint, tanpa mengajukan permohonan pengecualian maupun persetujuan perubahan arsitektur. Dalam tinjauan gabungan TOGAF Fase G dan COBIT 2019, mekanisme pengendalian yang dilanggar beserta instrumen resmi untuk menyelesaikan situasi tersebut secara sah adalah...',
        'options' => [
            'A' => 'Melanggar Baseline Architecture Fase B dan diselesaikan oleh tim operasional melalui manajemen insiden pada COBIT DSS02',
            'B' => 'Melanggar perjanjian SLA internal APO09 dan diselesaikan dengan memutakhirkan entri standar baru di dalam Repository',
            'C' => 'Melanggar Architecture Contract Fase G dan kontrol BAI06/BAI11 sehingga diproses lewat Compliance & Change Request',
            'D' => 'Melanggar Architecture Principles Preliminary Phase sehingga diselesaikan lewat pembaruan Statement of Architecture Work',
            'E' => 'Melanggar manajemen konfigurasi BAI10 dan diselesaikan melalui penyesuaian peta transisi pada Fase F Architecture Roadmap',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Proyek implementasi di **TOGAF Fase G (Implementation Governance)** terikat oleh **Architecture Contract** yang mewajibkan kesesuaian desain terhadap standar arsitektur dan *SIB* (OAuth 2.0/OIDC). Mengubah mekanisme otorisasi secara sepihak melanggar kontrak arsitektur sekaligus prosedur manajemen perubahan pada **COBIT BAI06 (Managed I&T Changes)** dan manajemen proyek **BAI11 (Managed Projects)**. Penyelesaian sahnya adalah menghentikan perubahan tak berizin, menjalankan **Architecture Compliance Assessment**, dan memproses **Change Request** atau permohonan **Dispensation** berbatas waktu ke *Architecture Board*.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Standar otorisasi API bukan sekadar proses bisnis di Fase B, dan tim Helpdesk (DSS02) menangani tiket gangguan layanan operasional, bukan otorisasi perubahan arsitektur keamanan proyek.
- **Opsi B:** APO09 mengatur SLA layanan operasional, dan memutakhirkan standar SIB secara sepihak di tengah proyek untuk melegalkan penyimpangan sprint melanggar prinsip tata kelola arsitektur.
- **Opsi D:** Meski standar keamanan selaras dengan *Architecture Principles*, instrumen pengikat langsung tim proyek di tahap implementasi adalah *Architecture Contract* Fase G dan *Dispensation/Change Request*, bukan pembaruan *Statement of Architecture Work* Fase A.
- **Opsi E:** BAI10 berfokus pada pencatatan item konfigurasi (*CI*), sementara *Architecture Roadmap* Fase F tidak dimaksudkan untuk melegalkan penyimpangan spesifikasi keamanan proyek tanpa persetujuan *Architecture Board*.

**Poin Kunci Ujian:** Manajer Proyek wajib mematuhi Architecture Contract (TOGAF Fase G) dan kontrol perubahan (COBIT BAI06/BAI11); penyimpangan teknis harus melewati Change Request dan Compliance/Dispensation Review di Architecture Board.
MD,
        'source_ref' => 'TOGAF Phase G (Architecture Contract & Compliance) & COBIT 2019 BAI06/BAI11',
        'difficulty' => 'sulit',
    ],

    // ==================== SESSION 6 (16 soal): Tryout Akbar Lintas Domain & Nuansa Regulasi ====================
    [
        'session_pack' => 'session_6',
        'stem' => 'Dalam penyusunan dokumen perencanaan digitalisasi instansi, seorang Pranata Komputer harus membedakan secara presisi mandat Perpres Nomor 95 Tahun 2018 dan Perpres Nomor 132 Tahun 2022. Pernyataan yang paling tepat mengenai hubungan hukum serta substansi yang diatur oleh Perpres Nomor 132 Tahun 2022 adalah...',
        'options' => [
            'A' => 'Perpres 132/2022 menggantikan keseluruhan Perpres 95/2018 sebagai regulasi induk tata kelola, Audit TIK, dan evaluasi SPBE nasional',
            'B' => 'Perpres 132/2022 menjabarkan amanat Perpres 95/2018 lewat kebijakan, kerangka, Referensi, 6 Domain, dan inisiatif Arsitektur SPBE',
            'C' => 'Perpres 132/2022 hanya mengikat pemerintah daerah dalam penyusunan peta rencana, sedangkan instansi pusat memakai pedoman terpisah',
            'D' => 'Perpres 132/2022 mengatur khusus penyelenggaraan Satu Data Statistik di BPS sebagai pengganti regulasi Satu Data Indonesia (39/2019)',
            'E' => 'Perpres 132/2022 berfokus pada pedoman teknis pengadaan perangkat keras Pusat Data Nasional serta standar aplikasi berbasis sumber terbuka',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
**Perpres Nomor 132 Tahun 2022 tentang Arsitektur SPBE Nasional** merupakan peraturan pelaksana dari amanat Pasal 9 ayat (4) dan Pasal 74 **Perpres Nomor 95 Tahun 2018 tentang SPBE**. Dalam Pasal 2 dan Pasal 3 Perpres 132/2022 ditegaskan bahwa Arsitektur SPBE Nasional Tahun 2020–2024 memuat lima unsur pokok: (1) arah kebijakan dan strategi; (2) kerangka kerja Arsitektur SPBE Nasional; (3) Referensi Arsitektur SPBE Nasional; (4) Domain Arsitektur SPBE Nasional (6 domain terintegrasi); dan (5) inisiatif strategis, yang wajib menjadi pedoman penyusunan rencana, anggaran, serta Arsitektur SPBE Instansi Pusat dan Pemda.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Perpres 132/2022 tidak menggantikan ataupun mencabut Perpres 95/2018; ia merupakan aturan pelaksana khusus Arsitektur SPBE, sedangkan ketentuan makro tata kelola dan Audit TIK tetap mengacu pada Perpres 95/2018.
- **Opsi C:** Pasal 3 dan Pasal 4 Perpres 132/2022 secara eksplisit mewajibkan penerapannya pada **Instansi Pusat** (penetapan paling lambat 2022) dan **Pemerintah Daerah** (paling lambat 2023).
- **Opsi D:** Penyelenggaraan Satu Data Indonesia tetap diatur tersendiri dalam Perpres Nomor 39 Tahun 2019 dan bersinergi dengan Domain Data dan Informasi SPBE pada Perpres 132/2022.
- **Opsi E:** Perpres 132/2022 mengatur kerangka menyeluruh enam domain arsitektur (Proses Bisnis, Data & Informasi, Infrastruktur, Aplikasi, Keamanan, dan Layanan SPBE), bukan sekadar pengadaan perangkat keras atau kode sumber terbuka.

**Poin Kunci Ujian:** Perpres 95/2018 = payung makro SPBE; Perpres 132/2022 = penjabaran operasional 5 muatan & 6 Domain Arsitektur SPBE Nasional sebagai pedoman rencana dan anggaran K/L/D.
MD,
        'source_ref' => 'Perpres No. 95 Tahun 2018 & Perpres No. 132 Tahun 2022 Pasal 1–4',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Suatu biro teknis di instansi pusat mengajukan usulan anggaran tahun depan untuk membangun aplikasi pelaporan baru beserta pengadaan server penyimpanan mandiri di kantor daerah. Dalam mekanisme Clearance SPBE lintas kementerian berbasis Perpres 95/2018, Perpres 132/2022, dan Surat Edaran Bersama terkait, bagaimana pembagian peran verifikasi antara KemenPANRB, Kemenkominfo/Komdigi, Bappenas, dan Kemenkeu sebelum pagu anggaran disetujui?',
        'options' => [
            'A' => 'Kemenkeu menilai arsitektur proses bisnis, Kominfo menelaah pagu RKA-KL, Bappenas mengelola PDN, dan KemenPANRB menguji aplikasi',
            'B' => 'Kemenkominfo menetapkan pagu anggaran RKA-KL instansi, KemenPANRB mengawasi standar Satu Data, dan Bappenas mengelola Pusat Data',
            'C' => 'Bappenas mengesahkan kontrak arsitektur aplikasi, KemenPANRB menerbitkan standar infrastruktur, dan Kominfo menelaah DIPA pusat',
            'D' => 'KemenPANRB mengawal arsitektur, Kominfo mencegah duplikasi aplikasi/infrastruktur, Bappenas mengawal RPJMN/SDI, dan Kemenkeu menelaah RKA-KL',
            'E' => 'Proses clearance aplikasi dan server cukup disahkan oleh Koordinator SPBE Instansi masing-masing sebelum masuk ke pagu RKA-KL',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Dalam ekosistem **Clearance Belanja TIK/SPBE** untuk mencegah belanja sistem *silo* dan duplikatif:
- **KemenPANRB:** Menilai keterpaduan tata kelola, proses bisnis, serta kesesuaian dengan Arsitektur dan Peta Rencana SPBE.
- **Kemenkominfo / Kemenkomdigi:** Menilai kelayakan teknis Domain Infrastruktur (pemanfaatan Pusat Data Nasional/Jaringan Intra Pemerintah) dan Domain Aplikasi (mencegah tumpang tindih dengan Aplikasi Umum/khusus yang ada).
- **Kementerian PPN/Bappenas:** Menjamin keselarasan rencana program digitalisasi dengan RPJMN/RKP serta prinsip Satu Data Indonesia (Perpres 39/2019).
- **Kementerian Keuangan:** Memeriksa kelayakan fiskal RKA-KL dengan menjadikan rekomendasi *clearance* Tim Koordinasi SPBE Nasional sebagai prasyarat pengamanan/persetujuan anggaran TIK.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menukar kewenangan empat kementerian: penelaahan RKA-KL berada di Kemenkeu (bukan Kominfo), PDN dikelola Kominfo (bukan Bappenas), dan arsitektur/tata kelola SPBE dikawal KemenPANRB.
- **Opsi B:** Penetapan dan penelaahan pagu RKA-KL berada di Kemenkeu, Sekretariat Satu Data Indonesia dikoordinasikan Bappenas, sedangkan PDN berada di bawah Kominfo.
- **Opsi C:** Penilaian infrastruktur/PDN nasional ditangani Kominfo, arsitektur SPBE oleh KemenPANRB, dan penelaahan DIPA/RKA-KL berada pada Kemenkeu bersama Bappenas.
- **Opsi E:** Untuk memastikan integrasi lintas instansi dan mencegah aplikasi *silo*, *clearance* anggaran TIK instansi pusat tetap wajib diverifikasi oleh Tim Koordinasi SPBE Nasional sebelum disetujui di RKA-KL.

**Poin Kunci Ujian:** Clearance SPBE mensinergikan KemenPANRB (arsitektur/tata kelola), Kominfo/Komdigi (aplikasi/infrastruktur), Bappenas (perencanaan/SDI), dan Kemenkeu (syarat penelaahan RKA-KL).
MD,
        'source_ref' => 'Perpres 95/2018, Perpres 132/2022 & Mekanisme Clearance SPBE Nasional',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Pada Perpres Nomor 132 Tahun 2022, regulasi membedakan secara tegas tiga konsep inti dalam penyelenggaraan Arsitektur SPBE Nasional, yaitu Referensi Arsitektur SPBE, Domain Arsitektur SPBE, dan Wali Layanan. Manakah pernyataan yang paling akurat membedakan ketiganya?',
        'options' => [
            'A' => 'Referensi Arsitektur adalah acuan komponen baku; Domain Arsitektur adalah 6 bidang substansi nyata; dan Wali Layanan ialah instansi pengelola layanan SPBE',
            'B' => 'Referensi Arsitektur adalah peta rencana 5 tahun instansi; Domain Arsitektur adalah katalog aplikasi umum; dan Wali Layanan ialah Koordinator SPBE daerah',
            'C' => 'Domain Arsitektur adalah pedoman standar minimal; Referensi Arsitektur adalah 6 bidang terintegrasi; dan Wali Layanan ialah pelaksana independen Audit TIK',
            'D' => 'Wali Layanan bertugas menetapkan pagu clearance RKA-KL; Domain Arsitektur mencakup proses bisnis saja; dan Referensi Arsitektur ialah proyek tahunan',
            'E' => 'Referensi Arsitektur dan Domain Arsitektur memetakan arsitektur aplikasi saja, sedangkan Wali Layanan ialah pejabat fungsional pengembang kode layanan SPBE',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Berdasarkan Pasal 1 dan Pasal 2 **Perpres Nomor 132 Tahun 2022**:
1. **Referensi Arsitektur SPBE:** Komponen dasar arsitektur baku yang digunakan sebagai acuan/standar dalam menyusun setiap domain arsitektur agar seragam dan interoperabel secara nasional.
2. **Domain Arsitektur SPBE:** Substansi arsitektur pada enam bidang terintegrasi: Proses Bisnis, Data dan Informasi, Infrastruktur SPBE, Aplikasi SPBE, Keamanan SPBE, dan Layanan SPBE.
3. **Wali Layanan:** Instansi Pusat atau Pemerintah Daerah yang ditetapkan oleh Menteri PANRB untuk melakukan pengelolaan layanan SPBE di tingkat Instansi Pusat dan Pemda sesuai Arsitektur SPBE Nasional (Pasal 1 angka 8).

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Peta Rencana SPBE adalah dokumen tahapan proyek 5 tahunan (bukan Referensi Arsitektur), dan Koordinator SPBE Instansi adalah Sekretaris K/L atau Sekretaris Daerah sesuai Perpres 95/2018, bukan definisi Wali Layanan.
- **Opsi C:** Menukar definisi *Referensi Arsitektur* (acuan baku) dan *Domain Arsitektur* (6 bidang substansi), serta keliru menyamakan *Wali Layanan* dengan lembaga pelaksana Audit TIK (Perpres 95/2018 Pasal 55–58).
- **Opsi D:** Wali Layanan mengelola layanan SPBE yang ditetapkan Menteri (bukan menetapkan pagu RKA-KL), dan Domain Arsitektur mencakup enam domain terpadu, bukan proses bisnis semata.
- **Opsi E:** Kedua istilah arsitektur mencakup enam domain lintas proses hingga keamanan, sedangkan Wali Layanan menunjuk institusi (Instansi Pusat/Pemda), bukan individu pengembang kode.

**Poin Kunci Ujian:** Pasal 1 angka 8 Perpres 132/2022 mendefinisikan Wali Layanan sebagai Instansi Pusat/Pemda yang ditetapkan Menteri untuk mengelola layanan SPBE sesuai Arsitektur SPBE Nasional.
MD,
        'source_ref' => 'Perpres No. 132 Tahun 2022 Pasal 1–3',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => "Seorang CPNS Pranata Komputer Ahli Pertama (III/a) menyusun daftar rencana kegiatan berikut untuk dilaporkan dalam kinerja tahunan merujuk PermenPANRB Nomor 32 Tahun 2020:\n1. Mengelola katalog layanan teknologi informasi\n2. Menyusun arsitektur data dan taksonomi data\n3. Melakukan pengukuran performa teknologi informasi\n4. Melakukan reviu teknologi informasi saat ini atau tren teknologi informasi terkini\n5. Melakukan pengkajian terhadap kelayakan strategi implementasi enterprise architecture\nBerdasarkan batas kewenangan jenjang jabatan pada Pasal 8 PermenPANRB Nomor 32 Tahun 2020, manakah pemetaan jenjang yang sah atas kelima butir tersebut?",
        'options' => [
            'A' => 'Seluruh butir 1 hingga 5 sah diklaim oleh Pranata Komputer Ahli Pertama selama dilaksanakan di unit kerja BPS Provinsi',
            'B' => 'Butir 1, 2, dan 3 sah menjadi tugas Ahli Pertama; butir 4 masuk jenjang Ahli Muda; sedangkan butir 5 masuk jenjang Ahli Madya',
            'C' => 'Butir 3, 4, dan 5 merupakan tugas Ahli Pertama; sedangkan butir 1 dan 2 merupakan butir khusus Kategori Keterampilan Terampil',
            'D' => 'Butir 1 dan 4 merupakan tugas Ahli Pertama; butir 2 tugas Ahli Muda; butir 3 tugas Ahli Madya; dan butir 5 tugas Ahli Utama',
            'E' => 'Butir 1 dan 2 sah dikerjakan Ahli Pertama; butir 3 tugas Ahli Muda; butir 4 tugas Ahli Madya; dan butir 5 tugas Ahli Utama',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Dalam **PermenPANRB Nomor 32 Tahun 2020 Pasal 8** tentang uraian tugas Jabatan Fungsional Pranata Komputer Kategori Keahlian:
- **Ahli Pertama (Butir 1 & 2):** Berwenang mengelola katalog layanan TI, mengelola permintaan dan layanan TI, menyusun taksonomi data, menyusun arsitektur data, serta kajian dasar audit/risiko TI.
- **Ahli Muda (Butir 3):** Berwenang melakukan pengukuran performa TI, menyusun rencana pembiayaan TI, dan menyusun strategi operasional rencana TI.
- **Ahli Madya (Butir 4):** Berwenang melakukan reviu TI yang digunakan institusi saat ini atau tren TI terkini, analisis dampak tren TI terhadap strategi bisnis, serta menyusun/mengkaji kerangka kerja strategi TI.
- **Ahli Utama (Butir 5):** Berwenang mengkaji strategi TI, mengkaji analisis kesenjangan dan usulan roadmap komponen EA, serta melakukan pengkajian terhadap kelayakan strategi implementasi *Enterprise Architecture*.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** PermenPANRB 32/2020 membedakan secara ketat butir kegiatan tiap jenjang agar sesuai kompleksitas kompetensi dan tanggung jawab strategis.
- **Opsi B:** Pengukuran performa TI secara spesifik menjadi butir kegiatan awal bagi jenjang **Ahli Muda**, bukan Ahli Pertama.
- **Opsi C:** Jenjang *Terampil* berfokus pada operasional dasar (kabel, perekaman data, perbaikan LAN/end-user), sedangkan arsitektur data dan katalog layanan adalah butir *Ahli Pertama*.
- **Opsi D:** Reviu tren TI terkini merupakan kewenangan *Ahli Madya*, sementara penyusunan arsitektur data masuk kewenangan *Ahli Pertama*.

**Poin Kunci Ujian:** Ahli Pertama = katalog layanan, taksonomi & arsitektur data; Ahli Muda = pengukuran performa & pembiayaan TI; Ahli Madya = reviu tren TI & dampak bisnis; Ahli Utama = pengkajian kelayakan implementasi EA.
MD,
        'source_ref' => 'PermenPANRB No. 32 Tahun 2020 Pasal 8 (Uraian Kegiatan Kategori Keahlian)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Dalam sebuah tim proyek transformasi digital di BPS Provinsi bekerja bersama seorang Pranata Komputer Penyelia (puncak Kategori Keterampilan) dan seorang Pranata Komputer Ahli Pertama (jenjang awal Kategori Keahlian). Berdasarkan pembagian tugas PermenPANRB Nomor 32 Tahun 2020 Pasal 7–9, manakah pembagian kewenangan yang paling tepat membedakan ruang lingkup kerja Penyelia dan Ahli Pertama?',
        'options' => [
            'A' => 'Penyelia menyusun rancangan arsitektur enterprise, sedangkan Ahli Pertama melaksanakan pemeliharaan rutin perangkat lunak end-user dan jaringan lokal',
            'B' => 'Penyelia dan Ahli Pertama memiliki rumpun butir operasional yang setara di tata kelola TI sehingga pembagian tugas hanya ditentukan oleh golongan ruang',
            'C' => 'Penyelia menangani kapasitas infrastruktur, pusat data, dan KAK SI; sedangkan Ahli Pertama menyusun arsitektur data dan katalog layanan',
            'D' => 'Ahli Pertama berfokus pada perawatan basis data dan perakitan jaringan LAN, sedangkan Penyelia bertugas mengkaji kelayakan strategi implementasi EA',
            'E' => 'Penyelia berfokus pada perekaman data spasial tervalidasi serta query sederhana, sedangkan Ahli Pertama mengelola fasilitas pusat data dan KAK SI',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
PermenPANRB Nomor 32 Tahun 2020 membedakan secara tegas **Kategori Keterampilan** (Terampil, Mahir, Penyelia) yang fokus pada pelaksanaan, pengoperasian, pengujian, dan pengendalian teknis operasional, dengan **Kategori Keahlian** (Ahli Pertama hingga Utama) yang fokus pada perancangan konseptual, analisis, dan tata kelola:
- **Pranata Komputer Penyelia:** Menghasilkan dokumen penelaahan permasalahan & analisis kapasitas infrastruktur, pengelolaan fasilitas pusat data, penerapan manajemen risiko & pemantauan mitigasinya, laporan implementasi *data warehouse*, pengujian sistem informasi, serta KAK (*Term of Reference*) pengembangan SI.
- **Pranata Komputer Ahli Pertama:** Menghasilkan rancangan awal tata kelola dan data seperti taksonomi data, arsitektur data, layanan akses data, laporan pengelolaan katalog layanan TI, studi kelayakan/proposal/kajian *framework* audit TI, serta penyusunan rencana dan analisis faktor risiko TI.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Pemeliharaan perangkat *end-user* dan jaringan lokal (LAN) adalah butir kerja **Terampil** (bukan Ahli Pertama), dan penyusunan arsitektur enterprise tingkat lanjut berada di jenjang **Ahli Madya/Utama**.
- **Opsi B:** Pasal 7–9 PermenPANRB 32/2020 menetapkan batas butir kegiatan dan hasil kerja tersendiri antara Kategori Keterampilan dan Keahlian, bukan sekadar pembeda golongan ruang.
- **Opsi D:** Perawatan basis data dan perakitan/instalasi LAN merupakan porsi jenjang **Terampil/Mahir**, sedangkan pengkajian kelayakan strategi implementasi EA merupakan tugas **Ahli Utama**.
- **Opsi E:** Perekaman data spasial dan *query* sederhana merupakan tugas **Terampil**, sementara pengelolaan fasilitas pusat data serta penyusunan KAK SI justru tercantum pada hasil kerja **Penyelia**.

**Poin Kunci Ujian:** Penyelia mengendalikan operasional lanjutan (pusat data, analisis kapasitas, implementasi data warehouse, KAK SI), sedangkan Ahli Pertama memulai perancangan konseptual-analitis dan tata kelola awal (arsitektur data, katalog layanan, kelayakan audit).
MD,
        'source_ref' => 'PermenPANRB No. 32 Tahun 2020 Pasal 7–9 (Keterampilan vs Keahlian)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Setelah diangkat sebagai PNS Pranata Komputer Ahli Pertama BPS, seorang pegawai harus memahami tiga instrumen regulasi pembinaan ASN fungsional yang saling melengkapi: Keputusan Kepala BPS Nomor 846 Tahun 2023, Peraturan BPS Nomor 7 Tahun 2023, dan PermenPANRB Nomor 1 Tahun 2023. Kombinasi ruang lingkup yang paling akurat untuk ketiga peraturan tersebut adalah...',
        'options' => [
            'A' => 'Kepka BPS 846/2023 mengatur jenjang pangkat JF Prakom; Perban BPS 7/2023 mengatur konversi SKP tahunan; dan PermenPANRB 1/2023 mengatur diklat teknis',
            'B' => 'Kepka BPS 846/2023 mengatur Uji Kompetensi Prakom; Perban BPS 7/2023 menetapkan Kamus Kompetensi Teknis; dan PermenPANRB 1/2023 mengatur butir kerja',
            'C' => 'Kepka BPS 846/2023 mengatur standar Satu Data Statistik; Perban BPS 7/2023 mengatur Audit Keamanan SPBE; dan PermenPANRB 1/2023 mengatur DUPAK',
            'D' => 'Kepka BPS 846/2023 mengatur rincian angka kredit Prakom; Perban BPS 7/2023 mengatur formasi CPNS BPS; dan PermenPANRB 1/2023 mengatur jadwal ujian',
            'E' => 'Kepka BPS 846/2023 berisi Kamus Kompetensi Teknis Prakom; Perban BPS 7/2023 mengatur Uji Kompetensi Prakom; dan PermenPANRB 1/2023 mengatur SKP ke angka kredit',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Sebagai Instansi Pembina JF Pranata Komputer, BPS menerbitkan regulasi teknis yang bersinergi dengan regulasi nasional KemenPANRB:
1. **Keputusan Kepala BPS Nomor 846 Tahun 2023:** Menetapkan *Kamus Kompetensi Teknis Jabatan Fungsional Pranata Komputer* sebagai acuan standar penguasaan teknis per jenjang.
2. **Peraturan BPS Nomor 7 Tahun 2023:** Mengatur *Pedoman Teknis Penyelenggaraan Uji Kompetensi Jabatan Fungsional Pranata Komputer* (kenaikan jenjang maupun perpindahan jabatan).
3. **PermenPANRB Nomor 1 Tahun 2023:** Menyederhanakan tata kelola Jabatan Fungsional ASN melalui evaluasi kinerja berbasis dialog/ekspektasi pimpinan (SKP) dan konversi langsung predikat kinerja menjadi angka kredit tahunan tanpa pengajuan DUPAK butir kegiatan konvensional.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Pengaturan jenjang jabatan/pangkat dan rincian tugas JF Prakom diatur oleh **PermenPANRB 32/2020**, sedangkan konversi predikat SKP menjadi angka kredit diatur oleh **PermenPANRB 1/2023**.
- **Opsi B:** Menukar cakupan antara Kepka BPS 846/2023 (Kamus Kompetensi Teknis) dan Perban BPS 7/2023 (Pedoman Teknis Uji Kompetensi), serta rincian butir kerja berada pada PermenPANRB 32/2020.
- **Opsi C:** Satu Data Indonesia diatur oleh Perpres 39/2019, Audit Keamanan SPBE oleh Perpres 95/2018, dan PermenPANRB 1/2023 justru menggantikan mekanisme DUPAK konvensional dengan konversi SKP.
- **Opsi D:** Rincian angka kredit awal JF Prakom tercantum di PermenPANRB 32/2020 (disesuaikan PermenPANRB 1/2023), sementara Perban BPS 7/2023 fokus pada uji kompetensi JF, bukan formasi CPNS.

**Poin Kunci Ujian:** Kepka BPS 846/2023 = Kamus Kompetensi Teknis JF Prakom; Perban BPS 7/2023 = Uji Kompetensi JF Prakom; PermenPANRB 1/2023 = Kinerja JF & Konversi Angka Kredit dari SKP.
MD,
        'source_ref' => 'Kepka BPS 846/2023, Perban BPS 7/2023 & PermenPANRB No. 1 Tahun 2023',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => "Saat melakukan penelaahan hasil evaluasi mandiri SPBE berdasarkan PermenPANRB Nomor 59 Tahun 2020, ditemukan dua kekeliruan pengisian oleh evaluator unit: (1) Indikator Kebijakan Internal Arsitektur SPBE (Domain 1) diberi tingkat kematangan 'Level 3 - Transaksi'; dan (2) Indikator Layanan Pengaduan Publik Berbasis Elektronik (Domain 4) yang sudah memproses pengajuan hingga penyelesaian tiket secara daring dari awal sampai akhir pada satu sistem instansi namun belum terintegrasi lintas instansi diberi label 'Level 3 - Terdefinisi'. Koreksi metodologis yang paling tepat adalah...",
        'options' => [
            'A' => 'Domain 1–3 memakai skala Proses (Rintisan–Optimum) dan Domain 4 memakai skala Layanan (Informasi–Optimum) sehingga sistem di Level 3 Transaksi',
            'B' => 'Seluruh 47 indikator pada Domain 1 sampai Domain 4 dinilai memakai satu skala seragam yakni Informasi hingga Optimum demi keseragaman nilai indeks',
            'C' => 'Domain 1 Kebijakan Internal dinilai memakai skala Informasi sampai Transaksi karena produk hukum instansi merupakan layanan regulasi bagi masyarakat',
            'D' => 'Layanan Pengaduan daring penuh dalam satu sistem layak masuk Level 4 Kolaborasi karena seluruh alur proses elektroniknya berjalan terpadu di internal',
            'E' => 'Layanan Pengaduan daring yang menyelesaikan transaksi ujung-ke-ujung dalam satu sistem berada di Level 2 Interaksi sebelum terhubung Pusat Data',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
**PermenPANRB Nomor 59 Tahun 2020** membedakan dua skala tingkat kematangan (*maturity level*):
1. **Tingkat Kematangan Kapabilitas Proses** (untuk Domain 1 Kebijakan, Domain 2 Tata Kelola, dan Domain 3 Manajemen SPBE): Level 1 **Rintisan**, Level 2 **Terkelola**, Level 3 **Terdefinisi** (sering dipadankan dengan *Terstandarisasi*), Level 4 **Terpadu dan Terukur**, dan Level 5 **Optimum**.
2. **Tingkat Kematangan Kapabilitas Layanan** (untuk Domain 4 Layanan Administrasi Pemerintahan dan Layanan Publik): Level 1 **Informasi** (satu arah), Level 2 **Interaksi** (komunikasi dua arah/unduh formulir), Level 3 **Transaksi** (layanan tuntas elektronik dari awal hingga akhir), Level 4 **Kolaborasi** (terintegrasi lintas instansi/sistem), dan Level 5 **Optimum** (penyempurnaan & inovasi berkelanjutan).

Karena layanan pengaduan menyelesaikan transaksi dari awal hingga selesai tetapi belum berkolaborasi lintas instansi, level sahnya adalah **Level 3 – Transaksi**.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Menggunakan satu skala seragam menyalahi struktur pedoman evaluasi PermenPANRB 59/2020 yang secara eksplisit memisahkan skala kapabilitas proses (Domain 1–3) dan skala kapabilitas layanan (Domain 4).
- **Opsi C:** Kebijakan internal adalah instrumen tata kelola proses (Domain 1), bukan layanan transaksi elektronik yang langsung diproses masyarakat.
- **Opsi D:** Syarat mutlak **Level 4 Kolaborasi** pada layanan adalah adanya integrasi dan pertukaran data/layanan lintas sistem atau lintas instansi, bukan sekadar alur terpadu di satu sistem internal.
- **Opsi E:** Layanan yang menyelesaikan transaksi penuh ujung-ke-ujung (*end-to-end*) telah melampaui Level 2 Interaksi dan sah berada pada **Level 3 Transaksi**.

**Poin Kunci Ujian:** Ingat dua tangga PermenPANRB 59/2020: Proses (Rintisan–Terkelola–Terdefinisi–Terpadu & Terukur–Optimum) vs Layanan (Informasi–Interaksi–Transaksi–Kolaborasi–Optimum).
MD,
        'source_ref' => 'PermenPANRB No. 59 Tahun 2020 — Tingkat Kematangan Proses vs Layanan',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Dalam integrasi ekosistem layanan rekomendasi statistik (Romantik) dan rujukan metadata nasional (SIRUSA) di BPS, seorang Pranata Komputer menyelaraskan pemetaan lintas kerangka kerja antara TOGAF ADM, 6 Domain Arsitektur SPBE (Perpres 132/2022), dan Satu Data Indonesia (Perpres 39/2019). Pemetaan lintas domain yang paling konsisten dan akurat adalah...',
        'options' => [
            'A' => 'Alur rekomendasi dan metadata SIRUSA diletakkan di Fase D Domain Infrastruktur, sedangkan layanan API SPLP dirancang pada Fase H ADM',
            'B' => 'Alur rekomendasi masuk Fase B/Proses Bisnis; metadata SIRUSA masuk Fase C Data/Domain Data/SDI; API masuk Fase C App/SPLP; dan proteksi masuk Domain Keamanan',
            'C' => 'Metadata SIRUSA dan kode referensi masuk Fase A Architecture Vision, sedangkan integrasi rekomendasi serta API SPLP digabung di Domain Infrastruktur',
            'D' => 'Domain Keamanan SPBE hanya dipetakan ke Fase D Technology Architecture untuk proteksi jaringan, sedangkan rekomendasi dan SIRUSA dipusatkan di Fase E',
            'E' => 'Perpres 39/2019 Satu Data Indonesia dipetakan ke Domain Layanan Publik dan Fase G, sedangkan metadata SIRUSA serta API SPLP di Domain Proses Bisnis',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Integrasi **TOGAF ADM**, **6 Domain SPBE (Perpres 132/2022)**, dan **Satu Data Indonesia (Perpres 39/2019)** membentuk pemetaan lintas lapisan yang presisi:
- **Alur kerja & prosedur layanan** (permohonan rekomendasi statistik) ↔ TOGAF Fase B (*Business Architecture*) ↔ **Domain Proses Bisnis SPBE**.
- **Metadata SIRUSA, standar data, & kode referensi** ↔ TOGAF Fase C (*Data Architecture*) ↔ **Domain Data dan Informasi SPBE** & 4 Prinsip **Satu Data Indonesia** (BPS sebagai Pembina Data Statistik).
- **Layanan API pertukaran sistem** ↔ TOGAF Fase C (*Application Architecture*) ↔ **Domain Aplikasi SPBE** & **SPLP**.
- **Keamanan data, identitas, & enkripsi** ↔ Lintas fase TOGAF B–D ↔ **Domain Keamanan SPBE**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Standar metadata SIRUSA adalah substansi **Data Architecture** (Fase C / Domain Data & Informasi), bukan infrastruktur fisik Fase D; dan layanan API dirancang di Fase C, bukan baru di Fase H.
- **Opsi C:** Fase A hanya menyusun visi tingkat tinggi, sementara integrasi rekomendasi proses bisnis dan API aplikasi bukan porsi Domain Infrastruktur fisik.
- **Opsi D:** Domain Keamanan SPBE bersifat lintas lapisan (*cross-cutting*), mencakup kebijakan proses, pengamanan data, aplikasi, hingga infrastruktur; dan Fase E fokus pada paket solusi/transisi, bukan definisi metadata SIRUSA.
- **Opsi E:** Inti Satu Data Indonesia (Standar Data, Metadata, Interoperabilitas, Kode Referensi) memandu langsung Domain Data & Informasi serta API SPLP, bukan Domain Proses Bisnis atau Fase G.

**Poin Kunci Ujian:** Pemetaan harmonis EA publik: TOGAF B → Proses Bisnis; TOGAF C Data → Data & Informasi + SDI; TOGAF C App → Aplikasi + SPLP; TOGAF D → Infrastruktur + PDN/Jaringan Intra; Keamanan SPBE lintas semua lapis.
MD,
        'source_ref' => 'Perpres 132/2022, Perpres 39/2019 & TOGAF ADM Phase B–D',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Pasca-peluncuran sistem diseminasi data nasional berbasis mikroservis ke lingkungan produksi, pimpinan organisasi meminta tata kelola pasca-implementasi yang menyatukan pengawasan arsitektur, operasi layanan harian, serta evaluasi nilai bisnis. Pemetaan sinergi kerangka kerja yang paling tepat untuk: (1) memantau kepatuhan sistem terhadap kontrak arsitektur serta perubahan teknologi jangka panjang; (2) menangani pemulihan cepat gangguan layanan dan penyelidikan akar insiden berulang; dan (3) mengevaluasi kinerja dan realisasi manfaat strategis oleh pimpinan pengarah adalah...',
        'options' => [
            'A' => 'Aktivitas (1) ditangani TOGAF Fase A & COBIT BAI02; (2) ditangani ITIL Change Enablement & COBIT APO06; dan (3) ditangani Zachman Row 1',
            'B' => 'Aktivitas (1) ditangani ITIL Service Desk & COBIT DSS01; (2) ditangani TOGAF Fase E & COBIT EDM04; dan (3) ditangani COBIT BAI03',
            'C' => 'Aktivitas (1) ditangani COBIT APO10 & PermenPANRB 32/2020; (2) ditangani TOGAF Fase B & McFarlan Grid; dan (3) ditangani ITIL Catalog',
            'D' => 'Aktivitas (1) ditangani TOGAF Fase G–H & APO03/BAI06; (2) oleh ITIL Incident–Problem & DSS02–DSS03; dan (3) oleh EDM02 & MEA01',
            'E' => 'Aktivitas (1) ditangani TOGAF Fase C & COBIT APO14; (2) ditangani TOGAF Fase F & COBIT BAI05; dan (3) ditangani oleh ITIL Warranty',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Ketiga fungsi pasca-peluncuran memadukan kekuatan masing-masing standar secara tepat:
1. Pengawasan kepatuhan kontrak arsitektur dan manajemen evolusi perubahan arsitektur dijalankan oleh **TOGAF Fase G & Fase H** bersinergi dengan **COBIT APO03 (Managed Enterprise Architecture)** dan **BAI06 (Managed I&T Changes)**.
2. Pemulihan cepat gangguan layanan dan analisis akar masalah berulang dijalankan oleh **ITIL 4 Incident & Problem Management** yang sejajar langsung dengan **COBIT DSS02 (Managed Service Requests & Incidents)** dan **DSS03 (Managed Problems)**.
3. Evaluasi realisasi manfaat dan pemantauan kinerja tata kelola di tingkat pimpinan/manajemen dijalankan oleh **COBIT EDM02 (Ensured Benefits Delivery)** dan **MEA01 (Managed Performance and Conformance Monitoring)**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** TOGAF Fase A dan BAI02 adalah tahap inisiasi/kebutuhan awal, bukan pengawasan pasca-implementasi; APO06 adalah anggaran, bukan pemulihan insiden.
- **Opsi B:** *Service Desk* menangani pengguna, bukan evolusi kontrak arsitektur; TOGAF Fase E adalah perencanaan solusi, bukan pemulihan insiden harian.
- **Opsi C:** APO10 fokus pada vendor, TOGAF Fase B pada proses bisnis, dan *McFarlan Grid* untuk portofolio aplikasi, bukan penanganan insiden/masalah.
- **Opsi E:** Fase C dan Fase F berlangsung sebelum operasi penuh, sedangkan *ITIL Warranty* adalah atribut kesiapan layanan, bukan proses evaluasi manfaat di tingkat pimpinan.

**Poin Kunci Ujian:** Sinergi lintas standar pasca-produksi: Arsitektur (TOGAF G/H + APO03/BAI06), Layanan Harian (ITIL Incident/Problem + DSS02/DSS03), dan Evaluasi Nilai/Kinerja (EDM02/MEA01).
MD,
        'source_ref' => 'TOGAF Phase G–H, COBIT 2019 (APO03, BAI06, DSS02, DSS03, EDM02, MEA01) & ITIL 4',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Seorang Pranata Komputer mengaudit kelengkapan Architecture Repository instansi dan mendapati empat dokumen tata kelola arsitektur perlu ditempatkan sesuai fase kelahiran resminya dalam siklus TOGAF ADM: (1) Architecture Principles; (2) Statement of Architecture Work; (3) Architecture Contract; dan (4) Architecture Compliance Assessment. Urutan fase TOGAF ADM tempat keempat dokumen tersebut pertama kali ditetapkan atau diterbitkan secara berurutan adalah...',
        'options' => [
            'A' => 'Fase A (Architecture Principles), Fase B (Statement of Architecture Work), Fase F (Architecture Contract), dan Fase H (Compliance Assessment)',
            'B' => 'Preliminary Phase (Architecture Principles), Fase E (Statement of Architecture Work), Fase D (Architecture Contract), dan Fase G (Compliance Assessment)',
            'C' => 'Preliminary Phase (Architecture Principles), Fase A (Statement of Architecture Work), serta Fase G (Architecture Contract dan Compliance Assessment)',
            'D' => 'Fase B (Architecture Principles), Fase A (Statement of Architecture Work), Fase E (Architecture Contract), dan Fase F (Compliance Assessment)',
            'E' => 'Requirements Management (Architecture Principles), Fase C (Statement of Architecture Work), Fase F (Architecture Contract), dan Fase H (Compliance Assessment)',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Penempatan artefak resmi pada siklus **TOGAF ADM**:
1. **Architecture Principles:** Didefinisikan dan disahkan sejak **Preliminary Phase** untuk memandu seluruh pengambilan keputusan arsitektur (dapat direvisi bila perlu pada Fase A).
2. **Statement of Architecture Work:** Dokumen perjanjian ruang lingkup, jadwal, dan anggaran siklus arsitektur yang disetujui pada **Fase A (Architecture Vision)** untuk memberi mandat masuk ke Fase B–D.
3. **Architecture Contract & Architecture Compliance Assessment:** Keduanya merupakan artefak inti pada **Fase G (Implementation Governance)** untuk mengikat tim proyek implementasi agar patuh pada spesifikasi arsitektur dan mengevaluasi tingkat kepatuhannya secara berkala.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Statement of Architecture Work* disahkan pada Fase A (bukan B), sedangkan *Architecture Contract* dan *Compliance Assessment* merupakan artefak inti Fase G (bukan F dan H).
- **Opsi B:** *Statement of Architecture Work* lahir di Fase A sebagai luaran visi sebelum Fase B–D berjalan, bukan di Fase E; dan *Architecture Contract* bukan di Fase D.
- **Opsi D:** *Architecture Principles* ditetapkan sebelum Fase B, dan Fase E/F berfokus pada paket solusi serta rencana migrasi, bukan kontrak dan asesmen kepatuhan implementasi.
- **Opsi E:** *Requirements Management* mengelola perubahan kebutuhan dinamis, bukan fase penerbitan *Architecture Principles*, dan Fase C berfokus pada Data & Application Architecture.

**Poin Kunci Ujian:** Hafalkan titik lahir artefak TOGAF: Principles (Preliminary) → Statement of Architecture Work (Fase A) → Implementation & Migration Plan (Fase F) → Architecture Contract & Compliance Assessment (Fase G).
MD,
        'source_ref' => 'TOGAF ADM Core Artifacts — Preliminary, Phase A, & Phase G',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Pada Design Factor 7 (Role of I&T) dalam COBIT 2019 Design Guide, peran TI dikelompokkan ke dalam empat kategori adaptasi McFarlan Grid: Support, Factory, Turnaround, dan Strategic. Hasil asesmen menunjukkan bahwa BPS saat ini sangat bergantung secara operasional pada keandalan infrastruktur pengolahan data sensus berjalan, sekaligus mengandalkan inovasi kecerdasan buatan dan integrasi data real-time untuk menentukan keunggulan kualitas layanan statistik nasional masa depan. Profil Design Factor 7 BPS dan fokus objektif COBIT 2019 yang menyertainya adalah...',
        'options' => [
            'A' => 'Kategori Support yang berfokus pada efisiensi anggaran (APO06) serta dukungan operasi rutin (DSS01, DSS02) untuk kebutuhan umum',
            'B' => 'Kategori Factory (Key Operational) yang menjaga keandalan operasi saat ini (DSS01, DSS04) dengan prioritas rendah pada inovasi (APO04)',
            'C' => 'Kategori Turnaround (High Potential) yang berfokus pada inovasi AI dan analitik masa depan (APO04) dengan ketergantungan operasi kini rendah',
            'D' => 'Kategori Dual-Factory yang memisahkan tata kelola operasi sensus (DSS01) dari portofolio inovasi (APO05) dalam kerangka di luar Strategic',
            'E' => 'Kategori Strategic yang menyeimbangkan ketahanan operasi (DSS01, DSS04) serta strategi, arsitektur, dan inovasi (APO02–APO05)',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Pada **Design Factor 7 (Role of I&T)** di COBIT 2019:
- **Strategic:** TI bersifat krusial bagi berjalannya operasi bisnis saat ini **DAN** krusial pula sebagai penggerak inovasi/strategi bisnis masa depan.
Profil BPS dalam skenario memenuhi kedua syarat tersebut secara penuh. Konsekuensinya, sistem tata kelola harus menyeimbangkan penguatan kapabilitas kelangsungan dan ketahanan operasional (**DSS01, DSS04**) dengan perencanaan strategis, arsitektur, inovasi, serta portofolio investasi masa depan (**APO02, APO03, APO04, APO05**).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Kategori *Support* berarti TI berdampak rendah baik di operasional saat ini maupun inovasi masa depan—bertentangan dengan ketergantungan tinggi sistem sensus BPS dan inovasi AI real-time.
- **Opsi B:** *Factory* menggambarkan organisasi yang kritis pada operasi saat ini tetapi kurang mengandalkan TI sebagai pendorong inovasi masa depan; menurunkan APO04 menyalahi mandat inovasi AI/real-time pada skenario.
- **Opsi C:** *Turnaround* menggambarkan kondisi operasi saat ini belum kritis bergantung pada TI, tetapi inovasi masa depan sangat bergantung pada TI; padahal BPS sudah sangat bergantung pada sistem pengolahan data berjalan.
- **Opsi D:** Tidak ada kategori bernama *Dual-Factory* dalam empat kategori resmi Design Factor 7 COBIT 2019 (*Support, Factory, Turnaround, Strategic*).

**Poin Kunci Ujian:** COBIT 2019 Design Factor 7 memetakan 4 peran I&T: Support (rendah-rendah), Factory (tinggi kini-rendah depan), Turnaround (rendah kini-tinggi depan), Strategic (tinggi kini-tinggi depan).
MD,
        'source_ref' => 'COBIT 2019 Design Guide — Design Factor 7 (Role of I&T)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Sebuah instansi telah menyusun dokumen Business Strategy (visi pelayanan digital nasional) dan IT Strategy (rencana pemanfaatan komputasi awan serta API terbuka). Namun, hasil Evaluasi SPBE pada Aspek Penyelenggara SPBE dan Penerapan Manajemen SPBE tetap rendah karena struktur organisasi unit pengelola TI belum dibentuk memadai, kompetensi SDM belum diperkuat, serta prosedur kerja internal belum disesuaikan. Dalam Strategic Alignment Model (SAM) Henderson dan Venkatraman, kesenjangan antara strategi eksternal dan kesiapan internal tersebut menunjukkan lemahnya dimensi...',
        'options' => [
            'A' => 'Strategic Fit karena terdapat celah vertikal antara strategi eksternal dan kesiapan struktur internal instansi',
            'B' => 'Functional Integration eksternal karena strategi bisnis belum selaras dengan arah strategi TI dan kesiapan awan',
            'C' => 'Technology Transformation karena strategi bisnis eksternal belum mendorong pembaruan strategi TI dan infrastruktur',
            'D' => 'Competitive Potential karena strategi TI awan eksternal mendorong perubahan struktur internal sebelum visi layanan',
            'E' => 'Service Level Alignment karena strategi TI eksternal memacu kesiapan struktur internal lewat model Strategic Fit',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam **Strategic Alignment Model (SAM)**, keselarasan bertumpu pada dua sumbu:
1. **Strategic Fit (Sumbu Vertikal):** Menghubungkan **domain eksternal** (*Business Strategy* dan *IT Strategy*, yang memuat cakupan, kompetensi pembeda, dan tata kelola eksternal) dengan **domain internal** (*Organizational Infrastructure & Processes* serta *I/S Infrastructure & Processes*, yang memuat struktur organisasi, proses bisnis, dan keahlian SDM).
2. **Functional Integration (Sumbu Horizontal):** Menghubungkan domain Bisnis dengan domain TI.

Pada skenario, kedua domain strategi eksternal sudah dirumuskan, tetapi gagal diterjemahkan ke infrastruktur organisasi dan kapabilitas SDM/proses internal—sehingga celah utamanya adalah lemahnya **Strategic Fit** vertikal.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Kedua domain strategi eksternal (*Business Strategy* dan *IT Strategy*) justru sudah tergambar sejalan pada visi digital dan pemanfaatan *cloud/API*; celahnya ada pada turunannya ke lapisan internal.
- **Opsi C:** *Technology Transformation* menggambarkan perspektif penyelarasan dari *Business Strategy* → *IT Strategy* → *I/S Infrastructure*; padahal pada skenario *IT Strategy* sudah ada, namun struktur dan proses organisasi internalnya tertinggal.
- **Opsi D:** *Competitive Potential* bergerak dari *IT Strategy* → *Business Strategy* → *Organizational Infrastructure*; skenario tidak menunjukkan *IT Strategy* mendahului terbitnya visi bisnis, melainkan kesenjangan vertikal antara strategi eksternal dan kesiapan internal.
- **Opsi E:** *Service Level* bergerak dari *IT Strategy* → *I/S Infrastructure* → *Organizational Infrastructure* sebagai perspektif penyampaian layanan TI, bukan penyebutan gabungan untuk celah vertikal *Strategic Fit* antara visi bisnis dan struktur internal.

**Poin Kunci Ujian:** Di SAM Henderson & Venkatraman, Strategic Fit = keselarasan vertikal (Strategi Eksternal ↔ Infrastruktur & Proses Internal); Functional Integration = keselarasan horizontal (Bisnis ↔ TI).
MD,
        'source_ref' => 'Strategic Alignment Model (SAM) & Evaluasi SPBE PermenPANRB 59/2020',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Agar dokumen arsitektur BPS memenuhi kerangka nasional sekaligus komprehensif bagi tim teknis, arsitek memetakan enam pertanyaan Zachman Framework (What, How, Where, Who, When, Why) terhadap enam Domain Arsitektur SPBE pada Perpres Nomor 132 Tahun 2022. Pasangan pemetaan konseptual yang paling presisi adalah...',
        'options' => [
            'A' => 'What ke Domain Proses Bisnis; How ke Domain Infrastruktur SPBE; Where ke Domain Keamanan; serta Why ke Domain Data dan Informasi',
            'B' => 'What ke Data dan Informasi; How ke Proses Bisnis dan Aplikasi; Where ke Infrastruktur; serta Who ke penyelenggara dan Wali Layanan',
            'C' => 'What ke Domain Infrastruktur; Who ke Domain Keamanan; When ke Domain Data dan Informasi; serta Why ke Domain Aplikasi SPBE',
            'D' => 'How ke struktur penyelenggara; Where ke Domain Data dan Informasi; Who ke Domain Aplikasi; serta When ke Domain Infrastruktur',
            'E' => 'What ke Domain Layanan SPBE; How ke Domain Infrastruktur; Where ke Peta Rencana SPBE; serta Why ke Domain Proses Bisnis',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Pemetaan harmonis enam kolom **Zachman Framework** ke **6 Domain & Unsur SPBE (Perpres 132/2022)**:
- **What (Data):** Merepresentasikan aset informasi dan entitas data ↔ **Domain Arsitektur Data dan Informasi**.
- **How (Function/Process):** Merepresentasikan alur kerja, fungsi bisnis, dan pemrosesan aplikasi ↔ **Domain Arsitektur Proses Bisnis** & **Domain Arsitektur Aplikasi SPBE**.
- **Where (Network/Location):** Merepresentasikan lokasi distribusi komputasi, jaringan intra, dan pusat data ↔ **Domain Arsitektur Infrastruktur SPBE**.
- **Who (People/Organization):** Merepresentasikan aktor, struktur penyelenggara SPBE, serta pengampu layanan (**Wali Layanan**).
- **When (Time/Event):** Memetakan jadwal, pemicu kejadian, dan **Peta Rencana SPBE**.
- **Why (Motivation):** Memetakan **arah kebijakan, strategi, dan tujuan** Arsitektur SPBE Nasional/Instansi.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menukar seluruh pasangan kolom Zachman; *What* fokus pada objek data (bukan proses bisnis) dan *Where* fokus pada lokasi/jaringan (bukan keamanan semata).
- **Opsi C:** *What* adalah domain data/entitas (bukan infrastruktur), *When* berkaitan dengan jadwal/peristiwa waktu (bukan data), dan *Why* memuat motivasi/kebijakan (bukan aplikasi).
- **Opsi D:** Struktur penyelenggara berada pada kolom *Who*, Domain Data & Informasi pada kolom *What*, dan Domain Infrastruktur pada kolom *Where* (bukan *When*).
- **Opsi E:** Peta Rencana SPBE berada pada kolom *When* (bukan *Where*), sementara Domain Infrastruktur berada pada kolom *Where* (bukan *How*).

**Poin Kunci Ujian:** Kolom Zachman (What/How/Where/Who/When/Why) selaras rapi dengan Domain SPBE: Data & Info (What), Proses Bisnis & Aplikasi (How), Infrastruktur (Where), Penyelenggara/Wali Layanan (Who), Peta Rencana (When), dan Arah Kebijakan (Why).
MD,
        'source_ref' => 'Zachman Framework & Perpres No. 132 Tahun 2022',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Dalam pertukaran data statistik sektoral antar-instansi melalui Sistem Penghubung Layanan Pemerintah (SPLP), tim audit menemukan tiga masalah berulang: (1) definisi variabel kependudukan berbeda antar-kementerian; (2) tidak terdapat pencatatan asal-usul dan transformasi data (data lineage); serta (3) celah otorisasi ditemukan pada endpoint API penghubung layanan. Kombinasi instrumen regulasi dan tata kelola yang paling tepat untuk mengatasi ketiga persoalan tersebut secara terpadu adalah...',
        'options' => [
            'A' => 'Penyelarasan definisi variabel lewat Audit Aplikasi (Perpres 95/2018), lineage data lewat BAI08, dan uji API lewat Satu Data Indonesia',
            'B' => 'Harmonisasi metadata lewat COBIT EDM05, pencatatan lineage data lewat Evaluasi SPBE (59/2020), dan uji otorisasi API lewat TOGAF Fase B',
            'C' => 'Penyeragaman definisi variabel lewat standar SPLP, pencatatan data lineage lewat ITIL Service Desk, dan uji API lewat COBIT APO06',
            'D' => 'Harmonisasi metadata lewat Satu Data Indonesia (Perpres 39/2019), lineage data lewat COBIT APO14, dan uji API lewat Audit TIK (Perpres 95/2018)',
            'E' => 'Pengaturan standar variabel lewat TOGAF Fase D, pencatatan data lineage lewat COBIT BAI09 aset TI, dan uji API lewat manajemen insiden DSS02',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Penyelesaian lintas regulasi dan kerangka tata kelola yang presisi:
1. Perbedaan definisi variabel lintas kementerian ditangani oleh kebijakan **Satu Data Indonesia (Perpres 39/2019)** melalui penetapan Standar Data, Metadata Baku, Kode Referensi/Data Induk, dan peran BPS sebagai Pembina Data Statistik.
2. Ketiadaan *data lineage* serta kualitas siklus hidup data ditangani oleh objektif **COBIT 2019 APO14 (Managed Data)** beserta Domain Data & Informasi SPBE.
3. Celah otorisasi pada API SPLP diuji dan ditindaklanjuti melalui **Audit Aplikasi SPBE** dan **Audit Keamanan SPBE** sesuai mandat Pasal 55–58 **Perpres Nomor 95 Tahun 2018**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Audit Aplikasi memeriksa kepatuhan/kelayakan sistem (bukan penyelarasan standar semantik data), BAI08 mengelola pengetahuan umum (bukan *data lineage* spesifik di APO14), dan uji API adalah ranah Audit TIK.
- **Opsi B:** EDM05 fokus pada keterlibatan pemangku kepentingan di dewan, PermenPANRB 59/2020 mengukur tingkat kematangan instansi secara makro, dan TOGAF Fase B merancang proses bisnis (bukan pengujian keamanan otorisasi API).
- **Opsi C:** SPLP adalah infrastruktur penghubung pertukaran layanan (bukan penentu standar definisi variabel), *Service Desk* menangani tiket pengguna, dan APO06 mengelola anggaran biaya TI.
- **Opsi E:** TOGAF Fase D merancang infrastruktur teknologi (standar data di Fase C), BAI09 mengelola inventaris aset perangkat/lisensi, dan DSS02 menangani tiket insiden operasional, bukan pengujian kerentanan otorisasi API secara audit independen.

**Poin Kunci Ujian:** Masalah semantik data lintas instansi = SDI (Perpres 39/2019); tata kelola & lineage data = COBIT APO14; verifikasi kerentanan API = Audit Aplikasi & Audit Keamanan SPBE (Perpres 95/2018).
MD,
        'source_ref' => 'Perpres 39/2019 (SDI), Perpres 95/2018 (Audit TIK) & COBIT 2019 APO14',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Pada operasional pasca-implementasi dalam TOGAF ADM Fase H (Architecture Change Management), Architecture Board menerima tiga jenis permintaan perubahan: (1) pembaruan minor versi library enkripsi pada satu layanan tanpa mengubah struktur maupun antarmuka arsitektur; (2) penambahan modul pertukaran data pada satu segmen layanan yang memerlukan pemutakhiran terbatas komponen aplikasi; dan (3) terbitnya regulasi nasional baru yang merombak total proses bisnis dan arsitektur layanan instansi. Klasifikasi tiga jenis perubahan tersebut dalam TOGAF Fase H secara berurutan adalah...',
        'options' => [
            'A' => 'Re-architecting change untuk kasus (1), Simplification change untuk kasus (2), dan Incremental change untuk kasus (3)',
            'B' => 'Incremental change untuk kasus (1), Re-architecting change untuk kasus (2), dan Simplification change untuk kasus (3)',
            'C' => 'Simplification change untuk kasus (1), Incremental change untuk kasus (2), dan Re-architecting change untuk kasus (3)',
            'D' => 'Preliminary change untuk kasus (1), Dispensation change untuk kasus (2), dan Baseline change untuk kasus (3)',
            'E' => 'Transition change untuk kasus (1), Compliance change untuk kasus (2), dan Operational change untuk kasus (3)',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
TOGAF **Fase H (Architecture Change Management)** mengklasifikasikan pemicu perubahan arsitektur ke dalam tiga kategori penanganan:
1. **Simplification Change:** Perubahan operasional/teknis kecil yang tidak mengubah bentuk arsitektur inti dan umumnya ditangani langsung melalui mekanisme tata kelola operasional/manajemen perubahan tanpa mengulang ADM penuh (pembaruan minor versi library).
2. **Incremental Change:** Perubahan terarah yang masih bisa diserap melalui pemutakhiran terbatas pada komponen arsitektur tertentu atau *segment/capability* terkait tanpa merombak arsitektur korporat (penambahan modul pertukaran data satu segmen).
3. **Re-architecting Change:** Perubahan strategis atau eksternal mendasar (disrupsi regulasi nasional) yang menuntut peluncuran siklus ADM baru dari awal melalui penerbitan *Request for Architecture Work* baru.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Membalik sepenuhnya tingkat kompleksitas dari pembaruan library minor hingga perombakan total regulasi nasional.
- **Opsi B:** Pembaruan library minor tanpa mengubah arsitektur bukan *Incremental change*, dan penambahan satu modul segmen belum termasuk *Re-architecting* menyeluruh.
- **Opsi D:** *Preliminary, Dispensation,* dan *Baseline* bukan merupakan nama tiga kategori resmi klasifikasi perubahan pada TOGAF Fase H.
- **Opsi E:** Istilah *Transition, Compliance,* dan *Operational change* tidak merepresentasikan klasifikasi tiga tingkat perubahan arsitektur di Fase H ADM.

**Poin Kunci Ujian:** Tiga kategori perubahan TOGAF Fase H: Simplification (minor, operasional), Incremental (parsial/segmen), dan Re-architecting (perombakan total memicu siklus ADM baru).
MD,
        'source_ref' => 'TOGAF Standard — Phase H (Architecture Change Management)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Hasil Evaluasi SPBE sebuah lembaga menunjukkan Indeks SPBE 2,45 (Predikat Cukup) dengan temuan: (a) tiap deputi membangun 14 aplikasi baru secara terpisah tanpa Arsitektur SPBE dan tanpa clearance anggaran; (b) tidak pernah ada Audit TIK selama dua tahun terakhir; dan (c) layanan publik masih sebatas unggah formulir PDF tanpa transaksi elektronik tuntas. Paket langkah strategis terpadu untuk mengangkat lembaga mencapai target minimal Predikat Baik (>= 2,6) menuju Sangat Baik (>= 3,5) secara berkelanjutan adalah...',
        'options' => [
            'A' => 'Menetapkan Arsitektur 5 tahun sebagai pedoman internal, fokus Audit Infrastruktur, serta mempertahankan layanan di Level 2 Interaksi',
            'B' => 'Memprioritaskan pembangunan ulang 14 aplikasi ke Level 5 Optimum dahulu, baru menyusun Arsitektur SPBE dan prosedur clearance kemudian',
            'C' => 'Mewajibkan Audit TIK lewat COBIT MEA04 secara berkala sebagai dasar kenaikan indeks, lalu menyatukan layanan di Level 2 Interaksi',
            'D' => 'Mengajukan clearance anggaran untuk memperluas 14 aplikasi lewat BAI03, menjalankan Audit Keuangan, dan layanan Level 3 Transaksi',
            'E' => 'Menetapkan Arsitektur SPBE syarat clearance, konsolidasi APO05/APO03, Audit TIK rutin, dan layanan Level 3 Transaksi/4 Kolaborasi',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Paket perbaikan ini menyasar langsung seluruh domain penilaian **PermenPANRB 59/2020** dan kerangka kerja **Perpres 95/2018, Perpres 132/2022, TOGAF, serta COBIT 2019**:
1. **Domain Kebijakan & Tata Kelola (13% + 25%):** Menyusun Arsitektur & Peta Rencana SPBE Instansi 5 tahun yang dikonsultasikan ke Tim Koordinasi SPBE Nasional dan menjadikannya syarat mutlak *clearance* belanja TIK.
2. **Konsolidasi Portofolio Aplikasi:** Menghentikan pengembangan *silo* dan merasionalisasi 14 aplikasi melalui **COBIT APO05 (Managed Portfolio)** dan **APO03 (Managed Enterprise Architecture)** serta pemanfaatan Aplikasi Umum/berbagi pakai.
3. **Domain Manajemen (16,5%):** Melaksanakan tiga aspek **Audit TIK** (Infrastruktur, Aplikasi, Keamanan) secara berkala sesuai Pasal 55 Perpres 95/2018 dan **COBIT MEA03/MEA04**.
4. **Domain Layanan SPBE (45,5% — bobot terbesar):** Menaikkan layanan dari unggah formulir (**Level 2 Interaksi**) menjadi layanan elektronik tuntas (**Level 3 Transaksi**) dan terintegrasi lintas instansi melalui SPLP (**Level 4 Kolaborasi**).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Membatasi arsitektur hanya sebagai pedoman internal tidak mengendalikan belanja aplikasi *silo* lewat *clearance*, hanya mengaudit infrastruktur melewatkan Audit Aplikasi dan Keamanan, serta mempertahankan **Level 2 Interaksi** gagal mendongkrak bobot 45,5% Domain Layanan.
- **Opsi B:** Membangun ulang 14 aplikasi sebelum menetapkan Arsitektur SPBE dan *clearance* justru mengulangi pola belanja *silo* yang melanggar Perpres 132/2022 dan belum tentu terintegrasi.
- **Opsi C:** Fokus pada Audit TIK semata tanpa konsolidasi portofolio (APO05/APO03) dan membiarkan layanan tetap di **Level 2 Interaksi** (bobot layanan 45,5%) tidak akan mengangkat skor indeks secara signifikan menuju predikat Baik/Sangat Baik.
- **Opsi D:** Memperluas 14 aplikasi terpisah lewat BAI03 memperparah duplikasi portofolio, Audit Keuangan tidak menggantikan tiga aspek Audit TIK SPBE, dan layanan Level 3 Transaksi secara terpisah gagal mencapai integrasi lintas instansi Level 4 Kolaborasi.

**Poin Kunci Ujian:** Lonjakan Indeks SPBE dari Cukup (<2,6) ke Baik/Sangat Baik (>=3,5) bertumpu pada Arsitektur/Clearance (Tata Kelola), Audit TIK (Manajemen), dan eskalasi layanan dari Interaksi ke Transaksi & Kolaborasi (Layanan 45,5%).
MD,
        'source_ref' => 'Perpres 95/2018, Perpres 132/2022, PermenPANRB 59/2020, TOGAF & COBIT 2019',
        'difficulty' => 'sulit',
    ],
];
