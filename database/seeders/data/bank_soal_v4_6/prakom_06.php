<?php

return [
    // ==================== SESSION 4 (17 soal: Studi Kasus Implementasi & Komparasi Konsep Ketat) ====================
    [
        'session_pack' => 'session_4',
        'stem' => 'Portal diseminasi hasil Sensus Ekonomi BPS menuntut ketersediaan tanpa henti (zero-downtime) saat rilis besar dilakukan. Tim wajib melakukan pengujian asap penuh pada lingkungan produksi identik sebelum trafik publik masuk, serta harus mampu melakukan pengembalian versi stabil dalam hitungan detik bila terjadi galat setelah pengalihan router, meski harus menanggung biaya kapasitas komputasi ganda selama masa rilis. Strategi deployment CI/CD mana yang paling tepat dipilih?',
        'options' => [
            'A' => 'Rolling Update bertahap dengan mengganti pod lama satu per satu memakai versi rilis terbaru pada klaster aktif produksi',
            'B' => 'Recreate Deployment dengan menghentikan seluruh pod aktif lalu menyalakan versi terbaru setelah migrasi selesai penuh',
            'C' => 'Blue-Green Deployment dengan menyiapkan klaster siaga terpisah untuk uji prarilis penuh lalu membalik rute router instan',
            'D' => 'Canary Release dengan mengalirkan lima persen trafik awal ke versi baru sambil mengevaluasi telemetri error dan latensi',
            'E' => 'Shadow Traffic Deployment dengan menggandakan permintaan produksi asinkron ke lingkungan baru tanpa membalas respons klien',
        ],
        'correct_answer' => 'C',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi C):**
**Blue-Green Deployment** memelihara dua lingkungan produksi yang terpisah dan identik (*Blue* sebagai versi aktif saat ini dan *Green* sebagai versi rilis baru). Tim dapat memverifikasi *Green* secara penuh sebelum router/*load balancer* mengalihkan 100% trafik secara seketika (*zero-downtime*). Bila ditemukan galat pasca-rilis, *rollback* instan cukup dilakukan dengan mengembalikan rute *load balancer* ke *Blue*, dengan konsekuensi biaya infrastruktur sementara 2 kali lipat.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Rolling Update* mengganti instans secara bertahap tanpa menggandakan seluruh infrastruktur, tetapi membuat versi lama dan baru berjalan bersamaan sehingga *rollback* tidak instan dan tidak menyediakan lingkungan terisolasi untuk verifikasi penuh sebelum trafik masuk.
- **Opsi B:** *Recreate Deployment* menghentikan versi lama sepenuhnya sebelum menyalakan versi baru, sehingga pasti menimbulkan *downtime* dan melanggar syarat ketersediaan tanpa henti.
- **Opsi D:** *Canary Release* meminimalkan dampak kerusakan dengan memindahkan porsi trafik kecil secara bertahap untuk memantau telemetri produksi nyata, bukan pengalihan instan menyeluruh setelah verifikasi pra-trafik pada dua klaster identik.
- **Opsi E:** *Shadow Traffic* hanya menyalin trafik masuk secara bayangan untuk uji beban/perilaku diam-diam tanpa melayani respons ke pengguna, sehingga bukan strategi pengalihan rilis produksi lengkap dengan *instant rollback*.

**Poin Kunci Ujian:** Pilih **Blue-Green** bila syarat utamanya *zero-downtime*, verifikasi penuh di lingkungan identik sebelum trafik masuk, *instant rollback*, dan toleransi biaya infrastruktur ganda sementara.',
        'source_ref' => 'Continuous Delivery (Jez Humble) & Dokumentasi DevOps CI/CD',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Tim rekayasa perangkat lunak membandingkan peluncuran fitur baru dasbor statistik memakai mekanisme Canary Deployment dan eksperimen A/B Testing melalui routing di API Gateway. Manakah pernyataan komparasi yang paling tepat membedakan tujuan teknis, kriteria penentuan kelompok trafik, serta indikator keberhasilan kedua pendekatan tersebut?',
        'options' => [
            'A' => 'Canary mengalirkan trafik bertahap berdasar indikator error dan latensi untuk meredam risiko rilis, sedangkan A/B Testing membagi segmen kohort guna mengukur dampak konversi fitur',
            'B' => 'Canary beroperasi khusus pada lapisan router berbasis header cookie sesi tetap tanpa bobot server, sedangkan A/B Testing hanya menilai metrik CPU dan memori sebelum rilis penuh',
            'C' => 'Canary mensyaratkan dua klaster panas paralel agar rollback instan tanpa trafik bersama, sedangkan A/B Testing menghentikan seluruh node lama sebelum kedua varian fitur ditayangkan',
            'D' => 'Canary bertujuan membandingkan hipotesis keterlibatan pengguna pada dua desain antarmuka, sedangkan A/B Testing menaikkan bobot lalu lintas rilis otomatis hingga seratus persen',
            'E' => 'Canary menyalin permintaan HTTP produksi secara asinkron ke klaster bayangan tanpa membalas klien, sedangkan A/B Testing hanya membatasi uji fitur pada kelompok internal pengembang',
        ],
        'correct_answer' => 'A',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi A):**
Meskipun sama-sama membagi trafik produksi, **Canary Deployment** adalah teknik *release engineering* untuk mengurangi risiko kegagalan operasional (mengalirkan misalnya 5% → 25% → 100% trafik ke versi baru sambil memantau *error rate*, CPU, dan latensi p95/p99). Sebaliknya, **A/B Testing** adalah metode eksperimen produk berbasis hipotesis untuk membandingkan dua varian fitur (A vs B) pada segmen/kohort pengguna guna mengukur metrik bisnis atau konversi seperti tingkat unduhan atau penyelesaian formulir.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Pemilihan bobot *upstream* berbasis persentase atau *header* sama-sama dipakai pada *routing*, tetapi pengukuran stabilitas CPU/memori adalah metrik **Canary**, bukan tujuan utama **A/B Testing**.
- **Opsi C:** Penggandaan dua klaster panas paralel untuk *rollback* instan adalah ciri **Blue-Green Deployment**, sedangkan menghentikan seluruh node lama sebelum rilis baru adalah **Recreate Deployment** (bukan A/B Testing).
- **Opsi D:** Menukar terbalik fungsi keduanya: pengujian hipotesis keterlibatan dua desain antarmuka adalah **A/B Testing**, sedangkan peningkatan porsi lalu lintas bertahap dari persentase kecil ke 100% adalah **Canary**.
- **Opsi E:** Menyalin permintaan HTTP ke klaster bayangan tanpa membalas respons klien adalah **Shadow Traffic / Mirroring**, sedangkan pengujian fitur hanya di lingkungan internal sebelum rilis publik merupakan **Alpha / Dogfooding Testing**.

**Poin Kunci Ujian:** **Canary** menguji keandalan teknis rilis sebelum *rollout* penuh; **A/B Testing** mengukur efektivitas produk/UX antar varian.',
        'source_ref' => 'SRE Workbook (Google) & Arsitektur Rilis Modern',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Suatu lembaga pemerintah membangun sistem informasi tata naskah dan jejak audit kearsipan dengan persyaratan regulasi hukum yang sudah final dan terkunci sejak awal kontrak. Aturan proyek mewajibkan setiap dokumen fase perancangan dipetakan satu-lawan-satu secara eksplisit dengan rencana verifikasi pengujiannya sebelum pengkodean dimulai, mulai dari spesifikasi kebutuhan hingga desain modul rinci. Model SDLC manakah yang paling sesuai?',
        'options' => [
            'A' => 'Waterfall Klasik, karena seluruh fase diselesaikan sekuensial lalu penyusunan rencana skenario pengujian baru dimulai di akhir setelah pengkodean usai',
            'B' => 'Spiral Model (Boehm), karena berfokus mengulang pembuatan prototipe terbuka dan eksplorasi perubahan lingkup kebutuhan bebas pada setiap putaran kuadran',
            'C' => 'Rapid Application Development (RAD), karena menekankan perakitan komponen cepat berbasis prototipe agar tim dapat meringkas spesifikasi desain rinci',
            'D' => 'Scrum Iteratif, karena menunda penetapan seluruh arsitektur modul maupun kriteria verifikasi hingga umpan balik diperoleh pada Sprint Review bertahap',
            'E' => 'V-Model (Verification and Validation), karena memasangkan tiap jenjang spesifikasi desain secara langsung dengan rencana pengujian pada level yang setara',
        ],
        'correct_answer' => 'E',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi E):**
**V-Model** memperluas pendekatan sekuensial dengan memetakan sisi kiri (*Verification*: Requirements → System Design → Architecture Design → Module Design) secara langsung dan simetris ke sisi kanan (*Validation*: Acceptance Testing ↔ Requirements, System Testing ↔ System Design, Integration Testing ↔ Architecture Design, Unit Testing ↔ Module Design). Model ini ideal bagi proyek berkebutuhan stabil, terikat regulasi audit ketat, dan menuntut perencanaan pengujian sejak fase awal.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Pada *Waterfall* konvensional, aktivitas pengujian ditempatkan sebagai fase tunggal di hilir setelah implementasi, bukan berpasangan eksplisit pada tiap level desain sejak fase awal.
- **Opsi B:** *Spiral Model* berorientasi pada mitigasi risiko dan iterasi prototipe untuk proyek berketidakpastian tinggi, bukan kontrak regulasi final yang menuntut kesesuaian desain-pengujian kaku sejak awal.
- **Opsi C:** *RAD* mengutamakan kecepatan perakitan prototipe cepat dengan dokumentasi ringan, kurang ideal untuk sistem audit hukum dengan kontrak rinci terkunci.
- **Opsi D:** *Scrum* dirancang untuk kebutuhan dinamis yang berkembang lintas *Sprint*, bukan proyek regulasi dengan rancangan dan peta verifikasi yang sudah terkunci di awal kontrak.

**Poin Kunci Ujian:** Ciri khas **V-Model** adalah pasangan simetris antara setiap fase definisi/desain dan level pengujiannya sejak awal siklus hidup.',
        'source_ref' => 'Software Engineering (Ian Sommerville) & Modul RPL',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Dalam Class Diagram UML sistem pendataan statistik, entitas WilayahKerja dapat menaungi nol atau banyak entitas PetugasPencacah, tetapi seorang PetugasPencacah tetap eksis dan dapat dipindahkan apabila WilayahKerja tertentu dimekarkan atau dihapus. Sebaliknya, entitas Kuesioner wajib tersusun atas satu atau banyak entitas BlokPertanyaan yang tidak memiliki siklus hidup mandiri jika Kuesioner dihapus. Kombinasi relasi dan multiplisitas yang benar adalah...',
        'options' => [
            'A' => 'Composition antara WilayahKerja (1) dan PetugasPencacah (0..*) serta Dependency antara Kuesioner (1..*) dan BlokPertanyaan (1)',
            'B' => 'Aggregation wajik putih pada WilayahKerja (0..1) ke PetugasPencacah (0..*) serta Composition wajik hitam pada Kuesioner (1) ke BlokPertanyaan (1..*)',
            'C' => 'Generalization panah segitiga pada WilayahKerja (1..*) ke PetugasPencacah (1) serta Association biasa pada Kuesioner (0..*) ke BlokPertanyaan (0..1)',
            'D' => 'Composition wajik hitam pada WilayahKerja (0..*) ke PetugasPencacah (1) serta Aggregation wajik putih pada Kuesioner (0..1) ke BlokPertanyaan (0..*)',
            'E' => 'Realization garis putus-putus pada WilayahKerja (1) ke PetugasPencacah (1..*) serta Aggregation wajik putih pada Kuesioner (1) ke BlokPertanyaan (0..1)',
        ],
        'correct_answer' => 'B',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi B):**
1. **WilayahKerja ↔ PetugasPencacah:** Petugas tetap dapat hidup mandiri dan berpindah wilayah bila suatu `WilayahKerja` dihapus, sehingga kepemilikannya lemah (**Aggregation**, simbol wajik putih/kosong di sisi `WilayahKerja`). Karena petugas bisa sementara belum ditugaskan atau berpindah, multiplisitas sisi `WilayahKerja` adalah `0..1` (atau `1`), dan sisi `PetugasPencacah` adalah `0..*`.
2. **Kuesioner ↔ BlokPertanyaan:** `BlokPertanyaan` bergantung mutlak pada `Kuesioner` dan ikut musnah saat induk dihapus (**Composition**, simbol wajik hitam penuh di sisi `Kuesioner`). Dalam UML, sisi induk *Composition* maksimal `1` (kepemilikan eksklusif satu induk) dan sisi bagian wajib `1..*` ("satu atau banyak").

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menggunakan *Composition* untuk relasi petugas-wilayah salah karena petugas tidak ikut musnah saat wilayah dihapus, dan *Dependency* tidak menyatakan kepemilikan struktural ber-multiplisitas tetap.
- **Opsi C:** *Generalization* berarti pewarisan (*is-a*), bukan hubungan wadah dengan bagian (*has-a*).
- **Opsi D:** Menukar terbalik *Composition* (seharusnya untuk `Kuesioner-BlokPertanyaan`) dan *Aggregation*, serta menempatkan multiplisitas `0..*` di sisi induk *Composition* (mustahil karena satu bagian komposisi tidak boleh dimiliki banyak induk sekaligus).
- **Opsi E:** *Realization* adalah implementasi *interface* oleh kelas, bukan relasi wadah dan bagian.

**Poin Kunci Ujian:** **Aggregation** (wajik kosong) = bagian tetap hidup saat induk dihapus; **Composition** (wajik hitam) = bagian mati bersama induk dan sisi induk bernilai maksimal `1`.',
        'source_ref' => 'OMG UML 2.5.1 Specification & Ebook Dasar RPL',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Pada pemodelan Use Case Diagram sistem pelaporan survei: (1) Supervisor memiliki seluruh kemampuan eksekusi Use Case milik Enumerator ditambah Use Case khusus ValidasiData; (2) Setiap eksekusi KirimKuesioner wajib menyertakan proses CekKelengkapanIsian; (3) UnggahFotoAnomali hanya disisipkan secara kondisional apabila di dalam KirimKuesioner terdeteksi titik koordinat di luar poligon desa. Pemodelan relasi UML yang benar untuk ketiga skenario adalah...',
        'options' => [
            'A' => 'Panah garis putus-putus include dari Enumerator ke Supervisor, panah include dari CekKelengkapanIsian ke KirimKuesioner, dan panah extend dari KirimKuesioner ke UnggahFotoAnomali',
            'B' => 'Panah garis penuh segitiga dari Enumerator ke Supervisor, panah extend dari KirimKuesioner ke CekKelengkapanIsian, dan panah include dari UnggahFotoAnomali ke KirimKuesioner',
            'C' => 'Panah garis putus-putus extend dari Supervisor ke Enumerator, panah association dari KirimKuesioner ke CekKelengkapanIsian, dan panah generalization dari UnggahFotoAnomali ke KirimKuesioner',
            'D' => 'Panah penuh segitiga dari Supervisor ke Enumerator, panah include dari KirimKuesioner ke CekKelengkapanIsian, dan panah extend dari UnggahFotoAnomali ke KirimKuesioner',
            'E' => 'Panah asosiasi dua arah antara Supervisor dan Enumerator, panah generalization dari KirimKuesioner ke CekKelengkapanIsian, dan panah extend dari KirimKuesioner menuju UnggahFotoAnomali',
        ],
        'correct_answer' => 'D',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi D):**
1. **Actor Generalization:** Aktor anak (`Supervisor`) mewarisi seluruh relasi use case dari aktor induk (`Enumerator`), digambarkan dengan garis penuh berujung segitiga kosong dari anak (`Supervisor`) mengarah ke induk (`Enumerator`).
2. **«include» (Wajib):** `KirimKuesioner` selalu menyertakan `CekKelengkapanIsian`, sehingga panah garis putus-putus berstereotipe `<<include>>` mengarah dari *base use case* (`KirimKuesioner`) ke *included use case* (`CekKelengkapanIsian`).
3. **«extend» (Kondisional):** `UnggahFotoAnomali` bersifat opsional tergantung kondisi extension point pada `KirimKuesioner`, sehingga panah putus-putus berstereotipe `<<extend>>` mengarah dari *extension use case* (`UnggahFotoAnomali`) ke *base use case* (`KirimKuesioner`).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Relasi antar-aktor memakai *Generalization*, bukan `<<include>>`, dan arah panah `<<include>>` serta `<<extend>>` pada opsi ini terbalik seluruhnya.
- **Opsi B:** Arah pewarisan aktor terbalik (seharusnya anak → induk) dan stereotipe wajib/opsional tertukar.
- **Opsi C:** `<<extend>>` tidak berlaku antar-aktor, dan relasi pewarisan bukan untuk penyisipan kondisional antar use case.
- **Opsi E:** *Generalization* antar use case berarti spesialisasi varian use case (misalnya `BayarQRIS` mewarisi `BayarTagihan`), bukan sub-proses wajib seperti `<<include>>`, dan arah panah `<<extend>>` terbalik.

**Poin Kunci Ujian:** Ingat arah panah UML Use Case: **Generalization** (anak → induk), **«include»** (utama → wajib), **«extend»** (tambahan → utama).',
        'source_ref' => 'OMG UML 2.5.1 Specification (Use Cases)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Dalam merancang Sequence Diagram UML alur pengajuan data API: (1) PortalWeb memanggil metode validasiSkema() pada GatewayService dan menunggu hasil kembalian sebelum melanjutkan baris berikutnya; (2) Jika skema valid maka GatewayService mengirim pesan antrean kirimLogAudit() ke BrokerPesan tanpa menunggu respons selesai, sedangkan jika tidak valid langsung membalas kode error ke PortalWeb. Notasi UML Sequence yang tepat untuk menggambarkan aliran tersebut adalah...',
        'options' => [
            'A' => 'Panah terbuka tanpa isi untuk validasiSkema(), panah penuh padat untuk kirimLogAudit(), panah garis penuh untuk balasan ke PortalWeb, dan combined fragment opt membungkus cabang valid maupun tidak valid',
            'B' => 'Panah garis putus-putus untuk validasiSkema(), panah penuh padat untuk kirimLogAudit(), panah terbuka untuk balasan ke PortalWeb, dan combined fragment loop membungkus kedua cabang keputusan kondisi',
            'C' => 'Panah penuh padat untuk validasiSkema(), panah garis terbuka untuk kirimLogAudit(), panah garis putus-putus untuk pesan balasan, dan combined fragment alt dengan penjaga kondisi [valid] dan [else]',
            'D' => 'Panah penuh padat untuk validasiSkema(), panah penuh padat dengan tanda silang untuk kirimLogAudit(), panah ganda untuk pesan balasan, dan combined fragment par karena percabangan dieksekusi paralel',
            'E' => 'Panah garis terbuka untuk validasiSkema(), panah garis putus-putus untuk kirimLogAudit(), panah penuh padat untuk pesan balasan, dan combined fragment critical untuk menandai kedua cabang bersyarat',
        ],
        'correct_answer' => 'C',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi C):**
Dalam standar **UML Sequence Diagram**:
- **Synchronous Call** (`validasiSkema()`, pengirim menunggu hingga selesai): garis penuh dengan kepala panah segitiga terisi padat (*filled solid arrowhead*).
- **Asynchronous Call** (`kirimLogAudit()`, *fire-and-forget* tanpa blokir): garis penuh dengan kepala panah terbuka (*open/stick arrowhead*).
- **Reply Message** (kembalian hasil ke pemanggil): garis putus-putus dengan panah terbuka.
- **Combined Fragment `alt` (*Alternatives*):** digunakan untuk memodelkan percabangan `if-else` eksklusif (`[valid]` vs `[else]`), berbeda dengan `opt` (*optional*) yang hanya memiliki satu cabang tunggal `if` tanpa `else`.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menukar simbol panah sinkron dan asinkron, salah memakai garis penuh untuk pesan balasan, serta keliru memilih `opt` padahal terdapat dua cabang `if / else`.
- **Opsi B:** Garis putus-putus dipakai untuk pesan balasan (*reply*) atau kreasi, bukan pemanggilan metode sinkron; fragment `loop` adalah untuk perulangan, bukan percabangan bersyarat.
- **Opsi D:** Tanda silang (`X`) di akhir *lifeline* menandakan kehancuran objek (*destruction occurrence*), bukan pesan asinkron, dan fragment `par` menyatakan eksekusi paralel bersamaan, bukan `if / else`.
- **Opsi E:** Kembali menukar simbol sinkron, asinkron, dan balasan, serta fragment `critical` dipakai untuk wilayah atomik *concurrency*, bukan percabangan kondisional.

**Poin Kunci Ujian:** Sinkron = panah padat penuh; Asinkron = panah terbuka; Balasan = garis putus-putus; Percabangan `if-else` = fragment `alt`.',
        'source_ref' => 'OMG UML 2.5.1 Specification (Interactions / Sequence Diagram)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Pada State Machine Diagram UML entitas DokumenSurvei, saat objek berada pada state MenungguReview, kedatangan event ajukanFinalisasi hanya boleh memindahkan objek ke state Terbit apabila atribut kelengkapan bernilai seratus persen, dan saat transisi terjadi sistem wajib menjalankan aksi catatAuditTrail(). Selain itu, setiap kali objek masuk ke state Terbit dari jalur mana pun, sistem selalu memanggil aksi kunciDokumen(). Bagaimana penulisan dan penempatan notasi UML State Machine yang benar?',
        'options' => [
            'A' => 'Pada panah transisi ditulis [ajukanFinalisasi] / kelengkapan == 100 / catatAuditTrail(), sedangkan kunciDokumen() diletakkan di dalam state Terbit dengan label keyword exit / kunciDokumen()',
            'B' => 'Pada panah transisi ditulis catatAuditTrail() [ajukanFinalisasi] / kelengkapan == 100, sedangkan kunciDokumen() diletakkan pada transisi awal sebelum state MenungguReview dimulai',
            'C' => 'Pada panah transisi ditulis do / ajukanFinalisasi [kelengkapan == 100], sedangkan kunciDokumen() diletakkan di dalam state MenungguReview dengan label keyword entry / kunciDokumen()',
            'D' => 'Pada panah transisi ditulis kelengkapan == 100 (ajukanFinalisasi) / kunciDokumen(), sedangkan catatAuditTrail() diletakkan di dalam state Terbit sebagai aktivitas berkelanjutan do / catatAuditTrail()',
            'E' => 'Pada panah transisi ditulis ajukanFinalisasi [kelengkapan == 100] / catatAuditTrail(), sedangkan kunciDokumen() diletakkan di dalam kompartemen state Terbit sebagai entry / kunciDokumen()',
        ],
        'correct_answer' => 'E',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi E):**
Sintaks baku label transisi pada **UML State Machine Diagram** adalah `trigger-event [guard-condition] / effect-action`:
- `ajukanFinalisasi` = *event* pemicu transisi;
- `[kelengkapan == 100]` = *guard condition* (kondisi boolean dalam kurung siku yang harus benar agar transisi diizinkan berjalan);
- `/ catatAuditTrail()` = *effect/action* atomik yang dijalankan tepat ketika transisi terpicu.
Sementara aksi yang harus selalu berjalan setiap kali objek memasuki suatu state dari transisi mana pun ditulis di dalam kompartemen internal state menggunakan kata kunci `entry / kunciDokumen()`.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Urutan sintaks kurung siku terbalik (event tidak ditulis dalam `[...]`), dan keyword `exit /` dijalankan saat **keluar** dari state, bukan saat masuk ke state.
- **Opsi B:** Menempatkan *effect* sebelum *event* dan *guard* melanggar tata bahasa UML, serta menempatkan `kunciDokumen()` sebelum `MenungguReview` menyebabkan dokumen terkunci sebelum disetujui.
- **Opsi C:** `do /` adalah aktivitas berkelanjutan selama berada di dalam sebuah state (yang bisa diinterupsi), bukan pemicu panah transisi; menaruh `entry / kunciDokumen()` di `MenungguReview` akan mengunci dokumen saat masih direview.
- **Opsi D:** Penulisan kondisi tanpa `[...]` serta memindahkan `catatAuditTrail()` menjadi aktivitas `do /` di dalam state `Terbit` mengubah semantik aksi transisi tunggal menjadi aktivitas terus-menerus di state tujuan.

**Poin Kunci Ujian:** Format transisi UML State Machine adalah `event [guard] / action`; aksi saat masuk state menggunakan `entry /`, aktivitas berkelanjutan `do /`, dan saat keluar state `exit /`.',
        'source_ref' => 'OMG UML 2.5.1 Specification (State Machines)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sebuah aplikasi statistik memiliki kelas induk KoleksiDataset dengan kontrak metode ambilBaris() dan simpanPerubahan(). Seorang pengembang menurunkan kelas ArsipStatistikReadOnly dari KoleksiDataset, lalu menimpa metode simpanPerubahan() agar selalu melempar galat pengecualian TidakDidukungException karena data arsip tidak boleh diubah. Manakah analisis prinsip desain berorientasi objek dan langkah perbaikan yang paling tepat?',
        'options' => [
            'A' => 'Melanggar Liskov Substitution Principle karena subkelas merusak ekspektasi kontrak induknya; pisahkan antarmuka KoleksiTerbaca dan KoleksiTulis agar ArsipStatistikReadOnly hanya mewarisi kontrak baca',
            'B' => 'Desain melanggar Single Responsibility Principle (SRP) semata sehingga cukup diperbaiki dengan memindahkan isi metode simpanPerubahan() ke blok try-catch kosong yang diam-diam mengabaikan permintaan tulis tanpa error',
            'C' => 'Desain sudah memenuhi Open/Closed Principle (OCP) sehingga tidak perlu diubah, cukup tambahkan pemeriksaan operator instanceof ArsipStatistikReadOnly pada seluruh pemanggil sebelum memanggil metode simpanPerubahan()',
            'D' => 'Desain melanggar Singleton Pattern karena ArsipStatistikReadOnly seharusnya hanya memiliki satu instans global di memori agar operasi penyimpanan dari luar tidak pernah memicu perubahan status arsip',
            'E' => 'Desain melanggar Law of Demeter karena kelas induk memaparkan metode simpanPerubahan() ke publik; perbaiki dengan mengubah visibilitas seluruh metode KoleksiDataset menjadi protected agar tidak dipanggil modul lain',
        ],
        'correct_answer' => 'A',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi A):**
Berdasarkan **Liskov Substitution Principle (LSP)**, setiap objek subkelas harus dapat menggantikan objek kelas induknya di mana pun tanpa mematahkan kebenaran program atau melanggar kontrak perilaku yang diharapkan pemanggil. Ketika kode klien menerima `KoleksiDataset` dan memanggil `simpanPerubahan()`, melempar pengecualian tak terduga pada `ArsipStatistikReadOnly` memecahkan kontrak induk (*postcondition* tidak terpenuhi). Pemecahan hierarki ke antarmuka terpisah (`KoleksiTerbaca` dan `KoleksiTulis` — sekaligus menerapkan *Interface Segregation*) memulihkan kepatuhan terhadap LSP.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Menelan error diam-diam dengan blok kosong (*no-op*) juga melanggar kontrak LSP karena pemanggil mengira data berhasil disimpan padahal tidak ada yang tersimpan.
- **Opsi C:** Memaksa pemanggil mengecek tipe konkrit dengan `instanceof` sebelum memanggil metode justru merupakan gejala klasik pelanggaran LSP dan OCP sekaligus.
- **Opsi D:** *Singleton* mengatur keunikan jumlah instans kelas di memori, tidak berkaitan dengan pewarisan kontrak perilaku antar tipe.
- **Opsi E:** Mengubah semua metode menjadi `protected` mencegah penggunaan kelas oleh klien luar, bukan memperbaiki hierarki pewarisan yang keliru.

**Poin Kunci Ujian:** Jika subkelas terpaksa melempar *UnsupportedOperationException* atau memerlukan pengecekan `instanceof` di sisi klien, **LSP** sedang dilanggar — pisahkan abstraksinya.',
        'source_ref' => 'Clean Architecture (Robert C. Martin) & Prinsip SOLID',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Pada proyek Laravel BPS, kelas layanan domain tingkat tinggi RekapSurveiService melakukan instansiasi langsung new MysqlRekapRepository() dan new LocalDiskPdfWriter() di dalam method hitungDanEkspor(). Akibatnya, setiap pengujian unit wajib menyambung ke database MySQL nyata dan modul bisnis harus diubah setiap kali penyimpanan pindah ke PostgreSQL atau S3 Object Storage. Bagaimana penerapan Dependency Inversion Principle (DIP) yang benar?',
        'options' => [
            'A' => 'Memindahkan baris new MysqlRekapRepository() dari dalam method ke constructor RekapSurveiService agar objek dibuat satu kali saja ketika service diinisialisasi',
            'B' => 'Menjadikan semua method pada MysqlRekapRepository dan LocalDiskPdfWriter bertipe static sehingga RekapSurveiService tidak perlu lagi memakai kata kunci new',
            'C' => 'Memaksa kelas implementasi MysqlRekapRepository mewarisi kelas bisnis RekapSurveiService melalui extends agar semua komponen berbagi struktur kelas yang seragam',
            'D' => 'Mendefinisikan antarmuka abstrak di domain bisnis lalu menyuntikkannya lewat constructor, sementara detail MySQL dan S3 mengimplementasikan kontraknya',
            'E' => 'Menghapus lapisan service lalu menulis seluruh kueri SQL mentah dan kode penulisan berkas PDF langsung di dalam Controller agar jumlah ketergantungan kelas berkurang',
        ],
        'correct_answer' => 'D',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi D):**
**Dependency Inversion Principle (DIP)** menyatakan dua hal: (1) modul tingkat tinggi (*policy/domain logic*) tidak boleh bergantung pada modul tingkat rendah (*detail I/O*), keduanya harus bergantung pada abstraksi; dan (2) abstraksi tidak boleh bergantung pada detail, melainkan detail yang bergantung pada abstraksi. Dengan mendefinisikan *interface* (mis. `RekapRepositoryInterface`, `PdfWriterInterface`) pada lapisan domain dan menyuntikkannya lewat *Dependency Injection* (*constructor*), implementasi MySQL/PostgreSQL/S3 dapat ditukar bebas atau diganti *mock/fake* saat *unit test*.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Memindahkan `new MysqlRekapRepository()` ke *constructor* tetap mengikat keras kelas bisnis ke implementasi MySQL konkret (*tight coupling*).
- **Opsi B:** Pemanggilan metode `static` (*static coupling*) sama buruknya bagi pengujian unit karena mustahil disubstitusi oleh implementasi tiruan standar tanpa meretas *state* global.
- **Opsi C:** Mewariskan repositori dari *service* (*inheritance*) menyalahi relasi *is-a* dan menciptakan ketergantungan terbalik yang mencampur tanggung jawab.
- **Opsi E:** Menumpuk SQL dan penulisan berkas di Controller memusnahkan arsitektur berlapis serta memperparah pelanggaran SRP maupun DIP.

**Poin Kunci Ujian:** Dalam **DIP**, abstraksi dimiliki oleh lapisan domain/bisnis, lalu *low-level detail* (DB, disk, S3) mengimplementasikan kontrak tersebut (*plugin architecture*).',
        'source_ref' => 'Clean Architecture (Robert C. Martin) & Dokumentasi Laravel Service Container',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sebuah antarmuka PemrosesMedia mendefinisikan empat metode wajib: ekstrakMetadata(), kompresCitra(), transcodeVideo(), dan hasilkanTilePeta(). Kelas PengolahDokumenTeks yang hanya bertugas mengekstrak metadata tabel terpaksa mengimplementasikan tiga metode multimedia dan spasial lainnya dengan isi return null. Prinsip SOLID manakah yang secara langsung dilanggar oleh desain antarmuka gemuk tersebut?',
        'options' => [
            'A' => 'Open/Closed Principle (OCP), karena kelas PengolahDokumenTeks tidak memiliki parameter konstruktor untuk memperluas algoritma kompresi tanpa membuat kelas turunan baru',
            'B' => 'Interface Segregation Principle (ISP), karena klien dipaksa bergantung pada metode dalam antarmuka besar yang sebenarnya tidak pernah digunakan oleh kelas tersebut',
            'C' => 'Dependency Inversion Principle (DIP), karena pemakaian antarmuka PemrosesMedia oleh kelas PengolahDokumenTeks dilarang keras jika masih ada lebih dari satu implementasi',
            'D' => 'Single Responsibility Principle (SRP), karena setiap antarmuka dalam bahasa pemrograman berorientasi objek hanya diizinkan menampung tepat satu baris nama metode saja',
            'E' => 'Liskov Substitution Principle (LSP), karena setiap antarmuka tidak boleh memiliki tipe nilai kembalian null pada metode yang dijalankan di lingkungan produksi',
        ],
        'correct_answer' => 'B',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi B):**
**Interface Segregation Principle (ISP)** menyatakan bahwa klien tidak boleh dipaksa untuk bergantung pada antarmuka (*interface*) atau metode yang tidak digunakannya. *Fat interface* seperti `PemrosesMedia` memaksa `PengolahDokumenTeks` mengimplementasikan metode tidak relevan (`transcodeVideo`, `hasilkanTilePeta`) dengan badan kosong atau melempar pengecualian. Solusinya adalah memecah antarmuka menjadi antarmuka kecil yang kohesif (`MetadataExtractor`, `ImageCompressor`, `VideoTranscoder`, `MapTiler`).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *OCP* membahas bagaimana entitas perangkat lunak terbuka untuk perluasan perilaku baru namun tertutup terhadap modifikasi kode eksisting, bukan pemecahan *fat interface*.
- **Opsi C:** *DIP* justru menganjurkan ketergantungan terhadap antarmuka; kesalahan di soal bukanlah keberadaan antarmukanya, melainkan antarmukanya terlalu gemuk tidak tersegmentasi.
- **Opsi D:** *SRP* tidak melarang antarmuka memiliki lebih dari satu metode selama metode-metode itu berada dalam satu kohesi tanggung jawab yang sama.
- **Opsi E:** Meski metode kosong berpotensi menimbulkan masalah *LSP* saat dipanggil, akar langsung dari pemaksaan implementasi metode tak terpakai pada desain antarmuka disebut **ISP**.

**Poin Kunci Ujian:** Gejala utama pelanggaran **ISP** adalah *fat interface* yang memaksa kelas implementor menulis metode kosong atau *dummy* demi memenuhi kontrak.',
        'source_ref' => 'Agile Software Development, Principles, Patterns, and Practices (Robert C. Martin)',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sistem diseminasi mikrodata BPS menyediakan fitur ekspor dataset yang dapat diganti-ganti secara dinamis saat runtime ke format CSV, Parquet, atau GeoJSON sesuai pilihan pengguna di antarmuka, tanpa mengubah kelas EksporManager melalui blok percabangan if-else raksasa. Pola desain (Design Pattern) mana yang paling tepat untuk menukar algoritma ekspor tersebut dan perbedaannya dengan pola Factory Method?',
        'options' => [
            'A' => 'Gunakan State Pattern agar perilaku ekspor berpindah otomatis mengikuti status internal berkas, sementara Factory Method menyederhanakan subsistem ekspor ke satu fasad',
            'B' => 'Gunakan Template Method berbasis pewarisan kelas abstrak agar format ditukar via komposisi objek, sementara Factory Method menjamin satu instans pengekspor tunggal',
            'C' => 'Gunakan Strategy Pattern untuk memisahkan variasi pengolah format di balik kontrak antarmuka bersama, sedangkan Factory Method mengenkapsulasi pembuatan instansnya',
            'D' => 'Gunakan Decorator Pattern untuk membungkus objek secara berlapis agar format utama ditukar dinamis, sedangkan Factory Method memancarkan notifikasi setelah ekspor usai',
            'E' => 'Gunakan Bridge Pattern untuk memicu siaran event ke banyak pendengar ekspor secara paralel, sedangkan Factory Method menjembatani pustaka pihak ketiga tak kompatibel',
        ],
        'correct_answer' => 'C',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi C):**
**Strategy Pattern** termasuk pola *Behavioral* yang memisahkan keluarga pengolah/algoritma (mis. `CsvExporter`, `ParquetExporter`, `GeoJsonExporter`) di balik satu kontrak antarmuka seragam sehingga konteks (`EksporManager`) dapat menukar perilaku secara dinamis lewat komposisi tanpa blok `if-else` besar. Keduanya saling melengkapi dengan **Factory Method / Simple Factory** (*Creational*) yang mengenkapsulasi pembuatan instans pengolah sesuai pilihan pengguna.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *State Pattern* memodelkan transisi perilaku objek akibat perubahan *state* internalnya sendiri (bukan pilihan algoritma ekspor oleh pengguna), sedangkan penyederhanaan subsistem ke satu titik masuk adalah peran **Facade**.
- **Opsi B:** *Template Method* mengandalkan pewarisan kelas abstrak statis (*compile-time*), bukan pertukaran algoritma via komposisi saat *runtime*, dan pembatasan satu instans global adalah peran **Singleton**.
- **Opsi D:** *Decorator* menambahkan tanggung jawab tambahan secara berlapis (*wrapper*), bukan memilih salah satu algoritma ekspor eksklusif; memancarkan notifikasi ke banyak pendengar adalah peran **Observer**.
- **Opsi E:** *Bridge* memisahkan hierarki abstraksi dari implementasinya, bukan menyiarkan event (**Observer**), sedangkan menjembatani antarmuka pustaka yang tidak kompatibel adalah peran **Adapter**.

**Poin Kunci Ujian:** **Strategy** (*Behavioral*) menukar **algoritma/perilaku** secara dinamis via komposisi; **Factory** (*Creational*) mengabstraksi **penciptaan objeknya**.',
        'source_ref' => 'Design Patterns: Elements of Reusable Object-Oriented Software (GoF)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Ketika proses validasi sensus selesai menandai status KecamatanFinal pada suatu wilayah, sistem harus otomatis memicu tiga aksi terpisah: mencatat jejak audit ke tabel log, menghapus cache ringkasan publikasi Redis, dan mengirim surel notifikasi ke koordinator provinsi. Tim ingin layanan ValidasiService tetap bersih dan tidak bergantung langsung kepada ketiga kelas pemroses tersebut saat modul baru ditambahkan kelak. Pola desain manakah yang paling sesuai?',
        'options' => [
            'A' => 'Decorator Pattern karena setiap aksi tambahan harus membungkus objek ValidasiService secara bersarang dari luar agar tetap dapat dipanggil secara berantai',
            'B' => 'Proxy Pattern karena dibutuhkan objek perantara tunggal yang bertugas memblokir akses jaringan dan menyimpan salinan objek validasi di dalam memori sementara',
            'C' => 'Singleton Pattern karena memastikan ketiga modul pencatatan log, penghapusan cache, dan pengiriman surel digabungkan menjadi satu objek global yang persisten',
            'D' => 'Template Method Pattern karena ValidasiService wajib dideklarasikan sebagai kelas abstrak yang seluruh langkah pengiriman emailnya harus di-override oleh subkelas',
            'E' => 'Observer Pattern karena menciptakan ketergantungan satu-ke-banyak berbasis event antara subjek penerbit kejadian dan sejumlah pendengar yang bereaksi independen',
        ],
        'correct_answer' => 'E',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi E):**
**Observer Pattern** (implementasi modernnya di Laravel berupa pasangan *Event & Listener*) mendefinisikan relasi *publish-subscribe* satu-ke-banyak sehingga saat *subject* (`ValidasiService`) mengubah state dan memancarkan kejadian `KecamatanDifinalisasi`, seluruh *observer/listener* terdaftar (Audit, Cache Invalidation, Email) bereaksi otomatis. Penambahan *listener* keempat di masa depan tidak menuntut perubahan satu baris pun pada `ValidasiService`.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Decorator* menambahkan tanggung jawab secara bertumpuk (*wrapping*) ke objek tunggal untuk memperluas perilaku antarmuka yang sama, bukan menyiarkan kejadian ke banyak subsistem independen.
- **Opsi B:** *Proxy* mengontrol akses, melakukan *lazy loading*, atau *caching* sebagai wakil dari satu objek target tertentu.
- **Opsi C:** *Singleton* hanya membatasi jumlah instans kelas menjadi satu, bukan memutus ketergantungan berbasis peristiwa.
- **Opsi D:** *Template Method* mengandalkan pewarisan kelas abstrak statis, sehingga setiap penambahan perilaku baru tetap memaksa modifikasi atau pembuatan subkelas baru dan menabrak fleksibilitas komposisi.

**Poin Kunci Ujian:** Bila satu perubahan *state* harus memicu banyak reaksi modul yang longgar (*decoupled*) tanpa *hardcoding* pemanggilan di sumber kejadian, gunakan **Observer Pattern**.',
        'source_ref' => 'Design Patterns (GoF) & Refactoring.Guru',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Dalam arsitektur sistem informasi berorientasi domain di Laravel, tim memisahkan seluruh logika kueri agregasi kompleks beserta join spasial tabel Responden dari lapisan Service dan Controller ke dalam kelas tersendiri di balik antarmuka koleksi domain. Lapisan bisnis cukup memanggil metode cariRespondenAktifPerKecamatan() tanpa mengetahui detail ORM Eloquent ataupun SQL mentah di belakangnya. Pola desain apakah yang diterapkan?',
        'options' => [
            'A' => 'Repository Pattern yang mengabstraksikan mekanisme persistensi dan pengaksesan data di balik antarmuka terstruktur sehingga kode pengujian dapat memalsukan sumbernya',
            'B' => 'Active Record Pattern yang mewajibkan setiap entitas mewarisi kelas tabel basis data agar logika agregasi spasial terikat erat bersama pemetaan skema kolom SQL',
            'C' => 'Data Transfer Object (DTO) yang bertugas mengeksekusi langsung kueri join spasial lintas tabel di basis data sekaligus mengelola siklus koneksi transaksi ORM',
            'D' => 'Service Locator Pattern yang menempatkan seluruh kueri agregasi SQL mentah ke dalam wadah registri statis global di Controller tanpa memakai injeksi dependensi',
            'E' => 'Observer Event Pattern yang mendelegasikan pemanggilan kueri baca agregasi spasial ke antrean pesan asinkron agar Controller menerima hasil tanpa kontrak antarmuka',
        ],
        'correct_answer' => 'A',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi A):**
**Repository Pattern** (Martin Fowler, *Patterns of Enterprise Application Architecture*) menengahi lapisan domain/bisnis dan lapisan *data mapping* dengan menghadirkan antarmuka terstruktur (mirip koleksi di memori) untuk mengakses entitas. Hal ini menyembunyikan detail Eloquent, *raw SQL*, atau kueri spasial dari *Service/Controller* sekaligus memungkinkan substitusi implementasi tiruan (*In-Memory/Fake Repository*) saat pengujian unit.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** *Active Record* justru menempelkan metode persistensi (`save()`, kueri) langsung pada kelas model tabel sehingga tidak memisahkan lapisan bisnis dari skema ORM seperti yang digambarkan pada skenario.
- **Opsi C:** *DTO* hanyalah objek wadah pembawa data pasif antar-lapisan tanpa logika bisnis maupun eksekusi kueri basis data.
- **Opsi D:** *Service Locator* adalah mekanisme resolusi dependensi global (sering dianggap anti-pattern karena menyembunyikan dependensi), bukan pola abstraksi akses data yang bersih bagi pengujian terisolasi.
- **Opsi E:** *Observer* menangani notifikasi reaksi peristiwa satu-ke-banyak secara longgar, bukan abstraksi pengambilan data sinkron di balik kontrak repositori.

**Poin Kunci Ujian:** **Repository Pattern** memisahkan logika bisnis dari mekanisme penyimpanan/kueri (Eloquent, SQL, API) di balik antarmuka terstruktur yang mudah di-*mock*.',
        'source_ref' => 'Patterns of Enterprise Application Architecture (Martin Fowler)',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Pada hari pengumuman indikator kemiskinan nasional, portal statistik menerima lima puluh ribu permintaan per menit ke kunci cache Redis rekap_kemiskinan_2025. Tepat pada detik TTL kunci tersebut habis (expired), ribuan permintaan bersamaan mendapati cache miss lalu serentak menjalankan kueri agregasi berat ke PostgreSQL hingga basis data mengalami kehabisan koneksi dan lumpuh total. Apa nama fenomena kegagalan ini beserta mitigasi arsitektural paling efektif?',
        'options' => [
            'A' => 'Cache Penetration akibat kueri mencari kunci tak ada; atasi dengan memasang Bloom Filter di depan Redis tanpa menyentuh mekanisme pembaruan kunci kedaluwarsa',
            'B' => 'Cache Eviction Thrashing akibat kapasitas RAM penuh; atasi dengan mengganti kebijakan penyisihan ke LFU agar pembacaan ulang ke basis data tetap berjalan paralel',
            'C' => 'Write-Behind Replication Lag; atasi dengan mengubah pola cache menjadi Write-Through sinkron ke replika baca sambil menaikkan ukuran buffer pool PostgreSQL',
            'D' => 'Cache Stampede (Thundering Herd); atasi memakai kunci mutex singleflight per kunci serta pembaruan proaktif sebelum TTL habis dengan stale-while-revalidate',
            'E' => 'Hot-Key Sharding Skew akibat nilai hash terlalu besar; atasi dengan mempartisi kunci ke banyak shard Redis agar seluruh pembacaan serempak terdistribusi',
        ],
        'correct_answer' => 'D',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi D):**
**Cache Stampede** (sering disebut *Thundering Herd*) terjadi ketika kunci cache populer berakhir bersamaan di bawah trafik tinggi, menyebabkan ribuan *thread* mendapati *cache miss* secara serempak dan menghantam basis data di belakangnya sekaligus. Mitigasi paling efektif mencakup: (1) **Distributed Lock / Singleflight** per kunci sehingga hanya satu pekerja yang menghitung ulang ke DB sementara pekerja lain menunggu atau membaca nilai lama (*stale-while-revalidate*), serta (2) **Probabilistic Early Expiration / Background Pre-warming** sebelum TTL benar-benar habis.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Cache Penetration* adalah serangan permintaan atas kunci/ID yang memang tidak pernah ada di DB maupun cache (mitigasinya *Bloom Filter* atau caching nilai kosong); pada kasus ini kuncinya sah dan baru saja *expired*.
- **Opsi B:** Membiarkan pembacaan ulang ke basis data tetap berjalan paralel saat *miss* massal justru mempertahankan akar masalah stampede, dan penyebab di skenario adalah habisnya TTL (*expiration*), bukan penuhnya RAM (*eviction*).
- **Opsi C:** *Write-Behind/Write-Through* mengatur pola penulisan data baru ke cache/DB, sedangkan lonjakan di soal terjadi saat pembacaan serentak tepat setelah TTL kunci berakhir.
- **Opsi E:** Mempartisi satu kunci ke banyak shard tetap akan membuat seluruh shard mengalami *cache miss* bersamaan pada detik TTL kunci berakhir bila tidak ada mekanisme *lock/pre-warming*.

**Poin Kunci Ujian:** Ledakan kueri serentak akibat habisnya TTL kunci populer = **Cache Stampede**; atasi dengan **Lock/Singleflight**, **Pre-warming**, atau **Stale-While-Revalidate**.',
        'source_ref' => 'Designing Data-Intensive Applications (Martin Kleppmann) & Redis Best Practices',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Sebuah portal data menggunakan CDN di depan server origin untuk dua sumber daya berbeda: (1) file unduhan aset publikasi ber-hash konten publikasi-8f92a.pdf yang isinya abadi dan aman disimpan publik; (2) endpoint API /api/v1/profil-enumerator yang mengembalikan JSON personal terautentikasi sehingga wajib tidak disimpan di CDN bersama, tetapi boleh divalidasi ulang oleh browser pengguna pribadi memakai ETag. Konfigurasi header HTTP Cache-Control yang paling akurat untuk (1) dan (2) berturut-turut adalah...',
        'options' => [
            'A' => 'Untuk (1) pakai public, max-age=31536000, must-revalidate dan untuk (2) pakai public, no-cache, s-maxage=0 agar CDN memvalidasi ETag profil ke server origin',
            'B' => 'Untuk (1) pakai private, max-age=31536000, immutable dan untuk (2) pakai public, max-age=0, must-revalidate agar CDN tidak menyimpan PDF maupun JSON pribadi',
            'C' => 'Untuk (1) pakai public, max-age=31536000, immutable dan untuk (2) pakai private, no-cache agar CDN menolak JSON personal sementara browser memvalidasi ETag',
            'D' => 'Untuk (1) pakai public, s-maxage=60, no-cache dan untuk (2) pakai private, no-store agar CDN menyimpan PDF satu menit dan browser dilarang menyimpan respons API',
            'E' => 'Untuk (1) pakai no-store, max-age=31536000 dan untuk (2) pakai private, max-age=3600, immutable agar browser maupun CDN tidak menegosiasi header If-None-Match',
        ],
        'correct_answer' => 'C',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi C):**
1. Aset statis ber-*content-hash* (`publikasi-8f92a.pdf`): aman di-cache oleh proxy/CDN publik (`public`) dan browser dalam durasi maksimal 1 tahun (`max-age=31536000`) serta ditandai `immutable` agar tidak mengirim validasi ulang sia-sia karena setiap revisi akan menghasilkan nama hash berkas baru.
2. Endpoint JSON personal terautentikasi: `private` melarang keras *shared cache* (CDN/proxy) menyimpan respons lintas pengguna, sedangkan `no-cache` (berbeda dari `no-store`!) tetap mengizinkan browser pribadi menyimpan respons di cache lokal namun **wajib memvalidasi ulang** ke origin melalui `If-None-Match` (`ETag`) sebelum dipakai sehingga server dapat membalas `304 Not Modified` yang hemat bandwidth.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menaruh `public` pada endpoint API personal membuka risiko cache CDN menyimpan atau membocorkan respons terautentikasi lintas pengguna apabila ada salah konfigurasi header `Vary`, padahal kewajiban soal melarang CDN menyimpannya (`private`).
- **Opsi B:** Menandai aset publikasi abadi sebagai `private` mencegah CDN menyimpan PDF untuk publik, sementara `public` pada API profil enumerator melanggar aturan larangan penyimpanan di *shared cache*.
- **Opsi D:** `no-cache` pada aset ber-hash tidak efisien karena memaksa validasi ulang terus-menerus, sedangkan `no-store` pada endpoint profil melarang browser menyimpan respons sehingga validasi kondisional `ETag` (`304 Not Modified`) tidak dapat dipakai.
- **Opsi E:** `no-store` menggugurkan `max-age` pada PDF sehingga tidak pernah di-cache, sementara `immutable` pada data profil selama 1 jam membuat pembaruan profil tidak terlihat hingga kedaluwarsa.

**Poin Kunci Ujian:** `no-store` = dilarang simpan sama sekali; `no-cache` = boleh simpan tetapi **wajib validasi ulang (ETag)**; `private` = hanya browser lokal (CDN dilarang menyimpan).',
        'source_ref' => 'RFC 9111 (HTTP Caching) & MDN Web Docs Cache-Control',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Aplikasi mobile pendataan lapangan mengalami gangguan sinyal dan secara otomatis mengulang pengiriman permintaan HTTP yang sama persis sebanyak tiga kali tanpa mengubah payload sebelum respons server diterima klien. Manakah analisis yang paling tepat mengenai sifat Safe dan Idempotent di antara metode HTTP GET, POST, PUT, PATCH, dan DELETE dalam skenario retry jaringan tersebut?',
        'options' => [
            'A' => 'Metode POST dan PATCH dijamin oleh standar RFC HTTP selalu bersifat idempoten bawaan sehingga pengulangan tiga kali menghasilkan tepat satu perubahan state',
            'B' => 'Metode PUT hanya bersifat idempoten apabila berisi sebagian field parsial, sedangkan metode GET dianggap unsafe karena memperbarui catatan log akses server',
            'C' => 'Metode DELETE tidak pernah bersifat idempoten karena penghapusan kedua akan mengembalikan status 404 Not Found yang berbeda dari status 200 OK pertama kali',
            'D' => 'Metode POST bersifat Safe sekaligus Idempotent selama payload JSON yang dikirim tidak menyertakan parameter query string pada akhir alamat URL endpoint',
            'E' => 'GET bersifat Safe-Idempotent, PUT dan DELETE idempoten pada state server, POST butuh Idempotency-Key, dan PATCH tidak idempoten bila memuat operasi relatif',
        ],
        'correct_answer' => 'E',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi E):**
Menurut **RFC 9110 (HTTP Semantics)**:
- **Safe** (tidak mengubah state sumber daya server, abaikan efek samping log/statistik): `GET` (dan `HEAD`/`OPTIONS`), sehingga otomatis **Idempotent**.
- **Idempotent** (eksekusi identik berulang N kali menghasilkan *state* akhir sumber daya yang sama seperti eksekusi 1 kali): `GET`, `PUT` (penggantian penuh sumber daya ke state target tertentu), dan `DELETE` (sumber daya tetap terhapus; idempoten diukur dari *state server*, bukan identik tidaknya kode status HTTP 200 vs 404).
- **Non-Idempotent:** `POST` (pengulangan dapat membuat 3 baris entri baru kecuali klien mengirim `Idempotency-Key` yang dilacak server), dan `PATCH` **tidak dijamin** idempoten karena walau pembaruan absolut (`{"status": "aktif"}`) bersifat idempoten, operasi relatif (`{"op": "increment", "delta": 1}`) akan menambah nilai 3 kali saat *retry*.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Baik `POST` maupun `PATCH` (untuk instruksi relatif) tidak dijamin idempoten oleh spesifikasi RFC HTTP.
- **Opsi B:** Penggantian penuh oleh `PUT` justru menjadikannya idempoten, sedangkan pencatatan log server tidak menggugurkan sifat *Safe* milik `GET`.
- **Opsi C:** Kesalahpahaman klasik ujian: idempotensi dinilai dari **status akhir sumber daya di server** (tetap terhapus), bukan dari apakah kode status respons kedua adalah `204` atau `404`.
- **Opsi D:** `POST` pada dasarnya tidak *Safe* (mengubah state) dan tidak *Idempotent*.

**Poin Kunci Ujian:** Idempoten dinilai dari **state akhir server**: `GET/PUT/DELETE` idempoten; `POST` butuh `Idempotency-Key`; `PATCH` bergantung pada payload absolut vs inkremental.',
        'source_ref' => 'RFC 9110 HTTP Semantics (Safe & Idempotent Methods)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_4',
        'stem' => 'Saat menyusun dokumen rancangan arsitektur sistem terpadu, analis sistem perlu memisahkan tiga jenis diagram struktural UML agar tim pengembang dan tim infrastruktur memahami peran masing-masing artefak. Manakah pasangan pemetaan diagram dan fokus pemodelan yang paling akurat di antara Component Diagram, Deployment Diagram, dan Package Diagram?',
        'options' => [
            'A' => 'Component Diagram menggambarkan alokasi kontainer ke node fisik server, Deployment Diagram mengatur struktur ruang nama namespace kode, dan Package Diagram memetakan antarmuka socket antar modul',
            'B' => 'Component memetakan unit perangkat lunak modular lewat antarmuka lollipop dan socket, Deployment memetakan artefak ke node fisik eksekusi, serta Package mengelompokkan elemen dan dependensi namespace',
            'C' => 'Component Diagram khusus menggambarkan tabel basis data relasional dan kunci asingnya, Deployment Diagram menggambarkan urutan pesan kronologis waktu nyata, dan Package Diagram memodelkan transisi siklus status objek',
            'D' => 'Component Diagram memodelkan interaksi aktor dan batas sistem fungsional, Deployment Diagram memodelkan aliran cabang paralel proses bisnis, dan Package Diagram memetakan kelas turunan dengan relasi komposisi',
            'E' => 'Component Diagram hanya digunakan untuk memodelkan arsitektur perangkat keras router jaringan, Deployment Diagram menggambarkan algoritma perulangan dalam metode, dan Package Diagram merepresentasikan entitas eksternal DFD',
        ],
        'correct_answer' => 'B',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi B):**
Ketiga diagram termasuk kategori *Structural Diagrams* dalam UML 2.5 dengan fokus berbeda:
1. **Component Diagram:** memodelkan modul/komponen perangkat lunak yang dapat diganti (*replaceable*) beserta kontrak interaksi melalui *provided interface* (simbol lingkaran *lollipop*), *required interface* (simbol lengkung *socket*), dan *port*.
2. **Deployment Diagram:** memetakan artefak fisik hasil build (`.jar`, kontainer Docker, paket aplikasi) ke **Node** (*device* fisik atau *execution environment* seperti VM, server web, Kubernetes pod, browser) beserta jalur komunikasinya.
3. **Package Diagram:** mengorganisasikan elemen UML (kelas, use case, komponen) ke dalam grup *namespace* (`package`) dan memvisualisasikan ketergantungan (`«import»`, `«access»`, `«merge»`) untuk mencegah ketergantungan melingkar (*cyclic dependency*).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menukar terbalik fungsi ketiga diagram (*node* milik Deployment, *namespace* milik Package, *socket/lollipop* milik Component).
- **Opsi C:** Tabel DB dimodelkan dengan ERD/Class Diagram, urutan pesan dengan Sequence Diagram, dan transisi status dengan State Machine Diagram.
- **Opsi D:** Aktor fungsional milik Use Case Diagram, aliran paralel milik Activity Diagram, dan komposisi kelas milik Class Diagram.
- **Opsi E:** Component Diagram bukan untuk topologi jaringan murni, Deployment Diagram bukan untuk algoritma metode, dan entitas eksternal merupakan bagian DFD (bukan UML).

**Poin Kunci Ujian:** **Component** = modul & antarmuka (`lollipop/socket`); **Deployment** = artefak pada *node* infrastruktur; **Package** = pengelompokan *namespace* & dependensi paket.',
        'source_ref' => 'OMG UML 2.5.1 Specification (Structured Classifiers, Deployments, Packages)',
        'difficulty' => 'sulit',
    ],
    // ==================== SESSION 5 (17 soal: Teknis Mendalam, Kalkulasi & Troubleshooting) ====================
    [
        'session_pack' => 'session_5',
        'stem' => 'Perhatikan potongan pseudocode fungsi klasifikasi penduduk untuk modul validasi survei berikut:
1. baca data_responden
2. if (usia < 15) then
3.     tandai_belum_produktif()
4. else if (usia <= 64) then
5.     while (baris < total_baris) do
6.         if (status_kerja == 1) then
7.             hitung_indeks()
8.         endif
9.         baris = baris + 1
10.    endwhile
11. else
12.    tandai_lansia()
13. endif
14. return ringkasan

Berdasarkan metode White-Box Basis Path Testing McCabe, berapakah nilai Cyclomatic Complexity V(G) beserta jumlah jalur independen minimum yang wajib diuji untuk mencapai cakupan cabang penuh?',
        'options' => [
            'A' => 'V(G) = 3, karena hanya terdapat tiga blok utama yaitu if-else-if pertama, perulangan while, dan pengembalian nilai akhir',
            'B' => 'V(G) = 4, karena hanya menghitung dua kata kunci if dan satu perulangan while sementara cabang else if dan else diabaikan',
            'C' => 'V(G) = 5, karena terdapat empat simpul predikat keputusan tunggal (if, else if, while, dan if bersarang) ditambah satu',
            'D' => 'V(G) = 6, karena seluruh kata kunci percabangan termasuk baris else dan endif ikut dijumlahkan sebagai predikat keputusan',
            'E' => 'V(G) = 7, karena dihitung dari empat belas baris kode dikurangi tujuh baris perintah non-keputusan di dalam badan fungsi',
        ],
        'correct_answer' => 'C',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi C):**
Dengan memetakan pseudocode ke Control Flow Graph (CFG), setiap kondisi tunggal membentuk simpul predikat (*predicate node*, P) dengan tepat dua cabang keluar:
1. `if (usia < 15)` (P1)
2. `else if (usia <= 64)` (P2)
3. `while (baris < total_baris)` (P3)
4. `if (status_kerja == 1)` (P4)
Sementara `else` tanpa `if` hanyalah cabang *false* dari P2, bukan predikat baru. Dengan rumus `V(G) = P + 1 = 4 + 1 = 5`. Bila dihitung memakai rumus graf `V(G) = E - N + 2` (misal 10 node dan 13 edge: `13 - 10 + 2 = 5`), hasilnya identik **5 jalur independen**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Mengabaikan salah satu cabang predikat (`else if` atau `if` bersarang) serta keliru menganggap `return` sebagai simpul predikat penambah kompleksitas.
- **Opsi B:** `else if` merupakan evaluasi kondisi boolean kedua yang menambah jalur eksekusi independen sehingga wajib dihitung sebagai predikat terpisah, sedangkan `else` murni tidak.
- **Opsi D:** `else` (jalur default) dan `endif` (penanda tutup blok) tidak memiliki keputusan logika bercabang dua sehingga tidak menambah nilai `V(G)`.
- **Opsi E:** Menghitung selisih nomor baris kode sumber bukanlah definisi rumus McCabe; rumus yang sah adalah `E - N + 2` atau `P + 1`.

**Poin Kunci Ujian:** Pada `V(G) = P + 1` atau `E - N + 2`, hitung setiap `if`, `else if`, `while/for`, `case` sebagai predikat, sedangkan `else` dan `endif` bernilai nol.',
        'source_ref' => 'Software Engineering: A Practitioner\'s Approach (Pressman) & McCabe Cyclomatic Complexity',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah kolom input nilai integer persentase_capaian pada aplikasi pelaporan kinerja menerima rentang valid 0 sampai 100 yang terbagi menjadi tiga kategori partisi: Rendah (0 sampai 49), Sedang (50 sampai 79), dan Tinggi (80 sampai 100), serta menolak nilai kurang dari 0 maupun lebih dari 100. Agar mencapai cakupan penuh 100 persen masing-masing untuk teknik Equivalence Partitioning (EP) dan Boundary Value Analysis 2-nilai (2-value BVA) di seluruh batas partisi, berapakah jumlah minimum test case yang diperlukan?',
        'options' => [
            'A' => 'EP memerlukan 3 test case untuk ketiga kategori valid saja, dan 2-value BVA memerlukan 4 test case pada batas luar nol dan seratus',
            'B' => 'EP memerlukan 4 test case karena menggabungkan seluruh nilai ditolak dalam satu partisi, dan 2-value BVA memerlukan 6 test case',
            'C' => 'EP memerlukan 5 test case mencakup seluruh partisi, dan 2-value BVA memerlukan 6 test case karena nilai 49 dan 79 dianggap sudah terwakili',
            'D' => 'EP memerlukan 6 test case untuk tiap titik ujung rentang, dan 2-value BVA memerlukan 12 test case karena menguji tiga titik pada tiap batas',
            'E' => 'EP memerlukan 5 test case (3 valid, 2 invalid), dan 2-value BVA memerlukan 8 test case pada -1, 0, 49, 50, 79, 80, 100, serta 101',
        ],
        'correct_answer' => 'E',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi E):**
Mengacu standar **ISTQB Foundation Level**:
1. **Equivalence Partitioning (EP):** Terdapat **5 partisi ekuivalen** saling lepas: `(< 0)`, `(0..49)`, `(50..79)`, `(80..100)`, dan `(> 100)`. Cakupan penuh menuntut minimal **5 test case** (1 wakil tiap partisi, mis. `-5, 25, 65, 90, 105`).
2. **2-Value Boundary Value Analysis (BVA):** Setiap batas antar-partisi bersebelahan diuji oleh 2 nilai tepat di sisi kiri dan kanan batas:
   - Batas `(< 0) | (0..49)` → `-1, 0`
   - Batas `(0..49) | (50..79)` → `49, 50`
   - Batas `(50..79) | (80..100)` → `79, 80`
   - Batas `(80..100) | (> 100)` → `100, 101`
   Total = **8 nilai batas unik** (`-1, 0, 49, 50, 79, 80, 100, 101`).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Mengabaikan dua partisi tidak valid (`< 0` dan `> 100`) pada EP serta mengabaikan batas transisi kategori internal (`49/50` dan `79/80`) pada BVA.
- **Opsi B:** Nilai `< 0` dan `> 100` adalah dua kelas partisi tidak valid yang terpisah oleh rentang valid di tengahnya sehingga tidak boleh digabung menjadi satu partisi tunggal.
- **Opsi C:** Jika hanya 6 nilai diuji, batas kategori antara Rendah–Sedang atau Sedang–Tinggi tidak terverifikasi kemungkinan kesalahan operator (`<` vs `<=`).
- **Opsi D:** Menguji tiga nilai per batas adalah konsep *3-value BVA* (yang menghasilkan `{-1,0,1}`, `{48,49,50,51}`, `{78,79,80,81}`, `{99,100,101}` = 14 nilai unik), bukan *2-value BVA*.

**Poin Kunci Ujian:** Hitung jumlah **seluruh partisi valid + tidak valid** untuk EP (`5`), lalu pasangkan nilai tepat di kiri dan kanan setiap garis pemisah untuk 2-value BVA (`4 batas × 2 = 8`).',
        'source_ref' => 'ISTQB CTFL v4.0 Syllabus (Black-Box Test Techniques)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Aplikasi frontend SPA di origin https://portal.instansi.go.id memanggil endpoint API lintas domain https://api.instansi.go.id dengan metode PUT, header Authorization Bearer, dan opsi credentials include untuk menyertakan cookie sesi. Pengembang mengonfigurasi server backend agar membalas Access-Control-Allow-Origin bernilai wildcard bintang beserta Access-Control-Allow-Credentials bernilai true, tetapi browser tetap memblokir respons dengan galat CORS saat preflight OPTIONS. Apa penyebab dan perbaikannya?',
        'options' => [
            'A' => 'Fetch melarang wildcard Allow-Origin bila Allow-Credentials true; pakai origin spesifik portal, Vary Origin, dan izinkan metode PUT serta Authorization',
            'B' => 'Metode PUT tidak diizinkan dalam arsitektur CORS lintas subdomain oleh peramban modern sehingga seluruh endpoint pembaruan data wajib diganti memakai metode GET terenkripsi',
            'C' => 'Preflight OPTIONS gagal karena server mengembalikan kode status HTTP 204 No Content alih-alih kode HTTP 302 Redirect menuju halaman login utama pada permintaan berkredensial',
            'D' => 'Browser menolak header Authorization bersama opsi credentials include kecuali nilai Allow-Credentials diubah menjadi false dan sesi dipindahkan ke header X-Forwarded-For',
            'E' => 'Pengembang cukup menambahkan tag meta Access-Control-Allow-Origin bernilai wildcard di berkas index.html frontend karena aturan CORS dievaluasi dari dokumen HTML klien',
        ],
        'correct_answer' => 'A',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi A):**
Sesuai spesifikasi **WHATWG Fetch / CORS**:
1. Ketika `Access-Control-Allow-Credentials: true` digunakan (agar cookie atau header kredensial dikirim pada permintaan lintas origin), server **dilarang keras** mengembalikan `Access-Control-Allow-Origin: *` demi mencegah situs asing mana pun mencuri data terautentikasi pengguna. Server wajib mengembalikan **origin spesifik** yang terverifikasi pada *allowlist* (`Access-Control-Allow-Origin: https://portal.instansi.go.id`) disertai header `Vary: Origin`.
2. Karena permintaan memakai metode non-simple (`PUT`) dan custom header (`Authorization`), browser mengirim preflight `OPTIONS` terlebih dahulu yang wajib dijawab `200`/`204` dengan `Access-Control-Allow-Methods: PUT, ...` dan `Access-Control-Allow-Headers: Authorization, Content-Type`.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Metode `PUT` sepenuhnya didukung oleh CORS selama tercantum di `Access-Control-Allow-Methods`; mengubah operasi ubah data menjadi `GET` melanggar semantik HTTP dan rentan CSRF.
- **Opsi C:** Status `204` (atau `200`) justru respons yang benar untuk preflight `OPTIONS`; mengembalikan `302 Redirect` pada preflight akan langsung digagalkan oleh spesifikasi CORS (*preflight cannot follow redirects*).
- **Opsi D:** Mengubah `Allow-Credentials` menjadi `false` membuat browser menolak mengirim cookie maupun membaca respons saat `credentials: "include"` dipakai, dan `X-Forwarded-For` bukan wadah sesi.
- **Opsi E:** CORS ditegakkan oleh browser berdasarkan **header respons HTTP dari server API tujuan**, bukan tag meta di sisi HTML frontend.

**Poin Kunci Ujian:** `Access-Control-Allow-Credentials: true` + `Access-Control-Allow-Origin: *` adalah pasangan ilegal di CORS; wajib gunakan *exact origin allowlist* + `Vary: Origin`.',
        'source_ref' => 'MDN Web Docs (CORS) & WHATWG Fetch Standard',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah aplikasi SSO instansi di auth.bps-daerah.go.id mengalihkan pengguna setelah berhasil login menuju portal kerja di survei.bps-daerah.go.id melalui tautan navigasi halaman penuh. Namun pengguna selalu gagal terautentikasi ketika mengklik tautan eksternal dari email resmi menuju dasbor survei.bps-daerah.go.id karena cookie sesi tidak ikut terkirim pada klik pertama, sementara pengembang juga wajib memastikan cookie tersebut tidak bisa dicuri lewat document.cookie maupun lewat koneksi HTTP polos. Pengaturan atribut Cookie mana yang paling tepat?',
        'options' => [
            'A' => 'Mempertahankan SameSite=Strict bersama HttpOnly dan Secure serta menambah Domain bps-daerah.go.id agar tautan email diizinkan mengirim cookie sesi',
            'B' => 'Mengubah atribut ke SameSite=None tanpa flag Secure disertai HttpOnly dan Domain induk agar cookie tetap terkirim lewat navigasi lintas situs',
            'C' => 'Memakai prefiks __Host- pada nama cookie bersama SameSite=Strict dan Secure tanpa HttpOnly supaya SPA membaca status sesi pasca-pengalihan SSO',
            'D' => 'Mengubah SameSite=Strict menjadi SameSite=Lax disertai HttpOnly dan Secure pada HTTPS agar navigasi top-level GET tetap aman tanpa CSRF POST',
            'E' => 'Mempertahankan SameSite=Strict lalu mengizinkan cookie tautan email via header CORS Allow-Credentials true dan memindahkan sesi ke sessionStorage',
        ],
        'correct_answer' => 'D',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi D):**
1. **Akar masalah `SameSite=Strict`:** Browser tidak akan mengirimkan cookie `SameSite=Strict` sama sekali pada permintaan lintas situs (*cross-site*), termasuk saat pengguna mengklik tautan navigasi normal (`GET` top-level) dari webmail atau situs eksternal ke `survei.bps-daerah.go.id`.
2. **Solusi `SameSite=Lax`:** Mengizinkan pengiriman cookie pada navigasi aman `GET` tingkat atas (klik tautan dari email/SSO luar), namun tetap memblokir pengiriman cookie pada `POST`, `<iframe>`, atau `fetch` tersembunyi dari situs penyerang (mitigasi CSRF).
3. **`HttpOnly` + `Secure`:** `HttpOnly` menutup akses `document.cookie` dari JavaScript (mitigasi pencurian raw token oleh XSS), sedangkan `Secure` memastikan cookie hanya dikirim di atas kanal HTTPS terenkripsi.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Atribut `Domain=bps-daerah.go.id` memang membagikan cookie antar-subdomain, namun `SameSite=Strict` tetap mencegah browser mengirim cookie saat navigasi masuk berasal dari situs/webmail eksternal (*cross-site*).
- **Opsi B:** Spesifikasi cookie modern mewajibkan `SameSite=None` selalu berpasangan dengan atribut `Secure`; tanpa `Secure`, browser akan menolak menyimpan atau mengirim cookie tersebut.
- **Opsi C:** Prefiks `__Host-` justru melarang atribut `Domain` (membuat cookie hanya berlaku pada satu host persis) dan tidak menyelesaikan blokir navigasi luar dari `SameSite=Strict`, sementara menghapus `HttpOnly` membuka pencurian `document.cookie` oleh XSS.
- **Opsi E:** Header CORS `Access-Control-Allow-Credentials` hanya mengatur permintaan XHR/`fetch` lintas origin, bukan pengiriman cookie pada navigasi tautan HTML penuh, dan `sessionStorage` terisolasi per tab/origin sehingga sesi hilang saat membuka tab baru dari email.

**Poin Kunci Ujian:** `HttpOnly` melindungi dari pembacaan JS (XSS); `Secure` mewajibkan HTTPS; `SameSite=Lax` menjaga klik tautan masuk tetap berfungsi sambil memblokir CSRF `POST` lintas situs.',
        'source_ref' => 'OWASP Session Management Cheat Sheet & RFC 6265bis',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Saat melakukan uji penetrasi pada aplikasi pelaporan survei, penguji yang sudah login sah sebagai enumerator Kabupaten A memanggil endpoint GET /api/v1/dokumen-responden/8491 menggunakan token Bearer miliknya dan menerima berkas PDF yang valid. Ketika penguji mengganti angka akhir URL menjadi 8492 (milik responden Kabupaten B), server tetap mengembalikan status 200 OK beserta dokumen Kabupaten B meskipun middleware auth sudah aktif. Kerentanan dan perbaikan paling tepat adalah...',
        'options' => [
            'A' => 'Cross-Site Request Forgery (CSRF); perbaiki dengan mewajibkan header token CSRF acak pada setiap permintaan GET pengunduhan dokumen dan mengaktifkan rotasi session cookie setiap lima menit',
            'B' => 'Broken Object Level Authorization (IDOR / OWASP A01); perbaiki dengan memeriksa otorisasi kepemilikan dan cakupan wilayah pada sisi server di level objek sebelum berkas dikirimkan ke klien',
            'C' => 'Server-Side Request Forgery (SSRF / OWASP A10); perbaiki dengan memblokir panggilan HTTP keluar dari server menuju alamat IP privat metadata cloud dan memeriksa daftar putih nama domain',
            'D' => 'Cryptographic Failure (OWASP A02); perbaiki dengan mengenkripsi parameter angka 8491 menggunakan penyandian Base64 di frontend agar pengguna tidak dapat menebak nomor urut dokumen berikutnya',
            'E' => 'Security Misconfiguration (OWASP A05); perbaiki dengan menyembunyikan tombol unduh pada antarmuka pengguna bagi Kabupaten B sambil membiarkan endpoint API tetap dapat diakses dengan ID angka berurutan',
        ],
        'correct_answer' => 'B',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi B):**
Meskipun middleware autentikasi (`auth`) sudah memastikan pengguna telah login (*authentication*), server tidak memverifikasi apakah pengguna berhak mengakses objek spesifik bernomor `8492` (*authorization*). Celah ini dikenal sebagai **IDOR (Insecure Direct Object Reference)** atau **BOLA (Broken Object Level Authorization)** dalam kategori **OWASP A01: Broken Access Control** (dan API1 OWASP API Security Top 10). Perbaikan mutlaknya adalah menegakkan kebijakan otorisasi di backend (mis. Laravel Policy / query terikat `where(\'kabupaten_id\', auth()->user()->kabupaten_id)`) pada setiap akses objek; penggunaan UUID hanya lapisan tambahan (*defense-in-depth*), bukan pengganti pengecekan otorisasi.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Penguji melakukan panggilan API langsung dengan identitas sah miliknya untuk mengintip data tenant lain, bukan memaksa korban menjalankan aksi tak disadari (*CSRF*).
- **Opsi C:** *SSRF* melibatkan server yang dipaksa melakukan permintaan jaringan ke target internal/eksternal dari input URL, bukan manipulasi ID rekaman database.
- **Opsi D:** Penyandian *Base64* bukan enkripsi (*encoding* mudah didekode ulang dalam hitungan milidetik) dan tanpa *server-side authorization check* celah IDOR tetap terbuka.
- **Opsi E:** Menyembunyikan tombol di UI (*security through obscurity*) tidak menghentikan penyerang memanggil endpoint API langsung via cURL atau Postman.

**Poin Kunci Ujian:** Autentikasi lolos + ganti ID di URL/parameter menghasilkan akses ke data milik orang lain = **IDOR / BOLA (Broken Access Control)**; wajib diatasi dengan **cek kepemilikan di server**.',
        'source_ref' => 'OWASP Top 10 (A01 Broken Access Control) & OWASP API1 BOLA',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Aplikasi forum diskusi petugas lapangan menyimpan catatan evaluasi dalam basis data dan menampilkannya kembali pada halaman HTML. Tim memasang header HTTP Content-Security-Policy bernilai default-src self disertai script-src self dan unsafe-inline. Seorang penguji memasukkan teks berisi elemen gambar dengan atribut event onerror yang memicu fetch ke server luar, dan skrip berbahaya tetap dieksekusi browser admin. Mengapa CSP gagal mencegah serangan ini dan bagaimana mitigasi lapis ganda yang benar?',
        'options' => [
            'A' => 'Stored XSS berhasil karena direktif default-src self memblokir berkas gambar tetapi mengizinkan atribut onerror berjalan otomatis; cukup ubah default-src menjadi bintang agar seluruh domain luar tepercaya diizinkan',
            'B' => 'DOM-Based XSS terjadi akibat kesalahan CSS; perbaiki dengan mengganti tipe konten respons halaman dari text/html menjadi application/octet-stream sambil mempertahankan keyword unsafe-inline pada script-src',
            'C' => 'Stored XSS lolos karena keyword unsafe-inline mengizinkan skrip inline serta event handler HTML; hapus unsafe-inline, pakai CSP cryptographic nonce atau hash, serta lakukan HTML output escaping',
            'D' => 'Reflected XSS berhasil karena header CSP seharusnya dikirim melalui atribut cookie Set-Cookie bukan header HTTP respons halaman, serta cukup ditutup dengan memvalidasi panjang maksimal teks input di browser saja',
            'E' => 'SQL Injection pada forum berhasil karena script-src self gagal memfilter tanda petik tunggal di kueri penyimpanan; perbaiki dengan mengaktifkan direktif form-action none tanpa mengubah proses escaping output HTML',
        ],
        'correct_answer' => 'C',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi C):**
Serangan ini adalah **Stored XSS** karena muatan skrip tersimpan permanen di basis data lalu dieksekusi di browser korban (admin). Keberadaan `\'unsafe-inline\'` pada `script-src` melumpuhkan proteksi utama **Content-Security-Policy (CSP)** terhadap XSS karena browser mengizinkan skrip `<script>` sebaris maupun *inline event handler* HTML (`onerror=...`, `onload=...`). Mitigasi berlapis (*defense-in-depth*) yang benar:
1. Terapkan **contextual HTML output escaping** (atau sanitasi DOM ketat memakai *allowlist* jika memang mengizinkan *rich text*) sebagai pertahanan primer di aplikasi.
2. Hapus `\'unsafe-inline\'` dari `script-src` dan gantikan dengan **cryptographic `nonce-<random-per-request>`** (atau SHA-256 hash) yang hanya dimiliki tag skrip resmi server, sehingga *event handler* seperti `onerror` otomatis diblokir CSP.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menambahkan wildcard `*` pada `default-src` justru memperlemah seluruh kebijakan CSP dengan mengizinkan pemuatan sumber daya dari domain penyerang mana pun.
- **Opsi B:** Mengubah header halaman web menjadi `application/octet-stream` membuat browser mengunduh halaman alih-alih merender antarmuka web, sementara `\'unsafe-inline\'` tetap membiarkan celah XSS terbuka.
- **Opsi D:** CSP dikirim sebagai HTTP response header `Content-Security-Policy` (bukan via `Set-Cookie`), pembatasan panjang di browser mudah dilewati via HTTP client, dan kasus di soal tersimpan di DB (*Stored XSS*).
- **Opsi E:** `script-src` tidak berkaitan dengan kueri SQL, dan `form-action \'none\'` hanya memblokir tujuan pengiriman `<form>`, tidak memblokir eksekusi *inline event handler* XSS.

**Poin Kunci Ujian:** Memasang `\'unsafe-inline\'` pada `script-src` membuat CSP **tidak efektif** membendung XSS; wajib hapus `\'unsafe-inline\'`, pakai `nonce`/hash, dan tetap lakukan *output escaping*.',
        'source_ref' => 'OWASP Content Security Policy Cheat Sheet & OWASP Top 10 (A03 Injection / XSS)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah aplikasi sistem pelaporan warisan berbasis PHP menyimpan preferensi kolom tabel pengguna dalam cookie berformat Base64, lalu membacanya di server menggunakan fungsi PHP unserialize() setelah proses base64_decode(). Audit keamanan menemukan penyerang dapat menyusun rantai objek (POP gadget chain) pada cookie sehingga memicu pemanggilan metode ajaib __destruct() untuk mengeksekusi perintah shell di server (RCE). Kategori kerentanan OWASP apakah ini beserta langkah mitigasi permanen yang tepat?',
        'options' => [
            'A' => 'Server-Side Template Injection (SSTI); mitigasi dengan memindahkan fungsi unserialize() ke dalam blok try-catch agar eksekusi __destruct() dibatalkan secara otomatis sebelum selesai',
            'B' => 'Broken Authentication; mitigasi dengan mengganti algoritma penyandian Base64 menjadi format heksadesimal pada cookie preferensi agar struktur objek PHP tidak dikenali oleh penyerang luar',
            'C' => 'XML External Entity (XXE); mitigasi dengan menonaktifkan parser XML bawaan server web sambil mempertahankan pemanggilan unserialize() khusus untuk objek milik kelas preferensi tabel saja',
            'D' => 'Path Traversal; mitigasi dengan menyaring karakter titik-titik garis miring dari isi cookie sebelum diteruskan ke fungsi base64_decode() dan unserialize() pada setiap permintaan masuk',
            'E' => 'Insecure Deserialization (OWASP A08); hentikan deserialisasi objek dari masukan klien, ganti format data ke JSON murni (json_decode), lalu bubuhkan tanda tangan HMAC untuk integritasnya',
        ],
        'correct_answer' => 'E',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi E):**
Memasukkan data tak tepercaya dari klien ke fungsi deserialisasi objek biner/native seperti `unserialize()` (PHP), `pickle.loads()` (Python), atau `ObjectInputStream` (Java) memungkinkan penyerang merekonstruksi objek dengan *magic methods* (`__wakeup()`, `__destruct()`) yang dirangkai menjadi **POP (Property-Oriented Programming) gadget chain** hingga berujung *Remote Code Execution (RCE)*. Dalam OWASP Top 10 (2021), celah ini termasuk **A08: Software and Data Integrity Failures (Insecure Deserialization)**. Mitigasi permanen: hentikan pemakaian `unserialize()`, gunakan format pertukaran data murni bebas objek seperti **JSON (`json_encode`/`json_decode`)**, serta validasi integritas data cookie dengan **HMAC** (atau simpan state di sesi sisi server).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** `try-catch` tidak menghentikan `unserialize()` mengeksekusi `__wakeup()` atau `__destruct()` sebelum pengecualian dilempar, dan kasus ini bukan *SSTI*.
- **Opsi B:** Mengganti Base64 ke hex (*security through obscurity*) tetap memungkinkan penyerang membuat payload hex serialisasi objek PHP yang sama berbahayanya.
- **Opsi C:** Celah ini terjadi pada format serialisasi objek PHP, bukan parser dokumen XML (*XXE*).
- **Opsi D:** Penyaringan `../` tidak menghalangi pembuatan instans objek *gadget chain* di memori melalui `unserialize()`.

**Poin Kunci Ujian:** Jangan pernah memanggil `unserialize()` / `pickle` pada data dari pengguna; gunakan format data murni **JSON** + verifikasi **HMAC** (atau simpan state di server).',
        'source_ref' => 'OWASP Top 10 (A08 Software and Data Integrity Failures) & Deserialization Cheat Sheet',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah tim multimedia BPS merekam narasi suara video sosialisasi sensus berformat audio tidak terkompresi (PCM / WAV) dengan spesifikasi kualitas studio: sampling rate 48.000 Hz, kedalaman bit (bit depth) 24-bit, dan konfigurasi 2 channel (Stereo) selama tepat 5 menit. Berapakah bitrate aliran audio beserta total ukuran berkas mentahnya (dalam MB desimal basis satu juta byte)?',
        'options' => [
            'A' => 'Bitrate sebesar 1.152 kbps dengan total ukuran berkas audio mentah mencapai 43,2 MB (43.200.000 byte)',
            'B' => 'Bitrate sebesar 1.536 kbps dengan total ukuran berkas audio mentah mencapai 57,6 MB (57.600.000 byte)',
            'C' => 'Bitrate sebesar 2.304 kbps dengan total ukuran berkas audio mentah mencapai 17,28 MB (17.280.000 byte)',
            'D' => 'Bitrate sebesar 2.304 kbps dengan total ukuran berkas audio mentah mencapai 86,4 MB (86.400.000 byte)',
            'E' => 'Bitrate sebesar 4.608 kbps dengan total ukuran berkas audio mentah mencapai 172,8 MB (172.800.000 byte)',
        ],
        'correct_answer' => 'D',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi D):**
1. **Bitrate PCM:**
   `Bitrate = sample_rate × bit_depth × channels = 48.000 × 24 × 2 = 2.304.000 bit/detik = 2.304 kbps`
2. **Kebutuhan byte per detik:**
   `2.304.000 / 8 = 288.000 byte/detik`
   (atau langsung: `48.000 × 3 byte × 2 = 288.000 byte/detik`).
3. **Total ukuran selama 5 menit (300 detik):**
   `288.000 byte/detik × 300 detik = 86.400.000 byte = 86,4 MB`
   (dalam satuan biner `≈ 82,4 MiB`).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Lupa mengalikan 2 channel Stereo (menghitung sebagai audio Mono: `48.000 × 24 × 1 = 1.152 kbps`, ukuran separuhnya `43,2 MB`).
- **Opsi B:** Menggunakan kedalaman 16-bit alih-alih 24-bit (`48.000 × 16 × 2 = 1.536 kbps` → `57,6 MB`).
- **Opsi C:** Bitrate sudah benar (`2.304 kbps`), tetapi keliru mengalikan durasi hanya 60 detik (1 menit = `17,28 MB`) bukan 300 detik (5 menit).
- **Opsi E:** Mengalikan faktor 2 kali lipat berlebih pada jumlah channel (4 channel alih-alih 2 channel).

**Poin Kunci Ujian:** Rumus audio PCM mentah: `Bitrate = fs × bit_depth × channels`; `Ukuran (byte) = (Bitrate / 8) × durasi (detik)`.',
        'source_ref' => 'Modul Praktikum Sistem Multimedia & Standar Audio Digital PCM',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah sinyal audio analog mengandung komponen nada murni berfrekuensi 14 kHz dan langsung dicuplik (sampling) oleh konverter analog-ke-digital (ADC) pada laju pencuplikan 20 kHz tanpa memasang low-pass anti-aliasing filter terlebih dahulu. Berdasarkan Teorema Sampling Nyquist-Shannon, berapakah batas frekuensi Nyquist sistem ADC tersebut dan pada frekuensi palsu (alias) berapakah sinyal 14 kHz tersebut akan muncul?',
        'options' => [
            'A' => 'Batas Nyquist sebesar 10 kHz dan sinyal mengalami pelipatan frekuensi alias muncul pada 4 kHz',
            'B' => 'Batas Nyquist sebesar 10 kHz dan sinyal mengalami pelipatan frekuensi alias muncul pada 6 kHz',
            'C' => 'Batas Nyquist sebesar 20 kHz dan sinyal tetap direkonstruksi akurat pada 14 kHz tanpa aliasing',
            'D' => 'Batas Nyquist sebesar 10 kHz dan sinyal terlipat naik menjadi frekuensi harmonik pada 34 kHz',
            'E' => 'Batas Nyquist sebesar 40 kHz dan sinyal melemah hingga muncul tepat pada batas 10 kHz',
        ],
        'correct_answer' => 'B',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi B):**
1. **Batas Frekuensi Nyquist (`fN`):** Setengah dari *sampling rate* (`fs`):
   `fN = fs / 2 = 20 kHz / 2 = 10 kHz`
2. **Terjadinya Aliasing:** Karena frekuensi sinyal masukan `f = 14 kHz > fN = 10 kHz` dan tidak ada *anti-aliasing low-pass filter* sebelum ADC, terjadi pelipatan spektrum (*aliasing*) ke dalam zona Nyquist pertama `[0, 10 kHz]`:
   `f_alias = |f - k × fs| = |14 kHz - 1 × 20 kHz| = 6 kHz`
Sinyal `14 kHz` tersebut akan terekam dan terdengar secara keliru sebagai nada berfrekuensi `6 kHz`.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menghitung keliru dengan mengurangkan langsung `14 - 10 = 4 kHz` (rumus cermin lipat yang benar terhadap `fN` adalah `fN - (f - fN) = 2fN - f = fs - f = 20 - 14 = 6 kHz`).
- **Opsi C:** Menyamakan batas Nyquist dengan *sampling rate* (`20 kHz`) padahal batas Nyquist adalah `fs / 2 = 10 kHz`.
- **Opsi D:** `34 kHz` (`20 + 14`) berada di luar rentang `[0, fs/2]` yang dapat direpresentasikan sinyal digital pada laju cuplik `20 kHz`.
- **Opsi E:** `40 kHz` adalah dua kali *sampling rate*, bukan batas Nyquist; dan sinyal alias jatuh di `6 kHz`, bukan `10 kHz`.

**Poin Kunci Ujian:** Jika `f_sinyal > fs/2`, frekuensi alias di zona Nyquist pertama dihitung lewat `|f - k × fs| ≤ fs/2` (di sini `|14 - 20| = 6 kHz`).',
        'source_ref' => 'Digital Signal Processing & Teorema Sampling Nyquist-Shannon',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Tim penyuntingan video tutorial aplikasi sensus mengatur pengodean H.264 30 fps dengan panjang GOP (Group of Pictures) sebesar 300 frame bertipe Open GOP serta dominasi B-frame berantai. Ukuran berkas video memang kecil, tetapi ketika pengguna menggeser penunjuk waktu (seek/scrubbing) pada pemutar web dan saat tim memotong segmen video tanpa re-encoding, muncul jeda lompatan hingga beberapa detik dan artefak piksel pecah di awal potongan. Apakah akar penyebab teknis dan perbaikan yang paling tepat?',
        'options' => [
            'A' => 'Interval keyframe 10 detik masih terlalu singkat bagi decoder; perbesar GOP menjadi 600 frame dengan Open GOP serta tambah jumlah B-frame berurutan',
            'B' => 'Penyebab jeda adalah jumlah I-frame terlalu rapat di aliran video; ubah profil H.264 ke Constrained Baseline tanpa B-frame pada Open GOP 300 frame',
            'C' => 'Open GOP memperlambat seek web; cukup bungkus ulang aliran video H.264 dari kontainer MP4 ke WebM tanpa re-encode dengan tetap menjaga GOP 300 frame',
            'D' => 'Keterlambatan scrubbing dipicu mode Constant Bitrate (CBR); ubah menjadi Variable Bitrate (VBR) dua-pass sambil mempertahankan 300 frame Open GOP',
            'E' => 'Interval I-frame 10 detik memaksa decoder merender ratusan frame perantara dan Open GOP mengikat segmen; perkecil ke 60 frame (2 detik) Closed GOP',
        ],
        'correct_answer' => 'E',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi E):**
Pada `30 fps`, panjang GOP = `300 frame` berarti keyframe mandiri (**IDR / I-Frame**) hanya muncul setiap `10 detik`. Karena **P-Frame** dan **B-Frame** hanya menyimpan selisih/prediksi antar-frame, setiap kali pengguna melompat (*seek*) ke titik acak, decoder harus mundur ke I-Frame terdekat (hingga 10 detik sebelumnya!) dan mendekode ratusan frame berurutan sebelum menampilkan frame target. Selain itu, **Open GOP** mengizinkan B-Frame di awal GOP merujuk ke frame dari GOP sebelumnya, sehingga pemotongan segmen tanpa re-encoding menimbulkan artefak rusak. Mengatur **Closed GOP** dengan interval keyframe sekitar `2 detik` (`60 frame` pada `30 fps` — praktik standar streaming HLS/DASH) membuat *seek* responsif dan setiap segmen mandiri secara utuh.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Memperbesar GOP menjadi 600 frame (20 detik) dan menambah B-frame berantai justru memperparah jarak mundur decoder saat *scrubbing* dan mempertahankan ketergantungan lintas segmen Open GOP.
- **Opsi B:** Menghilangkan B-frame pada profil *Constrained Baseline* sedikit meringankan referensi dua arah, namun jarak 300 frame (10 detik antar keyframe) tetap memaksa decoder memproses hingga ratusan P-frame perantara dan tetap bermasalah saat dipotong tanpa Closed GOP.
- **Opsi C:** *Remuxing* antar kontainer tanpa *re-encoding* tidak mengubah posisi I-frame maupun struktur Open GOP di dalam *bitstream* video (dan H.264 bahkan tidak lazim di dalam kontainer WebM yang memakai VP8/VP9/AV1).
- **Opsi D:** Perubahan laju bit dari CBR ke VBR mengatur alokasi bitrate tiap adegan, bukan jarak interval keyframe IDR atau batas kemandirian segmen GOP.

**Poin Kunci Ujian:** GOP terlalu panjang → *seek* lambat; **Open GOP** → segmen saling bergantung saat potong/streaming. Gunakan **Closed GOP** berinterval pendek (mis. 2 detik / 60 frame pada 30 fps).',
        'source_ref' => 'FFmpeg Encoding Guide & Standar Video Streaming HLS/DASH (H.264/HEVC)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Portal publikasi daerah harus mengoptimalkan penyajian dua jenis aset multimedia untuk pengguna seluler berjaringan 3G/4G terbatas: (1) infografis raster berlatar belakang transparan yang membutuhkan efisiensi kompresi jauh lebih kecil dibanding PNG maupun JPEG namun tetap menjaga ketajaman dan kedalaman warna modern; (2) video arsip resolusi 4K yang wajib menekan bitrate 35 hingga 50 persen lebih hemat dari H.264 pada kualitas visual setara meski biaya komputasi encoding lebih tinggi. Pasangan format citra dan codec video yang paling tepat adalah...',
        'options' => [
            'A' => 'Citra BMP 24-bit untuk dukungan transparansi tanpa kompresi serta codec MJPEG untuk video 4K agar setiap frame berdiri sendiri tanpa prediksi antar-frame',
            'B' => 'Citra GIF 256 warna untuk grafik statistik penuh gradien warna serta codec H.264 Baseline Profile untuk menghemat 50 persen ukuran dibanding H.265',
            'C' => 'Citra AVIF atau WebP yang mendukung kanal alpha secara modern serta codec video H.265/HEVC (atau AV1) dengan blok pengodean adaptif besar',
            'D' => 'Citra TIFF tidak terkompresi untuk pengiriman halaman web seluler serta codec PCM Uncompressed agar berkas video 4K tidak memerlukan decoding di browser',
            'E' => 'Citra JPEG standar untuk aset dengan latar transparan penuh serta codec MPEG-2 untuk menggantikan H.264 pada pemutaran streaming adaptif resolusi 4K',
        ],
        'correct_answer' => 'C',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi C):**
1. **AVIF / WebP (untuk citra web):** Keduanya mendukung kompresi *lossy* dan *lossless* serta **kanal transparansi (alpha)** — kemampuan yang tidak dimiliki JPEG klasik. **AVIF** (berbasis intra-frame codec AV1) mendukung warna 10/12-bit dan menghasilkan ukuran file paling kecil (sering 30–50% lebih kecil dari JPEG/WebP pada kualitas setara), sedangkan WebP menjadi cadangan kompatibel yang juga jauh lebih ringkas dibanding PNG/JPEG.
2. **H.265/HEVC (atau AV1) untuk video 4K:** H.265 memperbesar unit pemrosesan dari *Macroblock* `16×16` di H.264 menjadi *Coding Tree Unit (CTU)* fleksibel hingga `64×64` piksel dan mode prediksi intra yang jauh lebih kaya, sehingga memangkas bitrate ~35–50% pada kualitas setara 4K dengan imbalan kompleksitas *encoding* lebih tinggi.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** BMP tidak terkompresi sangat boros ukuran dan MJPEG hanya mengompresi tiap frame seperti JPEG independen tanpa kompresi antar-frame sehingga bitrate 4K membengkak raksasa.
- **Opsi B:** GIF terbatas pada palet 256 warna (buruk untuk gradien/foto) dan H.264 justru lebih boros dibanding H.265.
- **Opsi D:** TIFF mentah berukuran masif dan tidak didukung natif di mayoritas browser web, sedangkan PCM adalah format audio, bukan codec video.
- **Opsi E:** JPEG standar tidak mendukung *alpha transparency*, dan MPEG-2 adalah standar DVD lawas yang jauh lebih tidak efisien daripada H.264.

**Poin Kunci Ujian:** Web modern: gunakan **AVIF/WebP** (mendukung *alpha* + rasio kompresi tinggi); video efisiensi tinggi 4K: **H.265/HEVC** atau **AV1** (CTU besar hingga 64×64).',
        'source_ref' => 'MDN Web Image File Type Guide & Spesifikasi ITU-T H.265 / AOMedia AV1',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Seorang analis SIG hendak menghitung total luas daratan seluruh provinsi di Indonesia (membentang sekitar 95 derajat BT hingga 141 derajat BT) untuk laporan resmi. Rekan kerjanya mengusulkan memakai lapisan peta dalam proyeksi Web Mercator (EPSG:3857) atau memproyeksikan seluruh wilayah Indonesia ke dalam satu zona tunggal UTM Zone 48S saja. Mengapa kedua usulan tersebut keliru dan pendekatan manakah yang secara matematis akurat?',
        'options' => [
            'A' => 'Web Mercator akurat untuk perhitungan luas di daerah tropis, sedangkan UTM 48S meleset karena satuannya memakai derajat lintang dan bujur bukan satuan meter',
            'B' => 'Web Mercator mendistorsi luas menjauhi ekuator dan satu zona UTM 48S merusak skala lintas zona 46–54; gunakan Equal-Area atau hitung per zona UTM lokal/geodesik',
            'C' => 'Baik Web Mercator maupun satu zona UTM 48S bebas distorsi luas selama berkas disimpan dalam format GeoJSON dan dibuka memakai aplikasi QGIS versi terbaru',
            'D' => 'Perhitungan luas nasional paling akurat justru memakai proyeksi geografis EPSG:4326 dengan mengalikan selisih derajat lintang dan bujur menjadi kilometer persegi',
            'E' => 'Kesalahan keduanya disebabkan Web Mercator memakai ellipsoid WGS 84 sedangkan UTM memakai bidang datar bulat sempurna tanpa faktor skala di meridian tengahnya',
        ],
        'correct_answer' => 'B',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi B):**
1. **Web Mercator (EPSG:3857):** Merupakan proyeksi silinder konformal (mempertahankan sudut lokal untuk navigasi peta web), tetapi mengalami **distorsi luas** yang membesar menjauhi ekuator sehingga dilarang untuk analisis perhitungan luas resmi.
2. **UTM (Universal Transverse Mercator):** Membagi bumi menjadi 60 zona selebar masing-masing `6°` bujur agar distorsi tetap sangat kecil (faktor skala `0,9996` di meridian tengah). Wilayah Indonesia membentang sekitar `46°` bujur (mencakup **9 zona UTM**, dari zona 46 hingga 54!). Memaksa Papua (zona 53/54) ke dalam zona 48S (meridian tengah `105° BT`) memicu distorsi jarak dan luas ekstrem.
3. **Solusi Akurat:** Gunakan proyeksi **Equal-Area** (setara luas, misalnya *Albers Equal-Area Conic* / *Cylindrical Equal-Area*) untuk agregasi nasional lintas zona, **atau** hitung luas masing-masing wilayah pada **zona UTM lokalnya sendiri** (atau kalkulasi **geodesik** di atas ellipsoid WGS 84 seperti `ST_Area(geom::geography)` di PostGIS).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Satuan UTM adalah **meter**, bukan derajat; selain itu Web Mercator tetap mendistorsi luas begitu menjauh dari `0°` (bahkan pada `10° LS` kesalahan luas sudah sekitar 3%).
- **Opsi C:** Format penyimpanan (GeoJSON/Shapefile) dan perangkat lunak tidak otomatis menghilangkan galat matematis proyeksi bila perhitungan planar dijalankan di atas CRS yang keliru.
- **Opsi D:** Satu derajat bujur menyusut panjang meternya dari ekuator ke kutub (`cos φ`), sehingga mengalikan derajat lintang × bujur langsung secara planar menghasilkan angka tidak bermakna (*square degrees*).
- **Opsi E:** Justru sebaliknya: Web Mercator memperlakukan bumi sebagai bola (*sphere*) dengan proyeksi konformal, sedangkan UTM bekerja pada ellipsoid WGS 84 dengan faktor skala `0,9996` pada meridian tengah tiap zona `6°`.

**Poin Kunci Ujian:** Jangan hitung luas dengan **EPSG:3857** atau lintas banyak zona dalam **satu zona UTM**; gunakan **Equal-Area**, **zona UTM lokal masing-masing**, atau **perhitungan geodesik ellipsoid**.',
        'source_ref' => 'Manual QGIS CRS & Map Projections (OGP / EPSG Geodetic Parameter Dataset)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Dalam alur persiapan peta kerja statistik BPS untuk Kabupaten X, seorang analis SIG harus mengeksekusi tiga langkah geoprocessing berurutan berikut: (1) melebur seluruh poligon Blok Sensus yang berbagi atribut kode_kecamatan identik menjadi poligon tunggal batas Kecamatan sembari menjumlahkan kolom jumlah_penduduk; (2) memotong lapisan jaringan Jalan Provinsi agar hanya tersisa segmen jalan yang berada di dalam batas Kabupaten X tanpa menyalin atribut poligon ke layer jalan; (3) menempelkan atribut kode_zona_banjir ke titik Bangunan berdasarkan relasi lokasi tanpa mengubah geometri titik. Urutan operasi SIG yang tepat adalah...',
        'options' => [
            'A' => 'Langkah (1) Union batas wilayah, langkah (2) Erase segmen jalan, lalu langkah (3) Buffering lokasi bangunan',
            'B' => 'Langkah (1) Intersect poligon, langkah (2) Merge lapisan jalan, lalu langkah (3) Convex Hull area bangunan',
            'C' => 'Langkah (1) Clip batas wilayah, langkah (2) Dissolve jaringan jalan, lalu langkah (3) Union titik bangunan',
            'D' => 'Langkah (1) Dissolve batas kecamatan, langkah (2) Clip jaringan jalan, lalu langkah (3) Spatial Join bangunan',
            'E' => 'Langkah (1) Spatial Join kecamatan, langkah (2) Intersect jalan raya, lalu langkah (3) Dissolve bangunan',
        ],
        'correct_answer' => 'D',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi D):**
1. **Dissolve:** Menggabungkan (*agregasi geometri*) poligon-poligon berdekatan yang memiliki nilai atribut pengelompok sama (`kode_kecamatan`) menjadi satu poligon lebih besar sekaligus melakukan ringkasan statistik atribut (mis. `SUM(jumlah_penduduk)`).
2. **Clip:** Bekerja seperti "pemotong kue" (*cookie cutter*) — memotong fitur layer target (`Jalan Provinsi`) tepat mengikuti batas luar poligon pemotong (`Kabupaten X`) **tanpa** menggabungkan atribut layer pemotong ke output.
3. **Spatial Join:** Memindahkan/menggabungkan kolom atribut dari satu layer (`zona_rawan_banjir`) ke layer lain (`Bangunan`) berdasarkan predikat relasi spasial (*within / intersects / contains*) dengan mempertahankan geometri layer target (`Point`).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Union* menggabungkan dua layer poligon beserta seluruh area non-irisannya (tidak mengagregasi berdasar atribut seperti *Dissolve*), *Erase* justru menghapus bagian yang berada di dalam poligon (kebalikan *Clip*), dan *Buffering* membuat poligon jarak penyangga.
- **Opsi B:** *Intersect* menyalin atribut kedua layer dan tidak melebur batas internal berdasarkan kolom atribut agregasi; *Merge* menumpuk dataset sejenis tanpa menyatukan geometri berdasar kesamaan atribut.
- **Opsi C:** Urutannya tertukar dan *Union* menggabungkan geometri dua layer menjadi poligon terpecah baru, bukan memindahkan atribut ke titik bangunan tanpa mengubah geometri titik.
- **Opsi E:** Memulai dari *Spatial Join* dan mengakhiri dengan *Dissolve* tidak sesuai urutan kebutuhan pekerjaan pada soal.

**Poin Kunci Ujian:** **Dissolve** = lebur poligon berdasar atribut; **Clip** = potong geometri tanpa pindah atribut (beda dari *Intersect* yang ikut menyalin atribut); **Spatial Join** = tempel atribut lewat relasi lokasi.',
        'source_ref' => 'QGIS User Guide (Vector Analysis & Geoprocessing Tools)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Seorang petugas daerah mengirimkan arsip peta batas desa berformat ESRI Shapefile kepada tim pengolahan pusat, namun di dalam paket ZIP hanya terdapat berkas batas_desa.shp dan batas_desa.dbf tanpa menyertakan berkas .shx dan .prj. Saat arsip dibuka di perangkat lunak SIG atau diunggah ke basis data spasial, masalah apakah yang terjadi dan bagaimana perbandingannya bila tim beralih memakai format tunggal GeoJSON (RFC 7946)?',
        'options' => [
            'A' => 'Tanpa .shx indeks posisi geometri hilang sehingga pembacaan fitur gagal dan tanpa .prj proyeksi CRS tidak diketahui; sedangkan GeoJSON menyimpan geometri, atribut, dan koordinat WGS 84 dalam satu berkas UTF-8',
            'B' => 'Berkas .shx hanya menyimpan gaya pewarnaan simbol peta untuk layar cetak dan .dbf menyimpan definisi proyeksi koordinat, sedangkan GeoJSON memecah data menjadi minimal empat berkas biner terpisah agar ukuran transfer API menjadi lebih kecil',
            'C' => 'Tanpa .prj tabel atribut dBase menjadi korup total dan hilang seluruh kolom angkanya, sedangkan GeoJSON wajib menyertakan berkas sampingan .gprj agar titik koordinat lintang dan bujur dapat dikenali oleh pustaka WebGIS di browser',
            'D' => 'Berkas .shp sudah memuat seluruh tabel atribut, indeks spasial, dan informasi proyeksi sekaligus sehingga .shx dan .prj hanya cadangan opsional semata, sementara GeoJSON tidak mendukung penyimpanan fitur poligon berlubang atau atribut teks',
            'E' => 'Tanpa .shx aplikasi SIG tetap membaca seluruh fitur dengan kecepatan tinggi namun otomatis mengubah seluruh poligon menjadi titik pusatnya, sedangkan GeoJSON memakai pengodean biner khusus yang tidak dapat dibaca langsung oleh editor teks',
        ],
        'correct_answer' => 'A',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi A):**
Format **ESRI Shapefile** membutuhkan tiga berkas wajib minimal agar valid secara struktural:
- `.shp`: menyimpan data geometri (*Point, Polyline, Polygon*)
- `.shx`: menyimpan indeks offset posisi setiap rekaman geometri di dalam `.shp` (tanpa `.shx`, pembacaan *random access* gagal dan banyak pustaka SIG menolak membuka berkas)
- `.dbf`: tabel atribut format dBase IV
Plus berkas sangat penting `.prj` berisi definisi Sistem Referensi Koordinat (WKT) — tanpa `.prj`, aplikasi SIG tidak tahu apakah angka koordinat tersebut memakai WGS 84 derajat atau UTM meter!
Sebaliknya, **GeoJSON (RFC 7946)** membungkus geometri, `properties` (atribut), dalam **satu berkas teks JSON UTF-8** yang secara standar memakai datum geografis **WGS 84 (CRS84 — lon, lat)**.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Gaya pewarnaan tersimpan pada `.qml`/`.sld` (bukan `.shx`), `.dbf` menyimpan tabel atribut (bukan proyeksi), dan GeoJSON adalah **single-file** berbasis teks JSON, bukan 4 berkas biner.
- **Opsi C:** Hilangnya `.prj` menghilangkan definisi CRS, bukan membuat `.dbf` korup; GeoJSON standar tidak membutuhkan file `.gprj` sampingan.
- **Opsi D:** `.shp` hanya berisi geometri murni tanpa atribut ataupun CRS; GeoJSON mendukung penuh `Polygon` (termasuk cincin lubang/interior ring), `MultiPolygon`, dan beragam tipe properti JSON.
- **Opsi E:** Hilangnya `.shx` tidak mengubah geometri poligon menjadi titik *centroid*, dan GeoJSON berformat teks terbuka (*human-readable*), bukan biner.

**Poin Kunci Ujian:** 3 berkas wajib Shapefile = **`.shp`** (geometri), **`.shx`** (indeks posisi), **`.dbf`** (atribut) + **`.prj`** (CRS/proyeksi); **GeoJSON** = satu berkas teks UTF-8 standar WGS 84.',
        'source_ref' => 'ESRI Shapefile Technical Description & IETF RFC 7946 (GeoJSON)',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Dalam pengembangan infrastruktur WebGIS instansi berbasis standar Open Geospatial Consortium (OGC), portal publik membutuhkan layanan peta latar untuk menampilkan jutaan poligon tutupan lahan secara cepat sebagai gambar peta atau ubin prarender tanpa membebani browser mengunduh geometri mentah. Sementara itu, tim surveyor kabupaten melalui QGIS perlu mengunduh fitur vektor utuh beserta seluruh atributnya dan menyunting geometri titik fasilitas secara transaksional langsung ke server. Standar OGC yang paling tepat untuk kedua skenario tersebut berturut-turut adalah...',
        'options' => [
            'A' => 'WCS (Web Coverage Service) untuk menyajikan gambar peta latar cepat di browser dan WMS (Web Map Service) untuk menyunting fitur vektor secara transaksional',
            'B' => 'WFS (Web Feature Service) untuk merender ubin gambar peta jutaan poligon di browser dan WPS (Web Processing Service) untuk menyunting geometri titik survei',
            'C' => 'WMS atau WMTS (Web Map / Tile Service) untuk menyajikan gambar/ubin peta cepat, serta WFS dan WFS-T (Transactional) untuk fitur vektor dan penyuntingannya',
            'D' => 'CSW (Catalogue Service for the Web) untuk mengirim ubin gambar peta cepat dan WMTS untuk menyimpan perubahan geometri titik survei ke basis data PostGIS',
            'E' => 'TMS (Tile Map Service) untuk menyunting fitur poligon vektor langsung di basis data dan WCS untuk menampilkan grafik garis statistik non-spasial di portal',
        ],
        'correct_answer' => 'C',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi C):**
Standar **OGC (Open Geospatial Consortium)** memisahkan layanan berdasarkan representasi dan operasi datanya:
1. **WMS (*Web Map Service* — operasi `GetMap`) & WMTS (*Web Map Tile Service*):** Server merender data spasial menjadi **gambar raster** (PNG/JPEG) atau ubin prarender (*cached tiles*) untuk visualisasi cepat jutaan fitur di browser tanpa mentransfer geometri berat ke klien.
2. **WFS (*Web Feature Service* — operasi `GetFeature`) & WFS-T (*Transactional* — operasi `Transaction`):** Mengirimkan **data vektor mentah** lengkap dengan geometri (GML/GeoJSON) dan atributnya, serta pada varian **WFS-T** mengizinkan klien melakukan operasi `Insert`, `Update`, dan `Delete` fitur secara langsung ke server basis data spasial.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** **WCS** (*Web Coverage Service*) ditujukan untuk mengunduh nilai data *coverage* raster mentah ilmiah (seperti nilai elevasi DEM per piksel atau citra multispektral untuk dianalisis), bukan sekadar gambar peta latar; WMS tidak mendukung penyuntingan vektor transaksional.
- **Opsi B:** Mengirim jutaan poligon lewat **WFS** ke browser akan membekukan browser (*DOM/memory crash*), sedangkan **WPS** adalah layanan eksekusi algoritma geoprocessing jarak jauh.
- **Opsi D:** **CSW** adalah layanan pencarian katalog metadata geospasial (ISO 19115), bukan penyedia ubin gambar peta, dan **WMTS** bersifat *read-only* ubin prarender.
- **Opsi E:** TMS bersifat *read-only* gambar ubin, sedangkan WCS melayani data raster kontinu (bukan grafik statistik non-spasial).

**Poin Kunci Ujian:** **WMS/WMTS** = gambar peta/ubin (*render visual*); **WFS/WFS-T** = fitur vektor mentah + atribut + edit transaksional; **WCS** = raster mentah bernilai piksel (DEM/citra).',
        'source_ref' => 'OGC Standards (WMS, WMTS, WFS, WCS Specifications) & GeoServer Docs',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah sistem layanan mikro menerbitkan JSON Web Token (JWT) bertanda tangan RSA (RS256) berumur 7 hari tanpa penyimpanan status di server. Audit menemukan dua celah kritis: (1) saat akun pegawai yang mengundurkan diri dinonaktifkan di basis data, token JWT miliknya masih lolos mengakses API selama sisa masa berlaku 7 hari; (2) pustaka verifikasi menerima nilai header alg langsung dari token masuk tanpa daftar putih server, membuka risiko serangan Algorithm Confusion (alg none atau menandatangani token sebagai HMAC memakai kunci publik RSA). Langkah perbaikan paling tepat adalah...',
        'options' => [
            'A' => 'Kunci algoritma token hanya pada klaim iss dan aud di Payload, pertahankan umur 7 hari tanpa penyimpanan server, lalu pakai HS256 dengan kunci publik',
            'B' => 'Pertahankan Access Token berumur 7 hari tanpa blacklist Redis, lalu pindahkan validasi tanda tangan JWT ke middleware CORS preflight agar cepat',
            'C' => 'Ganti algoritma RS256 menjadi penyandian Payload Base64Url dua lapis, pertahankan umur token 7 hari, dan serahkan verifikasi dinamis ke header alg klien',
            'D' => 'Simpan kunci privat RS256 di server dengan Access Token 7 hari tanpa Refresh Token, lalu andalkan perintah JS menghapus localStorage saat pegawai nonaktif',
            'E' => 'Kunci whitelist algoritma verifikasi di server (tolak alg none), perpendek Access Token jadi 5–15 menit, dan terapkan Refresh Token Rotation di Redis/DB',
        ],
        'correct_answer' => 'E',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi E):**
1. **Mitigasi *Algorithm Confusion* (`alg: none` / RSA→HMAC):** Verifikator server tidak boleh mempercayai header `alg` dari token klien secara buta; algoritma yang diterima wajib dikunci eksplisit di konfigurasi server (mis. `algorithms: [\'RS256\']`).
2. **Mitigasi *Delayed Revocation*:** Karena JWT murni bersifat *stateless*, pencabutan instan tidak mungkin terjadi jika Access Token berlaku 7 hari. Solusi arsitektural standarnya adalah memperpendek masa hidup **Access Token** (5–15 menit) dan memasangkannya dengan **Refresh Token Rotation** yang status valid/dicabutnya dilacak di sisi server (Redis/DB) atau mekanisme *token_version / revocation list* sehingga akun yang dinonaktifkan segera kehilangan akses.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Memeriksa klaim `iss`/`aud` tidak mencegah `alg: none` maupun pemalsuan `HS256` memakai kunci publik RSA (justru menormalisasi serangan *Algorithm Confusion*), dan token 7 hari tetap tidak bisa dicabut instan.
- **Opsi B:** Preflight `OPTIONS` pada CORS tidak menyertakan header `Authorization` bertoken maupun memvalidasi klaim sesi; memindahkan verifikasi ke preflight tidak melindungi permintaan API aktual dan tetap membiarkan token 7 hari aktif setelah pegawai resign.
- **Opsi C:** Base64Url berlapis tetap mudah didekode siapa pun, dan menyerahkan pilihan algoritma secara dinamis pada header `alg` token klien adalah akar celah *Algorithm Confusion*.
- **Opsi D:** Ketika akun dinonaktifkan oleh admin dari backend, sesi browser pegawai mungkin tidak sedang menjalankan *logout* di sisi klien (atau penyerang sudah menyalin tokennya), sehingga pembersihan `localStorage` di sisi browser tidak mencabut token 7 hari yang sudah beredar.

**Poin Kunci Ujian:** Selalu *hardcode/whitelist* `alg` di verifikator JWT, jaga **Access Token** berumur singkat (5–15 menit), dan kendalikan pencabutan sesi lewat **Refresh Token** stateful atau *revocation store*.',
        'source_ref' => 'RFC 8725 (JWT Best Current Practices) & OWASP JWT Cheat Sheet',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_5',
        'stem' => 'Sebuah sistem multimedia mengolah satu frame video mentah (uncompressed) beresolusi Full HD 1920 x 1080 piksel (total 2.073.600 piksel) untuk dibandingkan kebutuhan memorinya pada tiga representasi warna 8-bit per komponen: RGB 24-bit, RGBA 32-bit, serta format penyiaran YUV 4:2:0 (di mana setiap blok 2x2 piksel berbagi 1 sampel Cb dan 1 sampel Cr bersama 4 sampel luminansi Y). Berapakah ukuran tepat satu frame RGBA 32-bit, ukuran satu frame YUV 4:2:0, serta penghematan memori YUV 4:2:0 terhadap RGB 24-bit?',
        'options' => [
            'A' => 'RGBA 32-bit sebesar 8.294.400 byte, YUV 4:2:0 sebesar 3.110.400 byte, dan menghemat 50 persen memori dibandingkan frame RGB 24-bit (6.220.800 byte)',
            'B' => 'RGBA 32-bit sebesar 6.220.800 byte, YUV 4:2:0 sebesar 4.147.200 byte, dan menghemat 33,3 persen memori dibandingkan frame RGB 24-bit (6.220.800 byte)',
            'C' => 'RGBA 32-bit sebesar 8.294.400 byte, YUV 4:2:0 sebesar 4.147.200 byte, dan menghemat 33,3 persen memori dibandingkan frame RGB 24-bit (6.220.800 byte)',
            'D' => 'RGBA 32-bit sebesar 8.294.400 byte, YUV 4:2:0 sebesar 2.073.600 byte, dan menghemat 66,7 persen memori dibandingkan frame RGB 24-bit (6.220.800 byte)',
            'E' => 'RGBA 32-bit sebesar 10.368.000 byte, YUV 4:2:0 sebesar 3.110.400 byte, dan menghemat 70 persen memori dibandingkan frame RGB 24-bit (6.220.800 byte)',
        ],
        'correct_answer' => 'A',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi A):**
Diketahui total piksel Full HD = `1920 × 1080 = 2.073.600 piksel`.
1. **RGB 24-bit** (3 byte/piksel: R, G, B):
   `2.073.600 × 3 byte = 6.220.800 byte`
2. **RGBA 32-bit** (4 byte/piksel: R, G, B, Alpha):
   `2.073.600 × 4 byte = 8.294.400 byte`
3. **YUV 4:2:0 (8-bit per komponen):**
   Untuk tiap blok `2 × 2` (= 4 piksel), tersimpan `4 byte Y + 1 byte Cb + 1 byte Cr = 6 byte`, sehingga rata-rata memakan `6 / 4 = 1,5 byte` (12 bit) per piksel:
   `2.073.600 × 1,5 byte = 3.110.400 byte`
4. **Penghematan terhadap RGB 24-bit:**
   `(6.220.800 - 3.110.400) / 6.220.800 = 50%`

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Menghitung RGBA hanya 3 byte/piksel (menyamakan dengan RGB) dan `4.147.200 byte` adalah ukuran YUV **4:2:2** (`2 byte/piksel`), bukan YUV 4:2:0.
- **Opsi C:** Ukuran RGBA sudah tepat (`8.294.400 byte`), namun keliru menggunakan faktor `2 byte/piksel` milik subsampling **YUV 4:2:2** (`4.147.200 byte`, hemat 33,3%), bukan **4:2:0**.
- **Opsi D:** `2.073.600 byte` berarti hanya menghitung 1 byte/piksel (hanya kanal Y *grayscale* tanpa komponen warna Cb/Cr sama sekali).
- **Opsi E:** `10.368.000 byte` setara 5 byte/piksel (40-bit), bukan 32-bit (4 byte/piksel) untuk RGBA.

**Poin Kunci Ujian:** **RGB 24-bit** = `3 B/px`; **RGBA 32-bit** = `4 B/px`; **YUV 4:2:2** = `2 B/px` (hemat 33,3%); **YUV 4:2:0** = `1,5 B/px` / 12 bpp (hemat **50%** dari RGB 24-bit).',
        'source_ref' => 'Digital Video Coding (ITU-R BT.709 Chroma Subsampling) & Modul Multimedia',
        'difficulty' => 'sulit',
    ],
    // ==================== SESSION 6 (17 soal: Tryout Akbar Lintas Domain & Nuansa Regulasi) ====================
    [
        'session_pack' => 'session_6',
        'stem' => 'Sebuah pemerintah daerah tetap ingin melanjutkan pengoperasian dan pengembangan aplikasi tata naskah dinas elektronik milik sendiri meskipun Aplikasi Umum nasional bidang kearsipan dinamis (SRIKANDI) telah ditetapkan pemerintah pusat. Berdasarkan Pasal 37 Peraturan Presiden Nomor 95 Tahun 2018 tentang SPBE serta mekanisme tata kelola clearance anggaran SPBE, syarat kumulatif apa yang wajib dipenuhi instansi tersebut agar penggunaan aplikasi sejenis diizinkan?',
        'options' => [
            'A' => 'Cukup menyusun arsitektur SPBE internal instansi dan melapor pasif ke Kemendagri tanpa syarat aplikasi sejenis sudah beroperasi sebelum Aplikasi Umum',
            'B' => 'Sudah berjalan sebelum Aplikasi Umum ditetapkan, ada kajian biaya-manfaat, selaras proses bisnis, dan mendapat pertimbangan Menteri Kominfo plus clearance',
            'C' => 'Wajib menghentikan seluruh aplikasi daerah dalam tiga puluh hari tanpa pengecualian karena Perpres 95/2018 melarang mutlak adanya aplikasi sejenis',
            'D' => 'Cukup memperoleh persetujuan pagu anggaran Bappenas tanpa penyesuaian proses bisnis Aplikasi Umum maupun pertimbangan teknis Menteri Kominfo atau PANRB',
            'E' => 'Boleh memakai aplikasi sejenis yang baru dibangun setelah Aplikasi Umum ditetapkan selama basis datanya direplikasi berkala ke Pusat Data Nasional',
        ],
        'correct_answer' => 'B',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi B):**
Pasal 37 ayat (1)–(3) **Perpres No. 95 Tahun 2018 tentang SPBE** mewajibkan setiap Instansi Pusat dan Pemda menggunakan **Aplikasi Umum**. Pengecualian untuk tetap memakai *aplikasi sejenis* hanya diberikan secara ketat apabila memenuhi syarat kumulatif:
1. Telah mengoperasikan aplikasi sejenis sebelum Aplikasi Umum ditetapkan;
2. Melakukan kajian biaya dan manfaat terhadap penggunaan/pengembangan aplikasi sejenis;
3. Menyesuaikan pengembangan aplikasi sejenis dengan proses bisnis dan fungsi pada Aplikasi Umum; serta
4. **Mendapatkan pertimbangan dari menteri yang menyelenggarakan urusan pemerintahan di bidang komunikasi dan informatika (Menteri Kominfo)** — yang dalam tata kelola belanja TIK modern dikawal pula lewat evaluasi/*clearance* SPBE bersama Kementerian PANRB, Kominfo, dan Bappenas.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Pelaporan pasif ke Kemendagri tanpa membuktikan operasional pra-penetapan, kajian biaya-manfaat, dan pertimbangan Menteri Kominfo tidak memenuhi satu pun syarat Pasal 37 ayat (3).
- **Opsi C:** Perpres 95/2018 tidak melakukan pemutusan sepihak tanpa transisi; Pasal 37 ayat (2)–(3) secara eksplisit menyediakan jalur pengecualian bersyarat bagi aplikasi sejenis yang sudah eksis sebelumnya.
- **Opsi D:** Persetujuan pagu di Bappenas tetap mensyaratkan keselarasan proses bisnis dan hasil *clearance* pertimbangan teknis lintas kementerian (Kominfo/PANRB), bukan menggugurkan syarat Pasal 37.
- **Opsi E:** Aplikasi sejenis yang **baru dibangun setelah** Aplikasi Umum ditetapkan tidak memenuhi kriteria ayat (3) huruf a (*telah mengoperasikan sebelumnya*), meski ditempatkan di Pusat Data Nasional.

**Poin Kunci Ujian:** Pengecualian *Aplikasi Sejenis* di Pasal 37 Perpres 95/2018 menuntut **sudah berjalan sebelum penetapan**, **kajian biaya-manfaat**, **penyelarasan proses bisnis**, dan **pertimbangan Menteri Kominfo** (+ *clearance* SPBE).',
        'source_ref' => 'Perpres No. 95 Tahun 2018 tentang SPBE (Pasal 35–38) & SEB Clearance SPBE',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Dalam merancang Aplikasi Khusus pengumpulan data survei sektoral pada instansi pusat sesuai kerangka integrasi Perpres 95 Tahun 2018 dan Arsitektur SPBE Nasional (Perpres 132 Tahun 2022), tim pengembang harus menghubungkan sistem baru tersebut dengan layanan autentikasi, kearsipan, serta pertukaran data antar-instansi secara terpadu. Manakah desain integrasi lintas domain SPBE yang paling tepat diterapkan?',
        'options' => [
            'A' => 'Membangun modul kepegawaian dan kearsipan mandiri di dalam Aplikasi Khusus agar instansi terbebas dari ketergantungan API lintas Aplikasi Umum nasional',
            'B' => 'Menghubungkan langsung replikasi basis data PostgreSQL antar-kementerian lewat VPN terbuka tanpa melalui API Gateway maupun standar Penghubung Layanan',
            'C' => 'Mengintegrasikan pertukaran data melalui transfer berkas terjadwal SFTP antar server kementerian tanpa registrasi katalog layanan di Jaringan Intra Pemerintah',
            'D' => 'Pakai Aplikasi Umum untuk fungsi generik, integrasikan data via API standar Penghubung Layanan pada Jaringan Intra Pemerintah, dan penuhi Keamanan SPBE',
            'E' => 'Mendaftarkan langsung aplikasi survei sektoral instansi sebagai Aplikasi Umum nasional tanpa kajian keterpaduan proses bisnis maupun persetujuan lintas K/L',
        ],
        'correct_answer' => 'D',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi D):**
**Perpres 95/2018** dan **Perpres 132/2022** menuntut keterpaduan enam domain Arsitektur SPBE (Proses Bisnis, Data & Informasi, Infrastruktur, Aplikasi, Keamanan, Layanan):
1. Aplikasi Khusus hanya dibangun untuk fungsi spesifik instansi (seperti pengolahan survei statistik khas BPS), sedangkan fungsi umum (kearsipan, kepegawaian, SSO) wajib memakai **Aplikasi Umum** agar tidak duplikatif.
2. Pertukaran data antar-instansi wajib menerapkan **Interoperabilitas** berbasis API standar melalui **Penghubung Layanan Pemerintah (SPLP)** di atas **Jaringan Intra Pemerintah** disertai kontrol **Keamanan SPBE**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Membangun ulang fitur yang sudah tersedia pada Aplikasi Umum menciptakan pemborosan anggaran dan aplikasi silo yang dilarang Perpres 95/2018.
- **Opsi B:** Replikasi skema basis data internal langsung antar-instansi menciptakan ketergantungan kuat pada skema tabel (*tight coupling*) dan melangkahi Penghubung Layanan Pemerintah serta standar tata kelola pertukaran API SPBE.
- **Opsi C:** Transfer file SFTP tanpa katalog layanan terstandar tidak menyediakan interoperabilitas API real-time terkelola di atas Jaringan Intra Pemerintah.
- **Opsi E:** Aplikasi Umum hanya ditetapkan untuk layanan lintas banyak instansi oleh pembina terkait melalui evaluasi nasional, bukan ditetapkan sepihak dari aplikasi sektoral satu instansi.

**Poin Kunci Ujian:** Prinsip arsitektur Aplikasi Khusus SPBE: **pakai ulang Aplikasi Umum**, bangun hanya fungsi spesifik, dan hubungkan pertukaran data melalui **Penghubung Layanan + Jaringan Intra Pemerintah**.',
        'source_ref' => 'Perpres No. 95 Tahun 2018 & Perpres No. 132 Tahun 2022 (Arsitektur SPBE Nasional)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Saat melakukan audit aksesibilitas WCAG 2.1 Level AA pada portal diseminasi data tabel statistik, penguji menemukan tiga temuan antarmuka berikut: (1) Teks sel tabel berukuran 14px normal memakai warna abu-abu #777777 di atas latar putih #FFFFFF dengan rasio kontras terukur 4,48 banding 1; (2) Garis batas (border) kotak input filter dan ikon panah tombol aksi memiliki rasio kontras 2,6 banding 1 terhadap latar; (3) Judul bagian berukuran 24px (18pt) reguler memiliki rasio kontras 3,2 banding 1. Manakah penilaian kepatuhan WCAG 2.1 Level AA yang tepat?',
        'options' => [
            'A' => 'Ketiga temuan dinyatakan lulus standar Level AA karena seluruh angka rasio kontras melampaui batas minimum umum dua setengah banding satu',
            'B' => 'Hanya temuan (2) yang gagal standar AA, sedangkan temuan (1) lulus karena 4,48 banding 1 otomatis dibulatkan ke atas menjadi 4,5 banding 1',
            'C' => 'Temuan (1) dan (2) gagal standar AA (teks normal >= 4,5:1 dan UI non-teks >= 3,0:1), sedangkan temuan (3) lulus karena teks besar >= 3,0:1',
            'D' => 'Hanya temuan (3) yang gagal standar AA karena teks berukuran besar 24px wajib memiliki rasio kontras minimal tujuh banding satu pada Level AA',
            'E' => 'Temuan (1) lulus sebagai teks di atas 12px, temuan (2) dikecualikan karena WCAG 2.1 tidak mengatur border input, dan temuan (3) gagal di bawah 4,5:1',
        ],
        'correct_answer' => 'C',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi C):**
Berdasarkan kriteria sukses **WCAG 2.1 Level AA**:
1. **SC 1.4.3 Contrast (Minimum) — Teks Normal (`< 18pt / 24px` reguler atau `< 14pt / ~18,67px` bold):** mensyaratkan rasio kontras minimal **4,5:1**. Nilai `4,48:1` pada teks `14px` **tidak dibulatkan** ke `4,5:1` dalam audit WCAG sehingga temuan (1) **gagal**.
2. **SC 1.4.11 Non-text Contrast (baru di WCAG 2.1):** komponen antarmuka pengguna (*border* input aktif, ikon bermakna, grafik) wajib minimal **3,0:1**. Nilai `2,6:1` pada temuan (2) **gagal**.
3. **SC 1.4.3 — Teks Besar (`>= 18pt / 24px` reguler atau `>= 14pt` bold):** mensyaratkan minimal **3,0:1**. Nilai `3,2:1` pada temuan (3) **lulus**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Tidak ada batas umum `2,5:1` dalam WCAG 2.1 Level AA; baik `4,48:1` maupun `2,6:1` berada di bawah ambang batas masing-masing.
- **Opsi B:** Standar resmi W3C WCAG secara eksplisit menegaskan bahwa rasio kontras tidak boleh dibulatkan ke atas (`4.48:1` gagal mencapai `4.5:1`).
- **Opsi D:** Ambang `7,0:1` berlaku untuk teks normal pada **Level AAA** (SC 1.4.6), bukan untuk teks besar pada Level AA; teks besar justru mendapat kelonggaran `3,0:1` di Level AA.
- **Opsi E:** Salah satu pembaruan penting WCAG 2.1 dibanding WCAG 2.0 justru penambahan **SC 1.4.11 Non-text Contrast (3:1)** bagi batas kontrol input dan ikon grafis.

**Poin Kunci Ujian:** WCAG 2.1 Level AA: **Teks normal >= 4,5:1** (tanpa pembulatan); **Teks besar (>= 24px atau 18,67px bold) >= 3,0:1**; **Komponen UI & grafis non-teks >= 3,0:1**. ',
        'source_ref' => 'W3C WCAG 2.1 Specification (SC 1.4.3 & SC 1.4.11)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Pada halaman WebGIS statistik interaktif, penguji menemukan tiga hambatan aksesibilitas bagi pengguna tunanetra dan pengguna keyboard murni: (1) Tombol Terapkan Filter dibuat memakai elemen div dengan onclick dan tabindex=0 tanpa dukungan tombol Space/Enter; (2) Saat jendela dialog modal terbuka, fokus keyboard berputar terkunci tanpa bisa ditutup maupun keluar dengan tombol Escape atau Tab (keyboard trap); (3) Pembaruan jumlah desa hasil filter AJAX di layar tidak terdengar oleh screen reader. Perbaikan manakah yang paling tepat?',
        'options' => [
            'A' => 'Ganti div menjadi button natif (Aturan Pertama ARIA), tangani Escape plus pemulihan fokus keluar modal, dan pasang aria-live polite di status hasil',
            'B' => 'Pertahankan div dengan role button dan tabindex=0 tanpa handler Spasi/Enter, pindahkan fokus ke body saat modal ditutup, lalu pakai aria-live assertive',
            'C' => 'Gunakan elemen anchor tanpa atribut href untuk filter agar terbaca screen reader, kunci tabindex positif global di modal, dan pasang aria-hidden di status',
            'D' => 'Pasang button natif untuk tombol filter, tahan fokus modal lewat focus trap tanpa handler Escape/tombol tutup, dan pakai atribut title untuk info hasil',
            'E' => 'Tambahkan role presentation di elemen div filter agar skrip onclick terbaca keyboard, pindahkan fokus ke tag h1 di modal, dan setel aria-live bernilai off',
        ],
        'correct_answer' => 'A',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi A):**
Ketiga perbaikan tersebut tepat menjawab **WCAG 2.1 AA** dan praktik **WAI-ARIA**:
1. **Aturan Pertama ARIA (*First Rule of ARIA Use*):** Jangan gunakan ARIA jika elemen HTML semantik natif sudah tersedia. Mengganti `<div onclick>` ke `<button>` natif otomatis memberi semantik peran tombol, fokus Tab, serta aktivasi `Enter` dan `Space`.
2. **SC 2.1.2 No Keyboard Trap:** Pengguna keyboard harus selalu dapat keluar dari komponen (mis. menutup modal dengan tombol `Escape` atau tombol tutup yang dapat difokuskan via `Tab`, serta mengembalikan fokus ke tombol pemicu asal).
3. **SC 4.1.3 Status Messages:** Menambahkan `aria-live="polite"` pada area ringkasan status membuat *screen reader* mengumumkan jumlah hasil filter terbaru secara otomatis setelah selesai berbicara tanpa mencuri posisi fokus pengguna.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Memberi `role="button"` pada `<div>` tidak otomatis mengaktifkan tombol `Enter`/`Space` (harus memakai `<button>` natif), memindah fokus ke `<body>` menghilangkan posisi konteks pengguna saat menutup modal, dan `aria-live="assertive"` memotong pembacaan aktif secara agresif.
- **Opsi C:** Elemen `<a>` tanpa `href` tidak termasuk elemen interaktif yang bisa difokuskan via keyboard, `tabindex` positif mengacaukan urutan fokus DOM, dan `aria-hidden` justru membungkam pengumuman pembaruan hasil filter bagi *screen reader*.
- **Opsi D:** Mengunci fokus modal tanpa mekanisme keluar `Escape` atau tombol tutup keyboard-accessible justru mempertahankan *keyboard trap*, dan atribut `title` tidak dibacakan otomatis sebagai pembaruan status dinamis AJAX.
- **Opsi E:** `role="presentation"` justru menghapus semantik elemen dari pohon aksesibilitas, menggeser fokus ke `<h1>` di dalam modal tanpa mekanisme keluar tetap memicu jebakan keyboard, dan `aria-live="off"` menonaktifkan pengumuman dinamis.

**Poin Kunci Ujian:** Terapkan **Aturan Pertama ARIA** (utamakan HTML natif seperti `<button>`), hindari **Keyboard Trap** (`Escape` + manajemen fokus), dan pakai `aria-live="polite"` untuk pesan status dinamis.',
        'source_ref' => 'W3C WAI-ARIA Authoring Practices & WCAG 2.1 (SC 2.1.2, 4.1.3)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Sebuah pemerintah provinsi bersama BPS daerah membangun katalog WebGIS indikator kemiskinan dan sebaran sekolah hingga level desa untuk dipublikasikan pada Portal Satu Data Indonesia sesuai Peraturan Presiden Nomor 39 Tahun 2019. Agar data geospasial dan data statistik dalam katalog tersebut memenuhi seluruh prinsip Satu Data Indonesia dan pembagian kewenangannya sah menurut regulasi, tata kelola kolaborasi manakah yang paling akurat?',
        'options' => [
            'A' => 'BPS bertindak sebagai Pembina Data Geospasial nasional penetap proyeksi peta batas desa, sedangkan BIG menetapkan Standar Data Statistik indikator sosial',
            'B' => 'Produsen Data memeriksa mandiri kelengkapan Metadata lalu menayangkan langsung ke Portal Satu Data, sementara Forum Satu Data menghasilkan data survei',
            'C' => 'Standar Data Geospasial ditetapkan Dinas Kominfo daerah selaku Walidata lokal, dan Kode Referensi desa boleh berbeda asal disertai kamus padanan tahunan',
            'D' => 'Walidata mengumpulkan data survei lapangan primer menggantikan Produsen Data, sedangkan BPS dan BIG menyetujui pengadaan infrastruktur server portal daerah',
            'E' => 'Standar Statistik mengacu BPS dan Geospasial mengacu BIG, dilengkapi Metadata diperiksa Walidata, memakai Kode Referensi baku, dan tayang via API terbuka',
        ],
        'correct_answer' => 'E',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi E):**
Mengacu pada **Perpres No. 39 Tahun 2019 tentang Satu Data Indonesia**:
1. **Pembina Data Pusat:** **BPS** membina Data Statistik (menetapkan Standar Data & Metadata Statistik), sedangkan **BIG (Badan Informasi Geospasial)** membina Data Geospasial (menetapkan Standar Data & Metadata Geospasial serta Informasi Geospasial Dasar).
2. **Empat Prinsip Satu Data:** Data wajib memenuhi (a) **Standar Data**, (b) memiliki **Metadata** baku, (c) memenuhi kaidah **Interoperabilitas** (terbaca mesin via API/layanan terbuka seperti OGC WMS/WFS/GeoJSON), dan (d) menggunakan **Kode Referensi dan/atau Data Induk** yang disepakati (mis. kode wilayah administrasi baku).
3. **Alur Peran:** Produsen Data menghasilkan data sesuai standar → **Walidata** (mis. Dinas Kominfo daerah / unit walidata K/L) memeriksa kesesuaian prinsip Satu Data dan menyebarluaskannya ke **Portal Satu Data Indonesia**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menukar terbalik peran **BPS** (Pembina Data Statistik) dan **BIG** (Pembina Data Geospasial).
- **Opsi B:** Pemeriksaan kepatuhan standar dan metadata sebelum penayangan merupakan kewenangan **Walidata**, bukan swa-verifikasi Produsen Data tanpa kontrol; dan Forum Satu Data adalah wadah koordinasi kebijakan/daftar data, bukan pengumpul data survei.
- **Opsi C:** Standar Data Geospasial ditetapkan secara nasional oleh **BIG** selaku Pembina Data (bukan oleh Walidata daerah), dan prinsip Kode Referensi menuntut satu kode wilayah baku bersama, bukan kode berbeda per instansi.
- **Opsi D:** Pengumpulan data primer merupakan tugas **Produsen Data**, bukan Walidata; sementara BPS dan BIG menetapkan standar/pembinaan substansi data, bukan persetujuan teknis pengadaan server instansi daerah.

**Poin Kunci Ujian:** Ingat 4 Prinsip SDI (**Standar Data, Metadata, Interoperabilitas, Kode Referensi/Data Induk**) serta peran **BPS = Pembina Statistik**, **BIG = Pembina Geospasial**, **Walidata = pemeriksa & penyebarluas**.',
        'source_ref' => 'Perpres No. 39 Tahun 2019 tentang Satu Data Indonesia',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Saat memadukan peta batas administrasi desa hasil digitasi lama dari instansi daerah dengan data hasil pendataan statistik BPS pada aplikasi WebGIS, sistem mendeteksi banyak poligon desa saling tumpang tindih (overlap), terdapat celah sempit tak bertuan (gap/sliver) di perbatasan, dan penamaan desa di dua dokumen berbeda ejaan akibat pemekaran wilayah tanpa kode induk. Langkah perbaikan terpadu berbasis topologi SIG dan prinsip Satu Data yang paling tepat adalah...',
        'options' => [
            'A' => 'Jalankan penyederhanaan geometri Douglas-Peucker bertoleransi besar di peta web, lalu gabungkan data memakai pencocokan string nama desa fuzzy',
            'B' => 'Gunakan operasi geoprocessing Union untuk menumpuk kedua versi peta dalam satu layer gabungan, lalu terbitkan nomor urut lokal per kabupaten',
            'C' => 'Tegakkan aturan planar bebas tumpang tindih dan celah pada geometri, pakai kode wilayah baku nasional, dan rekam jejak pemekaran pada silsilah',
            'D' => 'Proyeksikan ke EPSG:3857 lalu simpan batas desa sebagai ubin raster WMTS prarender statis agar celah dan tumpang tindih tidak terbaca klien',
            'E' => 'Terapkan aturan Must Be Covered By Feature Class saja sambil menyamakan nama desa kapital tanpa kode induk, lalu hapus peta tahun sebelumnya',
        ],
        'correct_answer' => 'C',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi C):**
Dalam pemodelan batas administratif pada SIG statistik:
1. **Integritas Topologi Spasial:** Batas wilayah administratif pada level yang sama harus berupa partisi bidang yang saling rapat (*planar partition*), sehingga wajib lolos aturan topologi **`Must Not Overlap`** (tidak boleh satu area diklaim dua desa, yang akan menggandakan hitungan penduduk/fasilitas saat *spatial join*) dan **`Must Not Have Gaps`** (tidak boleh ada celah *sliver* tak berwilayah).
2. **Kode Referensi & Metadata (Perpres 39/2019):** Penyeragaman memakai **Kode Referensi Wilayah** resmi (kode wilayah Kemendagri/BPS) mencegah ketidaksinkronan ejaan nama desa, sedangkan riwayat pemekaran wilayah dicatat dalam **Metadata Geospasial** (elemen *lineage*/silsilah dan periode berlaku peta).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Penyederhanaan (*simplification*) Douglas-Peucker yang tidak menjaga batas bersama justru memperparah munculnya celah dan tumpang tindih antar-poligon bertetangga, dan pencocokan string *fuzzy* gagal membedakan nama desa kembar antar-kecamatan.
- **Opsi B:** Operasi `Union` mempertahankan irisan tumpang tindih sebagai pecahan poligon baru yang berpotensi menggandakan agregasi penduduk, dan penomoran lokal melanggar prinsip Kode Referensi nasional.
- **Opsi D:** Mengubah peta cacat ke ubin raster `WMTS` pada `EPSG:3857` hanya menutupi cacat geometri secara visual sambil merusak integritas analitik vektor dan silsilah metadata.
- **Opsi E:** Aturan `Must Be Covered By Feature Class` hanya mengecek cakupan terhadap layer induk (bukan mencegah *overlap/gap* antar-desa sesaudara), nama kapital tidak mengatasi perbedaan ejaan, dan penghapusan arsip historis merusak ketertelusuran sensus.

