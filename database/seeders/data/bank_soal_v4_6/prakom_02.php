<?php

return [
    // ==================== SESSION 4 (16 soal) ====================
    [
        'session_pack' => 'session_4',
        'stem' => 'Ketika portal diseminasi statistik BPS mengalami lonjakan trafik ekstrem hingga tumbang saat rilis berita resmi inflasi, tim Layanan TI merangkai alur kerja respons terpadu mulai dari menerima laporan pengguna, memulihkan node cadangan, memperoleh patch memori dari tim pengembang, menguji kestabilan di staging, menerapkannya ke produksi, hingga mengevaluasi ulang mekanisme pemantauan. Dalam arsitektur ITIL 4, perbedaan paling tepat antara Service Value Chain (SVC) dengan rangkaian alur kerja spesifik kasus tersebut beserta sebutan aktivitas awalnya adalah...',
        'options' => [
            'A' => 'SVC adalah keseluruhan ekosistem SVS termasuk Guiding Principles, sedangkan alur tersebut adalah Value Stream yang diawali aktivitas Plan',
            'B' => 'SVC adalah alur kerja spesifik untuk satu skenario insiden, sedangkan sistem tersebut adalah Service Value System yang diawali Obtain/Build',
            'C' => 'SVC adalah model operasi generik berisi enam aktivitas inti, sedangkan alur tersebut adalah Value Stream yang diawali aktivitas Engage',
            'D' => 'SVC adalah kerangka siklus hidup berurutan ITIL v3, sedangkan alur tersebut adalah Value Stream yang diawali Design and Transition',
            'E' => 'SVC adalah daftar 34 praktik teknis manajemen layanan, sedangkan alur tersebut adalah Service Portfolio yang diawali Deliver and Support',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Dalam ITIL 4, **Service Value Chain (SVC)** adalah model operasi generik fleksibel yang terdiri atas enam aktivitas inti (*Plan, Improve, Engage, Design and Transition, Obtain/Build, Deliver and Support*). Untuk menjawab skenario kebutuhan tertentu (seperti penanganan insiden kritis yang memicu perbaikan kode), organisasi merangkai kombinasi langkah lintas aktivitas SVC tersebut menjadi satu **Value Stream** spesifik yang umumnya dipicu oleh interaksi/keluhan pemangku kepentingan di titik **Engage**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Keliru menyamakan SVC dengan keseluruhan *Service Value System (SVS)* yang mencakup *Guiding Principles*; selain itu alur respons gangguan dimulai dari interaksi pemangku kepentingan (*Engage*), bukan langsung penyusunan strategi di *Plan*.
- **Opsi B:** Terbalik antara definisi *Value Stream* (alur kerja spesifik satu skenario) dengan SVC, serta menganggap titik masuk laporan gangguan berada di *Obtain/Build* alih-alih *Engage*.
- **Opsi D:** Kerangka siklus hidup berurutan (*Strategy–Design–Transition–Operation*) merupakan model ITIL v3 bukan SVC ITIL 4, dan alur respons insiden masuk lewat *Engage* bukan langsung *Design and Transition*.
- **Opsi E:** *Practices* merupakan kumpulan sumber daya organisasi (34 praktik) pendukung SVC bukan definisi SVC itu sendiri, sedangkan *Service Portfolio* adalah daftar layanan organisasi bukan alur eksekusi pemulihan insiden.

**Poin Kunci Ujian:** SVC adalah model generik 6 aktivitas, sedangkan **Value Stream** adalah jalur urutan spesifik dari aktivitas SVC dan praktik untuk menciptakan nilai pada skenario tertentu.
MD,
        'source_ref' => 'ITIL 4 Foundation — Service Value Chain & Value Streams',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Untuk mendukung validasi identitas responden pada aplikasi sensus, BPS memutuskan tidak membangun mesin verifikasi sendiri melainkan berlangganan API kependudukan dari kementerian terkait dan mengintegrasikan konektor pihak ketiga ke dalam sistem. Dalam Service Value Chain ITIL 4, aktivitas manakah yang bertanggung jawab memastikan komponen API eksternal tersebut tersedia sesuai spesifikasi pada waktu dan lokasi yang dibutuhkan, serta apa perbedaannya dengan Design and Transition?',
        'options' => [
            'A' => 'Obtain/Build memastikan komponen tersedia sesuai spesifikasi, sedangkan Design and Transition memastikan layanan memenuhi target kualitas serta biaya',
            'B' => 'Design and Transition menjamin komponen eksternal tersedia sesuai spesifikasi, sedangkan Obtain/Build mengelola kesesuaian kualitas serta anggaran',
            'C' => 'Deliver and Support memastikan komponen pihak ketiga tersedia sesuai jadwal, sedangkan Obtain/Build memvalidasi kepuasan pengguna atas desain layanan',
            'D' => 'Engage memastikan komponen integrasi dibangun sesuai spesifikasi, sedangkan Design and Transition mengevaluasi dukungan operasional harian tim',
            'E' => 'Plan menjamin komponen API tersedia sesuai spesifikasi arsitektur, sedangkan Deliver and Support memverifikasi kelayakan kualitas transisi layanan',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam ITIL 4 Service Value Chain, aktivitas **Obtain/Build** mencakup pengadaan komponen dari pihak eksternal (*obtain* — membeli, menyewa, berlangganan API/cloud) maupun pembangunan internal (*build*) agar komponen layanan tersedia tepat waktu sesuai spesifikasi. Sementara itu, **Design and Transition** memastikan layanan baru atau yang diubah memenuhi ekspektasi pemangku kepentingan terkait kualitas, biaya, dan ketepatan waktu rilis (*time-to-market*).

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Menukar peran kedua aktivitas; pengadaan/pembangunan komponen sesuai spesifikasi adalah tanggung jawab **Obtain/Build**, sedangkan pemenuhan target kualitas, biaya, dan waktu rilis layanan dikawal **Design and Transition**.
- **Opsi C:** **Deliver and Support** berfokus pada penyampaian layanan operasional harian sesuai SLA bukan pengadaan komponen baru, sedangkan validasi kepuasan serta kebutuhan pemangku kepentingan terjadi di *Engage*.
- **Opsi D:** **Engage** berfungsi membangun pemahaman kebutuhan dan hubungan transparan dengan pemangku kepentingan bukan membangun konektor integrasi, dan dukungan operasional harian berada di *Deliver and Support*.
- **Opsi E:** **Plan** menyelaraskan visi dan arah perbaikan lintas empat dimensi bukan menjamin ketersediaan komponen teknis API, sedangkan verifikasi kualitas transisi sebelum operasional merupakan tugas *Design and Transition*.

**Poin Kunci Ujian:** *Obtain/Build* tidak hanya berarti membuat kode sendiri (*build*), tetapi juga memperoleh layanan atau komponen dari mitra/pihak ketiga (*obtain*).
MD,
        'source_ref' => 'ITIL 4 Service Value Chain — Obtain/Build vs Design & Transition',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Tim pengembang mikroservis BPS mengeluhkan fitur kecil perbaikan bug pada aplikasi pengolahan survei tertahan hingga 10 hari karena seluruh Normal Change wajib menunggu rapat mingguan Change Advisory Board (CAB) pusat. Manajer layanan menolak melonggarkan kontrol dengan mengubah semuanya menjadi Standard Change tanpa tinjauan risiko. Pendekatan Change Enablement ITIL 4 yang paling tepat untuk menyeimbangkan kecepatan rilis dan kendali risiko adalah...',
        'options' => [
            'A' => 'Mengklasifikasikan seluruh perbaikan bug mikroservis ke dalam Standard Change agar rilis harian otomatis berlanjut dengan verifikasi di akhir tahun',
            'B' => 'Mengklasifikasikan perbaikan bug mikroservis sebagai Emergency Change agar otorisasi dilakukan cepat oleh komite kecil ECAB sebelum produksi',
            'C' => 'Memusatkan otorisasi pada rapat CAB mingguan sembari memadatkan seluruh perbaikan bug menjadi satu paket rilis bulanan guna meminimalkan tinjauan',
            'D' => 'Mendelegasikan Change Authority berbasis tingkat risiko, misalnya via peer-review dan uji otomatis bagi perubahan berisiko rendah dan menengah',
            'E' => 'Memindahkan otorisasi Normal Change ke praktik Service Desk agar agen Tier 1 menyetujui jadwal rilis setelah memverifikasi kelengkapan tiket',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
ITIL 4 mengganti istilah *Change Management* menjadi **Change Enablement** untuk menekankan bahwa praktik ini memperlancar pengiriman nilai secara aman, bukan menjadi penghambat birokrasi. ITIL 4 secara eksplisit menganjurkan **desentralisasi/delegasi Change Authority** sesuai jenis dan tingkat risiko perubahan: perubahan berisiko tinggi tetap dinilai CAB, sedangkan *Normal Change* berisiko rendah-menengah dalam pipeline CI/CD dapat diotorisasi melalui *peer-review* dan gerbang pengujian otomatis (*automated testing gates*).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Mengubah perubahan kode bervariasi menjadi *Standard Change* sekaligus menunda verifikasi ke akhir tahun mengabaikan penilaian risiko per perubahan (*Change Model*) yang tetap diperlukan pada kode aplikasi baru.
- **Opsi B:** **Emergency Change** hanya diperuntukkan bagi kondisi kritis mendesak (seperti *Major Incident* atau tambalan celah *zero-day*); menggunakannya untuk bug rutin melelahkan ECAB dan melemahkan evaluasi keselamatan normal.
- **Opsi C:** Menumpuk perbaikan bug menjadi satu paket rilis bulanan tetap memperlambat pengiriman nilai ke bisnis dan memperbesar ukuran risiko *batch* saat rilis dibanding rilis inkremental dengan otorisasi terdelegasi.
- **Opsi E:** *Service Desk* berperan sebagai titik kontak tunggal pengguna untuk insiden dan permintaan layanan, bukan pemegang kompetensi teknis (*Change Authority*) untuk menilai risiko arsitektur kode mikroservis.

**Poin Kunci Ujian:** Dalam ITIL 4, *Change Authority* tidak harus selalu berupa rapat CAB terpusat; otorisasi harus didelegasikan proporsional terhadap dampak dan risiko perubahan.
MD,
        'source_ref' => 'ITIL 4 Change Enablement — Change Authority & CI/CD',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => "Selama satu minggu operasional TI BPS terjadi tiga aktivitas berikut:\n(1) Operator provinsi memesan VM pengujian lewat portal menggunakan template resmi berisiko rendah yang telah memiliki pra-otorisasi.\n(2) Tim DBA mengubah struktur indeks dan partisi tabel utama produksi berkapasitas 4 TB menjelang periode sensus.\n(3) Tim keamanan menambal celah RCE kritis pada firewall utama yang sedang dieksploitasi aktif.\nKombinasi tipe perubahan dan mekanisme otorisasi yang paling tepat menurut ITIL 4 adalah...",
        'options' => [
            'A' => '(1) Normal Change via CAB, (2) Standard Change otomatis, serta (3) Emergency Change melalui persetujuan ECAB',
            'B' => '(1) Standard Change via Service Request, (2) Normal Change via Change Authority, serta (3) Emergency Change via ECAB',
            'C' => '(1) Emergency Change via ECAB, (2) Service Request rutin, serta (3) Standard Change dengan pra-otorisasi tahunan',
            'D' => '(1) Standard Change via ECAB, (2) Release Management via PIR, serta (3) Normal Change menunggu jadwal rapat CAB bulanan',
            'E' => '(1) Service Request via CAB, (2) Standard Change pra-otorisasi, serta (3) Normal Change mendesak via persetujuan Tier 1',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
1. **Aktivitas (1)** adalah perubahan rutin, berisiko rendah, teruji, dan sudah memiliki pra-otorisasi (*pre-authorized*) sehingga masuk kategori **Standard Change** dan lazim dipicu melalui alur *Service Request Management* di portal layanan.
2. **Aktivitas (2)** menyentuh tabel utama produksi 4 TB menjelang sensus dengan risiko tinggi terhadap kinerja, sehingga merupakan **Normal Change** yang wajib menjalani penilaian dampak dan persetujuan **Change Authority / CAB**.
3. **Aktivitas (3)** mengatasi eksploitasi aktif kerentanan RCE kritis di firewall utama, sehingga harus dieksekusi segera sebagai **Emergency Change** melalui persetujuan cepat **ECAB**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Keliru menukar (1) sebagai *Normal Change* dan (2) sebagai *Standard Change*; mengubah struktur partisi tabel produksi 4 TB memiliki risiko tinggi dan bukan perubahan rutin pra-otorisasi.
- **Opsi C:** Salah menempatkan pemesanan VM terstandar sebagai *Emergency Change*, serta keliru menganggap tambalan eksploitasi RCE aktif sebagai *Standard Change* tanpa eskalasi darurat.
- **Opsi D:** *Standard Change* tidak memerlukan rapat *ECAB* karena sudah pra-otorisasi; perubahan tabel produksi 4 TB wajib melalui penilaian risiko *Normal Change* (bukan sekadar *PIR* pasca-rilis); dan eksploitasi RCE aktif tidak boleh menunggu jadwal CAB bulanan.
- **Opsi E:** *Service Request* terstandar tidak perlu melalui rapat CAB; perubahan struktur tabel produksi 4 TB berisiko tinggi sehingga bukan *Standard Change*; dan tambalan eksploitasi RCE aktif ditangani *Emergency Change* via ECAB bukan persetujuan Tier 1.

**Poin Kunci Ujian:** *Standard Change* berisiko rendah dan pra-otorisasi (sering dijalankan lewat *Service Request*); *Normal Change* dinilai *Change Authority*; *Emergency Change* diputus cepat via *ECAB*.
MD,
        'source_ref' => 'ITIL 4 Change Enablement & Service Request Integration',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Dalam pipeline CI/CD aplikasi survei BPS, tim teknis mengunggah paket kode modul ekspor baru ke klaster produksi pada Jumat pukul 23.00 WIB dalam kondisi menu tersembunyi melalui feature toggle (dark launch). Baru pada Senin pukul 08.00 WIB, setelah panduan pengguna terbit dan tim Helpdesk siap, fitur diaktifkan secara bertahap untuk pegawai di lima provinsi awal. Aktivitas Jumat malam dan Senin pagi tersebut secara berurutan dikendalikan oleh praktik...',
        'options' => [
            'A' => 'Release Management saat memindahkan kode ke produksi dan Change Enablement saat menyusun modul panduan pengguna',
            'B' => 'Service Configuration Management saat memindahkan kode ke produksi dan Service Validation saat mengaktifkan fitur',
            'C' => 'Release Management saat mengunggah kode ke produksi Jumat malam dan Deployment Management saat membuka akses fitur',
            'D' => 'Software Development Management saat memasang kode ke produksi dan Infrastructure Management saat membuka akses fitur',
            'E' => 'Deployment Management saat memindahkan kode ke produksi dan Release Management saat membuka akses fitur pengguna',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
ITIL 4 memisahkan secara tegas antara **Deployment Management** (Technical Management Practice) dan **Release Management** (Service Management Practice). Pemindahan paket kode ke klaster produksi Jumat malam tanpa membuka akses ke pengguna (*dark launch* di balik *feature toggle*) adalah **Deployment Management**. Pembukaan akses fitur pada Senin pagi setelah aspek nonteknis (panduan pengguna dan kesiapan Helpdesk) terpenuhi adalah **Release Management**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Pemasangan paket teknis ke lingkungan produksi adalah ranah *Deployment*, bukan *Release*, sedangkan pembukaan akses fitur serta koordinasi kesiapan layanan ke pengguna merupakan inti *Release Management*, bukan sekadar *Change Enablement*.
- **Opsi B:** *Service Configuration Management* mencatat status serta relasi CI di CMDB (sebagai pendukung), dan *Service Validation and Testing* memverifikasi *Utility/Warranty* sebelum rilis, bukan praktik penyediaan akses fitur kepada pengguna.
- **Opsi C:** Urutannya terbalik; secara teknis kode di-*deploy* terlebih dahulu ke lingkungan produksi (*Deployment Management*), baru kemudian fitur di-*release* agar resmi tersedia dipakai pengguna (*Release Management*).
- **Opsi D:** *Software Development and Management* berfokus pada perancangan/pengkodean perangkat lunak dan *Infrastructure and Platform Management* mengelola fondasi server/cloud, bukan praktik pemindahan rilis serta penyediaan fitur di hadapan pengguna.

**Poin Kunci Ujian:** **Deployment** memindahkan komponen teknis ke lingkungan target (*bisa tetap tersembunyi*), sedangkan **Release** membuat fitur/layanan tersedia untuk digunakan pelanggan.
MD,
        'source_ref' => 'ITIL 4 Release Management & Deployment Management',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'BPS hendak mengganti modul autentikasi portal layanan data nasional yang diakses 34 provinsi setiap hari. Jika tim langsung mengganti seluruh sistem secara serentak (Big Bang), kesalahan konfigurasi dapat melumpuhkan akses nasional tanpa cadangan cepat. Kombinasi teknik deployment dan strategi rilis mana yang paling efektif meminimalkan risiko dampak sekaligus memungkinkan pemulihan instan jika terjadi galat?',
        'options' => [
            'A' => 'Big Bang Cutover serentak disertai penonaktifan langsung instans autentikasi lama untuk menghemat sumber daya server',
            'B' => 'Cold Maintenance Deployment pada akhir pekan dengan menghentikan sementara akses portal selama jendela pemeliharaan',
            'C' => 'Blue-Green Deployment untuk pengalihan trafik instan dipadukan Canary Release bertahap ke kelompok pengguna terbatas',
            'D' => 'In-Place Rolling Upgrade pada satu klaster tunggal agar pembaruan biner langsung menimpa modul lama di seluruh server',
            'E' => 'Shadow Traffic Deployment untuk menduplikasi trafik secara pasif sembari mempertahankan seluruh pengguna pada versi lama',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
**Blue-Green Deployment** menjaga dua lingkungan produksi identik (*Blue* lama dan *Green* baru), sehingga bila terjadi kegagalan, router/load balancer dapat langsung mengembalikan trafik ke lingkungan stabil dalam hitungan detik (*instant rollback*). Memadukannya dengan **Canary Release** (membuka fitur lebih dulu ke porsi kecil pengguna atau satu provinsi percontohan) membatasi *blast radius* risiko sebelum rilis nasional.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Big Bang Cutover* disertai penonaktifan langsung instans lama menghilangkan opsi pengalihan balik instan (*instant rollback*) dan berdampak nasional jika autentikasi baru gagal.
- **Opsi B:** *Cold Maintenance Deployment* memaksa penghentian akses layanan nasional dan tetap membutuhkan proses *restore* atau instalasi ulang apabila versi baru gagal pasca-jendela pemeliharaan.
- **Opsi D:** *In-Place Rolling Upgrade* yang langsung menimpa biner modul lama menyulitkan pemulihan cepat jika sudah terjadi perubahan skema sesi/konfigurasi di tengah klaster.
- **Opsi E:** *Shadow Traffic Deployment* hanya menguji beban salinan lalu lintas secara pasif di latar belakang tanpa benar-benar merilis layanan autentikasi interaktif ke pengguna akhir.

**Poin Kunci Ujian:** **Blue-Green Deployment** menjamin *rollback* cepat di tingkat infrastruktur, sedangkan **Canary Release** membatasi jangkauan dampak awal ke segmen pengguna kecil.
MD,
        'source_ref' => 'ITIL 4 Deployment Management & Release Strategies',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Saat meninjau laporan tren log basis data bulanan dan buletin keamanan vendor, seorang analis Infrastruktur BPS menemukan bahwa versi pustaka driver koneksi saat ini berpotensi memicu kebocoran memori ketika beban melampaui 5.000 kueri per menit, padahal belum pernah ada tiket keluhan pengguna terkait hal itu. Ia segera membuka catatan untuk menginvestigasi penyebab dan merancang perubahan pencegahan. Dalam ITIL 4, aktivitas tersebut merupakan...',
        'options' => [
            'A' => 'Reactive Problem Management karena tim bertindak prospektif saat meninjau laporan tren insiden yang sudah tercatat',
            'B' => 'Proactive Problem Management karena akar potensi gangguan dianalisis sebelum satu pun insiden terjadi',
            'C' => 'Major Incident Management karena potensi kebocoran memori berdampak luas bagi stabilitas jaringan pusat data',
            'D' => 'Service Request Management karena pembaruan pustaka driver termasuk permintaan perubahan komponen terstandar',
            'E' => 'Monitoring and Event Management karena aktivitas utamanya melakukan peninjauan log bulanan serta buletin vendor',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Dalam ITIL 4 **Problem Management**, identifikasi masalah dibagi menjadi dua pendekatan: reaktif dan proaktif. **Proactive Problem Management** menyelidiki tren log, pola kesalahan tersembunyi, atau advisori kerentanan vendor untuk menemukan serta menangani akar potensi gangguan **sebelum** gangguan tersebut sempat memicu insiden bagi pengguna.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Reactive Problem Management* dipicu sebagai respons atas satu *Major Incident* atau pola beberapa insiden berulang yang telah terjadi, sedangkan pada skenario ini belum ada tiket keluhan atau insiden pengguna.
- **Opsi C:** *Major Incident Management* menangani gangguan nyata berdampak bisnis kritis yang sedang melumpuhkan layanan, bukan analisis preventif atas potensi risiko yang belum terjadi.
- **Opsi D:** *Service Request Management* melayani permintaan rutin terstandar dari pengguna (seperti akses atau pemasangan perangkat lunak standar), bukan investigasi potensi kebocoran memori pada komponen produksi.
- **Opsi E:** *Monitoring and Event Management* mengamati serta mengklasifikasikan *event* sistem secara kontinu (*Informational, Warning, Exception*), bukan membuka *Problem record* dan melakukan investigasi akar penyebab.

**Poin Kunci Ujian:** Jika investigasi akar penyebab dilakukan *setelah* insiden muncul = **Reactive Problem Management**; jika dipicu analisis log/advisori *sebelum* insiden terjadi = **Proactive Problem Management**.
MD,
        'source_ref' => 'ITIL 4 Problem Management — Proactive vs Reactive',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Tim Problem Management BPS berhasil menemukan akar penyebab error ekspor Excel pada portal survei, yaitu batas memori skrip PHP saat mengolah lebih dari 100.000 baris, dan telah menyusun workaround agar pengguna memecah unduhan per kabupaten. Namun perbaikan permanen dengan refaktor streaming baru bisa masuk anggaran kuartal depan karena biayanya tinggi sementara risiko operasional sudah terkendali. Bagaimana status pengelolaan kasus ini menurut ITIL 4?',
        'options' => [
            'A' => 'Catatan Problem ditutup dengan status Resolved karena workaround sudah tersedia untuk mengatasi gangguan harian pengguna',
            'B' => 'Akar masalah dipindahkan menjadi Service Request terbuka sambil menunggu pengadaan refaktor kode pada kuartal berikutnya',
            'C' => 'Workaround dijadikan Standard Change berulang dan status kasus dinaikkan menjadi Major Incident hingga perbaikan tuntas',
            'D' => 'Kasus dicatat sebagai Known Error beserta workaround di dalam KEDB dan dipantau melalui fase Error Control hingga diperbaiki',
            'E' => 'Catatan Problem ditutup sementara dan baru dibuka kembali sebagai Problem baru saat anggaran refaktor kuartal depan cair',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Dalam ITIL 4, ketika akar penyebab (*root cause*) suatu *Problem* sudah ditemukan tetapi solusi permanen belum diterapkan, status catatan tersebut menjadi **Known Error** yang disimpan bersama *workaround*-nya ke dalam **Known Error Database (KEDB)**. Selama menunggu keputusan atau anggaran perbaikan permanen, kasus dikelola dalam fase **Error Control** (evaluasi rutin biaya-manfaat-risiko perubahan permanen dan pemutakhiran *workaround*).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menemukan *workaround* belum berarti *Problem* selesai permanen (*Resolved*); sebelum perbaikan permanen diterapkan, kasus tetap berstatus *Known Error* agar tidak hilang dari pantauan *Error Control*.
- **Opsi B:** *Known Error* merupakan domain *Problem Management*, bukan *Service Request* pengguna, sehingga tidak dialihkan menjadi permintaan layanan standar.
- **Opsi C:** *Workaround* adalah langkah mitigasi operasional penanganan insiden, bukan *Standard Change* infrastruktur, dan *Problem* tidak diubah menjadi *Major Incident* saat layanan tetap berjalan terkendali.
- **Opsi E:** Menutup catatan *Problem* dan baru membuka ulang kuartal depan memutus riwayat *Known Error* di KEDB serta menyulitkan korelasi insiden berulang yang masih mungkin terjadi selama masa tunggu.

**Poin Kunci Ujian:** Problem dengan akar penyebab teridentifikasi namun belum diperbaiki permanen berstatus **Known Error** di **KEDB** dan dikelola dalam fase **Error Control**.
MD,
        'source_ref' => 'ITIL 4 Problem Management — Problem Control & Error Control',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Pada sistem pemantauan pusat data BPS, tugas batch sinkronisasi data tengah malam secara rutin menaikkan latensi CPU ke 82% selama 3 menit (event Warning), sedangkan pada pukul 10.15 WIB sebuah event Exception muncul akibat matinya proses daemon basis data utama yang memutuskan akses pengguna. Agar Service Desk tidak mengalami alert fatigue namun tetap merespons kegagalan nyata secara cepat, aturan Monitoring and Event Management yang tepat adalah...',
        'options' => [
            'A' => 'Menerapkan korelasi dan supresi event Warning berulang yang sesuai jadwal batch, serta memicu tiket Incident otomatis hanya pada Exception',
            'B' => 'Mengonversi seluruh event Informational dan Warning pada jam batch menjadi tiket Incident prioritas tinggi agar operator mengaudit setiap lonjakan',
            'C' => 'Mengubah ambang batas event Warning ke angka 99% di seluruh server sehingga hanya event Informational yang tersimpan pada sistem pemantauan harian',
            'D' => 'Menaikkan seluruh event Warning terjadwal menjadi Change Enablement otomatis agar orkestrator mereset klaster saat utilisasi menyentuh angka 82%',
            'E' => 'Mengategorikan matinya daemon basis data sebagai event Warning berkala yang ditunggu eskalasinya sampai laporan manual pengguna masuk ke Service Desk',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Inti praktik **Monitoring and Event Management** adalah menyaring (*filtering*) dan mengorelasikan ribuan peristiwa teknis menjadi aksi yang proporsional. Lonjakan CPU terjadwal saat *batch* malam berstatus *Warning* cukup dicatat atau disupresi selama dalam batas pola normal agar tidak menimbulkan kebisingan (*alert fatigue*), sedangkan matinya daemon produksi yang memutus layanan berstatus **Exception** sehingga wajib segera memicu tiket *Incident* otomatis atau skrip pemulihan.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Mengubah semua event *Informational* dan *Warning* rutin menjadi tiket Incident prioritas tinggi membanjiri Service Desk dengan alarm palsu (*alert fatigue*) sehingga insiden kritis berisiko tenggelam.
- **Opsi C:** Menaikkan ambang batas *Warning* hingga 99% menghilangkan peringatan dini kapasitas sebelum server benar-benar jenuh dan gagal melayani pengguna.
- **Opsi D:** Mereset klaster otomatis setiap utilisasi menyentuh 82% saat *batch* malam justru memutus pekerjaan sinkronisasi data normal serta menyalahi prosedur persetujuan *Change Enablement*.
- **Opsi E:** Matinya proses daemon basis data utama adalah kegagalan layanan nyata (**Exception**), bukan *Warning* berkala, sehingga menunggu laporan manual pengguna memperburuk *MTTD/MTRS* dan melanggar SLA.

**Poin Kunci Ujian:** *Informational* = catat untuk analisis; *Warning* = pantau/korelasi tren ambang batas; *Exception* = kegagalan nyata yang memicu *Incident* atau tindakan pemulihan segera.
MD,
        'source_ref' => 'ITIL 4 Monitoring and Event Management',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sebuah unit TI pemerintah ingin mengadopsi standar FitSM secara bertahap. Pimpinan meminta tim penjaminan mutu mencari dokumen FitSM yang secara khusus memuat: (1) persyaratan wajib bergaya auditable dengan kata kunci SHALL, (2) tujuan serta daftar aktivitas awal dan berkelanjutan untuk 14 proses, dan (3) rincian deskripsi peran seperti Service Owner dan Process Manager. Ketiga dokumen tersebut secara berurutan adalah...',
        'options' => [
            'A' => 'FitSM-0 (Overview & Vocabulary), FitSM-1 (Requirements), dan FitSM-2 (Activities)',
            'B' => 'FitSM-2 (Objectives & Activities), FitSM-3 (Role Model), dan FitSM-4 (Templates)',
            'C' => 'FitSM-1 (Requirements), FitSM-2 (Objectives/Activities), dan FitSM-3 (Role Model)',
            'D' => 'FitSM-1 (Requirements), FitSM-3 (Role Model), dan FitSM-4 (Templates & Guides)',
            'E' => 'FitSM-0 (Overview & Vocabulary), FitSM-3 (Role Model), dan FitSM-5 (Guides)',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Keluarga standar **FitSM** terstruktur secara modular:
- **FitSM-1 (Requirements):** memuat persyaratan wajib bergaya auditable (*SHALL* — terbagi atas *General Requirements* GR1–GR7 dan *Process-Specific Requirements* PR1–PR14).
- **FitSM-2 (Objectives and Activities):** menjelaskan tujuan (*objectives*), aktivitas awal (*initial setup*), serta aktivitas berkelanjutan (*ongoing*) dari ke-14 proses FitSM.
- **FitSM-3 (Role Model):** mendefinisikan daftar peran standar tata kelola SMS dan proses seperti *SMS Owner, SMS Manager, Service Owner, Process Owner, Process Manager,* dan *Case Owner*.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** **FitSM-0** hanya berisi gambaran umum dan kamus kosakata istilah (*Overview and Vocabulary*), bukan persyaratan wajib *SHALL* yang siap diaudit.
- **Opsi B:** Menempatkan **FitSM-2** pada posisi (1) keliru karena FitSM-2 berisi panduan aktivitas pencapaian, bukan daftar persyaratan wajib auditable; selain itu **FitSM-4** adalah kumpulan templat/contoh dokumen (seperti templat SLA/katalog), bukan definisi peran.
- **Opsi D:** Menempatkan **FitSM-3** sebagai panduan aktivitas 14 proses keliru, karena aktivitas proses dibahas pada *FitSM-2*, sedangkan *FitSM-4* berfokus pada templat dan daftar periksa.
- **Opsi E:** **FitSM-0** adalah kamus istilah dan **FitSM-5** adalah panduan implementasi pilihan (*Selected Implementation Guides*), sehingga tidak tepat untuk daftar persyaratan wajib maupun aktivitas 14 proses.

**Poin Kunci Ujian:** Hafalkan peta seri FitSM: **FitSM-0** (Kamus), **FitSM-1** (Persyaratan SHALL), **FitSM-2** (Tujuan & Aktivitas), **FitSM-3** (Model Peran), **FitSM-4** (Templat), **FitSM-5** (Panduan Implementasi).
MD,
        'source_ref' => 'FitSM Standard Family (FitSM-0 s.d. FitSM-5)',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Dalam tata kelola layanan TI berbasis FitSM-3 di BPS: Budi bertugas memastikan desain alur proses Problem Management tetap sesuai kebijakan dan mengevaluasi efektivitas KPI prosesnya; Sari mengatur jadwal investigasi, mengalokasikan analis, dan memantau kepatuhan prosedur harian proses Problem; sedangkan Rian ditugaskan mengawal satu kasus investigasi spesifik PRB-045 hingga selesai. Peran Budi, Sari, dan Rian dalam FitSM-3 secara berurutan adalah...',
        'options' => [
            'A' => 'Service Owner, SMS Manager, dan Case Owner',
            'B' => 'Process Manager, Process Owner, dan Service Owner',
            'C' => 'SMS Owner, Process Manager, dan Process Owner',
            'D' => 'Process Owner, Case Owner, dan SMS Manager',
            'E' => 'Process Owner, Process Manager, dan Case Owner',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
**FitSM-3 (Role Model)** membedakan peran di tingkat proses dan kasus secara tegas:
1. **Process Owner (Budi):** akuntabel atas desain proses secara menyeluruh, kecukupan dokumentasi, persetujuan perubahan rancangan proses, serta evaluasi efektivitas dan KPI proses (*end-to-end accountability*).
2. **Process Manager (Sari):** bertanggung jawab mengoordinasikan operasional proses sehari-hari, menjamin aktivitas berjalan sesuai prosedur, mengalokasikan petugas, dan melaporkan kinerja operasional kepada *Process Owner*.
3. **Case Owner (Rian):** bertanggung jawab menyelesaikan satu tiket/kasus spesifik tertentu (misalnya satu *Incident, Service Request, Problem,* atau *Change*) dari pembukaan hingga penutupan.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Service Owner* akuntabel atas keseluruhan suatu layanan TI tertentu (bukan satu proses lintas layanan), dan *SMS Manager* mengoordinasikan keseluruhan *Service Management System* (bukan operasi harian satu proses Problem saja).
- **Opsi B:** Posisi *Process Manager* dan *Process Owner* tertukar; *Process Owner* bersifat strategis atas rancangan/KPI proses, sedangkan *Process Manager* mengatur eksekusi operasional harian.
- **Opsi C:** *SMS Owner* adalah pimpinan puncak pemilik akuntabilitas keseluruhan SMS organisasi, bukan penanggung jawab desain satu proses Problem; selain itu Rian menangani satu kasus spesifik (*Case Owner*), bukan *Process Owner*.
- **Opsi D:** Posisi Sari dan Rian tidak tepat karena pengelola antrean operasional proses adalah *Process Manager*, bukan *Case Owner*, dan pengawal satu tiket PRB-045 bukan *SMS Manager*.

**Poin Kunci Ujian:** Dalam FitSM-3: **Process Owner** (desain & akuntabilitas proses) → **Process Manager** (koordinasi harian proses) → **Case Owner** (penanggung jawab satu kasus spesifik).
MD,
        'source_ref' => 'FitSM-3 Role Model — Process & Case Roles',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'FitSM merampingkan tata kelola ITSM menjadi hanya 14 proses inti agar mudah diterapkan instansi berkapasitas terbatas namun tetap kompatibel dengan ISO/IEC 20000-1. Manakah pasangan praktik yang dalam FitSM sengaja digabungkan ke dalam satu proses tunggal dibanding pemisahan di ITIL 4?',
        'options' => [
            'A' => 'Incident & Service Request Management, Release & Deployment Management, serta Service Availability & Continuity Management',
            'B' => 'Incident & Problem Management, Change & Configuration Management, serta Service Level & Service Reporting Management',
            'C' => 'Service Portfolio & Catalogue Management, Capacity & Availability Management, serta Supplier & Customer Relationship Management',
            'D' => 'Problem & Known Error Management, Service Design & Transition Management, serta Information Security & Risk Management',
            'E' => 'Service Level & Supplier Management, Configuration & IT Asset Management, serta Release & Change Enablement Management',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Untuk mempertahankan keringkasan menjadi **14 proses**, FitSM menggabungkan beberapa pasangan yang di ITIL 4 dipisah menjadi praktik tersendiri, yakni:
- **ISRM (*Incident & Service Request Management*)**: menggabungkan pemulihan gangguan dengan pemenuhan permintaan standar.
- **RDM (*Release & Deployment Management*)**: menyatukan perencanaan rilis dan eksekusi teknis *deployment*.
- **SACM (*Service Availability & Continuity Management*)**: menyatukan pengelolaan ketersediaan harian dan rencana pemulihan bencana/kontinuitas.
Sementara itu, *Problem (PM), Configuration (CONFM),* dan *Change (CHM)* tetap berdiri sebagai proses terpisah di FitSM.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Di FitSM, *Incident (ISRM)* dan *Problem (PM)* dipisahkan, *Change (CHM)* dan *Configuration (CONFM)* juga terpisah, serta *Service Level Management (SLM)* terpisah dari *Service Reporting Management (SRM)*.
- **Opsi C:** FitSM memang menampung katalog di dalam *Service Portfolio Management (SPM)*, tetapi *Capacity Management (CAPM)* dipisahkan dari *Availability (SACM)* dan *Supplier (SUPPM)* dipisahkan dari *Customer Relationship (CRM)*.
- **Opsi D:** *Known Error* adalah bagian *Problem Management (PM)* bukan proses gabungan terpisah, dan FitSM tidak memiliki proses bernama *Service Design & Transition* maupun gabungan *Information Security & Risk*.
- **Opsi E:** *Service Level (SLM)* terpisah dari *Supplier (SUPPM)*, FitSM tidak memisahkan *IT Asset Management* tersendiri, dan *Release (RDM)* dipisahkan dari *Change Management (CHM)*.

**Poin Kunci Ujian:** Tiga penggabungan khas 14 proses FitSM adalah **ISRM** (Incident + Request), **RDM** (Release + Deployment), dan **SACM** (Availability + Continuity).
MD,
        'source_ref' => 'FitSM-1 & FitSM-2 — The 14 FitSM Processes',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sebuah instansi mengontrak vendor cloud publik untuk mengoperasikan infrastruktur pusat data dan tim helpdesk eksternal untuk dukungan Tier 1, sementara instansi ingin meraih sertifikasi ISO/IEC 20000-1:2018. Saat audit Klausul 8.2.3 (Control of parties involved in the service lifecycle), prinsip apakah yang wajib dibuktikan oleh instansi tersebut?',
        'options' => [
            'A' => 'Akuntabilitas kepatuhan SMS berpindah ke pemasok eksternal selama kontrak mencantumkan klausul SLA serta kompensasi finansial',
            'B' => 'Proses operasional milik vendor eksternal dikeluarkan dari ruang lingkup audit SMS dan cukup ditinjau melalui laporan tahunan vendor',
            'C' => 'Sertifikat mutu ISO 9001 milik vendor otomatis memvalidasi kesesuaian proses ITSM dalam ruang lingkup layanan bersama instansi',
            'D' => 'Instansi tetap memegang akuntabilitas atas kesesuaian SMS serta wajib mendefinisikan, memantau, dan mengevaluasi kinerja pihak lain',
            'E' => 'Pihak ketiga hanya boleh menjalankan dukungan infrastruktur pasif dan menyerahkan seluruh eksekusi proses operasional ke staf internal',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
**Klausul 8.2.3 ISO/IEC 20000-1:2018** (*Control of parties involved in the service lifecycle*) menegaskan bahwa organisasi pemilik *Service Management System (SMS)* tidak boleh melepaskan akuntabilitas apabila sebagian proses atau komponen layanan dijalankan oleh pihak lain (pemasok eksternal, vendor cloud, atau tim internal di luar lingkup SMS). Organisasi tetap wajib mendefinisikan antarmuka proses, menetapkan persyaratan, serta memantau dan mengaudit kinerja pihak tersebut terhadap kesesuaian SMS.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Denda kontraktual komersial tidak menggugurkan akuntabilitas tata kelola dan kepatuhan SMS organisasi di hadapan standar ISO/IEC 20000-1 maupun pelanggan layanan publik.
- **Opsi B:** Mengeluarkan proses operasional kritikal yang dikelola vendor dari kendali organisasi dilarang karena mengaburkan batas tanggung jawab dan melemahkan integritas SMS.
- **Opsi C:** Sertifikat ISO 9001 milik vendor tidak otomatis membuktikan kesesuaian integrasi proses ITSM (antarmuka tiket, eskalasi, CMDB, dan target SLA) terhadap SMS organisasi.
- **Opsi E:** ISO/IEC 20000-1 mengakui keterlibatan *other parties* dalam eksekusi proses operasional seperti Service Desk atau pengelolaan infrastruktur, selama mereka dikendalikan, didefinisikan batas wewenangnya, dan dievaluasi kinerjanya.

**Poin Kunci Ujian:** Pada ISO/IEC 20000-1 Klausul 8.2.3, operasional boleh dialihdayakan ke pihak ketiga, tetapi **akuntabilitas SMS tidak dapat dialihdayakan (*cannot outsource accountability*)**.
MD,
        'source_ref' => 'ISO/IEC 20000-1:2018 Clause 8.2.3',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'ISO/IEC 20000-1:2018 disusun mengikuti kerangka High-Level Structure (HLS) berbasis siklus PDCA (Plan–Do–Check–Act). Apabila sebuah organisasi layanan TI sedang menjalankan aktivitas pemantauan metrik layanan, audit internal, tinjauan manajemen, serta menindaklanjuti ketidaksesuaian dengan tindakan korektif, pemetaan klausul yang tepat untuk fase Check dan Act adalah...',
        'options' => [
            'A' => 'Check berada pada Klausul 6 (Planning) dan Act berada pada Klausul 7 (Support of the SMS) dengan fokus kompetensi staf',
            'B' => 'Check berada pada Klausul 9 (Performance Evaluation) dan Act berada pada Klausul 10 (Improvement dan tindakan korektif)',
            'C' => 'Check berada pada Klausul 4 (Context of Organization) dan Act berada pada Klausul 5 (Leadership dan Komitmen Pimpinan)',
            'D' => 'Check berada pada Klausul 8 (Operation of the SMS) dan Act pada Klausul 6 (Planning termasuk tindakan korektif risiko)',
            'E' => 'Check berada pada Klausul 7 (Documented Information) dan Act berada pada Klausul 8.6 (Incident Resolution & Fulfilment)',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Dalam struktur Annex SL (HLS) pada **ISO/IEC 20000-1:2018**:
- **Plan:** Klausul 4 (*Context*), Klausul 5 (*Leadership*), Klausul 6 (*Planning*), serta dukungan di Klausul 7 (*Support*).
- **Do:** Klausul 8 (*Operation of the SMS*, mencakup portofolio, SLA, kapasitas, perubahan, insiden, problem, kontinuitas).
- **Check:** **Klausul 9 (*Performance Evaluation*)** yang mencakup pemantauan/pengukuran (9.1), audit internal (9.2), tinjauan manajemen (9.3), dan pelaporan layanan (9.4).
- **Act:** **Klausul 10 (*Improvement*)** yang mencakup penanganan ketidaksesuaian & tindakan korektif (10.1) serta perbaikan berkelanjutan (10.2).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Klausul 6 (*Planning*) dan Klausul 7 (*Support*) merupakan bagian persiapan fondasi (**Plan**), bukan tahap pemeriksaan kinerja maupun tindakan korektif pasca-evaluasi.
- **Opsi C:** Klausul 4 dan Klausul 5 menetapkan konteks, pemangku kepentingan, kepemimpinan, serta kebijakan SMS pada fase awal (**Plan**), bukan *Check* dan *Act*.
- **Opsi D:** Klausul 8 adalah eksekusi operasi layanan sehari-hari (**Do**), sedangkan penilaian risiko/peluang di Klausul 6 termasuk **Plan**.
- **Opsi E:** Klausul 7 mengatur sumber daya dan dokumen pendukung (**Plan**), sementara Klausul 8.6 merupakan proses operasional penanganan insiden/permintaan/masalah (**Do**).

**Poin Kunci Ujian:** Pemetaan PDCA ISO/IEC 20000-1:2018 HLS: **Plan** (Klausul 4–7) → **Do** (Klausul 8) → **Check** (Klausul 9) → **Act** (Klausul 10).
MD,
        'source_ref' => 'ISO/IEC 20000-1:2018 Structure & PDCA Cycle',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Dalam evaluasi berkala Sistem Manajemen Layanan TI berbasis ISO/IEC 20000-1:2018, manajer mutu harus membedakan tiga mekanisme tinjauan berikut agar tidak tumpang tindih saat audit eksternal: Klausul 9.2 (Internal Audit), Klausul 9.3 (Management Review), dan Klausul 8.3.3 (Service Level Management). Perbedaan fokus utama ketiganya yang paling tepat adalah...',
        'options' => [
            'A' => 'Klausul 9.2 menilai kinerja vendor harian, Klausul 9.3 menguji kecepatan respons server, dan 8.3.3 mengaudit kepatuhan keamanan informasi',
            'B' => 'Klausul 9.2 dipimpin oleh perwakilan pelanggan, Klausul 9.3 oleh koordinator Service Desk, dan 8.3.3 oleh auditor eksternal independen',
            'C' => 'Klausul 9.2 menilai kepatuhan objektif SMS, Klausul 9.3 meninjau kesesuaian strategis oleh pimpinan, dan 8.3.3 mengevaluasi target SLA',
            'D' => 'Klausul 9.2 menilai kepuasan pelanggan bulanan, Klausul 9.3 menyusun rencana kapasitas tahunan, dan 8.3.3 menguji kelayakan transisi rilis',
            'E' => 'Klausul 9.2 mengaudit konfigurasi CMDB, Klausul 9.3 menyetujui jadwal perubahan CAB, dan 8.3.3 memvalidasi kesiapan pemulihan bencana DRC',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
ISO/IEC 20000-1:2018 memisahkan tiga forum evaluasi berbeda:
- **Klausul 9.2 (Internal Audit):** pemeriksaan objektif dan independen secara terencana untuk memverifikasi apakah SMS memenuhi persyaratan internal organisasi serta klausul standar ISO/IEC 20000-1.
- **Klausul 9.3 (Management Review):** tinjauan oleh manajemen puncak (*top management*) guna memastikan SMS tetap sesuai (*suitable*), memadai (*adequate*), efektif, dan selaras dengan arah strategis organisasi (termasuk sumber daya dan peluang perbaikan).
- **Klausul 8.3.3 (Service Level Management):** pemantauan dan tinjauan pencapaian target SLA operasional secara berkala bersama pelanggan.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Pemantauan vendor berada pada Klausul 8.3.4 (*Supplier Management*), uji kecepatan server di *Capacity/Availability*, dan keamanan informasi berada pada Klausul 8.7.3.
- **Opsi B:** Audit internal (9.2) dilakukan oleh auditor internal independen bukan perwakilan pelanggan, *Management Review* (9.3) wajib dipimpin manajemen puncak bukan Service Desk, dan evaluasi SLA (8.3.3) dilakukan bersama pelanggan.
- **Opsi D:** Kepuasan pelanggan masuk Klausul 9.1/8.3.2, kapasitas masuk Klausul 8.4.3, dan kelayakan transisi rilis berada pada Klausul 8.5.2.
- **Opsi E:** CMDB masuk Klausul 8.2.6 (*Configuration Management*), persetujuan jadwal perubahan di 8.5.1 (*Change Management*), dan DRC masuk 8.7.2 (*Service Continuity Management*).

**Poin Kunci Ujian:** **9.2 Internal Audit** = verifikasi kesesuaian SMS independen; **9.3 Management Review** = evaluasi kecukupan strategis oleh pimpinan puncak; **8.3.3 SLM** = evaluasi kinerja SLA bersama pelanggan.
MD,
        'source_ref' => 'ISO/IEC 20000-1:2018 Clauses 8.3.3, 9.2 & 9.3',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sebelum mendaftarkan sertifikasi SMS untuk Pusat Layanan Statistik BPS, tim tata kelola perlu merujuk dokumen panduan resmi seri ISO/IEC 20000 yang khusus membahas definisi ruang lingkup dan batas penerapan (scope definition), sekaligus memetakan klausul operasional pada ISO/IEC 20000-1 yang mengatur pengelolaan Request for Change hingga Release and Deployment. Pasangan rujukan yang paling tepat adalah...',
        'options' => [
            'A' => 'ISO/IEC 20000-2 untuk definisi ruang lingkup dan Klausul 8.3 (Relationship and Agreement) untuk Change hingga Release',
            'B' => 'ISO/IEC 20000-1 untuk panduan penerapan umum dan Klausul 8.6 (Resolution and Fulfilment) untuk Change hingga Release',
            'C' => 'ISO/IEC 20000-10 untuk definisi ruang lingkup dan Klausul 8.4 (Supply and Demand) untuk Change hingga Release',
            'D' => 'ISO/IEC 20000-3 untuk persyaratan wajib sertifikasi dan Klausul 8.7 (Service Assurance) untuk Change hingga Release',
            'E' => 'ISO/IEC 20000-3 untuk panduan definisi ruang lingkup dan Klausul 8.5 (Service Design, Build and Transition) untuk Change',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Dalam seri standar **ISO/IEC 20000**:
- **ISO/IEC 20000-3** secara khusus memberikan pedoman penetapan batas ruang lingkup dan aplikabilitas (*Guidance on scope definition and applicability*) dari ISO/IEC 20000-1.
- Di dalam **ISO/IEC 20000-1:2018**, **Klausul 8.5 (*Service design, build and transition*)** secara terpadu menaungi tiga subklausul: **8.5.1 Change management**, **8.5.2 Service design and transition**, serta **8.5.3 Release and deployment management**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *ISO/IEC 20000-2* adalah panduan umum penerapan (*Guidance on the application of SMS*), bukan dokumen khusus penentuan ruang lingkup; *Klausul 8.3* membahas hubungan bisnis, SLM, dan pemasok.
- **Opsi B:** *ISO/IEC 20000-1* adalah standar persyaratan wajib (*Requirements*) untuk sertifikasi (bukan sekadar panduan umum), dan *Klausul 8.6* mencakup *Incident, Service Request,* serta *Problem Management*.
- **Opsi C:** *ISO/IEC 20000-10* berisi *Concepts and vocabulary* (istilah dan konsep), bukan pedoman ruang lingkup; *Klausul 8.4* mengatur penganggaran, permintaan (*demand*), dan kapasitas.
- **Opsi D:** *ISO/IEC 20000-3* tidak dapat disertifikasi karena hanya dokumen panduan (yang disertifikasi adalah *20000-1*), dan *Klausul 8.7* mencakup *Availability, Continuity,* dan *Information Security*.

**Poin Kunci Ujian:** Peta seri ISO 20000: **20000-1** (Persyaratan/Sertifikasi), **20000-2** (Panduan Penerapan), **20000-3** (Definisi Lingkup), **20000-10** (Kosakata); sedangkan Change–Design–Release berada di **Klausul 8.5**.
MD,
        'source_ref' => 'ISO/IEC 20000-1 Clause 8.5 & ISO/IEC 20000-3',
        'difficulty' => 'sulit',
    ],

    // ==================== SESSION 5 (16 soal) ====================
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah portal pengumpulan data sensus dijadwalkan beroperasi 24 jam/hari selama 30 hari (720 jam kalender), dengan jendela pemeliharaan terencana yang disepakati di luar Agreed Service Time (AST) sebesar 20 jam per bulan (AST efektif = 700 jam). Selama bulan berjalan, aktivitas pemeliharaan terencana memakan waktu aktual 25 jam dan terjadi dua gangguan tak terencana dengan total durasi 9 jam. Berapakah nilai Availability aktual yang dihitung terhadap kontrak SLA?',
        'options' => [
            'A' => '95,28%',
            'B' => '98,00%',
            'C' => '98,71%',
            'D' => '97,22%',
            'E' => '99,31%',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
1. **Agreed Service Time (AST):** `720 jam kalender - 20 jam jendela pemeliharaan disepakati = 700 jam`.
2. **Total Downtime Pelanggaran SLA:** kelebihan waktu pemeliharaan (*maintenance overrun*) sebesar `25 - 20 = 5 jam`, ditambah gangguan tak terencana `9 jam`, sehingga `Downtime = 5 + 9 = 14 jam`.
3. **Availability:** `((700 - 14) / 700) × 100% = (686 / 700) × 100% = 98,00%`.

**Mengapa Opsi Lain Salah:**
- **Opsi A (95,28%):** Berasal dari kesalahan menghitung seluruh durasi pemeliharaan aktual (`25 jam`) plus `9 jam` sebagai *downtime* terhadap `720 jam` (`(720 - 34) / 720 = 95,28%`), padahal 20 jam jendela pemeliharaan memang dikecualikan dari AST.
- **Opsi C (98,71%):** Berasal dari mengabaikan kelebihan waktu pemeliharaan `5 jam` sehingga hanya memasukkan gangguan tak terencana `9 jam` terhadap AST `700 jam` (`(700 - 9) / 700 = 98,71%`).
- **Opsi D (97,22%):** Berasal dari kesalahan menganggap jendela pemeliharaan disepakati `20 jam` sebagai *downtime* (`(720 - 20) / 720 = 97,22%`) dan mengabaikan insiden aktual.
- **Opsi E (99,31%):** Berasal dari hanya menghitung selisih kelebihan pemeliharaan `5 jam` terhadap total `720 jam` (`(720 - 5) / 720 = 99,31%`) serta melupakan gangguan tak terencana `9 jam`.

**Poin Kunci Ujian:** Pemeliharaan di dalam jendela terencana mengurangi **AST**, namun kelebihan waktu melampaui jendela (*overrun*) wajib dihitung penuh sebagai **Downtime** pelanggaran SLA.
MD,
        'source_ref' => 'ITSM Availability Management & SLA Calculations',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Arsitektur aplikasi portal diseminasi statistik BPS tersusun berantai (seri) dari tiga komponen logis:\n- Load Balancer tunggal dengan ketersediaan 99,00%\n- Klaster Web Server berisi 2 node paralel aktif (Active-Active) yang masing-masing memiliki ketersediaan 90,00% (layanan web tetap hidup selama minimal 1 node beroperasi)\n- Server Basis Data utama tunggal dengan ketersediaan 99,00%\nBerapakah ketersediaan (Availability) end-to-end keseluruhan sistem tersebut?",
        'options' => [
            'A' => '79,39%',
            'B' => '88,21%',
            'C' => '96,00%',
            'D' => '97,03%',
            'E' => '99,00%',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
1. **Ketersediaan Klaster Web Paralel (Active-Active):** sistem web gagal hanya jika kedua node gagal bersamaan. `A_web = 1 - (1 - 0,90) × (1 - 0,90) = 1 - (0,10 × 0,10) = 1 - 0,01 = 0,99` (`99,00%`).
2. **Ketersediaan Seri End-to-End:** ketiga lapisan harus tersedia secara bersamaan, sehingga dikalikan: `A_total = A_LB × A_web × A_DB = 0,99 × 0,99 × 0,99 = 0,970299 ≈ 97,03%`.

**Mengapa Opsi Lain Salah:**
- **Opsi A (79,39%):** Keliru memperlakukan kedua node paralel seolah rangkaian seri (`0,99 × 0,90 × 0,90 × 0,99 = 79,39%`), padahal mekanisme *Active-Active* justru menaikkan keandalan klaster.
- **Opsi B (88,21%):** Keliru hanya menghitung satu node web (`0,99 × 0,90 × 0,99 = 88,21%`) tanpa memperhitungkan manfaat redundansi paralel node kedua.
- **Opsi C (96,00%):** Keliru memakai rata-rata aritmetika komponen `(99% + 90% + 99%) / 3 = 96,00%`; ketersediaan sistem gabungan ditentukan oleh perkalian probabilitas, bukan rata-rata.
- **Opsi E (99,00%):** Keliru mengira ketersediaan rangkaian seri sama dengan komponen terlemah (`99,00%`), padahal kegagalan berantai beberapa komponen seri selalu menghasilkan ketersediaan total lebih rendah daripada komponen tunggal terlemah.

**Poin Kunci Ujian:** Rumus ketersediaan **Paralel** `= 1 - Π(1 - A_i)` (meningkatkan keandalan), sedangkan **Seri** `= Π(A_i)` (selalu lebih rendah dari tiap komponen penyusunnya).
MD,
        'source_ref' => 'ITIL 4 Availability Management — Component Failure Impact & Reliability',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Layanan API Satu Data Statistik ditetapkan beroperasi 24/7 sepanjang tahun non-kabisat (365 hari = 8.760 jam) dengan target SLA tahunan 99,95%. Hingga akhir Oktober, layanan telah mengakumulasi downtime tak terencana selama 3 jam 30 menit (210 menit). Berapakah sisa anggaran downtime (downtime budget) yang masih tersedia untuk dua bulan terakhir agar target SLA tahunan tidak terlampaui?',
        'options' => [
            'A' => '49,2 menit',
            'B' => '64,8 menit',
            'C' => '52,8 menit',
            'D' => '68,0 menit',
            'E' => '315,6 menit',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
1. **Total AST Tahun Non-Kabisat:** `8.760 jam × 60 menit/jam = 525.600 menit`.
2. **Anggaran Downtime SLA 99,95%:** batas ketidaktersediaan `100% - 99,95% = 0,05% = 0,0005`. Maka batas total downtime tahunan `= 0,0005 × 525.600 menit = 262,8 menit` (setara `4,38 jam` atau `4 jam 22 menit 48 detik`).
3. **Sisa Downtime Budget:** `262,8 menit - 210 menit = 52,8 menit`.

**Mengapa Opsi Lain Salah:**
- **Opsi A (49,2 menit):** Berasal dari kesalahan memakai basis tahun 360 hari (`360 × 24 × 60 = 518.400 menit`; `0,05% × 518.400 = 259,2`; `259,2 - 210 = 49,2 menit`), padahal soal menetapkan 365 hari (`8.760 jam`).
- **Opsi B (64,8 menit):** Berasal dari kesalahan mengonversi `3 jam 30 menit` sebagai `3,30 jam` (`3,30 × 60 = 198 menit`), sehingga `262,8 - 198 = 64,8 menit`.
- **Opsi D (68,0 menit):** Berasal dari kesalahan menafsirkan `4,38 jam` secara keliru sebagai `4 jam 38 menit` (`278 menit`), lalu menguranginya dengan `210 menit` menghasilkan `68,0 menit`.
- **Opsi E (315,6 menit):** Berasal dari memakai angka budget SLA `99,90%` (`0,10% × 525.600 = 525,6 menit`), lalu dikurangi `210 menit`, bukan target `99,95%`.

**Poin Kunci Ujian:** Hati-hati konversi desimal jam ke menit (`0,38 jam = 22,8 menit`, bukan 38 menit) dan gunakan total menit tahunan sesuai soal (`8.760 jam = 525.600 menit`).
MD,
        'source_ref' => 'ITSM Availability Management — SLA Downtime Budget',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Dalam rentang Agreed Service Time (AST) sebesar 500 jam pada suatu triwulan, layanan pengumpulan data lapangan mengalami 5 kali insiden gangguan layanan dengan akumulasi total waktu henti sejak kejadian hingga layanan pulih kembali sebesar 10 jam. Berdasarkan definisi metrik ketersediaan ITIL, berapakah nilai MTBF, MTRS, dan MTBSI layanan tersebut secara berurutan?',
        'options' => [
            'A' => 'MTBF 100 jam, MTRS 2 jam, dan MTBSI 98 jam',
            'B' => 'MTBF 98 jam, MTRS 10 jam, dan MTBSI 108 jam',
            'C' => 'MTBF 100 jam, MTRS 2 jam, dan MTBSI 102 jam',
            'D' => 'MTBF 98 jam, MTRS 0,5 jam, dan MTBSI 98,5 jam',
            'E' => 'MTBF 98 jam, MTRS 2 jam, dan MTBSI 100 jam',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
1. **Total Uptime:** `AST - Total Downtime = 500 - 10 = 490 jam`.
2. **MTBF (Mean Time Between Failures):** rata-rata waktu operasional aktif antar-kegagalan `= Total Uptime / Jumlah Insiden = 490 / 5 = 98 jam`.
3. **MTRS (Mean Time To Restore Service):** rata-rata durasi pemulihan per insiden `= Total Downtime / Jumlah Insiden = 10 / 5 = 2 jam`.
4. **MTBSI (Mean Time Between System Incidents):** rata-rata jeda dari awal satu insiden ke awal insiden berikutnya `= AST / Jumlah Insiden = MTBF + MTRS = 500 / 5 = 98 + 2 = 100 jam`.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menukar definisi antara **MTBF** (uptime murni antar-gangguan) dan **MTBSI** (total AST termasuk waktu henti dibagi jumlah kejadian).
- **Opsi B:** Menggunakan akumulasi total downtime `10 jam` sebagai **MTRS**, padahal MTRS merupakan nilai rata-rata (*Mean*) per kejadian (`10 / 5 = 2 jam`).
- **Opsi C:** Menghitung MTBF dari `AST / 5 = 100 jam` (yang seharusnya adalah MTBSI), lalu menambahkannya lagi dengan `MTRS 2 jam` menjadi `102 jam`.
- **Opsi D:** Membagi jumlah insiden dengan total jam downtime (`5 / 10 = 0,5 jam`) secara terbalik ketika menghitung MTRS.

**Poin Kunci Ujian:** Ingat persamaan baku ITIL: **MTBSI = MTBF + MTRS**, di mana pembilang **MTBF** adalah *Uptime* murni sedangkan pembilang **MTBSI** adalah keseluruhan *AST*.
MD,
        'source_ref' => 'ITIL Availability Management — MTBF, MTRS & MTBSI',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Catatan kronologi sebuah insiden kegagalan basis data produksi adalah sebagai berikut:\n- 09.00 WIB: proses basis data berhenti melayani permintaan.\n- 09.12 WIB: sistem monitoring memicu alarm ke Service Desk.\n- 09.25 WIB: DBA menerima eskalasi dan mulai memperbaiki tabel rusak.\n- 09.55 WIB: perbaikan teknis tabel oleh DBA selesai.\n- 10.10 WIB: verifikasi layanan tuntas dan pengguna kembali normal mengakses aplikasi.\nBerdasarkan garis waktu tersebut, nilai waktu perbaikan teknis (MTTR) dan waktu pemulihan layanan menyeluruh (MTRS) secara berturut-turut adalah...",
        'options' => [
            'A' => '30 menit dan 70 menit',
            'B' => '43 menit dan 58 menit',
            'C' => '70 menit dan 30 menit',
            'D' => '55 menit dan 70 menit',
            'E' => '30 menit dan 58 menit',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam ITIL, **MTTR (*Mean Time To Repair*)** mengukur durasi perbaikan teknis komponen sejak teknisi spesialis mulai menangani kerusakan hingga perbaikan teknis tuntas (`09.25` s.d. `09.55` = **30 menit**). Sebaliknya, **MTRS (*Mean Time To Restore Service*)** mengukur total durasi gangguan yang dirasakan bisnis sejak insiden benar-benar terjadi hingga layanan diverifikasi pulih penuh bagi pengguna (`09.00` s.d. `10.10` = **70 menit**, mencakup waktu deteksi 12 menit, triase/eskalasi 13 menit, perbaikan 30 menit, dan verifikasi 15 menit).

**Mengapa Opsi Lain Salah:**
- **Opsi B (43 menit dan 58 menit):** Memulai penghitungan dari waktu alarm muncul (`09.12` WIB), sehingga mengabaikan keterlambatan deteksi (*detection time* `09.00–09.12` = 12 menit) yang nyata dialami pengguna.
- **Opsi C (70 menit dan 30 menit):** Terbalik menempatkan durasi pemulihan layanan end-to-end (`MTRS`) sebagai `MTTR` dan durasi perbaikan teknis (`MTTR`) sebagai `MTRS`.
- **Opsi D (55 menit dan 70 menit):** Menghitung `MTTR` sejak layanan jatuh (`09.00` s.d. `09.55`), sehingga ikut mencampurkan waktu deteksi dan triase Service Desk ke dalam durasi perbaikan teknis komponen.
- **Opsi E (30 menit dan 58 menit):** Menghitung waktu perbaikan teknis `MTTR` secara benar (`30 menit`), tetapi keliru memulai perhitungan `MTRS` sejak alarm pemantauan berbunyi (`09.12–10.10` = `58 menit`) alih-alih saat gangguan dimulai (`09.00 WIB`).

**Poin Kunci Ujian:** **MTTR** = waktu perbaikan teknis komponen; **MTRS** = waktu total *end-to-end* dari saat layanan gagal (*incident start*) sampai layanan pulih normal di sisi pengguna (*service restored*).
MD,
        'source_ref' => 'ITIL Service Design — MTTR vs MTRS Lifecycle Breakdown',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Perhatikan kontrak layanan sistem pelaporan statistik nasional berikut:\n- SLA kepada unit bisnis: resolusi insiden Prioritas 1 maksimal 4 jam (240 menit), dengan penalti keterlambatan Rp2.000.000 per jam keterlambatan penuh di atas batas SLA.\n- OLA internal: Service Desk ke Infrastruktur maksimal 45 menit; Infrastruktur ke Aplikasi maksimal 60 menit.\n- Underpinning Contract (UC) Vendor Cloud: resolusi insiden kritis maksimal 180 menit.\nPada sebuah insiden P1 berantai, tiap pihak tepat menghabiskan batas maksimum kontraknya secara berurutan (45 + 60 + 180 menit) ditambah verifikasi akhir 15 menit. Analisis kesesuaian kontrak yang paling akurat adalah...",
        'options' => [
            'A' => 'SLA terpenuhi tanpa penalti karena seluruh tim internal maupun vendor cloud tidak ada yang melampaui batas OLA dan UC masing-masing',
            'B' => 'SLA terlampaui 45 menit tanpa denda karena batas keterlambatan satu jam penuh belum tercapai dan waktu verifikasi akhir tidak dihitung',
            'C' => 'SLA terlanggar 60 menit dengan denda Rp2.000.000 walau OLA dan UC terpenuhi akibat cacat desain rantai kontrak yang perlu diselaraskan',
            'D' => 'Vendor cloud wajib membayar penalti Rp2.000.000 kepada unit bisnis karena durasi UC 180 menit paling dominan dalam total pemulihan',
            'E' => 'SLA terlanggar 105 menit dengan denda Rp4.000.000 karena seluruh durasi OLA internal tidak boleh dijumlahkan dengan kontrak UC vendor',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Total waktu pemulihan berantai aktual `= 45 + 60 + 180 + 15 = 300 menit (5 jam)`. Karena batas maksimum **SLA** adalah `240 menit (4 jam)`, terjadi pelanggaran SLA sebesar `300 - 240 = 60 menit (1 jam penuh)` yang memicu penalti **Rp2.000.000**. Meskipun tidak ada satu pun OLA (`45` dan `60`) maupun UC (`180`) yang dilanggar secara individual, penjumlahan rantai kontraknya melebihi janji SLA—membuktikan adanya cacat perancangan struktur SLA–OLA–UC yang harus diselaraskan ulang (misalnya renegosiasi UC atau eskalasi paralel).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Pemenuhan masing-masing OLA dan UC tidak otomatis menjamin pemenuhan SLA apabila batas total waktunya secara seri melampaui target SLA pelanggan.
- **Opsi B:** Durasi verifikasi pemulihan layanan (`15 menit`) tetap merupakan bagian dari MTRS sebelum tiket ditutup sesuai SLA, sehingga total waktu tetap `300 menit` (lewat `60 menit`), bukan `45 menit`.
- **Opsi D:** Vendor cloud hanya terikat pada UC (`180 menit`) dan memenuhi kontraknya tepat waktu, sehingga tidak dapat dijatuhi penalti pelanggaran kontrak oleh penyedia layanan internal.
- **Opsi E:** Penjumlahan berantai `45 + 60 + 180 + 15 = 300 menit` menghasilkan selisih `60 menit` (1 jam), bukan `105 menit`, karena proses dalam skenario berlangsung sekuensial dan dihitung kumulatif terhadap jam SLA.

**Poin Kunci Ujian:** Rancangan **OLA + UC + jeda verifikasi** harus memiliki jumlah total lebih kecil atau setara dengan target **SLA**, jika tidak maka kegagalan SLA pasti terjadi secara sistemik.
MD,
        'source_ref' => 'ITIL Service Level Management — SLA/OLA/UC Cascade Alignment',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Pada pukul 10.00 WIB hari terakhir batas pengiriman data Survei Ekonomi Nasional (tersisa 4 jam), Service Desk menerima empat tiket bersamaan:\n(1) Printer lokal di ruang Kepala Bagian Umum macet saat mencetak surat tugas internal (masih tersedia printer ruang sebelah).\n(2) Gateway API pengumpulan data dari 514 BPS kabupaten/kota mengembalikan error 502 menyeluruh.\n(3) Satu node standby klaster basis data survei mati, node utama tetap melayani normal tetapi tanpa cadangan failover.\n(4) Permintaan pembuatan 12 akun enumerator baru untuk survei bulan depan.\nUrutan prioritas penanganan yang paling tepat dari tertinggi ke terendah adalah...",
        'options' => [
            'A' => '(2) -> (1) -> (3) -> (4)',
            'B' => '(2) -> (3) -> (4) -> (1)',
            'C' => '(3) -> (2) -> (1) -> (4)',
            'D' => '(2) -> (3) -> (1) -> (4)',
            'E' => '(2) -> (1) -> (4) -> (3)',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Menggunakan matriks **Impact × Urgency** serta pembedaan *Incident* vs *Service Request*:
- **(2) Prioritas 1 (Major Incident):** melumpuhkan pengiriman data nasional di 514 satker tepat 4 jam sebelum batas akhir (*Impact* Sangat Tinggi × *Urgency* Kritis).
- **(3) Prioritas 2 (High Risk Incident):** hilangnya redundansi *failover* pada klaster basis data kritis survei menghilangkan proteksi *Warranty*; jika node utama menyusul jatuh, dampak nasional tak terhindarkan (*Impact* Tinggi jika gagal × *Urgency* Menengah-Tinggi).
- **(1) Prioritas 3/4 (Low Incident):** merupakan insiden operasional hari ini namun hanya memengaruhi satu pengguna dan sudah memiliki *workaround* langsung berupa printer di ruang sebelah (*Impact* Rendah × *Urgency* Rendah).
- **(4) Service Request Terjadwal:** permintaan akun rutin untuk survei bulan depan tidak mengganggu operasi aktif saat ini (*Fulfilment* sesuai SLA standar).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Mendahulukan printer lokal satu pengguna (*VIP bias*) di atas hilangnya redundansi klaster basis data kritis menyalahi penilaian *Impact* risiko layanan.
- **Opsi B:** Mendahulukan *Service Request* pembuatan 12 akun untuk survei bulan depan di atas insiden operasional printer hari ini keliru menukar kategori *Request* terencana dan *Incident* aktif.
- **Opsi C:** Menempatkan hilangnya node cadangan (yang belum menghentikan layanan aktif) di atas kelumpuhan total API pengumpulan data 514 daerah berisiko menggagalkan tenggat survei nasional.
- **Opsi E:** Hanya memprioritaskan tiket dengan keluhan pengguna langsung `(1)` dan `(4)` sembari menaruh `(3)` di urutan terakhir mengabaikan ancaman *Single Point of Failure* pada klaster basis data survei.

**Poin Kunci Ujian:** Prioritas ditentukan objektif oleh **Impact × Urgency** (jumlah pengguna/proses kritis terdampak, ada tidaknya *workaround*, dan tenggat bisnis), bukan status jabatan pelapor.
MD,
        'source_ref' => 'ITIL 4 Incident Management — Impact x Urgency Prioritization',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Setelah menerapkan target bonus bagi agen Service Desk yang mencapai First Contact Resolution (FCR) minimal 85%, laporan bulanan mencatat FCR melesat dari 62% menjadi 90%. Namun pada saat bersamaan, total volume tiket harian naik 35%, tingkat pembukaan kembali tiket (Reopen Rate) melonjak dari 4% ke 28%, dan survei kepuasan pengguna merosot tajam. Diagnosis dan langkah korektif yang paling tepat adalah...',
        'options' => [
            'A' => 'Menurunkan target FCR menjadi 65% sembari memindahkan seluruh laporan pembukaan ulang tiket ke kategori Service Request terpisah',
            'B' => 'Terjadi efek metrik menyimpang akibat penutupan prematur; perlu diterapkan Net FCR berbasis jeda buka ulang dan audit kualitas resolusi',
            'C' => 'Mengalihkan seluruh tiket yang berpotensi dibuka kembali ke tim Problem Management sejak kontak awal agar tidak membebani FCR Tier 1',
            'D' => 'Mempertahankan skema bonus FCR 85% namun mewajibkan agen melampirkan artikel FAQ resmi sebelum menutup tiket penyelesaian pertama',
            'E' => 'Mengganti penilaian bonus dari FCR ke Mean Time to Acknowledge agar agen berfokus pada kecepatan respons awal penerimaan tiket',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Kenaikan FCR yang diikuti lonjakan *Reopen Rate* (`4% -> 28%`), volume tiket baru (`+35%`), dan anjloknya CSAT merupakan gejala klasik **Goodhart's Law / Perverse Incentive** dan **Watermelon Metric**: agen menutup tiket secara prematur atau menyuruh pengguna membuat tiket baru demi memburu bonus FCR. Solusi korektifnya adalah mengganti metrik mentah dengan **Net/Effective FCR** (tiket dihitung FCR hanya jika tidak dibuka ulang atau berulang dalam jendela waktu tertentu, misal 7 hari) dan menyeimbangkannya dengan **audit kualitas resolusi serta CSAT**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Memindahkan tiket yang dibuka ulang ke kategori *Service Request* hanya menyembunyikan gejala kerusakan layanan (*Watermelon SLA*) dan merusak integritas klasifikasi tiket.
- **Opsi C:** Mengalihkan tiket bermasalah sejak kontak awal ke *Problem Management* membebani tim investigasi akar masalah dengan pekerjaan operasional harian *Service Desk*.
- **Opsi D:** Mewajibkan lampiran FAQ saat penutupan tiket pertama belum mencegah penutupan prematur apabila insentif tunggal tetap bertumpu pada jumlah FCR mentah tanpa penalti *reopen*.
- **Opsi E:** Mengganti fokus ke *Mean Time to Acknowledge* (*MTTA*) hanya mengukur kecepatan menyapa pelapor, bukan ketuntasan pemulihan layanan yang diharapkan pengguna.

**Poin Kunci Ujian:** Metrik tunggal tanpa penyeimbang memicu manipulasi (*gaming the metric*); **FCR** harus selalu dipasangkan dengan **Reopen Rate** dan **CSAT**.
MD,
        'source_ref' => 'ITIL 4 Service Desk & Measurement and Reporting — FCR vs Reopen',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Pusat Layanan TI BPS menerima rata-rata 100 tiket per hari selama rilis aplikasi sensus baru. Seluruh tiket dapat ditangani awal oleh Tier 1 (kapasitas triase penuh), namun tingkat keberhasilan penyelesaian tuntas di Tier 1 (FCR) saat ini baru 65%, sehingga 35% sisanya harus dieskalasi ke tim spesialis Tier 2. Sementara itu, kapasitas maksimal penyelesaian Tier 2 hanya 25 tiket per hari. Jika kondisi konstan selama 5 hari kerja, berapakah akumulasi backlog tiket pada Tier 2 dan berapakah FCR minimum yang harus dicapai Tier 1 agar tidak ada penambahan backlog harian di Tier 2?',
        'options' => [
            'A' => '25 tiket backlog dan FCR minimal 80%',
            'B' => '50 tiket backlog dan FCR minimal 65%',
            'C' => '50 tiket backlog dan FCR minimal 75%',
            'D' => '75 tiket backlog dan FCR minimal 85%',
            'E' => '125 tiket backlog dan FCR minimal 70%',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
1. **Laju Masuk ke Tier 2:** `35% × 100 tiket/hari = 35 tiket/hari`.
2. **Penumpukan Harian Tier 2:** `35 tiket masuk - 25 kapasitas selesai = 10 tiket/hari`.
3. **Backlog Setelah 5 Hari Kerja:** `10 tiket/hari × 5 hari = 50 tiket`.
4. **Target FCR Minimum (Zero Backlog Growth):** agar antrean Tier 2 seimbang (`<= 25 tiket/hari`), tingkat eskalasi maksimal `25 / 100 = 25%`, sehingga **FCR minimum Tier 1** `= 100% - 25% = 75%` (misalnya melalui strategi *shift-left* menggunakan artikel KEDB/runbook).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menghitung backlog hanya 2,5 hari (`25 tiket`) serta memasang target FCR berlebih (`80%` menurunkan eskalasi menjadi 20 tiket, bukan batas minimum impas 25 tiket).
- **Opsi B:** Nilai backlog `50 tiket` benar, tetapi bertahan pada FCR `65%` justru mempertahankan eskalasi `35 tiket/hari` yang terus menambah `10 backlog/hari`.
- **Opsi D:** Menentukan backlog `75 tiket` (keliru memakai angka FCR atau salah selisih `15 × 5`) dan FCR `85%` tidak tepat sebagai titik keseimbangan minimum.
- **Opsi E:** Angka `125 tiket` berasal dari mengalikan kapasitas selesai Tier 2 (`25 × 5`), bukan selisih penumpukan antrean bersihnya (`10 × 5`).

**Poin Kunci Ujian:** Backlog bersih = `(Laju Masuk - Kapasitas Keluar) × Durasi`; peningkatan FCR melalui **shift-left** (KEDB/Self-Service) menurunkan beban eskalasi ke tim spesialis.
MD,
        'source_ref' => 'ITIL 4 Service Desk Capacity & Shift-Left Knowledge Strategy',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Server basis data pengolahan survei memiliki kapasitas maksimal 8.000 IOPS. Untuk mencegah penurunan kinerja drastis pada antrean disk (knee of the curve), kebijakan Capacity Management menetapkan batas aman utilisasi maksimal (safety headroom) sebesar 75% dari kapasitas total. Saat ini beban puncak tercatat 4.400 IOPS dan tumbuh secara linear sebesar 500 IOPS per kuartal. Pada kuartal ke berapa setelah kondisi saat ini batas aman 75% tersebut pertama kali terlampaui jika tidak dilakukan peningkatan kapasitas?',
        'options' => [
            'A' => 'Kuartal ke-4 (proyeksi beban 6.400 IOPS)',
            'B' => 'Kuartal ke-3 (proyeksi beban 5.900 IOPS)',
            'C' => 'Kuartal ke-5 (proyeksi beban 6.900 IOPS)',
            'D' => 'Kuartal ke-7 (proyeksi beban 7.900 IOPS)',
            'E' => 'Kuartal ke-8 (proyeksi beban 8.400 IOPS)',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
1. **Batas Aman Utilisasi (75% Headroom Threshold):** `75% × 8.000 IOPS = 6.000 IOPS`.
2. **Proyeksi Pertumbuhan Per Kuartal dari Baseline (4.400 IOPS):**
   - Kuartal ke-1: `4.400 + 500 = 4.900 IOPS` (aman)
   - Kuartal ke-2: `4.900 + 500 = 5.400 IOPS` (aman)
   - Kuartal ke-3: `5.400 + 500 = 5.900 IOPS` (masih di bawah `6.000 IOPS`)
   - **Kuartal ke-4:** `5.900 + 500 = 6.400 IOPS` (**pertama kali melampaui batas aman 6.000 IOPS**).

**Mengapa Opsi Lain Salah:**
- **Opsi B (Kuartal ke-3):** Pada kuartal ke-3 beban mencapai `5.900 IOPS` (`73,75%`), sehingga masih belum melampaui ambang kebijakan `75%` (`6.000 IOPS`).
- **Opsi C (Kuartal ke-5):** Jika menunggu hingga kuartal ke-5 (`6.900 IOPS` atau `86,25%`), server sudah melewati batas aman satu kuartal penuh dan berisiko mengalami degradasi latensi disk.
- **Opsi D (Kuartal ke-7):** `7.900 IOPS` hampir menyentuh kapasitas fisik absolut `8.000 IOPS` tanpa menyisakan *safety headroom* sama sekali.
- **Opsi E (Kuartal ke-8):** Berasal dari kesalahan membagi sisa ke kapasitas penuh 100% `(8.000 - 4.400) / 500 = 7,2 -> kuartal ke-8` (`8.400 IOPS`), mengabaikan batas aman 75% yang sudah dilanggar jauh sebelumnya.

**Poin Kunci Ujian:** Perencanaan kapasitas harus memicu pengadaan/upgrade sebelum melampaui **batas aman headroom** (sekitar 70–80%), bukan menunggu utilisasi menyentuh 100%.
MD,
        'source_ref' => 'ITIL 4 Capacity and Performance Management — Headroom & Thresholds',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Basis data transaksi survei menerapkan jadwal pencadangan berikut:\n- Full Backup: setiap hari pukul 00.00 WIB\n- Differential Backup: setiap 6 jam (06.00, 12.00, dan 18.00 WIB)\n- Transaction Log (WAL) Backup ke storage terpisah: setiap 15 menit (menit :00, :15, :30, :45)\nPada pukul 14.28 WIB, pengontrol RAID penyimpanan utama rusak permanen sebelum pengiriman log pukul 14.30 selesai. Jika seluruh arsip cadangan di storage terpisah utuh, hingga pukul berapa data dapat dipulihkan beserta durasi kehilangan data aktualnya?",
        'options' => [
            'A' => 'Pulih hingga 00.00 WIB dengan kehilangan data 14 jam 28 menit',
            'B' => 'Pulih hingga 12.00 WIB dengan kehilangan data 2 jam 28 menit',
            'C' => 'Pulih hingga 14.00 WIB dengan kehilangan data 28 menit terakhir',
            'D' => 'Pulih hingga 14.28 WIB dengan kondisi transaksi nol kehilangan data',
            'E' => 'Pulih hingga 14.15 WIB dengan kehilangan data 13 menit terakhir',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Rantai pemulihan (*point-in-time recovery*) memulihkan berurutan: **Full Backup 00.00 WIB** → **Differential Backup terakhir pukul 12.00 WIB** → seluruh **Transaction Log (WAL) Backup** setelahnya (`12.15, 12.30, ..., 14.15 WIB`). Karena pengiriman log jadwal `14.30 WIB` belum terjadi saat disk utama rusak pukul `14.28 WIB`, titik transaksi paling mutakhir yang tersimpan aman di *storage* terpisah adalah **14.15 WIB**, sehingga data hilang aktual adalah rentang `14.15–14.28` (**13 menit terakhir**, dalam batas desain RPO 15 menit).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Mengabaikan keberadaan *Differential Backup* (12.00) dan arsip log WAL tiap 15 menit sehingga mengasumsikan pemulihan hanya berhenti di *Full Backup* 00.00 WIB.
- **Opsi B:** Hanya memulihkan hingga *Differential Backup* terakhir pukul 12.00 WIB tanpa menerapkan arsip *Transaction Log (WAL)* yang sudah terkirim hingga 14.15 WIB.
- **Opsi C:** Keliru menganggap interval pengiriman log WAL dilakukan setiap satu jam sekali (`14.00 WIB`), padahal arsip log dikirim setiap 15 menit (`:00, :15, :30, :45`).
- **Opsi D:** Pencadangan log berkala setiap 15 menit bersifat *asynchronous* dengan RPO 15 menit, bukan *zero-data-loss synchronous mirroring* (`RPO = 0`), sehingga transaksi antara `14.15–14.28` di server rusak tidak dapat diselamatkan.

**Poin Kunci Ujian:** RPO berbasis *log shipping* ditentukan oleh titik pengiriman log sukses terakhir sebelum kerusakan terjadi, bukan saat *Full/Differential Backup* terakhir.
MD,
        'source_ref' => 'ITIL Service Continuity Management & Database RPO Mechanics',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Hasil simulasi pemulihan bencana (DRP drill) pada Warm Site sistem layanan statistik BPS menunjukkan rincian waktu:\n- Deteksi dan deklarasi bencana: 20 menit\n- Aktivasi jaringan dan booting VM cadangan: 25 menit\n- Pemulihan (restore) Full Backup 2 TB dari repositori: 95 menit\n- Replay file Differential dan log transaksi WAL: 20 menit\n- Uji fungsional dan verifikasi layanan: 15 menit\nTarget kontrak adalah RTO maksimal 120 menit dan RPO maksimal 15 menit. Evaluasi dan perbaikan paling tepat biaya-efektif adalah...",
        'options' => [
            'A' => 'Total waktu 155 menit terhitung memenuhi target karena waktu deteksi bencana 20 menit dicatat terpisah sebelum jam RTO berjalan',
            'B' => 'Total waktu 175 menit melampaui RTO 55 menit; langkah optimal ialah menurunkan frekuensi log WAL menjadi per jam untuk memangkas beban',
            'C' => 'Total waktu 140 menit melampaui RTO 20 menit; percepat waktu restore dengan memindahkan arsip Full Backup 2 TB ke jalur jaringan lokal',
            'D' => 'Total waktu 175 menit melampaui RTO 55 menit; ganti restore 2 TB manual dengan replikasi log kontinu ke standby DB yang sudah aktif',
            'E' => 'Total waktu 115 menit telah memenuhi RTO 120 menit karena hanya durasi restore 95 menit dan replay log 20 menit yang dihitung ke kontrak',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
1. **Total Waktu Pemulihan Aktual:** `20 + 25 + 95 + 20 + 15 = 175 menit`, sehingga **melampaui target RTO 120 menit sebesar 55 menit**.
2. **Identifikasi Bottleneck:** langkah terbesar adalah *restore Full Backup 2 TB dari nol* selama **95 menit**.
3. **Perbaikan Biaya-Efektif:** menggunakan **standby database pra-sinkron di DRC dengan replikasi/log shipping kontinu (<= 15 menit)** menghilangkan kebutuhan *restore* manual 2 TB (`95 menit` dipangkas menjadi promosi standby ~5–15 menit), sehingga total pemulihan turun di bawah 90 menit sekaligus menjaga RPO <= 15 menit tanpa biaya ekstrem klaster *Active-Active* penuh.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menjumlahkan secara keliru menjadi `155 menit` dengan membuang waktu deteksi `20 menit`; padahal RTO dihitung sejak gangguan/bencana terjadi hingga layanan siap digunakan kembali.
- **Opsi B:** Menurunkan frekuensi WAL menjadi per jam (`60 menit`) langsung melanggar target **RPO maksimal 15 menit** dan sama sekali tidak mengurangi durasi *restore Full Backup 2 TB*.
- **Opsi C:** Penjumlahan durasi salah (`140 menit` mengabaikan 35 menit deteksi/verifikasi), dan meletakkan arsip cadangan di lokasi lokal yang sama menghilangkan proteksi bencana situs utama terhadap DRC jarak jauh.
- **Opsi E:** Menghitung hanya `restore + replay = 115 menit` mengabaikan waktu deklarasi bencana, aktivasi VM, serta verifikasi aplikasi yang mutlak menjadi bagian dari *Recovery Time Objective*.

**Poin Kunci Ujian:** **RTO** dihitung utuh sejak bencana terjadi hingga sistem terverifikasi siap melayani bisnis; pemangkasan RTO paling signifikan datang dari mengurangi proses *restore* data masif melalui replikasi *standby*.
MD,
        'source_ref' => 'ITIL 4 Service Continuity Management — RTO/RPO DRP Drill Analysis',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Laporan bulanan Service Desk menampilkan kepatuhan SLA Resolusi sebesar 96%, namun audit internal menemukan puluhan tiket pengguna terbengkalai hingga 14 hari. Penelusuran log mengungkap agen sering mengalihkan status tiket ke Pending User untuk menghentikan (pause) timer SLA dengan meminta konfirmasi yang tidak relevan, lalu menutup paksa tiket dan menyuruh pelapor membuat tiket baru. Pelanggaran tata kelola dan pengendalian teknis yang tepat diterapkan adalah...',
        'options' => [
            'A' => 'Mengubah seluruh status Pending User agar tetap menghitung mundur timer SLA penuh meski keterlambatan murni berasal dari pihak pelapor',
            'B' => 'Terjadi manipulasi jeda timer SLA dan pemecahan tiket; perlu audit syarat status Pending, pantau Ticket Aging bruto, dan batasi penutupan',
            'C' => 'Terjadi ketidaksesuaian ambang target SLA resolusi sehingga tim cukup menggandakan durasi target SLA untuk kategori tiket lintas unit',
            'D' => 'Mekanisme pembukaan tiket lanjutan sudah memadai untuk akurasi FCR selama agen mempercepat jeda respons awal sebelum timer berjalan',
            'E' => 'Seluruh tiket yang melewati usia tiga hari pada status Pending perlu langsung dialihkan otomatis ke antrean Problem Management untuk audit',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Praktik memindahkan status ke *Pending User* tanpa alasan sah demi menghentikan jam SLA (*SLA Clock Pause Abuse*) serta menyuruh pengguna membuat tiket baru (*ticket splitting*) merupakan manipulasi pelaporan yang menghasilkan ilusi pencapaian SLA 96% (*Watermelon Effect*). Pengendalian teknis ITSM yang tepat mencakup: menetapkan validasi/audit ketat kapan *clock* boleh dijeda, memantau metrik **Ticket Aging** (usia kalender bruto termasuk waktu *Pending*), dan mensyaratkan konfirmasi pelapor (atau aturan kontak 3 kali terdokumentasi) sebelum penutupan tiket.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Membiarkan timer SLA terus berjalan saat keterlambatan memang murni disebabkan pengguna tidak memberi informasi prasyarat menciptakan ketimpangan metrik kinerja agen.
- **Opsi C:** Menggandakan durasi target SLA tidak menghilangkan penyimpangan perilaku manipulasi status *Pending* maupun kebiasaan memecah tiket (*ticket splitting*).
- **Opsi D:** Memaksa pelapor membuka tiket baru untuk insiden yang belum tuntas mendistorsi data tren insiden, memutus jejak audit, dan memperburuk kepuasan pengguna.
- **Opsi E:** Tiket gangguan layanan harian (*Incident*) yang tertunda tidak boleh langsung dialihkan ke *Problem Management* sebelum diidentifikasi adanya akar penyebab atau pola insiden berulang.

**Poin Kunci Ujian:** Awasi **Ticket Aging bruto**, audit log perubahan status **Pending**, dan larang *ticket splitting* agar pelaporan SLA mencerminkan pengalaman waktu tunggu nyata pengguna.
MD,
        'source_ref' => 'ITIL 4 Service Level Management & Service Desk Governance',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Layanan Single Sign-On (SSO) internal pegawai BPS memiliki jadwal Agreed Service Time (AST) sesuai jam layanan aktif sebesar 5 hari/minggu × 10 jam/hari selama 50 minggu efektif per tahun (AST = 2.500 jam/tahun), dengan target ketersediaan minimal 99,60% per tahun. Sepanjang kuartal I s.d. III tercatat total downtime di jam layanan sebesar 7 jam 30 menit, lalu pada kuartal IV terjadi gangguan tambahan 3 jam 15 menit. Bagaimanakah status kepatuhan SLA tahunan dan selisihnya?',
        'options' => [
            'A' => 'Memenuhi SLA dengan sisa downtime budget sebesar 15 menit (99,61%)',
            'B' => 'Melanggar SLA sebesar 15 menit dengan ketersediaan aktual 99,59%',
            'C' => 'Melanggar SLA sebesar 45 menit dengan ketersediaan aktual 99,57%',
            'D' => 'Memenuhi SLA karena basis jam tahunan wajib memakai 8.760 jam (99,88%)',
            'E' => 'Melanggar SLA sebesar 105 menit dengan ketersediaan aktual 99,53%',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
1. **AST Tahunan:** `2.500 jam = 150.000 menit`.
2. **Batas Maksimum Downtime SLA 99,60%:** `0,40% × 2.500 jam = 0,004 × 2.500 = 10 jam` (**600 menit**).
3. **Total Downtime Aktual:** `7 jam 30 menit (450 menit) + 3 jam 15 menit (195 menit) = 10 jam 45 menit` (**645 menit** atau `10,75 jam`).
4. **Status & Ketersediaan Aktual:** melanggar batas `600 menit` sebesar `645 - 600 = 45 menit`, dengan nilai Availability `((2.500 - 10,75) / 2.500) × 100% = (2.489,25 / 2.500) × 100% = 99,57%`.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Berasal dari kesalahan penjumlahan `7 jam 30 menit + 3 jam 15 menit` menjadi `9 jam 45 menit`, seolah masih tersisa 15 menit dari batas 10 jam.
- **Opsi B:** Berasal dari keliru menghitung batas 0,40% dari 2.500 jam sebagai `10,5 jam` (`630 menit`), sehingga selisihnya tampak hanya `15 menit`.
- **Opsi D:** Menggunakan pembagi `8.760 jam` (24/7 sepanjang tahun) melanggar definisi **Agreed Service Time (AST)** di dalam kontrak SLA yang secara khusus menetapkan `2.500 jam` jam kerja aktif.
- **Opsi E:** Berasal dari kesalahan penjumlahan waktu atau salah menghitung `99,60%` dengan batas `9 jam`, menghasilkan selisih `105 menit` (`1 jam 45 menit`).

**Poin Kunci Ujian:** Perhitungan SLA selalu memakai penyebut **Agreed Service Time (AST)** sesuai jam layanan yang disepakati di kontrak (bisa jam kerja, tidak selalu 24/7).
MD,
        'source_ref' => 'ITSM Availability Calculations — Custom Agreed Service Time',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Setiap pukul 09.00–11.00 WIB saat 1.200 petugas lapangan mengirim data survei serentak, aplikasi web melambat ekstrem hingga muncul galat 504 Gateway Timeout. Telemetri server saat puncak beban menunjukkan CPU server basis data hanya 28%, disk I/O 22%, dan bandwidth jaringan 18%, namun metrik active database connections pada aplikasi mentok di batas 100/100 disertai antrean thread HTTP yang penuh. Analisis akar masalah dan tindakan yang paling tepat adalah...',
        'options' => [
            'A' => 'Terjadi kejenuhan perangkat keras CPU basis data; perlu peningkatan jumlah core prosesor dan alokasi memori server basis data untuk beban puncak',
            'B' => 'Jalur bandwidth antar-lokasi tidak mencukupi lonjakan unggah aplikasi; perlu peningkatan kapasitas tautan jaringan serta penjadwalan ulang lalu lintas',
            'C' => 'Kapasitas buffer transaksi disk basis data terlampaui; perlu perluasan partisi penyimpanan log dan pengaktifan kompresi tabel sementara saat puncak',
            'D' => 'Antrean thread aplikasi disebabkan ukuran payload kueri terlalu besar; perlu pembatasan jumlah pengiriman serentak ke 100 petugas per sesi kerja',
            'E' => 'Terjadi saturasi konfigurasi connection pool aplikasi; perlu kalibrasi ukuran pool, optimasi durasi transaksi, serta uji beban secara terukur',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Data telemetri membuktikan tidak ada kejenuhan fisik pada CPU (`28%`), disk I/O (`22%`), maupun jaringan (`18%`). Titik sumbat (*bottleneck*) terletak pada konfigurasi **database connection pool** aplikasi yang mentok di `100/100`, membuat ribuan *request* HTTP mengantre hingga melewati batas waktu *gateway* (`504`). Dalam perspektif *Capacity & Performance Management* dan *Problem Management*, solusinya adalah mengkalibrasi batas `max_connections` serta ukuran *connection pool*, mempercepat pelepasan koneksi lewat optimasi kueri/transaksi pendek, lalu memvalidasinya lewat uji beban sebelum *Change*.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menambah *core* CPU atau memori server basis data tidak akan mengatasi antrean apabila pool aplikasi tetap dikunci di batas konfigurasi `100` koneksi dan utilisasi CPU masih `28%`.
- **Opsi B:** Utilisasi *bandwidth* jaringan hanya `18%`, sehingga menaikkan kapasitas tautan jaringan tidak menyentuh akar sumbatan di lapisan koneksi aplikasi.
- **Opsi C:** Disk I/O masih rendah (`22%`), dan mengaktifkan kompresi tabel sementara di jam puncak justru berpotensi menambah beban CPU tanpa membebaskan batas `100` koneksi pool.
- **Opsi D:** Membatasi unggah hanya 100 petugas per sesi akan menghambat pengumpulan data lapangan 1.200 petugas dan merusak aspek *Utility* layanan tanpa membenahi konfigurasi pool.

**Poin Kunci Ujian:** *Capacity Management* tidak sekadar menambah perangkat keras; korelasikan metrik sumber daya fisik (`CPU/IO/Net`) dengan batasan konfigurasi perangkat lunak (`connection pool/thread`) sebelum mengambil keputusan.
MD,
        'source_ref' => 'ITIL 4 Capacity & Performance Management — Bottleneck Diagnostics',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Portal layanan data statistik memiliki AST 500 jam/bulan dengan ketersediaan saat ini 99,00% dan estimasi kerugian dampak gangguan sebesar Rp10.000.000 per jam downtime. Tersedia dua opsi investasi peningkatan keandalan:\n- Paket X: meningkatkan Availability menjadi 99,90% dengan biaya operasional tambahan Rp25.000.000/bulan.\n- Paket Y: meningkatkan Availability menjadi 99,99% dengan biaya operasional tambahan Rp60.000.000/bulan.\nBerdasarkan prinsip cost-justifiable availability ITIL 4, keputusan manajerial terbaik adalah...",
        'options' => [
            'A' => 'Memilih Paket X karena total biaya risiko dan investasi turun menjadi Rp30 juta per bulan, sedangkan Paket Y naik ke Rp60,5 juta/bulan',
            'B' => 'Memilih Paket Y karena tingkat ketersediaan 99,99% menghasilkan penghematan risiko tertinggi yang menutupi biaya investasi tambahan',
            'C' => 'Mempertahankan kondisi baseline 99,00% karena tambahan biaya Paket X maupun Paket Y selalu lebih besar daripada penghematan downtime',
            'D' => 'Menggabungkan Paket X dan Paket Y sekaligus dalam topologi berjenjang agar waktu henti layanan ditekan mendekati nol jam per bulan',
            'E' => 'Memilih Paket Y karena memangkas kerugian gangguan menjadi Rp5 juta per bulan dengan total pengeluaran hanya Rp55 juta setiap bulan',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
1. **Kondisi Baseline (99,00%):** rata-rata downtime `= 1% × 500 jam = 5 jam/bulan` → kerugian dampak `= 5 × Rp10 juta = Rp50.000.000/bulan`.
2. **Paket X (99,90%):** downtime turun menjadi `0,1% × 500 jam = 0,5 jam/bulan` → kerugian dampak `= Rp5.000.000` + biaya paket `Rp25.000.000` = **Rp30.000.000/bulan** (**hemat bersih Rp20 juta/bulan** dibanding baseline).
3. **Paket Y (99,99%):** downtime menjadi `0,01% × 500 jam = 0,05 jam/bulan` → kerugian dampak `= Rp500.000` + biaya paket `Rp60.000.000` = **Rp60.500.000/bulan** (lebih mahal Rp10,5 juta dibanding tanpa peningkatan sama sekali).
Maka **Paket X** adalah pilihan optimal sesuai prinsip *cost-justifiable availability*.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Meski Paket Y menekan kerugian downtime dari `Rp50 juta` menjadi `Rp500 ribu` (hemat risiko `Rp49,5 juta`), penghematan tersebut lebih kecil daripada biaya operasional tambahannya sebesar `Rp60 juta/bulan`.
- **Opsi C:** Keliru menyimpulkan Paket X tidak hemat; faktanya total biaya bulanan turun signifikan dari `Rp50 juta` menjadi `Rp30 juta`.
- **Opsi D:** Menggabungkan kedua paket justru menumpuk biaya langganan (`Rp25 juta + Rp60 juta = Rp85 juta`) tanpa dasar efisiensi ekonomi.
- **Opsi E:** Menghitung keliru biaya kerugian dampak Paket Y menjadi `Rp5 juta` (angka tersebut milik Paket X `0,5 jam`) serta salah menjumlah biaya total `Rp55 juta` alih-alih `Rp60,5 juta`.

**Poin Kunci Ujian:** Prinsip **cost-justifiable** dalam *Availability* & *Capacity Management* memilih tingkat keandalan yang meminimalkan gabungan **biaya investasi kontrol + nilai dampak downtime**, bukan mengejar 99,99% secara membabi buta.
MD,
        'source_ref' => 'ITIL 4 Availability Management & Service Financial Management',
        'difficulty' => 'sulit',
    ],

    // ==================== SESSION 6 (16 soal) ====================
    [
        'session_pack' => 'session_6',
        'stem' => 'Dewan pengarah TI BPS mengevaluasi keselarasan proyek layanan statistik baru dengan kebijakan Satu Data Indonesia, menetapkan arahan standar interoperabilitas, dan memantau kepatuhan audit tanpa terlibat dalam aktivitas teknis pengkodean. Dalam arsitektur ITIL 4 Service Value System (SVS), peran Evaluate–Direct–Monitor tersebut dijalankan oleh komponen Governance yang bekerja berdampingan dengan empat komponen SVS lainnya, yaitu...',
        'options' => [
            'A' => 'Organizations & People, Information & Technology, Partners & Suppliers, serta Value Streams & Processes',
            'B' => 'Service Strategy, Service Design, Service Transition, serta Service Operation beserta proses pendukungnya',
            'C' => 'Plan, Engage, Design & Transition, Obtain/Build, serta Deliver & Support pada alur penciptaan nilai',
            'D' => 'Guiding Principles, Service Value Chain, Management Practices, serta Continual Improvement terpadu',
            'E' => 'Demand Management, Opportunity Assessment, Value Stream Mapping, serta Capability Maturity Model',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
**ITIL 4 Service Value System (SVS)** memiliki tepat **5 komponen utama** yang mengubah *Opportunity/Demand* menjadi *Value*: (1) **Governance** (*Evaluate, Direct, Monitor*), (2) **Guiding Principles** (7 prinsip panduan), (3) **Service Value Chain** (6 aktivitas operasional), (4) **Practices** (34 praktik manajemen), dan (5) **Continual Improvement** (didukung *Continual Improvement Model* & CIR).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Merupakan **Four Dimensions of Service Management** yang melingkupi dan menyeimbangkan perspektif seluruh layanan/SVS, bukan nama empat komponen internal penyusun struktur SVS.
- **Opsi B:** Merupakan empat fase utama pada siklus hidup layanan **ITIL v3** (sebelum dilengkapi *Continual Service Improvement*), bukan komponen arsitektur SVS ITIL 4.
- **Opsi C:** Merupakan contoh aktivitas di dalam **Service Value Chain (SVC)** saja, padahal SVC hanyalah satu dari lima komponen SVS.
- **Opsi E:** Merupakan konsep input SVS (*Demand/Opportunity*) dan metode analisis/kematangan proses, bukan empat komponen struktural yang membentuk SVS bersama *Governance*.

**Poin Kunci Ujian:** Jangan tertukar antara **5 Komponen SVS** (Governance, Guiding Principles, SVC, Practices, Continual Improvement), **6 Aktivitas SVC**, dan **4 Dimensi ITSM**.
MD,
        'source_ref' => 'ITIL 4 Foundation — Service Value System (SVS) Components',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Untuk mempercepat peluncuran portal pengaduan layanan data publik, tim pengembangan hanya membuat formulir web minimal dengan argumen menerapkan prinsip Keep it simple and practical. Namun demi mengejar kesederhanaan, tim memutus integrasi log keamanan SPBE, meniadakan sinkronisasi ke portal Service Desk daerah, serta mengabaikan alur eskalasi petugas. Akibatnya layanan gagal beroperasi terpadu. Keseimbangan prinsip panduan ITIL 4 yang gagal dijaga dan perbaikan tepatnya adalah...',
        'options' => [
            'A' => 'Mengutamakan Keep it simple and practical secara tunggal dengan memisahkan modul keamanan dan Service Desk ke rilis proyek tahunan berikutnya',
            'B' => 'Mengganti prinsip Keep it simple and practical dengan Optimize and automate agar validasi laporan langsung dijalankan skrip otomatis di portal',
            'C' => 'Menyeimbangkan Keep it simple and practical dengan Think and work holistically agar kesederhanaan tidak memutus integrasi sistem antar-unit',
            'D' => 'Menerapkan Start where you are dengan mempertahankan formulir mandiri terpisah sementara alur eskalasi SPBE ditangani secara manual via email',
            'E' => 'Menggunakan Focus on value untuk meluncurkan antarmuka pengguna terlebih dahulu sebelum merancang keterhubungan log keamanan dan SLA',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Ketujuh *Guiding Principles* ITIL 4 saling menyeimbangkan. Menerapkan **Keep it simple and practical** secara sempit dengan memangkas kebutuhan integrasi penting melanggar prinsip **Think and work holistically**, yang menuntut layanan dirancang secara utuh dari ujung ke ujung (*end-to-end*) melibatkan dimensi keamanan, dukungan daerah, serta eskalasi. Solusinya adalah memangkas langkah birokrasi tak bernilai guna sambil tetap mempertahankan keterpaduan ekosistem layanan antar-unit.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menunda integrasi keamanan SPBE dan dukungan Service Desk ke proyek tahun berikutnya tetap melanggar prinsip holistik karena merilis layanan yang terputus dari tata kelola operasionalnya.
- **Opsi B:** *Optimize and automate* menuntut proses disederhanakan dan dipadukan nilainya terlebih dahulu sebelum diotomasi; otomasi formulir terisolasi tetap tidak menyambungkan alur ke Service Desk daerah.
- **Opsi D:** *Start where you are* berarti mengevaluasi aset eksisting untuk dimanfaatkan secara bernilai, bukan membenarkan alur terpisah yang memaksa eskalasi manual via email.
- **Opsi E:** *Focus on value* mencakup *Utility* dan *Warranty* (termasuk keamanan dan SLA); meluncurkan antarmuka tanpa merancang integrasi keamanan serta dukungan mengabaikan *Warranty* layanan.

**Poin Kunci Ujian:** Prinsip **Keep it simple and practical** tidak boleh membuang komponen wajib lintas sistem yang dijaga oleh prinsip **Think and work holistically**.
MD,
        'source_ref' => 'ITIL 4 Guiding Principles — Holistic Balance',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Dalam proyek pembaruan sistem layanan TI nasional, pimpinan proyek menginstruksikan penghapusan seluruh modul portal tiket lama sejak minggu pertama dan melarang perilisan bertahap sebelum seluruh 25 fitur sistem baru rampung dibangun dalam siklus 18 bulan. Kebijakan perombakan total satu kali jadi tersebut secara langsung bertentangan dengan dua prinsip panduan ITIL 4, yaitu...',
        'options' => [
            'A' => 'Start where you are karena mengabaikan nilai aset eksisting, dan Progress iteratively with feedback karena menunda rilis bertahap',
            'B' => 'Keep it simple and practical karena membangun 25 fitur sekaligus, dan Focus on value karena mengganti modul eksisting secara bertahap',
            'C' => 'Optimize and automate karena belum mengotomasi portal lama, dan Think and work holistically karena merilis 25 fitur dalam satu paket',
            'D' => 'Collaborate and promote visibility karena menunda rilis bertahap, dan Optimize and automate karena mengganti arsitektur eksisting',
            'E' => 'Think and work holistically karena mengganti sistem eksisting, dan Keep it simple and practical karena memakai siklus proyek 18 bulan',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
1. Membuang sistem eksisting di minggu pertama tanpa mengukur mana proses/modul yang masih berfungsi efektif melanggar **Start where you are**.
2. Menahan seluruh rilis selama 18 bulan hingga 25 fitur selesai sekaligus (*Big Bang Waterfall*) tanpa iterasi uji coba kepada pengguna melanggar **Progress iteratively with feedback**, karena risiko kesalahan desain baru terdeteksi di akhir proyek.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Kebijakan dalam skenario justru melarang penggantian secara bertahap, dan tidak tepat mengaitkan rilis bertahap sebagai pelanggaran *Focus on value*.
- **Opsi C:** *Optimize and automate* menuntut proses dioptimalkan sebelum otomasi, bukan melarang perombakan total 18 bulan; akar persoalan penahanan rilis 25 fitur adalah penolakan iterasi umpan balik.
- **Opsi D:** Menunda rilis bertahap adalah pelanggaran **Progress iteratively with feedback**, bukan *Collaborate and promote visibility*, dan mengganti arsitektur eksisting tanpa asesmen melanggar **Start where you are**.
- **Opsi E:** Membuang sistem eksisting tanpa evaluasi bukan pelanggaran utama *Think and work holistically*, dan proyek 18 bulan paling tepat melanggar prinsip pengiriman nilai secara bertahap lewat umpan balik.

**Poin Kunci Ujian:** Menghapus sistem lama tanpa evaluasi melanggar **Start where you are**; menahan rilis hingga proyek raksasa selesai 100% melanggar **Progress iteratively with feedback**.
MD,
        'source_ref' => 'ITIL 4 Guiding Principles — Iterative Transformation',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Dalam taksonomi 34 praktik manajemen ITIL 4, praktik dikelompokkan ke dalam General Management Practices (14 praktik), Service Management Practices (17 praktik), dan Technical Management Practices (3 praktik). Manakah kelompok yang seluruh anggotanya termasuk dalam Technical Management Practices?',
        'options' => [
            'A' => 'Release Management, Infrastructure and Platform Management, serta Software Development and Management',
            'B' => 'Service Configuration Management, Deployment Management, serta Information Security Management',
            'C' => 'Service Design, Infrastructure and Platform Management, serta Service Validation and Testing',
            'D' => 'Architecture Management, Availability Management, serta Software Development and Management',
            'E' => 'Deployment Management, Infrastructure and Platform Management, serta Software Development and Management',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
ITIL 4 secara tepat menetapkan hanya **3 praktik** ke dalam kelompok **Technical Management Practices** (diadaptasi dari domain manajemen teknologi), yaitu: (1) **Deployment Management**, (2) **Infrastructure and Platform Management**, dan (3) **Software Development and Management**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** **Release Management** termasuk ke dalam 17 *Service Management Practices*, meskipun sering berkolaborasi erat dengan *Deployment Management*.
- **Opsi B:** **Service Configuration Management** masuk kelompok *Service Management Practices*, sedangkan **Information Security Management** masuk kelompok 14 *General Management Practices*.
- **Opsi C:** **Service Design** dan **Service Validation and Testing** keduanya adalah *Service Management Practices*, bukan *Technical Management Practices*.
- **Opsi D:** **Architecture Management** adalah *General Management Practice*, dan **Availability Management** adalah *Service Management Practice*.

**Poin Kunci Ujian:** Hafalkan ketiga **Technical Management Practices** ITIL 4: **Deployment Management**, **Infrastructure and Platform Management**, dan **Software Development and Management** (*Release* tetap masuk *Service Practice*).
MD,
        'source_ref' => 'ITIL 4 Foundation — The 34 Management Practices Taxonomy',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'BPS mengganti metode pencacahan kertas menjadi aplikasi survei digital di 514 kabupaten/kota. Tim Infrastruktur meninjau dampak teknis API, menjadwalkan rilis ke produksi, dan mengesahkan Request for Change. Di sisi lain, Tim SDM dan Transformasi merancang pendampingan psikologis petugas senior yang resisten terhadap gawai, pelatihan berjenjang, serta jejaring agen perubahan di daerah. Kedua peran tersebut dalam 34 praktik ITIL 4 secara berurutan merupakan...',
        'options' => [
            'A' => 'Change Enablement (Service Practice) dan Workforce and Talent Management (General Practice)',
            'B' => 'Change Enablement (Service Practice) dan Organizational Change Management (General Practice)',
            'C' => 'Deployment Management (Technical Practice) dan Relationship Management (General Practice)',
            'D' => 'Service Validation and Testing (Service Practice) dan Knowledge Management (General Practice)',
            'E' => 'Release Management (Service Practice) dan Organizational Change Management (General Practice)',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
ITIL 4 membedakan secara tegas antara perubahan teknis layanan dan perubahan aspek manusia/budaya organisasi:
1. **Change Enablement (*Service Management Practice*):** menilai risiko teknis/layanan, mengelola jadwal perubahan, dan mengesahkan *Request for Change* agar perubahan produk/layanan berhasil tanpa mengganggu operasi.
2. **Organizational Change Management / OCM (*General Management Practice*):** mengelola transisi sisi manusia dan organisasi—mengatasi resistensi pengguna, membina sponsor kepemimpinan, komunikasi budaya, serta pemberdayaan agen perubahan agar adopsi berlangsung permanen.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Change Enablement* tepat untuk peran pertama, tetapi *Workforce and Talent Management* berfokus pada rekrutmen, perencanaan kompetensi jangka panjang, dan jalur karier pegawai, bukan manajemen resistensi adopsi sistem spesifik.
- **Opsi C:** *Deployment Management* hanya memindahkan paket teknis ke target lingkungan, dan *Relationship Management* membina hubungan strategis dengan pemangku kepentingan di tingkat layanan, bukan program adopsi perubahan perilaku internal.
- **Opsi D:** *Service Validation and Testing* menguji kelayakan sistem sebelum rilis dan *Knowledge Management* mengelola dokumentasi/informasi pengetahuan, bukan pengesahan RFC maupun pendampingan resistensi psikologis transisi.
- **Opsi E:** *Organizational Change Management* tepat untuk peran kedua, tetapi pengesahan *Request for Change* beserta penilaian dampak perubahan adalah tanggung jawab **Change Enablement**, bukan *Release Management*.

**Poin Kunci Ujian:** **Change Enablement** mengendalikan perubahan komponen & risiko layanan TI; **Organizational Change Management (OCM)** mengelola adopsi manusia, komunikasi, dan resistensi budaya organisasi.
MD,
        'source_ref' => 'ITIL 4 Practices — Change Enablement vs Organizational Change Management',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Pada perancangan sistem diseminasi statistik baru, terdapat tiga peran spesialis berbeda: (1) arsitek instansi menetapkan prinsip teknologi jangka panjang dan standar blueprint integrasi API lintas kementerian; (2) analis menggali kebutuhan nyata pengguna statistik untuk mendefinisikan syarat Utility; (3) perancang layanan meramu spesifikasi menyeluruh yang menyeimbangkan Utility, Warranty, dan empat dimensi sebelum layanan dibangun. Ketiga praktik ITIL 4 tersebut secara berturut-turut adalah...',
        'options' => [
            'A' => 'Portfolio Management, Relationship Management, dan Release Management',
            'B' => 'Strategy Management, Service Level Management, dan Deployment Management',
            'C' => 'Architecture Management, Business Analysis, serta Service Design',
            'D' => 'Project Management, Knowledge Management, dan Capacity Management',
            'E' => 'Risk Management, Service Catalogue Management, dan Change Enablement',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
1. **Architecture Management (*General Practice*):** menyediakan pemahaman atas seluruh elemen pembentuk organisasi serta prinsip, standar, dan *blueprint* hubungan arsitektur bisnis, data, aplikasi, dan teknologi jangka panjang.
2. **Business Analysis (*Service Practice*):** menganalisis kebutuhan bisnis/pemangku kepentingan, merekomendasikan solusi bernilai, serta mendefinisikan persyaratan fungsional (**Utility**).
3. **Service Design (*Service Practice*):** merancang produk dan layanan yang sesuai tujuan (*Utility*) dan siap digunakan (*Warranty*) secara menyeluruh lintas empat dimensi sebelum masuk tahap pembangunan dan transisi.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Portfolio Management* menyeleksi investasi layanan yang tepat, *Relationship Management* mengelola kemitraan pemangku kepentingan, dan *Release Management* meluncurkan fitur ke pengguna.
- **Opsi B:** *Strategy Management* menetapkan arah sasaran tingkat korporat, *Service Level Management* menyepakati dan memantau target SLA, dan *Deployment Management* memindahkan komponen ke lingkungan target.
- **Opsi D:** *Project Management* mengendalikan jadwal dan anggaran proyek, *Knowledge Management* mengelola basis pengetahuan, dan *Capacity Management* memastikan kecukupan sumber daya kinerja.
- **Opsi E:** *Risk Management* mengidentifikasi serta menangani risiko, *Service Catalogue Management* menjaga daftar layanan aktif, dan *Change Enablement* menyetujui perubahan.

**Poin Kunci Ujian:** **Architecture Management** menyusun *blueprint* teknologi makro; **Business Analysis** menggali kebutuhan *Utility*; **Service Design** merancang layanan utuh (*Utility + Warranty + 4 Dimensions*).
MD,
        'source_ref' => 'ITIL 4 Practices — Architecture, Business Analysis & Service Design',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Sebuah instansi memindahkan seluruh sistem analitik datanya ke satu vendor cloud komersial dengan format API tertutup (proprietary) tanpa klausul portabilitas data dan tanpa melatih staf TI internal menguasai manajemen cloud. Tiga tahun kemudian, biaya berlangganan melonjak drastis sementara regulasi nasional mewajibkan penempatan data di Pusat Data Nasional (PDN). Kegagalan perencanaan awal tersebut mencerminkan ketimpangan Dimensi ITIL 4 dan pengabaian faktor eksternal PESTLE terutama pada aspek...',
        'options' => [
            'A' => 'Dimensi Partners & Suppliers serta Organizations & People, ditambah pengabaian faktor eksternal Legal dan Economic',
            'B' => 'Dimensi Information & Technology serta Value Streams & Processes, ditambah pengabaian faktor Social dan Environmental',
            'C' => 'Dimensi Information & Technology serta Partners & Suppliers, ditambah pengabaian faktor Technological dan Social',
            'D' => 'Dimensi Organizations & People serta Value Streams & Processes, ditambah pengabaian faktor Political dan Environmental',
            'E' => 'Dimensi Value Streams & Processes serta Information & Technology, ditambah pengabaian faktor Political dan Technological',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
- **Partners & Suppliers:** kegagalan merancang kontrak tanpa klausul *exit strategy* dan portabilitas data menyebabkan ketergantungan penuh pada satu pemasok (*vendor lock-in*).
- **Organizations & People:** kegagalan melatih kompetensi staf TI internal membuat organisasi kehilangan kendali tata kelola atas infrastruktur yang dialihdayakan.
- **Faktor Eksternal Legal & Economic (PESTLE):** pengabaian mandat regulasi kedaulatan data pemerintah ke PDN (**Legal**) serta risiko eskalasi biaya kontrak jangka panjang (**Economic**).

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Meski API tertutup terkait teknologi, faktor *Social* dan *Environmental* dalam PESTLE tidak menjadi pemicu utama kasus lonjakan biaya kontrak dan kewajiban regulasi PDN.
- **Opsi C:** Mengabaikan aspek kapabilitas SDM (*Organizations & People*) serta gagal menyoroti dampak hukum regulasi PDN (*Legal*) dan pembengkakan biaya berlangganan (*Economic*).
- **Opsi D:** *Value Streams & Processes* dan faktor *Environmental* tidak menyentuh akar masalah kontrak vendor (*Partners & Suppliers*) maupun tekanan biaya langganan cloud (*Economic*).
- **Opsi E:** Tidak mencakup ketimpangan tata kelola pemasok (*Partners & Suppliers*), kurangnya pelatihan pegawai (*Organizations & People*), serta implikasi hukum PDN dan biaya (*Legal* dan *Economic*).

**Poin Kunci Ujian:** Empat Dimensi ITIL 4 (*Organizations & People, Info & Tech, Partners & Suppliers, Value Streams & Processes*) selalu dipengaruhi enam faktor eksternal **PESTLE** (termasuk **Legal** untuk regulasi PDN dan **Economic** untuk eskalasi biaya).
MD,
        'source_ref' => 'ITIL 4 Four Dimensions & PESTLE in Cloud Outsourcing',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Dalam pengoperasian ekosistem layanan statistik nasional, instansi bermitra dengan tiga pemasok terpisah: Vendor A mengelola jaringan WAN, Vendor B menyediakan infrastruktur cloud, dan Vendor C memelihara aplikasi survei. Setiap terjadi perlambatan aplikasi, ketiga vendor saling melempar tanggung jawab karena masing-masing mengklaim metrik internalnya aman. Pendekatan tata kelola pemasok modern yang paling tepat untuk menyatukan koordinasi dan akuntabilitas lintas vendor adalah...',
        'options' => [
            'A' => 'Menggabungkan seluruh target metrik internal masing-masing vendor ke dalam satu dokumen SLA agregat dengan pengawasan terpisah per unit',
            'B' => 'Menunjuk Vendor C selaku pengembang aplikasi sebagai pengendali tunggal atas kontrak jaringan WAN dan infrastruktur cloud secara langsung',
            'C' => 'Membentuk tiga antrean Service Desk terpisah sesuai kategori jaringan, cloud, dan aplikasi agar tiap vendor langsung menerima laporan pengguna',
            'D' => 'Menerapkan model Service Integration and Management (SIAM) melalui Service Integrator guna menyelaraskan antarmuka dan SLA end-to-end',
            'E' => 'Menerapkan mekanisme penalti finansial identik pada masing-masing UC vendor dan menugaskan tiap pemasok mengelola insiden secara mandiri',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
**SIAM (*Service Integration and Management*)** adalah metodologi manajemen ITSM modern yang dirancang khusus untuk lingkungan *multi-supplier*. Model ini membentuk lapisan **Service Integrator** (dapat dijalankan tim internal atau pihak independen di bawah otoritas pelanggan) untuk mengoordinasikan seluruh pemasok layanan, menyeragamkan alur tiket/insiden lintas vendor, menyelaraskan *end-to-end SLA*, dan menghilangkan saling lempar tanggung jawab (*finger-pointing*).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menggabungkan metrik internal ke satu dokumen tanpa fungsi integrator operasional tetap menyisakan kekosongan koordinasi eskalasi saat gangguan melintasi batas antar-vendor.
- **Opsi B:** Menjadikan salah satu pemasok operasional (Vendor C) sebagai pengendali langsung atas vendor lain menimbulkan konflik kepentingan dan kendala akuntabilitas kontraktual dibanding *Service Integrator* independen/internal.
- **Opsi C:** Membagi *Service Desk* menjadi tiga antrean terpisah memecah fungsi **Single Point of Contact (SPOC)** dan memaksa pengguna mendiagnosis sendiri apakah gangguan berasal dari WAN, cloud, atau aplikasi.
- **Opsi E:** Menyamakan penalti finansial per UC sementara setiap vendor tetap bekerja dalam silo masing-masing tidak menyelesaikan masalah koordinasi diagnosis akar gangguan lintas sistem.

**Poin Kunci Ujian:** Pada ekosistem *multi-vendor*, **SIAM (Service Integration and Management)** berperan sebagai integrator tunggal untuk menyelaraskan tata kelola, antarmuka proses, dan SLA lintas pemasok.
MD,
        'source_ref' => 'ITIL 4 Supplier Management & SIAM Framework',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Seorang kepala bidang mengusulkan pengadaan proyek pembangunan aplikasi perkantoran dan kearsipan elektronik baru dari nol karena merasa aplikasi buatan sendiri lebih fleksibel, padahal pemerintah pusat sudah menetapkan Aplikasi Umum SPBE nasional untuk fungsi tersebut. Ditinjau dari keselarasan regulasi SPBE (Perpres No. 95 Tahun 2018 dan Perpres No. 132 Tahun 2022) serta prinsip ITIL 4 Value Streams & Processes, keputusan tata kelola yang paling tepat adalah...',
        'options' => [
            'A' => 'Menyetujui pembangunan aplikasi mandiri oleh unit teknis dengan syarat basis data pegawai disalin periodik ke server pusat setiap akhir bulan',
            'B' => 'Mengklasifikasikan pembangunan aplikasi kearsipan khusus unit tersebut sebagai Standard Change karena hanya melayani alur administrasi internal',
            'C' => 'Mengizinkan pengembangan aplikasi baru secara paralel selama dua tahun pertama sebagai lingkungan pembanding sebelum migrasi ke Aplikasi Umum SPBE',
            'D' => 'Meminta unit teknis mengadopsi sebagian modul antarmuka Aplikasi Umum SPBE namun tetap membangun basis data kepegawaian terpisah secara lokal',
            'E' => 'Mengarahkan pemanfaatan Aplikasi Umum SPBE secara berbagi pakai serta mengintegrasikan proses bisnisnya lewat Sistem Penghubung Layanan',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
**Perpres No. 95 Tahun 2018** dan **Perpres No. 132 Tahun 2022** tentang Arsitektur SPBE Nasional mewajibkan instansi pusat dan daerah menerapkan prinsip **keterpaduan dan berbagi pakai (sharing)**: apabila sudah tersedia **Aplikasi Umum SPBE** nasional (seperti kearsipan/perkantoran umum), instansi wajib memanfaatkannya alih-alih membangun aplikasi duplikat, serta menyambungkan aliran data lintas layanan melalui **Sistem Penghubung Layanan (SPL)**. Hal ini sejalan dengan dimensi *Value Streams & Processes* dan efisiensi *Portfolio Management* ITIL 4.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Pembangunan aplikasi mandiri dengan salinan data bulanan tetap menciptakan duplikasi aplikasi dan inkonsistensi data antar-unit yang dilarang dalam kebijakan SPBE.
- **Opsi B:** Pembangunan aplikasi baru bukan *Standard Change* (perubahan rutin pra-otorisasi berisiko rendah) dan tetap wajib melalui kendali Arsitektur SPBE serta *Portfolio Management*.
- **Opsi C:** Mengembangkan aplikasi paralel selama dua tahun menimbulkan pemborosan ganda atas biaya pembangunan, lisensi, dan pemeliharaan meski sudah ada Aplikasi Umum nasional.
- **Opsi D:** Memisahkan basis data kepegawaian lokal di luar ekosistem aplikasi umum merusak prinsip satu sumber kebenaran (*single source of truth*) dan keterpaduan Arsitektur Data SPBE.

**Poin Kunci Ujian:** Kebijakan **Aplikasi Umum SPBE** + **Sistem Penghubung Layanan** mencegah pemborosan belanja TI berulang serta menyatukan *Value Stream* layanan publik pemerintah.
MD,
        'source_ref' => 'Perpres No. 95/2018, Perpres No. 132/2022 & ITIL 4 Portfolio Management',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Dalam pengelolaan infrastruktur TI berskala nasional, pimpinan meminta pemisahan fungsi yang jelas antara laporan milik tim IT Asset Management (ITAM) dan basis data milik tim Service Configuration Management (CMDB/CMS). Pernyataan yang paling tepat membedakan cakupan utama keduanya adalah...',
        'options' => [
            'A' => 'ITAM memetakan dependensi logis antar-server untuk analisis insiden, sedangkan CMDB mencatat nilai penyusutan akuntansi serta pajak pengadaan',
            'B' => 'ITAM mengelola nilai finansial, kontrak, lisensi, dan siklus hidup aset, sedangkan CMDB memetakan atribut serta relasi dependensi antar-CI',
            'C' => 'ITAM melacak siklus lisensi serta garansi perangkat keras terpasang, sedangkan CMDB khusus mencatat riwayat penyelesaian tiket insiden pengguna',
            'D' => 'ITAM bertugas menyimpan artikel solusi workaround di KEDB, sedangkan CMDB mengelola negosiasi kontrak vendor dan target kepatuhan SLA',
            'E' => 'ITAM mencatat aset berwujud pada fase pengadaan dan penghapusan saja, sedangkan CMDB memantau kapasitas jaringan serta utilisasi CPU real-time',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
- **IT Asset Management (ITAM):** mengelola keseluruhan siklus hidup aset bernilai (dari perencanaan pengadaan, registrasi kepemilikan, nilai buku/penyusutan, kepatuhan kontrak dan audit lisensi perangkat lunak/SAM, hingga pemusnahan/*disposal*) untuk mengoptimalkan biaya dan kepatuhan hukum.
- **Service Configuration Management (CMDB/CMS):** menyediakan informasi akurat tentang konfigurasi layanan dan **Configuration Items (CI)** beserta **relasi ketergantungannya** (misalnya: Layanan Web → Aplikasi → Server DB → Switch) untuk mendukung analisis dampak perubahan, insiden, dan *problem*.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menukar secara terbalik fungsi inti CMDB (pemetaan dependensi teknis) dan ITAM (nilai finansial/akuntansi aset).
- **Opsi C:** Pelacakan riwayat tiket insiden pengguna merupakan fungsi alat *Service Desk / Incident Management*, sedangkan CMDB berfokus pada konfigurasi dan relasi dependensi antar-CI (meski bisa ditautkan ke tiket).
- **Opsi D:** Penyimpanan *workaround* di KEDB adalah tugas *Problem & Knowledge Management*, sedangkan negosiasi kontrak vendor dan SLA berada pada *Supplier & Service Level Management*.
- **Opsi E:** ITAM mengelola aset sepanjang keseluruhan siklus hidup (termasuk saat pemakaian aktif/alih fungsi, tidak hanya saat beli dan hapus), sementara pemantauan CPU/jaringan *real-time* adalah tugas *Monitoring & Capacity Management*.

**Poin Kunci Ujian:** **ITAM** = perspektif finansial, kontrak, lisensi, dan siklus kepemilikan aset; **CMDB/CMS** = perspektif teknis atribut dan relasi dependensi antar-CI penopang layanan.
MD,
        'source_ref' => 'ITIL 4 Practices — ITAM vs Service Configuration Management',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Tim tata kelola TI BPS membahas dua entitas berikut: (1) 300 unit kabel patch dan mouse cadangan yang masih tersegel di gudang perlengkapan belum dipasang di layanan mana pun; (2) dokumen kebijakan target SLA layanan portal statistik serta konfigurasi virtual layanan mikroservis tanpa nilai beli fisik tersendiri. Menurut prinsip ITIL 4 ITAM dan Service Configuration Management, perlakuan yang paling tepat atas kedua entitas tersebut adalah...',
        'options' => [
            'A' => 'Keduanya dicatat sebagai CI aktif di CMDB agar tim Change Enablement dapat menilai keterkaitan stok gudang dan kebijakan SLA saat rilis',
            'B' => 'Barang gudang dicatat pada CMDB sebagai komponen infrastruktur siap pakai, sedangkan kebijakan SLA dan layanan virtual dikelola di ITAM',
            'C' => 'Barang gudang dicatat pada Asset Register ITAM bukan sebagai CI di CMDB, sedangkan kebijakan SLA dan layanan virtual dapat dicatat sebagai CI',
            'D' => 'Barang gudang serta kebijakan SLA dicatat dalam Asset Register ITAM, sedangkan CMDB hanya menyimpan komponen perangkat keras produksi aktif',
            'E' => 'Barang gudang dicatat sebagai CI pasif di CMDB hingga garansi berakhir, sedangkan kebijakan SLA disimpan eksklusif pada Service Catalogue',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Dalam prinsip ITIL 4 berlaku kaidah **"Tidak semua Aset adalah CI, dan tidak semua CI adalah Aset"**:
- **300 kabel dan mouse tersegel di gudang** memiliki nilai kepemilikan inventaris finansial sehingga dicatat pada **Asset Register (ITAM)** untuk kontrol stok/pengadaan, namun **belum menjadi Configuration Item (CI)** di CMDB karena tidak memengaruhi penyampaian layanan aktif (kecuali jika sudah dipasang di infrastruktur kritis yang dipantau relasinya).
- **Dokumen kebijakan SLA dan konfigurasi virtual mikroservis** mungkin tidak memiliki wujud aset fisik berharga beli tersendiri, tetapi perubahan terhadap keduanya dapat memengaruhi penyampaian layanan sehingga layak dicatat sebagai **CI di CMDB** untuk dikendalikan lewat *Change Enablement*.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Memasukkan ribuan komponen stok kecil pasif di gudang ke CMDB justru membanjiri CMDB dengan data berisik (*noise*) yang mahal dirawat dan tidak relevan terhadap analisis dampak layanan.
- **Opsi B:** Terbalik antara cakupan ITAM dan CMDB; stok barang di gudang belum terpasang dikelola sebagai inventaris aset di ITAM, sedangkan dokumen SLA dan layanan virtual dikelola konfigurasi serta versinya sebagai CI.
- **Opsi D:** Membatasi CMDB hanya untuk perangkat keras produksi aktif mengabaikan CI logis/non-fisik penting seperti perangkat lunak, konfigurasi virtual mikroservis, dan dokumen kebijakan SLA.
- **Opsi E:** Barang gudang belum layak menjadi CI (apalagi hanya berbasis masa garansi), sedangkan dokumen kebijakan SLA yang dikendalikan versinya tetap perlu menjadi CI di CMDB selain ditautkan ke layanan pada *Service Catalogue*.

**Poin Kunci Ujian:** Stok gudang belum terpasang masuk **ITAM (Asset)** bukan CMDB; komponen non-fisik krusial seperti dokumen SLA dan layanan virtual dapat menjadi **CI** di CMDB tanpa harus bernilai aset fisik.
MD,
        'source_ref' => 'ITIL 4 Service Configuration Management — CI vs Asset Scope',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Tim peningkatan berkelanjutan (Continual Improvement) menilai laporan kinerja layanan hanya dari "jumlah tiket ditutup per bulan" dan "persentase server hidup". Akibatnya metrik operasional tampak tinggi (Output), namun petugas survei daerah tetap sering gagal mengirim data tepat waktu menjelang tenggat bulanan. Untuk membangun sistem pengukuran seimbang sesuai praktik Measurement and Reporting ITIL 4, perancangan pasangan CSF, Leading KPI, dan Outcome metric yang paling tepat adalah...',
        'options' => [
            'A' => 'Menetapkan jumlah tiket ditutup per bulan sebagai Outcome utama serta kecepatan respons awal agen sebagai Leading KPI sebelum tenggat',
            'B' => 'Menggunakan survei kepuasan tahunan sebagai Leading KPI keterlibatan pengguna serta jumlah server hidup sebagai Outcome kepatuhan SLA',
            'C' => 'Menetapkan jumlah rapat koordinasi sebagai Leading KPI pencegahan gangguan serta jumlah unduhan panduan sebagai Outcome pencapaian CSF',
            'D' => 'Menetapkan CSF ketepatan waktu pengiriman data survei, Leading KPI tren galat API pra-tenggat, serta Outcome unggah sukses pertama kali',
            'E' => 'Mengukur utilisasi memori server saat jam sibuk sebagai Outcome utama dan jumlah pembaruan patch mingguan sebagai Leading KPI keberhasilan',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Dalam *Measurement and Reporting* dan *Continual Improvement* ITIL 4, metrik harus disusun berjenjang dari tujuan strategis hingga sinyal peringatan dini:
- **CSF (*Critical Success Factor*):** prasyarat agar layanan berhasil memberi nilai (*"ketepatan pengiriman data survei"*).
- **Leading Indicator / KPI:** sinyal prediktif yang bisa ditindak sebelum kegagalan besar terjadi (*"tren galat API atau latensi pra-tenggat pengumpulan"*).
- **Outcome Metric:** hasil nyata yang dirasakan pengguna/bisnis, bukan sekadar *output* teknis (*"keberhasilan unggah data petugas pada percobaan pertama"*).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Jumlah tiket ditutup hanyalah **Output** aktivitas internal yang tidak membuktikan keberhasilan pengiriman data petugas di lapangan.
- **Opsi B:** Survei kepuasan tahunan bersifat **Lagging** (diukur jauh setelah kejadian, bukan peringatan dini), sedangkan jumlah server hidup adalah metrik ketersediaan komponen teknis (*Output/Technology*), bukan *Outcome* bisnis.
- **Opsi C:** Jumlah rapat koordinasi tidak secara prediktif mengukur potensi kegagalan pengiriman data menjelang tenggat, dan jumlah unduhan panduan bukan ukuran keberhasilan transaksi pengiriman data.
- **Opsi E:** Utilisasi memori server merupakan metrik komponen infrastruktur teknis (*Technology metric*), bukan *Outcome* bisnis yang dirasakan petugas survei daerah.

**Poin Kunci Ujian:** Bedakan **Output** (aktivitas internal seperti jumlah tiket tutup) vs **Outcome** (keberhasilan bisnis pengguna), serta padukan **Leading KPI** (prediktif dini) dengan **Lagging KPI** untuk mendukung **CSF**.
MD,
        'source_ref' => 'ITIL 4 Measurement and Reporting — CSF, KPI, Leading & Outcome Metrics',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => "Dalam Continual Improvement Register (CIR) kuartal ini terdapat empat usulan perbaikan, namun kapasitas tim hanya cukup menjalankan dua inisiatif:\n(1) Otomatisasi reset kata sandi SSO self-service (usaha rendah, memangkas 30% beban tiket Tier 1).\n(2) Penggantian ikon dan palet warna dasbor internal admin (usaha rendah, dampak layanan minimal).\n(3) Optimasi kueri ekspor publikasi yang sering memicu Major Incident saat rilis data bulanan (usaha sedang, dampak dan mitigasi risiko sangat tinggi).\n(4) Desain ulang total antarmuka intranet berita pegawai (usaha sangat besar, dampak operasional rendah).\nBerdasarkan prioritas nilai vs usaha (Value vs Effort), dua inisiatif yang paling tepat didahulukan adalah...",
        'options' => [
            'A' => 'Inisiatif (1) sebagai quick win bernilai operasional tinggi dan inisiatif (3) sebagai perbaikan strategis berisiko kritis',
            'B' => 'Inisiatif (1) karena berdampak cepat dan inisiatif (2) agar dua perbaikan berbiaya usaha rendah tuntas kuartal ini',
            'C' => 'Inisiatif (3) guna mitigasi risiko rilis dan inisiatif (4) karena pembaruan intranet bernilai visibilitas jangka panjang',
            'D' => 'Inisiatif (2) karena implementasinya ringkas dan inisiatif (4) karena proyek besar membutuhkan alokasi prioritas awal',
            'E' => 'Inisiatif (1) karena volume tiketnya tinggi dan inisiatif (4) demi penyegaran menyeluruh portal komunikasi internal',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam pengelolaan **Continual Improvement Register (CIR)** berbasis matriks *Value/Impact vs Effort/Cost*:
- **Inisiatif (1)** adalah *Quick Win* ideal: usaha kecil namun segera membebaskan 30% kapasitas beban rutin Service Desk.
- **Inisiatif (3)** adalah *Strategic/High-Impact Improvement*: usaha moderat namun langsung mencegah *Major Incident* berulang saat momen krusial rilis data bulanan.
Sementara itu, (2) dan (4) memiliki nilai dampak operasional rendah sehingga harus ditempatkan di prioritas terbawah.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Meskipun (1) dan (2) sama-sama berbiaya usaha rendah, menuntaskan (2) yang berdampak minimal sambil membiarkan *Major Incident* pada (3) terus berulang melanggar prioritas nilai risiko.
- **Opsi C:** Inisiatif (4) membutuhkan usaha sangat besar dengan dampak operasional rendah sehingga menyita kapasitas tim yang seharusnya dapat mengeksekusi *quick win* (1).
- **Opsi D:** Memilih kombinasi dampak operasional rendah `(2)` dan `(4)` meninggalkan kedua inisiatif bernilai bisnis dan mitigasi risiko tertinggi `(1)` dan `(3)`.
- **Opsi E:** Memilih `(4)` ketimbang `(3)` menukar perbaikan pencegah *Major Incident* rilis bulanan dengan proyek berbiaya usaha besar yang dampak operasionalnya rendah.

**Poin Kunci Ujian:** Prioritasi **CIR** mengombinasikan **Quick Wins** (*High Value, Low Effort*) dengan inisiatif **Strategic/Risk Reduction** (*High Value, Moderate Effort*), bukan sekadar memilih yang paling mudah atau paling estetis.
MD,
        'source_ref' => 'ITIL 4 Continual Improvement Register — Prioritization Matrix',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Setelah menerapkan otomasi klasifikasi tiket Service Desk (tahap Take Action pada Continual Improvement Model), manajer proyek langsung menutup inisiatif dan menyatakan proyek sukses hanya karena perangkat lunak otomasi sudah aktif berjalan di produksi tanpa memeriksa penurunan MTTR maupun menyusun mekanisme pengawalan berkelanjutan. Dua langkah terakhir pada ITIL 4 Continual Improvement Model yang terlewatkan adalah...',
        'options' => [
            'A' => 'What is the vision? (keselarasan visi awal) dan Where are we now? (asesmen kondisi baseline)',
            'B' => 'Where do we want to be? (target terukur) dan How do we get there? (perencanaan rencana aksi)',
            'C' => 'Evaluate and Direct (tata kelola pimpinan) dan Obtain/Build (perakitan komponen perangkat)',
            'D' => 'Problem Identification (analisis penyebab) dan Error Control (pembaruan catatan pada KEDB)',
            'E' => 'Did we get there? (verifikasi capaian) dan How do we keep the momentum going? (pelembagaan)',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Tujuh langkah lengkap *ITIL 4 Continual Improvement Model*: (1) *What is the vision?*, (2) *Where are we now?*, (3) *Where do we want to be?*, (4) *How do we get there?*, (5) *Take action*, lalu dua langkah penentu pasca-eksekusi yang terlewat pada kasus ini:
- **(6) Did we get there?:** mengevaluasi bukti metrik aktual pasca-perubahan (*MTTR, akurasi triase, CSAT*) terhadap target pada langkah 3, bukan sekadar menganggap instalasi teknis sebagai keberhasilan.
- **(7) How do we keep the momentum going?:** menginstitusionalisasi praktik baru, memperbarui SOP, dan menyebarluaskan keberhasilan agar tidak kembali ke kebiasaan lama.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Merupakan langkah 1 dan langkah 2 (tahap awal sebelum inisiatif dijalankan), bukan tahap verifikasi dan pelembagaan setelah *Take action* (langkah 5).
- **Opsi B:** Merupakan langkah 3 dan langkah 4 (penetapan target serta penyusunan rencana eksekusi) yang mendahului *Take action*.
- **Opsi C:** *Evaluate and Direct* adalah bagian siklus *Governance* SVS, sedangkan *Obtain/Build* adalah aktivitas *Service Value Chain*, bukan nama langkah dalam *Continual Improvement Model*.
- **Opsi D:** Merupakan fase kerja di dalam praktik *Problem Management*, bukan dua langkah penutup *Continual Improvement Model*.

**Poin Kunci Ujian:** Selesainya instalasi pada tahap *Take Action* belum berarti perbaikan sukses—wajib diikuti **Did we get there?** (validasi metrik outcome) dan **How do we keep the momentum going?** (pelembagaan budaya).
MD,
        'source_ref' => 'ITIL 4 Continual Improvement Model — Steps 6 & 7',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Menjelang pelaksanaan Sensus Nasional, BPS menjalankan empat agenda pengujian terkoordinasi: (1) simulasi pengalihan beban pusat data utama ke Disaster Recovery Center akibat skenario putusnya pasokan listrik nasional; (2) audit penghapusan Single Point of Failure pada rute jaringan inti demi target uptime 99,95%; (3) stress testing untuk memastikan klaster mampu melayani 50.000 petugas mengunggah bersamaan; (4) uji penetrasi dan verifikasi enkripsi data responden sesuai standar BSSN. Keempat aktivitas tersebut secara berurutan termasuk domain praktik...',
        'options' => [
            'A' => 'Availability Management, Service Continuity, Release Management, dan Configuration Management',
            'B' => 'Service Continuity, Availability, Capacity and Performance, dan Information Security Management',
            'C' => 'Incident Management, Problem Management, Capacity and Performance, dan Organizational Change',
            'D' => 'Service Continuity Management, Change Enablement, Deployment Management, dan Supplier Management',
            'E' => 'Service Validation, Capacity and Performance, IT Asset Management, dan Architecture Management',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
1. **Simulasi failover pusat data ke DRC akibat bencana listrik nasional:** **Service Continuity Management (ITSCM)** (memastikan pemulihan bencana memenuhi RTO/RPO).
2. **Audit penghapusan Single Point of Failure demi target uptime 99,95%:** **Availability Management** (memastikan keandalan komponen dan arsitektur agar target ketersediaan harian tercapai).
3. **Stress testing 50.000 petugas mengunggah bersamaan:** **Capacity and Performance Management** (memastikan sumber daya memenuhi kebutuhan beban kerja puncak).
4. **Uji penetrasi & verifikasi enkripsi standar BSSN:** **Information Security Management** (melindungi kerahasiaan, integritas, dan ketersediaan informasi sesuai regulasi keamanan SPBE).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menukar posisi (1) dan (2) secara terbalik serta salah menempatkan *stress testing* ke *Release Management* dan uji penetrasi ke *Configuration Management*.
- **Opsi C:** Uji kesiapan failover DRC bukan *Incident Management* (gangguan tak terencana), audit SPOF bukan *Problem Management*, dan uji penetrasi keamanan BSSN bukan *Organizational Change*.
- **Opsi D:** Audit SPOF untuk 99,95% adalah praktik *Availability*, uji beban 50.000 pengguna adalah *Capacity & Performance* (bukan *Deployment*), dan uji enkripsi/penetrasi adalah *Information Security* (bukan *Supplier*).
- **Opsi E:** Meski *Service Validation & Testing* memvalidasi kelayakan pra-rilis secara umum, aktivitas (1) secara spesifik merupakan domain *Service Continuity (DRC)*, (2) *Availability (SPOF/uptime)*, dan (4) *Information Security (pentest/enkripsi)*, bukan ITAM maupun *Architecture Management*.

**Poin Kunci Ujian:** Empat pilar *Warranty* layanan TI pra-rilis skala nasional ditopang secara berpasangan oleh **Service Continuity** (bencana/DRC), **Availability** (uptime/SPOF), **Capacity & Performance** (skalabilitas beban), dan **Information Security** (enkripsi/pentest).
MD,
        'source_ref' => 'ITIL 4 Service Assurance Practices & BSSN SPBE Security',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Hasil audit tata kelola layanan TI instansi menemukan tiga ketidaksesuaian bersamaan: (i) informasi pemilik layanan (Service Owner) dan target SLA layanan publik pada portal layanan sudah usang; (ii) tim pengembang mengubah skema API pertukaran data antar-instansi di produksi tanpa analisis dampak dependensi maupun pembaruan relasi komponen; (iii) gangguan berulang serupa hanya ditutup dengan restart server tanpa pelacakan akar penyebab maupun pencatatan usulan perbaikan. Paket tindakan korektif terpadu yang paling komprehensif adalah...',
        'options' => [
            'A' => 'Memutakhirkan IT Asset Register & Financial Plan (8.2.5/8.4.1), menegakkan Deployment & Release (8.5.3), serta menjalankan Event & Capacity (8.4.3)',
            'B' => 'Memperbarui Business Relationship & Demand Plan (8.3.2/8.4.2), menjalankan Service Validation (8.5.2), serta mengaktifkan Request & Continuity (8.6.2)',
            'C' => 'Memutakhirkan Service Catalogue & SLM (Klausul 8.2.4/8.3.3), menegakkan Change & CMDB (8.5.1/8.2.6), serta menjalankan Problem & CIR (8.6.3/10.2)',
            'D' => 'Menyelaraskan Supplier Contract & Security Policy (8.3.4/8.7.3), memakai Standard Change untuk rilis API (8.5.1), serta mengarsip di Service Desk',
            'E' => 'Mengaktifkan Internal Audit & Management Review (9.2/9.3), memindahkan seluruh API ke Availability Plan (8.7.1), serta mengarsipkan tiket di Incident Log',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Ketiga temuan audit langsung terpetakan secara presisi lintas praktik ITIL 4 dan klausul **ISO/IEC 20000-1:2018**:
- **Temuan (i)** (*katalog layanan publik dan target SLA usang*) ditutup oleh **Service Catalogue Management (8.2.4)** dan **Service Level Management (8.3.3)**.
- **Temuan (ii)** (*perubahan skema API tanpa analisis dampak dan pembaruan relasi komponen*) ditutup oleh **Change Enablement (8.5.1)** dan **Service Configuration Management / CMDB (8.2.6)**.
- **Temuan (iii)** (*gangguan berulang hanya di-restart tanpa investigasi akar masalah dan pencatatan perbaikan*) ditutup oleh **Problem Management (8.6.3)** yang terhubung ke **Continual Improvement Register / Continual Improvement (10.2)**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *IT Asset Register (8.2.5)* dan *Budgeting/Accounting (8.4.1)* berfokus pada finansial aset, bukan informasi layanan aktif & SLA; *Event/Capacity (8.4.3)* tidak menyelesaikan investigasi akar masalah berulang maupun usulan CIR.
- **Opsi B:** *Demand Management (8.4.2)* memproyeksikan pola permintaan kapasitas dan *Service Request/Continuity (8.6.2/8.7.2)* tidak menutup lubang kendali perubahan API di CMDB maupun *Problem Management*.
- **Opsi D:** Perubahan skema API antar-instansi di produksi berisiko tinggi sehingga tidak tepat diperlakukan sebagai *Standard Change* tanpa evaluasi dependensi CMDB, dan sekadar mengarsipkan tiket di *Service Desk* tidak menyelesaikan akar masalah berulang.
- **Opsi E:** *Internal Audit* dan *Management Review* hanya memverifikasi dan meninjau ketidaksesuaian, bukan mekanisme operasional untuk mengendalikan perubahan API maupun investigasi akar penyebab insiden berulang.

**Poin Kunci Ujian:** Kenali pemetaan presisi temuan audit ke praktik ITIL 4 dan klausul ISO/IEC 20000-1: **Katalog/SLA** (8.2.4/8.3.3), **Change/CMDB** (8.5.1/8.2.6), dan **Problem/Improvement** (8.6.3/10.2).
MD,
        'source_ref' => 'ISO/IEC 20000-1:2018 Clauses 8.2–10.2 & ITIL 4 Integrated Governance',
        'difficulty' => 'sulit',
    ],
];
