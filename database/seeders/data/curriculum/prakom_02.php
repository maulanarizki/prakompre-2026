<?php

return [
    'code' => 'PRAKOM-02',
    'slug' => 'manajemen-layanan-ti',
    'category' => 'inti',
    'title' => '2. Manajemen Layanan TI',
    'short_label' => 'Manajemen Layanan TI',
    'priority_weight' => 17,
    'focus_phase' => 'skb_cat',
    'sort_order' => 2,
    'summary_md' => <<<'MD'
## Peta Konsep Manajemen Layanan TI (ITSM, ITIL 4, ISO/IEC 20000 & FitSM)

**Manajemen Layanan TI (ITSM)** berfokus merancang, menyediakan, mengendalikan, dan meningkatkan layanan teknologi informasi secara terukur agar menghasilkan **nilai (*value*) bersama pemangku kepentingan**. Pada kisi-kisi SKB CPNS Pranata Komputer (MenPANRB `B/5457/2024`) serta kompetensi fungsional Pranata Komputer Ahli Pertama maupun Terampil di BPS/SPBE (PermenPANRB 32/2020), penguasaan ITSM menuntut pemahaman utuh atas arsitektur nilai **ITIL 4**, standar sistem manajemen auditabel **ISO/IEC 20000-1:2018**, standar ringan **FitSM**, serta ketepatan perhitungan **Availability, SLA Cascade, MTBF/MTTR/MTRS, Kapasitas, dan Kontinuitas Layanan**.

> **Prinsip Emas Ujian CAT:** Layanan TI bukan sekadar memasang server atau kode aplikasi (*output*), melainkan memfasilitasi hasil yang diinginkan pengguna (*outcome*) dengan menanggung kompleksitas biaya dan risiko teknis melalui keseimbangan **Utility (*fit for purpose*)** dan **Warranty (*fit for use*)**.

---

## Peta Besar Ekosistem Standar ITSM

```text
+-------------------------------------------------------------------------+
|                    ITIL 4 SERVICE VALUE SYSTEM (SVS)                    |
|  Opportunity / Demand  --->  [5 Komponen SVS]  --->  Value (Outcome)    |
|   1. Governance (Evaluate-Direct-Monitor)                               |
|   2. Guiding Principles (7 Prinsip Panduan)                             |
|   3. Service Value Chain (6 Aktivitas: Plan, Improve, Engage,           |
|      Design & Transition, Obtain/Build, Deliver & Support)              |
|   4. Management Practices (34 Praktik: 14 General, 17 Service, 3 Tech)  |
|   5. Continual Improvement (7-Step Model + CIR)                         |
|  Dikelilingi 4 Dimensi ITSM (Org & People, Info & Tech,                 |
|  Partners & Suppliers, Value Streams & Processes) + 6 Faktor PESTLE     |
+-------------------------------------------------------------------------+
           |                                          |
           v                                          v
+-------------------------------+    +------------------------------------+
|  ISO/IEC 20000-1:2018 (SMS)   |    |  FitSM (Lightweight ITSM Standard) |
|  - Standar wajib sertifikasi  |    |  - Ringan & mudah diadopsi instansi|
|  - High-Level Structure (HLS) |    |  - Seri FitSM-0 s.d. FitSM-5       |
|  - Berbasis siklus PDCA:      |    |  - 14 Proses Inti (menggabungkan   |
|    Plan (Klausul 4-7)         |    |    ISRM, RDM, SACM)                |
|    Do   (Klausul 8)           |    |  - Model peran tegas FitSM-3       |
|    Check(Klausul 9)           |    |    (Owner vs Manager vs Case)      |
|    Act  (Klausul 10)          |    |  - Selaras penuh dgn ISO/IEC 20000 |
+-------------------------------+    +------------------------------------+
```

---

## Tabel Komparasi Jebakan CAT Pranata Komputer

### 1. Incident vs Problem vs Known Error/Workaround vs Event vs Service Request

| Konsep | Definisi & Pemicu | Tujuan Utama | Status / Artefak Kunci | Jebakan Ujian CAT |
| :--- | :--- | :--- | :--- | :--- |
| **Event** | Perubahan status signifikan pada komponen/layanan (`Informational`, `Warning`, `Exception`). | Mendeteksi, menyaring (*filter*), dan mengorelasikan sinyal operasional. | Log event / tiket insiden otomatis (jika *Exception*). | Lonjakan rutin terjadwal (`Warning`) disupresi/dikorelasikan agar tidak memicu *alert fatigue*. |
| **Incident** | Gangguan tak terencana atau penurunan kualitas layanan aktif. | **Memulihkan layanan normal secepat mungkin** sesuai target SLA. | *Workaround* (bila perlu), tiket insiden, prioritas `Impact × Urgency`. | Jangan tertukar dengan *Problem*: Incident tidak wajib mencari akar permanen saat layanan sedang lumpuh! |
| **Service Request** | Permintaan pengguna yang rutin, terstandar, berisiko rendah, dan pra-persetujuan. | Memenuhi permintaan sesuai alur standar (*fulfilment*). | Katalog layanan, persetujuan otomatis, pemenuhan akun/akses/VM standar. | Memesan VM template resmi atau akun baru bulan depan adalah *Service Request*, bukan *Incident*. |
| **Problem** | Akar penyebab (*root cause*) aktual atau potensial dari satu/lebih insiden. | Menemukan akar penyebab, menyusun *workaround*, dan mencegah terulang. | **Reaktif** (pasca-insiden) vs **Proaktif** (tren log/advisori vendor). | Investigasi log sebelum ada keluhan pengguna tetap tergolong **Proactive Problem Management**. |
| **Known Error & Workaround** | Catatan *Problem* yang akar penyebabnya sudah diketahui, namun perbaikan permanen belum diterapkan. | Mengelola risiko sementara hingga perbaikan permanen layak diterapkan. | Disimpan di **KEDB (*Known Error Database*)** pada fase *Error Control*. | *Problem* tidak ditutup *Resolved* hanya karena *workaround* sudah ditemukan; statusnya menjadi **Known Error**. |

### 2. Change Enablement, OCM, Release Management & Deployment Management

| Konsep | Kategori ITIL 4 | Fokus & Otoritas | Contoh Nyata / Jebakan CAT |
| :--- | :--- | :--- | :--- |
| **Standard Change** | *Change Enablement* (*Service*) | Pra-otorisasi, rutin, teruji, berisiko rendah; tidak perlu rapat CAB. | Pemesanan VM template standar via *Service Request*; reset konfigurasi rutin. |
| **Normal Change** | *Change Enablement* (*Service*) | Penilaian risiko proporsional oleh **Change Authority** (CAB atau terdelegasi). | Perubahan partisi tabel produksi 4 TB (CAB); perbaikan bug mikroservis CI/CD (delegasi *peer-review* + *auto-test*). |
| **Emergency Change** | *Change Enablement* (*Service*) | Perubahan mendesak mengatasi *Major Incident* atau celah *zero-day* aktif via **ECAB**. | Tambalan RCE firewall yang sedang dieksploitasi aktif; pemulihan darurat produksi. |
| **Organizational Change Management (OCM)** | *General Management Practice* | Mengelola transisi sisi **manusia, budaya, komunikasi, & resistensi adopsi**. | Pendampingan psikologis petugas lapangan beralih dari kertas ke gawai (bukan *Change Enablement* teknis dan bukan *Workforce Management*). |
| **Deployment Management** | *Technical Management Practice* | Memindahkan komponen/paket teknis (kode, konfigurasi) ke lingkungan target. | Mengunggah paket kode produksi Jumat malam dalam keadaan tersembunyi (*dark launch* via *feature toggle*); teknik *Blue-Green*. |
| **Release Management** | *Service Management Practice* | Membuat fitur/layanan **tersedia resmi digunakan pelanggan** beserta kesiapan Helpdesk & panduan. | Mengaktifkan akses fitur pada Senin pagi untuk 5 provinsi awal (*Canary Release*) setelah SOP & dukungan siap. |

### 3. Arsitektur Nilai: SVS vs SVC vs Value Stream vs 4 Dimensi

| Elemen ITIL 4 | Jumlah / Isi Inti | Fungsi Spesifik | Cara Membedakan di Soal |
| :--- | :--- | :--- | :--- |
| **Service Value System (SVS)** | **5 Komponen:** *Governance, Guiding Principles, SVC, Practices, Continual Improvement*. | Ekosistem menyeluruh pengubah *Opportunity/Demand* menjadi *Value*. | Bila soal menyebut peran *Governance (Evaluate–Direct–Monitor)* dan bertanya empat komponen pendampingnya. |
| **Service Value Chain (SVC)** | **6 Aktivitas Generik:** *Plan, Improve, Engage, Design & Transition, Obtain/Build, Deliver & Support*. | Blok aktivitas operasi fleksibel untuk membentuk alur kerja layanan. | **Obtain/Build** = pengadaan komponen eksternal (API/SaaS) atau membangun sendiri; **Design & Transition** = jaminan kualitas, biaya, & jadwal rilis. |
| **Value Stream** | Rangkaian langkah spesifik lintas aktivitas SVC & praktik. | Jalur eksekusi konkret untuk satu skenario permintaan/gangguan tertentu. | Penanganan *Major Incident* yang memicu perbaikan kode adalah **Value Stream**, umumnya masuk lewat titik **Engage**. |
| **Four Dimensions + PESTLE** | *Organizations & People, Information & Technology, Partners & Suppliers, Value Streams & Processes*. | Empat perspektif seimbang yang dipengaruhi faktor eksternal **PESTLE**. | Ketiadaan pelatihan staf + kontrak vendor tanpa klausul portabilitas = kegagalan *Org & People* + *Partners & Suppliers* + faktor **Legal & Economic**. |

### 4. SLA, OLA, UC, SIAM, Portfolio, ITAM & CMDB

| Perbandingan | Pihak / Cakupan Utama | Sifat / Perspektif | Poin Kritis Ujian CAT |
| :--- | :--- | :--- | :--- |
| **SLA vs OLA vs UC** | **SLA:** Penyedia TI ↔ Pelanggan; **OLA:** Antar-unit internal TI; **UC:** Penyedia TI ↔ Vendor eksternal. | Mengikat akuntabilitas rantai layanan. | Jumlah total **OLA + UC + verifikasi** harus `≤ target SLA`; jika melebihi SLA meski tiap unit patuh, desain rantai kontrak cacat! |
| **SIAM (*Service Integration & Management*)** | Ekosistem *multi-supplier* (misal Vendor WAN + Cloud + Aplikasi). | Lapisan **Service Integrator** penyatu proses & antarmuka lintas vendor. | Menghilangkan saling lempar tanggung jawab (*finger-pointing*) dan menegakkan *end-to-end SLA* tanpa memecah *SPOC Service Desk*. |
| **Service Pipeline vs Service Catalog** | **Pipeline:** layanan direncanakan/dibangun; **Catalog:** layanan aktif; **Retired:** pensiun. | Bagian dalam *Service Portfolio*. | *Business View* memaparkan nilai/SLA bagi pengguna; *Technical View* memetakan dependensi komponen TI internal. |
| **ITAM vs CMDB (CMS)** | **ITAM:** nilai finansial, kontrak, lisensi, siklus hidup aset; **CMDB:** atribut & relasi dependensi antar-**CI**. | Akuntansi/kepatuhan vs analisis dampak teknis. | Stok kabel/mouse di gudang = **Asset (ITAM)**, bukan CI. Dokumen SLA & layanan virtual mikroservis = **CI (CMDB)** walau tanpa nilai aset fisik. |

### 5. FitSM-0..5 vs ISO/IEC 20000-1/2/3/10

| Seri Standar | Kode Dokumen & Cakupan | Padanan / Pembeda Kunci |
| :--- | :--- | :--- |
| **ISO/IEC 20000** | **20000-1** (Persyaratan wajib sertifikasi SMS), **20000-2** (Panduan penerapan), **20000-3** (Definisi ruang lingkup & aplikabilitas), **20000-10** (Konsep & kosakata). | HLS PDCA: **Plan** (Klausul 4–7), **Do** (Klausul 8), **Check** (Klausul 9), **Act** (Klausul 10). Klausul **8.2.3**: operasional bisa di-*outsource*, **akuntabilitas SMS tidak bisa dialihdayakan**. |
| **FitSM** | **FitSM-0** (Kamus istilah), **FitSM-1** (Persyaratan auditable *SHALL* GR1–GR7 & PR1–PR14), **FitSM-2** (Tujuan & aktivitas 14 proses), **FitSM-3** (Model peran), **FitSM-4** (Templat), **FitSM-5** (Panduan implementasi). | Ringkas hanya **14 proses** karena menggabungkan 3 pasangan: **ISRM** (*Incident + Request*), **RDM** (*Release + Deployment*), **SACM** (*Availability + Continuity*). |

---

## Cheat-Sheet Rumus Availability, Reliability & MTBF/MTTR/MTRS

```text
1. Agreed Service Time (AST) & Availability Kontrak SLA
   AST                 = Jam Kalender Periode − Jendela Pemeliharaan Terencana Disepakati
   Maintenance Overrun = maks(0, Durasi Pemeliharaan Aktual − Jendela Pemeliharaan Disepakati)
   Downtime SLA        = Gangguan Tak Terencana + Maintenance Overrun
   Availability (%)    = ((AST − Downtime SLA) / AST) × 100%
   Downtime Budget     = (100% − Target SLA%) × AST

2. Reliabilitas Arsitektur Komponen (Nilai A dalam desimal 0..1)
   Seri (semua harus hidup)              : A_total = A_1 × A_2 × ... × A_n
   Paralel Active-Active (min 1 hidup)   : A_total = 1 − [(1 − A_1) × (1 − A_2) × ... × (1 − A_n)]

3. Metrik Keandalan & Siklus Hidup Insiden (Standar ITIL)
   Total Uptime = AST − Total Downtime
   MTBF         = Total Uptime / Jumlah Insiden         (rata-rata waktu aktif antar-kegagalan)
   MTRS         = Total Downtime / Jumlah Insiden       (rata-rata durasi pemulihan end-to-end)
   MTBSI        = AST / Jumlah Insiden = MTBF + MTRS    (jeda awal insiden ke awal insiden berikut)
   MTTR         = Waktu Perbaikan Teknis Spesialis      (sub-komponen di dalam MTRS)
   Rantai MTRS  = Waktu Deteksi + Triase/Eskalasi + MTTR (Perbaikan Teknis) + Verifikasi Layanan

4. Kapasitas Service Desk, Headroom, Kontinuitas & Biaya Keandalan
   Backlog Bersih       = (Laju Tiket Masuk − Kapasitas Selesai) × Durasi Hari Kerja
   Headroom Aman        = Batas Persentase Kebijakan (mis. 75%) × Kapasitas Maksimum (IOPS/CPU)
   RPO Log Shipping     = Jarak antara Titik Backup/Log Sukses Terakhir hingga Saat Bencana
   RTO Total            = Deklarasi Bencana + Aktivasi Infrastruktur + Restore + Replay Log + Verifikasi
   Total Cost Kelayakan = Biaya Kontrol/Investasi + (Estimasi Jam Downtime × Kerugian per Jam)
```

---

## Panduan Analisis Kasus Operasional Layanan (6 Langkah Anti-Jebakan CAT)

1. **Identifikasi Posisi di SVS & Value Stream:** Bedakan apakah pertanyaan menguji *komponen SVS*, *6 aktivitas SVC* (ingat *Engage* sebagai pintu masuk laporan dan *Obtain/Build* untuk akuisisi eksternal maupun pembuatan), *dimensi ITSM*, atau *prinsip panduan yang berkonflik*.
2. **Audit Kontrak & Penyebut AST:** Sebelum menghitung Availability, pastikan apakah jadwal layanan **24/7** (`8.760 jam/tahun`) atau **Custom AST jam kerja** (misal `2.500 jam/tahun`). Selalu masukkan kelebihan jendela pemeliharaan (*overrun*) sebagai *downtime*.
3. **Pisahkan Komponen Paralel Sebelum Perkalian Seri:** Hitung klaster redundan (`1 − Π(1 − A_i)`) terlebih dahulu hingga menjadi satu probabilitas ekuivalen, baru kalikan berantai dengan komponen seri lainnya.
4. **Jumlahkan Rantai OLA + UC + Verifikasi terhadap SLA:** Dalam soal *SLA Cascade*, pastikan penjumlahan berurutan seluruh kontrak internal (*OLA*), eksternal (*UC*), dan jeda verifikasi dibandingkan langsung dengan batas *SLA*.
5. **Waspadai Metrik Penipu (*Watermelon SLA*):** Kenaikan *FCR* atau *SLA 96%* yang diiringi lonjakan *Reopen Rate*, *Ticket Aging*, atau komplain pengguna hampir selalu menandakan *Goodhart's Law*, penutupan prematur, *ticket splitting*, atau *Pending User pause abuse*.
6. **Petakan Standar & Klausul Secara Presisi:** Pada soal tata kelola, ingat tiga kunci: **ISO 20000-1 Klausul 8.2.3** (*tidak boleh alihdaya akuntabilitas*), **FitSM-3** (*Process Owner* vs *Process Manager* vs *Case Owner*), serta **CMDB vs ITAM** (*stok gudang = Asset; SLA/virtual service = CI*).
MD,
    'subtopics' => [
        [
            'slug' => 'itil-4-service-value-system-dan-katalog',
            'title' => 'ITIL 4 SVS, 7 Guiding Principles, Katalog Layanan & SLA/OLA/UC',
            'summary_md' => 'Mengupas fondasi penciptaan nilai ITIL 4 (**Utility vs Warranty**, **5 komponen SVS**, **6 aktivitas SVC vs Value Stream**, **4 Dimensi + PESTLE**, **7 Guiding Principles** beserta konflik penerapannya), taksonomi lengkap **34 Practices**, **Service Portfolio/Catalog**, keselarasan **SPBE**, serta rantai kontrak **SLA/OLA/UC**, **Watermelon Effect**, dan **SIAM**.',
            'detail_md' => <<<'MD'
### 1. Konsep Nilai, Utility, Warranty & Evolusi ITIL v3 ke ITIL 4

Dalam ITSM modern, **layanan (*service*)** adalah sarana untuk memungkinkan penciptaan nilai bersama (*co-creation of value*) dengan memfasilitasi **hasil (*outcome*)** yang diinginkan pelanggan tanpa mengharuskan pelanggan menanggung biaya (*cost*) dan risiko (*risk*) teknis tertentu secara langsung.

| Konsep | Definisi Operasional | Contoh Konteks Layanan Publik / BPS |
| :--- | :--- | :--- |
| **Output** | Produk, dokumen, atau aktivitas teknis terukur yang dihasilkan oleh proses/sistem. | Jumlah tiket ditutup per bulan, persentase server menyala (`uptime`), jumlah modul kode dirilis. |
| **Outcome** | Dampak atau hasil nyata yang dirasakan pengguna/bisnis dari pemanfaatan layanan. | Petugas lapangan berhasil mengunggah data survei tepat waktu pada percobaan pertama sebelum tenggat. |
| **Utility (*Fit for Purpose*)** | Fungsionalitas produk/layanan untuk memenuhi kebutuhan spesifik pelanggan (*apa yang layanan lakukan*). | Portal statistik menyediakan fitur unggah CSV massal, validasi NIK otomatis, dan ekspor laporan lintas wilayah. |
| **Warranty (*Fit for Use*)** | Jaminan bahwa layanan beroperasi andal sesuai tingkat kesepakatan (*bagaimana layanan bekerja*). | Ketersediaan **99,95%**, kapasitas melayani 50.000 pengguna serentak, keamanan enkripsi standar BSSN, dan DRP RTO ≤ 2 jam. |

> **Jebakan CAT — Output vs Outcome & CSF/KPI:** Dalam praktik *Measurement and Reporting*, penyedia layanan wajib membedakan **CSF (*Critical Success Factor*)** sebagai prasyarat keberhasilan layanan (misal ketepatan waktu pengiriman data survei), **Leading KPI** sebagai indikator prediktif dini (tren galat API atau latensi pra-tenggat), **Lagging KPI** (survei kepuasan tahunan pasca-kejadian), dan **Outcome Metric** yang membuktikan nilai bisnis nyata.

**Ringkasan Evolusi ITIL v3 ke ITIL 4:**
- **ITIL v3 (2007/2011)** memodelkan layanan melalui **5 Tahapan Siklus Hidup berurutan (*Service Lifecycle*):** *Service Strategy (SS)* → *Service Design (SD)* (terkenal dengan **4P**: *People, Processes, Products, Partners*) → *Service Transition (ST)* → *Service Operation (SO)* → *Continual Service Improvement (CSI)* dengan 26 proses.
- **ITIL 4 (2019)** mengganti siklus hidup kaku menjadi ekosistem fleksibel **Service Value System (SVS)** dan **Service Value Chain (SVC)** yang mudah dipadukan dengan *Agile, DevOps,* dan *Lean*, serta memperluas 26 proses menjadi **34 Management Practices**.

---

### 2. Service Value System (SVS) — 5 Komponen Utama

**ITIL 4 Service Value System (SVS)** menggambarkan bagaimana seluruh komponen dan aktivitas organisasi bekerja sama mengubah **Opportunity** (peluang peningkatan/inovasi) dan **Demand** (kebutuhan/permintaan pengguna) menjadi **Value** (nilai bersama).

SVS memiliki tepat **5 komponen internal**:
1. **Governance:** Memastikan organisasi mengevaluasi (*Evaluate*), mengarahkan (*Direct*), dan memantau (*Monitor*) keselarasan proyek TI dengan kebijakan serta regulasi (misal Dewan Pengarah TI menilai keselarasan proyek statistik terhadap Satu Data Indonesia dan standar interoperabilitas **tanpa ikut melakukan pengkodean harian**).
2. **Guiding Principles:** Tujuh prinsip panduan universal yang menuntun keputusan di setiap kondisi.
3. **Service Value Chain (SVC):** Model operasi inti berisi enam aktivitas yang dapat dirangkai secara fleksibel.
4. **Practices:** 34 himpunan sumber daya organisasi untuk menjalankan pekerjaan atau mencapai tujuan tertentu.
5. **Continual Improvement:** Aktivitas berulang di seluruh tingkatan untuk menjaga kinerja organisasi tetap melampaui ekspektasi pemangku kepentingan.

---

### 3. Six Activities of Service Value Chain (SVC) vs Value Stream

**Service Value Chain (SVC)** adalah model operasi generik beranggotakan **6 aktivitas inti**, sedangkan **Value Stream** adalah **rangkaian urutan spesifik** dari aktivitas SVC dan praktik untuk mengeksekusi skenario tertentu.

| Aktivitas SVC | Fokus & Tanggung Jawab Inti | Contoh Peran & Jebakan Ujian CAT |
| :--- | :--- | :--- |
| **Plan** | Menciptakan pemahaman bersama mengenai visi, status terkini, serta arah perbaikan di seluruh 4 dimensi. | Menyusun rencana portofolio layanan dan strategi tahunan; **bukan** mengeksekusi pengadaan komponen API. |
| **Improve** | Memastikan peningkatan berkelanjutan atas produk, layanan, dan praktik di seluruh aktivitas rantai nilai. | Evaluasi pasca-insiden kritis untuk memperbarui ambang batas sistem pemantauan (*monitoring*). |
| **Engage** | Titik interaksi utama dengan pemangku kepentingan eksternal/internal: memahami kebutuhan, menjalin transparansi, & menerima permintaan/keluhan. | **Pintu masuk awal** saat portal diseminasi data tumbang dan laporan pengguna diterima *Service Desk*; **bukan** *Plan* atau *Obtain/Build*. |
| **Design & Transition** | Memastikan produk/layanan baru atau yang diubah memenuhi ekspektasi pemangku kepentingan atas **kualitas, biaya, dan ketepatan waktu (*time-to-market*)**. | Menguji kestabilan patch di *staging* dan merancang arsitektur layanan sebelum rilis ke produksi. |
| **Obtain/Build** | Memastikan komponen layanan tersedia saat dan di tempat dibutuhkan serta memenuhi spesifikasi yang disepakati. | Mencakup **membeli/berlangganan komponen eksternal (*obtain*)** seperti API kependudukan kementerian lain maupun **membangun kode internal (*build*)**. |
| **Deliver & Support** | Memastikan layanan disampaikan dan didukung secara harian sesuai spesifikasi dan target SLA yang disepakati. | Memulihkan *node* cadangan saat trafik memuncak, menjalankan rilis produksi, serta memenuhi *Incident* & *Service Request*. |

#### Studi Kasus Alur Value Stream — Penanganan Major Incident Portal Inflasi
Ketika portal diseminasi statistik mengalami lonjakan trafik ekstrem hingga tumbang saat rilis inflasi:
1. Laporan pengguna masuk lewat interaksi di **Engage** (dibantu praktik *Service Desk*).
2. Tim operasional melakukan pemulihan cepat dengan mengaktifkan *node* cadangan di **Deliver & Support** (*Incident Management*).
3. Untuk solusi permanen, tim meminta perbaikan kebocoran memori ke tim pengembang di **Obtain/Build** (*Software Development*).
4. Patch diuji kestabilannya pada lingkungan *staging* di **Design & Transition** (*Service Validation & Testing*, *Change Enablement*).
5. Patch diterapkan ke produksi dan layanan berjalan kembali di **Deliver & Support** (*Deployment & Release*).
6. Pasca-pemulihan, mekanisme pemantauan kapasitas dievaluasi ulang pada aktivitas **Improve** (*Problem Management* & *Continual Improvement*).

> **Catatan Kritis:** SVC adalah peta 6 blok generik; rangkaian nomor 1 s.d. 6 di atas adalah satu **Value Stream** spesifik skenario insiden kritis yang dipicu oleh titik masuk **Engage**.

---

### 4. Empat Dimensi Manajemen Layanan & Faktor Eksternal PESTLE

Untuk menjaga keseimbangan layanan dan menghindari kegagalan sistemik (*blind spot*), seluruh komponen SVS dan layanan wajib mempertimbangkan **4 Dimensi ITIL 4** secara merata:

1. **Organizations & People:** Struktur organisasi, peran/tanggung jawab, budaya kerja, sistem komunikasi, dan **kompetensi SDM**. *Contoh kegagalan:* memindahkan seluruh sistem ke cloud tanpa melatih staf internal mengelola arsitektur cloud sehingga kehilangan kendali tata kelola.
2. **Information & Technology:** Informasi, pengetahuan, basis data, aplikasi, arsitektur integrasi API, dan infrastruktur pendukung (cloud, jaringan, otomasi).
3. **Partners & Suppliers:** Hubungan dengan penyedia pihak ketiga, desain kontrak pengadaan, strategi *multi-sourcing*, dan mekanisme pengawasan vendor. *Contoh kegagalan:* mengontrak satu vendor cloud dengan API tertutup (*proprietary*) **tanpa klausul *exit strategy* dan portabilitas data** memicu *vendor lock-in*.
4. **Value Streams & Processes:** Bagaimana berbagai bagian organisasi bekerja terintegrasi menciptakan nilai secara efisien tanpa duplikasi langkah. *Contoh keselarasan SPBE:* menghentikan usulan pembuatan aplikasi perkantoran/kearsipan baru yang duplikat dan mengarahkan penggunaan **Aplikasi Umum SPBE** secara berbagi pakai yang terhubung via **Sistem Penghubung Layanan (SPL)** sesuai **Perpres No. 95/2018** dan **Perpres No. 132/2022**.

Keempat dimensi di atas beroperasi di dalam lingkungan yang dipengaruhi **6 Faktor Eksternal PESTLE**:
- **Political (Politik):** Arah kebijakan transformasi digital nasional dan program prioritas instansi.
- **Economic (Ekonomi):** Ketersediaan anggaran APBN/DIPA dan risiko **lonjakan biaya berlangganan (*cost escalation*)** cloud jangka panjang.
- **Social (Sosial):** Literasi digital masyarakat dan kebiasaan pengguna daerah.
- **Technological (Teknologi):** Perkembangan cloud-native, AI, dan standar interoperabilitas.
- **Legal (Hukum/Regulasi):** Kewajiban kepatuhan regulasi, seperti **mandat penempatan data pada Pusat Data Nasional (PDN)**, kedaulatan data, dan pelindungan data pribadi.
- **Environmental (Lingkungan):** Efisiensi energi pusat data (*green computing*) dan risiko bencana alam.

---

### 5. Tujuh Guiding Principles ITIL 4 & Resolusi Konflik Antar-Prinsip

| No | Prinsip Panduan | Makna Praktis bagi Pranata Komputer | Contoh Pelanggaran di Kasus Ujian |
| :--- | :--- | :--- | :--- |
| 1 | **Focus on value** | Segala aktivitas harus bermuara pada nilai nyata bagi konsumen (*UX/CX*, *Utility*, dan *Warranty*). | Merilis antarmuka cepat namun mengabaikan keamanan data & SLA sehingga *Warranty* runtuh. |
| 2 | **Start where you are** | Ukur dan manfaatkan proses, sistem, serta data eksisting yang masih bernilai sebelum membangun dari nol. | Membuang seluruh modul portal tiket lama sejak minggu pertama tanpa audit fungsi yang masih efektif. |
| 3 | **Progress iteratively with feedback** | Kerja dibagi menjadi iterasi kecil (*MVP*) yang cepat dirilis untuk memperoleh umpan balik nyata pengguna. | Menahan rilis selama 18 bulan hingga 25 fitur selesai 100% (*Big Bang Waterfall*). |
| 4 | **Collaborate and promote visibility** | Bekerja lintas silo secara transparan dengan tujuan dan informasi yang terlihat bersama. | Tim infrastruktur, aplikasi, dan daerah menyembunyikan jadwal/progres selama proyek migrasi nasional. |
| 5 | **Think and work holistically** | Memandang layanan sebagai ekosistem utuh *end-to-end* lintas 4 dimensi dan antar-unit. | Merilis portal pengaduan berdiri sendiri yang terputus dari alur eskalasi daerah dan log keamanan SPBE. |
| 6 | **Keep it simple and practical** | Gunakan langkah minimum yang dibutuhkan untuk mencapai tujuan; buang proses tak bernilai tambah. | Menambah 5 lapis tanda tangan manual untuk permintaan reset kata sandi rutin. |
| 7 | **Optimize and automate** | Sederhanakan dan standarkan proses hingga efisien **terlebih dahulu**, baru lakukan otomasi. | Langsung membuat skrip otomasi di atas alur persetujuan tiket yang masih kacau (*automating waste*). |

#### Studi Kasus Konflik & Keseimbangan Prinsip di CAT
- **Konflik 1 — *Keep it simple and practical* vs *Think and work holistically*:** Demi mengejar kesederhanaan peluncuran portal pengaduan publik, tim pengembang hanya membuat formulir web minimal namun **memutus integrasi log keamanan SPBE, sinkronisasi portal Service Desk daerah, serta alur eskalasi**. Ini keliru: prinsip *Keep it simple* hanya boleh memangkas birokrasi tak berguna, **tidak boleh membuang integrasi wajib lintas sistem** yang dijaga oleh prinsip *Think and work holistically*.
- **Konflik 2 — Proyek Perombakan Total 18 Bulan:** Pimpinan proyek menginstruksikan penghapusan seluruh modul eksisting sejak minggu pertama (melanggar **Start where you are**) sekaligus melarang perilisan bertahap sebelum seluruh 25 fitur rampung dalam 18 bulan (melanggar **Progress iteratively with feedback**).

---

### 6. Taksonomi 34 Praktik Manajemen ITIL 4 (14 + 17 + 3)

ITIL 4 mengelompokkan 34 praktik ke dalam 3 kategori. **Perhatian khusus untuk CAT:** hafalkan batas pengelompokannya karena sangat sering dijadikan pengecoh!

#### A. General Management Practices (14 Praktik — diadaptasi dari manajemen bisnis umum)
1. **Architecture Management:** Menyusun prinsip teknologi jangka panjang, standar *blueprint* integrasi API, dan arsitektur makro (bisnis, data, aplikasi, teknologi).
2. **Continual Improvement:** Penyelarasan praktik & layanan terhadap kebutuhan bisnis yang terus berubah (*CIR* & *7-Step Model*).
3. **Information Security Management:** Melindungi kerahasiaan, integritas, ketersediaan (*CIA*), serta melakukan uji penetrasi & verifikasi enkripsi (standar BSSN/SPBE).
4. **Knowledge Management:** Pengelolaan informasi, dokumentasi, dan *KEDB* agar pengetahuan tersedia saat pengambilan keputusan.
5. **Measurement and Reporting:** Perancangan *CSF, Leading/Lagging KPI, Outcome vs Output*, serta pelaporan kinerja akurat.
6. **Organizational Change Management (OCM):** Mengelola sisi manusia dan budaya organisasi (pelatihan bertahap, pendampingan psikologis, agen perubahan, mengatasi resistensi)—**berbeda** dengan *Change Enablement*!
7. **Portfolio Management:** Menjamin bauran program, produk, dan investasi layanan yang tepat (termasuk mencegah duplikasi aplikasi vs Aplikasi Umum SPBE).
8. **Project Management:** Pengendalian ruang lingkup, jadwal, dan anggaran proyek transisi.
9. **Relationship Management:** Membina hubungan strategis dengan pemangku kepentingan tingkat taktis dan strategis.
10. **Risk Management:** Identifikasi, penilaian, dan mitigasi risiko organisasi.
11. **Service Financial Management:** Penganggaran, akuntansi biaya layanan, analisis *cost-justifiable availability*, dan pembebanan biaya.
12. **Strategy Management:** Perumusan arah sasaran korporat dan posisi layanan organisasi.
13. **Supplier Management:** Pengelolaan pemasok/vendor, kontrak, serta penyelarasan layanan pihak ketiga.
14. **Workforce and Talent Management:** Perencanaan kompetensi SDM jangka panjang, rekrutmen, dan pengembangan jalur karier pegawai (**bukan** manajemen resistensi adopsi satu aplikasi spesifik).

#### B. Service Management Practices (17 Praktik — khas manajemen layanan TI)
1. **Availability Management** *(Pilar Warranty & Service Assurance)*: Menjaga ketersediaan harian dan mengeliminasi *Single Point of Failure (SPOF)*.
2. **Business Analysis:** Menggali kebutuhan nyata pemangku kepentingan dan merumuskan persyaratan fungsional (**Utility**).
3. **Capacity and Performance Management** *(Pilar Warranty & Service Assurance)*: Memastikan sumber daya memenuhi beban puncak melalui *stress testing*, proyeksi pertumbuhan, dan *headroom*.
4. **Change Enablement:** Menilai risiko teknis/layanan, mengelola jadwal perubahan, dan mengotorisasi *Request for Change* (RFC).
5. **Incident Management:** Memulihkan layanan terganggu secepat mungkin.
6. **IT Asset Management (ITAM):** Mengelola nilai finansial, kontrak, lisensi, dan siklus hidup aset fisik/non-fisik.
7. **Monitoring and Event Management:** Mengamati komponen dan merespons *event* (*Informational, Warning, Exception*).
8. **Problem Management:** Menginvestigasi akar penyebab insiden (*reactive/proactive*) dan mengelola *Known Error/KEDB*.
9. **Release Management** *(Ingat: masuk Service Practice, BUKAN Technical Practice!)*: Menjadwalkan dan membuka ketersediaan fitur/layanan agar siap digunakan pelanggan.
10. **Service Catalogue Management:** Menjaga satu sumber informasi akurat tentang seluruh layanan aktif, pemilik layanan (*Service Owner*), dan SLA.
11. **Service Configuration Management:** Menjaga data atribut & relasi dependensi antar-*Configuration Item (CI)* di **CMDB**.
12. **Service Continuity Management (ITSCM)** *(Pilar Warranty & Service Assurance)*: Menjamin pemulihan bencana (*DRC failover*, *BIA*, *RTO/RPO*).
13. **Service Design:** Meramu spesifikasi layanan utuh yang menyeimbangkan **Utility, Warranty, dan 4 Dimensi** sebelum pembangunan (*dibantu Architecture Management & Business Analysis*).
14. **Service Desk:** Titik kontak tunggal (*SPOC*) untuk pelaporan insiden dan permintaan layanan.
15. **Service Level Management:** Menyepakati, memantau, dan meninjau target layanan bisnis (**SLA**) secara berkala bersama pelanggan.
16. **Service Request Management:** Menangani permintaan rutin pra-persetujuan berisiko rendah.
17. **Service Validation and Testing:** Menguji dan memvalidasi bahwa layanan baru/diubah memenuhi syarat *Utility* dan *Warranty* sebelum produksi.

#### C. Technical Management Practices (Hanya 3 Praktik — Wajib Hafal!)
1. **Deployment Management:** Memindahkan perangkat lunak, perangkat keras, atau komponen baru/berubah ke lingkungan produksi/staging/uji.
2. **Infrastructure and Platform Management:** Mengawasi dan mengelola fondasi infrastruktur fisik, virtual, jaringan, penyimpanan, dan platform cloud.
3. **Software Development and Management:** Merancang, menulis kode, menguji unit, dan memelihara aplikasi perangkat lunak.

> **Jebakan Paling Sering Muncul di CAT:**
> - **Release Management** = *Service Management Practice*; **Deployment Management** = *Technical Management Practice*.
> - **Information Security Management** & **Architecture Management** = *General Management Practice* (bukan *Technical*).
> - **Peran Perancangan Sistem:** *Architecture Management* (blueprint & standar API makro) → *Business Analysis* (menggali kebutuhan *Utility*) → *Service Design* (merancang paket utuh *Utility + Warranty + 4 Dimensi*).

---

### 7. Service Portfolio, Katalog Layanan, SLA/OLA/UC, Watermelon SLA & SIAM

#### A. Struktur Service Portfolio
1. **Service Pipeline:** Layanan yang masih dalam tahap konsep, perancangan, atau pembangunan (*belum aktif* bagi pengguna).
2. **Service Catalog:** Layanan yang **sudah aktif beroperasi (*live*)** atau siap dipesan pelanggan. Terbagi menjadi dua sudut pandang:
   - **Business / Customer Service Catalog:** Tampilan berorientasi bisnis yang dipahami pengguna (nama layanan, manfaat bisnis, cara pemesanan, jam layanan, target SLA), menyembunyikan kerumitan teknis.
   - **Technical / Supporting Service Catalog:** Tampilan bagi tim TI internal yang memetakan layanan pendukung teknis, dependensi komponen, server, basis data, dan tim pengampu.
3. **Retired Services:** Layanan yang telah dinonaktifkan/dipensiunkan namun arsipnya tetap dicatat untuk jejak audit.

#### B. Hierarki Kontrak Tingkat Layanan & Syarat SMART
- **SLA (*Service Level Agreement*):** Kontrak resmi antara penyedia layanan TI dan **pelanggan/unit bisnis eksternal**. Jenis SLA:
  - *Service-based SLA:* satu kesepakatan berlaku sama bagi semua pengguna suatu layanan (misal Email Dinas).
  - *Customer-based SLA:* satu kontrak mencakup berbagai layanan khusus untuk satu kelompok pelanggan tertentu (misal unit teknis Sensus).
  - *Multi-level SLA:* berjenjang dari tingkat korporat (aturan umum instansi), tingkat pelanggan, hingga tingkat layanan spesifik.
  - Klausa SLA wajib dirumuskan **SMART** (*Specific, Measurable, Achievable, Relevant, Time-bound*)—hindari frasa ambigu seperti *"portal harus selalu cepat"*.
- **OLA (*Operational Level Agreement*):** Kesepakatan internal antar-tim di dalam organisasi TI (misal *Service Desk* ke Tim Infrastruktur, atau Infrastruktur ke DBA) guna menopang pencapaian SLA.
- **UC (*Underpinning Contract*):** Kontrak formal yang mengikat secara hukum antara organisasi TI dan **pemasok/vendor eksternal** (misal penyedia ISP, vendor cloud publik, atau pemelihara aplikasi).

> **Aturan Emas Desain Kontrak:** Jika alur pemulihan bekerja secara berurutan (seri), maka `Total OLA + UC + Waktu Verifikasi Akhir` **wajib lebih kecil atau sama dengan target SLA**. Jika jumlah batas OLA + UC sudah melampaui SLA, pelanggaran kontrak pasti terjadi secara sistemik meskipun tidak ada satu tim pun yang melanggar OLA/UC-nya sendiri!

#### C. Watermelon SLA Effect
Terjadi ketika laporan metrik internal tampak **hijau** di permukaan (misal *"Kepatuhan SLA 96%"* atau *"Server Uptime 99,9%"*), namun pengalaman nyata pengguna di dalam justru **merah** (sering gagal kirim data, tiket terbengkalai 14 hari lewat manipulasi status *Pending User*, atau tiket ditutup paksa). Solusinya adalah mengombinasikan metrik teknis dengan **Outcome Metric**, **CSAT pasca-tiket**, dan audit **Ticket Aging bruto**.

#### D. Supplier Management & Kerangka SIAM (Multi-Vendor Governance)
Dalam *Supplier Management*, pemasok dikelompokkan menurut nilai strategis dan risiko komponennya:
- **Strategic:** Pemasok layanan inti berisiko tinggi dan sangat spesifik (misal penyedia Cloud PDN/jaringan *backbone* nasional).
- **Tactical:** Mitra komersial penting dengan alternatif pasar moderat (misal konsultan pengembangan sistem).
- **Operational:** Penyedia layanan rutin berulang (misal pemeliharaan perangkat kantor).
- **Commodity:** Pemasok barang/jasa standar yang mudah diganti (misal pengadaan kabel atau ATK TI).

Ketika ekosistem layanan dijalankan banyak vendor sekaligus (misal Vendor A mengelola jaringan WAN, Vendor B menyediakan cloud, dan Vendor C memelihara aplikasi), risiko terbesar adalah saling lempar kesalahan (*finger-pointing*) saat terjadi pelambatan sistem. Metodologi modern untuk mengatasinya adalah **SIAM (*Service Integration and Management*)**:
- Membentuk lapisan **Service Integrator** tunggal (dijalankan oleh tim internal atau pihak independen di bawah kendali pelanggan, bukan salah satu vendor operasional agar bebas konflik kepentingan).
- Menyeragamkan proses antarmuka tiket, CMDB, eskalasi lintas pemasok, dan tata kelola **end-to-end SLA** sehingga pelanggan tetap menikmati satu **Single Point of Contact (SPOC)** tanpa harus mendiagnosis vendor mana yang bersalah.
MD,
            'key_points' => [
                'Utility = Fit for purpose (fungsionalitas apa yang dilakukan); Warranty = Fit for use (availability, kapasitas, kontinuitas, keamanan)',
                '5 Komponen SVS ITIL 4: Governance (EDM), Guiding Principles, Service Value Chain (SVC), Practices, Continual Improvement',
                'SVC adalah model generik 6 aktivitas; Value Stream adalah alur urutan spesifik skenario (umumnya masuk via Engage)',
                'Obtain/Build mencakup pengadaan komponen/API pihak ketiga (obtain) maupun pembangunan kode internal (build)',
                '4 Dimensi (Org & People, Info & Tech, Partners & Suppliers, Value Streams & Processes) dipengaruhi 6 faktor eksternal PESTLE (mis. Legal PDN & Economic biaya cloud)',
                'Keep it simple and practical tidak boleh memutus integrasi keamanan/eskalasi wajib yang dijaga prinsip Think and work holistically',
                'Hanya 3 Technical Management Practices di ITIL 4: Deployment Management, Infrastructure & Platform Management, Software Development & Management (Release masuk Service Practice!)',
                'Change Enablement (Service) mengesahkan RFC teknis; Organizational Change Management / OCM (General) mengelola adopsi manusia & resistensi budaya',
                'SIAM menggunakan Service Integrator tunggal untuk menyelaraskan alur tiket dan SLA end-to-end pada ekosistem multi-vendor tanpa memecah SPOC Service Desk',
            ],
        ],
        [
            'slug' => 'incident-problem-change-dan-iso-20000',
            'title' => 'Incident, Problem, Change Enablement, Service Desk & ISO/IEC 20000',
            'summary_md' => 'Panduan tuntas operasional harian dan tata kelola standar internasional: **Service Desk** (topologi, *Swarming*, *Shift-Left*, *Net FCR*), **Monitoring & Event Management**, **Incident vs Problem (Proaktif/Reaktif & KEDB)**, **Change Enablement vs Release vs Deployment** (*Blue-Green/Canary*, delegasi *Change Authority* CI/CD), **ITAM vs CMDB/CI**, **7 Langkah CI & CIR**, **ISO/IEC 20000-1:2018 (HLS PDCA & Klausul 8.2.3–10.2)**, serta **FitSM-0..5 & 14 Proses**.',
            'detail_md' => <<<'MD'
### 1. Service Desk (SPOC), Model Dukungan & Tata Kelola Metrik

**Service Desk** adalah titik kontak tunggal (**SPOC — *Single Point of Contact***) antara penyedia layanan dan pengguna untuk melaporkan *Incident* maupun mengajukan *Service Request*.

#### A. Empat Topologi Service Desk & Model Swarming
| Model Service Desk | Karakteristik Utama | Kapan Tepat Dipilih |
| :--- | :--- | :--- |
| **Local Service Desk** | Tim berada di lokasi fisik yang sama dengan pengguna. | Lingkungan khusus berkeamanan tinggi atau butuh pendampingan fisik langsung. |
| **Centralized Service Desk** | Satu pusat kendali terpadu menangani seluruh permintaan organisasi. | Efisiensi biaya triase dan konsistensi standar proses terpusat. |
| **Virtual Service Desk** | Agen tersebar di berbagai wilayah namun terhubung pada satu sistem tiket/antrean cloud terpadu. | Organisasi tersebar di ratusan wilayah seperti **BPS (514 kabupaten/kota)** agar layanan terasa lokal tanpa duplikasi pusat tiket. |
| **Follow-the-Sun** | Serah terima operasional antar-zona waktu lintas benua. | Dukungan global 24/7 menggunakan jam kerja lokal masing-masing zona waktu. |

- **Tiered Support vs Swarming:** Model tradisional mengandalkan eskalasi berjenjang (*Tier 0* self-service → *Tier 1* triase awal → *Tier 2* spesialis infrastruktur/aplikasi → *Tier 3* pengembang/vendor). Pendekatan modern **Swarming** mengganti ping-pong eskalasi kaku dengan mengumpulkan spesialis relevan sejak awal ke satu ruang kolaborasi untuk mendiagnosis kasus kompleks secara bersama-sama, sehingga mempercepat resolusi dan mentransfer pengetahuan.
- **Shift-Left Strategy:** Memindahkan penyelesaian masalah ke titik terdekat dengan pengguna (dari Tier 2/3 ke Tier 1, atau dari Tier 1 ke *Self-Service* Tier 0) dengan membekali agen lini depan menggunakan artikel **Knowledge Management / KEDB** dan *runbook* teruji.

#### B. Jebakan Metrik Service Desk (Goodhart's Law & SLA Pause Abuse)
- **FCR (*First Contact Resolution*) vs Net FCR:** *FCR* mengukur persentase tiket yang tuntas di kontak pertama tanpa eskalasi. Jika FCR dijadikan target bonus tunggal tanpa kontrol, terjadi **Goodhart's Law** (agen menutup paksa tiket sebelum masalah beres sehingga *Reopen Rate* dan volume tiket baru melonjak). Solusinya ialah **Net/Effective FCR** (tiket hanya dihitung FCR jika tidak dibuka ulang dalam jendela misal 7 hari) yang dipasangkan dengan audit kualitas dan **CSAT**.
- **Manipulasi Status *Pending User* & *Ticket Splitting*:** Mengalihkan tiket ke status *Pending User* dengan pertanyaan tidak relevan semata-mata untuk menghentikan jam (*pause timer*) SLA, lalu memaksa pelapor membuka tiket baru, menghasilkan ilusi SLA 96% (*Watermelon Effect*). Kontrol wajib: syarat ketat kapan status *Pending* sah dipakai, pemantauan **Ticket Aging bruto** (usia kalender total termasuk masa *Pending*), serta larangan penutupan sepihak tanpa konfirmasi atau aturan kontak terdokumentasi.

---

### 2. Monitoring and Event Management

**Monitoring** mengamati komponen dan layanan secara berkelanjutan guna merekam perubahan status, sedangkan **Event Management** mengklasifikasikan, menyaring, mengorelasikan, dan menentukan respons tepat atas *event* yang terdeteksi.

| Klasifikasi Event | Arti Operasional | Respons yang Tepat |
| :--- | :--- | :--- |
| **Informational** | Operasi berjalan normal (misal pengguna login, backup harian berhasil, layanan mulai aktif). | Dicatat di log untuk jejak audit dan analisis kapasitas tanpa memicu alarm. |
| **Warning** | Sistem mendekati ambang batas atau mengalami kondisi tak lazim namun layanan belum gagal (misal CPU mencapai 82% saat tugas *batch* sinkronisasi tengah malam). | **Terapkan korelasi & supresi terjadwal** jika sesuai pola *batch* rutin agar Service Desk terhindar dari kebisingan alarm (*alert fatigue*); tindak lanjuti jika terus berlanjut di luar jadwal normal. |
| **Exception** | Kegagalan nyata komponen/layanan atau pelanggaran serius (misal daemon basis data utama mati dan memutus akses pengguna). | **Wajib segera memicu tiket Incident otomatis** atau skrip pemulihan darurat tanpa menunggu laporan manual pengguna. |

---

### 3. Incident Management vs Service Request Management

- **Incident Management:** Menangani gangguan tak terencana atau penurunan kualitas layanan dengan target **pemulihan secepat mungkin**.
  - **Prioritas Objektif (`Impact × Urgency`):** *Impact* mengukur luas dampak bisnis/jumlah pengguna/kegagalan *failover*; *Urgency* mengukur seberapa cepat pemulihan dibutuhkan sebelum tenggat bisnis terlampaui. Prioritas tidak boleh didasarkan pada jabatan pelapor (*VIP bias*, misal mendahulukan printer satu pejabat di atas hilangnya redundansi *standby node* basis data nasional!).
  - **Eskalasi Fungsional vs Hierarkis:** **Eskalasi Fungsional** memindahkan insiden secara horizontal/teknis ke tim yang memiliki keahlian lebih spesifik (misal Service Desk → DBA). **Eskalasi Hierarkis** melaporkan insiden secara vertikal ke tingkat manajemen lebih tinggi saat batas SLA terancam terlanggar atau dibutuhkan otoritas keputusan bisnis/krisis (*Major Incident*).
- **Service Request Management:** Menangani permintaan layanan rutin yang sudah disepakati, berisiko rendah, dan terstandar (pembuatan akun enumerator baru untuk survei bulan depan, reset kata sandi, akses folder berbagi, atau pemesanan VM pengujian dari template pra-otorisasi).

---

### 4. Problem Management, Teknik RCA & KEDB

**Problem** adalah akar penyebab atau potensi penyebab dari satu atau lebih insiden.

#### A. Proactive vs Reactive Problem Management
- **Reactive Problem Management:** Dipicu **setelah** terjadinya satu *Major Incident* atau pola beberapa insiden serupa yang berulang.
- **Proactive Problem Management:** Menganalisis **tren log sistem, telemetri, atau buletin keamanan/bug vendor** untuk menemukan dan membereskan potensi cacat **sebelum satu pun insiden menimpa pengguna**.

#### B. Tiga Fase Problem Management & Teknik RCA
1. **Problem Identification:** Mendeteksi potensi masalah dari tren insiden, log, atau advisori vendor.
2. **Problem Control:** Melakukan investigasi **Root Cause Analysis (RCA)** memakai teknik seperti **5-Whys**, **Diagram Ishikawa (*Fishbone Diagram*)** (memetakan 4 akar faktor: *Manusia, Proses, Teknologi, Lingkungan*), *Kepner-Tregoe*, serta analisis kronologis, lalu merumuskan solusi sementara (**Workaround**).
3. **Error Control:** Setelah akar penyebab teridentifikasi namun perbaikan permanen belum diterapkan (misal karena menunggu anggaran kuartal depan), catatan berstatus **Known Error** dan disimpan bersama *workaround*-nya ke **Known Error Database (KEDB)**.

> **Jebakan Ujian CAT:** Jangan pernah menutup tiket *Problem* sebagai *Resolved* hanya karena *workaround* sudah ditemukan! Selama perbaikan permanen belum terpasang di produksi, catatan tetap berstatus **Known Error** di KEDB dan terus ditinjau biaya-manfaatnya dalam fase **Error Control**.

---

### 5. Change Enablement, Release, Deployment & Service Continuity

#### A. Tiga Jenis Perubahan & Delegasi Change Authority
ITIL 4 mengubah nama *Change Management* menjadi **Change Enablement** untuk menegaskan perannya memperlancar pengiriman nilai secara aman, bukan menciptakan birokrasi penghambat.

| Tipe Perubahan | Sifat & Risiko | Mekanisme Otorisasi | Contoh Kasus |
| :--- | :--- | :--- | :--- |
| **Standard Change** | Rutin, teruji, berisiko rendah, prosedur baku. | **Pra-otorisasi** (sering dieksekusi lewat portal *Service Request* tanpa rapat CAB). | Pemesanan VM uji via template resmi; penambahan RAM sesuai katalog standar. |
| **Normal Change** | Non-rutin; butuh penilaian dampak, biaya, & risiko. | **Change Authority** (dapat berupa rapat **CAB** untuk risiko tinggi, atau **didelegasikan** lewat *peer-review* & *automated testing gates* di pipeline CI/CD untuk risiko rendah-menengah). | Perubahan skema indeks/partisi tabel produksi 4 TB (CAB); perbaikan bug mikroservis harian (otorisasi terdelegasi CI/CD). |
| **Emergency Change** | Kritis mendesak (memulihkan *Major Incident* atau tambalan celah keamanan aktif). | Otorisasi dipercepat oleh **ECAB (*Emergency CAB*)** atau delegasi darurat; dokumentasi dapat dilengkapi pasca-eksekusi. | Menambal celah RCE kritis pada firewall utama yang sedang dieksploitasi aktif. |

- **Change Schedule** (dulu *Forward Schedule of Change / FSC*): Kalender terpusat seluruh perubahan terjadwal untuk mencegah tabrakan perubahan dan memberi visibilitas kepada Service Desk.
- **Post-Implementation Review (PIR):** Tinjauan pasca-implementasi untuk menilai apakah perubahan berhasil mencapai tujuan tanpa memicu efek samping atau insiden baru.
- **Change Enablement vs OCM:** *Change Enablement* (*Service Practice*) menilai dampak teknis dan mengesahkan *Request for Change (RFC)*; **Organizational Change Management / OCM** (*General Practice*) mengelola kesiapan manusia, komunikasi, agen perubahan daerah, serta mengatasi resistensi pengguna.

#### B. Pemisahan Deployment Management vs Release Management & Strategi Rilis
- **Deployment Management (*Technical Practice*):** Mengunggah, memasang, dan mengonfigurasi paket kode/komponen ke lingkungan target—**termasuk saat fitur masih disembunyikan (*dark launch*) lewat *feature toggle***.
- **Release Management (*Service Practice*):** Mengoordinasikan kesiapan bisnis, panduan pengguna, serta kesiapan Helpdesk, lalu **membuka akses fitur** agar resmi dapat dipakai pelanggan.

| Strategi Deployment / Release | Cara Kerja | Keunggulan & Risiko Utama |
| :--- | :--- | :--- |
| **Blue-Green Deployment** | Menjalankan dua lingkungan produksi identik (*Blue* versi lama, *Green* versi baru); trafik dialihkan lewat router/load balancer. | Memungkinkan **instant rollback** dalam hitungan detik bila terjadi galat tanpa merusak lingkungan lama. |
| **Canary Release** | Membuka fitur baru lebih dulu hanya untuk sebagian kecil pengguna atau provinsi percontohan. | Membatasi **blast radius** dampak kegagalan sebelum peluncuran nasional ke 34 provinsi. |
| **In-Place Rolling Upgrade** | Memperbarui biner aplikasi secara bergiliran pada satu klaster yang sama. | Hemat infrastruktur, namun *rollback* lambat jika terjadi perubahan skema database/sesi. |
| **Big Bang Cutover** | Mematikan versi lama dan mengganti seluruh sistem serentak sekaligus. | Risiko sangat tinggi; gangguan melumpuhkan layanan nasional tanpa jalur balik cepat. |
| **Shadow Traffic** | Menyalin trafik produksi secara pasif ke versi baru di latar belakang. | Baik untuk uji beban realistis tanpa dampak ke pengguna, namun belum merilis fitur aktif. |

#### C. Service Validation & Service Continuity Management (ITSCM)
- **Service Validation and Testing:** Memastikan produk/layanan baru atau berubah memenuhi kriteria penerimaan *Utility* dan *Warranty* sebelum diizinkan tayang di produksi.
- **Service Continuity Management (ITSCM):** Dimulai dari **Business Impact Analysis (BIA)** untuk memetakan fungsi bisnis kritis dan menentukan dua target pemulihan:
  - **RPO (*Recovery Point Objective*):** Batas maksimal kehilangan data akibat bencana yang masih dapat ditoleransi (ditentukan oleh frekuensi pencadangan/replikasi, misal *log shipping* tiap 15 menit menghasilkan RPO 15 menit).
  - **RTO (*Recovery Time Objective*):** Batas maksimal durasi waktu henti dari saat bencana terjadi hingga layanan terverifikasi siap beroperasi kembali (mencakup deteksi/deklarasi, aktivasi VM DRC, *restore/promosi* DB, *replay log*, dan verifikasi fungsional).

---

### 6. IT Asset Management (ITAM) vs Service Configuration Management (CMDB/CMS)

Kedua praktik ini sering dikira sama karena sama-sama mencatat komponen TI, padahal sudut pandangnya berbeda tajam:

| Dimensi | IT Asset Management (ITAM) | Service Configuration Management (CMDB / CMS) |
| :--- | :--- | :--- |
| **Fokus Utama** | Nilai **finansial**, kepemilikan, penyusutan, kontrak, garansi, kepatuhan **lisensi perangkat lunak (SAM)**, dan penghapusan (*disposal*). | Atribut teknis **Configuration Item (CI)** serta **peta relasi dependensi antar-komponen** penopang layanan. |
| **Pengguna Utama** | Tim pengadaan, keuangan, audit lisensi, pengelola barang milik negara (BMN). | *Incident, Problem, Change Enablement* (analisis dampak perubahan), dan *Service Design*. |
| **Contoh Entitas Khas** | 300 unit kabel patch & mouse tersegel di gudang perlengkapan (*Asset Register*), faktur sewa lisensi SaaS. | Dokumen kebijakan target SLA, konfigurasi virtual mikroservis, relasi `Portal → API → Server DB → Switch Inti`. |

> **Kaidah Emas Ujian CAT:** *"Tidak semua Asset adalah CI, dan tidak semua CI adalah Asset."* Stok barang baru di gudang belum masuk CMDB karena tidak berdampak pada layanan aktif (hanya menimbulkan *noise* data); sebaliknya dokumen kebijakan SLA atau konfigurasi mikroservis virtual tanpa nilai beli fisik tetap wajib menjadi **CI** di CMDB agar dikendalikan lewat *Change Enablement*.

---

### 7. Continual Improvement (7 Langkah), CIR & Pengukuran Kinerja

#### A. Tujuh Langkah Continual Improvement Model ITIL 4
1. **What is the vision?** (Menyelaraskan inisiatif perbaikan dengan visi dan misi bisnis organisasi).
2. **Where are we now?** (Mengukur kondisi *baseline* objektif saat ini melalui asesmen dan metrik aktual).
3. **Where do we want to be?** (Menetapkan target terukur spesifik dan faktor keberhasilan).
4. **How do we get there?** (Menyusun rencana aksi perbaikan yang realistis).
5. **Take action** (Mengeksekusi rencana aksi perubahan/perbaikan di produksi).
6. **Did we get there?** *(Sering dilupakan!)* Memverifikasi bukti metrik aktual pasca-eksekusi (apakah *MTTR* benar turun dan *CSAT* naik?), **bukan mengklaim sukses hanya karena alat/skrip sudah terpasang**.
7. **How do we keep the momentum going?** *(Sering dilupakan!)* Melembagakan perubahan menjadi SOP, praktik budaya rutin, dan membagikan keberhasilan agar organisasi tidak kembali ke kebiasaan lama.

#### B. Continual Improvement Register (CIR)
**CIR** adalah basis data/daftar terstruktur untuk menampung, menilai, dan memprioritaskan seluruh ide perbaikan berdasarkan **Matriks Value/Impact vs Effort/Cost**:
- **Prioritas Utama:** Gabungan **Quick Wins** (*nilai operasional tinggi, usaha rendah*, misal otomasi reset kata sandi SSO yang memangkas 30% tiket Tier 1) dan **Strategic / High-Risk Mitigation** (*nilai & mitigasi risiko tinggi, usaha moderat*, misal optimasi kueri pencegah *Major Incident* bulanan).
- **Prioritas Terbawah:** Inisiatif berdampak operasional rendah (misal sekadar mengganti ikon/warna dasbor atau proyek besar perombakan estetika intranet berita).

---

### 8. ISO/IEC 20000-1:2018 (SMS Berbasis HLS PDCA & Seri Standar)

**ISO/IEC 20000** adalah standar internasional resmi untuk **Service Management System (SMS)**. Hanya **ISO/IEC 20000-1** yang berisi persyaratan wajib (*requirements*) untuk **sertifikasi organisasi**.

#### A. Seri Standar ISO/IEC 20000
- **ISO/IEC 20000-1:** Persyaratan wajib (*Requirements*) pembangunan, pengoperasian, dan sertifikasi SMS.
- **ISO/IEC 20000-2:** Panduan penerapan (*Guidance on the application of service management systems*).
- **ISO/IEC 20000-3:** Panduan definisi ruang lingkup dan aplikabilitas (*Guidance on scope definition and applicability*).
- **ISO/IEC 20000-10:** Konsep dan kosakata (*Concepts and vocabulary*).

#### B. Pemetaan High-Level Structure (HLS / Annex SL) & Siklus PDCA

| Fase PDCA | Klausul ISO/IEC 20000-1:2018 | Cakupan Inti & Titik Rawan Audit |
| :--- | :--- | :--- |
| **Plan** | **4. Context of the Organization** | Isu internal/eksternal, pemangku kepentingan, batas ruang lingkup SMS. |
| **Plan** | **5. Leadership** | Komitmen pimpinan puncak, kebijakan manajemen layanan, penetapan otoritas & peran. |
| **Plan** | **6. Planning** | Risiko & peluang SMS, sasaran manajemen layanan, perencanaan SMS. |
| **Plan** | **7. Support of the SMS** | Sumber daya, kompetensi SDM, kesadaran, komunikasi, *documented information* (pengetahuan & rekaman). |
| **Do** | **8. Operation of the SMS** | Eksekusi operasional layanan harian (*8.1–8.7*, dirinci pada tabel subklausul di bawah). |
| **Check** | **9. Performance Evaluation** | **9.1** Pemantauan/pengukuran; **9.2 Internal Audit** (pemeriksaan objektif independen atas kesesuaian SMS); **9.3 Management Review** (tinjauan manajemen puncak atas kecukupan, kesesuaian, & keselarasan strategis SMS); **9.4** Service Reporting. |
| **Act** | **10. Improvement** | **10.1** Ketidaksesuaian & tindakan korektif (*corrective action*); **10.2** Peningkatan berkelanjutan (*continual improvement*). |

#### C. Subklausul Kunci Operasional (Klausul 8) yang Wajib Dikuasai di CAT
- **Klausul 8.2.3 (*Control of parties involved in the service lifecycle*):** Organisasi boleh mengalihdayakan eksekusi infrastruktur atau *Service Desk Tier 1* kepada vendor cloud/pihak ketiga, **tetapi akuntabilitas atas kesesuaian SMS TIDAK DAPAT dialihdayakan**. Organisasi wajib mendefinisikan antarmuka, menetapkan persyaratan, serta memantau dan mengevaluasi kinerja pihak lain tersebut (sertifikat ISO 9001 vendor atau klausul denda komersial tidak menggugurkan kewajiban ini!).
- **Klausul 8.2.4 – 8.2.6:** *Service Catalogue Management* (**8.2.4**), *Asset Management* (**8.2.5**), dan *Configuration Management / CMDB* (**8.2.6**).
- **Klausul 8.3 (*Relationship and Agreement*):** **8.3.2** *Business Relationship Management*, **8.3.3** *Service Level Management* (evaluasi SLA operasional rutin bersama pelanggan—berbeda dengan Audit Internal 9.2 dan *Management Review* 9.3!), dan **8.3.4** *Supplier Management*.
- **Klausul 8.4 (*Supply and Demand*):** **8.4.1** *Budgeting and Accounting for Services*, **8.4.2** *Demand Management*, dan **8.4.3** *Capacity Management*.
- **Klausul 8.5 (*Service Design, Build and Transition*):** **8.5.1** *Change Management* (RFC s.d. otorisasi), **8.5.2** *Service Design and Transition*, dan **8.5.3** *Release and Deployment Management*.
- **Klausul 8.6 (*Resolution and Fulfilment*):** **8.6.1** *Incident Management*, **8.6.2** *Service Request Management*, dan **8.6.3** *Problem Management*.
- **Klausul 8.7 (*Service Assurance*):** **8.7.1** *Service Availability Management*, **8.7.2** *Service Continuity Management*, dan **8.7.3** *Information Security Management*.

---

### 9. Standar FitSM (Lightweight ITSM) — Seri Dokumen, Peran & 14 Proses

**FitSM** adalah standar manajemen layanan TI ringan (*lightweight*), terbuka (PDF gratis), dan kompatibel penuh dengan **ISO/IEC 20000-1** sehingga ideal sebagai pijakan awal transformasi ITSM instansi pemerintah.

#### A. Keluarga Dokumen FitSM (FitSM-0 s.d. FitSM-5)
- **FitSM-0 (*Overview and Vocabulary*):** Gambaran umum dan kamus definisi istilah standar.
- **FitSM-1 (*Requirements*):** Persyaratan wajib bergaya auditable dengan kata kunci **SHALL** — terdiri dari **General Requirements (GR1–GR7)** dan **Process-Specific Requirements (PR1–PR14)**.
- **FitSM-2 (*Objectives and Activities*):** Tujuan setiap proses, aktivitas penyiapan awal (*initial setup*), dan aktivitas berkelanjutan (*ongoing*) untuk 14 proses.
- **FitSM-3 (*Role Model*):** Deskripsi standar peran tata kelola SMS, layanan, proses, dan penanganan kasus.
- **FitSM-4 (*Templates and Samples*):** Templat siap pakai (misal templat SLA, Katalog Layanan, Kebijakan SMS, dan daftar periksa).
- **FitSM-5 (*Selected Implementation Guides*):** Panduan implementasi tematik pilihan.

#### B. Hierarki Peran FitSM-3 (Sangat Sering Diuji di CAT!)
| Peran FitSM-3 | Lingkup Akuntabilitas | Tanggung Jawab Khas |
| :--- | :--- | :--- |
| **SMS Owner** | Keseluruhan SMS organisasi | Pimpinan puncak yang mengesahkan kebijakan dan sumber daya SMS secara keseluruhan. |
| **SMS Manager** | Pengelolaan SMS sehari-hari | Mengoordinasikan implementasi, audit, dan pelaporan lintas seluruh proses SMS. |
| **Service Owner** | Satu layanan TI spesifik *end-to-end* | Menjamin layanan memenuhi SLA pelanggan dari perencanaan hingga pensiun. |
| **Process Owner** | Desain & efektivitas **satu proses** (misal *Problem Management*) | Memastikan desain alur proses selaras kebijakan, menyetujui perubahan rancangan, dan mengevaluasi KPI efektivitas proses. |
| **Process Manager** | Operasi harian **satu proses** | Mengatur jadwal investigasi, mengalokasikan analis, memantau kepatuhan prosedur harian, dan melapor ke *Process Owner*. |
| **Case Owner** | **Satu tiket/kasus spesifik** (misal tiket `PRB-045`) | Mengawal penyelesaian satu kasus Insiden, Permintaan, Masalah, atau Perubahan dari dibuka hingga ditutup. |

#### C. 14 Proses Inti FitSM & Tiga Penggabungan Khasnya
Untuk menjaga keringkasan menjadi 14 proses, FitSM **menggabungkan 3 pasangan proses** yang di ITIL 4 terpisah:
1. **ISRM (*Incident and Service Request Management*):** Menggabungkan penanganan insiden + permintaan layanan standar.
2. **RDM (*Release and Deployment Management*):** Menggabungkan perencanaan rilis + eksekusi teknis *deployment*.
3. **SACM (*Service Availability and Continuity Management*):** Menggabungkan ketersediaan harian + rencana pemulihan bencana.

Sebelas proses lainnya berdiri sendiri: **SPM** (*Service Portfolio Management* — sekaligus menaungi katalog), **SLM** (*Service Level Management*), **SRM** (*Service Reporting Management*), **CAPM** (*Capacity Management*), **ISM** (*Information Security Management*), **CRM** (*Customer Relationship Management*), **SUPPM** (*Supplier Management*), **PM** (*Problem Management*), **CONFM** (*Configuration Management*), **CHM** (*Change Management*), dan **CSI** (*Continual Service Improvement*).
MD,
            'key_points' => [
                'Virtual Service Desk menghubungkan agen antar-daerah dalam satu antrean terpadu; Swarming mengganti eskalasi bertingkat kaku lewat kolaborasi lintas keahlian',
                'Target FCR tunggal memicu Goodhart’s Law (penutupan prematur & reopen naik); pasangkan dengan Net FCR, CSAT, Ticket Aging bruto, dan audit status Pending User',
                'Event Management menyaring Informational, mengorelasikan/mensupresi Warning terjadwal agar bebas alert fatigue, dan memicu Incident otomatis pada Exception',
                'Proactive Problem Management menganalisis tren log & buletin vendor sebelum insiden terjadi; masalah dengan akar jelas tanpa perbaikan permanen berstatus Known Error di KEDB (Error Control)',
                'Change Authority pada Normal Change dapat didelegasikan via peer-review & uji otomatis CI/CD; Emergency Change diputus cepat oleh ECAB',
                'Deployment (Technical Practice) memindahkan paket kode ke target (termasuk dark launch feature toggle); Release (Service Practice) membuka fitur siap pakai bagi pengguna',
                'Blue-Green Deployment memungkinkan instant rollback; Canary Release membatasi blast radius ke kelompok pengguna terbatas',
                'ITAM mengelola nilai finansial, kontrak, dan lisensi aset (termasuk stok gudang); CMDB memetakan atribut & relasi CI (termasuk dokumen SLA & layanan virtual)',
                'Dua langkah penutup 7-Step CI Model setelah Take Action: (6) Did we get there? (verifikasi metrik outcome) dan (7) How do we keep the momentum going? (pelembagaan SOP)',
                'ISO/IEC 20000-1 Klausul 8.2.3: eksekusi boleh dialihdayakan ke vendor cloud, tetapi akuntabilitas SMS tetap milik instansi; 9.2 Internal Audit, 9.3 Management Review, 8.3.3 SLM',
            ],
        ],
        [
            'slug' => 'studi-kasus-sla-availability-dan-siams',
            'title' => 'Studi Kasus Availability, SLA Cascade, MTBF/MTTR & Diagnostik Layanan',
            'summary_md' => 'Latihan tuntas studi kasus hitung dan analisis diagnostik layanan TI yang paling sering muncul pada soal HOTS SKB CAT Pranata Komputer: **Availability & Maintenance Overrun**, **Custom AST**, **Sisa Downtime Budget**, **Seri vs Paralel Active-Active**, **Cost-Justifiable Availability**, **MTBF/MTRS/MTBSI vs MTTR**, **SLA–OLA–UC Cascade**, **Manipulasi Pending/FCR & Shift-Left Backlog**, **Headroom IOPS & Connection Pool Bottleneck**, serta **RPO/RTO DRP Drill**.',
            'detail_md' => <<<'MD'
### Studi Kasus 1 — Availability dengan Custom AST & Maintenance Overrun

#### Kasus 1A: Layanan 24/7 dengan Kelebihan Waktu Pemeliharaan (*Maintenance Overrun*)
Sebuah portal pengumpulan data sensus dijadwalkan beroperasi 24 jam/hari selama 30 hari (`720 jam kalender`). Kontrak SLA menyepakati jendela pemeliharaan terencana di luar *Agreed Service Time (AST)* sebesar `20 jam/bulan`. Pada bulan berjalan, pemeliharaan terencana memakan waktu aktual `25 jam` dan terjadi dua gangguan tak terencana berdurasi total `9 jam`.

**Langkah Penyelesaian:**
1. **Hitung AST efektif:** `720 jam kalender − 20 jam jendela pemeliharaan disepakati = 700 jam`.
2. **Hitung kelebihan waktu pemeliharaan (*Maintenance Overrun*):** `25 jam aktual − 20 jam jendela disepakati = 5 jam`. Kelebihan `5 jam` ini **wajib dihitung sebagai downtime pelanggaran SLA**.
3. **Hitung Total Downtime SLA:** `5 jam (overrun) + 9 jam (gangguan tak terencana) = 14 jam`.
4. **Hitung Availability aktual:**
   `Availability = ((700 − 14) / 700) × 100% = (686 / 700) × 100% = 98,00%`.

> **Jebakan CAT:** Jangan memakai penyebut `720 jam` (karena 20 jam jendela disepakati dikecualikan dari AST), dan jangan mengabaikan kelebihan waktu pemeliharaan `5 jam` yang menghasilkan jawaban salah `98,71%`.

#### Kasus 1B: Layanan Jam Kerja Aktif (*Custom AST*)
Layanan SSO internal beroperasi `5 hari/minggu × 10 jam/hari × 50 minggu efektif/tahun` (`AST = 2.500 jam/tahun`) dengan target SLA `99,60%`. Sepanjang Kuartal I–III tercatat downtime pada jam layanan `7 jam 30 menit`, dan pada Kuartal IV terjadi gangguan tambahan `3 jam 15 menit`.

**Langkah Penyelesaian:**
1. **Batas maksimum downtime SLA `99,60%`:** `0,40% × 2.500 jam = 0,004 × 2.500 = 10 jam` (`600 menit`).
2. **Total downtime aktual:** `(7 jam 30 menit = 450 menit) + (3 jam 15 menit = 195 menit) = 645 menit` (`10 jam 45 menit = 10,75 jam`).
3. **Status Kepatuhan & Availability:** Melanggar batas `600 menit` sebesar `645 − 600 = 45 menit`. Availability aktual `= ((2.500 − 10,75) / 2.500) × 100% = (2.489,25 / 2.500) × 100% = 99,57%`.

> **Jebakan CAT:** Jangan membagi dengan `8.760 jam` (24/7 setahun) karena kontrak SLA secara eksplisit menetapkan AST jam kerja `2.500 jam`.

---

### Studi Kasus 2 — Sisa Downtime Budget Tahunan & Konversi Desimal Jam

Layanan API Satu Data beroperasi 24/7 sepanjang tahun non-kabisat (`365 hari = 8.760 jam`) dengan target SLA tahunan `99,95%`. Hingga akhir Oktober, layanan telah mengalami downtime tak terencana selama `3 jam 30 menit` (`210 menit`). Berapa sisa anggaran downtime untuk dua bulan terakhir?

**Langkah Penyelesaian:**
1. **Konversi AST ke menit:** `8.760 jam × 60 menit = 525.600 menit`.
2. **Anggaran Downtime SLA `99,95%`:** ketidaktersediaan maksimal `100% − 99,95% = 0,05% = 0,0005`.
   `Budget Tahunan = 0,0005 × 525.600 menit = 262,8 menit` (setara `4,38 jam` atau `4 jam 22 menit 48 detik`).
3. **Sisa Downtime Budget:** `262,8 menit − 210 menit = 52,8 menit`.

#### Tabel Referensi Cepat Downtime Budget (Basis 365 Hari = 525.600 Menit)
| Target SLA | Toleransi Downtime/Tahun | Toleransi Rata-Rata/Bulan (30 Hari = 43.200 mnt) |
| :--- | :--- | :--- |
| **99,00%** (*Two Nines*) | `5.256 menit` (`87,6 jam`) | `432 menit` (`7 jam 12 menit`) |
| **99,50%** | `2.628 menit` (`43,8 jam`) | `216 menit` (`3 jam 36 menit`) |
| **99,90%** (*Three Nines*) | `525,6 menit` (`8 jam 45 mnt 36 dtk`) | `43,2 menit` (`43 menit 12 detik`) |
| **99,95%** | `262,8 menit` (`4 jam 22 mnt 48 dtk`) | `21,6 menit` (`21 menit 36 detik`) |
| **99,99%** (*Four Nines*) | `52,56 menit` (`52 mnt 33,6 dtk`) | `4,32 menit` (`4 menit 19,2 detik`) |
| **99,999%** (*Five Nines*) | `5,256 menit` (`5 mnt 15,36 dtk`) | `0,432 menit` (`25,92 detik`) |

> **Jebakan CAT:** `4,38 jam` **bukan** `4 jam 38 menit` (`0,38 × 60 = 22,8 menit`), dan `3 jam 30 menit` **bukan** `3,30 × 60 = 198 menit` (seharusnya `3,5 × 60 = 210 menit`)!

---

### Studi Kasus 3 — Reliabilitas Arsitektur Seri vs Paralel Active-Active

Arsitektur portal statistik tersusun berantai (seri) dari 3 lapisan logis:
- **Load Balancer tunggal:** ketersediaan `99,00%` (`0,99`)
- **Klaster Web Server paralel Active-Active (2 node):** masing-masing node `90,00%` (`0,90`); layanan web hidup selama minimal 1 node aktif
- **Server Basis Data tunggal:** ketersediaan `99,00%` (`0,99`)

**Langkah Penyelesaian:**
1. **Gabungkan lapisan paralel terlebih dahulu:** Sistem web hanya mati apabila kedua node mati serentak:
   `A_web = 1 − (1 − 0,90) × (1 − 0,90) = 1 − (0,10 × 0,10) = 1 − 0,01 = 0,99` (`99,00%`).
2. **Kalikan seluruh lapisan seri *end-to-end*:**
   `A_total = A_LB × A_web × A_DB = 0,99 × 0,99 × 0,99 = 0,970299 ≈ 97,03%`.

> **Mengapa Opsi Pengecoh Salah:**
> - Tidak boleh mengalikan node paralel sebagai seri (`0,99 × 0,90 × 0,90 × 0,99 = 79,39%`).
> - Tidak boleh merata-rata aritmetika `(99% + 90% + 99%) / 3 = 96,00%`.
> - Ketersediaan rangkaian seri **selalu lebih rendah** daripada komponen tunggal terlemahnya (bukan `99,00%`).

---

### Studi Kasus 4 — Cost-Justifiable Availability (Analisis Biaya-Manfaat)

Portal layanan memiliki AST `500 jam/bulan` dengan ketersediaan baseline `99,00%` dan kerugian dampak gangguan `Rp10.000.000/jam`. Bandingkan dua paket peningkatan keandalan:
- **Paket X:** meningkatkan ketersediaan ke `99,90%` dengan biaya operasional tambahan `Rp25.000.000/bulan`.
- **Paket Y:** meningkatkan ketersediaan ke `99,99%` dengan biaya operasional tambahan `Rp60.000.000/bulan`.

**Langkah Penyelesaian (Bandingkan Total Cost = Biaya Investasi + Kerugian Downtime):**
1. **Baseline (`99,00%`):** Downtime `= 1% × 500 = 5 jam` → Kerugian `= 5 × Rp10 juta = Rp50.000.000/bulan` (`Biaya kontrol = Rp0`). **Total = Rp50.000.000/bulan**.
2. **Paket X (`99,90%`):** Downtime `= 0,1% × 500 = 0,5 jam` → Kerugian `= 0,5 × Rp10 juta = Rp5.000.000` + Biaya paket `Rp25.000.000` = **Rp30.000.000/bulan** (**hemat bersih Rp20 juta/bulan**).
3. **Paket Y (`99,99%`):** Downtime `= 0,01% × 500 = 0,05 jam` → Kerugian `= 0,05 × Rp10 juta = Rp500.000` + Biaya paket `Rp60.000.000` = **Rp60.500.000/bulan** (lebih boros Rp10,5 juta dibanding tanpa peningkatan!).

**Keputusan Terbaik:** Pilih **Paket X** karena meminimalkan total biaya gabungan sesuai prinsip *cost-justifiable availability*.

---

### Studi Kasus 5 — Breakdown Metrik MTBF, MTRS, MTBSI & MTTR

#### Kasus 5A: Perhitungan Agregat Triwulan
Dalam rentang `AST = 500 jam`, layanan mengalami `5 kali insiden` dengan total akumulasi waktu henti `10 jam`.
1. **Total Uptime:** `500 − 10 = 490 jam`.
2. **MTBF (*Mean Time Between Failures*):** `Total Uptime / Jumlah Insiden = 490 / 5 = 98 jam`.
3. **MTRS (*Mean Time To Restore Service*):** `Total Downtime / Jumlah Insiden = 10 / 5 = 2 jam`.
4. **MTBSI (*Mean Time Between System Incidents*):** `AST / Jumlah Insiden = 500 / 5 = 100 jam` (terbukti: `MTBSI = MTBF + MTRS = 98 + 2 = 100 jam`).

#### Kasus 5B: Kronologi Siklus Hidup Insiden Tunggal (MTTR vs MTRS)
Kronologi insiden basis data produksi:
- `09.00 WIB`: proses DB berhenti melayani permintaan.
- `09.12 WIB`: sistem pemantauan memicu alarm ke Service Desk.
- `09.25 WIB`: DBA menerima eskalasi dan mulai memperbaiki tabel rusak.
- `09.55 WIB`: perbaikan teknis tabel oleh DBA selesai.
- `10.10 WIB`: verifikasi layanan tuntas dan pengguna kembali normal.

**Pembedahan Garis Waktu:**
- **Waktu Deteksi (*Detection Time*):** `09.00 s.d. 09.12 = 12 menit`.
- **Waktu Triase & Eskalasi:** `09.12 s.d. 09.25 = 13 menit`.
- **Waktu Perbaikan Teknis (*MTTR*):** `09.25 s.d. 09.55 = 30 menit` (hanya durasi kerja teknis spesialis atas kerusakan).
- **Waktu Verifikasi & Pemulihan Layanan:** `09.55 s.d. 10.10 = 15 menit`.
- **Waktu Pemulihan Layanan Menyeluruh (*MTRS*):** `09.00 s.d. 10.10 = 70 menit` (`12 + 13 + 30 + 15`).

> **Jebakan CAT:** Jangan memulai perhitungan **MTRS** dari jam alarm berbunyi (`09.12` → `58 menit`), karena pengguna sudah mengalami gangguan sejak layanan jatuh pukul `09.00 WIB`!

---

### Studi Kasus 6 — Ketidakselarasan SLA / OLA / UC Cascade & Penalti

Kontrak layanan pelaporan statistik menetapkan:
- **SLA unit bisnis:** resolusi insiden P1 maksimal `4 jam` (`240 menit`), dengan penalti `Rp2.000.000` per **jam keterlambatan penuh** di atas SLA.
- **OLA internal:** Service Desk → Infrastruktur maks `45 menit`; Infrastruktur → Aplikasi maks `60 menit`.
- **UC Vendor Cloud:** resolusi insiden kritis maks `180 menit`.

Pada suatu insiden P1 berurutan, masing-masing tim tepat menghabiskan batas kontraknya (`45`, `60`, dan `180 menit`) ditambah **verifikasi akhir `15 menit`** sebelum tiket ditutup.

**Analisis & Langkah Perbaikan:**
1. **Total Durasi Pemulihan (*MTRS*):** `45 + 60 + 180 + 15 = 300 menit` (`5 jam`).
2. **Status Kontrak:** Melampaui batas SLA `240 menit` sebesar `300 − 240 = 60 menit` (**1 jam penuh**) → **memicu penalti Rp2.000.000**.
3. **Akar Masalah Tata Kelola:** Secara individual tidak ada satu pun OLA atau UC yang dilanggar (dan vendor cloud tidak bisa didenda karena mematuhi UC `180 menit`), namun penjumlahan seri batas kontraknya melanggar SLA.
4. **Solusi:** Menyelaraskan ulang rantai kontrak melalui renegosiasi batas UC vendor, memparalelkan eskalasi triase lintas tim (atau membentuk integrasi **SIAM**), serta menyisakan margin untuk waktu deteksi dan verifikasi.

---

### Studi Kasus 7 — Anomali Service Desk: Manipulasi Pending, FCR vs Reopen & Kapasitas Shift-Left

#### Kasus 7A: Goodhart's Law pada Target Bonus FCR
Setelah bonus diberikan untuk *FCR* ≥ `85%`, FCR melonjak dari `62%` ke `90%`, tetapi *Reopen Rate* melompat dari `4%` ke `28%`, volume tiket harian naik `35%`, dan CSAT merosot.
- **Diagnosis:** Agen memburu angka FCR mentah dengan menutup tiket secara prematur atau menyuruh pengguna membuat tiket baru (*perverse incentive* & *Watermelon Metric*).
- **Tindakan Korektif:** Ganti metrik mentah dengan **Net FCR** (tiket dihitung selesai kontak pertama hanya bila tidak dibuka ulang atau memicu tiket sama dalam jendela waktu misal 7 hari), lakukan audit kualitas resolusi, dan ikat insentif dengan CSAT.

#### Kasus 7B: Manipulasi Jeda Timer (*Pending User*) & *Ticket Splitting*
Laporan SLA menunjukkan pencapaian `96%`, namun audit menemukan puluhan tiket terbengkalai hingga `14 hari` karena agen memindahkan status ke *Pending User* memakai pertanyaan tidak relevan untuk menghentikan timer SLA lalu menutup paksa tiket.
- **Tindakan Korektif:** Audit ketat aturan sah status *Pending*, pantau **Ticket Aging bruto** (usia kalender utuh termasuk saat jeda *Pending*), dan larang penutupan sepihak atau pemecahan tiket (*ticket splitting*).

#### Kasus 7C: Perhitungan Backlog Antrean Tier 2 & Target Shift-Left
Service Desk menerima rata-rata `100 tiket/hari`. Tingkat FCR Tier 1 saat ini `65%`, sehingga `35%` sisanya dieskalasi ke Tier 2 yang kapasitas maksimalnya hanya `25 tiket/hari`. Hitung backlog Tier 2 dalam `5 hari kerja` serta FCR minimum agar nol pertumbuhan backlog.
1. **Laju Masuk Tier 2:** `35% × 100 = 35 tiket/hari`.
2. **Penumpukan Harian Bersih:** `35 masuk − 25 kapasitas selesai = 10 tiket/hari`.
3. **Total Backlog 5 Hari Kerja:** `10 × 5 = 50 tiket`.
4. **Target FCR Minimum (*Zero Backlog Growth*):** Eskalasi maksimal yang mampu ditampung Tier 2 adalah `25 / 100 = 25%`, sehingga **FCR minimum Tier 1 = `100% − 25% = 75%`** (dicapai melalui strategi *shift-left* berupa artikel KEDB dan *runbook* Tier 1).

---

### Studi Kasus 8 — Capacity Headroom, Bottleneck Connection Pool & RPO/RTO DRP

#### Kasus 8A: Proyeksi Batas Aman Kapasitas (*Safety Headroom*)
Server basis data memiliki kapasitas maksimal `8.000 IOPS`. Kebijakan *Capacity Management* menetapkan batas aman utilisasi maksimal (`safety headroom`) sebesar `75%`. Beban puncak saat ini `4.400 IOPS` dan tumbuh linear `500 IOPS/kuartal`. Pada kuartal ke berapa batas aman pertama kali terlampaui?
1. **Ambang Batas Aman 75%:** `75% × 8.000 = 6.000 IOPS`.
2. **Proyeksi Linear Per Kuartal:**
   - Kuartal ke-1: `4.400 + 500 = 4.900 IOPS` (aman)
   - Kuartal ke-2: `4.900 + 500 = 5.400 IOPS` (aman)
   - Kuartal ke-3: `5.400 + 500 = 5.900 IOPS` (`73,75%` — masih di bawah `6.000`)
   - **Kuartal ke-4:** `5.900 + 500 = 6.400 IOPS` (**pertama kali melampaui batas aman 6.000 IOPS!**).

> **Jebakan CAT:** Jangan menghitung sampai kapasitas penuh `8.000 IOPS` (kuartal ke-8), karena antrean disk sudah mengalami degradasi latensi (*knee of the curve*) begitu melewati `75%`.

#### Kasus 8B: Diagnostik Bottleneck — Fisik Rendah vs Saturasi Pool
Saat `1.200` petugas mengirim data pukul `09.00–11.00 WIB`, aplikasi mengembalikan galat `504 Gateway Timeout`, namun telemetri mencatat CPU DB `28%`, Disk I/O `22%`, Bandwidth `18%`, sedangkan metrik `active database connections` mentok `100/100` dengan antrean thread HTTP penuh.
- **Diagnosis:** Tidak ada kejenuhan perangkat keras fisik! Penambahan core CPU atau bandwidth sia-sia; sumbatan terjadi pada **batas konfigurasi *database connection pool* aplikasi**.
- **Solusi:** Kalibrasi ukuran `max_connections` & *connection pool*, optimalkan kueri agar transaksi cepat melepas koneksi, dan validasi via *load test* sebelum *Normal Change*.

#### Kasus 8C: Mekanisme RPO Pencadangan Bertingkat (*Full + Differential + WAL Log*)
Jadwal backup basis data:
- **Full Backup:** setiap hari pukul `00.00 WIB`
- **Differential Backup:** setiap 6 jam (`06.00`, `12.00`, `18.00 WIB`)
- **Transaction Log (WAL) Backup ke storage terpisah:** setiap `15 menit` (`:00`, `:15`, `:30`, `:45`)

Pengontrol RAID utama rusak permanen pukul `14.28 WIB` sebelum pengiriman log jadwal `14.30` berlangsung.
- **Rantai Pemulihan:** *Full Backup* `00.00` → *Differential* terakhir `12.00` → seluruh *WAL Log* pasca-`12.00` yang telah tiba di storage terpisah (`12.15, ..., 14.15 WIB`).
- **Hasil:** Data pulih utuh hingga **`14.15 WIB`** dengan kehilangan data aktual **`13 menit terakhir`** (`14.15–14.28 WIB`, tetap sesuai batas desain RPO `15 menit`).

#### Kasus 8D: Evaluasi RTO pada Simulasi DRP (*Warm Site*)
Hasil *DRP Drill Warm Site* menunjukkan: deteksi & deklarasi bencana `20 menit` + aktivasi jaringan & booting VM `25 menit` + *restore Full Backup 2 TB* `95 menit` + *replay Differential & WAL log* `20 menit` + verifikasi fungsional `15 menit`. Target kontrak adalah **RTO ≤ 120 menit** dan **RPO ≤ 15 menit**.
1. **Total Waktu Pemulihan Aktual:** `20 + 25 + 95 + 20 + 15 = 175 menit` → **melanggar RTO sebesar `55 menit`**.
2. **Identifikasi Bottleneck:** *Restore Full Backup 2 TB* secara manual memakan `95 menit` (>54% total waktu).
3. **Perbaikan Biaya-Efektif:** Mengganti *restore manual dari nol* menjadi **replikasi log kontinu (≤ 15 menit) ke *standby database* yang sudah aktif di DRC**. Langkah ini memangkas `95 menit` menjadi promosi standby (~5–15 menit) sehingga RTO turun di bawah 90 menit sekaligus menjaga RPO ≤ 15 menit tanpa biaya mahal klaster *Active-Active* penuh. (Jangan menurunkan frekuensi WAL menjadi 1 jam karena langsung melanggar RPO 15 menit!).
MD,
            'key_points' => [
                'Availability = ((AST − Downtime) / AST) × 100%; kelebihan waktu pemeliharaan (maintenance overrun) di luar jendela disepakati wajib masuk ke Downtime SLA',
                'Hati-hati memakai penyebut AST sesuai kontrak (bisa 24/7 = 8.760 jam/tahun atau jam kerja aktif misal 2.500 jam/tahun)',
                'Downtime Budget SLA 99,95% setahun (525.600 menit) = 262,8 menit (4 jam 22 menit 48 detik); konversi desimal jam ke menit kalikan 60 (0,38 × 60 = 22,8 mnt)',
                'Reliabilitas Paralel Active-Active = 1 − Π(1 − A_i); Reliabilitas Seri = Π(A_i) (selalu lebih rendah dari komponen terlemah)',
                'Cost-justifiable availability memilih opsi dengan total gabungan terendah antara (Biaya Investasi Kontrol + Estimasi Kerugian Downtime)',
                'MTBSI = MTBF + MTRS, dengan pembilang MTBF = Uptime murni dan pembilang MTBSI = AST; MTTR (perbaikan teknis) adalah sub-bagian di dalam MTRS (end-to-end)',
                'Kontrak sehat menuntut jumlah total berurutan OLA + UC + waktu verifikasi ≤ batas maksimum SLA agar tidak memicu penalti sistemik',
                'Backlog Tier 2 = (Tiket Masuk − Kapasitas Selesai) × Hari; Headroom kapasitas (misal 75% IOPS) mencegah degradasi kurva latensi jauh sebelum menyentuh 100%',
                'RPO log shipping ditentukan oleh pengiriman WAL sukses terakhir sebelum kegagalan; pemangkasan RTO paling efektif ialah replikasi ke standby DB aktif dibanding restore manual terabita',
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
];