**Poin Kunci Ujian:** Pembersihan poligon batas wilayah wajib menegakkan aturan topologi **Must Not Overlap** & **Must Not Have Gaps**, ditambah **Kode Referensi baku** dan **Metadata lineage**.',
        'source_ref' => 'Modul Pengolahan Data Spasial BPS & Perpres 39/2019 (Satu Data Indonesia)',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Dalam evaluasi mutu produk perangkat lunak berdasarkan standar ISO/IEC 25010 untuk karakteristik Reliability, tim menguji dua skenario berbeda pada portal pendataan nasional: (1) Ketika satu dari tiga node layanan validasi mengalami kegagalan memori mendadak di tengah beban puncak, sistem secara otomatis mengarahkan lalu lintas ke node sehat sehingga layanan tetap berjalan normal tanpa error ke petugas lapangan; (2) Ketika pusat data mengalami padam total, sistem berhasil memulihkan seluruh transaksi yang sempat tertunda dari log transaksi dan kembali beroperasi penuh dalam waktu kurang dari sepuluh menit. Kedua skenario tersebut berturut-turut menguji sub-karakteristik...',
        'options' => [
            'A' => 'Maturity untuk skenario pertama dan Interoperability untuk skenario kedua',
            'B' => 'Availability untuk skenario pertama dan Adaptability untuk skenario kedua',
            'C' => 'Modularity untuk skenario pertama dan Analysability untuk skenario kedua',
            'D' => 'Fault Tolerance untuk skenario pertama dan Recoverability untuk skenario kedua',
            'E' => 'Recoverability untuk skenario pertama dan Replaceability untuk skenario kedua',
        ],
        'correct_answer' => 'D',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi D):**
