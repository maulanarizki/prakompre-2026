<?php

return [
    // ==================== SESSION 4 (17 soal): Studi Kasus Implementasi & Komparasi Konsep Ketat ====================
    [
        'session_pack' => 'session_4',
        'stem' => 'Tiga switch distribusi pada jaringan kampus BPS (SW-A, SW-B, dan SW-C) terhubung penuh membentuk topologi segitiga redundan untuk VLAN 10. Konfigurasi STP masing-masing switch adalah SW-A (Bridge Priority 32768, MAC 00:1A:2B:00:00:05), SW-B (Bridge Priority 4096, MAC 00:1A:2B:00:00:99), dan SW-C (Bridge Priority 4096, MAC 00:1A:2B:00:00:12). Berdasarkan mekanisme pemilihan Root Bridge IEEE 802.1D, switch manakah yang terpilih beserta kondisi port-nya?',
        'options' => [
            'A' => 'SW-B menjadi Root Bridge karena memiliki priority 4096 dan MAC terbesar sebagai pemecah seri, dengan seluruh port pada SW-A dan SW-C diblokir permanen.',
            'B' => 'SW-C menjadi Root Bridge karena memiliki Bridge ID terkecil (seri priority 4096 dimenangkan MAC terendah), dengan seluruh port-nya berstatus Designated Forwarding.',
            'C' => 'SW-A menjadi Root Bridge karena nilai priority bawaan 32768 merupakan prioritas tertinggi yang mengalahkan konfigurasi priority 4096 pada kedua switch lainnya.',
            'D' => 'SW-C menjadi Root Bridge dengan seluruh port berstatus Blocking, sementara SW-A dan SW-B mengaktifkan seluruh link redundannya secara serentak untuk mencegah loop.',
            'E' => 'SW-B dan SW-C sama-sama terpilih menjadi dual Root Bridge pada VLAN 10 sehingga keduanya membagi beban broadcast frame secara aktif tanpa satu pun port diblokir.',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Dalam protokol STP (IEEE 802.1D) maupun RSTP (IEEE 802.1w), Root Bridge ditentukan oleh nilai **Bridge ID (BID) terkecil**, yang tersusun dari `Bridge Priority (+ Extended System ID)` diikuti `MAC Address`. SW-A memiliki priority `32768` sehingga langsung gugur dibanding SW-B dan SW-C (`4096`). Karena SW-B dan SW-C seri di `4096`, penentuannya beralih ke MAC Address terkecil, yakni SW-C (`00:1A:2B:00:00:12` < `00:1A:2B:00:00:99`). Semua port aktif milik Root Bridge berperan sebagai **Designated Port** berstatus **Forwarding**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Keliru menganggap MAC terbesar menang saat seri priority, dan keliru menyatakan seluruh port switch non-root diblokir permanen (hanya link redundan berbiaya lebih tinggi yang diblokir).
- **Opsi C:** Keliru membalik aturan STP; nilai Bridge Priority yang lebih **rendah** (bukan lebih tinggi) justru lebih diprioritaskan menjadi Root Bridge.
- **Opsi D:** Terbalik total; Root Bridge tidak pernah memiliki port berstatus Blocking karena seluruh port-nya adalah Designated Forwarding, dan link redundan tidak boleh aktif penuh tanpa pemblokiran.
- **Opsi E:** Dalam satu instance STP/PVST per VLAN hanya boleh ada tepat satu Root Bridge; tidak ada konsep dual Root Bridge untuk satu instance VLAN yang sama.

**Poin Kunci Ujian:** Bridge ID terkecil menang dalam pemilihan Root Bridge (`Priority` terkecil terlebih dahulu, lalu `MAC Address` terkecil sebagai tie-breaker).
MD,
        'source_ref' => 'IEEE 802.1D / 802.1w & Modul Jaringan Switch Enterprise',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Tim jaringan pusat data memigrasikan switch akses dari STP klasik (IEEE 802.1D) ke RSTP (IEEE 802.1w) setelah mengalami pemutusan koneksi selama 30 hingga 50 detik setiap kali terjadi failover link uplink. Mengapa RSTP mampu mencapai konvergensi jauh lebih cepat dalam hitungan di bawah dua detik?',
        'options' => [
            'A' => 'RSTP memangkas paksa timer Forward Delay menjadi satu detik serta Max Age menjadi tiga detik sambil tetap memakai fase Listening-Learning pasif.',
            'B' => 'RSTP memindahkan peran Root Port dan Designated Port langsung melewati fase Learning setelah tepat satu kali timer Max Age dua puluh detik habis.',
            'C' => 'RSTP hanya memakai negosiasi Proposal-Agreement jika Root Bridge gagal total, sedangkan putusnya uplink antarswitch non-root tetap menunggu 30 detik.',
            'D' => 'RSTP menggantikan penantian timer pasif Listening-Learning dengan negosiasi Proposal-Agreement aktif serta Alternate dan Backup Port siap pakai.',
            'E' => 'RSTP memerintahkan Root Bridge menyalin tabel alamat MAC ke setiap switch tetangga via multicast agar switch tidak perlu flush tabel saat failover.',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Pada STP 802.1D klasik, port yang mengalami perubahan topologi harus menunggu timer pasif `Max Age` (20 detik) + `Listening` (15 detik) + `Learning` (15 detik) hingga 50 detik sebelum mengirim data. RSTP (802.1w) mempercepat konvergensi secara drastis melalui dua mekanisme: (1) pertukaran **Proposal/Agreement** secara sinkron antar-switch pada link point-to-point tanpa menunggu timer pasif, dan (2) penyediaan **Alternate Port** (cadangan Root Port) serta **Backup Port** (cadangan Designated Port) yang langsung dapat beralih ke status **Forwarding**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** RSTP tidak bekerja sekadar memangkas timer pasif `Forward Delay` ke 1 detik; RSTP tetap memakai timer bawaan untuk kompatibilitas dengan bridge 802.1D lama, namun menghindari penantian timer tersebut lewat jabat tangan aktif.
- **Opsi B:** RSTP tetap menjalankan fase transisi cepat melalui mekanisme sinkronisasi Proposal/Agreement, bukan menunggu timer pasif `Max Age` 20 detik berakhir.
- **Opsi C:** Negosiasi `Proposal/Agreement` berlaku untuk setiap link *point-to-point* antarswitch RSTP saat terjadi perubahan topologi maupun link recovery, tidak terbatas pada kegagalan Root Bridge.
- **Opsi E:** Saat perubahan topologi terjadi, switch RSTP tetap mengirim BPDU bendera *Topology Change (TC)* untuk mem-flush entri tabel MAC yang terpengaruh, bukan menyalin tabel MAC seluruh jaringan dari Root Bridge.

**Poin Kunci Ujian:** RSTP (802.1w) mencapai konvergensi sub-detik lewat negosiasi `Proposal/Agreement` dan pre-computed `Alternate/Backup Port` (menggantikan status Blocking/Listening/Disabled menjadi `Discarding`).
MD,
        'source_ref' => 'IEEE 802.1w (RSTP) Standard & Cisco Campus LAN Design',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Pada kabel trunk IEEE 802.1Q antara Switch Core dan Switch Lantai 2, port trunk di Switch Core dikonfigurasi memakai Native VLAN 99, sedangkan port pasangannya di Switch Lantai 2 masih memakai Native VLAN default 1. Selain munculnya log peringatan Native VLAN mismatch, dampak teknis dan celah keamanan apa yang timbul akibat ketidakcocokan tersebut?',
        'options' => [
            'A' => 'Frame untagged dari VLAN 99 di Switch Core diterima sebagai trafik VLAN 1 oleh Switch Lantai 2, sehingga memicu kebocoran trafik antar-VLAN dan membuka celah VLAN hopping.',
            'B' => 'Switch Core tetap menempelkan tag 802.1Q sepanjang 4 byte bertuliskan VID 99 pada frame Native VLAN sehingga Switch Lantai 2 menjatuhkan seluruh frame tersebut.',
            'C' => 'Seluruh trafik VLAN pegawai yang sudah diberi tag 802.1Q resmi ikut terhenti total karena ketidaksesuaian Native VLAN otomatis memutus seluruh port trunk.',
            'D' => 'Switch Lantai 2 memetakan ulang seluruh frame bertag VLAN lain ke VLAN 1 secara otomatis agar kedua switch menyamakan domain broadcast melalui pesan protokol DTP.',
            'E' => 'Port trunk di kedua switch menurunkan status link menjadi half-duplex dan memblokir khusus trafik unicast VLAN 99 sementara trafik broadcast tetap diteruskan.',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam standar **IEEE 802.1Q**, frame milik **Native VLAN** dikirim melintasi trunk **tanpa tag (untagged)**. Jika Switch Core menganggap Native VLAN-nya adalah `99` dan Switch Lantai 2 menganggapnya `1`, maka frame untagged dari VLAN 99 yang dikirim Switch Core akan dimasukkan ke domain broadcast VLAN 1 saat tiba di Switch Lantai 2 (dan sebaliknya). Hal ini membocorkan trafik lintas segmen dan mempermudah eksploitasi **VLAN Hopping** (terutama *double tagging* jika penyerang berada di Native VLAN default).

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Secara default (tanpa konfigurasi eksplisit *vlan dot1q tag native*), frame milik Native VLAN justru dikirim **tanpa tag (untagged)** di kabel trunk 802.1Q, sehingga Switch Lantai 2 tidak melihat VID 99 melainkan memperlakukannya sebagai Native VLAN lokalnya (VLAN 1).
- **Opsi C:** Trafik VLAN lain yang membawa tag 802.1Q eksplisit tetap diteruskan sesuai VID masing-masing (kecuali jika fitur keamanan atau STP/Loop Guard terpisah memblokir port akibat loop lintas-VLAN).
- **Opsi D:** Dynamic Trunking Protocol (DTP) hanya menegosiasikan mode trunk/access dan enkapsulasi, tidak menyamakan konfigurasi Native VLAN maupun menimpa VID frame bertag lainnya ke VLAN 1.
- **Opsi E:** Ketidakcocokan Native VLAN tidak mengubah negosiasi duplex Ethernet dan tidak memilah pemblokiran hanya pada trafik unicast saja.

**Poin Kunci Ujian:** Native VLAN pada link trunk 802.1Q harus identik di kedua sisi (serta dipindahkan dari VLAN 1 ke VLAN khusus yang tidak dipakai pengguna akhir) untuk mencegah kebocoran trafik dan VLAN Hopping.
MD,
        'source_ref' => 'IEEE 802.1Q & Network Layer 2 Security Best Practices',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sebuah jaringan intranet memakai OSPF Area 0 dengan nilai auto-cost reference-bandwidth bawaan 100 Mbps. Dari R1 menuju R4 tersedia Jalur A (R1-R3-R4) yang seluruhnya memakai link FastEthernet 100 Mbps, serta Jalur B (R1-R2-R4) yang seluruhnya memakai link GigabitEthernet 1 Gbps. Mengapa OSPF justru membagi trafik sama rata (ECMP) ke kedua jalur tersebut, dan perbaikan apa yang paling tepat?',
        'options' => [
            'A' => 'Mengubah Administrative Distance OSPF dari nilai bawaan 110 menjadi 120 pada R3 agar protokol routing memprioritaskan seluruh jalur yang melewati antarmuka GigabitEthernet.',
            'B' => 'Mengganti tipe area Jalur A menjadi Stub Area dan Jalur B menjadi NSSA karena OSPF hanya mampu membedakan kecepatan kabel antar-area yang berbeda nomor.',
            'C' => 'Mengubah tipe jaringan OSPF di antarmuka R2 menjadi Point-to-Multipoint agar algoritma Dijkstra memberi bobot penalti ganda pada tautan FastEthernet.',
            'D' => 'Mengubah metrik antarmuka R1 menjadi berbasis hop-count RIP karena pada dua hop identik protokol jarak vektor memprioritaskan bandwidth port tercepat.',
            'E' => 'Default reference-bandwidth 100 Mbps membulatkan cost link 1 Gbps ke minimum 1 sama seperti 100 Mbps (total cost 2), maka naikkan menjadi minimal 10000 Mbps.',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Rumus metrik OSPF per interface adalah `Cost = Reference Bandwidth / Interface Bandwidth` dengan nilai minimum `1` (dibulatkan ke bilangan bulat). Dengan default `reference-bandwidth = 100 Mbps`:
- Link 100 Mbps -> `100 / 100 = 1`. Dua hop (R1-R3-R4) memiliki total cost `1 + 1 = 2`.
- Link 1 Gbps (1.000 Mbps) -> `100 / 1000 = 0,1`, otomatis dibulatkan ke nilai minimum `1`. Dua hop (R1-R2-R4) juga bernilai `1 + 1 = 2`!
Karena cost identik (= 2), OSPF melakukan *Equal-Cost Multi-Path (ECMP)*. Menaikkan `auto-cost reference-bandwidth` secara seragam di seluruh router OSPF menjadi `10000` (10 Gbps) membuat link 1 Gbps bernilai cost `10` (total 20) dan link 100 Mbps bernilai cost `100` (total 200), sehingga Jalur B mutlak terpilih.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Administrative Distance hanya memilih sumber protokol routing ketika dua protokol berbeda mengiklankan prefix yang sama, bukan memilih jalur antar-link di dalam OSPF.
- **Opsi B:** Pembulatan cost 1 Gbps terjadi karena reference-bandwidth 100 Mbps, bukan karena tipe area OSPF.
- **Opsi C:** Mengubah tipe jaringan ke Point-to-Multipoint hanya memengaruhi pemetaan LSA dan pemilihan DR/BDR pada antarmuka multi-access, bukan mengubah `reference-bandwidth` 100 Mbps.
- **Opsi D:** RIP adalah protokol distance-vector yang murni menghitung jumlah hop (keduanya sama-sama 2 hop) dan sama sekali tidak memperhitungkan kapasitas bandwidth port.

**Poin Kunci Ujian:** Pada jaringan modern >= 1 Gbps/10 Gbps, wajib menaikkan `auto-cost reference-bandwidth` secara konsisten di seluruh router OSPF agar cost link berkecepatan tinggi terbedakan akurat.
MD,
        'source_ref' => 'RFC 2328 (OSPFv2) & Enterprise IGP Design',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sebuah instansi menjalankan OSPF untuk jaringan internal sekaligus BGP multihoming ke dua penyedia internet (ISP-A dan ISP-B) melalui dua router border dalam satu Autonomous System (AS). Saat ini trafik keluar menuju prefix layanan cloud publik lebih memilih ISP-B, padahal seluruh router internal diinstruksikan memprioritaskan keluar lewat ISP-A. Atribut BGP apa yang paling tepat dinaikkan dan bagaimana perbedaannya dengan mekanisme metrik OSPF?',
        'options' => [
            'A' => 'Memperkecil nilai Local Preference rute dari ISP-A menjadi nol karena BGP memilih nilai terendah untuk trafik keluar layaknya pemilihan cost pada OSPF.',
            'B' => 'Mengubah nilai MED (Multi-Exit Discriminator) lokal menjadi paling tinggi karena BGP mengevaluasi MED lebih awal untuk trafik keluar sebelum Weight.',
            'C' => 'Menaikkan nilai Local Preference rute ISP-A di dalam AS karena nilai tertinggi menang untuk trafik keluar, sedangkan OSPF memakai akumulasi cost bandwidth.',
            'D' => 'Menambahkan AS-Path Prepending pada rute ISP-A agar panjang daftar AS bertambah sehingga router internal dalam AS mengutamakan ISP-A sebagai trafik keluar.',
            'E' => 'Mengatur parameter bandwidth interface BGP di kedua router border agar algoritma Dijkstra BGP menghitung jalur tercepat menuju ISP-A melalui tabel LSDB.',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Dalam proses pemilihan jalur terbaik BGP (*BGP Best Path Selection*), atribut **Local Preference** disebarkan ke seluruh router iBGP di dalam satu AS yang sama (non-transitif keluar AS) untuk menentukan jalur keluar (*outbound traffic*) terbaik. Nilai Local Preference **tertinggi** yang menang (default biasanya 100). Sebaliknya, OSPF adalah protokol Link-State (IGP) yang membangun peta topologi LSDB dan memilih lintasan berdasarkan **total cost terkecil** yang dihitung dari bandwidth interface.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Terbalik; Local Preference tertinggi menang, bukan terendah (0 justru akan kalah dari default 100 milik ISP-B).
- **Opsi B:** Dalam urutan evaluasi BGP, `Weight -> Local Preference -> Locally Originated -> AS-Path -> Origin -> MED`; MED berada di urutan jauh di bawah Local Preference dan yang lebih kecil yang dipilih.
- **Opsi D:** AS-Path yang lebih **pendek** lebih disukai; memperpanjang AS-Path (*prepending*) justru membuat jalur tampak lebih jauh dan kurang diprioritaskan.
- **Opsi E:** BGP adalah protokol *Path-Vector* berbasis kebijakan dan atribut jaringan, bukan protokol Link-State yang menjalankan algoritma Dijkstra atas LSDB.

**Poin Kunci Ujian:** Untuk mengendalikan trafik keluar (*outbound*) di seluruh router AS sendiri pada BGP, naikkan **Local Preference** (tertinggi menang); untuk memengaruhi trafik masuk (*inbound*) dari AS lain, gunakan AS-Path Prepending atau MED.
MD,
        'source_ref' => 'RFC 4271 (BGP-4) & Modul Routing Lanjut',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Tim keamanan mendeteksi eksploitasi SQL Injection dan Cross-Site Scripting melalui payload JSON pada endpoint API HTTPS portal survei, meskipun Next-Generation Firewall (NGFW) perimeter sudah aktif memblokir port tak terpakai dan menjalankan IPS jaringan. Mengapa NGFW perimeter tersebut tetap kebobolan, serta solusi arsitektur pertahanan apa yang paling tepat ditambahkan?',
        'options' => [
            'A' => 'Mengganti NGFW dengan Stateless Packet Filtering Firewall agar setiap paket TCP diperiksa secara individual tanpa perlu menyimpan tabel status sesi koneksi.',
            'B' => 'Mengaktifkan TLS passthrough penuh pada NGFW perimeter tanpa dekripsi sertifikat agar mesin IPS dapat memindai pola SQL Injection di balik cipher stream HTTPS.',
            'C' => 'Menempatkan Web Application Firewall di belakang ISP tanpa melakukan dekripsi TLS sama sekali agar latensi aplikasi web tetap rendah dan sertifikat tidak perlu dimuat.',
            'D' => 'Karena NGFW tidak membedah semantik payload HTTP/JSON terenkripsi tanpa dekripsi TLS aplikasi, tambahkan WAF dengan TLS termination di depan klaster server aplikasi.',
            'E' => 'Menambahkan aturan stateful firewall L4 di depan server basis data agar port 5432 hanya menerima koneksi dari web server sehingga serangan SQL Injection aplikasi otomatis terhenti.',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
**Stateful Firewall** melacak status koneksi L3/L4, dan **NGFW** menambahkan identifikasi aplikasi (*App-ID*) serta *IPS signature* jaringan. Namun, serangan tingkat aplikasi web seperti SQL Injection atau XSS tersembunyi di dalam payload HTTP/JSON terenkripsi TLS pada port 443 yang sah. Untuk memahami tata bahasa permintaan web (*HTTP headers, URI, cookies, JSON body*) dan menyaringnya secara akurat, diperlukan **WAF (Web Application Firewall)** yang diposisikan setelah atau bersama **TLS termination** (reverse proxy/load balancer).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Stateless firewall lebih lemah karena hanya mengecek header L3/L4 statis per paket dan buta terhadap konteks sesi maupun payload L7.
- **Opsi B:** Dalam mode *TLS passthrough*, payload HTTPS tetap terenkripsi end-to-end sehingga IPS jaringan tidak dapat membaca teks kueri SQLi/XSS dari aliran cipher terenkripsi.
- **Opsi C:** Tanpa dekripsi/terminasi TLS, WAF hanya melihat ciphertext acak dan tidak mampu memeriksa isi serangan SQLi/XSS pada HTTP body maupun parameter.
- **Opsi E:** Membatasi port 5432 hanya dari IP web server tetap penting sebagai segmentasi, namun serangan SQL Injection dikirim **melalui web server itu sendiri** lewat koneksi database yang sah sehingga firewall L4 tidak memblokirnya.

**Poin Kunci Ujian:** Pertahanan berlapis membedakan NGFW (keamanan jaringan L3-L7 umum & IPS) dengan WAF (inspeksi semantik protokol HTTP/API pada Layer 7 setelah dekripsi TLS).
MD,
        'source_ref' => 'NIST SP 800-41 Rev. 1 & OWASP Web Security Architecture',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Pusat data BPS melayani tiga beban kerja penyimpanan berbeda: (1) folder berbagi dokumen kerja lintas ratusan komputer pegawai via Windows dan Linux, (2) basis data transaksional PostgreSQL berkebutuhan IOPS tinggi dan latensi sub-milidetik, serta (3) gudang arsip puluhan juta citra satelit dan dokumen PDF survei berskala petabyte yang diakses lewat REST API. Pemetaan arsitektur storage yang paling tepat secara berurutan adalah...',
        'options' => [
            'A' => 'NAS berbasis SMB/NFS untuk folder bersama pegawai, SAN berbasis Fibre Channel atau iSCSI untuk basis data PostgreSQL, dan Object Storage kompatibel S3 untuk arsip citra serta PDF.',
            'B' => 'SAN block storage yang di-mount serentak tanpa cluster filesystem untuk folder pegawai, Object Storage S3 untuk tablespace PostgreSQL, dan NAS NFS untuk arsip REST API petabyte.',
            'C' => 'Object Storage S3 untuk folder bersama pegawai lewat REST client, NAS NFS untuk tablespace transaksi PostgreSQL, dan SAN iSCSI untuk arsip REST API petabyte.',
            'D' => 'NAS berbasis SMB/NFS untuk seluruh tiga beban kerja tersebut karena protokol file-sharing mampu menggantikan akses block mentah dan skalabilitas metadata HTTP skala petabyte.',
            'E' => 'SAN iSCSI untuk folder berbagi ratusan pegawai secara langsung, Object Storage S3 untuk tablespace transaksi PostgreSQL, dan NAS NFS satu node untuk arsip citra petabyte.',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Setiap jenis penyimpanan dioptimalkan untuk karakteristik beban kerja tertentu:
1. **NAS (SMB/NFS):** Menyediakan sistem berkas terpusat dengan penguncian berkas (*file locking*) dan izin akses POSIX/ACL sehingga ratusan klien Windows/Linux bisa berbagi folder secara bersamaan.
2. **SAN (Fibre Channel/iSCSI):** Menyediakan akses **block-level** langsung dengan latensi terendah yang dibutuhkan mesin basis data relasional (PostgreSQL) untuk manajemen halaman disk dan WAL secara penuh.
3. **Object Storage (S3):** Menyimpan data tidak terstruktur sebagai objek datar beserta metadata dan diakses via HTTP/REST API, sehingga mudah diskalakan hingga ratusan petabyte tanpa batas hierarki direktori POSIX.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Menempelkan satu LUN block SAN secara bersamaan ke ratusan OS klien tanpa *clustered filesystem* (seperti GFS2/OCFS2) langsung merusak struktur sistem berkas, sementara Object Storage S3 tidak mendukung akses random-write block berlatensi sub-milidetik untuk PostgreSQL.
- **Opsi C:** Object Storage S3 tidak menyediakan *file locking* POSIX untuk folder kerja bersama lintas Windows/Linux, sedangkan SAN iSCSI berbasis blok kurang cocok dibandingkan Object Storage untuk jutaan file tidak terstruktur via REST API.
- **Opsi D:** File system hierarkis pada NAS akan mengalami degradasi metadata pada puluhan juta/miliar objek skala petabyte serta memiliki overhead lebih besar dibanding SAN untuk DB OLTP.
- **Opsi E:** Memasang SAN iSCSI langsung ke ratusan klien tanpa cluster filesystem merusak metadata disk, dan Object Storage S3 bersifat *object-immutable* sehingga tidak mendukung I/O blok OLTP PostgreSQL secara native.

**Poin Kunci Ujian:** NAS = *file-level* berbagi banyak klien (SMB/NFS); SAN = *block-level* berkinerja tinggi (DB/VM); Object Storage = *HTTP REST API* datar berskala masif (arsip/media/backup).
MD,
        'source_ref' => 'SNIA Storage Architecture Guide & MSIM4304',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sebuah instansi ingin menghubungkan tiga server basis data ke perangkat SAN array berkinerja tinggi menggunakan infrastruktur switch Ethernet eksisting tanpa membeli HBA dan switch Fibre Channel khusus, namun tetap mensyaratkan isolasi trafik storage serta redundansi jalur aktif. Desain implementasi iSCSI SAN yang paling tepat adalah...',
        'options' => [
            'A' => 'Menjalankan iSCSI di atas VLAN jaringan pengguna kantor ber-MTU 1500 byte tanpa autentikasi CHAP demi menghemat port switch terpisah dan menyederhanakan discovery.',
            'B' => 'Menjalankan iSCSI pada VLAN dan switch Ethernet terdedikasi minimal 10 Gbps memakai Jumbo Frames MTU 9000 serta MPIO di dua NIC pada subnet terpisah.',
            'C' => 'Memasang kartu NIC Gigabit Ethernet standar ke switch Fibre Channel murni berkecepatan 16 Gbps memakai konverter pasif agar protokol iSCSI dapat melewati FC fabric.',
            'D' => 'Menggabungkan kedua NIC storage ke dalam satu LACP port-channel pada subnet tunggal tanpa MPIO supaya satu aliran TCP iSCSI terpecah merata ke kedua kabel.',
            'E' => 'Menggunakan protokol NFSv4 over TCP di atas tautan 1 Gbps tanpa MPIO maupun VLAN storage terpisah karena blok LUN basis data tidak membutuhkan isolasi jalur khusus.',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
**iSCSI** mengenkapsulasi perintah SCSI block-level di atas jaringan IP/TCP standar. Praktik terbaik implementasi iSCSI tingkat produksi meliputi: (1) **isolasi fisik atau VLAN terdedikasi** berkecepatan tinggi (>= 10 Gbps) agar tidak berebut bandwidth dengan trafik pengguna, (2) mengaktifkan **Jumbo Frames (MTU 9000)** end-to-end guna mengurangi overhead pemrosesan header TCP/IP pada transfer blok besar, dan (3) menerapkan **MPIO (Multipath I/O)** di dua NIC/subnet terpisah untuk failover serta load balancing antar-port storage.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menempatkan trafik storage sensitif bersama jaringan pengguna tanpa isolasi, MTU 1500, dan tanpa autentikasi (seperti mutual CHAP) merusak performa I/O dan membuka penyadapan/injeksi blok disk.
- **Opsi C:** Perangkat keras dan protokol link-layer Fibre Channel (FC frames) secara fisik tidak kompatibel dengan switch Ethernet atau konverter pasif Ethernet iSCSI tanpa FC/iSCSI router gateway khusus.
- **Opsi D:** Untuk iSCSI, standar industri lebih mengutamakan **MPIO di dua subnet terpisah** dibanding LACP, karena LACP membatasi satu sesi TCP pada satu link fisik sedangkan MPIO mampu menyeimbangkan dan mengendalikan jalur per I/O disk.
- **Opsi E:** NFSv4 adalah protokol NAS *file-level* (bukan akses block SAN LUN murni) dan membiarkannya pada tautan 1 Gbps non-terisolasi tanpa MPIO gagal memenuhi syarat isolasi maupun redundansi jalur aktif.

**Poin Kunci Ujian:** Praktik terbaik iSCSI SAN = VLAN/jaringan storage terdedikasi (>= 10 GbE) + Jumbo Frames (MTU 9000) end-to-end + MPIO multipath.
MD,
        'source_ref' => 'RFC 7143 (iSCSI) & Enterprise Storage Networking Best Practices',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Platform komputasi internal BPS harus menjalankan layanan inti pengolahan data statistik tepercaya berdampingan dengan lingkungan sandbox bagi peneliti eksternal untuk mengeksekusi skrip Python/R yang tidak sepenuhnya tepercaya. Mengapa tim arsitek melarang penempatan kontainer Docker milik peneliti eksternal langsung di atas satu host Linux yang sama dengan kontainer layanan inti?',
        'options' => [
            'A' => 'Karena mekanisme Linux cgroups pada kontainer hanya membatasi penggunaan CPU saja sehingga proses peneliti tetap bebas mengonsumsi seluruh kapasitas RAM host.',
            'B' => 'Karena setiap kontainer Docker membundel kernel sistem operasi tamu utuh secara terpisah sehingga menjalankan ruang peneliti menghabiskan RAM hypervisor terlalu cepat.',
            'C' => 'Karena isolasi Network Namespace pada Docker secara bawaan mengarahkan seluruh paket kontainer ke bridge bersama yang tidak mendukung firewall antar-kontainer.',
            'D' => 'Karena Hypervisor Type 1 berjalan di atas sistem operasi host Linux yang sama sehingga performa kontainer di dalam VM selalu lebih tinggi daripada bare-metal host.',
            'E' => 'Karena semua kontainer pada satu host berbagi kernel Linux yang sama sehingga kerentanan container escape dapat menembus isolasi menuju kontainer inti.',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Kontainer standar (seperti Docker/containerd) mengisolasi proses di ruang pengguna memakai *Linux Namespaces* dan *cgroups*, namun tetap **berbagi satu kernel host yang sama**. Apabila kode eksternal yang tidak tepercaya berhasil mengeksploitasi kerentanan kernel (*privilege escalation / container escape*), penyerang berisiko mengambil alih host atau membaca data layanan inti di sebelahnya. Untuk beban kerja *multi-tenant* berisiko tinggi, diperlukan batas isolasi perangkat keras melalui **Hypervisor Type 1 (VM terpisah)** atau *microVM* (seperti Firecracker/Kata Containers).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Kontainer Linux justru menggunakan *cgroups* (*control groups*) untuk membatasi kuota CPU, memori RAM, maupun I/O secara ketat.
- **Opsi B:** Karakteristik membawa kernel OS tamu penuh adalah ciri Virtual Machine, bukan kontainer yang memakai citra ruang pengguna ramping tanpa kernel terpisah.
- **Opsi C:** Trafik jaringan antar-kontainer dapat diisolasi dengan *network policies* / `iptables` atau bridge terpisah; alasan utama larangan penempatan langsung kode tidak tepercaya adalah permukaan serangan bersama pada **kernel host**.
- **Opsi D:** Hypervisor Type 1 (*bare-metal*) berjalan langsung di atas perangkat keras fisik tanpa OS host di bawahnya, dan penambahan lapisan virtualisasi umumnya menambah sedikit overhead (bukan lebih cepat dari bare-metal).

**Poin Kunci Ujian:** Kontainer unggul dalam kecepatan dan efisiensi berkat *shared kernel*, tetapi batas keamanan antar-tenant yang tidak saling percaya lebih kuat dengan **Hypervisor Type 1 / microVM** karena setiap VM memiliki kernel terisolasi.
MD,
        'source_ref' => 'NIST SP 800-190 (Application Container Security Guide)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Dalam merancang klaster Kubernetes untuk infrastruktur aplikasi survei BPS, terdapat tiga komponen: (1) REST API gateway stateless yang perlu diskalakan horizontal secara cepat, (2) klaster basis data terdistribusi 3 replika yang menuntut identitas jaringan tetap serta penyimpanan persisten unik per replika, dan (3) agen pengumpul log yang harus berjalan tepat satu pod pada setiap worker node. Objek workload Kubernetes yang paling tepat secara berurutan adalah...',
        'options' => [
            'A' => 'DaemonSet untuk API stateless, Deployment untuk klaster basis data beridentitas jaringan tetap, serta Job untuk agen pengumpul log pada seluruh node.',
            'B' => 'StatefulSet untuk API stateless, ReplicaSet manual untuk basis data beridentitas jaringan tetap, serta CronJob untuk agen pengumpul log tiap node.',
            'C' => 'Deployment bagi REST API stateless, StatefulSet bagi klaster basis data beridentitas jaringan tetap, serta DaemonSet bagi agen log per node.',
            'D' => 'Deployment untuk REST API gateway, DaemonSet untuk klaster basis data terdistribusi, serta StatefulSet untuk agen pengumpul log pada node.',
            'E' => 'ReplicaSet untuk REST API gateway, CronJob untuk klaster basis data terdistribusi, serta ConfigMap untuk agen pengumpul log pada setiap node.',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Kubernetes menyediakan pengendali workload (*workload controllers*) sesuai sifat aplikasi:
1. **Deployment:** Ideal untuk layanan *stateless* (REST API gateway), memungkinkan *rolling update*, *rollback*, dan *horizontal autoscaling* pod identik yang dapat dipertukarkan.
2. **StatefulSet:** Dirancang untuk aplikasi *stateful* seperti klaster basis data terdistribusi; menjamin identitas jaringan stabil (`db-0`, `db-1`, `db-2`), urutan startup/shutdown teratur, serta keterikatan `PersistentVolumeClaim (PVC)` unik yang tetap melekat pada masing-masing ordinal pod.
3. **DaemonSet:** Memastikan tepat satu salinan pod berjalan di setiap node klaster (termasuk node baru yang bergabung), standar untuk *log collector* (Fluent Bit) atau *node monitoring agent*.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** DaemonSet menaruh satu pod per node (tidak cocok untuk autoscaling API stateless terpisah), dan Job ditujukan untuk tugas batch sekali selesai, bukan agen pemantau kontinu.
- **Opsi B:** StatefulSet berlebihan untuk API stateless, sedangkan CronJob menjalankan tugas terjadwal singkat, bukan agen log kontinu.
- **Opsi D:** Menukar fungsi DaemonSet dan StatefulSet membuat basis data terikat satu node tanpa ordinal PVC stabil.
- **Opsi E:** ConfigMap adalah objek penyimpan konfigurasi teks, bukan controller penjadwalan pod.

**Poin Kunci Ujian:** `Deployment` (stateless web/API), `StatefulSet` (database/broker beridentitas & PVC stabil), `DaemonSet` (agen infrastruktur per node), `Job/CronJob` (tugas batch selesai-berhenti).
MD,
        'source_ref' => 'Kubernetes Official Documentation — Workloads Controllers',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sebuah microservice statistik berbasis Java pada klaster Kubernetes membutuhkan waktu sekitar 45 detik untuk memuat model data ke memori sebelum siap menerima permintaan. Tim DevOps hanya memasang Liveness Probe dengan initialDelaySeconds sebesar 10 detik tanpa menambahkan Startup Probe maupun Readiness Probe. Apa dampak operasional yang langsung terjadi saat pod mulai dijalankan?',
        'options' => [
            'A' => 'Kubernetes Service otomatis membagi trafik pengguna ke pod yang masih booting meskipun pemeriksaan kestabilan gagal setiap lima detik.',
            'B' => 'Kubelet akan menurunkan batas alokasi CPU dan memori kontainer ke nilai nol sementara hingga aplikasi selesai memuat model tanpa melakukan restart.',
            'C' => 'Liveness Probe hanya mengeluarkan IP pod tersebut dari daftar endpoint Service secara sementara tanpa pernah memicu restart kontainer.',
            'D' => 'Liveness Probe gagal saat fase booting sehingga kubelet terus mematikan dan me-restart pod berulang kali dalam status CrashLoopBackOff.',
            'E' => 'Kubelet menandai worker node sebagai NotReady dan memindahkan paksa seluruh pod lain ke node tetangga karena satu pod gagal melewati Liveness Probe.',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
**Liveness Probe** bertugas memeriksa apakah proses kontainer hidup/sehat atau mengalami *deadlock*; jika gagal melebihi `failureThreshold`, **kubelet langsung me-restart kontainer**. Karena aplikasi butuh 45 detik untuk booting sementara `initialDelaySeconds` Liveness hanya 10 detik, Liveness Probe gagal berulang sebelum aplikasi sempat siap dan menjebak pod dalam siklus **CrashLoopBackOff**. Solusinya: gunakan **Startup Probe** untuk melindungi fase booting lambat (Liveness & Readiness baru aktif setelah Startup sukses), dan **Readiness Probe** untuk menahan trafik Service masuk sampai aplikasi benar-benar siap.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Kubelet tidak memakai Liveness Probe untuk mengatur daftar endpoint Service (itu tugas Readiness Probe), dan gagalnya Liveness berujung restart.
- **Opsi B:** Kegagalan probe tidak men-throttle kuota CPU/RAM cgroups hingga selesai booting, melainkan memicu kebijakan restart kontainer oleh kubelet.
- **Opsi C:** Menghapus pod dari endpoint Service tanpa restart adalah perilaku **Readiness Probe**, bukan Liveness Probe.
- **Opsi E:** Kegagalan probe pada level pod hanya memengaruhi kontainer pod bersangkutan, tidak mengubah status kesehatan keseluruhan worker node menjadi `NotReady`.

**Poin Kunci Ujian:** `Startup Probe` melindungi aplikasi lambat saat booting; `Readiness Probe` mengontrol masuknya trafik Service; `Liveness Probe` memicu restart kontainer saat terjadi deadlock.
MD,
        'source_ref' => 'Kubernetes Official Documentation — Configure Liveness, Readiness and Startup Probes',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sebuah instansi menggunakan dua layanan cloud publik berbeda: Managed PostgreSQL berbasis PaaS serta beberapa Virtual Machine berbasis IaaS untuk aplikasi lama. Terjadi dua insiden terpisah: kredensial basis data PaaS bocor karena aturan firewall PaaS dibuka ke 0.0.0.0/0 oleh admin instansi, dan VM IaaS diretas lewat celah kernel Linux yang belum ditambal. Berdasarkan Shared Responsibility Model NIST/Cloud, pihak manakah yang bertanggung jawab penuh atas masing-masing celah tersebut?',
        'options' => [
            'A' => 'Kedua insiden sepenuhnya menjadi tanggung jawab instansi sebagai pelanggan, meliputi konfigurasi kontrol akses jaringan PaaS serta penambalan OS tamu pada VM IaaS.',
            'B' => 'Penyedia cloud bertanggung jawab atas kedua insiden karena seluruh perangkat keras fisik serta antarmuka pengaturan firewall virtual berjalan di pusat data penyedia.',
            'C' => 'Celah penambalan kernel OS pada VM IaaS menjadi tanggung jawab penyedia cloud, sedangkan kesalahan pembukaan firewall 0.0.0.0/0 pada PaaS tanggung jawab pelanggan.',
            'D' => 'Kesalahan aturan firewall jaringan pada layanan PaaS menjadi tanggung jawab penyedia cloud, sedangkan penambalan kernel OS pada VM IaaS tanggung jawab pelanggan.',
            'E' => 'Kedua insiden secara hukum ditanggung sama rata lima puluh persen oleh penyedia cloud dan pelanggan tanpa membedakan lapisan IaaS maupun PaaS tersebut.',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam **Cloud Shared Responsibility Model**:
- Pada **IaaS (VM)**, penyedia hanya bertanggung jawab atas keamanan *of* the cloud (fisik gedung, kelistrikan, jaringan fisik, dan hypervisor). **Pelanggan** bertanggung jawab atas sistem operasi tamu (termasuk *OS/kernel patching*), runtime, firewall OS, aplikasi, dan data.
- Pada **PaaS (Managed Database)**, penyedia memang mengelola penambalan OS serta mesin database di bawahnya, **namun pelanggan tetap bertanggung jawab atas konfigurasi akses jaringan (whitelist IP/firewall aturan masuk), manajemen identitas/kata sandi, dan klasifikasi/keamanan data** di dalam layanan tersebut. Membuka `0.0.0.0/0` dengan sandi lemah adalah kelalaian konfigurasi di sisi pelanggan.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Penyedia cloud menyediakan fitur kontrol keamanan, tetapi tidak bertanggung jawab apabila pelanggan sengaja membuka akses publik `0.0.0.0/0` atau lalai menambal OS VM miliknya.
- **Opsi C:** Penambalan OS tamu (*Guest OS*) pada IaaS mutlak kewajiban pelanggan, bukan penyedia cloud.
- **Opsi D:** Meski mesin PaaS dikelola penyedia, kebijakan aturan whitelist IP jaringan akses database tetap dikonfigurasi dan menjadi tanggung jawab pelanggan.
- **Opsi E:** Model tanggung jawab bersama membagi batas kewajiban secara tegas per lapisan teknologi, bukan pembagian persentase 50:50.

**Poin Kunci Ujian:** Pelanggan selalu memegang kendali & tanggung jawab atas **Data, Identitas/IAM, dan Konfigurasi Akses** di semua model (IaaS, PaaS, SaaS), ditambah **OS Patching** pada model IaaS.
MD,
        'source_ref' => 'NIST SP 800-145 / Cloud Security Alliance Shared Responsibility Model',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Untuk mencegah pegawai atau tamu mencolokkan router Wi-Fi pribadi yang bertindak sebagai rogue DHCP server ke port dinding ruang rapat sekaligus menangkal serangan ARP Spoofing di jaringan LAN kantor, kombinasi fitur keamanan switch akses Layer 2 mana yang paling tepat diaktifkan administrator?',
        'options' => [
            'A' => 'Mengaktifkan PortFast dan BPDU Guard pada seluruh port trunk antarswitch distribusi agar setiap frame ARP maupun DHCP tidak diteruskan menuju CPU switch.',
            'B' => 'Mengaktifkan DHCP Snooping dengan menetapkan port uplink ke server resmi sebagai trusted serta mengombinasikannya dengan Dynamic ARP Inspection.',
            'C' => 'Mengaktifkan Port Security dengan batas maksimal 1 alamat MAC per port saja tanpa memfilter paket kontrol L2 sehingga rogue DHCP otomatis terblokir.',
            'D' => 'Mengonfigurasi seluruh port akses ruang rapat sebagai private VLAN isolated tanpa DHCP Snooping agar klien tetap dapat mengambil IP dari router pribadi.',
            'E' => 'Mengaktifkan Storm Control khusus broadcast serta IGMP Snooping di switch akses karena paket ARP dan DHCP Offer dicegah melalui pembatasan multicast.',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
**DHCP Snooping** membagi port switch menjadi *trusted* (port menuju DHCP server resmi/uplink) dan *untrusted* (semua port pengguna akhir), sehingga pesan `DHCP Offer/ACK` dari *rogue DHCP server* pada port untrusted langsung dibuang, sekaligus membangun tabel *DHCP Snooping Binding* (`MAC - IP - VLAN - Port`). Selanjutnya, **Dynamic ARP Inspection (DAI)** memvalidasi setiap paket ARP pada port untrusted terhadap tabel binding tersebut, sehingga paket **ARP Spoofing** palsu otomatis digugurkan.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** `PortFast` dan `BPDU Guard` ditujukan untuk port akses guna mencegah loop STP dan mempercepat transisi link pengguna, bukan mengatasi rogue DHCP/ARP; memasang keduanya pada port trunk antar-switch justru memutus jalur distribusi.
- **Opsi C:** Membatasi 1 alamat MAC lewat *Port Security* saja tidak memeriksa isi pesan `DHCP Offer/ACK` maupun kesesuaian IP-MAC paket ARP dari perangkat tunggal yang dicolokkan ke port tersebut.
- **Opsi D:** Private VLAN *isolated* memang membatasi komunikasi antar-port klien, tetapi tidak menghentikan rogue DHCP server membalas permintaan port uplink atau mencegah ARP spoofing menuju gateway tanpa DHCP Snooping dan DAI.
- **Opsi E:** *Storm Control* membatasi laju banjir paket berlebih (bukan validasi keabsahan server DHCP/ARP), sedangkan *IGMP Snooping* mengatur trafik multicast L2 untuk grup video/streaming, bukan DHCP/ARP.

**Poin Kunci Ujian:** Pertahanan standar L2 terhadap *Rogue DHCP* + *ARP Spoofing* adalah duet **DHCP Snooping** (bangun tabel binding) + **Dynamic ARP Inspection (DAI)** (validasi ARP berdasar binding).
MD,
        'source_ref' => 'Cisco LAN Security Guide & Layer 2 Hardening Best Practices',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Dua switch pusat data dihubungkan dengan dua kabel 1 Gbps menggunakan agregasi tautan LACP (IEEE 802.3ad) sehingga antarmuka logis menampilkan kapasitas total 2 Gbps. Namun, saat satu proses backup tunggal menyalin berkas raksasa antar satu pasangan server sumber dan tujuan (satu aliran TCP), kecepatan transfer maksimum tetap tertahan di 1 Gbps. Mengapa kondisi tersebut terjadi?',
        'options' => [
            'A' => 'Protokol LACP otomatis memposisikan kabel fisik kedua dalam mode standby pasif dan hanya menyalurkannya ketika kabel pertama mengalami putus total.',
            'B' => 'Standar IEEE 802.3ad menerapkan mode active-standby untuk sesi TCP tunggal dan hanya menggabungkan bandwidth ketika seluruh paket berasal dari protokol UDP.',
            'C' => 'Switch Layer 2 membagi setiap paket tunggal secara bergantian bit demi bit ke dua kabel fisik sehingga menimbulkan antrean tabrakan pada NIC server.',
            'D' => 'Algoritma hashing LACP memetakan seluruh paket satu aliran tetap ke satu link fisik demi urutan frame, sehingga satu aliran TCP mentok di 1 Gbps.',
            'E' => 'Spanning Tree Protocol otomatis menempatkan kabel kedua ke status Blocking karena LACP tidak dapat mencegah loop antarswitch pada satu port-channel.',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
**LACP (IEEE 802.3ad / 802.1AX)** menggabungkan banyak jalur fisik menjadi satu link logis aktif-aktif, namun **mendistribusikan trafik berbasis hash aliran (*per-flow hashing*)** (seperti kombinasi Src/Dst MAC, IP, atau Port TCP/UDP). Tujuannya agar paket-paket dalam satu aliran TCP yang sama selalu melewati kabel fisik yang sama sehingga tidak datang di luar urutan (*out-of-order*). Konsekuensinya, **satu aliran TCP tunggal** maksimal hanya memakai kapasitas satu kabel anggota (1 Gbps), sementara total kapasitas 2 Gbps tercapai jika banyak aliran bersamaan berjalan paralel.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** LACP menggunakan semua tautan aktif secara bersamaan (bukan active-standby), kecuali jika jumlah kabel melebihi batas anggota aktif maksimum grup.
- **Opsi B:** Baik aliran tunggal TCP maupun aliran tunggal UDP tetap dipetakan ke satu link fisik berdasarkan hash aliran L2/L3/L4 agar tidak mengalami *packet reordering*.
- **Opsi C:** Switch LACP sengaja menghindari pembagian per-bit atau per-paket round-robin karena dapat memicu packet reordering yang menurunkan throughput TCP.
- **Opsi E:** Di mata STP, satu port-channel LACP diperlakukan sebagai satu antarmuka logis tunggal sehingga tidak diblokir sebagai loop.

**Poin Kunci Ujian:** Agregasi LACP memperbesar kapasitas agregat untuk **banyak aliran (multi-flow)**, tetapi satu sesi tunggal dibatasi kecepatan satu tautan fisik anggotanya akibat *flow-based hashing*.
MD,
        'source_ref' => 'IEEE 802.1AX / 802.3ad Link Aggregation Standard',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Portal aplikasi survei membutuhkan load balancer di depan klaster server untuk membelokkan permintaan berpola path URL /api/statistik/* ke server backend analitik khusus dan pola /assets/* ke server statis, sekaligus menyisipkan session cookie agar pengguna tetap terarah ke node yang sama. Jenis load balancer beserta konfigurasi paling sesuai untuk kebutuhan tersebut adalah...',
        'options' => [
            'A' => 'Load Balancer Layer 4 mode Direct Server Return, karena mampu membaca pola URI HTTP dan menyisipkan cookie sesi tanpa melakukan dekripsi sesi TLS.',
            'B' => 'DNS Round-Robin pada server DNS otoritatif, karena resolver DNS dapat memeriksa path URL /api/statistik/* sebelum mengembalikan alamat IP server backend.',
            'C' => 'Load Balancer Layer 7 dengan terminasi TLS di reverse proxy, karena perutean berbasis path URI serta penyisipan cookie menuntut inspeksi header HTTP.',
            'D' => 'Router OSPF internal dengan Equal-Cost Multi-Path, karena protokol routing Layer 3 mampu memisahkan trafik berdasarkan isi parameter cookie HTTP pengguna.',
            'E' => 'Reverse Proxy L4 berbasis IPVS dengan algoritma Least Connections, karena penjadwalan sesi TCP mampu membaca path URI HTTP serta menyisipkan cookie sesi backend.',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Kebutuhan merutekan permintaan berdasarkan **URL Path** (`/api/statistik/*` vs `/assets/*`) dan menyisipkan/membaca **HTTP Cookie** berada sepenuhnya pada **Layer 7 (Application Layer)**. Karena lalu lintas web modern dienkripsi dengan HTTPS/TLS, **Load Balancer Layer 7** (seperti Nginx, HAProxy, Envoy, atau ALB) wajib melakukan **TLS Termination** (atau *TLS re-encryption*) agar mampu membaca serta memodifikasi header HTTP tersebut sebelum meneruskannya ke pool backend yang sesuai.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Load Balancer Layer 4 (berbasis IP dan Port TCP/UDP, termasuk mode DSR) tidak membuka enkripsi TLS dan buta terhadap URL path maupun cookie HTTP.
- **Opsi B:** DNS hanya menerjemahkan nama domain host (mis. `portal.bps.go.id`), sama sekali tidak menerima informasi path URL `/api/statistik/*` ataupun HTTP cookie.
- **Opsi D:** ECMP OSPF hanya melihat header IP/L4 (IP dan port) untuk hashing jalur antar-router, tidak menginspeksi header aplikasi HTTP.
- **Opsi E:** IPVS Layer 4 hanya mengarahkan paket berdasar alamat IP dan nomor port TCP/UDP tanpa dekripsi TLS; penjadwalan koneksi L4 tidak dapat membaca path URI maupun menyisipkan cookie HTTP.

**Poin Kunci Ujian:** Perutean berbasis URL/Host/Header/Cookie HTTP menuntut **Load Balancer Layer 7 + TLS Termination**; L4 hanya melihat pasangan IP dan Port.
MD,
        'source_ref' => 'NGINX / HAProxy Architecture & Cloud Load Balancing Guide',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Pada satu segmen jaringan broadcast Ethernet, empat router OSPF dikonfigurasi dengan prioritas interface R1=200, R2=100, R3=1, dan R4=0. Semula R1 terpilih menjadi Designated Router (DR) dan R2 menjadi BDR. Saat R1 dimatikan untuk pemeliharaan, jaringan tetap berjalan normal, lalu 15 menit kemudian R1 dinyalakan kembali tanpa gangguan pada R2 dan R3. Router manakah yang kini memegang peran DR dan mengapa?',
        'options' => [
            'A' => 'R1 langsung merebut kembali jabatan DR seketika setelah interface-nya aktif karena memiliki nilai prioritas interface 200 tertinggi di segmen.',
            'B' => 'R4 otomatis terpilih sebagai DR baru menggantikan R1 karena prioritas nol dimaknai protokol OSPF sebagai router koordinator utama jaringan.',
            'C' => 'Segmen Ethernet tersebut berada tanpa DR maupun BDR sama sekali sampai seluruh keempat router di-restart serentak untuk pemilihan ulang LSA.',
            'D' => 'R3 langsung melompat menjadi DR melewati R2 karena OSPF mengutamakan router berprioritas default 1 saat terjadi pemulihan router yang sempat mati.',
            'E' => 'R2 tetap mempertahankan peran sebagai DR (dan R3 menjadi BDR baru) karena proses pemilihan DR/BDR pada protokol OSPF bersifat non-preemptive.',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Dalam OSPF pada segmen multi-access (*Broadcast/NBMA*), pemilihan **DR (Designated Router)** dan **BDR (Backup Designated Router)** bersifat **non-preemptive** untuk menjaga stabilitas topologi dan mencegah penghitungan ulang SPF tanpa alasan mendesak. Ketika R1 (DR) mati, R2 (BDR) langsung dipromosikan menjadi **DR**, dan router eligible berikutnya (R3, prioritas 1) terpilih menjadi **BDR**. R4 memiliki prioritas `0` yang berarti tidak pernah berhak menjadi DR/BDR (*DROTHER* permanen). Ketika R1 hidup kembali, R1 tetap tunduk sebagai DROTHER selama R2 masih aktif.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Berbeda dari VRRP (yang mendukung preemption default), OSPF DR election **tidak preemptive**; kembalinya router berprioritas lebih tinggi tidak menggulingkan DR aktif.
- **Opsi B:** Nilai `ospf priority 0` justru menandai router **tidak memenuhi syarat (ineligible)** untuk ikut pemilihan DR maupun BDR.
- **Opsi C:** Selama BDR (R2) aktif saat R1 mati, segmen langsung memiliki DR baru tanpa kehilangan koordinator LSA maupun butuh restart serentak.
- **Opsi D:** Saat DR mati, BDR yang ada (R2) selalu naik menjadi DR terlebih dahulu sebelum BDR baru dipilih dari para DROTHER eligible (R3).

**Poin Kunci Ujian:** Pemilihan DR/BDR OSPF bersifat **non-preemptive**, sedangkan prioritas `0` membuat router tidak dapat dipilih menjadi DR maupun BDR.
MD,
        'source_ref' => 'RFC 2328 Section 7.3 & 9.4 (OSPF Designated Router Election)',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sebuah kantor perwakilan BPS provinsi merencanakan peremajaan ruang server dengan ruang rak terbatas dan anggaran bertahap, dimulai dari klaster virtualisasi 3 node server x86 yang mudah ditambah kapasitas CPU serta disk-nya secara linier tanpa membeli jaringan Fibre Channel terpisah. Bagaimana perbandingan arsitektur yang paling akurat antara Hyperconverged Infrastructure (HCI) dan arsitektur Three-Tier tradisional (Server + FC Switch + SAN Array)?',
        'options' => [
            'A' => 'HCI menyatukan komputasi, virtualisasi, dan storage lokal via software-defined storage agar tumbuh linier, sedangkan Three-Tier memisahkan SAN agar CPU dan kapasitas disk berskala mandiri.',
            'B' => 'Three-Tier tradisional menggabungkan disk lokal dan virtualisasi ke satu pool storage lewat jaringan Ethernet, sedangkan HCI mewajibkan switch Fibre Channel eksternal.',
            'C' => 'HCI tidak mampu mentoleransi kegagalan satu node fisik karena disk lokal bersifat terisolasi penuh, sedangkan Three-Tier wajib menduplikasi seluruh node komputasi guna menjaga akses storage.',
            'D' => 'Three-Tier selalu lebih hemat ruang rak dan investasi awal bagi klaster kecil 3 node karena controller SAN eksternal menggantikan kebutuhan lisensi hypervisor maupun jaringan Ethernet cepat.',
            'E' => 'HCI memisahkan penuh kapasitas disk dari node virtualisasi sehingga kapasitas penyimpanan tumbuh linier secara mandiri tanpa perlu menambah node komputasi maupun lisensi prosesor.',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
**Hyperconverged Infrastructure (HCI)** (seperti VMware vSAN, Nutanix, atau Proxmox Ceph) mengintegrasikan komponen komputasi (CPU/RAM), hypervisor, jaringan virtual, dan **Software-Defined Storage (SDS)** dari disk lokal di setiap node x86 ke dalam satu pool terdistribusi, sehingga jauh lebih ringkas (*footprint* kecil) dan mudah ditambah node satu per satu (*scale-out*). Sebaliknya, **Three-Tier (Compute - Storage Network - SAN Array)** memisahkan node server dari storage array eksternal; lebih kompleks dan butuh investasi awal SAN/FC switch, tetapi sangat unggul saat organisasi perlu menambah kapasitas storage besar tanpa menambah lisensi/node CPU (atau sebaliknya).

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Definisi keduanya tertukar; justru Three-Tier memakai jaringan SAN/FC terpisah, sedangkan HCI memvirtualisasi disk lokal tiap node lewat jaringan Ethernet antar-node.
- **Opsi C:** HCI justru mereplikasi blok data antar-node (misal Replication Factor 2 atau 3 / Erasure Coding) sehingga tetap beroperasi normal bila satu node fisik mati tanpa kehilangan akses storage.
- **Opsi D:** Three-Tier menuntut ruang rak tambahan untuk sepasang SAN switch dan controller array SAN terpisah serta tetap membutuhkan hypervisor maupun jaringan Ethernet, sehingga investasi awal untuk 3 node lebih besar dibanding HCI.
- **Opsi E:** Kemampuan menskalakan disk secara terpisah tanpa menambah node prosesor merupakan keunggulan **Three-Tier (disaggregated storage)**, bukan HCI di mana kapasitas disk dan komputasi umumnya bertambah berpasangan per node.

**Poin Kunci Ujian:** HCI = konvergensi komputasi + *software-defined storage* terdistribusi (ringkas, scale-out linier); Three-Tier = komputasi dan SAN terpisah (skalabilitas CPU vs disk independen).
MD,
        'source_ref' => 'Gartner / NIST Data Center Infrastructure Architecture Reference',
        'difficulty' => 'sulit',
    ],

    // ==================== SESSION 5 (17 soal): Teknis Mendalam, Kalkulasi & Troubleshooting ====================
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah kantor BPS memperoleh blok alamat 172.20.16.0/22 untuk dialokasikan memakai metode VLSM berurutan dari kebutuhan host valid terbesar ke terkecil: (1) Unit Pengolahan 200 host, (2) Unit Diseminasi 100 host, (3) Unit Aplikasi Server 63 host, dan (4) Unit Manajemen OOB 25 host. Berapakah alamat subnet CIDR untuk Unit Aplikasi Server, Unit Manajemen OOB, serta sisa alamat IP yang belum terpakai dari blok /22 tersebut?',
        'options' => [
            'A' => 'Unit Aplikasi 172.20.17.128/26, Unit Manajemen OOB 172.20.17.192/27, dengan sisa ruang belum terpakai sebanyak 544 alamat IP.',
            'B' => 'Unit Aplikasi 172.20.17.128/25, Unit Manajemen OOB 172.20.18.0/26, dengan sisa ruang belum terpakai sebanyak 448 alamat IP.',
            'C' => 'Unit Aplikasi 172.20.17.128/25, Unit Manajemen OOB 172.20.18.0/27, dengan sisa ruang belum terpakai sebanyak 480 alamat IP.',
            'D' => 'Unit Aplikasi 172.20.17.128/25, Unit Manajemen OOB 172.20.18.0/27, dengan sisa ruang belum terpakai sebanyak 224 alamat IP.',
            'E' => 'Unit Aplikasi 172.20.17.128/26, Unit Manajemen OOB 172.20.18.0/27, dengan sisa ruang belum terpakai sebanyak 512 alamat IP.',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Blok awal `172.20.16.0/22` memiliki `2^(32 - 22) = 2^10 = 1.024` total alamat IP (`172.20.16.0` s.d. `172.20.19.255`). Alokasi VLSM wajib disusun dari kebutuhan terbesar dan memperhatikan batas valid `2^h - 2`:
1. **Unit Pengolahan (200 host):** `2^8 - 2 = 254 >= 200` -> `/24` (256 IP): `172.20.16.0/24` (`.16.0`–`.16.255`).
2. **Unit Diseminasi (100 host):** `2^7 - 2 = 126 >= 100` -> `/25` (128 IP): `172.20.17.0/25` (`.17.0`–`.17.127`).
3. **Unit Aplikasi Server (63 host):** Hati-hati jebakan! Prefix `/26` hanya menyediakan `2^6 - 2 = 62` host valid (`62 < 63`, kurang 1 IP!). Maka wajib menggunakan `/25` (`126` host valid, 128 IP): **`172.20.17.128/25`** (`.17.128`–`.17.255`).
4. **Unit Manajemen OOB (25 host):** `2^5 - 2 = 30 >= 25` -> `/27` (32 IP): **`172.20.18.0/27`** (`.18.0`–`.18.31`).

Total IP terpakai = `256 + 128 + 128 + 32 = 544` IP.
Sisa IP belum terpakai = `1.024 - 544 = 480` IP (`172.20.18.32` s.d. `172.20.19.255`).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Terjebak lupa mengurangi `- 2` (Network & Broadcast) untuk 63 host sehingga memakai `/26` (hanya 62 host valid, kurang 1 IP) dan menghitung sisa `1.024 - 480 = 544`.
- **Opsi B:** Berlebihan mengalokasikan `/26` (62 host) untuk Unit Manajemen OOB yang hanya butuh 25 host (cukup `/27`), sehingga sisa turun menjadi 448 IP.
- **Opsi D:** Subnet kedua prefix-nya benar, tetapi salah mengira total IP `/22` adalah `768` atau salah mengurangkan `544` menjadi `224` IP.
- **Opsi E:** Salah memakai `/26` untuk 63 host dan menyisakan celah fragmentasi di `.17.192/26` serta salah menghitung total sisa IP.

**Poin Kunci Ujian:** Selalu uji kebutuhan host terhadap `2^h - 2 >= host_diminta`; kebutuhan `63` host tidak muat di `/26` (`62` valid) sehingga wajib naik ke `/25`.
MD,
        'source_ref' => 'RFC 1878 & Teknik Subnetting VLSM IPv4',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah router distribusi di BPS Provinsi menerima empat rute jaringan kantor cabang berikut: 10.64.26.0/24, 10.64.27.0/24, 10.64.28.0/24, dan 10.64.29.0/24. Administrator ingin meringkas keempat rute tersebut ke dalam tepat satu (1) summary route paling spesifik tanpa melewatkan satu pun dari keempat subnet itu. Prefix CIDR dan subnet mask mana yang benar?',
        'options' => [
            'A' => '10.64.24.0/21 dengan subnet mask 255.255.248.0 yang mencakup blok oktet ketiga dari 24 hingga 31.',
            'B' => '10.64.26.0/22 dengan subnet mask 255.255.252.0 yang mencakup blok oktet ketiga dari 26 hingga 29.',
            'C' => '10.64.24.0/22 dengan subnet mask 255.255.252.0 yang mencakup blok oktet ketiga dari 24 hingga 27.',
            'D' => '10.64.28.0/22 dengan subnet mask 255.255.252.0 yang mencakup blok oktet ketiga dari 28 hingga 31.',
            'E' => '10.64.16.0/20 dengan subnet mask 255.255.240.0 yang mencakup blok oktet ketiga dari 16 hingga 31.',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Konversikan oktet ketiga keempat subnet ke dalam bentuk biner 8-bit untuk mencari bit awal yang sama (*common prefix*):
- `26` = `0001 1010`
- `27` = `0001 1011`
- `28` = `0001 1100`
- `29` = `0001 1101`
Perhatikan bahwa bit ke-6 pada oktet ketiga berbeda (`0` pada 26–27, `1` pada 28–29). Bit yang identik di oktet ketiga hanya **5 bit pertama** (`0001 1xxx`).
- Panjang prefix total = `8 + 8 + 5 = /21`.
- Alamat jaringan dasar (set bit sisa menjadi 0) = `0001 1000` = **`24`** -> **`10.64.24.0/21`**.
- Subnet mask `/21` = `255.255.248.0` (ukuran blok oktet ketiga = `256 - 248 = 8`, mencakup `.24.0` s.d. `.31.255`).

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Jebakan klasik mengira 4 buah `/24` selalu bisa diringkas menjadi `/22`. Angka `26` bukan kelipatan `4` sehingga `10.64.26.0/22` bukan alamat network yang valid secara biner.
- **Opsi C:** `10.64.24.0/22` hanya mencakup `.24` hingga `.27`, sehingga `.28.0/24` dan `.29.0/24` tidak tercakup dan tidak terjangkau.
- **Opsi D:** `10.64.28.0/22` hanya mencakup `.28` hingga `.31`, sehingga `.26.0/24` dan `.27.0/24` tertinggal di luar ringkasan.
- **Opsi E:** `10.64.16.0/20` memang mencakup keempat jaringan, tetapi tidak paling spesifik karena melebar jauh hingga meliputi `.16` s.d. `.31` (16 blok `/24` dibanding 8 blok `/24` pada `/21`).

**Poin Kunci Ujian:** Supernetting CIDR wajib memeriksa **kesamaan bit biner** dan perataan kelipatan blok (`2^n`), bukan sekadar menghitung jumlah subnet `/24`.
MD,
        'source_ref' => 'RFC 4632 (CIDR) & Route Summarization Analysis',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Tabel routing pada sebuah router gateway BPS memuat entri berikut:\n0.0.0.0/0 -> 203.0.113.1 (Static, AD 1, Metric 0)\n10.40.0.0/16 -> 192.168.1.2 (OSPF, AD 110, Metric 10)\n10.40.128.0/17 -> 192.168.1.3 (OSPF, AD 110, Metric 20)\n10.40.160.0/19 -> 192.168.1.4 (BGP, AD 20, Metric 100)\n10.40.160.0/20 -> 192.168.1.5 (RIP, AD 120, Metric 4)\n10.40.176.0/21 -> 192.168.1.6 (OSPF, AD 110, Metric 5)\nApabila datang paket dengan alamat IP tujuan 10.40.172.55, ke alamat next-hop manakah paket diteruskan dan apa alasannya?",
        'options' => [
            'A' => 'Ke 203.0.113.1 karena rute Static memiliki Administrative Distance terkecil (AD 1) dibandingkan OSPF, BGP, maupun RIP di dalam tabel routing.',
            'B' => 'Ke 192.168.1.4 karena prefix /19 merupakan jaringan berjenis BGP dengan nilai Administrative Distance paling unggul (AD 20) di antara rute dinamis.',
            'C' => 'Ke 192.168.1.6 karena prefix /21 merupakan subnet mask terpanjang pada tabel tersebut dan nilai Metric OSPF-nya lebih kecil daripada BGP.',
            'D' => 'Ke 192.168.1.5 karena prefix /20 (10.40.160.0–10.40.175.255) cocok dengan IP tujuan dan mengalahkan rute lebih pendek tanpa terpengaruh AD.',
            'E' => 'Ke 192.168.1.2 karena OSPF pada prefix /16 memiliki biaya Metric paling kecil di antara seluruh rute OSPF yang mencakup alamat 10.40.172.55.',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Saat melakukan *packet forwarding*, router selalu mengevaluasi kecocokan **Longest-Prefix Match (LPM)** — yakni prefix dengan jumlah bit mask terpanjang yang cocok dengan IP tujuan (`10.40.172.55`), **bukan** berdasarkan Administrative Distance (AD) atau Metric antar-prefix yang berbeda! Mari uji kecocokan oktet ketiga (`172`):
- `0.0.0.0/0` -> cocok (0 bit)
- `10.40.0.0/16` -> cocok (16 bit)
- `10.40.128.0/17` (`128–255`) -> cocok (17 bit)
- `10.40.160.0/19` (ukuran blok `32`: `160–191`) -> cocok (19 bit)
- `10.40.160.0/20` (ukuran blok `16`: `160–175`) -> **cocok (20 bit!)** -> Next-hop **`192.168.1.5`**
- `10.40.176.0/21` (ukuran blok `8`: `176–183`) -> **TIDAK cocok** (`172 < 176`).
Jadi pemenang LPM adalah `/20` (`192.168.1.5`) walaupun berasal dari RIP (AD 120).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** AD hanya digunakan saat memasukkan rute ke dalam RIB untuk *prefix yang persis sama*; saat meneruskan paket di FIB, `/0` kalah oleh prefix yang lebih spesifik.
- **Opsi B:** `/19` kalah panjang dibanding `/20` (`19 < 20`), dan AD 20 BGP tidak mengungguli LPM `/20`.
- **Opsi C:** `/21` memang paling panjang di daftar, namun rentangnya adalah `.176.0`–`.183.255` sehingga tidak mencakup `.172.55`.
- **Opsi E:** `/16` kalah spesifik terhadap `/17`, `/19`, dan `/20`; metric OSPF tidak membandingkan prefix yang berbeda panjang.

**Poin Kunci Ujian:** Aturan emas router forwarding = **Longest-Prefix Match (mask terpanjang yang cocok)** selalu mengalahkan Administrative Distance maupun Metric antar-prefix berbeda.
MD,
        'source_ref' => 'RFC 1812 (Requirements for IPv4 Routers) & Routing Table Lookup',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah server mengirimkan paket IPv4 berukuran total 3.400 byte (header IPv4 standar 20 byte tanpa opsi dan payload data 3.380 byte) dengan flag Don\'t Fragment (DF) bernilai 0. Paket tersebut harus melewati tautan WAN yang memiliki MTU 1.400 byte. Berapakah jumlah fragmen, ukuran total masing-masing fragmen dalam byte, serta nilai Fragment Offset pada fragmen terakhir?',
        'options' => [
            'A' => '3 fragmen berukuran total 1.400 byte, 1.400 byte, dan 640 byte dengan nilai Fragment Offset pada fragmen terakhir sebesar 345 (MF = 0).',
            'B' => '3 fragmen berukuran total 1.400 byte, 1.400 byte, dan 600 byte dengan nilai Fragment Offset pada fragmen terakhir sebesar 350 (MF = 0).',
            'C' => '3 fragmen berukuran total 1.396 byte, 1.396 byte, dan 648 byte dengan nilai Fragment Offset pada fragmen terakhir sebesar 2.752 (MF = 1).',
            'D' => '3 fragmen berukuran total 1.380 byte, 1.380 byte, dan 680 byte dengan nilai Fragment Offset pada fragmen terakhir sebesar 340 (MF = 0).',
            'E' => '3 fragmen berukuran total 1.396 byte, 1.396 byte, dan 648 byte dengan nilai Fragment Offset pada fragmen terakhir sebesar 344 (MF = 0).',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Berdasarkan **RFC 791 (IPv4 Fragmentation)**, setiap fragmen membawa header IPv4 (`20 byte`) dan payload seluruh fragmen kecuali fragmen terakhir **wajib merupakan kelipatan 8 byte** (karena field `Fragment Offset` dihitung dalam unit 8-byte):
1. Maksimum ruang payload pada MTU `1.400 byte` = `1.400 - 20 = 1.380 byte`.
2. `1.380 / 8 = 172,5` (bukan kelipatan 8). Kelipatan 8 terbesar `<= 1.380` adalah `172 × 8 = 1.376 byte`.
3. Total ukuran tiap fragmen penuh = `1.376 + 20 = 1.396 byte`.
4. Rincian 3 fragmen dari payload `3.380 byte`:
   - **Fragmen 1:** payload `1.376` (total **`1.396 byte`**), `MF = 1`, `Offset = 0 / 8 = 0`.
   - **Fragmen 2:** payload `1.376` (total **`1.396 byte`**), `MF = 1`, `Offset = 1.376 / 8 = 172`.
   - **Fragmen 3:** sisa payload `3.380 - 2.752 = 628` (total `628 + 20` = **`648 byte`**), `MF = 0`, `Offset = 2.752 / 8` = **`344`**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Lupa aturan kelipatan 8 byte sehingga memakai payload `1.380 byte` per fragmen (`1.380` tidak habis dibagi 8).
- **Opsi B:** Langsung membagi total paket `3.400` (`1.400 + 1.400 + 600`) tanpa menambah header 20 byte pada fragmen ke-2 dan ke-3 serta mengabaikan aturan kelipatan 8 byte.
- **Opsi C:** Ukuran fragmen benar, tetapi salah menuliskan nilai Offset dalam satuan byte mentah (`2.752` alih-alih dibagi 8 = `344`) serta salah menetapkan `MF = 1` pada fragmen terakhir.
- **Opsi D:** Tertukar antara perhitungan MTU IPv4 dan TCP MSS sehingga memotong header 40 byte per fragmen.

**Poin Kunci Ujian:** Payload tiap fragmen non-terakhir IPv4 = kelipatan 8 terbesar `<= (MTU - 20)`, setiap fragmen ditambah header 20 byte, `Offset = byte_awal / 8`, dan `MF = 0` di fragmen akhir.
MD,
        'source_ref' => 'RFC 791 (Internet Protocol) — IPv4 Fragmentation',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah storage array server basis data menggunakan 8 buah SSD Enterprise identik @ 1 TB, di mana setiap SSD sanggup melayani maksimal 10.000 IOPS (total kemampuan mentah 8 disk = 80.000 IOPS). Beban aplikasi OS tercatat sebesar 50.000 IOPS dengan komposisi 60% Read dan 40% Write. Apabila membandingkan konfigurasi RAID 5 (write penalty 4) dan RAID 10 (write penalty 2), bagaimana kapasitas usable dan beban IOPS backend keduanya?',
        'options' => [
            'A' => 'RAID 5 memberi 6 TB usable dengan beban backend 70.000 IOPS (lulus), sedangkan RAID 10 memberi 4 TB usable dengan beban 110.000 IOPS (overload).',
            'B' => 'RAID 10 memberi 4 TB usable berbeban 70.000 IOPS (di bawah batas 80.000), sedangkan RAID 5 memberi 7 TB usable berbeban 110.000 IOPS (overload).',
            'C' => 'RAID 5 memberi 6 TB usable dengan beban backend 90.000 IOPS (overload), sedangkan RAID 10 memberi 2 TB usable dengan beban 50.000 IOPS (lulus).',
            'D' => 'RAID 5 memberi 7 TB usable dengan beban backend tepat 50.000 IOPS (lulus), sedangkan RAID 10 memberi 4 TB usable dengan beban 50.000 IOPS (lulus).',
            'E' => 'RAID 5 memberi 7 TB usable dengan beban backend 150.000 IOPS (overload), sedangkan RAID 10 memberi 4 TB usable dengan beban 90.000 IOPS (overload).',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Dari permintaan OS total `50.000 IOPS` (60% Read, 40% Write):
- Read IOPS OS = `0,60 × 50.000 = 30.000 IOPS`
- Write IOPS OS = `0,40 × 50.000 = 20.000 IOPS`
- Batas kemampuan array (8 SSD × 10.000 IOPS) = **`80.000 IOPS`**.

Hitung beban fisik (*backend disk IOPS*) dengan rumus `Read + (Write × Write_Penalty)`:
1. **RAID 10 (8 × 1 TB):**
   - Usable = `(N / 2) × 1 TB = (8 / 2) × 1 TB` = **`4 TB`**
   - Backend IOPS (write penalty = 2) = `30.000 + (20.000 × 2) = 30.000 + 40.000` = **`70.000 IOPS`** (`<= 80.000`, memenuhi beban!).
2. **RAID 5 (8 × 1 TB):**
   - Usable = `(N - 1) × 1 TB = (8 - 1) × 1 TB` = **`7 TB`**
   - Backend IOPS (write penalty = 4) = `30.000 + (20.000 × 4) = 30.000 + 80.000` = **`110.000 IOPS`** (`> 80.000`, **overload / bottleneck**!).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menukar kapasitas RAID 6 (6 TB) ke RAID 5 dan membalik angka IOPS RAID 10 vs RAID 5.
- **Opsi C:** Salah menghitung kapasitas RAID 5 (`N-2`) maupun RAID 10 (`N/4`), serta memakai faktor penalti yang keliru.
- **Opsi D:** Lupa memperhitungkan *write penalty* RAID sama sekali sehingga menyamakan backend IOPS dengan 50.000 IOPS dari OS.
- **Opsi E:** Menggunakan write penalty 6 (milik RAID 6, `30k + 120k = 150k`) pada RAID 5 dan write penalty 3 pada RAID 10.

**Poin Kunci Ujian:** Rumus wajib RAID IOPS: `Backend IOPS = Read + (Write × Penalty)`, dengan penalty **RAID 1/10 = 2**, **RAID 5 = 4**, **RAID 6 = 6**.
MD,
        'source_ref' => 'SNIA RAID Performance & Enterprise Storage Sizing',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Audit energi pusat data mencatat total konsumsi daya fasilitas (Total Facility Power) sebesar 180 kW dengan nilai Power Usage Effectiveness (PUE) terukur sebesar 1,50. Apabila seluruh daya listrik peralatan TI (IT Load) pada akhirnya dilepaskan sebagai energi panas di ruang server (konversi 1 kW = 3.412 BTU/jam), berapakah nilai IT Load, daya infrastruktur non-TI, serta beban panas peralatan TI yang harus dibuang sistem pendingin?',
        'options' => [
            'A' => 'IT Load sebesar 180 kW, daya infrastruktur non-TI sebesar 90 kW, dan beban panas peralatan TI sebesar 614.160 BTU/jam.',
            'B' => 'IT Load sebesar 60 kW, daya infrastruktur non-TI sebesar 120 kW, dan beban panas peralatan TI sebesar 204.720 BTU/jam.',
            'C' => 'IT Load sebesar 120 kW, daya infrastruktur non-TI sebesar 60 kW, dan beban panas peralatan TI sebesar 614.160 BTU/jam.',
            'D' => 'IT Load sebesar 120 kW, daya infrastruktur non-TI sebesar 60 kW, dan beban panas peralatan TI sebesar 409.440 BTU/jam.',
            'E' => 'IT Load sebesar 90 kW, daya infrastruktur non-TI sebesar 90 kW, dan beban panas peralatan TI sebesar 307.080 BTU/jam.',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Menggunakan definisi resmi **The Green Grid / ISO/IEC 30134-2**:
- `PUE = Total Facility Power / IT Equipment Power`
- `1,50 = 180 kW / IT Load` -> **`IT Load = 180 / 1,50 = 120 kW`**.
- Daya non-TI (chiller, CRAC, rugi-rugi UPS/PDU, lampu) = `Total Facility Power - IT Load = 180 - 120` = **`60 kW`**.
- Beban panas dari peralatan TI (`1 kW = 3.412 BTU/jam`) = `120 kW × 3.412 BTU/jam` = **`409.440 BTU/jam`**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Keliru menganggap angka 180 kW sebagai IT Load (sehingga `180 × 3.412 = 614.160 BTU/jam`) dan mengasumsikan daya non-TI 50% (90 kW).
- **Opsi B:** Terbalik menukar hasil IT Load (120 kW) dengan daya non-TI (60 kW) lalu menghitung BTU dari angka 60 kW.
- **Opsi C:** Benar mencari IT Load 120 kW dan non-TI 60 kW, tetapi salah mengalikan `3.412 BTU/jam` dengan total daya fasilitas 180 kW alih-alih IT Load 120 kW.
- **Opsi E:** Salah menafsirkan PUE 1,50 sebagai pembagian daya 50:50 antara IT Load dan non-TI (masing-masing 90 kW).

**Poin Kunci Ujian:** `IT Load = Total Facility Power / PUE`; `Non-IT Power = Total - IT Load`; `Beban Panas IT (BTU/jam) = IT Load (kW) × 3.412`.
MD,
        'source_ref' => 'ISO/IEC 30134-2 (PUE) & ASHRAE TC 9.9 Data Center Thermal Guidelines',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Arsitektur layanan web pengumpulan data menggunakan 1 unit Core Router tunggal (ketersediaan 99,9%) yang terhubung seri dengan klaster 2 unit Web Server paralel aktif-aktif (masing-masing memiliki ketersediaan 99,0%). Berapakah nilai ketersediaan (availability) sistem total dan estimasi downtime tahunan (asumsikan 1 tahun = 365 hari = 525.600 menit)?',
        'options' => [
            'A' => 'Ketersediaan total 99,89% dengan estimasi downtime sekitar 578 menit per tahun.',
            'B' => 'Ketersediaan total 99,00% dengan estimasi downtime sekitar 5.256 menit per tahun.',
            'C' => 'Ketersediaan total 97,91% dengan estimasi downtime sekitar 10.985 menit per tahun.',
            'D' => 'Ketersediaan total 99,99% dengan estimasi downtime sekitar 53 menit per tahun.',
            'E' => 'Ketersediaan total 98,90% dengan estimasi downtime sekitar 5.776 menit per tahun.',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Hitung ketersediaan subsistem paralel terlebih dahulu, lalu kalikan dengan komponen seri:
1. **Klaster 2 Web Server paralel (masing-masing `0,99`):**
   `A_web = 1 - (1 - 0,99) × (1 - 0,99) = 1 - (0,01 × 0,01) = 1 - 0,0001 = 0,9999` (`99,99%`).
2. **Gabungan seri dengan 1 Core Router (`0,999`):**
   `A_total = 0,999 × 0,9999 = 0,999 × (1 - 0,0001) = 0,999 - 0,0000999 = 0,9989001` ≈ **`99,89%`**.
3. **Downtime tahunan:**
   `(1 - 0,9989001) × 525.600 menit = 0,0010999 × 525.600 = 578,11 menit` ≈ **`578 menit`** (sekitar 9,64 jam/tahun).

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Sekadar mengambil komponen dengan ketersediaan terendah (`99,00%`) tanpa menghitung efek redundansi paralel dan perkalian seri.
- **Opsi C:** Menghitung ketiga perangkat secara seri semua (`0,999 × 0,99 × 0,99 = 0,9791`), mengabaikan bahwa kedua Web Server bersifat paralel aktif-aktif.
- **Opsi D:** Jebakan *Single Point of Failure (SPOF)*: hanya melihat klaster Web Server paralel (`99,99%` -> 52,56 menit) dan melupakan bahwa Core Router tunggal seri membatasi ketersediaan total!
- **Opsi E:** Menghitung seri `0,999 × 0,99 = 0,98901` seolah-olah hanya terdapat satu Web Server saja.

**Poin Kunci Ujian:** Komponen **paralel**: `1 - Π(1 - Ai)`; komponen **seri**: `Π Ai`. Satu komponen seri tunggal menjadi pembatas (*SPOF*) seluruh sistem.
MD,
        'source_ref' => 'Uptime Institute / Reliability Engineering (Series-Parallel Availability)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah koneksi transfer data antar pusat data melalui tautan WAN berkapasitas 1 Gbps mencatat Round-Trip Time (RTT) stabil 40 ms tanpa packet loss. Namun karena fitur TCP Window Scaling (RFC 7323) nonaktif pada salah satu sisi server, ukuran TCP Receive Window tertahan pada nilai maksimum 64 KB (65.536 byte). Berapakah perkiraan throughput maksimum satu koneksi TCP tersebut serta ukuran minimum jendela (Bandwidth-Delay Product) agar link 1 Gbps terpakai penuh (1 Mbps = 1.000.000 bps)?',
        'options' => [
            'A' => 'Throughput maksimum sekitar 1,64 Mbps dan membutuhkan jendela BDP minimum sebesar 40 MB.',
            'B' => 'Throughput maksimum sekitar 1,31 Mbps dan membutuhkan jendela BDP minimum sebesar 500 KB.',
            'C' => 'Throughput maksimum sekitar 13,11 Mbps dan membutuhkan jendela BDP minimum sebesar 5 MB.',
            'D' => 'Throughput maksimum sekitar 26,21 Mbps dan membutuhkan jendela BDP minimum sebesar 2,5 MB.',
            'E' => 'Throughput maksimum tetap penuh 1.000 Mbps selama tingkat packet loss jaringan bernilai nol persen.',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Kecepatan maksimum satu aliran TCP dibatasi oleh rasio ukuran jendela penerima (*Receive Window*) terhadap RTT:
1. **Konversi jendela ke bit:** `65.536 byte × 8 bit/byte = 524.288 bit`.
2. **Throughput maksimum:** `524.288 bit / 0,040 detik = 13.107.200 bps` ≈ **`13,11 Mbps`** (jauh di bawah kapasitas pipa 1.000 Mbps!).
3. **Bandwidth-Delay Product (BDP) untuk 1 Gbps pada RTT 40 ms:**
   `BDP = 1.000.000.000 bps × 0,040 detik = 40.000.000 bit = 40.000.000 / 8` = **`5.000.000 byte (5 MB)`**.
Karena ukuran BDP 5 MB jauh melampaui batas 64 KB, mengaktifkan **TCP Window Scaling (RFC 7323)** wajib dilakukan.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Lupa mengalikan `65.536 byte` dengan `8` bit (`65.536 / 0,040 = 1,64 Mbps`) serta lupa membagi `40.000.000 bit` dengan `8` pada BDP (`40 MB`).
- **Opsi B:** Kesalahan konversi desimal milidetik (`40 ms` dihitung `0,4 detik`, menghasilkan angka meleset sepuluh kali lipat).
- **Opsi D:** Salah memakai waktu tunda satu arah (*one-way delay* `20 ms = 0,02 detik`) alih-alih RTT penuh (`40 ms`) saat menghitung throughput dan BDP.
- **Opsi E:** Meskipun packet loss 0%, pengirim TCP dilarang mengirim data melampaui `Receive Window` sebelum ACK dari penerima kembali, sehingga link 1 Gbps tetap tidak bisa penuh.

**Poin Kunci Ujian:** `Max TCP Throughput = Window (bit) / RTT (s)`; `BDP = Bandwidth (bps) × RTT (s) / 8 (byte)`. Tanpa Window Scaling, TCP mentok di 64 KB.
MD,
        'source_ref' => 'RFC 7323 (TCP Extensions for High Performance) & BDP Calculation',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Untuk mempercepat waktu muat halaman awal, seorang administrator ingin mengaktifkan fitur TLS 1.3 0-RTT (Early Data) secara global di Nginx Reverse Proxy, termasuk untuk endpoint transaksi POST /api/kuesioner/submit. Tim keamanan menolak penerapan 0-RTT pada endpoint POST tersebut. Alasan teknis utama yang mendasari penolakan tersebut adalah...',
        'options' => [
            'A' => 'Mode TLS 1.3 0-RTT menurunkan versi enkripsi seluruh koneksi secara permanen menjadi TLS 1.1 sehingga payload POST hanya memakai hash SHA-1 yang rentan.',
            'B' => 'Data awal TLS 1.3 0-RTT tidak memiliki perlindungan replay attack sehingga penyerang dapat mengirim ulang muatan payload POST secara berulang.',
            'C' => 'TLS 1.3 membutuhkan tiga kali putaran jabat tangan tambahan dibanding TLS 1.2 sehingga endpoint POST sering mengalami timeout saat mengirim payload JSON.',
            'D' => 'Fitur 0-RTT membatalkan validasi sertifikat server di sisi klien sepanjang sesi berlangsung sehingga permintaan POST dikirim tanpa verifikasi identitas host.',
            'E' => 'Fitur 0-RTT menghapus verifikasi integritas AEAD pada paket TLS awal sehingga penyerang aktif dapat memodifikasi isi form POST di tengah jalan tanpa terdeteksi.',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
**TLS 1.3 (RFC 8446)** memangkas handshake standar dari 2-RTT (TLS 1.2) menjadi **1-RTT**, serta menyediakan mode **0-RTT (Early Data)** bagi klien yang pernah terhubung memakai tiket PSK sebelumnya agar langsung mengirim data HTTP di paket pertama. Namun, RFC 8446 menegaskan bahwa **data 0-RTT tidak terlindungi dari Replay Attack**: penyadap pasif di jaringan dapat menangkap paket awal ClientHello + Early Data lalu mengirimkannya ulang ke server atau node load balancer lain, sehingga sangat berbahaya untuk permintaan non-idempoten seperti `POST /api/kuesioner/submit` (duplikasi entri/transaksi).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** TLS 1.3 tetap berjalan menggunakan protokol TLS 1.3 dengan cipher suite AEAD modern (AES-GCM/ChaCha20-Poly1305) dan telah menghapus TLS 1.1 maupun SHA-1 sepenuhnya.
- **Opsi C:** Terbalik; TLS 1.3 justru jauh lebih cepat (1-RTT standar, 0-RTT untuk resumption) dibandingkan TLS 1.2 (2-RTT penuh).
- **Opsi D:** Mode 0-RTT merupakan sesi resumption berbasis PSK yang sebelumnya sudah memverifikasi identitas sertifikat server saat handshake awal, bukan membatalkan autentikasi server.
- **Opsi E:** Data 0-RTT tetap dienkripsi dan diautentikasi dengan AEAD; kelemahan spesifiknya adalah tidak adanya *anti-replay* lintas koneksi/node sebelum handshake selesai, bukan hilangnya enkripsi atau integritas AEAD.

**Poin Kunci Ujian:** TLS 1.3 standar = **1-RTT** (aman dan forward-secret); TLS 1.3 **0-RTT** hanya layak untuk permintaan **idempoten/read-only (GET/HEAD)** karena rentan **Replay Attack**.
MD,
        'source_ref' => 'RFC 8446 Section 8 (TLS 1.3 0-RTT and Anti-Replay)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah layanan API backend Python di server Linux tiba-tiba menolak permintaan baru dan kehabisan batas deskriptor berkas. Saat administrator memeriksa status soket memakai perintah ss -tan, terlihat ribuan koneksi menumpuk dalam status CLOSE_WAIT pada proses API tersebut, sementara jumlah soket TIME_WAIT sangat sedikit. Apa akar penyebab paling tepat dari fenomena ini?',
        'options' => [
            'A' => 'Server menerima serangan SYN Flood dari luar sehingga antrean soket half-open tidak pernah menerima ACK akhir dan menumpuk pada status CLOSE_WAIT.',
            'B' => 'Kernel Linux menahan port soket selama 2 kali Maximum Segment Lifetime setelah aplikasi menutup koneksi normal sehingga tertahan pada CLOSE_WAIT.',
            'C' => 'Aturan firewall iptables pada server memblokir paket TCP keluar sehingga koneksi soket gagal memulai jabat tangan awal dan menumpuk di CLOSE_WAIT.',
            'D' => 'Daemon systemd membatasi antarmuka loopback lokal sehingga proses aplikasi hanya menahan soket dalam status LISTEN dan terjebak di CLOSE_WAIT.',
            'E' => 'Peer jauh sudah mengirim FIN dan menutup koneksi, namun kode aplikasi lokal lalai memanggil close() pada soket sehingga terjebak di CLOSE_WAIT.',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
Dalam mesin keadaan (*state machine*) TCP saat pemutusan koneksi:
1. Ketika peer jauh mengirim `FIN` dan kernel lokal membalasnya dengan `ACK`, soket pada sisi lokal langsung berpindah ke status **`CLOSE_WAIT`**.
2. Kernel menunggu proses aplikasi lokal memanggil `close()` (agar kernel dapat mengirim `FIN` balasan).
3. Apabila ribuan soket menumpuk di `CLOSE_WAIT`, hampir dipastikan terdapat **bug/kebocoran soket (socket/file descriptor leak)** dalam kode aplikasi lokal yang lupa menutup koneksi (misal HTTP client/DB pool tanpa blok `finally/with` atau tanpa timeout).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Serangan *SYN Flood* memicu penumpukan status **`SYN_RECV`** pada sisi server, bukan `CLOSE_WAIT`.
- **Opsi B:** Menahan port selama `2 × MSL` setelah aplikasi menutup koneksi secara aktif adalah definisi status **`TIME_WAIT`**, bukan `CLOSE_WAIT`.
- **Opsi C:** Jika paket keluar diblokir firewall saat inisiasi koneksi, status yang menumpuk adalah **`SYN_SENT`**.
- **Opsi D:** Jika loopback mati atau tidak mendengar, koneksi langsung ditolak (`Connection refused`), bukan menumpuk di `CLOSE_WAIT`.

**Poin Kunci Ujian:** Penumpukan **`CLOSE_WAIT`** = bug aplikasi lokal belum menutup soket (*leak*); **`TIME_WAIT`** = penutupan aktif normal menunggu `2×MSL`; **`SYN_RECV`** = indikasi *SYN Flood*.
MD,
        'source_ref' => 'RFC 9293 (TCP State Machine) & Linux ss(8) Diagnostics',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Pengguna internal gagal membuka situs survey.bps.go.id. Pranata Komputer melakukan diagnosis DNS bertahap melalui terminal:\n1) dig @10.1.1.10 survey.bps.go.id -> status: SERVFAIL, ANSWER: 0\n2) dig @8.8.8.8 survey.bps.go.id -> status: SERVFAIL, ANSWER: 0\n3) dig +cd @8.8.8.8 survey.bps.go.id -> status: NOERROR, ANSWER: 1 (A 103.10.22.15)\nBerdasarkan keluaran perintah dig tersebut, apa akar masalah paling akurat yang terjadi?",
        'options' => [
            'A' => 'Record A untuk subdomain survey.bps.go.id belum pernah dibuat pada server DNS otoritatif sehingga seluruh resolver menyatakan domain tidak ada.',
            'B' => 'Firewall perimeter memblokir seluruh trafik UDP dan TCP port 53 dari server kantor maupun resolver publik sehingga permintaan DNS tidak sampai.',
            'C' => 'Server DNS internal 10.1.1.10 menolak layanan rekursi untuk subnet klien karena aturan ACL allow-recursion membatasi jangkauan IP internal.',
            'D' => 'Kegagalan validasi DNSSEC seperti RRSIG kedaluwarsa atau DS record tidak cocok, karena +cd menonaktifkan pemeriksaan DNSSEC dan mengembalikan IP.',
            'E' => 'Negative caching pada sistem operasi peramban menyimpan data CNAME usang sehingga seluruh perintah terminal dig otomatis mengembalikan SERVFAIL.',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Opsi `+cd` pada perintah `dig` berarti **Checking Disabled** — memerintahkan resolver validasi untuk mengembalikan jawaban DNS apa adanya **tanpa memvalidasi tanda tangan DNSSEC**. Fakta bahwa baik resolver lokal (`10.1.1.10`) maupun Google Public DNS (`8.8.8.8`) mengembalikan **`SERVFAIL`**, sedangkan penambahan `+cd` seketika mengembalikan **`NOERROR`** beserta alamat IP `103.10.22.15`, membuktikan mutlak bahwa ada **kegagalan validasi DNSSEC** (misalnya `RRSIG` kedaluwarsa, kunci `DNSKEY` baru belum disinkronkan ke `DS` record di registrar `.go.id`, atau jam sistem resolver meleset jauh).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Jika record domain memang belum ada, status DNS adalah **`NXDOMAIN`**, dan opsi `+cd` tidak akan memunculkan IP jawaban yang sah.
- **Opsi B:** Jika firewall memblokir total port 53, perintah `dig` gagal dengan **`connection timed out; no servers could be reached`**, bukan respons `SERVFAIL` dan sukses pada `+cd`.
- **Opsi C:** Penolakan ACL rekursi menghasilkan kode status **`REFUSED`**, bukan `SERVFAIL`, dan `8.8.8.8` tidak terpengaruh ACL internal kantor.
- **Opsi E:** Cache peramban tidak memengaruhi perintah CLI `dig` yang langsung menanyakan `8.8.8.8`.

**Poin Kunci Ujian:** `SERVFAIL` pada query normal + `NOERROR` ketika diberi flag `dig +cd` = tanda pasti **kegagalan validasi DNSSEC**.
MD,
        'source_ref' => 'RFC 4035 (DNSSEC) & BIND dig(1) Manual',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Sebuah layanan worker Linux gagal memanggil API internal memakai perintah curl -v https://api.satudata.internal dengan galat:\nSSL certificate problem: unable to get local issuer certificate\nAnehnya, saat URL yang sama dibuka melalui peramban Chrome di laptop kantor tidak muncul peringatan keamanan, dan pengujian curl -k sukses menerima respons JSON 200 OK. Apa penyebab teknis paling tepat beserta solusi perbaikannya?",
        'options' => [
            'A' => 'Web server hanya mengirim sertifikat leaf tanpa menyertakan Intermediate CA pada rantai TLS sehingga curl gagal memverifikasi; pasang rantai sertifikat lengkap.',
            'B' => 'Nama host api.satudata.internal tidak tercantum pada kolom Subject Alternative Name (SAN) sertifikat sehingga peramban modern dan curl seharusnya sama-sama menolak koneksi.',
            'C' => 'Masa berlaku sertifikat TLS server sudah kedaluwarsa melampaui tenggang waktu sehingga skrip produksi harus menjalankan curl -k permanen agar verifikasi tanggal dilewati.',
            'D' => 'Port 443 pada server tujuan sebenarnya melayani HTTP polos tanpa TLS sehingga seluruh klien wajib menambahkan argumen --http1.1 agar koneksi curl berjalan normal.',
            'E' => 'Firewall stateful server Linux memblokir seluruh trafik keluar TCP port 443 sehingga proses jabat tangan TCP tidak pernah terbentuk ke API tujuan secara permanen.',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Pesan galat `unable to get local issuer certificate` pada `curl`/OpenSSL menandakan klien tidak menemukan penerbit berantai menuju Root CA tepercaya di dalam trust store lokal. Penyebab tersering di lingkungan produksi adalah administrator hanya memasang *leaf certificate* saja pada Nginx/Apache tanpa menggabungkannya dengan **Intermediate CA certificate** (`fullchain.pem`). Peramban desktop seperti Chrome sering menyamarkan kesalahan ini dengan mengunduh Intermediate CA otomatis melalui ekstensi *AIA (Authority Information Access)* atau dari cache peramban, sedangkan pustaka CLI seperti `curl`/Python `requests` langsung gagal. Solusi yang benar adalah memasang rantai sertifikat lengkap (*fullchain*) di sisi server.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Ketidakcocokan nama domain pada SAN memunculkan error spesifik `no alternative certificate subject name matches target host name` (dan Chrome juga akan memblokirnya).
- **Opsi C:** Sertifikat kedaluwarsa memunculkan `SSL certificate problem: certificate has expired`, dan penggunaan `-k` (`--insecure`) di produksi sangat dilarang karena membuka celah MitM.
- **Opsi D:** HTTP polos di port 443 memicu error `wrong version number` dan `curl -k` pun tidak akan sukses dengan HTTPS.
- **Opsi E:** Fakta bahwa `curl -k` berhasil mendapat JSON 200 OK membuktikan koneksi jaringan port 443 terbuka lancar.

**Poin Kunci Ujian:** `unable to get local issuer certificate` sementara browser terlihat normal = **Intermediate CA chain hilang** di konfigurasi server TLS; selalu deploy **fullchain** (bukan `curl -k`).
MD,
        'source_ref' => 'OpenSSL / libcurl TLS Verification & Web Server SSL Deployment',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Pada direktori kerja bersama /srv/data_tim berizin awal drwxrwx--- dengan pemilik root dan grup tim_analis, berkas baru yang dibuat oleh andi ternyata otomatis memiliki grup andi (bukan tim_analis) sehingga rekan segrupnya budi ditolak aksesnya, dan andi juga dapat menghapus berkas milik budi di direktori tersebut. Perintah oktal manakah yang tepat agar berkas baru mewarisi grup tim_analis sekaligus mencegah pengguna menghapus berkas milik orang lain?',
        'options' => [
            'A' => 'Menjalankan chmod 1770 /srv/data_tim untuk mengaktifkan Sticky Bit agar hanya pemilik berkas yang berhak menghapus serta memaksa pewarisan grup tim_analis.',
            'B' => 'Menjalankan chmod 2770 /srv/data_tim untuk mengaktifkan SetGID agar berkas baru mewarisi grup direktori sekaligus melarang penghapusan berkas milik pengguna lain.',
            'C' => 'Menjalankan chmod 3770 /srv/data_tim untuk mengaktifkan SetGID (nilai 2) pewaris grup direktori sekaligus Sticky Bit (nilai 1) pencegah hapus file orang lain.',
            'D' => 'Menjalankan chmod 4770 /srv/data_tim untuk mengaktifkan SetUID agar seluruh berkas baru otomatis berganti kepemilikan menjadi root dan terlindungi dari penghapusan.',
            'E' => 'Menjalankan chmod 6770 /srv/data_tim untuk mengaktifkan SetUID sekaligus SetGID agar kepemilikan user dan grup berkas baru terlindungi dari hapus silang.',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Bit izin khusus (*special permission bits*) oktal Linux pada digit pertama bernilai: **SetUID = 4**, **SetGID = 2**, dan **Sticky Bit = 1**.
- Pada **direktori**, **SetGID (`2`)** memaksa seluruh berkas/subdirektori baru di dalamnya otomatis **mewarisi pemilik grup direktori** (`tim_analis`).
- Pada **direktori**, **Sticky Bit (`1`)** memastikan pengguna hanya dapat menghapus atau mengganti nama berkas yang dimilikinya sendiri (atau milik root/pemilik direktori), meski direktori tersebut memiliki izin tulis grup (`rwx`).
- Kombinasi SetGID + Sticky Bit (`2 + 1 = 3`) dengan izin `rwxrwx---` (`770`) menghasilkan perintah **`chmod 3770 /srv/data_tim`** (menghasilkan atribut `drwxrws--T`).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** `1770` hanya menyalakan Sticky Bit tanpa SetGID, sehingga grup berkas baru tetap mengikuti grup primer pembuatnya.
- **Opsi B:** `2770` hanya menyalakan SetGID tanpa Sticky Bit, sehingga anggota `tim_analis` masih bisa saling menghapus berkas milik anggota lain.
- **Opsi D:** `4770` adalah SetUID yang pada direktori Linux umumnya diabaikan dan tidak mewariskan kepemilikan grup maupun mencegah penghapusan berkas antaranggota grup.
- **Opsi E:** `6770` (`SetUID 4 + SetGID 2`) memang mewariskan grup lewat SetGID, tetapi SetUID pada direktori diabaikan dan tetap tidak menyertakan **Sticky Bit (`1`)** sehingga penghapusan berkas antaranggota tetap bisa dilakukan.

**Poin Kunci Ujian:** Special bits direktori Linux: `SetGID (2)` = waris grup; `Sticky Bit (1)` = hanya pemilik file boleh hapus; gabungan keduanya = **`3` (`chmod 3770`)**.
MD,
        'source_ref' => 'Linux chmod(1) Manual & POSIX Directory Special Permissions',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah layanan pemrosesan data Python yang dikelola systemd tiba-tiba terhenti dengan catatan journalctl "Result: oom-kill" dan "MainPID exited, status=9/KILL", padahal perintah free -h menunjukkan RAM bebas server fisik masih tersisa 12 GB dari 32 GB. Di dalam berkas unit systemd layanan tersebut ditemukan baris MemoryMax=512M dan MemorySwapMax=0. Apa penyebab masalah dan langkah perbaikan tepatnya?',
        'options' => [
            'A' => 'Berkas biner skrip Python tidak memiliki bit izin eksekusi x pada sistem berkas sehingga systemd langsung memutus proses memakai sinyal SIGKILL sejak detik pertama.',
            'B' => 'Direktif MemoryMax=512M membatasi kapasitas penulisan direktori /tmp maksimal 512 MB sehingga aplikasi crash ketika mencoba menyimpan file sementara berukuran lebih besar.',
            'C' => 'Perubahan nilai konfigurasi unit systemd mengharuskan server fisik di-reboot penuh karena perintah systemctl daemon-reload hanya berlaku bagi kontainer Docker.',
            'D' => 'Sinyal status=9/KILL bersama Result: oom-kill terjadi karena kernel mendeteksi kebocoran batas deskriptor berkas ulimit pada antarmuka jaringan Python.',
            'E' => 'Batas cgroups membatasi alokasi RAM layanan maksimal 512 MB tanpa swap meski RAM server tersisa 12 GB; naikkan MemoryMax lalu daemon-reload dan restart.',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
**systemd** menempatkan setiap unit layanan di dalam **cgroups (control groups)** Linux tersendiri. Parameter `MemoryMax=512M` dan `MemorySwapMax=0` menetapkan batas keras alokasi memori unit tersebut maksimal 512 MB tanpa ruang swap. Saat proses Python melewati 512 MB, kernel **cgroup OOM Killer** membunuh proses (`SIGKILL` / `status=9/KILL`) meskipun total RAM fisik server masih longgar (sisa 12 GB). Perbaikan yang benar adalah menaikkan `MemoryMax` (serta meninjau `MemoryHigh` atau kebocoran memori kode), lalu menjalankan `systemctl daemon-reload` dan `systemctl restart <service>`.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Tanpa izin eksekusi, systemd gagal menjalankan exec (`status=203/EXEC`), bukan mengalami `oom-kill`.
- **Opsi B:** `MemoryMax` membatasi pemakaian memori RAM cgroup (termasuk page cache proses), bukan kuota ruang disk `/tmp`.
- **Opsi C:** Cukup menjalankan `systemctl daemon-reload` diikuti `systemctl restart` tanpa perlu reboot server fisik.
- **Opsi D:** Kehabisan deskriptor berkas `ulimit -n` (`LimitNOFILE`) menghasilkan error sistem `EMFILE: Too many open files` di dalam aplikasi, bukan memicu kernel `Result: oom-kill` / `SIGKILL`.

**Poin Kunci Ujian:** OOM Kill saat RAM host masih sisa banyak menandakan batas **cgroups** (`MemoryMax` di systemd atau `limits.memory` di container/Kubernetes) telah terlampaui; ubah konfigurasi lalu wajib `systemctl daemon-reload`.
MD,
        'source_ref' => 'systemd.resource-control(5) & Linux cgroups v2 Documentation',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => "Administrator memeriksa keluhan latensi aplikasi menuju server 10.90.10.50 menggunakan traceroute dan mendapat hasil:\nHop 1: 192.168.10.1   0.8 ms   0.7 ms   0.9 ms\nHop 2: 10.50.1.1      2.1 ms  15.4 ms   *\nHop 3: 10.50.2.2      1.9 ms   2.0 ms   1.8 ms\nHop 4: 10.90.10.50    2.4 ms   2.3 ms   2.5 ms\nBagaimana interpretasi teknis paling tepat atas kemunculan nilai 15,4 ms dan tanda bintang (*) di Hop 2 sementara Hop 3 serta tujuan akhir tetap cepat konsisten sekitar 2 ms?",
        'options' => [
            'A' => 'Terjadi packet loss permanen sebesar 33% pada kabel serat optik di Hop 2 yang pasti memutus seluruh sesi TCP pengguna menuju server aplikasi tujuan.',
            'B' => 'Router Hop 2 membatasi laju balasan ICMP Time Exceeded dari CPU control-plane (rate limiting), sedangkan forwarding plane menuju Hop 3 tetap normal.',
            'C' => 'Paket aplikasi ke 10.90.10.50 melewati Hop 2 dengan nilai TTL habis di sana sehingga hanya sebagian paket dibelokkan ke jalur cadangan di Hop 3.',
            'D' => 'Antarmuka router Hop 2 mengalami saturasi penuh 100% di jalur forwarding plane sehingga setiap paket melewatinya tertunda 15 ms dan terbuang 33%.',
            'E' => 'Router Hop 2 memproses probe traceroute dengan prioritas tertinggi melalui ASIC jalur cepat, sedangkan Hop 3 menyembunyikan antrean lewat cache ICMP.',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Aturan terpenting membaca keluaran `traceroute` / `mtr`: **gangguan nyata di data plane pada hop perantara akan terbawa (propagasi) ke seluruh hop setelahnya**. Pada contoh ini, Hop 3 (`~1.9 ms`) dan Hop 4 tujuan akhir (`~2.4 ms`) sama sekali tidak mengalami packet loss maupun latensi tinggi! Artinya, router Hop 2 meneruskan paket data secara cepat melalui jalur perangkat keras (*data/forwarding plane*), tetapi membatasi prioritas prosesor (*Control-Plane Policing / ICMP Rate-Limiting*) saat harus membangkitkan paket balasan `ICMP Time Exceeded` untuk probe traceroute.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Jika terjadi packet loss 33% nyata di link Hop 2, maka Hop 3 dan Hop 4 juga pasti ikut mengalami kehilangan paket atau lonjakan latensi minimal 15,4 ms.
- **Opsi C:** Paket aplikasi normal memiliki TTL awal 64/128, tidak habis di Hop 2; dan jika lalu lintas terhalang di Hop 2, hop akhir tidak akan menerima balasan stabil 2,4 ms.
- **Opsi D:** Saturasi data/forwarding plane di Hop 2 akan memengaruhi seluruh paket yang melintasinya menuju Hop 3 dan Hop 4 sehingga latensi dan packet loss pasti tampak di Hop 3 serta Hop 4 pula.
- **Opsi E:** `ICMP Time Exceeded` selalu dibangkitkan oleh CPU control-plane router (bukan ASIC fast-path), dan router tidak menyembunyikan kemacetan hop sebelumnya memakai cache ICMP.

**Poin Kunci Ujian:** Lonjakan latensi atau `*` (timeout) yang **hanya muncul di hop tengah lalu normal kembali di hop akhir** menandakan **ICMP rate-limiting control-plane**, bukan gangguan lintasan jaringan nyata.
MD,
        'source_ref' => 'NANOG Traceroute Interpretation Guide (Richard Steenbergen)',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Layanan web server Linux gagal menyimpan berkas sesi pengguna baru dengan pesan galat sistem "No space left on device". Namun saat administrator memeriksa pemakaian ruang penyimpanan dengan perintah df -h, partisi root / masih memperlihatkan utilisasi 42% dan ruang bebas sebesar 65 GB. Perintah diagnostik lanjutan dan akar masalah yang paling mungkin terjadi adalah...',
        'options' => [
            'A' => 'Menjalankan free -m dan swapon untuk memperluas partisi swap karena pesan No space left on device muncul akibat page cache kernel kehabisan RAM bebas.',
            'B' => 'Menjalankan tune2fs -m 0 pada partisi / untuk langsung membebaskan 5% blok cadangan root tanpa memeriksa tabel alokasi metadata pada sistem berkas.',
            'C' => 'Menjalankan lvm lvextend langsung karena kuota logical volume LVM otomatis mengunci seluruh penulisan data baru ketika utilisasi partisi melebihi 40%.',
            'D' => 'Menjalankan df -i untuk memeriksa sisa inode, karena jutaan berkas kecil seperti file sesi dapat menghabiskan 100% inode meski ruang GB masih lega.',
            'E' => 'Menjalankan fstrim -av pada partisi NVMe agar pengendali SSD membebaskan blok kosong yang belum dibersihkan sehingga kuota penulisan sistem kembali terbuka.',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Pada sistem berkas Linux klasik seperti `ext4` atau `XFS`, setiap berkas atau direktori membutuhkan **1 inode** untuk menyimpan metadata (izin, pemilik, lokasi blok). Jumlah inode pada partisi `ext4` umumnya ditetapkan tetap saat pemformatan. Apabila jutaan berkas sangat kecil (misalnya file sesi PHP yang gagal dibersihkan cron atau log spool menumpuk) memenuhi seluruh kuota inode (`100% IUse%` pada perintah **`df -i`**), OS akan menolak pembuatan berkas baru dengan pesan **`No space left on device`** meskipun kapasitas blok dalam gigabyte (`df -h`) masih tersisa banyak.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** `No space left on device` (`ENOSPC`) merujuk pada kehabisan ruang penyimpanan atau inode filesystem, bukan penuhnya memori RAM (`ENOMEM`).
- **Opsi B:** `tune2fs -m 0` hanya membantu jika `df -h` sudah mencapai 95–100% dan user non-root mentok di cadangan 5% root; pada kasus ini `df -h` baru 42% (65 GB masih bebas).
- **Opsi C:** LVM tidak mengunci penulisan pada ambang utilisasi 40% dan memperbesar volume (`lvextend`) tanpa mengetahui apakah inode penuh tidak langsung menolong jika limit inode terlampaui sebelum resize.
- **Opsi E:** `fstrim` memberi tahu pengendali fisik SSD NVMe blok mana yang sudah dihapus untuk garbage collection hardware, namun tidak membebaskan inode terpakai di tabel metadata filesystem OS.

**Poin Kunci Ujian:** Disk terlihat masih lega pada `df -h` namun muncul galat `No space left on device` -> cek **`df -i`** (kehabisan **inode**) atau `lsof +L1` (berkas terhapus yang masih ditahan proses).
MD,
        'source_ref' => 'Linux Coreutils df(1) & Filesystem Troubleshooting',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Dalam analisis tangkapan paket Wireshark pada transfer berkas antar-server yang melambat, terlihat penerima mengirimkan 3 paket Duplicate ACK berturut-turut untuk nomor urut yang sama sebelum Retransmission Timeout habis. Pengirim lalu langsung mengirim ulang segmen yang hilang dan memangkas ukuran congestion window (cwnd) menjadi separuhnya (bukan turun ke 1 MSS). Mekanisme pengendalian kongesti TCP apa yang sedang terjadi?',
        'options' => [
            'A' => 'Fast Retransmit dan Fast Recovery, di mana 3 Duplicate ACK memicu kirim ulang segera serta penyetelan cwnd separuhnya sebelum kenaikan aditif.',
            'B' => 'Slow Start Reset penuh setelah 3 Duplicate ACK, di mana pengirim menyetel ssthresh separuh lalu menjatuhkan cwnd ke 1 MSS sampai RTO tercapai.',
            'C' => 'Congestion Avoidance berbasis AIMD, di mana 3 Duplicate ACK menaikkan cwnd sebesar 1 MSS per RTT sementara kirim ulang ditahan hingga RTO habis.',
            'D' => 'TCP Zero Window dan Persist Timer, di mana 3 Duplicate ACK menandakan buffer rwnd penerima penuh sehingga cwnd dipotong separuhnya lalu berhenti.',
            'E' => 'Selective Acknowledgment Tahoe, di mana 3 Duplicate ACK membuat pengirim mengirim ulang seluruh isi window sekaligus tanpa mengubah nilai cwnd.',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam algoritma pengendalian kongesti TCP modern (Reno/CUBIC, **RFC 5681**):
- Ketika satu segmen hilang di tengah aliran sementara segmen-segmen berikutnya masih sampai, penerima mengirim **Duplicate ACK** untuk nomor urut yang hilang tersebut.
- Saat menerima **3 Duplicate ACK**, pengirim menjalankan **Fast Retransmit** (mengirim ulang segmen hilang seketika tanpa menunggu timer RTO yang lama) dan **Fast Recovery** (mengatur `ssthresh = cwnd / 2` lalu melanjutkan dari sekitar setengah kapasitas sebelum kembali naik secara aditif, alih-alih jatuh ke `1 MSS`).

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Menjatuhkan `cwnd` kembali ke `1 MSS` terjadi pada **TCP Tahoe** atau saat **RTO benar-benar kedaluwarsa** (*Slow Start*), sedangkan pada perilaku di soal `cwnd` dipangkas ke separuh (bukan `1 MSS`).
- **Opsi C:** Pada *Congestion Avoidance*, tidak terjadi penahanan pengiriman ulang hingga RTO setelah 3 Duplicate ACK dan `cwnd` tidak dinaikkan saat kehilangan paket terdeteksi.
- **Opsi D:** `Zero Window` disebabkan keterbatasan buffer aplikasi penerima (`rwnd = 0`, masalah *flow control*), ditandai paket `TCP ZeroWindow`, bukan 3 Duplicate ACK akibat segmen hilang.
- **Opsi E:** TCP Tahoe justru menurunkan `cwnd` ke `1 MSS` (tidak mempertahankan `cwnd` tetap utuh) saat 3 Duplicate ACK diterima, dan SACK tetap menandai blok selektif di bawah kendali penurunan `cwnd`.

**Poin Kunci Ujian:** `3 Duplicate ACK` -> **Fast Retransmit + Fast Recovery** (`cwnd` turun ke separuh); `RTO Timeout` -> **Slow Start** (`cwnd` jatuh ke `1 MSS`).
MD,
        'source_ref' => 'RFC 5681 (TCP Congestion Control)',
        'difficulty' => 'sedang',
    ],

    // ==================== SESSION 6 (17 soal): Tryout Akbar Lintas Domain & Nuansa Regulasi ====================
    [
        'session_pack' => 'session_6',
        'stem' => 'Sebuah pemerintah daerah berencana menganggarkan pembangunan gedung pusat data (data center) fisik baru secara mandiri untuk menampung aplikasi internal daerah. Berdasarkan ketentuan Infrastruktur SPBE dalam Perpres No. 95 Tahun 2018 dan Perpres No. 132 Tahun 2022 tentang Arsitektur SPBE Nasional, bagaimana kebijakan yang semestinya diterapkan terkait pembangunan pusat data tersebut?',
        'options' => [
            'A' => 'Setiap instansi pusat dan pemerintah daerah wajib membangun gedung pusat data Tier IV mandiri dengan interkoneksi P2P agar kedaulatan pengelolaan tetap terdesentralisasi.',
            'B' => 'Pembangunan gedung pusat data fisik baru tetap diperbolehkan di setiap pemerintah daerah sepanjang memenuhi sertifikasi Tier III Uptime Institute serta standar kelistrikan.',
            'C' => 'Pusat Data Nasional hanya difungsikan sebagai fasilitas DRC penyimpanan arsip cadangan (cold backup), sementara server produksi utama tetap dikelola mandiri tiap daerah.',
            'D' => 'Instansi wajib memakai Pusat Data Nasional serta mengoptimalkan pusat data eksisting melalui Pusat Komputasi dan dilarang membangun baru tanpa izin menteri.',
            'E' => 'Instansi diperkenankan menyewa layanan public cloud komersial secara terpisah tanpa integrasi ke ekosistem Pusat Data Nasional selama mendapat persetujuan kepala daerah.',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
**Perpres No. 95 Tahun 2018** (Pasal 27–28) dan **Perpres No. 132 Tahun 2022** tentang Arsitektur SPBE Nasional mengatur konsolidasi infrastruktur komputasi nasional melalui **Pusat Data Nasional (PDN)** untuk mencegah pemborosan dan silo infrastruktur. Instansi Pusat dan Pemerintah Daerah wajib memanfaatkan **PDN** serta memaksimalkan/mengoptimalkan pusat data yang telah dimiliki (termasuk dalam peran **Pusat Komputasi** yang terintegrasi untuk kebutuhan pemrosesan lokal/edge tertentu sesuai arsitektur SPBE), dan **tidak diperkenankan membangun pusat data baru** tanpa persetujuan menteri yang menyelenggarakan urusan pemerintahan di bidang komunikasi dan informatika setelah berkoordinasi dengan kementerian terkait.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Bertentangan langsung dengan mandat konsolidasi PDN dalam Perpres 95/2018 dan Perpres 132/2022.
- **Opsi B:** Sekalipun memenuhi standar teknis Tier III, pembangunan pusat data baru tetap dilarang tanpa persetujuan menteri terkait guna mencegah duplikasi investasi.
- **Opsi C:** PDN menampung aplikasi dan sistem elektronik aktif pemerintah (bukan sekadar cold backup DRC), sementara pusat data instansi berangsur dimigrasikan dan diintegrasikan.
- **Opsi E:** Pemakaian komputasi awan terpisah tanpa persetujuan serta integrasi ekosistem PDN/JIP menyalahi ketentuan tata kelola Infrastruktur SPBE Nasional.

**Poin Kunci Ujian:** Infrastruktur SPBE (Perpres 95/2018 & 132/2022) memprioritaskan **PDN**, mengoptimalkan pusat data eksisting/Pusat Komputasi, dan **melarang pembangunan pusat data baru** tanpa persetujuan resmi.
MD,
        'source_ref' => 'Perpres No. 95 Tahun 2018 & Perpres No. 132 Tahun 2022 (Arsitektur SPBE)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'BPS mengoperasikan jaringan internal yang menghubungkan kantor pusat, BPS provinsi, serta kantor BPS kabupaten/kota di seluruh Indonesia untuk pengiriman data statistik sebelum terintegrasi dengan layanan kementerian lain di Pusat Data Nasional. Mengacu pada Perpres No. 95 Tahun 2018 dan Perpres No. 132 Tahun 2022, bagaimana pembedaan peran antara Jaringan Intra Instansi dan Jaringan Intra Pemerintah (JIP)?',
        'options' => [
            'A' => 'Jaringan Intra Instansi menghubungkan simpul internal satu instansi (pusat-daerah), sedangkan JIP menghubungkan antar-Jaringan Intra Instansi dengan PDN dan SPLP secara tertutup.',
            'B' => 'Jaringan Intra Pemerintah menghubungkan unit internal dalam satu instansi saja, sedangkan Jaringan Intra Instansi menjadi tulang punggung lintas kementerian menuju PDN.',
            'C' => 'Jaringan Intra Instansi berada langsung di zona DMZ internet publik tanpa terowongan VPN, sedangkan JIP hanya dipakai menghubungkan perangkat IoT gedung instansi.',
            'D' => 'Jaringan Intra Instansi bersifat tertutup bagi internal lembaga, sedangkan Jaringan Intra Pemerintah merupakan jaringan akses publik terbuka bagi portal layanan warga.',
            'E' => 'Setiap kantor satuan kerja daerah wajib menyalurkan pertukaran data antar-instansi langsung lewat jalur VPN komersial terpisah agar simpul JIP dan PDN tidak terbebani.',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam domain Infrastruktur SPBE (**Perpres 95/2018** dan **Perpres 132/2022**), Jaringan Intra terbagi dua lapis:
1. **Jaringan Intra Instansi:** Jaringan tertutup yang dikelola masing-masing Instansi Pusat/Pemda untuk menghubungkan antar-simpul unit kerja/satuan kerja di lingkungan instansinya sendiri.
2. **Jaringan Intra Pemerintah (JIP):** Jaringan interkoneksi nasional tertutup dan terjamin keamanannya yang menghubungkan **Jaringan Intra antar-Instansi**, **Pusat Data Nasional (PDN)**, dan **Sistem Penghubung Layanan Pemerintah (SPLP)**.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Pengertian kedua lapis jaringan intra tersebut terbalik; intra *instansi* berskala internal satu lembaga, sedangkan intra *pemerintah (JIP)* menghubungkan antar-instansi serta PDN dan SPLP.
- **Opsi C:** Jaringan Intra Instansi adalah jaringan internal tertutup yang terenkripsi (bukan DMZ publik terbuka), dan JIP mengangkut lalu lintas integrasi data serta layanan SPBE nasional.
- **Opsi D:** JIP merupakan tulang punggung jaringan tertutup lintas lembaga pemerintahan, bukan jaringan akses publik terbuka untuk masyarakat umum.
- **Opsi E:** Pertukaran data antar-instansi wajib melalui JIP dan SPLP sesuai Arsitektur SPBE agar keamanan, auditabilitas, dan tata kelola integrasi tetap terjamin.

**Poin Kunci Ujian:** `Jaringan Intra Instansi` = internal satu instansi hingga satker daerah; `Jaringan Intra Pemerintah (JIP)` = jaringan tertutup penghubung antar-instansi, PDN, dan SPLP.
MD,
        'source_ref' => 'Perpres No. 95 Tahun 2018 (Pasal 29–31) & Perpres No. 132 Tahun 2022',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Sebelum penerapan Arsitektur SPBE terintegrasi, sebuah kementerian harus membangun koneksi integrasi point-to-point tersendiri menuju masing-masing server BPS, Kemendagri, dan Kemenkeu dengan skema autentikasi serta format antarmuka berbeda-beda. Di dalam Perpres No. 95 Tahun 2018 dan Perpres No. 132 Tahun 2022, komponen Infrastruktur SPBE yang dirancang khusus menggantikan integrasi point-to-point tersebut adalah Sistem Penghubung Layanan Pemerintah (SPLP) karena berfungsi sebagai...',
        'options' => [
            'A' => 'Platform Aplikasi Umum kolaborasi perkantoran pemerintahan seperti sistem persuratan elektronik dan penganggaran yang wajib digunakan oleh seluruh instansi.',
            'B' => 'Layanan infrastruktur komputasi awan terpusat di Pusat Data Nasional yang menyediakan mesin virtual IaaS serta penyimpanan blok bagi aplikasi kementerian.',
            'C' => 'Gudang data terpusat nasional yang menyalin dan menggabungkan seluruh tabel mentah basis data tiap kementerian ke dalam satu skema basis data tunggal.',
            'D' => 'Jaringan tulang punggung WAN tertutup milik pemerintah yang mengatur perutean BGP dan enkripsi jalur fisik antarsimpul Jaringan Intra Instansi di daerah.',
            'E' => 'Perangkat integrasi standar layaknya API Gateway serta Service Bus nasional untuk pertukaran data serta layanan antar-instansi secara aman terkelola.',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
**Sistem Penghubung Layanan Pemerintah (SPLP)** adalah perangkat integrasi/perantara standar dalam Domain Infrastruktur SPBE (bertindak layaknya *National API Gateway / Enterprise Service Bus*) yang menjembatani pertukaran data dan integrasi layanan elektronik antar-Instansi Pusat dan Pemerintah Daerah melalui Jaringan Intra Pemerintah. Dengan SPLP, instansi cukup terintegrasi ke antarmuka standar SPLP dengan autentikasi, otorisasi, orkestrasi, serta pencatatan audit terpadu, menghilangkan pola integrasi *point-to-point* yang kusut (*spaghetti integration*).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Sistem persuratan, penganggaran, dan kepegawaian terpadu termasuk dalam Domain **Aplikasi SPBE** (*Aplikasi Umum*), bukan SPLP.
- **Opsi B:** Penyediaan mesin virtual IaaS dan penyimpanan terpusat merupakan peran **Pusat Data Nasional (PDN)**, bukan SPLP.
- **Opsi C:** SPLP menjadi **perantara pertukaran layanan/API**, tidak menyalin dan melebur seluruh basis data mentah kementerian menjadi satu skema tunggal.
- **Opsi D:** Pengaturan routing dan interkoneksi jaringan WAN tertutup antar-instansi adalah fungsi **Jaringan Intra Pemerintah (JIP)**, bukan SPLP pada lapisan integrasi layanan.

**Poin Kunci Ujian:** Tiga pilar utama Infrastruktur SPBE dalam Perpres 95/2018 & 132/2022: **Pusat Data Nasional (PDN)**, **Jaringan Intra Pemerintah (JIP)**, dan **Sistem Penghubung Layanan Pemerintah (SPLP)**.
MD,
        'source_ref' => 'Perpres No. 95 Tahun 2018 (Pasal 32–33) & Perpres No. 132 Tahun 2022',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Dalam mengimplementasikan Standar Teknis dan Prosedur Keamanan Infrastruktur SPBE berdasarkan Peraturan BSSN No. 4 Tahun 2021 pada aspek Jaringan Intra dan Penghubung Layanan, konfigurasi pengendalian teknis manakah yang paling sesuai untuk menjamin kerahasiaan, keutuhan, dan ketelusuran pertukaran data?',
        'options' => [
            'A' => 'Menempatkan basis data dan aplikasi penghubung layanan dalam satu zona DMZ datar ber-firewall stateless agar latensi pertukaran data antar-instansi tetap minimal.',
            'B' => 'Menerapkan segmentasi jaringan sesuai klasifikasi informasi, kanal terenkripsi sertifikat elektronik, autentikasi saling penghubung layanan, dan log audit.',
            'C' => 'Cukup memakai IPSec VPN di gerbang Jaringan Intra saja sehingga komunikasi antar-layanan di dalam segmen pusat data cukup memakai HTTP serta API key statis.',
            'D' => 'Memakai TLS satu arah (sertifikat server saja) tanpa autentikasi klien/sistem serta menyimpan log akses sementara selama tujuh hari di tiap container ephemeral.',
            'E' => 'Memusatkan seluruh kontrol akses penghubung layanan pada whitelist IP statis router border tanpa segmentasi klasifikasi data maupun verifikasi sertifikat.',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
**Peraturan BSSN No. 4 Tahun 2021** tentang Pedoman Manajemen Keamanan Informasi SPBE dan Standar Teknis dan Prosedur Keamanan SPBE mewajibkan kontrol teknis berlapis pada Infrastruktur SPBE (Pusat Data, Jaringan Intra, dan Sistem Penghubung Layanan), antara lain: pemisahan/segmentasi jaringan sesuai klasifikasi risiko/informasi, enkripsi jalur komunikasi (menggunakan sertifikat elektronik resmi/BSrE atau setara yang terverifikasi), autentikasi kuat antar-sistem (*mutual authentication*/mTLS/token) pada penghubung layanan, serta *audit logging* yang dilindungi untuk deteksi insiden dan non-repudiasi.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menggabungkan basis data produksi dan penghubung layanan dalam satu DMZ datar dengan *stateless firewall* melanggar prinsip segmentasi zona keamanan serta isolasi informasi rahasia/terbatas.
- **Opsi C:** Mengandalkan enkripsi hanya di gerbang IPSec luar (*perimeter-only*) lalu membiarkan lalu lintas internal dalam pusat data tanpa TLS dan memakai API key statis rentan terhadap pergerakan lateral (*lateral movement*).
- **Opsi D:** Pada sistem penghubung layanan antar-instansi dibutuhkan autentikasi saling (verifikasi dua arah antar-sistem) serta pencatatan log audit terpusat yang retensinya memenuhi kepatuhan audit, bukan tersimpan lokal di container sementara yang hilang saat restart.
- **Opsi E:** *Whitelist IP* statis semata dapat di-spoof atau disalahgunakan jika host terkompromikan dan tidak memenuhi standar enkripsi kanal, segmentasi klasifikasi informasi, maupun non-repudiasi sertifikat elektronik.

**Poin Kunci Ujian:** Standar Keamanan Jaringan Intra & Penghubung Layanan (Peraturan BSSN No. 4/2021): **Segmentasi + Enkripsi Kanal + Autentikasi Kuat/Saling + Audit Log**.
MD,
        'source_ref' => 'Peraturan BSSN No. 4 Tahun 2021 (Standar Teknis Keamanan SPBE)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Instansi beralih dari VPN akses jarak jauh konvensional menuju arsitektur infrastruktur Zero Trust Network Access (ZTNA) sesuai NIST SP 800-207 bagi petugas lapangan yang mengakses aplikasi internal. Bagaimana pemisahan komponen Control Plane dan Data Plane bekerja pada arsitektur ZTNA ketika petugas meminta akses?',
        'options' => [
            'A' => 'Policy Enforcement Point di Control Plane memverifikasi kredensial sekali saat login awal, lalu mengizinkan seluruh sesi terbuka sepanjang jam kerja di Data Plane.',
            'B' => 'Setiap perangkat yang lulus autentikasi MFA pada gateway VPN langsung mendapat rute Layer 3 penuh ke segmen VLAN aplikasi selama sertifikat perangkat berlaku.',
            'C' => 'Policy Engine dan Policy Administrator di Control Plane mengevaluasi identitas serta postur perangkat agar PEP di Data Plane membuka jalur per-aplikasi.',
            'D' => 'Policy Engine berada pada Data Plane guna memeriksa payload paket terenkripsi, sedangkan Policy Enforcement Point di Control Plane menerbitkan token sesi akses.',
            'E' => 'Arsitektur ZTNA cukup menerapkan enkripsi mTLS di gerbang internet eksternal saja, sementara trafik antar-layanan di Jaringan Intra diasumsikan terpercaya.',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Menurut **NIST SP 800-207 (Zero Trust Architecture)**, keputusan akses dipisahkan secara tegas antara dua bidang:
- **Control Plane:** Berisi **Policy Engine (PE)** yang menghitung skor kepercayaan/keputusan akses secara dinamis berdasarkan identitas pengguna, status enkripsi/patch perangkat (*device posture*), waktu/lokasi, dan intelijen ancaman, serta **Policy Administrator (PA)** yang menerbitkan token sesi dan memerintahkan komponen penegak.
- **Data Plane:** Berisi **Policy Enforcement Point (PEP)** yang menjaga gerbang lalu lintas dan hanya membuka terowongan terenkripsi **spesifik ke aplikasi yang diizinkan** (bukan akses ke seluruh subnet!), lalu memutusnya segera jika risiko berubah.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** PEP berada di **Data Plane** (bukan Control Plane) dan evaluasi kepercayaan ZTNA berlangsung terus-menerus per permintaan/sesi (*continuous verification*), bukan sekali di awal hari kerja.
- **Opsi B:** Memberi rute Layer 3 ke seluruh segmen VLAN aplikasi setelah login MFA adalah model VPN perimeter tradisional (*implicit network trust*), bukan ZTNA yang mengisolasi jalur secara mikro per aplikasi.
- **Opsi D:** Penempatan Control Plane dan Data Plane terbalik; PE adalah pengambil keputusan di Control Plane, sedangkan PEP menegakkan jalur data di Data Plane.
- **Opsi E:** Zero Trust meniadakan asumsi kepercayaan implisit berbasis lokasi jaringan internal dan mewajibkan autentikasi serta enkripsi untuk akses internal maupun eksternal.

**Poin Kunci Ujian:** NIST SP 800-207: **PE + PA (Control Plane)** memutuskan akses dinamis per sesi; **PEP (Data Plane)** menegakkan jalur terenkripsi *micro-segmented* per aplikasi.
MD,
        'source_ref' => 'NIST SP 800-207 (Zero Trust Architecture)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Sebuah antarmuka router Ethernet memiliki alamat fisik MAC Address 3C:2A:F4:18:9B:0D dan dikonfigurasi menghasilkan alamat IPv6 Link-Local secara otomatis memakai metode Modified EUI-64. Berapakah alamat IPv6 Link-Local lengkap dalam penulisan kanonik RFC 5952 yang terbentuk pada antarmuka tersebut?',
        'options' => [
            'A' => 'fe80::3e2a:f4ff:fe18:9b0d',
            'B' => 'fe80::3c2a:f4ff:fe18:9b0d',
            'C' => 'fe80::bc2a:f4ff:fe18:9b0d',
            'D' => 'fe80::3e2a:f4ff:ff18:9b0d',
            'E' => 'fe80::3d2a:f4ff:fe18:9b0d',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Langkah pembentukan Interface ID **Modified EUI-64** (RFC 4291) dari MAC Address 48-bit `3C:2A:F4:18:9B:0D`:
1. **Pisah dua bagian & sisipkan `FF:FE` di tengah:**
   `3C:2A:F4` + `FF:FE` + `18:9B:0D` -> `3c2a:f4ff:fe18:9b0d`.
2. **Balik (invert) bit ke-7 (Universal/Local bit, yaitu bit ke-2 dari kanan pada byte pertama `3C`):**
   - `3C` dalam biner = `0011 1100`.
   - Membalik bit ke-7 (nilai `0x02` = `0000 0010`): `0011 1100 XOR 0000 0010 = 0011 1110` = **`3E`**.
3. **Gabungkan dengan prefix Link-Local `fe80::/64` dalam huruf kecil (RFC 5952):**
   **`fe80::3e2a:f4ff:fe18:9b0d`**.

**Mengapa Opsi Lain Salah:**
- **Opsi B (`3c2a...`):** Jebakan klasik lupa membalik bit ke-7 (U/L bit) pada byte pertama sehingga tetap membiarkan `3c`.
- **Opsi C (`bc2a...`):** Salah membalik bit paling kiri (bit ke-1 / MSB: `0011` -> `1011 = b`) alih-alih bit ke-7.
- **Opsi D (`...ff18...`):** Salah menyisipkan pola `FF:FF` di tengah alamat MAC alih-alih nilai standar `FF:FE`.
- **Opsi E (`3d2a...`):** Salah membalik bit ke-8 paling kanan (bit I/G: `1100` -> `1101 = d`) alih-alih bit ke-7 (U/L).

**Poin Kunci Ujian:** Modified EUI-64: (1) sisip **`fffe`** di tengah MAC; (2) **XOR byte pertama dengan `0x02`** (balik bit ke-7); (3) gabungkan dengan prefix `fe80::/64`.
MD,
        'source_ref' => 'RFC 4291 Appendix A (Modified EUI-64) & RFC 5952',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Pada jaringan IPv6 kantor modern, administrator ingin perangkat klien memperoleh alamat IPv6 global secara mandiri melalui mekanisme SLAAC berdasarkan prefix /64 dari Router Advertisement (RA), tetapi tetap mengambil daftar alamat DNS server dan nama domain pencarian dari server DHCPv6 terpusat. Pengaturan flag pesan RA dan protokol penemuan alamat MAC tetangga yang bekerja pada jaringan tersebut adalah...',
        'options' => [
            'A' => 'Flag M = 1 dan flag O = 0 agar klien meminta IP lewat Stateful DHCPv6, sedangkan resolusi MAC tetangga memakai siaran broadcast ARP standar.',
            'B' => 'Flag M = 0 dan flag O = 0 karena Router Advertisement tidak membawa prefix maupun flag pengarah klien ke layanan DHCPv6 sama sekali.',
            'C' => 'Flag M = 1 dan flag O = 1 agar seluruh perangkat memakai alamat Link-Local fe80::/10 guna mengakses server DNS eksternal melalui router internet.',
            'D' => 'Flag M = 0 dan O = 1 (Stateless DHCPv6), sedangkan resolusi MAC tetangga serta DAD memakai Neighbor Discovery Protocol berbasis ICMPv6.',
            'E' => 'Flag M = 1 dan O = 0 sambil mengaktifkan SLAAC penuh, sedangkan pemetaan IPv6 ke alamat MAC memakai paket ARP Request ke alamat multicast solicited-node.',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Dalam konfigurasi **Router Advertisement (RA)** IPv6 (RFC 4861):
- **Flag M (Managed Address Configuration) = 0:** Klien membentuk alamat IPv6-nya sendiri secara otonom lewat **SLAAC** berdasarkan prefix yang diiklankan RA.
- **Flag O (Other Configuration) = 1:** Klien menghubungi server **Stateless DHCPv6** khusus untuk mengambil parameter tambahan selain alamat IP, seperti DNS server dan domain search list.
Selain itu, IPv6 menghapus total pesan broadcast dan ARP; pemetaan IPv6 ke MAC Address serta pengecekan duplikasi alamat (*Duplicate Address Detection / DAD*) dilakukan oleh **Neighbor Discovery Protocol (NDP)** menggunakan pesan **ICMPv6** (`Neighbor Solicitation / Neighbor Advertisement`) ke alamat *solicited-node multicast*.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** `M=1, O=0` adalah mode **Stateful DHCPv6** (klien mengambil alamat IP dari DHCPv6, mengabaikan SLAAC), dan IPv6 tidak memakai ARP broadcast.
- **Opsi B:** `M=0, O=0` berarti SLAAC murni tanpa mengarahkan klien menghubungi DHCPv6 (informasi DNS bergantung pada opsi RDNSS di dalam RA).
- **Opsi C:** Alamat Link-Local (`fe80::/10`) hanya berlaku pada satu segmen link lokal dan tidak pernah dirutekan melewati router ke jaringan luar.
- **Opsi E:** `M=1` memerintahkan Stateful DHCPv6 (bukan SLAAC), dan IPv6 sama sekali tidak memiliki protokol ARP melainkan memakai ICMPv6 Neighbor Solicitation pada NDP.

**Poin Kunci Ujian:** RA Flags IPv6: `M=0, O=0` (SLAAC murni); `M=0, O=1` (**SLAAC + Stateless DHCPv6** untuk DNS/opsi lain); `M=1` (Stateful DHCPv6). Resolusi MAC & DAD memakai **NDP (ICMPv6)**.
MD,
        'source_ref' => 'RFC 4861 (NDP) & RFC 4862 (IPv6 SLAAC)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Sebuah catatan log router menampilkan alamat IPv6 lengkap 2001:0db8:0000:0000:0a00:0000:0000:0042. Menurut aturan penulisan kanonik RFC 5952 serta alokasi ruang alamat resmi IANA, bagaimanakah bentuk kompresi yang paling sah beserta klasifikasi jenis alamat IPv6 tersebut?',
        'options' => [
            'A' => '2001:db8::a00::42 dan termasuk ruang alamat Unique Local Address (ULA) yang setara dengan IP privat RFC 1918.',
            'B' => '2001:db8::a00:0:0:42 dan termasuk ruang alamat khusus Dokumentasi (RFC 3849) yang tidak dirutekan di internet publik.',
            'C' => '2001:db8:0:0:a00::42 dan termasuk ruang alamat Global Unicast produksi aktif yang bebas dipakai server publik internet.',
            'D' => '2001:db8::a:0:0:42 dan termasuk ruang alamat Link-Local yang otomatis terbentuk pada setiap antarmuka Ethernet lokal.',
            'E' => '2001:0db8::a00:0:0:42 dan termasuk ruang alamat Multicast untuk pengiriman paket serentak ke seluruh router di satu segmen.',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
Mari terapkan aturan kompresi kanonik **RFC 5952** secara berurutan pada `2001:0db8:0000:0000:0a00:0000:0000:0042`:
1. Hapus seluruh *leading zero* di tiap blok 16-bit (tetapi jangan hapus *trailing zero* pada `a00`): `2001:db8:0:0:a00:0:0:42`.
2. Simbol `::` hanya boleh muncul **tepat satu kali** untuk memadatkan deretan blok nol terpanjang. Karena terdapat dua deretan `0:0` yang sama panjangnya (2 blok), RFC 5952 Pasal 4.2.3 mewajibkan mengompresi **deretan pertama dari kiri**, menghasilkan **`2001:db8::a00:0:0:42`**.
3. Selain itu, blok `2001:db8::/32` menurut **RFC 3849** dikhususkan sebagai **IPv6 Documentation Prefix** (untuk buku, contoh konfigurasi, dan dokumentasi), bukan alamat produksi internet maupun ULA (`fc00::/7`) atau Link-Local (`fe80::/10`).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menggunakan `::` dua kali membuat panjang bit menjadi ambigu (melanggar RFC 4291/5952), dan ULA berada di blok `fc00::/7` (biasanya `fd00::/8`).
- **Opsi C:** Mengompresi deretan nol sebelah kanan melanggar aturan tie-breaker RFC 5952 (wajib paling kiri), dan `2001:db8::/32` bukan Global Unicast produksi.
- **Opsi D:** Menghapus angka nol di belakang pada `0a00` menjadi `a` mengubah nilai heksadesimal (`0x0a00` != `0x000a`), dan Link-Local berada di `fe80::/10`.
- **Opsi E:** Menyisakan nol di depan pada `0db8` tidak sesuai kompresi penuh RFC 5952, dan Multicast berada di `ff00::/8`.

**Poin Kunci Ujian:** RFC 5952: huruf kecil semua, buang nol depan (*leading zero* saja), gunakan `::` **maksimal sekali** pada deret nol terpanjang **paling kiri**; `2001:db8::/32` = **Dokumentasi**.
MD,
        'source_ref' => 'RFC 5952 (IPv6 Text Representation) & RFC 3849',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Untuk menghubungkan lebih dari 500 kantor BPS kabupaten/kota yang kini mengakses aplikasi cloud dan pusat data sekaligus, tim infrastruktur menimbang migrasi dari sirkuit MPLS tradisional tunggal menuju arsitektur SD-WAN hybrid. Keunggulan operasional dan arsitektural utama SD-WAN dibandingkan MPLS murni pada skenario ini adalah...',
        'options' => [
            'A' => 'SD-WAN menjamin SLA deterministic jitter dan packet loss nol persen pada jalur internet broadband publik tanpa memerlukan enkripsi overlay maupun jalur cadangan.',
            'B' => 'SD-WAN memaksa seluruh lalu lintas akses aplikasi cloud kantor cabang tetap di-backhaul melewati gateway kantor pusat sebelum menuju layanan cloud eksternal.',
            'C' => 'MPLS mampu melakukan steering aplikasi HTTP Layer 7 dinamis secara mandiri tanpa router edge, sedangkan SD-WAN hanya berjalan statis di sirkuit privat tunggal.',
            'D' => 'SD-WAN menghilangkan kebutuhan enkripsi IPsec di jalur publik karena setiap paket broadband otomatis masuk ke dalam VRF terdedikasi milik penyedia jasa ISP.',
            'E' => 'SD-WAN menyediakan kendali terpusat ZTP serta mengarahkan trafik aplikasi dinamis berbasis kualitas tautan di atas jalur transport campuran aktif.',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
**SD-WAN (Software-Defined WAN)** menerapkan prinsip pemisahan *control plane* terpusat (orchestrator) di atas berbagai jalur transport (*transport-agnostic*: MPLS, Fiber Broadband, 4G/5G LTE) dalam mode aktif-aktif. Bagi jaringan kantor cabang yang sangat banyak, SD-WAN menghadirkan: (1) **Zero-Touch Provisioning (ZTP)** sehingga perangkat cabang cukup dicolok dan mengunduh kebijakan otomatis tanpa ahli jaringan di tempat, serta (2) **Application-Aware Dynamic Path Selection** yang memindahkan aliran aplikasi kritikal antar-ISP secara real-time berdasarkan pengukuran *latency, jitter,* dan *packet loss* serta mendukung *Local Internet Breakout* ke cloud.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Jalur internet broadband tetap *best-effort*; SD-WAN memitigasi gangguan lewat pengalihan jalur cepat antar-ISP atau duplikasi paket, bukan mengubah kontrak SLA fisik 0% loss pada satu jalur serta tetap wajib memakai enkripsi overlay IPsec.
- **Opsi B:** Justru MPLS tradisional umumnya melakukan *backhaul* ke kantor pusat sebelum keluar internet; SD-WAN memungkinkan *Direct/Local Internet Breakout* aman langsung dari cabang ke cloud.
- **Opsi C:** MPLS bekerja di Layer 2.5 berbasis label switching di atas router PE/CE (bukan steering HTTP Layer 7 dinamis tanpa perangkat edge), sedangkan SD-WAN justru dirancang untuk multi-jalur transport campuran aktif.
- **Opsi D:** SD-WAN justru membangun jaringan overlay terenkripsi (**IPsec VPN** terkelola otomatis) di atas jaringan internet publik yang tidak terisolasi dalam VRF privat.

**Poin Kunci Ujian:** Keunggulan SD-WAN dibanding MPLS murni = *Transport-agnostic* aktif-aktif, *Application-aware routing*, *Zero-Touch Provisioning*, dan *Local Internet Breakout* terenkripsi.
MD,
        'source_ref' => 'MEF 70 (SD-WAN Service Attributes) & Enterprise WAN Modernization',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Dua router gateway LAN (R-Utama berprioritas 150 dan R-Cadangan berprioritas 100) menjalankan protokol VRRP grup 10 dengan Virtual IP 192.168.10.1 untuk default gateway PC pegawai. Apabila kabel uplink WAN di R-Utama mendadak terputus sementara port LAN-nya tetap menyala normal, dan administrator belum mengonfigurasi Object Tracking pada port WAN tersebut, kondisi apa yang menimpa jaringan pegawai?',
        'options' => [
            'A' => 'Protokol VRRP otomatis mendeteksi kegagalan routing upstream dan langsung menurunkan prioritas R-Utama di bawah 100 tanpa konfigurasi tracking tambahan.',
            'B' => 'R-Cadangan menaikkan prioritasnya secara dinamis ketika paket TCP pegawai gagal mendapat respons WAN sehingga mengambil alih peran Master dalam tiga detik.',
            'C' => 'R-Utama terus mengirim advertisement VRRP dan bertahan sebagai Master, sehingga trafik pegawai dikirim ke R-Utama yang putus WAN dan mengalami blackhole.',
            'D' => 'Kedua router otomatis beralih ke mode active-active load sharing pada satu Virtual IP yang sama sehingga separuh trafik pegawai tetap keluar lewat R-Cadangan.',
            'E' => 'R-Utama otomatis mengirim pesan Gratuitous ARP atas nama Virtual IP yang mengarahkan MAC tujuan seluruh PC pegawai menuju antarmuka LAN milik R-Cadangan.',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
Dalam protokol **VRRP (RFC 5798)**, router Master mengirim paket *VRRP Advertisement* berkala melalui antarmuka LAN (multicast `224.0.0.18`). Selama port LAN R-Utama masih menyala dan tetap mengirim advertisement berprioritas 150, **R-Cadangan menganggap R-Utama sehat** dan tetap diam di status Backup. Padahal, uplink WAN di R-Utama sudah putus sehingga seluruh paket keluar internet dari pegawai menumpuk dan terbuang (**blackhole**). Solusi wajib di produksi adalah memasang **Object Tracking / IP SLA** pada uplink WAN agar apabila uplink putus, prioritas VRRP R-Utama otomatis diturunkan (misal dikurangi 60 menjadi 90 < 100) sehingga memicu failover mulus ke R-Cadangan.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** VRRP standar hanya memantau keterjangkauan antarmuka LAN grup VRRP itu sendiri; tanpa *Object Tracking* eksplisit, VRRP tidak sadar akan putusnya interface WAN atau routing upstream.
- **Opsi B:** R-Cadangan hanya akan mengambil alih peran Master apabila berhenti menerima *VRRP Advertisement* selama interval *Master Down* (3 × interval + skew) atau menerima advertisement dengan prioritas lebih rendah daripada dirinya (`< 100`).
- **Opsi D:** Satu grup VRRP hanya memiliki tepat satu Master aktif; mode aktif-aktif membutuhkan dua grup VRRP terpisah (atau teknologi seperti GLBP).
- **Opsi E:** R-Utama tidak pernah mengirim Gratuitous ARP untuk menyerahkan Virtual MAC/IP selama dirinya masih berstatus Master dan belum ada perubahan prioritas/failover.

**Poin Kunci Ujian:** Kegagalan port *upstream WAN* saat port LAN masih menyala tidak memicu failover VRRP tanpa **Object/Interface Tracking** yang menurunkan priority Master di bawah Backup.
MD,
        'source_ref' => 'RFC 5798 (VRRP Version 3) & First Hop Redundancy Protocol Design',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Sebuah klaster basis data PostgreSQL dengan orkestrasi High Availability otomatis awalnya dibangun hanya menggunakan 2 node identik di dua ruang server terpisah tanpa node arbiter maupun mekanisme fencing. Ketika link jaringan antar-kedua ruang server terputus sementara kedua mesin tetap hidup, risiko arsitektural fatal apa yang muncul dan bagaimana rancangan kuorum yang benar?',
        'options' => [
            'A' => 'Pada partisi 2 node tanpa arbiter, algoritma Raft otomatis memilih node dengan alamat IP terbesar sebagai Primary sah sementara node lain turun menjadi read-only.',
            'B' => 'Untuk menghindari split-brain tanpa arbiter, desain paling aman memakai 4 node aktif genap agar setiap ruang server tetap menyimpan tepat dua replika basis data.',
            'C' => 'Demi menjaga ketersediaan tulis saat jaringan antar-ruang putus, mekanisme fencing/STONITH sebaiknya dimatikan agar kedua node tetap menerima transaksi paralel.',
            'D' => 'Terjadi ancaman Split-Brain karena kuorum (N/2 + 1) tidak terpenuhi di tiap partisi, sehingga desain wajib node ganjil (3 node atau 2+1 arbiter) plus fencing.',
            'E' => 'Node arbiter ketiga wajib memiliki NVMe setara node utama untuk menyalin penuh seluruh data basis data secara sinkron agar suaranya sah dihitung dalam kuorum.',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Algoritma konsensus terdistribusi (seperti **Raft/etcd/Consul/Pacemaker**) mensyaratkan kuorum mayoritas mutlak sebanyak **`floor(N / 2) + 1`** node agar satu sisi diizinkan menjadi Primary. Pada klaster `2` node (`2/2 + 1 = 2`), jika jaringan antar-ruang terputus (*network partition*), masing-masing ruang hanya melihat 1 node sehingga gagal mencapai kuorum (atau jika dipaksa tanpa kuorum, keduanya serentak menjadi Primary = **Split-Brain** dan merusak konsistensi data!). Desain HA yang sah wajib memiliki **jumlah node ganjil** (minimal **3 node**, atau 2 node database + **1 node witness/arbiter** di lokasi/zona ketiga) serta dilengkapi **Fencing / STONITH** (*Shoot The Other Node In The Head*) untuk memutus node yang terisolasi dengan aman.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Raft tidak pernah mengizinkan 1 dari 2 node memenangkan kuorum berdasar nomor IP terbesar; pada klaster 2 node, kehilangan koneksi ke peer membuat kuorum `2` mustahil dicapai kedua sisi.
- **Opsi B:** Jumlah node genap (seperti `4` node -> butuh kuorum `3`) sangat berisiko saat terjadi partisi `2 vs 2`, karena tak satu ruang pun mencapai kuorum `3`.
- **Opsi C:** Mematikan STONITH/fencing dan membiarkan dua node Primary menerima penulisan terpisah (*active-active split-brain*) pada satu basis data relasional memicu konflik dan kerusakan data fatal.
- **Opsi E:** Node arbiter/witness (misal *etcd voting member* ringan) hanya berpartisipasi dalam pemilihan konsensus kuorum dan metadata klaster, tidak wajib memiliki NVMe berkapasitas besar untuk menyalin penuh tabel basis data.

**Poin Kunci Ujian:** Kuorum HA = **`floor(N / 2) + 1`**; wajib gunakan **jumlah node ganjil** (3 node atau 2 + 1 witness) dan **Fencing/STONITH** guna mencegah **Split-Brain**.
MD,
        'source_ref' => 'Patroni / PostgreSQL HA Architecture & Distributed Consensus (Raft)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Dalam merancang replikasi basis data antara Pusat Data Primer di Jakarta dan Disaster Recovery Center (DRC) di Surabaya (jarak sekitar 780 km dengan RTT jaringan WAN ~15 ms) untuk aplikasi entri sensus bervolume transaksi penulisan sangat tinggi, mengapa arsitek infrastruktur lebih memilih replikasi asinkron dibandingkan replikasi sinkron penuh meskipun berkonsekuensi terhadap nilai RPO?',
        'options' => [
            'A' => 'Replikasi sinkron menunggu konfirmasi tulis di Surabaya sebelum commit di Jakarta (menambah 15 ms per tulis), sedangkan asinkron menjaga kecepatan dengan RPO kecil.',
            'B' => 'Replikasi asinkron menjamin nilai RPO tepat nol detik mutlak tanpa risiko kehilangan transaksi bila jalur fiber optik antara Jakarta dan Surabaya terputus mendadak.',
            'C' => 'Replikasi sinkron tidak mampu melayani lebih dari satu koneksi baca secara bersamaan sehingga memaksa seluruh kueri read-only dialihkan keluar dari klaster DRC.',
            'D' => 'Replikasi asinkron secara otomatis memangkas waktu pemulihan RTO menjadi nol detik tanpa membutuhkan promosi replika Surabaya maupun pembaruan endpoint DNS.',
            'E' => 'Replikasi sinkron melipatgandakan konsumsi bandwidth WAN sepuluh kali lipat karena mengirim ulang seluruh isi tabel penuh setiap kali satu transaksi di-commit.',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Pada **replikasi sinkron**, transaksi penulisan di Jakarta tidak boleh dianggap selesai (*commit*) sebelum log WAL diterima dan dikonfirmasi aman oleh server DRC di Surabaya. Pada jarak ~780 km (`RTT ~ 15 ms`), setiap transaksi penulisan menanggung tambahan jeda jaringan `>= 15 ms` sehingga throughput transaksi menurun drastis dan apabila koneksi WAN putus, layanan primer dapat terhenti (*stall*). Sebaliknya, **replikasi asinkron** menyelesaikan transaksi di Jakarta segera setelah tulis lokal sehingga performa aplikasi tetap responsif, dengan kompromi **RPO (Recovery Point Objective)** bernilai kecil (detik/milidetik, bukan mutlak nol) bila bencana mendadak terjadi.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** **RPO = 0** (nol kehilangan data) merupakan keunggulan dari **replikasi sinkron**, bukan asinkron.
- **Opsi C:** Replikasi sinkron tetap mengizinkan kueri baca (*read-only replica* / *hot standby*) secara paralel di sisi sekunder maupun primer; kendala utamanya adalah penalti latensi tulis sebesar RTT WAN.
- **Opsi D:** Replikasi asinkron tidak otomatis memberi **RTO = 0**; proses failover DRC tetap membutuhkan promosi replika, sinkronisasi endpoint/DNS, dan verifikasi integritas.
- **Opsi E:** Replikasi sinkron hanya mengirimkan rekaman perubahan WAL (*Write-Ahead Log*) inkremental per transaksi, bukan mengirim ulang keseluruhan tabel penuh setiap commit.

**Poin Kunci Ujian:** Jarak jauh (`> 50-100 km` / RTT besar) -> **Replikasi Asinkron** (performa tinggi, RPO > 0 kecil); jarak dekat/metro (`RTT < 1-2 ms`) -> layak **Replikasi Sinkron** (RPO = 0).
MD,
        'source_ref' => 'NIST SP 800-34 (Contingency Planning) & Database DRP Engineering',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Menjelang rilis publikasi data nasional berbeban tinggi, tim infrastruktur ingin meluncurkan versi terbaru portal web di klaster Kubernetes + Ingress Controller dengan mengarahkan tepat 5% trafik pengguna nyata terlebih dahulu ke versi baru untuk mengobservasi laju eror dan latensi, lalu menaikkannya bertahap menjadi 25%, 50%, dan 100%. Strategi rilis infrastruktur yang paling tepat diterapkan adalah...',
        'options' => [
            'A' => 'Strategi Recreate Deployment dengan mematikan seluruh pod versi lama ke nol terlebih dahulu sebelum menjalankan pod versi baru agar pembagian 5% sesi tidak bentrok.',
            'B' => 'Strategi Blue-Green Deployment standar dengan pengalihan DNS langsung yang memindahkan 100% trafik produksi ke versi baru sekaligus tanpa pemantauan bertahap.',
            'C' => 'Strategi Shadow Traffic (Dark Launch) yang menyalin 100% permintaan produksi secara asinkron ke versi baru tanpa mengembalikan respons versi baru ke pengguna.',
            'D' => 'Strategi Rolling Update bawaan Deployment dengan maxSurge 1 yang mengganti pod bertahap tanpa kemampuan traffic splitting berbobot presisi 5% di Ingress.',
            'E' => 'Strategi Canary Deployment dengan traffic splitting berbobot pada Ingress atau Service Mesh guna menguji versi baru pada sebagian kecil trafik secara bertahap.',
        ],
        'correct_answer' => 'E',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi E):**
**Canary Deployment** melepaskan versi baru ke sebagian kecil proporsi pengguna nyata secara terukur (misal **5% -> 25% -> 50% -> 100%**) melalui fitur *weighted traffic splitting* pada Ingress Controller (NGINX/Envoy) atau Service Mesh (Istio/Cilium). Bila metrik error rate (HTTP 5xx) atau latensi meningkat pada tahap 5%, trafik dapat segera dikembalikan penuh ke versi stabil dengan dampak minimal hanya pada 5% pengguna.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** `Recreate` menyebabkan **downtime penuh** karena layanan lama dimatikan sebelum versi baru hidup, dan tidak mendukung pembagian trafik 5%.
- **Opsi B:** `Blue-Green` klasik memang zero-downtime dan cepat untuk rollback, tetapi memindahkan **100% trafik sekaligus** dalam satu langkah (bukan uji bertahap 5%-25%-50%).
- **Opsi C:** `Shadow Traffic / Traffic Mirroring` hanya menduplikasi trafik secara pasif ke backend bayangan untuk menguji beban/log tanpa melayani respons nyata kepada 5%–100% pengguna akhir.
- **Opsi D:** Rolling Update standar tanpa *weighted traffic splitting* mendistribusikan beban kasar berdasar rasio jumlah pod dan tidak memberikan kontrol persentase presisi bertahap 5% -> 25% -> 50% -> 100% di Ingress.

**Poin Kunci Ujian:** `Canary` = rilis bertahap berbasis persentase trafik (`5% -> 25% -> 100%`); `Blue-Green` = alih saklar instan `0% <-> 100%` dua lingkungan paralel; `Recreate` = matikan dulu baru nyalakan (ada downtime).
MD,
        'source_ref' => 'Kubernetes / Argo Rollouts Progressive Delivery Architecture',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Setelah beroperasi tiga tahun, 12 server web produksi di klaster aplikasi mengalami Configuration Drift karena administrator kerap melakukan SSH manual untuk menambal paket dan mengedit berkas konfigurasi secara berbeda-beda di tiap server sehingga gagal direproduksi saat pemulihan bencana. Pendekatan arsitektur infrastruktur modern manakah yang paling efektif menghilangkan masalah ini secara permanen?',
        'options' => [
            'A' => 'Membuka sesi SSH paralel ke seluruh 12 server memakai tmux broadcast agar operator dapat menjalankan skrip bash perbaikan serentak di mesin produksi aktif.',
            'B' => 'Menerapkan Immutable Infrastructure tanpa perubahan SSH manual, membangun ulang image terstandar dari kode IaC lewat CI/CD, lalu mengganti instance lama.',
            'C' => 'Menjadwalkan skrip bash ad-hoc melalui crontab lokal pada tiap server untuk menyalin berkas konfigurasi antar-node secara peer-to-peer tanpa repositori Git.',
            'D' => 'Mengonsolidasikan kedua belas node menjadi satu mesin VM berskala vertikal besar serta mengandalkan snapshot manual bulanan agar konfigurasinya selalu sama.',
            'E' => 'Mematikan pembaruan paket sistem operasi secara otomatis dan hanya menyalin biner aplikasi via SCP manual agar pustaka dasar server selalu tetap sepanjang tahun.',
        ],
        'correct_answer' => 'B',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi B):**
**Configuration Drift** muncul ketika server hidup dimodifikasi berulang secara *ad-hoc* (*snowflake servers*), membuat lingkungan produksi menyimpang dari dokumentasi dan sulit dipulihkan. Praktik terbaik modern adalah **Immutable Infrastructure**: setiap pembaruan paket, tambalan keamanan, atau ubahan konfigurasi ditulis ke dalam kode **Infrastructure as Code (IaC)** / Dockerfile / Packer, diuji otomatis lewat pipeline CI/CD untuk membangun **image baru yang identik**, lalu instance lama diganti (*replace*) dengan instance dari image baru tanpa pernah mengedit server produksi secara manual via SSH.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menjalankan skrip langsung via `tmux` paralel ke mesin hidup tetap merupakan praktik *mutable infrastructure* yang rawan gagal sebagian (*partial drift*) jika satu server sedang sibuk atau putus SSH.
- **Opsi C:** Menyalin konfigurasi secara peer-to-peer tanpa *Single Source of Truth* (Git + IaC) tetap menyebarkan penyimpangan manual dan tidak dapat direproduksi saat pemulihan bencana dari nol.
- **Opsi D:** Menggabungkan 12 server menjadi satu VM berskala vertikal menghilangkan skalabilitas horizontal/HA (*SPOF*) dan snapshot manual tetap tidak merekam perubahan secara deklaratif.
- **Opsi E:** Menghentikan pembaruan keamanan OS dan menyalin biner via SCP manual membiarkan kerentanan OS terbuka sekaligus tetap membuka peluang perbedaan versi pustaka antar-node.

**Poin Kunci Ujian:** Lawan dari *Configuration Drift* adalah **IaC + Immutable Infrastructure** (bangun image baru lewat CI/CD, ganti instance, jangan modifikasi manual di produksi).
MD,
        'source_ref' => 'CNCF Cloud Native Principles & HashiCorp Immutable Infrastructure Guide',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Saat survei daring dibuka, pengguna mengeluh pemuatan formulir lambat hingga 8 detik, padahal metrik Prometheus menunjukkan utilisasi CPU dan RAM seluruh node di bawah 35% dan log akses Nginx seluruhnya berstatus 200 OK. Komponen pilar Observability manakah yang paling tepat diaktifkan untuk menemukan secara presisi titik perlambatan di antara layanan gateway, antrean pesan, dan kueri basis data?',
        'options' => [
            'A' => 'Menaikkan frekuensi pengambilan metrik CPU dan memori node di Prometheus dari 15 detik menjadi 1 detik untuk menangkap lonjakan beban mikro pada host.',
            'B' => 'Mengaktifkan pengumpulan log akses Nginx ke server Loki atau ELK guna memfilter baris permintaan lambat pada layanan gateway maupun antrean pesan.',
            'C' => 'Memasang agen SNMPv3 dan pemantau perangkat keras IPMI di tiap server fisik guna mengaudit suhu prosesor serta antrean paket NIC Layer 2 secara berkala.',
            'D' => 'Mengaktifkan Distributed Tracing dengan menyisipkan Trace ID dari Ingress hingga basis data guna memetakan durasi tiap span layanan secara menyeluruh.',
            'E' => 'Menambahkan uji ketersediaan sintetik (Synthetic HTTP Ping) tiap menit guna mencatat apakah beranda hingga basis data mengembalikan HTTP 200 atau timeout.',
        ],
        'correct_answer' => 'D',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi D):**
Tiga pilar utama **Observability** modern terdiri atas **Metrics** (agregat waktu seperti CPU/RAM/RPS), **Logs** (catatan peristiwa diskret), dan **Traces**. Ketika metrik CPU/RAM rendah dan log HTTP menunjukkan `200 OK` (sukses namun lambat 8 detik), metrik maupun log tunggal tidak langsung menunjukkan di komponen hilir mana waktu 8 detik itu habis. **Distributed Tracing** (seperti OpenTelemetry + Jaeger/Tempo) melacak satu perjalanan permintaan utuh lintas batas jaringan menggunakan **Trace ID** dan memecahnya menjadi **Span** per microservice, antrean broker, dan kueri SQL sehingga bottleneck langsung terlihat jelas.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Mempercepat interval scraping CPU/RAM host di Prometheus tetap hanya melihat utilisasi infrastruktur node secara agregat (yang sudah terlihat di bawah 35%), tidak merinci di microservice atau kueri SQL mana waktu 8 detik terpakai.
- **Opsi B:** Mengumpulkan log akses Nginx saja (yang seluruhnya sudah berstatus `200 OK`) hanya memperlihatkan total waktu respon di proxy tepi, tidak memecah durasi internal pada antrean pesan maupun kueri basis data tanpa korelasi Trace ID.
- **Opsi C:** Pemantauan SNMP/IPMI memantau kesehatan perangkat keras fisik dan antarmuka jaringan, bukan memetakan latensi transaksi aplikasi lintas layanan terdistribusi.
- **Opsi E:** *Synthetic Monitoring* dari luar hanya mengonfirmasi gejala total waktu muat 8 detik yang dialami pengguna, tanpa memberi visibilitas *white-box* pada span internal penyebab keterlambatan.

**Poin Kunci Ujian:** Tiga pilar Observability: **Metrics** (apa yang terjadi/berapa angkanya), **Logs** (detail kejadian tertentu), **Distributed Tracing** (di layanan/span mana latensi permintaan terdistribusi terjadi).
MD,
        'source_ref' => 'OpenTelemetry Specification & Cloud Native Observability Guide',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Sebuah instansi daerah meluncurkan aplikasi layanan baru yang dihosting di server mandiri kantor tanpa terdaftar dalam Arsitektur SPBE Instansi, tidak terhubung dengan Sistem Penghubung Layanan Pemerintah (SPLP), dan terhubung langsung ke internet komersial tanpa audit keamanan BSSN. Menurut kerangka tata kelola Arsitektur SPBE Nasional (Perpres 132/2022), dampak utama dari praktik silo infrastruktur tersebut adalah...',
        'options' => [
            'A' => 'Aplikasi dianggap memenuhi kemandirian infrastruktur SPBE karena tidak membebani kapasitas komputasi Pusat Data Nasional maupun jalur Jaringan Intra Pemerintah.',
            'B' => 'Efisiensi total belanja TI instansi meningkat dalam jangka panjang karena pemeliharaan ruang server mandiri lebih hemat dibanding konsolidasi layanan ke PDN.',
            'C' => 'Terjadi duplikasi belanja infrastruktur komputasi, gagal terwujudnya interoperabilitas layanan via SPLP dan JIP, serta meningkatnya celah keamanan siber.',
            'D' => 'Pertukaran data antar-instansi menjadi lebih gesit karena integrasi API langsung tidak terikat antrean orkestrasi SPLP maupun skema metadata Satu Data.',
            'E' => 'Risiko keamanan sistem elektronik tetap terkendali setara PDN selama aplikasi berjalan di balik NAT router internet kantor tanpa perlu audit keamanan BSSN.',
        ],
        'correct_answer' => 'C',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi C):**
**Perpres No. 132 Tahun 2022** tentang Arsitektur SPBE Nasional mengintegrasikan enam domain (Proses Bisnis, Data & Informasi, Infrastruktur SPBE, Aplikasi SPBE, Keamanan SPBE, dan Layanan SPBE) untuk membasmi pembangunan sistem yang terfragmentasi (*silo*). Membangun server mandiri di luar perencanaan arsitektur instansi, tanpa SPLP/JIP, dan tanpa pengendalian keamanan standar BSSN menyebabkan **pemborosan dan duplikasi infrastruktur**, **kegagalan interoperabilitas data antar-instansi**, serta **risiko keamanan siber tinggi** di luar pengawasan terpadu.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Praktik membangun sistem silo di luar PDN/JIP/SPLP justru menyalahi prinsip efisiensi dan keterpaduan Arsitektur SPBE Nasional.
- **Opsi B:** Mengelola ruang server, pendingin, UPS, dan SDM keamanan secara terpisah di tiap kantor justru melipatgandakan *Total Cost of Ownership (TCO)* dibanding konsolidasi terpusat.
- **Opsi D:** Tanpa standar antarmuka SPLP dan Satu Data, pertukaran data antar-instansi menjadi lambat, rapuh (*point-to-point*), atau tidak kompatibel secara semantik.
- **Opsi E:** NAT pada router internet komersial hanyalah translasi alamat IP (bukan kontrol keamanan setara standar BSSN 4/2021 & 8/2020) dan tidak menggantikan kewajiban audit keamanan sistem elektronik publik.

**Poin Kunci Ujian:** Enam domain Arsitektur SPBE Perpres 132/2022 dirancang saling mengikat untuk mencegah **duplikasi belanja infrastruktur**, menjamin **interoperabilitas (SPLP/JIP)**, dan menegakkan **standar keamanan terpadu**.
MD,
        'source_ref' => 'Perpres No. 132 Tahun 2022 (Arsitektur SPBE Nasional)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Agar layanan DNS otoritatif dan pintu masuk portal publik instansi berskala nasional tetap cepat diakses pengguna dari seluruh Indonesia sekaligus tahan menghadapi serangan DDoS masif, tim infrastruktur mengimplementasikan arsitektur BGP Anycast di empat Point of Presence (Jakarta, Surabaya, Medan, dan Makassar). Bagaimana mekanisme kerja teknis BGP Anycast tersebut?',
        'options' => [
            'A' => 'Keempat node PoP mengiklankan blok prefix IP yang identik lewat BGP sehingga routing internet otomatis mengarahkan pengguna ke PoP terdekat secara topologis.',
            'B' => 'Setiap lokasi PoP mengumumkan prefix IP publik berbeda-beda lalu melakukan proxy balik seluruh query DNS menuju satu server otoritatif induk di Jakarta.',
            'C' => 'Keempat node PoP memakai satu alamat IP publik yang sama melalui mekanisme DNS Round-Robin tanpa BGP sehingga klien otomatis memilih rute terpendek.',
            'D' => 'Protokol BGP Anycast menggandakan setiap permintaan pengguna secara multicast ke keempat PoP sekaligus lalu klien memilih paket balasan paling cepat tiba.',
            'E' => 'Arsitektur BGP Anycast hanya layak bagi trafik koneksi TCP berumur panjang seperti transfer berkas besar dan tidak cocok untuk protokol UDP DNS yang singkat.',
        ],
        'correct_answer' => 'A',
        'explanation_md' => <<<'MD'
**Analisis Jawaban Benar (Opsi A):**
Dalam arsitektur **BGP Anycast**, beberapa lokasi geografis (*Point of Presence / PoP*) yang tersebar mengonfigurasikan alamat IP yang identik pada antarmuka layanan dan masing-masing **mengiklankan prefix IP yang sama ke jaringan internet melalui protokol BGP**. Berdasarkan algoritma pemilihan rute terbaik BGP (umumnya *AS-Path* terpendek / kedekatan topologi jaringan), router internet otomatis menyalurkan paket dari pengguna di Sumatera ke PoP Medan, pengguna di Jawa Timur ke PoP Surabaya, dst. Ketika terjadi banjir trafik DDoS terdistribusi, beban serangan terpecah dan terserap secara lokal di masing-masing PoP terdekat dari sumber serangan tanpa melumpuhkan satu pusat data tunggal.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Jika memakai prefix berbeda dan meneruskan semua query ke satu server Jakarta, arsitektur tersebut menjadi *Unicast* dengan proxy terpusat (bukan Anycast) dan tetap menciptakan *bottleneck* di Jakarta.
- **Opsi C:** DNS Round-Robin hanya memutar daftar beberapa alamat IP berbeda pada jawaban DNS; tanpa pengumuman prefix IP identik melalui BGP, router internet tidak dapat merutekan satu IP yang sama ke banyak lokasi PoP.
- **Opsi D:** Anycast mengirimkan paket hanya ke **satu tujuan terdekat** (*one-to-nearest*), bukan menggandakan paket ke seluruh node secara multicast (*one-to-many*).
- **Opsi E:** Layanan **DNS (UDP port 53)** yang bersifat *stateless* satu permintaan-satu jawaban justru paling ideal untuk BGP Anycast, sedangkan koneksi TCP berumur panjang lebih sensitif bila terjadi perpindahan rute BGP di tengah sesi.

**Poin Kunci Ujian:** **BGP Anycast** (*one-to-nearest*) = satu prefix IP sama diumumkan dari banyak PoP BGP -> latensi minimal (rute terdekat) + isolasi/mitigasi DDoS terdistribusi.
MD,
        'source_ref' => 'RFC 4786 (Operation of Anycast Services) & DNS Infrastructure Design',
        'difficulty' => 'sedang',
    ],
];
