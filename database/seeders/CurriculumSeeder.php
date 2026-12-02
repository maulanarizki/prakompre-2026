<?php

namespace Database\Seeders;

use App\Models\Resource;
use App\Models\Subtopic;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $topicsData = [
            [
                'code' => 'PRAKOM-01',
                'slug' => 'it-enterprise',
                'category' => 'inti',
                'title' => '1. IT Enterprise',
                'short_label' => 'IT Enterprise',
                'priority_weight' => 17,
                'focus_phase' => 'skb_cat',
                'sort_order' => 1,
                'summary_md' => <<<'MD'
## Peta Konsep IT Enterprise (SKB Prakom Ahli Pertama)
**IT Enterprise** memastikan strategi, struktur arsitektur, investasi, dan tata kelola teknologi informasi selaras dengan misi organisasi pemerintahan (khususnya **SPBE** dan **BPS**). Pada kisi-kisi MenPANRB `B/5457/2024`, topik ini menguji pemahaman *Enterprise Architecture*, *IT Governance*, dan penyelarasan bisnis–TI.

### Pilar Inti yang Sering Diujikan
1. **Enterprise Architecture (TOGAF ADM):** 8 fase iteratif mulai dari *Preliminary* → *Phase A (Architecture Vision)* → *B (Business)* → *C (Information Systems: Data & Application)* → *D (Technology)* → *E (Opportunities & Solutions)* → *F (Migration Planning)* → *G (Implementation Governance)* → *H (Architecture Change Management)* mengelilingi *Requirements Management*.
2. **Arsitektur SPBE Nasional (Perpres 95/2018 & Perpres 132/2022):** 6 Domain Arsitektur SPBE terintegrasi: **Proses Bisnis, Data & Informasi, Infrastruktur SPBE, Aplikasi SPBE, Keamanan SPBE, dan Layanan SPBE**.
3. **Tata Kelola TI (COBIT 2019):** Pemisahan tegas antara **Governance (EDM — Evaluate, Direct, Monitor)** dan **Management (APO, BAI, DSS, MEA)** serta 7 komponen sistem tata kelola (*Processes, Organizational Structures, Principles/Policies, Information Flows, Culture/Ethics, People/Skills, Services/Infrastructure*).
MD,
                'subtopics' => [
                    [
                        'slug' => 'arsitektur-enterprise-togaf-dan-spbe',
                        'title' => 'Arsitektur Enterprise (TOGAF ADM) & Arsitektur SPBE Nasional',
                        'summary_md' => '**TOGAF ADM** adalah kerangka standar merancang arsitektur korporasi (*Business, Data, Application, Technology*), sementara di sektor publik Indonesia diwajibkan melalui **Perpres 95/2018** & **Perpres 132/2022** dengan **6 Domain Arsitektur SPBE**.',
                        'detail_md' => <<<'MD'
### 1. Empat Domain Arsitektur TOGAF & Siklus ADM
- **Business Architecture:** Strategi bisnis, struktur tata kelola, dan proses bisnis inti organisasi.
- **Data Architecture:** Aset data logis dan fisik serta manajemen sumber daya data.
- **Application Architecture:** Cetak biru sistem aplikasi individu, interaksinya, dan kaitannya dengan proses bisnis.
- **Technology Architecture:** Infrastruktur perangkat lunak & keras (cloud, jaringan, middleware) penopang aplikasi.
- **Urutan ADM:** *Preliminary* → *A. Architecture Vision* → *B. Business* → *C. Information Systems* → *D. Technology* → *E. Opportunities & Solutions* → *F. Migration Planning* → *G. Implementation Governance* → *H. Architecture Change Management* (berpusat pada *Requirements Management*).

### 2. Arsitektur SPBE (Perpres 95/2018 & Perpres 132/2022)
- **6 Domain Arsitektur SPBE:** (1) Proses Bisnis, (2) Data dan Informasi, (3) Infrastruktur SPBE, (4) Aplikasi SPBE (Aplikasi Umum vs Aplikasi Khusus), (5) Keamanan SPBE, (6) Layanan SPBE (Layanan Administrasi Pemerintahan & Layanan Publik).
- **Peran Pranata Komputer Ahli Pertama (PermenPANRB 32/2020):** Menyusun rancangan komponen arsitektur enterprise, mengkaji strategi/tren teknologi, serta menyelaraskan kebutuhan pengguna dengan rencana TI instansi.
MD,
                        'key_points' => [
                            '6 Domain SPBE: Proses Bisnis, Data & Info, Infrastruktur, Aplikasi, Keamanan, Layanan',
                            'TOGAF ADM Fase B-C-D berurutan: Business -> Information Systems (Data & App) -> Technology',
                            'Perpres 95/2018 = SPBE; Perpres 132/2022 = Arsitektur SPBE Nasional',
                            'Aplikasi Umum dipakai bersama antar instansi; Aplikasi Khusus spesifik K/L/D',
                        ],
                    ],
                    [
                        'slug' => 'tata-kelola-ti-cobit-dan-strategi-ti',
                        'title' => 'Tata Kelola TI (COBIT 2019), Penyelarasan Bisnis–TI & Portofolio TI',
                        'summary_md' => '**COBIT 2019** membedakan **Governance (EDM)** yang mengevaluasi, mengarahkan, dan memantau oleh pimpinan/dewan dengan **Management (APO, BAI, DSS, MEA)** yang merencanakan, membangun, menjalankan, dan memantau operasional harian.',
                        'detail_md' => <<<'MD'
### 1. Lima Domain COBIT 2019 (40 Objectives)
- **EDM (Evaluate, Direct, and Monitor) — Tata Kelola (5 objektif):** Penetapan kerangka tata kelola, realisasi manfaat, optimasi risiko, optimasi sumber daya, dan keterlibatan pemangku kepentingan.
- **APO (Align, Plan, and Organize) — Manajemen (14 objektif):** Strategi TI, Arsitektur Enterprise, Inovasi, Portofolio, Anggaran, SDM, Hubungan, SLA, Risiko, Keamanan, Data.
- **BAI (Build, Acquire, and Implement) — Manajemen (11 objektif):** Program/Proyek, Definisi Kebutuhan, Pengembangan Solusi, Ketersediaan & Kapasitas, Perubahan Organisasi, Change Management, Aset & Konfigurasi.
- **DSS (Deliver, Service, and Support) — Manajemen (6 objektif):** Operasi, Permintaan & Insiden Layanan, Masalah (*Problem*), Kontinuitas (*Continuity*), Layanan Keamanan, Kontrol Proses Bisnis.
- **MEA (Monitor, Evaluate, and Assess) — Manajemen (4 objektif):** Kinerja & Kesesuaian, Pengendalian Intern, Kepatuhan Eksternal, Jaminan (*Assurance*).

### 2. Indikator Portofolio & Kelayakan Investasi TI
- **ROI (Return on Investment), NPV (Net Present Value), Payback Period, & TCO (Total Cost of Ownership):** Menilai nilai ekonomi proyek TI dibanding biaya akuisisi, operasional, pemeliharaan, dan pensiun aset.
- **IT Strategic Alignment (Henderson & Venkatraman):** Menyelaraskan Strategi Bisnis, Infrastruktur Organisasi, Strategi TI, dan Infrastruktur/Proses SI.
MD,
                        'key_points' => [
                            'COBIT 2019 Governance = EDM (Evaluate, Direct, Monitor)',
                            'COBIT 2019 Management = APO, BAI, DSS, MEA (Total 40 objektif)',
                            'TCO menghitung biaya total siklus hidup TI (akuisisi + operasi + pemeliharaan)',
                            'RACI Matrix: Responsible (pelaksana), Accountable (penanggung jawab akhir, maks 1), Consulted, Informed',
                        ],
                    ],
                ],
                'links' => [
                    ['title' => 'Modul IT Enterprise — Pusdiklat BPS / JF Prakom (Scribd)', 'url' => 'https://id.scribd.com/document/788131851/Modul-IT-enterprise', 'desc' => 'Modul referensi resmi Pusdiklat BPS tentang strategi TI, tata kelola, dan arsitektur enterprise Pranata Komputer.'],
                    ['title' => 'Modul 01 IT Enterprise Part 1 — Pusdiklat BPS (Scribd)', 'url' => 'https://id.scribd.com/document/1010281677/01-Modul-IT-Enterprise-Part1', 'desc' => 'Bagian 1 modul diklat Pranata Komputer bidang IT Enterprise.'],
                    ['title' => 'PDF Modul Arsitektur Enterprise (TOGAF ADM) — Nusa Mandiri', 'url' => 'https://repository.nusamandiri.ac.id/repo/files/255767/download/Modul-Arsitektur-Enterprise---Elly-Firasari.pdf', 'desc' => 'PDF unduh langsung membahas konsep Enterprise Architecture dan fase TOGAF ADM lengkap.'],
                    ['title' => 'COBIT 2019 Framework Introduction & Methodology (PDF GitHub)', 'url' => 'https://github.com/Lucho-A/Auditing-COBIT-2019/blob/master/COBIT-2019-Framework-Introduction-and-Methodology_res_eng_1118.pdf', 'desc' => 'Dokumen pengantar resmi konsep Governance vs Management, 40 objektif, dan Design Factors COBIT 2019.'],
                    ['title' => 'JDIH BPK — Perpres No. 95 Tahun 2018 tentang SPBE', 'url' => 'https://peraturan.bpk.go.id/Details/96913/perpres-no-95-tahun-2018', 'desc' => 'Regulasi induk Sistem Pemerintahan Berbasis Elektronik (tata kelola, manajemen, audit TIK, keamanan).'],
                    ['title' => 'JDIH BPK — Perpres No. 132 Tahun 2022 Arsitektur SPBE Nasional', 'url' => 'https://peraturan.bpk.go.id/Details/233483/perpres-no-132-tahun-2022', 'desc' => 'Pedoman integrasi 6 domain Arsitektur SPBE instansi pusat dan daerah.'],
                    ['title' => 'The Open Group — TOGAF Standard Overview', 'url' => 'https://www.opengroup.org/togaf', 'desc' => 'Portal resmi standar TOGAF untuk Enterprise Architecture.'],
                ],
            ],
            [
                'code' => 'PRAKOM-02',
                'slug' => 'manajemen-layanan-ti',
                'category' => 'inti',
                'title' => '2. Manajemen Layanan TI',
                'short_label' => 'Manajemen Layanan TI',
                'priority_weight' => 17,
                'focus_phase' => 'skb_cat',
                'sort_order' => 2,
                'summary_md' => <<<'MD'
## Peta Konsep Manajemen Layanan TI (ITSM / ITIL 4 / ISO 20000)
**Manajemen Layanan TI (ITSM)** berfokus merancang, menyediakan, mengelola, dan meningkatkan layanan TI agar menghasilkan **nilai (*value*)** bersama pemangku kepentingan. Pada soal CAT Pranata Komputer, kerangka kerja utama yang diuji adalah **ITIL 4**, **ITIL v3 Lifecycle**, **ISO/IEC 20000**, dan **FitSM**.

### Poin Kritis yang Paling Sering Keluar di CAT
1. **Incident vs Problem vs Known Error:**
   - **Incident:** Gangguan tak terencana atau penurunan kualitas layanan → fokus **memulihkan layanan secepat mungkin** (melalui *workaround*).
   - **Problem:** Akar penyebab (*root cause*) dari satu atau lebih insiden → fokus **investigasi akar masalah** dan solusi permanen (*Known Error Database / KEDB*).
2. **SLA, OLA, dan Underpinning Contract (UC):**
   - **SLA (*Service Level Agreement*):** Perjanjian tingkat layanan antara penyedia layanan TI dan **pelanggan eksternal/bisnis**.
   - **OLA (*Operational Level Agreement*):** Perjanjian internal antar-tim/divisi TI (misal Tim Helpdesk dengan Tim Jaringan/DBA) untuk mendukung SLA.
   - **UC (*Underpinning Contract*):** Kontrak dengan pihak ketiga / vendor eksternal (misal ISP atau penyedia cloud).
3. **ITIL 4 Service Value System (SVS) & 4 Dimensi ITSM:**
   - **4 Dimensi:** *Organizations & People*, *Information & Technology*, *Partners & Suppliers*, *Value Streams & Processes*.
   - **6 Aktivitas Service Value Chain (SVC):** *Plan, Improve, Engage, Design & Transition, Obtain/Build, Deliver & Support*.
MD,
                'subtopics' => [
                    [
                        'slug' => 'itil-4-service-value-system-dan-katalog',
                        'title' => 'ITIL 4 SVS, 7 Guiding Principles, Katalog Layanan & SLA/OLA/UC',
                        'summary_md' => 'Pahami perbedaan **Utility** (*fit for purpose* — apa yang layanan lakukan) vs **Warranty** (*fit for use* — keandalan, kapasitas, ketersediaan, keamanan) serta struktur Katalog Layanan TI (Business Service Catalog vs Technical Service Catalog).',
                        'detail_md' => <<<'MD'
### 1. Konsep Nilai, Utility, dan Warranty
- **Service:** Sarana memungkinkan penciptaan nilai bersama (*co-creation of value*) dengan memfasilitasi hasil yang diinginkan pelanggan tanpa pelanggan menanggung biaya & risiko spesifik.
- **Utility (*Fit for Purpose*):** Fungsionalitas produk/layanan untuk memenuhi kebutuhan tertentu.
- **Warranty (*Fit for Use*):** Jaminan bahwa produk/layanan memenuhi tingkat kesepakatan (ketersediaan/availability, kapasitas, keamanan, kontinuitas).

### 2. Tujuh Guiding Principles ITIL 4
1. *Focus on value* (Fokus pada nilai)
2. *Start where you are* (Mulai dari kondisi saat ini)
3. *Progress iteratively with feedback* (Kemajuan bertahap dengan umpan balik)
4. *Collaborate and promote visibility* (Kolaborasi dan transparansi)
5. *Think and work holistically* (Berpikir & bekerja menyeluruh)
6. *Keep it simple and practical* (Sederhana & praktis)
7. *Optimize and automate* (Optimalkan lalu otomatisasi)

### 3. Katalog Layanan & Kontrak Tingkat Layanan
- **Service Portfolio:** Mencakup *Service Pipeline* (rencana layanan baru), *Service Catalog* (layanan aktif yang terlihat pengguna), dan *Retired Services* (layanan pensiun).
- **SLA vs OLA vs UC:** SLA mengikat penyedia TI ↔ Pelanggan; OLA mengikat antar-unit internal TI; UC mengikat penyedia TI ↔ Vendor eksternal.
MD,
                        'key_points' => [
                            'Utility = Fit for purpose (fungsi); Warranty = Fit for use (kinerja/keamanan/kapasitas)',
                            'SLA (Eksternal/Pelanggan) vs OLA (Internal antar-tim TI) vs UC (Vendor eksternal)',
                            'Service Catalog adalah bagian aktif dari Service Portfolio',
                            '4 Dimensi ITIL 4: Organizations & People, Info & Tech, Partners & Suppliers, Value Streams & Processes',
                        ],
                    ],
                    [
                        'slug' => 'incident-problem-change-dan-iso-20000',
                        'title' => 'Incident, Problem, Change Enablement, Service Desk & ISO/IEC 20000',
                        'summary_md' => 'Jangan sampai tertukar! **Incident Management** memulihkan layanan cepat; **Problem Management** mencari akar penyebab; **Change Enablement** mengendalikan perubahan agar risiko gangguan minimal (*Standard, Normal, Emergency Change*).',
                        'detail_md' => <<<'MD'
### 1. Operasional Layanan Harian
- **Service Desk (SPOC — Single Point of Contact):** Gerbang tunggal pelaporan insiden dan *service request*.
- **Service Request Management:** Permintaan rutin pra-persetujuan berisiko rendah (reset password, akses folder, instalasi software standar).
- **Incident Management:** Penanganan gangguan (klasifikasi prioritas berdasarkan **Impact × Urgency**, eskalasi fungsional/hierarkis, pemulihan cepat).
- **Problem Management:** Reaktif (pasca-insiden berulang) & Proaktif (analisis tren); menghasilkan *Workaround* dan catatan **Known Error** di *KEDB*.
- **Change Enablement (dulu Change Management):**
  - **Standard Change:** Pra-otorisasi, rutin, risiko rendah.
  - **Normal Change:** Butuh penilaian risiko & persetujuan *Change Authority / CAB*.
  - **Emergency Change:** Mendesak (*high-priority patch/outage*), persetujuan dipercepat via *ECAB*.

### 2. Standar Manajemen Layanan: ISO/IEC 20000 & FitSM
- **ISO/IEC 20000-1:** Standar internasional sistem manajemen layanan (SMS) yang dapat disertifikasi, berbasis siklus PDCA (*Plan–Do–Check–Act*).
- **FitSM:** Standar ITSM ringan (*lightweight*) yang selaras dengan ISO/IEC 20000 dengan 14 proses inti yang ringkas dan mudah diterapkan di instansi pemerintah.
MD,
                        'key_points' => [
                            'Prioritas Insiden ditentukan dari matriks Impact x Urgency',
                            'Incident = pulihkan layanan cepat; Problem = temukan root cause & catat Known Error',
                            '3 Tipe Change: Standard (pra-otorisasi), Normal (butuh CAB), Emergency (ECAB)',
                            'ISO/IEC 20000 = standar SMS tersertifikasi; FitSM = standar ITSM ringan kompatibel ISO 20000',
                        ],
                    ],
                ],
                'links' => [
                    ['title' => 'Modul Manajemen Layanan TI Tingkat Ahli — Pusdiklat BPS (Scribd)', 'url' => 'https://www.scribd.com/document/685741773/3-1-Manajemen-Layanan-TI', 'desc' => 'Modul resmi Pusdiklat BPS untuk jenjang Pranata Komputer Ahli.'],
                    ['title' => 'Modul Manajemen Layanan TI v2 — Pusdiklat BPS (Scribd)', 'url' => 'https://www.scribd.com/document/648549243/Manajemen-Layanan-TI-Terampil-v-2', 'desc' => 'Materi fondasi katalog layanan, permintaan, insiden, dan SLA.'],
                    ['title' => 'FitSM Standard Downloads (FitSM-0 s.d. FitSM-3 PDF Gratis)', 'url' => 'https://www.fitsm.eu/downloads/', 'desc' => 'Dokumen PDF gratis standar ITSM ringan (kompatibel ITIL & ISO/IEC 20000).'],
                    ['title' => 'Pustaka UT — MSIM4407 Manajemen Layanan Teknologi Informasi (PDF)', 'url' => 'https://pustaka.ut.ac.id/lib/wp-content/uploads/pdfmk/MSIM4407-TM.pdf', 'desc' => 'Tinjauan mata kuliah UT tentang ITIL, ISO/IEC 20000, dan FitSM.'],
                    ['title' => 'PDF Bahan Ajar Manajemen Layanan TI — LPPM USM', 'url' => 'https://lppm.usm.ac.id/ppkm/read/fl/lr/20242_LPPM_1_0620049304_luaran.pdf', 'desc' => 'Bahan ajar PDF lengkap tata kelola dan kerangka kerja ITIL dalam organisasi.'],
                    ['title' => 'PDF Modul SPADA Kemdikbud — ITSM Service Design', 'url' => 'https://lmsspada.kemdiktisaintek.go.id/pluginfile.php/658752/mod_resource/content/3/212.M08.SERVICE%20DESIGN.pdf', 'desc' => 'Modul PDF resmi SPADA Indonesia mengenai perancangan layanan TI dan SLA.'],
                ],
            ],
            [
                'code' => 'PRAKOM-03',
                'slug' => 'pengelolaan-data',
                'category' => 'inti',
                'title' => '3. Pengelolaan Data',
                'short_label' => 'Pengelolaan Data',
                'priority_weight' => 18,
                'focus_phase' => 'skb_cat',
                'sort_order' => 3,
                'summary_md' => <<<'MD'
## Peta Konsep Pengelolaan Data (Database, DAMA-DMBOK & Satu Data)
Sebagai calon **Pranata Komputer di BPS**, domain **Pengelolaan Data** adalah jantung operasional organisasi statistik nasional. Materi ini mencakup desain basis data relasional, normalisasi, SQL, arsitektur *Data Warehouse/ETL/BI*, *DAMA-DMBOK*, hingga kebijakan **Satu Data Indonesia (Perpres 39/2019)**.

### Poin Inti SKB Pengelolaan Data
1. **Desain Basis Data & Normalisasi:**
   - Tahapan pemodelan: **Konseptual (ERD)** → **Logikal (Relasional & Normalisasi)** → **Fisikal (Tipe data, Indeks, Partisi)**.
   - Bentuk Normal: **1NF** (nilai atomik, tanpa *repeating group*), **2NF** (bebas *partial dependency*), **3NF** (bebas *transitive dependency*), **BCNF** (setiap determinan adalah *candidate key*).
2. **ACID & SQL:** *Atomicity, Consistency, Isolation, Durability*; kelompok perintah **DDL** (`CREATE/ALTER/DROP`), **DML** (`SELECT/INSERT/UPDATE/DELETE`), **DCL** (`GRANT/REVOKE`), **TCL** (`COMMIT/ROLLBACK/SAVEPOINT`).
3. **Data Warehouse & Satu Data Indonesia:** Skema **Star Schema** vs **Snowflake Schema**, alur **ETL** (*Extract–Transform–Load*) vs **ELT**, serta **4 Prinsip Satu Data Indonesia** (Standar Data, Metadata, Interoperabilitas, Kode Referensi/Data Induk).
MD,
                'subtopics' => [
                    [
                        'slug' => 'pemodelan-erd-normalisasi-dan-sql',
                        'title' => 'Pemodelan ERD, Normalisasi (1NF–BCNF), RDBMS, SQL & Optimasi Kueri',
                        'summary_md' => 'Kuasai aturan **Normalisasi 1NF → 2NF → 3NF → BCNF** untuk mencegah *insertion, update, dan deletion anomaly*, cara membaca kardinalitas ERD (1:1, 1:N, M:N butuh tabel jembatan), serta perbedaan **INNER/LEFT/RIGHT/FULL JOIN**, **GROUP BY + HAVING**, dan **B-Tree Index**.',
                        'detail_md' => <<<'MD'
### 1. Normalisasi Basis Data Relasional
- **1NF (First Normal Form):** Setiap kolom bernilai tunggal (*atomic*), tidak ada kolom berulang (*repeating groups*).
- **2NF (Second Normal Form):** Sudah 1NF + setiap atribut non-kunci bergantung penuh pada seluruh *Primary Key* (menghilangkan ketergantungan parsial pada kunci komposit).
- **3NF (Third Normal Form):** Sudah 2NF + tidak ada ketergantungan transitif (atribut non-kunci tidak boleh bergantung pada atribut non-kunci lainnya).
- **BCNF:** Setiap determinan dalam ketergantungan fungsional harus berupa *superkey / candidate key*.
- **Denormalisasi:** Disengaja pada *OLAP/Data Warehouse* untuk mempercepat baca (*read-heavy*) dengan mengurangi jumlah `JOIN`.

### 2. SQL, Transaksi ACID & Optimasi Kinerja
- **Urutan Eksekusi Logis SQL:** `FROM/JOIN` → `WHERE` → `GROUP BY` → `HAVING` → `SELECT` → `DISTINCT` → `ORDER BY` → `LIMIT`.
- **WHERE vs HAVING:** `WHERE` memfilter baris sebelum agregasi; `HAVING` memfilter kelompok hasil `GROUP BY` setelah fungsi agregat (`COUNT, SUM, AVG`).
- **Indeks & RDBMS:** Indeks (*B-Tree / Hash*) mempercepat `SELECT/WHERE/JOIN` namun memperlambat `INSERT/UPDATE/DELETE` dan menambah ruang penyimpanan.
- **Backup & Recovery:** *Full Backup*, *Incremental Backup* (perubahan sejak backup terakhir jenis apa pun), *Differential Backup* (perubahan sejak *Full Backup* terakhir), dan *Point-in-Time Recovery (PITR)* via *Write-Ahead Log (WAL)*.
MD,
                        'key_points' => [
                            '1NF = atomik; 2NF = bebas partial dependency; 3NF = bebas transitive dependency',
                            'Urutan logis SQL: FROM -> WHERE -> GROUP BY -> HAVING -> SELECT -> ORDER BY',
                            'ACID: Atomicity, Consistency, Isolation, Durability',
                            'Full vs Incremental (sejak backup terakhir) vs Differential (sejak full backup terakhir)',
                        ],
                    ],
                    [
                        'slug' => 'dmbok-data-warehouse-dan-satu-data',
                        'title' => 'DAMA-DMBOK, Data Warehouse/ETL/BI & Satu Data Indonesia (Perpres 39/2019)',
                        'summary_md' => 'Pelajari 11 *Knowledge Areas* **DAMA-DMBOK** yang berpusat pada **Data Governance**, perbedaan **OLTP vs OLAP (Data Warehouse)**, **Data Lake vs Data Warehouse**, serta 4 prinsip utama & peran **BPS sebagai Pembina Data Statistik** dalam Perpres 39/2019.',
                        'detail_md' => <<<'MD'
### 1. Tata Kelola Data (DAMA-DMBOK2) & Kualitas Data
- **Data Governance** berada di pusat roda DMBOK, menaungi: *Data Architecture, Data Modeling & Design, Data Storage & Operations, Data Security, Data Integration & Interoperability, Document & Content, Reference & Master Data, Data Warehousing & BI, Metadata, Data Quality*.
- **6 Dimensi Kualitas Data:** *Accuracy* (akurasi), *Completeness* (kelengkapan), *Consistency* (konsistensi), *Timeliness* (ketepatan waktu), *Validity* (kesesuaian format/aturan), *Uniqueness* (bebas duplikasi).

### 2. OLTP vs Data Warehouse (OLAP) & ETL
- **OLTP (Online Transaction Processing):** Transaksi harian cepat, data terkini, sangat ternormalisasi (3NF).
- **OLAP / Data Warehouse:** Analisis historis (*subject-oriented, integrated, time-variant, non-volatile* — Bill Inmon), memakai *Star Schema* (1 tabel fakta dikelilingi tabel dimensi denormalisasi) atau *Snowflake Schema* (tabel dimensi dinormalisasi).
- **Data Ingestion (PermenPANRB 32/2020):** *Data Crawling* (ekstraksi otomatis web/dokumen), *Data Feeding* (aliran data berkelanjutan/API), *Data Loading* (memasukkan data terstruktur ke target).

### 3. Satu Data Indonesia (Perpres No. 39 Tahun 2019)
- **4 Prinsip SDI:** (1) Standar Data, (2) Metadata Baku, (3) Interoperabilitas Data, (4) Penggunaan Kode Referensi dan/atau Data Induk.
- **Peran BPS:** Pembina Data Statistik nasional (bersama BIG untuk Geospasial dan Kemenkeu untuk Keuangan Negara).
MD,
                        'key_points' => [
                            'Karakter Data Warehouse (Inmon): Subject-oriented, Integrated, Time-variant, Non-volatile',
                            'Star Schema = dimensi tidak dinormalisasi (lebih cepat dibaca); Snowflake = dimensi dinormalisasi',
                            '4 Prinsip Satu Data (Perpres 39/2019): Standar Data, Metadata, Interoperabilitas, Kode Referensi/Data Induk',
                            'BPS adalah Pembina Data Statistik Nasional dalam kerangka Satu Data Indonesia',
                        ],
                    ],
                ],
                'links' => [
                    ['title' => 'Modul 04 Pengelolaan Data V.5.0 — Pusdiklat BPS (Scribd)', 'url' => 'https://id.scribd.com/document/921641222/04-Modul-Pengelolaan-Data-V-5-0-1', 'desc' => 'Modul resmi Pusdiklat BPS mengenai arsitektur data, basis data, integrasi, dan BI Pranata Komputer.'],
                    ['title' => 'Modul Pengelolaan Data Prakom BPS (Scribd)', 'url' => 'https://id.scribd.com/document/675212892/Modul-Pengelolaan-Data-Terampil', 'desc' => 'Modul pendukung teknis operasi, manipulasi, dan keamanan basis data Prakom.'],
                    ['title' => 'PDF Modul Sistem Basis Data (ERD & SQL) — Nusa Mandiri', 'url' => 'https://repository.nusamandiri.ac.id/repo/files/235768/download/Modul-Sistem-Basis-Data.pdf', 'desc' => 'PDF langsung membahas model data relasional, ERD, DDL/DML SQL, dan manajemen basis data.'],
                    ['title' => 'PDF Modul Sistem Basis Data (Normalisasi 1NF–3NF) — UHAMKA', 'url' => 'http://repository.uhamka.ac.id/id/eprint/8258/1/Modul%20Sistem%20Basis%20Data%20dan%20Surat%20tugas%20mengajar.pdf', 'desc' => 'PDF ringkas praktik perancangan ERD dan langkah normalisasi tabel.'],
                    ['title' => 'Pustaka UT — MSIM4206 Basis Data (PDF)', 'url' => 'https://pustaka.ut.ac.id/lib/wp-content/uploads/pdfmk/MSIM4206-TM.pdf', 'desc' => 'Tinjauan mata kuliah Basis Data Universitas Terbuka (ERD, normalisasi, transaksi, basis data terdistribusi).'],
                    ['title' => 'JDIH BPK — Perpres No. 39 Tahun 2019 tentang Satu Data Indonesia', 'url' => 'https://peraturan.bpk.go.id/Details/108813/perpres-no-39-tahun-2019', 'desc' => 'Payung hukum tata kelola data pemerintah, peran BPS sebagai Pembina Data Statistik, dan 4 prinsip SDI.'],
                    ['title' => 'PostgreSQL Official Documentation', 'url' => 'https://www.postgresql.org/docs/current/', 'desc' => 'Referensi resmi SQL, indexing, concurrency control (MVCC), dan backup/PITR.'],
                    ['title' => 'DAMA International — DMBOK Reference', 'url' => 'https://dama.org/learning-resources/dama-data-management-body-of-knowledge-dmbok/', 'desc' => 'Standar industri 11 area pengetahuan manajemen data (Data Management Body of Knowledge).'],
                ],
            ],
            [
                'code' => 'PRAKOM-04',
                'slug' => 'manajemen-risiko-ti',
                'category' => 'inti',
                'title' => '4. Manajemen Risiko TI',
                'short_label' => 'Manajemen Risiko TI',
                'priority_weight' => 16,
                'focus_phase' => 'skb_cat',
                'sort_order' => 4,
                'summary_md' => <<<'MD'
## Peta Konsep Manajemen Risiko TI & Keamanan Informasi
Domain **Manajemen Risiko TI** menguji kemampuan Pranata Komputer mengidentifikasi ancaman/kerentanan, menilai dampak risiko TI, memilih strategi perlakuan risiko, serta menerapkan tata kelola keamanan informasi berdasarkan **ISO 31000**, **PermenPANRB No. 5 Tahun 2020 (Manajemen Risiko SPBE)**, **ISO/IEC 27001 & 27005**, **Peraturan BSSN**, dan **UU PDP No. 27 Tahun 2022**.

### Konsep Kunci yang Wajib Dikuasai
1. **Formula & Komponen Risiko:** `Risiko = Kemungkinan (Likelihood) × Dampak (Impact)` akibat eksploitasi **Kerentanan (*Vulnerability*)** oleh **Ancaman (*Threat*)** terhadap **Aset TI**.
2. **4 Strategi Perlakuan Risiko (*Risk Treatment*):**
   - **Avoid** (Menghindari risiko dengan menghentikan/mengubah aktivitas berisiko).
   - **Mitigate / Reduce** (Mengurangi kemungkinan/dampak melalui kontrol teknis/prosedural).
   - **Transfer / Share** (Mengalihkan sebagian dampak ke pihak lain, misal asuransi siber atau SLA vendor).
   - **Accept / Retain** (Menerima risiko karena masih di bawah *risk appetite* atau biaya kontrol > nilai aset).
3. **BCP vs DRP:** **RPO (*Recovery Point Objective*)** = toleransi maksimum kehilangan data (*backup frequency*); **RTO (*Recovery Time Objective*)** = batas waktu maksimum pemulihan sistem pasca-bencana.
MD,
                'subtopics' => [
                    [
                        'slug' => 'kerangka-risiko-iso-31000-spbe-nist',
                        'title' => 'ISO 31000, NIST SP 800-30 & Manajemen Risiko SPBE (PermenPANRB 5/2020)',
                        'summary_md' => 'Pelajari proses Manajemen Risiko SPBE (**PermenPANRB 5/2020**): *Komunikasi & Konsultasi → Penetapan Konteks → Penilaian Risiko (Identifikasi, Analisis, Evaluasi) → Penanganan Risiko → Pemantauan & Reviu → Pencatatan & Pelaporan*, serta struktur UPR/UKR/KMR.',
                        'detail_md' => <<<'MD'
### 1. Proses Manajemen Risiko (ISO 31000 & PermenPANRB 5/2020)
1. **Komunikasi dan Konsultasi:** Melibatkan pemangku kepentingan di seluruh tahapan.
2. **Penetapan Konteks:** Menentukan ruang lingkup, sasaran SPBE, kriteria kemungkinan/dampak, dan *selera risiko (risk appetite)*.
3. **Penilaian Risiko (*Risk Assessment*):**
   - **Identifikasi Risiko:** Aset, sumber/ancaman, kerentanan, dampak, dan pengendalian eksisting.
   - **Analisis Risiko:** Menentukan besaran risiko (*Inherent Risk* sebelum kontrol vs *Residual Risk* setelah kontrol). Kuantitatif (`ALE = SLE × ARO`, di mana `SLE = AV × EF`) vs Kualitatif (skala 1–5).
   - **Evaluasi Risiko:** Membandingkan besaran risiko terhadap kriteria/prioritas untuk memutuskan perlu tidaknya penanganan.
4. **Penanganan Risiko (*Risk Treatment*):** Menghindari (*Avoid*), Mengurangi (*Mitigate*), Mentransfer (*Transfer*), atau Menerima (*Accept*).
5. **Pemantauan, Reviu, Pencatatan & Pelaporan:** Didokumentasikan dalam **Risk Register** dan dievaluasi berkala.

### 2. Perbedaan Risiko Inheren vs Risiko Residu
- **Inherent Risk:** Tingkat risiko awal sebelum pengendalian diterapkan.
- **Residual Risk:** Sisa risiko setelah kontrol/mitigasi diimplementasikan (harus berada di bawah *Risk Tolerance*).
MD,
                        'key_points' => [
                            'PermenPANRB 5/2020 = Pedoman Manajemen Risiko SPBE',
                            '3 Sub-tahap Risk Assessment: Identifikasi -> Analisis -> Evaluasi Risiko',
                            '4 Opsi Risk Treatment: Avoid, Mitigate/Reduce, Transfer/Share, Accept/Retain',
                            'Rumus Risiko Kuantitatif: SLE = Asset Value x Exposure Factor; ALE = SLE x ARO',
                        ],
                    ],
                    [
                        'slug' => 'keamanan-informasi-iso-27001-dan-bcp-drp',
                        'title' => 'Keamanan Informasi (ISO/IEC 27001, BSSN SPBE, UU PDP) & BCP/DRP',
                        'summary_md' => 'Kuasai **Triad CIA** (*Confidentiality, Integrity, Availability*) + *Non-repudiation*, pembagian kontrol **ISO/IEC 27001:2022 (4 tema: Organizational, People, Physical, Technological)**, regulasi BSSN (`4/2021` & `8/2020`), **UU PDP 27/2022**, serta **RPO vs RTO** pada DRC (*Hot/Warm/Cold Site*).',
                        'detail_md' => <<<'MD'
### 1. Prinsip Keamanan Informasi & Kriptografi Dasar
- **CIA Triad:**
  - *Confidentiality* (Kerahasiaan): dijaga dengan enkripsi (`AES`, `RSA/ECC`) dan *Access Control* (`RBAC/ABAC`, prinsip *Least Privilege*).
  - *Integrity* (Integritas): dijaga dengan *Hashing* (`SHA-256`), *Digital Signature*, dan *HMAC*.
  - *Availability* (Ketersediaan): dijaga dengan redundansi, *Load Balancing*, *RAID*, *UPS*, dan *DDoS mitigation*.
- **Enkripsi Simetris vs Asimetris:** Simetris (1 kunci rahasia sama, cepat untuk data besar, misal `AES-256`); Asimetris (pasangan kunci publik–privat, misal `RSA/ECDSA`, untuk pertukaran kunci & tanda tangan digital/BSrE).

### 2. Regulasi Keamanan Nasional
- **Peraturan BSSN No. 4 Tahun 2021:** Pedoman Manajemen Keamanan Informasi SPBE & Standar Teknis Prosedur Keamanan SPBE (Data/Informasi, Aplikasi, Penghubung Layanan, Jaringan Intra, Pusat Data).
- **Peraturan BSSN No. 8 Tahun 2020:** Sistem Pengamanan dalam Penyelenggaraan Sistem Elektronik (wajib berbasis ISO/IEC 27001 dan pelaporan CSIRT).
- **UU No. 27 Tahun 2022 (UU PDP):** Data Pribadi Spesifik vs Umum, peran Pengendali Data & Prosesor Data, serta **notifikasi pelanggaran data maksimal 3 × 24 jam (72 jam)**.

### 3. Business Continuity Plan (BCP) & Disaster Recovery Plan (DRP)
- **RPO:** Batas toleransi kehilangan data (misal RPO 1 jam → backup/replikasi tiap 1 jam).
- **RTO:** Batas waktu pemulihan layanan kembali aktif (misal RTO 4 jam).
- **Tipe DRC:** **Hot Site** (siap pakai real-time, RTO tercepat, biaya tertinggi), **Warm Site** (perangkat ada, data dipulihkan dari backup), **Cold Site** (hanya ruangan/kelistrikan, RTO paling lama).
MD,
                        'key_points' => [
                            'CIA: Confidentiality (Enkripsi), Integrity (Hash/Signature), Availability (Redundansi/Backup)',
                            'Batas notifikasi insiden data pribadi pada UU PDP 27/2022 = 3 x 24 jam (72 jam)',
                            'RPO = toleransi kehilangan data; RTO = batas waktu pemulihan layanan',
                            'ISO/IEC 27001:2022 mengelompokkan 93 kontrol ke 4 tema (Org, People, Physical, Tech)',
                        ],
                    ],
                ],
                'links' => [
                    ['title' => 'Modul Manajemen Risiko TI — Pusdiklat BPS Prakom (Scribd)', 'url' => 'https://www.scribd.com/document/774555267/Modul-Manajemen-Risiko-TI', 'desc' => 'Modul Pusdiklat BPS tentang identifikasi, analisis, dan mitigasi risiko aset TI.'],
                    ['title' => 'PDF Modul Ajar Manajemen Risiko TI (ISO 31000 & 27005) — ITATS', 'url' => 'https://itats.ac.id/sisteminformasi/wp-content/uploads/sites/6/2026/08/Modul_Ajar_Manajemen_Risiko_TI.pdf', 'desc' => 'PDF buku ajar komprehensif ISO 31000:2018, ISO/IEC 27005, Three Lines, dan penyusunan Risk Register.'],
                    ['title' => 'PDF Materi Manajemen Risiko TI (Indeks KAMI, BCP & DRC) — Telkom Univ.', 'url' => 'https://bit-sby.telkomuniversity.ac.id/wp-content/uploads/2020/12/Manajemen-Risiko.pdf', 'desc' => 'PDF materi perkuliahan mengenai risiko keamanan sistem, KAMI, BCP, dan Disaster Recovery Center.'],
                    ['title' => 'JDIH BPK — PermenPANRB No. 5 Tahun 2020 Manajemen Risiko SPBE', 'url' => 'https://peraturan.bpk.go.id/Details/143664/permen-pan-rb-no-5-tahun-2020', 'desc' => 'Regulasi wajib tahapan, struktur, dan pelaporan manajemen risiko SPBE di instansi pemerintah.'],
                    ['title' => 'JDIH BPK — Peraturan BSSN No. 4 Tahun 2021 Keamanan SPBE', 'url' => 'https://peraturan.bpk.go.id/Details/174275/peraturan-bssn-no-4-tahun-2021', 'desc' => 'Pedoman Manajemen Keamanan Informasi dan Standar Teknis Keamanan SPBE.'],
                    ['title' => 'JDIH BPK — Peraturan BSSN No. 8 Tahun 2020 Pengamanan SE', 'url' => 'https://peraturan.bpk.go.id/Details/174285/peraturan-bssn-no-8-tahun-2020', 'desc' => 'Sistem pengamanan penyelenggaraan sistem elektronik lingkup publik.'],
                    ['title' => 'JDIH BPK — UU No. 27 Tahun 2022 Pelindungan Data Pribadi', 'url' => 'https://peraturan.bpk.go.id/Details/229798/uu-no-27-tahun-2022', 'desc' => 'Undang-Undang PDP yang mengatur hak subjek data dan kewajiban pengendali/prosesor data.'],
                    ['title' => 'PDF Panduan Keamanan Informasi ISO 27001 — Universitas Brawijaya', 'url' => 'https://bits.ub.ac.id/wp-content/uploads/2024/04/Panduan-Pelaksanaan-Manajemen-Keamanan-Informasi-di-UB-v.1.1-signed.pdf', 'desc' => 'Contoh implementasi panduan SMKI berbasis ISO/IEC 27001 di instansi pendidikan/publik.'],
                    ['title' => 'Pustaka UT — MSIM4405 Keamanan Sistem Informasi (PDF)', 'url' => 'https://pustaka.ut.ac.id/lib/wp-content/uploads/pdfmk/MSIM4405-TM.pdf', 'desc' => 'Tinjauan mata kuliah UT tentang keamanan sistem informasi, ancaman, dan pertahanan berlapis.'],
                ],
            ],
            [
                'code' => 'PRAKOM-05',
                'slug' => 'infrastruktur-ti',
                'category' => 'inti',
                'title' => '5. Infrastruktur TI',
                'short_label' => 'Infrastruktur TI',
                'priority_weight' => 16,
                'focus_phase' => 'skb_cat',
                'sort_order' => 5,
                'summary_md' => <<<'MD'
## Peta Konsep Infrastruktur TI (Jaringan, Server, Data Center & Cloud)
Domain **Infrastruktur TI** memadukan dua modul besar Pusdiklat BPS: **Sistem Jaringan Komputer** dan **Manajemen Infrastruktur TI**. Soal CAT kerap menguji *troubleshooting* lapis jaringan (OSI/TCP-IP), hitungan cepat **Subnetting CIDR**, protokol jaringan, standar **Data Center**, virtualisasi/container, serta model **Cloud Computing (NIST SP 800-145)**.

### Hitungan & Konsep Wajib Hafal
1. **7 Layer OSI & Protokol:**
   - L1 *Physical* (Bit, Kabel/Fiber, Hub, Repeater) → L2 *Data Link* (Frame, MAC Address, Switch, VLAN `802.1Q`, STP) → L3 *Network* (Packet, IP, Router, ICMP, OSPF/BGP) → L4 *Transport* (Segment, **TCP** *connection-oriented/3-way handshake* vs **UDP** *connectionless*) → L5 *Session* → L6 *Presentation* (Enkripsi/Kompresi) → L7 *Application* (HTTP/S `80/443`, DNS `53`, SSH `22`, SMTP `25`, SNMP `161`).
2. **Rumus Cepat Subnetting IPv4:**
   - Jumlah Subnet = $2^s$ ($s$ = bit subnet tambahan); Jumlah Host Valid per Subnet = $2^h - 2$ ($h = 32 - \text{prefix}$). Contoh: `/26` → $h = 6$, blok = $64$, host valid = $62$.
3. **Cloud Service Models (Tanggung Jawab Bersama):**
   - **IaaS** (Infrastruktur virtual: VM, Storage, Network) • **PaaS** (Platform runtime/OS terkelola untuk deploy aplikasi) • **SaaS** (Aplikasi siap pakai lewat browser).
MD,
                'subtopics' => [
                    [
                        'slug' => 'jaringan-komputer-osi-tcpip-subnetting',
                        'title' => 'Model OSI & TCP/IP, Subnetting CIDR, VLAN, Routing & Keamanan Jaringan',
                        'summary_md' => 'Pastikan mahir memetakan perangkat & PDU tiap layer OSI (*Data → Segment → Packet → Frame → Bit*), port protokol umum, cara menghitung **Network ID, Broadcast ID, dan Host Range** dari notasi `/24` s.d. `/30`, serta fungsi **VLAN, NAT, DHCP (DORA), DNS, dan DMZ/Firewall**.',
                        'detail_md' => <<<'MD'
### 1. Perbandingan Model OSI (7 Layer) vs TCP/IP (4 Layer)
- **Application (L7–L5 OSI):** HTTP (`80`), HTTPS (`443`), SSH (`22`), FTP (`20/21`), DNS (`53` UDP/TCP), DHCP (`67/68` UDP), SMTP (`25`), SNMP (`161` UDP).
- **Transport (L4):**
  - **TCP:** Andal (*reliable*), *3-way handshake* (`SYN → SYN-ACK → ACK`), *flow & congestion control* (untuk Web, Email, DB, SSH).
  - **UDP:** Ringan, tanpa handshake (*best-effort*), latensi rendah (untuk DNS query, DHCP, VoIP, Video Streaming, SNMP).
- **Internet / Network (L3):** IPv4 (32-bit), IPv6 (128-bit), ICMP (`ping/traceroute`), Routing Statis & Dinamis (**OSPF** = *Link-State/IGP*, **RIP** = *Distance-Vector*, **BGP** = *Path-Vector/EGP antar AS*).
- **Network Access (L2–L1):** MAC Address (48-bit), ARP (resolusi IP → MAC), Switch & **VLAN (802.1Q)** untuk memisahkan *broadcast domain*.

### 2. IPv4 Private Ranges (RFC 1918) & Subnetting Cepat
- Kelas A: `10.0.0.0/8` • Kelas B: `172.16.0.0/12` (`172.16.0.0` – `172.31.255.255`) • Kelas C: `192.168.0.0/16`.
- `/25` = 128 alamat (126 host), `/26` = 64 (62 host), `/27` = 32 (30 host), `/28` = 16 (14 host), `/29` = 8 (6 host), `/30` = 4 (2 host — *point-to-point*).

### 3. Keamanan & Topologi Jaringan
- **DMZ (*Demilitarized Zone*):** Zona penyangga antara internet publik dan jaringan internal (*LAN*) untuk menempatkan server publik (Web, Mail, Reverse Proxy).
- **IDS vs IPS:** **IDS** (*Intrusion Detection System*) hanya mendeteksi & memberi alert (pasif); **IPS** (*Intrusion Prevention System*) aktif memblokir lalu lintas berbahaya secara *inline*.
MD,
                        'key_points' => [
                            'PDU: Segment (L4) -> Packet (L3) -> Frame (L2) -> Bit (L1)',
                            'DHCP proses DORA: Discover -> Offer -> Request -> Acknowledge',
                            'IP Private RFC 1918: 10.0.0.0/8, 172.16.0.0/12, 192.168.0.0/16',
                            'IDS = deteksi pasif; IPS = blokir aktif inline; DMZ = zona server publik terisolasi dari LAN',
                        ],
                    ],
                    [
                        'slug' => 'data-center-server-virtualisasi-cloud',
                        'title' => 'Manajemen Infrastruktur, Data Center (Tier), Storage RAID, Virtualisasi & Cloud',
                        'summary_md' => 'Pahami perbedaan **Uptime Tier I–IV** Data Center, konfigurasi **RAID 0/1/5/6/10**, perbedaan **Hypervisor Type 1 (Bare-metal) vs Type 2 (Hosted)**, **VM vs Container**, serta **5 Karakteristik Esensial Cloud Computing (NIST SP 800-145)**.',
                        'detail_md' => <<<'MD'
### 1. Standar Pusat Data (*Data Center*) & Storage
- **Uptime Institute Tier:**
  - **Tier I:** Single path, tanpa redundansi (*99.671%*).
  - **Tier II:** Single path dengan komponen redundan (*N+1*, *99.741%*).
  - **Tier III:** *Concurrently Maintainable* — jalur ganda aktif-pasif, pemeliharaan tanpa downtime (*99.982%*).
  - **Tier IV:** *Fault Tolerant* — jalur ganda aktif-aktif (`2N+1`), tahan kegagalan tunggal tanpa henti (*99.995%*).
- **RAID Storage:**
  - **RAID 0 (Striping):** Cepat, **tanpa toleransi kesalahan** (min. 2 disk).
  - **RAID 1 (Mirroring):** Redundansi penuh 50% kapasitas (min. 2 disk).
  - **RAID 5 (Striping + Single Parity):** Tahan 1 disk rusak, kapasitas $(N-1)$ (min. 3 disk).
  - **RAID 6 (Double Parity):** Tahan 2 disk rusak sekaligus (min. 4 disk).
  - **RAID 10 (1+0):** Performa tinggi + tahan rusak (min. 4 disk).

### 2. Virtualisasi, Container & Cloud Computing (NIST SP 800-145)
- **Hypervisor Type 1 (Bare-metal):** Berjalan langsung di atas hardware (VMware ESXi, KVM, Proxmox/Hyper-V) → efisiensi tinggi untuk produksi. **Type 2 (Hosted):** Berjalan di atas OS host (VirtualBox).
- **Container (Docker/Kubernetes):** Berbagi kernel OS host (ringan, startup hitungan detik, portabel), berbeda dari VM yang membawa *Guest OS* penuh.
- **5 Karakteristik Esensial Cloud (NIST):** *On-demand self-service*, *Broad network access*, *Resource pooling*, *Rapid elasticity*, *Measured service*.
MD,
                        'key_points' => [
                            'Data Center Tier III = Concurrently Maintainable (99.982%); Tier IV = Fault Tolerant (99.995%)',
                            'RAID 5 tahan 1 disk gagal (min 3 disk); RAID 6 tahan 2 disk gagal (min 4 disk); RAID 0 tanpa redundansi',
                            'Hypervisor Type 1 = bare-metal (KVM/ESXi); Type 2 = di atas OS host (VirtualBox)',
                            'NIST SP 800-145 Cloud: IaaS, PaaS, SaaS + Public, Private, Hybrid, Community Cloud',
                        ],
                    ],
                ],
                'links' => [
                    ['title' => 'Modul 2.3 Manajemen Infrastruktur TI — Pusdiklat BPS Prakom (Scribd)', 'url' => 'https://www.scribd.com/document/685741792/2-3-Manajemen-Infrastruktur-TI', 'desc' => 'Modul resmi Pusdiklat BPS untuk manajemen server, penyimpanan, jaringan, dan ruang peladen.'],
                    ['title' => 'PDF Modul Model OSI dan TCP/IP — SPADA UGM', 'url' => 'https://lmsspada.kemdiktisaintek.go.id/pluginfile.php/28639/mod_resource/content/1/Model%20OSI%20dan%20TCPIP.pdf', 'desc' => 'Modul PDF langsung membahas 7 lapisan OSI dan protokol TCP/IP secara sistematis.'],
                    ['title' => 'PDF Buku Jaringan Komputer Dasar (IPv4 & Subnetting) — UNP Kediri', 'url' => 'https://repository.unpkediri.ac.id/2380/1/55201_0708028704_Buku%20Jaringan%20Komputer%20Dasar.pdf', 'desc' => 'PDF lengkap contoh perhitungan subnetting CIDR, routing dasar, dan topologi jaringan.'],
                    ['title' => 'PDF Suplemen Modul Jaringan Komputer — UNIKOM', 'url' => 'https://repository.unikom.ac.id/32370/1/Suplemen%20II%20-%20Modul%20Jaringan%20Komputer.pdf', 'desc' => 'PDF suplemen modul perkuliahan jaringan komputer dan enkapsulasi paket.'],
                    ['title' => 'Pustaka UT — MSIM4304 Dasar Infrastruktur TI (PDF)', 'url' => 'https://pustaka.ut.ac.id/lib/wp-content/uploads/pdfmk/MSIM4304-TM.pdf', 'desc' => 'Tinjauan mata kuliah UT tentang perangkat keras, OS, virtualisasi, jaringan, dan layanan infrastruktur.'],
                    ['title' => 'Kubernetes Official Documentation', 'url' => 'https://kubernetes.io/docs/home/', 'desc' => 'Referensi orkestrasi container modern, arsitektur Pod/Node, dan layanan cloud-native.'],
                    ['title' => 'IETF RFC Editor — Internet Standards', 'url' => 'https://www.rfc-editor.org/', 'desc' => 'Indeks standar protokol internet resmi (TCP/IP, RFC 1918, DNS, HTTP, TLS).'],
                ],
            ],
            [
                'code' => 'PRAKOM-06',
                'slug' => 'sistem-informasi-dan-multimedia',
                'category' => 'inti',
                'title' => '6. Sistem Informasi dan Multimedia',
                'short_label' => 'SI & Multimedia',
                'priority_weight' => 16,
                'focus_phase' => 'skb_cat',
                'sort_order' => 6,
                'summary_md' => <<<'MD'
## Peta Konsep Sistem Informasi dan Multimedia
Domain ke-6 menggabungkan **Rekayasa Perangkat Lunak / Sistem Informasi** dan **Teknologi Multimedia & Spasial (GIS)** — kompetensi teknis inti Pranata Komputer Ahli Pertama dalam membangun aplikasi pendataan, portal diseminasi statistik, API interoperabilitas, keamanan aplikasi web, serta konten multimedia/peta tematik statistik.

### Poin Kunci yang Sering Muncul di Ujian
1. **SDLC & Agile/Scrum:** Waterfall, Prototyping, Spiral (*risk-driven*), **Scrum** (*Product Owner, Scrum Master, Development Team*; artefak: *Product Backlog, Sprint Backlog, Increment*).
2. **Diagram UML (Unified Modeling Language):**
   - **Structural (Statis):** *Class Diagram, Component Diagram, Deployment Diagram, Object, Package*.
   - **Behavioral (Dinamis):** *Use Case Diagram, Activity Diagram, Sequence Diagram, State Machine Diagram*.
3. **Pengujian & Keamanan Aplikasi:** *Black-box* (fungsionalitas/input-output tanpa melihat kode) vs *White-box* (jalur logika kode/cyclomatic complexity), *Unit → Integration → System → UAT*, serta **OWASP Top 10** (*Broken Access Control, Injection/SQLi, XSS, CSRF*).
4. **Multimedia & GIS:** Kompresi **Lossless** (PNG, FLAC, ZIP — data identik utuh) vs **Lossy** (JPEG, MP3, MP4/H.264), citra **Raster** (piksel, tergantung resolusi) vs **Vektor** (kurva matematis/SVG, tajam saat di-zoom), serta data spasial **SIG/GIS** (Vektor *Point/Line/Polygon* vs Raster citra satelit).
MD,
                'subtopics' => [
                    [
                        'slug' => 'sdlc-uml-arsitektur-aplikasi-dan-qa',
                        'title' => 'SDLC (Waterfall/Agile/DevOps), Pemodelan UML, Web/API & OWASP Top 10',
                        'summary_md' => 'Kuasai pemetaan tepat model SDLC sesuai karakteristik proyek, bedakan fungsi tiap diagram **UML** (*Use Case, Activity, Sequence, Class, Deployment*), metode testing (*Black-box vs White-box, Alpha vs Beta, Regression*), dan mitigasi kerentanan **OWASP Top 10**.',
                        'detail_md' => <<<'MD'
### 1. Pemilihan Metodologi SDLC
- **Waterfall:** Sekuensial (*Requirement → Design → Implementation → Verification → Maintenance*), cocok jika kebutuhan stabil & terdokumentasi kaku sejak awal.
- **Agile / Scrum:** Iteratif–inkremental dalam *Sprint* (1–4 minggu), adaptif terhadap perubahan kebutuhan pengguna.
- **Spiral (Barry Boehm):** Menggabungkan model iteratif dengan **analisis risiko di setiap putaran**.
- **DevOps & CI/CD:** Integrasi pengembangan (*Dev*) dan operasi (*Ops*) melalui otomatisasi build, tes, dan deployment berkelanjutan.

### 2. Pemodelan UML & Prinsip Perancangan
- **Use Case Diagram:** Interaksi Aktor ↔ Sistem untuk memetakan kebutuhan fungsional (`<<include>>` = wajib dipanggil; `<<extend>>` = opsional/kondisional).
- **Activity Diagram:** Alur proses bisnis/logika kerja (*swimlane*, percabangan, paralel *fork/join*).
- **Sequence Diagram:** Urutan pertukaran pesan antar objek berbasis kronologi waktu.
- **Class Diagram:** Struktur kelas, atribut, metode, serta relasi (*Association, Aggregation, Composition, Generalization/Inheritance*).
- **RESTful API & HTTP Status Codes:** `GET` (idempoten, baca), `POST` (buat baru), `PUT` (ganti penuh), `PATCH` (ubah parsial), `DELETE`; Status `200/201` (Sukses), `400` (Bad Request), `401` (Unauthenticated), `403` (Forbidden), `404` (Not Found), `422` (Validation Error), `500` (Server Error).

### 3. Keamanan Aplikasi Web (OWASP Top 10)
- **A01 Broken Access Control:** Cegah akses lintas pengguna/IDOR dengan *authorization policy/ownership check* di sisi server.
- **A03 Injection (SQLi / XSS):** Mitigasi SQL Injection dengan **Prepared Statements / Parameterized Queries**; mitigasi XSS dengan *output encoding / HTML escaping* dan CSP.
- **CSRF:** Cegah dengan token CSRF unik per sesi/form.
MD,
                        'key_points' => [
                            'UML <<include>> = sub-proses wajib; <<extend>> = perilaku opsional/kondisional',
                            'Sequence Diagram menekankan urutan pesan terhadap waktu; Class Diagram memetakan struktur statis',
                            'Black-box menguji spesifikasi eksternal; White-box menguji alur kode internal',
                            'Mitigasi utama SQL Injection = Prepared Statement / Parameterized Query',
                        ],
                    ],
                    [
                        'slug' => 'sistem-multimedia-kompresi-dan-gis',
                        'title' => 'Sistem Multimedia (Citra, Audio, Video, Animasi, Kompresi) & SIG/GIS',
                        'summary_md' => 'Pahami elemen multimedia (teks, grafis vektor/raster, audio *sampling rate & bit depth*, video *frame rate & codec*), teknik kompresi (**Lossless vs Lossy**, *Huffman/RLE* vs *DCT/JPEG/MP3*), serta format & analisis data spasial **GIS** yang relevan dengan pemetaan sensus BPS.',
                        'detail_md' => <<<'MD'
### 1. Representasi Media Digital & Kompresi
- **Grafis Raster vs Vektor:**
  - *Raster (Bitmap):* Tersusun atas matriks piksel (`JPEG, PNG, TIFF, WebP`), ukuran file lebih besar, pecah (*pixelated*) bila diperbesar ekstrem.
  - *Vektor:* Tersusun atas rumus koordinat geometris (`SVG, EPS, AI`), tajam di segala skala pembesaran, ideal untuk logo/peta tematik/ikon.
- **Audio Digital:** Kualitas ditentukan oleh **Sampling Rate** (Teorema Nyquist: minimal $2 \times$ frekuensi tertinggi sinyal, misal audio CD `44.1 kHz`) dan **Bit Depth** (16-bit/24-bit).
- **Video Digital:** Rangkaian frame (`fps` — *24/30/60 fps*) + audio. Codec populer: `H.264/AVC`, `H.265/HEVC`, `VP9/AV1` dalam wadah (*container*) `.mp4` / `.mkv` / `.webm`.
- **Kompresi Data:**
  - **Lossless:** Tanpa kehilangan informasi sedikit pun (*Run-Length Encoding/RLE*, *Huffman Coding*, *LZW*; format `PNG`, `FLAC`, `ZIP`). Wajib untuk teks, kode, data medis/statistik.
  - **Lossy:** Membuang informasi kurang sensitif bagi indra manusia (*Discrete Cosine Transform/DCT* pada `JPEG`, psikoakustik pada `MP3/AAC`, prediksi antar-frame pada `MPEG/H.264`) demi rasio kompresi jauh lebih kecil.

### 2. Sistem Informasi Geografis (SIG / GIS)
- **Model Data Spasial:**
  - **Vektor:** Merepresentasikan fitur diskrit sebagai **Titik (*Point*)**, **Garis (*Line/Polyline*)**, dan **Area (*Polygon*)** (misal peta batas desa/SLS BPS dalam format `.shp` atau `GeoJSON`).
  - **Raster:** Grid sel/piksel kontinu (citra satelit, DEM elevasi, `GeoTIFF`).
- **Sistem Proyeksi & Koordinat:** Geografis (`WGS 84 / EPSG:4326` dalam derajat lintang–bujur) vs Terproyeksi (`UTM` dalam meter untuk pengukuran luas/jarak presisi).
MD,
                        'key_points' => [
                            'Lossless (PNG, FLAC, Huffman, RLE) = data utuh 100%; Lossy (JPEG, MP3, H.264) = reduksi ukuran besar',
                            'Teorema Nyquist sampling rate minimal 2x frekuensi maksimum sinyal',
                            'Data spasial vektor: Point (titik), Line (jalan/sungai), Polygon (wilayah administratif)',
                            'WGS 84 (EPSG:4326) memakai derajat; UTM memakai satuan meter',
                        ],
                    ],
                ],
                'links' => [
                    ['title' => 'Modul 08 Area TI Khusus (Multimedia & Spasial) — Pusdiklat BPS (Scribd)', 'url' => 'https://id.scribd.com/document/750854120/Modul-08-Area-TI-Khusus-Keterampilan', 'desc' => 'Modul resmi Pusdiklat BPS membahas pengolahan data spasial, multimedia, dan area TI khusus.'],
                    ['title' => 'PDF Modul Rekayasa Perangkat Lunak (SDLC & UML) — UIN Malang', 'url' => 'http://repository.uin-malang.ac.id/15247/1/15247.pdf', 'desc' => 'PDF modul praktikum RPL mengenai siklus hidup pengembangan sistem dan pemodelan UML.'],
                    ['title' => 'PDF Modul Analisa & Perancangan Sistem — UNPAM', 'url' => 'https://repository.unpam.ac.id/10007/1/TPL0282_ANALISA%20DAN%20PERANCANGAN%20SISTEM.pdf', 'desc' => 'PDF lengkap konsep analisis kebutuhan, DFD, ERD, dan tahapan SDLC.'],
                    ['title' => 'PDF Ebook Dasar-Dasar Rekayasa Perangkat Lunak — Unitomo', 'url' => 'http://repository.unitomo.ac.id/3449/1/Ebook%20Dasar-Dasar%20Rekayasa%20Perangkat%20Lunak.pdf', 'desc' => 'PDF buku ajar pemodelan berorientasi objek, Use Case, dan perancangan perangkat lunak.'],
                    ['title' => 'PDF Modul Praktikum Sistem Multimedia — Kalbis', 'url' => 'https://repository.kalbis.ac.id/bitstream/123456789/775/1/2.%20Modul%20Praktikum%20SI2103%20Sistem%20Multimedia.pdf', 'desc' => 'PDF panduan praktik komponen teks, citra, audio, video, dan animasi multimedia.'],
                    ['title' => 'Pustaka UT — MSIM4309 Pemrograman Berbasis Web (PDF)', 'url' => 'https://pustaka.ut.ac.id/lib/wp-content/uploads/pdfmk/MSIM4309-TM.pdf', 'desc' => 'Tinjauan mata kuliah UT tentang arsitektur web client-server dan integrasi basis data.'],
                    ['title' => 'OWASP Top 10 Web Application Security Risks', 'url' => 'https://owasp.org/projects/top-ten', 'desc' => 'Referensi resmi 10 risiko keamanan aplikasi web paling kritis dan mitigasinya.'],
                    ['title' => 'MDN Web Docs — Web Development Reference', 'url' => 'https://developer.mozilla.org/en-US/docs/Web', 'desc' => 'Referensi standar HTML, CSS, JavaScript, HTTP, REST API, dan Web APIs.'],
                    ['title' => 'QGIS Official User Manual (GIS & Spasial)', 'url' => 'https://docs.qgis.org/3.44/en/docs/user_manual/', 'desc' => 'Dokumentasi teknis pengolahan data vektor/raster, CRS/EPSG, dan pemetaan digital.'],
                ],
            ],
            [
                'code' => 'PRAKOM-2027',
                'slug' => 'bekal-jf-pranata-komputer-bps-2027',
                'category' => 'prakom_2027',
                'title' => '7. Regulasi & Bekal JF Prakom BPS 2027',
                'short_label' => 'Bekal JF Prakom 2027',
                'priority_weight' => 5,
                'focus_phase' => 'prakom_2027',
                'sort_order' => 7,
                'summary_md' => <<<'MD'
## Referensi Regulasi & Ekosistem Kerja JF Pranata Komputer BPS (2027)
Klaster ini mengumpulkan regulasi jabatan fungsional resmi yang dikeluarkan oleh **MenPANRB** dan **BPS (Instansi Pembina JF Pranata Komputer)** serta sistem informasi statistik nasional BPS sebagai bekal tambahan SKB sekaligus panduan tugas setelah diangkat sebagai CPNS/PNS Pranata Komputer Ahli Pertama.
MD,
                'subtopics' => [
                    [
                        'slug' => 'regulasi-jf-prakom-dan-ekosistem-bps',
                        'title' => 'PermenPANRB 32/2020, Kepka BPS 846/2023, Perban BPS 7/2023 & Ekosistem Statistik BPS',
                        'summary_md' => 'Pahami kedudukan **Pranata Komputer Ahli Pertama (Gol. III/a–III/b)** dalam **PermenPANRB 32/2020** (3 unsur tugas utama: *Tata Kelola & Tata Laksana TI, Infrastruktur TI, Sistem Informasi & Multimedia*), **PermenPANRB 1/2023** (penilaian kinerja berbasis ekspektasi pimpinan), serta portal **Romantik** & **SIRUSA** BPS.',
                        'detail_md' => <<<'MD'
### 1. Ringkasan Regulasi Jabatan Fungsional Pranata Komputer
- **PermenPANRB No. 32 Tahun 2020:** Menetapkan BPS sebagai Instansi Pembina JF Pranata Komputer. Kategori Keahlian terdiri atas **Ahli Pertama (III/a–III/b)**, **Ahli Muda (III/c–III/d)**, **Ahli Madya (IV/a–IV/c)**, dan **Ahli Utama (IV/d–IV/e)**.
- **PermenPANRB No. 1 Tahun 2023:** Mengintegrasikan evaluasi kinerja Jabatan Fungsional ke dalam sistem manajemen kinerja ASN berbasis SKP dan konversi angka kredit tahunan.
- **Peraturan BPS No. 7 Tahun 2023 & Keputusan Kepala BPS No. 846 Tahun 2023:** Pedoman teknis Uji Kompetensi dan Kamus Kompetensi Teknis Jabatan Fungsional Pranata Komputer.

### 2. Ekosistem Aplikasi Data BPS yang Perlu Dikenal
- **SIRUSA (Sistem Informasi Rujukan Statistik):** Rujukan metadata statistik dasar, sektoral, dan khusus.
- **Romantik (Rekomendasi Kegiatan Statistik):** Sistem layanan rekomendasi survei/statistik bagi K/L/D/I sesuai prinsip Satu Data Indonesia.
MD,
                        'key_points' => [
                            'Instansi Pembina Jabatan Fungsional Pranata Komputer nasional adalah BPS',
                            '3 Unsur Kegiatan PermenPANRB 32/2020: Tata Kelola & Laksana TI, Infrastruktur TI, SI & Multimedia',
                            'Jenjang Ahli Pertama berada pada Golongan III/a - III/b',
                        ],
                    ],
                ],
                'links' => [
                    ['title' => 'Portal Resmi Badan Pusat Statistik (BPS RI)', 'url' => 'https://www.bps.go.id/id', 'desc' => 'Portal resmi instansi pembina JF Pranata Komputer, rilis statistik, dan program transformasi digital BPS.'],
                    ['title' => 'Portal Resmi BPS Provinsi Jawa Timur', 'url' => 'https://jatim.bps.go.id/id', 'desc' => 'Profil wilayah kerja dan struktur layanan BPS Provinsi/Kanreg Jawa Timur (target 18 formasi).'],
                    ['title' => 'JDIH BPK — PermenPANRB No. 32 Tahun 2020 tentang JF Pranata Komputer', 'url' => 'https://peraturan.bpk.go.id/Details/143727/permen-pan-rb-no-32-tahun-2020', 'desc' => 'Regulasi induk tugas, jenjang, dan rincian butir kegiatan Pranata Komputer Ahli Pertama.'],
                    ['title' => 'JDIH BPK — PermenPANRB No. 1 Tahun 2023 tentang Jabatan Fungsional', 'url' => 'https://peraturan.bpk.go.id/Details/240815/permen-pan-rb-no-1-tahun-2023', 'desc' => 'Aturan terbaru konversi angka kredit dan evaluasi kinerja ASN jabatan fungsional.'],
                    ['title' => 'Modul 13 Administrasi & Penilaian JF Prakom Keahlian — Pusdiklat BPS (Scribd)', 'url' => 'https://id.scribd.com/document/648548041/13-Modul-Administrasi-dan-Penilaian-JF-Prakom-Keahlian', 'desc' => 'Modul resmi Pusdiklat BPS mengenai tata kelola karier dan unsur tugas JF Prakom.'],
                    ['title' => 'Rangkuman Materi JF Pranata Komputer (Scribd)', 'url' => 'https://id.scribd.com/document/682301817/Rangkuman-Materi-Prakom', 'desc' => 'Ringkasan terpadu lintas materi pokok Pranata Komputer.'],
                    ['title' => 'JDIH BPS RI — Direktori Peraturan BPS', 'url' => 'https://jdih.bps.go.id/public/', 'desc' => 'Portal pencarian Perban BPS No. 7/2023 (Ujikom Prakom) & Kepka BPS No. 846/2023 (Kamus Kompetensi).'],
                    ['title' => 'Pusdiklat BPS RI — Portal Pendidikan & Pelatihan', 'url' => 'https://pusdiklat.bps.go.id/', 'desc' => 'Pusat penyelenggara diklat fungsional dan teknis Pranata Komputer BPS.'],
                    ['title' => 'SIRUSA BPS — Sistem Informasi Rujukan Statistik', 'url' => 'https://sirusa.web.bps.go.id/metadata/', 'desc' => 'Portal metadata statistik nasional BPS (contoh nyata pengelolaan metadata).'],
                    ['title' => 'Romantik BPS — Rekomendasi Kegiatan Statistik', 'url' => 'https://romantik.web.bps.go.id/', 'desc' => 'Aplikasi layanan publik BPS untuk rekomendasi penyelenggaraan statistik sektoral.'],
                    ['title' => 'Digital Talent Scholarship (Komdigi)', 'url' => 'https://digitalent.komdigi.go.id/', 'desc' => 'Platform pelatihan gratis pemerintah bidang Cloud, Keamanan Siber, Data, dan Jaringan.'],
                ],
            ],
        ];

        foreach ($topicsData as $tData) {
            $subtopics = $tData['subtopics'] ?? [];
            $links = $tData['links'] ?? [];
            unset($tData['subtopics'], $tData['links']);

            $topic = Topic::updateOrCreate(
                ['code' => $tData['code']],
                $tData
            );

            foreach ($subtopics as $idx => $sData) {
                Subtopic::updateOrCreate(
                    ['topic_id' => $topic->id, 'slug' => $sData['slug']],
                    array_merge($sData, ['sort_order' => $idx + 1])
                );
            }

            foreach ($links as $idx => $lData) {
                Resource::firstOrCreate(
                    [
                        'topic_id' => $topic->id,
                        'type' => 'link',
                        'external_url' => $lData['url'],
                    ],
                    [
                        'subtopic_id' => $topic->subtopics()->first()?->id,
                        'title' => $lData['title'],
                        'description' => $lData['desc'],
                        'priority_tier' => $topic->focus_phase === 'prakom_2027' ? 'prakom_2027' : 'skb_core',
                        'sort_order' => $idx + 1,
                    ]
                );
            }
        }
    }
}