Empat sub-karakteristik **Reliability** dalam standar **ISO/IEC 25010** memiliki batas makna yang tegas:
1. **Fault Tolerance (Toleransi Kesalahan):** Kemampuan sistem untuk **tetap beroperasi** sesuai spesifikasi meskipun terjadi kegagalan (*fault*) pada sebagian komponen perangkat keras atau perangkat lunak (ditunjukkan pada skenario 1 saat node gagal namun layanan tetap berjalan tanpa gangguan bagi pengguna).
2. **Recoverability (Kemudahan Pemulihan):** Kemampuan sistem setelah terjadinya interupsi atau kegagalan besar untuk **memulihkan data yang terdampak** dan mengembalikan keadaan operasi ke tingkat yang diinginkan dalam batas RTO/RPO (skenario 2).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Maturity* mengukur tingkat keandalan bebas cacat dalam operasi normal harian (bukan reaksi saat ada kegagalan komponen), dan *Interoperability* merupakan sub-karakteristik *Compatibility*.
- **Opsi B:** *Availability* adalah rasio kesiapan akses ketika dibutuhkan, sedangkan *Adaptability* termasuk karakteristik *Portability* (bukan *Reliability*).
- **Opsi C:** *Modularity* dan *Analysability* merupakan sub-karakteristik dari **Maintainability**, bukan *Reliability*.
- **Opsi E:** Menukar makna *Recoverability* dan *Fault Tolerance*, serta *Replaceability* adalah sub-karakteristik *Portability*.

**Poin Kunci Ujian:** Tetap bertahan beroperasi saat komponen rusak = **Fault Tolerance**; bangkit kembali memulihkan data dan operasi setelah sistem tumbang = **Recoverability** (keduanya di bawah **Reliability**).',
        'source_ref' => 'ISO/IEC 25010:2011 Systems and Software Quality Requirements and Evaluation (SQuaRE)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Sebuah aplikasi sistem informasi lama disusun dalam fungsi-fungsi raksasa sepanjang dua ribu baris yang mencampur logika tampilan, validasi, dan kueri SQL. Akibatnya: (1) saat terjadi salah hitung indikator statistik, tim pemelihara butuh empat hari hanya untuk melacak baris dan akar penyebab kesalahan; (2) setiap kali tim mengubah satu aturan rumus pada modul pajak, fitur ekspor laporan sensus lain yang tidak berkaitan ikut rusak akibat ketergantungan tersembunyi. Dalam model kualitas ISO/IEC 25010, dua sub-karakteristik Maintainability yang paling bermasalah pada kasus (1) dan (2) berturut-turut adalah...',
        'options' => [
            'A' => 'Analysability (sulit melacak akar cacat) untuk kasus pertama dan Modifiability/Modularity (ubah kode memicu regresi) untuk kasus kedua',
            'B' => 'Time Behaviour (kecepatan eksekusi respons sistem) untuk kasus pertama serta Resource Utilization (konsumsi memori server) untuk kasus kedua',
            'C' => 'Installability (kemudahan pemasangan paket sistem) untuk kasus pertama serta Co-existence (berbagi lingkungan aplikasi) untuk kasus kedua',
            'D' => 'Non-repudiation (pembuktian identitas pengirim) untuk kasus pertama serta Confidentiality (perlindungan rahasia akses) untuk kasus kedua',
            'E' => 'Learnability (kemudahan dipelajari pengguna baru) untuk kasus pertama serta Operability (kemudahan kontrol antarmuka) untuk kasus kedua',
        ],
        'correct_answer' => 'A',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi A):**
Dalam **ISO/IEC 25010**, karakteristik **Maintainability** memiliki lima sub-karakteristik (`Modularity, Reusability, Analysability, Modifiability, Testability`):
1. **Analysability:** Kemudahan menilai dampak rencana perubahan, mendiagnosis kekurangan atau akar penyebab kegagalan, dan mengidentifikasi bagian kode yang perlu diperbaiki (sangat rendah pada kasus 1 karena butuh 4 hari hanya untuk melacak sumber kesalahan).
2. **Modifiability & Modularity:** *Modularity* adalah pemisahan komponen diskrit sehingga perubahan pada satu komponen berdampak minimal terhadap komponen lain, dan *Modifiability* adalah kemudahan memodifikasi sistem tanpa menimbulkan cacat baru (*regression*) pada fitur yang sudah berjalan baik (gagal pada kasus 2).

**Mengapa Opsi Lain Salah:**
- **Opsi B:** *Time Behaviour* dan *Resource Utilization* merupakan sub-karakteristik dari **Performance Efficiency** (kinerja runtime), bukan keterpeliharaan kode (*Maintainability*).
- **Opsi C:** *Installability* termasuk dalam **Portability**, sedangkan *Co-existence* termasuk dalam **Compatibility**.
- **Opsi D:** *Non-repudiation* dan *Confidentiality* merupakan sub-karakteristik dari **Security**.
- **Opsi E:** *Learnability* dan *Operability* adalah sub-karakteristik dari **Usability** bagi pengguna akhir aplikasi, bukan bagi tim pemelihara perangkat lunak.

**Poin Kunci Ujian:** **Maintainability** ISO/IEC 25010: melacak akar bug = **Analysability**; ubah modul tanpa merusak modul lain = **Modularity & Modifiability**. ',
        'source_ref' => 'ISO/IEC 25010:2011 (Maintainability Sub-characteristics)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Tim infrastruktur memindahkan aplikasi pengolahan data survei yang dikemas dalam kontainer Docker dari peladen lokal bersistem operasi CentOS menuju lingkungan cloud publik berbasis Ubuntu serta Managed PostgreSQL tanpa menulis ulang kode inti aplikasi. Selain itu, kontainer aplikasi tersebut berhasil dijalankan berdampingan bersama layanan aplikasi kepegawaian lain pada satu klaster Kubernetes yang sama tanpa konflik port jaringan maupun gangguan sumber daya. Dua karakteristik utama beserta sub-karakteristik ISO/IEC 25010 yang paling tepat menggambarkan keberhasilan tersebut berturut-turut adalah...',
        'options' => [
            'A' => 'Functional Suitability (Functional Completeness) untuk migrasi lintas lingkungan dan Security (Integrity) untuk berjalan berdampingan di klaster bersama',
            'B' => 'Portability (Adaptability dan Installability) untuk migrasi lintas OS serta Compatibility (Co-existence) untuk operasi berdampingan di klaster yang sama',
            'C' => 'Usability (Accessibility) untuk migrasi ke cloud publik serta Reliability (Maturity) untuk berbagi port jaringan pada klaster Kubernetes bersama',
            'D' => 'Maintainability (Reusability) untuk memindahkan kontainer antar peladen serta Performance Efficiency (Capacity) untuk kelancaran pertukaran data antar aplikasi',
            'E' => 'Compatibility (Interoperability) untuk mengganti basis data lokal ke cloud serta Portability (Testability) untuk berbagi memori klaster dengan aplikasi lain',
        ],
        'correct_answer' => 'B',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi B):**
1. **Migrasi lingkungan OS & cloud tanpa ubah kode inti:** Merupakan wujud karakteristik **Portability**, khususnya sub-karakteristik **Adaptability** (kemampuan beradaptasi ke lingkungan perangkat keras/perangkat lunak berbeda seperti CentOS → Ubuntu Cloud) dan **Installability** (kemudahan instalasi/pelepasan pada lingkungan target melalui kontainerisasi).
2. **Berjalan bersama aplikasi lain di satu klaster tanpa saling mengganggu:** Merupakan definisi persis sub-karakteristik **Co-existence** di bawah karakteristik **Compatibility** (berbeda dengan *Interoperability* yang menyoroti pertukaran informasi antar sistem).

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Functional Completeness* mengukur kelengkapan fitur bisnis sesuai spesifikasi, dan *Integrity* mengukur pencegahan modifikasi data tak sah.
- **Opsi C:** *Accessibility* berfokus pada inklusivitas disabilitas pengguna, dan *Maturity* membahas kestabilan bebas galat sistem dalam operasi normal.
- **Opsi D:** *Reusability* adalah pemakaian ulang komponen kode/aset di sistem lain (Maintainability), dan *Capacity* mengukur batas beban maksimum layanan.
- **Opsi E:** *Interoperability* menguji pertukaran data bermakna antar sistem (bukan sekadar berbagi host tanpa konflik), dan *Testability* merupakan sub-karakteristik *Maintainability*, bukan *Portability*.

**Poin Kunci Ujian:** Pindah lingkungan OS/cloud = **Portability (Adaptability/Installability)**; berbagi klaster/host tanpa saling tabrakan = **Compatibility (Co-existence)**.',
        'source_ref' => 'ISO/IEC 25010:2011 (Portability & Compatibility)',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Sebuah unit TI instansi beranggotakan hanya 5 pengembang diminta membangun sistem administrasi kepegawaian dan pelaporan kinerja baru untuk melayani sepuluh ribu pegawai dengan batas domain bisnis yang masih sering berubah. Seorang konsultan menyarankan langsung memecah sistem menjadi 14 layanan mikro (microservices) terpisah sejak hari pertama lengkap dengan broker pesan terdistribusi, service mesh, dan 14 basis data terpisah. Evaluasi arsitektural manakah yang paling kritis dan tepat untuk proyek ini?',
        'options' => [
            'A' => 'Pecah menjadi 14 layanan mikro sejak hari pertama agar tim lima orang memperoleh isolasi deploy penuh tanpa menanggung beban observabilitas lintas node',
            'B' => 'Terapkan arsitektur 14 layanan mikro dengan satu basis data bersama (shared database) agar transaksi ACID tetap berjalan instan tanpa pola kompensasi',
            'C' => 'Memaksa 14 layanan mikro pada tim kecil berisiko menjadi distributed monolith berbeban operasional tinggi; mulai dengan Monolit Modular lalu pecah bertahap',
            'D' => 'Bangun Monolit Modular dengan mengizinkan setiap modul menjalankan kueri JOIN langsung lintas tabel internal modul lain agar tidak perlu kontrak antar modul',
            'E' => 'Gunakan 14 layanan mikro berantai HTTP sinkron pada tiap transaksi bisnis agar konsistensi data lintas database terjamin layaknya satu transaksi ACID lokal',
        ],
        'correct_answer' => 'C',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi C):**
Berdasarkan prinsip *MonolithFirst* (Martin Fowler) dan *Fundamentals of Software Architecture*:
- **Risiko *Premature Microservices*:** Untuk tim kecil (5 orang) dan batas domain (*bounded context*) yang masih berubah-ubah, memecah menjadi 14 microservice sejak awal menimbulkan beban operasional besar (14 CI/CD pipeline, observability terdistribusi, service mesh), *network latency*, serta transaksi terdistribusi rumit. Bila batas domain salah potong di awal, yang terbentuk adalah ***distributed monolith*** (sistem yang terikat erat seperti monolit tetapi menanggung seluruh biaya dan kegagalan jaringan terdistribusi).
- **Monolit Modular (*Modular Monolith*):** Membagi kode dalam satu unit deployment menjadi modul-modul terisolasi berbatas antarmuka jelas (tanpa saling menembus tabel internal modul lain) memberi kecepatan iterasi tinggi, transaksi ACID tunggal, dan memudahkan pemisahan layanan secara selektif kelak saat kebutuhan skala organisasi atau beban spesifik muncul.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Layanan mikro justru memperbesar tuntutan observabilitas terdistribusi (*distributed tracing*, agregasi log, metrik antar-layanan) dan kompleksitas operasional di luar kapasitas efektif tim lima orang.
- **Opsi B:** Pola *shared database* di antara 14 layanan mikro merupakan anti-pattern klasik yang merusak otonomi layanan, memicu konflik skema bersama, dan tetap membentuk *distributed monolith*.
- **Opsi D:** Mengizinkan kueri JOIN langsung menembus tabel internal modul lain menghancurkan enkapsulasi batas modul (*bounded context*), sehingga menyulitkan pemisahan layanan di kemudian hari.
- **Opsi E:** Rantai panggilan HTTP sinkron lintas banyak microservice tidak memberikan jaminan atomisitas ACID tunggal; kegagalan di tengah rantai justru memperbesar risiko ketidakkonsistenan parsial dan *cascading failure*.

**Poin Kunci Ujian:** Untuk tim kecil dan domain belum matang, hindari *premature microservices* (*distributed monolith*); mulai dengan **Monolit Modular** lalu pecah hanya pada modul yang terbukti butuh skalabilitas atau otonomi terpisah.',
        'source_ref' => 'Building Microservices (Sam Newman) & MonolithFirst (Martin Fowler)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Pada ekosistem layanan mikro portal statistik, layanan GeospatialQueryService tiba-tiba mengalami kemacetan kueri spasial berat hingga waktu responsnya melonjak menjadi 30 detik. Dampaknya, seluruh thread pekerja pada API Gateway dan LayananDasbor habis tersumbat menunggu respons dari layanan spasial tersebut, mengakibatkan halaman autentikasi dan unduhan berita yang tidak membutuhkan peta ikut lumpuh total (cascading failure). Pola ketahanan (resilience pattern) apakah yang paling tepat diterapkan pada titik pemanggil serta perbedaannya dengan Rate Limiting?',
        'options' => [
            'A' => 'Terapkan Sticky Session di Load Balancer untuk menjaga sesi peta di satu node, sedangkan Rate Limiting memutus cepat panggilan ke hilir saat macet',
            'B' => 'Terapkan Retry otomatis tiga kali berturut-turut tanpa jeda backoff di API Gateway, sedangkan Rate Limiting memperpanjang timeout soket jadi 60 detik',
            'C' => 'Terapkan Write-Behind Cache di API Gateway untuk menunda pembacaan kueri spasial, sedangkan Rate Limiting mengatur penemuan alamat layanan dinamis',
            'D' => 'Terapkan Dead Letter Queue pada layanan login dan berita agar menunggu selesainya kueri peta, sedangkan Rate Limiting menyeimbangkan beban CPU replika',
            'E' => 'Circuit Breaker (Closed, Open, Half-Open) dengan timeout dan fallback agar fail-fast, sedangkan Rate Limiting (mis. Token Bucket) membatasi laju request',
        ],
        'correct_answer' => 'E',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi E):**
1. **Circuit Breaker Pattern:** Melindungi pemanggil (*caller*) dan mencegah **cascading failure** ketika layanan hilir (*downstream*) melambat/tumbang. Bila jumlah kegagalan atau *timeout* melewati ambang batas (*state Closed → Open*), pemutus sirkuit langsung membalas cepat (*fail-fast* atau menyajikan *fallback cache* peta ringkas) tanpa menahan *thread* pekerja. Setelah jeda waktu (*cooldown*), sirkuit masuk ke status *Half-Open* untuk menguji sebagian permintaan sebelum kembali ke *Closed*.
2. **Rate Limiting (mis. algoritma *Token Bucket* / *Sliding Window*):** Bekerja di gerbang API untuk membatasi laju maksimum request per klien/IP per detik (`429 Too Many Requests`) agar layanan tidak kebanjiran trafik dari hulu.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** *Sticky Session* hanya mengikat klien ke satu node (bahkan memperburuk penumpukan bila node tersebut macet), dan pemutusan cepat saat hilir gagal adalah tugas **Circuit Breaker**, bukan *Rate Limiting*.
- **Opsi B:** Melakukan *retry* cepat tanpa *exponential backoff + jitter* terhadap layanan yang sedang macet menciptakan *retry storm* yang memperparah kelumpuhan, sementara memperpanjang *timeout* ke 60 detik justru menguras *thread pool* lebih lama.
- **Opsi C:** *Write-Behind* adalah strategi penulisan asinkron ke basis data (bukan solusi kueri baca spasial lambat), dan penemuan alamat dinamis merupakan peran *Service Discovery*, bukan *Rate Limiting*.
- **Opsi D:** *Dead Letter Queue* menampung pesan antrean yang gagal diproses (bukan menahan login/berita), dan penyeimbangan beban CPU antar replika adalah tugas *Load Balancer*, bukan *Rate Limiting*.

**Poin Kunci Ujian:** **Circuit Breaker** (`Closed/Open/Half-Open`) mencegah *cascading failure* dengan *fail-fast* saat hilir macet; **Rate Limiting** membatasi laju request masuk untuk melindungi kapasitas layanan.',
        'source_ref' => 'Release It! (Michael Nygard) & Microservices Patterns (Chris Richardson)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Pada arsitektur layanan mikro dengan pola Database-per-Service, proses persetujuan usulan publikasi melibatkan tiga layanan terpisah secara berurutan: LayananUsulan mengubah status menjadi Disetujui, LayananKuota memotong jatah slot terbitan, dan LayananArsip mencatat dokumen final. Suatu saat LayananKuota gagal memotong kuota setelah LayananUsulan telanjur melakukan commit ke basis datanya sendiri, sementara Two-Phase Commit (2PC) dilarang karena mengunci sumber daya terlalu lama. Mekanisme apakah yang menjaga konsistensi data lintas layanan?',
        'options' => [
            'A' => 'Saga Pattern dengan transaksi lokal tiap layanan plus compensating transaction untuk membatalkan LayananUsulan saat langkah berikut gagal serta Transactional Outbox',
            'B' => 'Terapkan Write-Through Cache terpusat di Redis sebagai koordinator transaksi ACID agar ketiga basis data mikro otomatis rollback serentak layaknya satu tabel',
            'C' => 'Gunakan kueri JOIN lintas jaringan dengan isolasi SERIALIZABLE di antara ketiga basis data layanan mikro agar seluruh langkah berjalan atomik tanpa kompensasi',
            'D' => 'Terapkan Event Sourcing murni tanpa transaksi kompensasi dengan memutar ulang event persetujuan berulang pada LayananKuota meski jatah kuota habis permanen',
            'E' => 'Andalkan protokol Best-Effort Dual-Write di mana LayananUsulan mengirim pesan ke broker sebelum commit lokal agar pesan tidak hilang bila transaksi gagal',
        ],
        'correct_answer' => 'A',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi A):**
Dalam arsitektur *Database-per-Service*, **Saga Pattern** (baik berbasis *Choreography* lewat event maupun *Orchestration* lewat koordinator terpusat) menggantikan transaksi terdistribusi 2PC yang memblokir (*blocking*). Setiap langkah adalah **transaksi lokal** di basis data masing-masing layanan. Jika langkah ke-2 (`LayananKuota`) gagal, Saga menjalankan **compensating transaction** mundur (misalnya memicu perintah `BatalkanPersetujuanUsulan` pada `LayananUsulan`) guna memulihkan konsistensi akhir (*eventual consistency*). Agar penulisan status lokal dan pengiriman pesan ke broker tidak terputus saat sistem mati mendadak (*dual-write problem*), digunakan **Transactional Outbox Pattern**.

**Mengapa Opsi Lain Salah:**
- **Opsi B:** Redis bukanlah koordinator transaksi ACID terdistribusi lintas tiga basis data relasional terpisah; *Write-Through* tidak mengoordinasikan *rollback* otomatis pada layanan independen lain.
- **Opsi C:** Kueri JOIN dan kunci `SERIALIZABLE` lintas tiga basis data terpisah pada dasarnya menghidupkan kembali penguncian global ala 2PC dan menghancurkan otonomi *Database-per-Service*.
- **Opsi D:** Memutar ulang (*retry*) kejadian bisnis yang memang gagal secara semantik (kuota habis permanen) tanpa transaksi kompensasi tetap membiarkan `LayananUsulan` dalam status `Disetujui` yang tidak konsisten.
- **Opsi E:** Mengirim pesan ke broker *sebelum* `commit` lokal menimbulkan risiko *phantom event* (*LayananKuota* dan *LayananArsip* memproses persetujuan padahal transaksi lokal `LayananUsulan` akhirnya *rollback*).

**Poin Kunci Ujian:** Transaksi lintas microservice tanpa 2PC dikelola dengan **Saga Pattern** (**transaksi lokal + transaksi kompensasi**) dan keandalan event dijaga dengan **Transactional Outbox**.',
        'source_ref' => 'Microservices Patterns (Chris Richardson) — Saga & Transactional Outbox',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Mengacu pada ketentuan butir kegiatan Jabatan Fungsional Pranata Komputer dalam PermenPANRB Nomor 32 Tahun 2020, seorang CPNS yang diangkat pada jenjang Pranata Komputer Ahli Pertama ditempatkan di bidang pengembangan aplikasi. Manakah paket tugas nyata yang secara autentik menjadi kewenangan butir kegiatan Pranata Komputer Ahli Pertama pada sub-unsur Sistem Informasi?',
        'options' => [
            'A' => 'Menetapkan kebijakan tata kelola TI nasional lintas kementerian sekaligus memimpin audit investigatif forensik siber tingkat tinggi di seluruh instansi pemerintah pusat',
            'B' => 'Melakukan perekaman data kuesioner kertas secara rutin tanpa terlibat dalam penulisan kode program, perancangan aplikasi, maupun penyusunan dokumentasi sistem informasi',
            'C' => 'Menilai kelayakan investasi proyek TI bernilai ratusan miliar rupiah serta merumuskan strategi transformasi arsitektur enterprise korporasi bagi pimpinan kementerian',
            'D' => 'Merancang serta membuat program aplikasi, mengembangkannya, menyusun dokumentasi pengembangan, menyiapkan data serta menguji coba sistem, dan menyusun petunjuk teknisnya',
            'E' => 'Melakukan pemasangan kabel UTP fisik antar lantai gedung kantor, membersihkan kipas pendingin rak server, serta mengganti cartridge printer unit kerja operasional',
        ],
        'correct_answer' => 'D',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi D):**
Dalam Lampiran **PermenPANRB No. 32 Tahun 2020 tentang Jabatan Fungsional Pranata Komputer**, sub-unsur **Sistem Informasi** pada jenjang **Ahli Pertama** (Golongan III/a–III/b) berfokus pada pelaksanaan teknis tingkat keahlian operasional pengembangan aplikasi, antara lain:
- Melakukan perancangan sistem informasi;
- Membuat program aplikasi sistem informasi (*source code*, spesifikasi program, penjelasan modul);
- Mengembangkan dan/atau meremajakan program aplikasi;
- Menyusun dokumentasi pengembangan sistem informasi;
- Menyiapkan data untuk uji coba sistem informasi dan melakukan uji coba sistem informasi;
- Menyusun petunjuk operasional program aplikasi.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Perumusan kebijakan strategis nasional serta pelaksanaan audit investigatif forensik tingkat tinggi merupakan kewenangan strategis jenjang **Ahli Madya/Utama** dan spesialis tata kelola, bukan butir dasar Ahli Pertama bidang Sistem Informasi.
- **Opsi B:** Perekaman/entri data rutin tanpa pengembangan atau analisis adalah pekerjaan operasional/keterampilan dasar, bukan kompetensi keahlian Ahli Pertama bidang Sistem Informasi.
- **Opsi C:** Penilaian kelayakan investasi proyek TI skala besar dan perumusan arsitektur enterprise korporasi jangka panjang merupakan ranah jenjang **Ahli Madya** dan **Ahli Utama** (bukan Ahli Pertama).
- **Opsi E:** Pemasangan kabel fisik jaringan atau pemeliharaan perangkat keras rutin bukanlah butir kegiatan pengembangan Sistem Informasi pada jenjang Ahli Pertama.

**Poin Kunci Ujian:** Prakom **Ahli Pertama** di sub-unsur **Sistem Informasi** memegang eksekusi siklus SDLC teknis: **merancang, membuat/mengembangkan aplikasi, mendokumentasikan, menyiapkan data uji, menguji coba, dan menyusun petunjuk operasional**.',
        'source_ref' => 'PermenPANRB No. 32 Tahun 2020 tentang Jabatan Fungsional Pranata Komputer (Lampiran I)',
        'difficulty' => 'sedang',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Pada proyek penyusunan peta kerja sensus dan media diseminasi interaktif di BPS, unit kerja memiliki personel Pranata Komputer kategori Keterampilan (Terampil) dan kategori Keahlian jenjang Ahli Pertama. Berdasarkan rincian butir kegiatan unsur Sistem Informasi dan Multimedia (Area TI Khusus / Spesial) dalam PermenPANRB Nomor 32 Tahun 2020, manakah kelompok pekerjaan yang paling tepat dialokasikan kepada Pranata Komputer Ahli Pertama?',
        'options' => [
            'A' => 'Membuat peta tematik sederhana, melakukan editing data spasial sederhana, serta membuat dan menyunting objek multimedia sederhana memakai template standar instansi',
            'B' => 'Menyetujui anggaran belanja infrastruktur Pusat Data Nasional di Bappenas sekaligus menetapkan standar nasional metadata geospasial menggantikan peran resmi BIG',
            'C' => 'Melakukan entri data atribut statistik dasar ke lembar sebar lalu mencetak salinan dokumen peta kerja tanpa menyusun proyeksi atau kode program multimedia kompleks',
            'D' => 'Memimpin audit tata kelola TI komprehensif tingkat kementerian sekaligus merumuskan kebijakan arsitektur sistem informasi geografis nasional jangka panjang pimpinan',
            'E' => 'Menyusun definisi sistem proyeksi spasial, membuat peta tematik dan olah spasial rinci, menyusun storyboard/flowchart, serta membuat objek/program multimedia kompleks',
        ],
        'correct_answer' => 'E',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi E):**
Lampiran **PermenPANRB No. 32 Tahun 2020** membedakan secara tegas tingkat kompleksitas pekerjaan **Area TI Khusus / Spesial** (Spasial dan Multimedia) antara kategori Keterampilan dan jenjang **Ahli Pertama**:
- **Spasial (Ahli Pertama):** Menyusun definisi sistem proyeksi untuk data spasial; membuat peta tematik rinci; melakukan pengolahan data atribut dan spasial rinci.
- **Multimedia (Ahli Pertama):** Mengoperasikan *tools* untuk membuat *storyboard*; membuat *flowchart* untuk pemrograman multimedia; melakukan editing objek multimedia kompleks; membuat objek multimedia kompleks; membuat *prototype* kompleks pada program multimedia; dan membuat program multimedia kompleks.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Tugas berlabel *"sederhana"* (peta tematik sederhana, editing data spasial sederhana, objek multimedia sederhana) dialokasikan untuk jenjang kategori **Keterampilan** (Terampil/Mahir), bukan Ahli Pertama yang menangani tingkat *rinci/kompleks*.
- **Opsi B:** Pengesahan anggaran nasional maupun penetapan norma standar geospasial nasional merupakan otoritas antar-kementerian/BIG, bukan butir kegiatan teknis fungsional Ahli Pertama.
- **Opsi C:** Entri data rutin dan pencetakan dokumen peta tanpa analisis sistem proyeksi, pengolahan spasial rinci, maupun pemrograman multimedia kompleks merupakan pekerjaan pelaksana/keterampilan dasar.
- **Opsi D:** Audit tata kelola TI komprehensif dan perumusan kebijakan strategis arsitektur tingkat tinggi merupakan wewenang jenjang **Ahli Madya/Utama**, bukan tugas teknis Area TI Khusus Ahli Pertama.

**Poin Kunci Ujian:** Pembeda kunci PermenPANRB 32/2020 di Area TI Khusus: Keterampilan mengerjakan peta/multimedia **sederhana**; **Ahli Pertama** menangani definisi **proyeksi spasial**, peta/pengolahan **rinci**, serta *storyboard/flowchart/prototype*/program multimedia **kompleks**.',
        'source_ref' => 'PermenPANRB No. 32 Tahun 2020 (Sub-unsur Area TI Khusus: Spasial & Multimedia)',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'BPS akan meluncurkan portal WebGIS publik Peta Kesejahteraan Nusantara yang menampilkan 83.000 poligon desa interaktif, foto dokumentasi lapangan beresolusi tinggi, grafik ringkasan, serta fitur perhitungan luas kawasan terpilih secara real-time di sisi server. Agar portal berkinerja cepat di ponsel, presisi secara geodetik, efisien secara multimedia, serta patuh WCAG 2.1 Level AA, kombinasi keputusan teknis lintas domain manakah yang paling tepat?',
        'options' => [
            'A' => 'Sajikan 83.000 poligon lewat satu berkas TopoJSON penuh dengan ikon JPEG progresif, hitung luas seluruh Indonesia via EPSG:3857, dan kontras teks 3,0:1',
            'B' => 'Sajikan peta lewat WMS raster statis tanpa atribut klik desa, gunakan PNG-24 tanpa srcset untuk foto drone, hitung luas di satu UTM 48S, dan div role button',
            'C' => 'Sajikan Vector Tiles (MVT/PBF) dan ikon SVG, foto AVIF/WebP ber-srcset dengan dimensi eksplisit, hitung luas geodesik PostGIS, dan tabel WCAG kontras >= 4,5:1',
            'D' => 'Muat 83.000 poligon sekaligus via WFS GeoJSON tanpa paginasi, kirim foto drone lewat SVG tersemat, hitung luas pada EPSG:4326, dan kontras non-teks 2,0:1',
            'E' => 'Terapkan GeoServer WCS untuk menyajikan batas poligon desa interaktif, pakai GIF berpalet untuk foto lapangan resolusi tinggi, dan pasang loading lazy di hero',
        ],
        'correct_answer' => 'C',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi C):**
Kombinasi pada opsi C mengintegrasikan empat praktik terbaik lintas domain secara presisi:
1. **WebGIS & Performa:** 83.000 poligon tidak layak dikirim sekaligus ke DOM browser; **Vector Tiles (`MVT/PBF`)** hanya memuat ubin sesuai area pandang (*viewport*) dan menyederhanakan geometri per *zoom level*, sedangkan **SVG** menjaga ikon peta tajam pada segala skala.
2. **SIG Geodetik:** Perhitungan luas di **PostGIS (`ST_Area(geom::geography)` geodesik pada ellipsoid WGS 84)** atau proyeksi **Equal-Area** menjaga akurasi matematis lintas 9 zona UTM Indonesia tanpa distorsi Web Mercator (`EPSG:3857`).
3. **Multimedia & Core Web Vitals:** **AVIF/WebP** + `srcset` + dimensi eksplisit menekan payload seluler sekaligus mencegah pergeseran tata letak (**CLS**).
4. **WCAG 2.1 AA:** Tabel data terstruktur mendampingi peta visual bagi pembaca layar dengan rasio kontras teks normal minimal **4,5:1**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Mengirim satu berkas TopoJSON untuk 83.000 desa masih membebani pemuatan awal klien, ikon lebih tepat vektor SVG (bukan JPEG progresif), `EPSG:3857` mendistorsi luas, dan teks normal `3,0:1` gagal mencapai ambang WCAG AA (`4,5:1`).
- **Opsi B:** WMS raster statis tanpa *GetFeatureInfo*/klaster klik tidak interaktif di level desa, PNG-24 tanpa `srcset` boros bagi foto drone seluler, satu zona UTM 48S mendistorsi Indonesia timur, dan `<div role="button">` melanggar Aturan Pertama ARIA.
- **Opsi D:** WFS GeoJSON tanpa batas fitur akan membekukan browser, foto fotografi tidak cocok dibungkus sebagai vektor SVG, `EPSG:4326` memakai satuan derajat (bukan meter persegi), dan UI non-teks wajib minimal `3,0:1`.
- **Opsi E:** *WCS* melayani data *coverage* raster kontinu (bukan poligon batas desa interaktif), GIF terbatas 256 warna untuk foto resolusi tinggi, dan memasang `loading="lazy"` pada gambar *hero above-the-fold* justru memperburuk metrik **LCP**.

**Poin Kunci Ujian:** Portal WebGIS skala nasional butuh **Vector Tiles + PostGIS Geography/Equal-Area + AVIF/WebP responsif + WCAG AA (tabel alternatif & kontras >= 4,5:1)**.',
        'source_ref' => 'QGIS / PostGIS Geography Docs, MapLibre Vector Tiles, Web.dev & W3C WCAG 2.1',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Sebuah Aplikasi Khusus SPBE menghadapi kegagalan quality dan security gate di pipeline CI/CD sebelum rilis produksi: (1) pemindai menemukan pustaka pihak ketiga memiliki celah RCE kritis dan modul pengolah filter memanggil unserialize() atas payload pengguna; (2) cakupan pengujian cabang pada modul kalkulasi indikator baru mencapai 45 persen tanpa uji regresi API otomatis; (3) kebijakan layanan menuntut rilis tanpa downtime dan kemampuan kembali instan bila muncul gangguan setelah switchover. Paket tindakan lintas domain manakah yang paling komprehensif?',
        'options' => [
            'A' => 'Ganti unserialize() ke Base64 bertanda tangan HMAC tanpa menghentikan deserialisasi objek PHP, uji cabang 45 persen manual, dan rilis via Recreate Deployment',
            'B' => 'Perbarui dependensi via SCA/patch dan ganti unserialize() ke JSON, susun tes otomatis mencakup jalur V(G) plus regresi API, serta rilis via Blue-Green Deployment',
            'C' => 'Tambal dependensi lewat SCA dan bungkus unserialize() dalam try-catch sambil mempertahankan objek PHP, uji unit tanpa jalur V(G), dan rilis via Rolling Update',
            'D' => 'Pindahkan seluruh filter pengguna ke encrypted session cookie tanpa membarui pustaka rentan RCE, jalankan uji regresi UI saja, dan rilis via Shadow Traffic',
            'E' => 'Jalankan pemindaian SAST tanpa SCA pustaka pihak ketiga, ganti unserialize() ke parser XML eksternal, uji statement 50 persen saja, dan rilis via Canary',
        ],
        'correct_answer' => 'B',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi B):**
Penanganan menyeluruh pada skenario DevSecOps Aplikasi Khusus SPBE meliputi:
1. **Keamanan (OWASP A06 & A08):** Menjalankan *Software Composition Analysis (SCA)* untuk menambal dependensi berkerentanan RCE dan menghilangkan *Insecure Deserialization* (`unserialize()`) dengan menggantinya ke pertukaran **JSON (`json_decode`)** serta validasi skema ketat.
2. **Kualitas & Pengujian (ISO/IEC 25010 & White/Black-Box):** Meningkatkan tes otomatis (*unit test* mencakup seluruh jalur bebas *Cyclomatic Complexity V(G)* hingga *branch coverage* memadai, ditambah *automated API regression test* untuk menjaga *Modifiability/Testability*).
3. **Rilis Operasional:** Menerapkan **Blue-Green Deployment** agar peralihan trafik berlangsung *zero-downtime* dengan kemampuan *instant rollback* dalam hitungan detik bila terjadi insiden pasca-switchover.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Menandatangani payload objek tetap berisiko bila kunci HMAC bocor atau ada deserialisasi internal, uji manual cabang 45% belum memadai, dan *Recreate* menimbulkan *downtime*.
- **Opsi C:** `try-catch` tidak mencegah `unserialize()` memicu metode `__wakeup()`/`__destruct()`, tidak menguji jalur bebas `V(G)` menyisakan cabang buta, dan *Rolling Update* tidak memberi *rollback* instan terisolasi seperti *Blue-Green*.
- **Opsi D:** Memindahkan filter ke *encrypted cookie* tidak menambal kerentanan RCE pada pustaka pihak ketiga, dan *Shadow Traffic* hanya menyalin lalu lintas bayangan tanpa menggeser produksi.
- **Opsi E:** *SAST* tanpa *SCA* melewatkan pustaka pihak ketiga yang rentan RCE, parser XML dengan entitas eksternal membuka celah *XXE*, dan *statement coverage* 50% lebih lemah dibanding pengujian jalur keputusan `V(G)`.

**Poin Kunci Ujian:** Pipeline DevSecOps matang memadukan **SCA/remediasi deserialisasi** + **White-Box V(G)/Regression Automation** + **Blue-Green Deployment**.',
        'source_ref' => 'OWASP DevSecOps Guideline, ISO/IEC 25010 & Continuous Delivery',
        'difficulty' => 'sulit',
    ],
    [
        'session_pack' => 'session_6',
        'stem' => 'Anda bertugas sebagai Pranata Komputer Ahli Pertama merancang sistem pengumpulan data lapangan multimedia offline-first (CAPI) yang merekam isian kuesioner, koordinat GPS titik rumah tangga, foto kondisi bangunan, dan rekaman wawancara suara dari wilayah terpencil sebelum disinkronkan ke API Gateway pusat dan diterbitkan ke Katalog Satu Data. Manakah arsitektur terpadu yang paling tepat menjamin efisiensi bandwidth, integritas data saat sinyal putus-nyambung, dan kepatuhan standar data?',
        'options' => [
            'A' => 'Simpan draf di IndexedDB lokal dan sinkronkan ke POST standar tanpa Idempotency-Key saat retry, unggah foto PNG lossless 24-bit penuh, dan nama desa teks bebas',
            'B' => 'Gunakan HTTP Cache-Control immutable untuk sinkronisasi POST berulang, rekam wawancara dalam WAV PCM 48 kHz mentah, dan koordinat EPSG:3857 tanpa metadata',
            'C' => 'Andalkan sessionStorage per tab browser untuk antrean offline, simpan video 4K Open GOP per kuesioner, dan validasi wilayah memakai kode internal aplikasi',
            'D' => 'Kirim isian kuesioner lewat permintaan GET berkala agar idempoten otomatis, kompres foto ke GIF 256 warna, dan tunda validasi Standar Data hingga akhir tahun',
            'E' => 'Simpan lokal SQLite/IndexedDB ber-UUID plus Idempotency-Key, kompres foto WebP/JPEG dan audio AAC/Opus, serta validasi Kode Referensi dan Metadata SDI',
        ],
        'correct_answer' => 'E',
        'explanation_md' => '**Analisis Jawaban Benar (Opsi E):**
Rancangan ini menyatukan secara utuh empat domain kompetensi Pranata Komputer Ahli Pertama:
1. **Sistem Informasi & Idempotensi:** Persistensi lokal terstruktur (**SQLite/IndexedDB**) menjaga draf saat *offline*; saat jaringan labil memicu pengulangan sinkronisasi (*retry*), **UUID + `Idempotency-Key`** menjamin API pusat tidak menciptakan duplikasi responden atau lampiran media.
2. **Multimedia Efisien:** Konversi lokal sebelum unggah ke **WebP/JPEG** resolusi wajar dan audio **AAC/Opus** memangkas ukuran hingga >85% dibanding WAV/PNG mentah agar unggahan berhasil di jaringan seluler lambat.
3. **SIG & Satu Data Indonesia (Perpres 39/2019):** Penandaan koordinat geografis **WGS 84** disertai validasi **Kode Referensi wilayah baku** serta **Metadata** saat *ingestion* memastikan data siap masuk ke ekosistem **Satu Data Indonesia**.

**Mengapa Opsi Lain Salah:**
- **Opsi A:** Mengulang `POST` tanpa `Idempotency-Key` menciptakan duplikasi entri saat jaringan terputus di tengah respons, foto PNG lossless penuh memakan kuota seluler besar, dan teks nama desa bebas tanpa Kode Referensi memicu gagal *join* Satu Data.
- **Opsi B:** `Cache-Control: immutable` berlaku untuk aset GET statis (bukan proteksi duplikasi `POST`), audio WAV PCM 48 kHz mentah berukuran puluhan MB per menit, dan koordinat web harus memakai WGS 84 ber-metadata baku.
- **Opsi C:** `sessionStorage` hilang begitu tab ditutup (tidak persisten untuk kerja lapangan *offline*), video 4K menyedot bandwidth daerah terpencil, dan kode internal non-baku melanggar prinsip **Kode Referensi Satu Data**.
- **Opsi D:** Memakai `GET` untuk mengirim data kuesioner ber-media melanggar semantik HTTP (*Safe method*) dan batas panjang URL, GIF terbatas 256 warna, serta penundaan validasi Standar Data melanggar tata kelola Perpres 39/2019.

**Poin Kunci Ujian:** Arsitektur CAPI tangguh = **SQLite/IndexedDB + UUID/Idempotency-Key** + **Kompresi WebP/Opus** + **Validasi WGS 84, Kode Referensi & Metadata Satu Data (Perpres 39/2019)**.',
        'source_ref' => 'Perpres 39/2019, Modul Area TI Khusus BPS & Arsitektur Offline-First / HTTP Idempotency',
        'difficulty' => 'sulit',
    ],
];
