<?php

return [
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

Domain **Manajemen Risiko TI** (`PRAKOM-04`, bobot prioritas **16%**) menguji kemampuan Pranata Komputer Ahli Pertama dalam merancang tata kelola risiko SPBE, menghitung eksposur risiko kuantitatif, memilih kontrol pengamanan informasi, menegakkan kepatuhan privasi dan regulasi siber nasional, serta menjaga keberlangsungan layanan publik saat insiden atau bencana terjadi. Berbeda dari hafalan definisi umum, soal-soal SKB CAT terkini sangat menekankan **studi kasus lintas regulasi**, **analisis matriks non-linear**, **kalkulasi finansial dan metrik pemulihan**, serta **komparasi konsep ketat** yang sering menjadi jebakan.

---

### Kerangka Besar Risiko SPBE & Keamanan Siber Nasional

Ekosistem standar dan regulasi pada domain ini tersusun dalam empat lapisan yang saling terhubung:

1. **Lapisan Fondasi Tata Kelola Risiko Umum & SPBE:** **ISO 31000:2018** (8 prinsip, 6 elemen kerangka kerja berpusat pada *Leadership & Commitment*, serta proses iteratif) menjadi rujukan utama **PermenPANRB No. 5 Tahun 2020** (Pedoman Manajemen Risiko SPBE: struktur KMR–UPR–UKR, 16 kategori risiko, 7 area dampak, matriks 5×5 non-linear) dan diperkaya oleh **NIST SP 800-30 Rev. 1** untuk analisis ancaman berbasis TI.
2. **Lapisan Sistem Manajemen Keamanan Informasi (SMKI):** **ISO/IEC 27001:2022** (standar persyaratan *certifiable* dengan 93 kontrol Annex A dalam 4 tema serta *Statement of Applicability*) didukung oleh **ISO/IEC 27005:2022** (pedoman metodologi risiko *non-certifiable* berbasis peristiwa atau aset), serta dievaluasi kesiapannya secara nasional melalui **Indeks KAMI v4.2 BSSN** dan diawasi oleh **Peraturan BSSN No. 8 Tahun 2020**.
3. **Lapisan Standar Teknis Keamanan, Kriptografi & Respons Insiden:** **Peraturan BSSN No. 4 Tahun 2021** menetapkan 5 unsur keamanan data serta standar teknis Aplikasi (VA/Pentest, kriptografi, manajemen kunci), Sistem Penghubung Layanan (SPL), Jaringan Intra, dan Pusat Data; dipadukan dengan arsitektur **Kriptografi & PKI**, penilaian kerentanan **CVSS v3.1**, respons insiden **NIST SP 800-61**, serta ketahanan bencana **BIA, BCP & DRP** (`ISO 22301`, `ISO/IEC 27031`, `NIST SP 800-34`).
4. **Lapisan Kepatuhan Data Pribadi & Kedaulatan Sistem Elektronik:** **UU No. 27 Tahun 2022 (UU PDP)** mengatur klasifikasi data, 6 dasar pemrosesan sah, DPIA, DPO, notifikasi kebocoran `3 × 24 jam`, dan sanksi denda hingga `2%`; sedangkan **PP No. 71 Tahun 2019 (PSTE)** membedakan kewajiban lokasi pusat data dan BCP/DRC antara PSE Lingkup Publik dan PSE Lingkup Privat.

---

### Tabel Komparasi Jebakan CAT

#### A. Konsep Risiko, Tata Kelola SPBE & Opsi Penanganan

| Pasangan / Kelompok Konsep | Pembeda Kritis (Anti-Tertukar di Ujian CAT) | Jebakan Klasik yang Sering Muncul |
| :--- | :--- | :--- |
| **Inherent Risk** vs **Residual Risk** | **Inherent Risk** = tingkat risiko awal sebelum ada kontrol tambahan. **Residual Risk** = sisa risiko setelah kontrol diterapkan (wajib dibanding dengan Selera Risiko). | Menganggap risiko sudah selesai ditutup saat *Residual Risk* turun tetapi nilainya masih di atas Selera Risiko (padahal wajib mitigasi lanjut atau eskalasi ke Pemilik Risiko/KMR). |
| **Risk Appetite** vs **Risk Tolerance** vs **Risk Capacity** | **Capacity** = batas maksimum mutlak yang sanggup ditanggung organisasi sebelum kolaps. **Appetite (Selera)** = tingkat risiko umum yang bersedia diterima demi sasaran. **Tolerance** = deviasi spesifik yang masih ditoleransi di sekitar *appetite* (tetap di bawah *capacity*). | Mengira *Pengelola Risiko* operasional boleh menaikkan Selera Risiko unit atau menerima risiko di atas batas Selera Risiko tanpa eskalasi ke Pemilik Risiko/KMR. |
| **Opsi Risiko Negatif** vs **Risiko Positif (PermenPANRB 5/2020)** | **Negatif (5 opsi):** *Eskalasi, Mitigasi, Transfer, Penghindaran (Avoid), Penerimaan*. **Positif / Peluang (5 opsi):** *Eskalasi, Eksploitasi, Peningkatan (Enhance), Pembagian/Berbagi (Share), Penerimaan*. | Memilih *Mitigasi* atau *Transfer asuransi* untuk kasus risiko positif/peluang inovasi (misal kurang kapasitas GPU → seharusnya **Pembagian/Berbagi** lewat kemitraan). |
| **KMR** vs **UPR** vs **Pemilik** vs **Koordinator** vs **Pengelola** vs **UKR** | **KMR** = perumus kebijakan strategis & selera risiko instansi. **UPR** = unit kerja pemilik proses bisnis/aset. **Pemilik Risiko** = pimpinan UPR penanggung jawab penuh. **Koordinator Risiko** = penghubung lintas pemangku kepentingan UPR. **Pengelola Risiko** = pelaksana harian *Risk Register* (misal Prakom). **UKR** = **APIP** (Inspektorat) pengawas kepatuhan. | Menukar APIP sebagai UPR (seharusnya **UKR**), atau menganggap komite pusat sebagai UPR (seharusnya **KMR**). |

#### B. Standar SMKI & Klasifikasi Kontrol Keamanan

| Pasangan / Kelompok Konsep | Pembeda Kritis (Anti-Tertukar di Ujian CAT) | Jebakan Klasik yang Sering Muncul |
| :--- | :--- | :--- |
| **ISO/IEC 27001:2022** vs **ISO/IEC 27005:2022** | **27001:2022** = standar **persyaratan** SMKI yang **certifiable** (Klausul 4–10 + 93 kontrol Annex A dalam 4 tema + wajib *Statement of Applicability / SoA*). **27005:2022** = **pedoman** metodologi risiko keamanan informasi yang **non-certifiable** (memiliki opsi *event-based* dan *asset-based*). | Mengajukan sertifikasi SMKI hanya dengan menerapkan metodologi ISO 27005 tanpa Klausul 4–10 dan SoA ISO 27001; atau mengira Klausul 6.1.2 masih mewajibkan pola kaku aset–ancaman–kerentanan. |
| **Preventive / Detective / Corrective / Deterrent / Compensating** | **Preventive** = memblokir sebelum terjadi (MFA, firewall, SoD, *screening*). **Detective** = menemukan penyimpangan yang terjadi (FIM, IDS, SIEM, audit akses kuartalan). **Corrective** = memulihkan keadaan aman pasca-deteksi (*rollback* baseline, blokir IP reaktif, *patch*). **Deterrent** = mengurungkan niat pelaku secara psikologis/hukum (banner SSH, papan pengawas CCTV). **Compensating** = kontrol pengganti sementara saat kontrol utama tak bisa jalan (WAF *virtual patching* + VPN di atas OS *End of Life*). | Mengira banner SSH adalah *Preventive*, atau menganggap *File Integrity Monitoring (FIM)* dan pemulihan otomatis (*rollback*) sama-sama *Preventive* (padahal FIM = *Detective*, *rollback* = *Corrective*). |

#### C. Regulasi Nasional (`UU PDP`, `PP 71/2019`, `PerBSSN`) & `GDPR`

| Regulasi / Pasal | Ketentuan Inti yang Diujikan | Jebakan Klasik yang Sering Muncul |
| :--- | :--- | :--- |
| **UU PDP No. 27/2022 — Pasal 4** | **Data Umum** (nama, jenis kelamin, agama, kewarganegaraan, status perkawinan, kombinasi identifikasi) vs **Data Spesifik** (kesehatan, biometrik, genetika, catatan kejahatan, data anak, keuangan pribadi, dan data lain sesuai aturan). | Menganggap geolokasi umum otomatis masuk Data Spesifik, atau menganggap biometrik & kesehatan cukup diperlakukan sebagai Data Umum. |
| **UU PDP — Pasal 15** | Pengecualian hak subjek data (akses, koreksi, hapus) untuk 5 kepentingan termasuk **statistik & penelitian ilmiah** dalam pelaksanaan ketentuan UU (misal UU Statistik). | Mengira hak penghapusan bersifat mutlak sehingga responden survei resmi berdasar UU Statistik wajib langsung dihapus datanya. |
| **UU PDP — Pasal 20 ayat (2)** | **6 dasar pemrosesan sah:** (1) *consent*, (2) perjanjian, (3) **kewajiban hukum Pengendali**, (4) kepentingan vital, (5) **kepentingan umum/pelayanan publik/kewenangan UU**, (6) kepentingan sah lainnya. | Mengira *consent* satu-satunya dasar sah sehingga penarikan *consent* otomatis membatalkan pemrosesan bansos/pencatatan wajib berdasarkan UU. |
| **UU PDP — Pasal 46** | Kebocoran data → **Pengendali Data** wajib notifikasi tertulis maks **3 × 24 jam** sejak diketahui ke **Subjek Data + Lembaga PDP** (isi: data terungkap, waktu/cara, upaya pemulihan). | Menunggu audit forensik 14 hari selesai, melempar tanggung jawab ke vendor *Prosesor Data*, atau melapor hanya ke Lembaga/BSSN tanpa ke Subjek Data. |
| **UU PDP — Pasal 53** | Wajib tunjuk **DPO** bila memenuhi **salah satu atau lebih (*dan/atau*)**: (a) pelayanan publik, (b) pemantauan teratur & sistematis skala besar, (c) pemrosesan Data Spesifik/pidana skala besar. | Mengira ketiga syarat bersifat kumulatif (harus terpenuhi semua sekaligus) atau mengira DPO hanya wajib untuk instansi pemerintah. |
| **UU PDP — Pasal 57 vs GDPR** | Denda administratif UU PDP maksimal **2% pendapatan tahunan atau penerimaan tahunan** terhadap variabel pelanggaran. | Tertukar dengan batas **4% omzet tahunan global milik GDPR** Uni Eropa atau sanksi pidana (miliaran rupiah pada Pasal 67–73). |
| **PP 71/2019 — Pasal 20 vs 21** | **Pasal 20 (PSE Publik):** wajib kelola/proses/simpan di **wilayah Indonesia** kecuali teknologi belum tersedia di dalam negeri (berdasar penetapan komite) + wajib BCP/DRC. **Pasal 21 (PSE Privat):** boleh di dalam/luar RI asal pengawasan & akses penegakan hukum efektif. | Mengira PSE Publik boleh pindah ke cloud luar negeri demi hemat biaya 40%, atau mencampuradukkan aturan Pasal 21 (Privat) untuk kementerian/lembaga. |
| **PerBSSN 4/2021 vs PerBSSN 8/2020 (Pasal 33)** | **4/2021:** 5 unsur keamanan Data SPBE (*Kerahasiaan, Keutuhan, Ketersediaan, Keaslian, Kenirsangkalan*) + standar Aplikasi (VA & *Pentest*, kriptografi aman), **SPL**, **Jaringan Intra**, Pusat Data. **8/2020:** SMPI SNI ISO/IEC 27001, CSIRT, sertifikat 3 thn + *surveillance* 1×/thn + **Pasal 33 Audit Khusus** bila terjadi insiden. | Mengira HTTPS/TLS 1.3 sudah menjamin keaslian & kenirsangkalan berkas PDF persisten (padahal butuh Tanda Tangan Digital), atau mengira insiden pada SE tersertifikasi langsung mencabut permanen sertifikat tanpa audit khusus. |

#### D. Pemulihan Bencana (`DRC Site` & Metrik `BIA/DRP`)

| Konsep / Tipe | Karakteristik Teknis & Operasional | Jebakan Klasik yang Sering Muncul |
| :--- | :--- | :--- |
| **Cold vs Warm vs Hot vs Mirror Site** | **Cold:** ruang + listrik/AC + rak kosong tanpa server (RTO berhari-hari). **Warm:** server/jaringan terpasang, data di-restore dari backup (RTO jam–hari). **Hot:** server siap + data sinkron dekat *real-time* (RTO menit–jam). **Active-Active Mirror:** RPO = 0, RTO ≤ menit, biaya tertinggi. | Mengklaim *Warm Site* padahal di lapangan hanya ada gedung, genset, dan rak kosong tanpa server terpasang (= **Cold Site**), atau memaksakan *Mirror Site* untuk aplikasi arsip dengan MTD 48 jam. |
| **RPO vs RTO vs WRT vs MTD** | **RPO** = toleransi kehilangan data ke belakang (*backup/replikasi*). **RTO** = waktu memulihkan infrastruktur hingga menyala. **WRT** = waktu verifikasi DB, rekonsiliasi log, & uji fungsional sebelum dibuka ke publik. **MTD** = batas total gangguan maksimum yang dapat ditoleransi (`RTO + WRT ≤ MTD`). | Membandingkan `RTO` sendirian terhadap `MTD` dengan melupakan `WRT`, atau mengabaikan dependensi eksternal (SSO/SMS OTP vendor tunggal) sehingga *RTO end-to-end* gagal. |

---

### Cheat-Sheet Rumus Kuantitatif Risiko & Indeks KAMI

| Rumus / Metrik | Formula Eksak | Catatan Kritis Ujian |
| :--- | :--- | :--- |
| **Single Loss Expectancy (`SLE`)** | `SLE = AV × EF` | `AV` = *Asset Value*, `EF` = *Exposure Factor* (`0` s.d. `1` atau persentase kerusakan per insiden). |
| **Annualized Loss Expectancy (`ALE`)** | `ALE = SLE × ARO = AV × EF × ARO` | `ARO` = *Annualized Rate of Occurrence* (frekuensi kejadian per tahun, misal 1× tiap 2 tahun → `ARO = 0,5`). |
| **Cost-Benefit Analysis (`CBA`)** | `CBA = ALE_before - ALE_after - ACS` | `ACS` = *Annualized Cost of Safeguard*. Layak jika `CBA > 0`. Bandingkan dua kontrol: pilih `CBA` tertinggi (jika `ΔALE > ΔACS`, kontrol lebih mahal tetap unggul). |
| **Break-Even Point (`CBA = 0`)** | `ACS_maks = ALE_before - ALE_after` | Bila `ALE_after = 0`: `SLE_impas = ACS / ARO` dan `EF_min = ACS / (AV × ARO)`. Jangan lupa membagi `ARO`! |
| **Kepatuhan Pemulihan (`BIA/DRP`)** | `RTO + WRT ≤ MTD` dan `RTO_maks = MTD - WRT` | Layanan baru sah dibuka ke publik setelah `RTO` (mesin hidup) **ditambah** `WRT` (verifikasi & rekonsiliasi). |
| **Keandalan Layanan (`ITIL`)** | `Uptime = Total_Time - Downtime`; `MTBF = Uptime / Failures`; `MTTR = Downtime / Failures` | `Availability = MTBF / (MTBF + MTTR) = Uptime / Total_Time`. Jangan pakai `Total_Time` untuk menghitung `MTBF`! |
| **Indeks KAMI v4.2 — SE Rendah (`10–15`)** | `0–174` Tidak Layak \| `175–312` Kerangka Kerja Dasar \| `313–535` Cukup Baik \| `536–645` Baik | Skor maksimal `645`; kesiapan sertifikasi SNI ISO/IEC 27001 wajib mencapai **Tingkat Kematangan III+**. |
| **Indeks KAMI v4.2 — SE Tinggi (`16–34`)** | `0–272` Tidak Layak \| `273–455` Kerangka Kerja Dasar \| `456–583` Cukup Baik \| `584–645` Baik | *(Pada variasi pedoman lama, rentang Cukup Baik tercantum `456–589`).* |
| **Indeks KAMI v4.2 — SE Strategis (`35–50`)** | `0–333` Tidak Layak \| `334–535` Kerangka Kerja Dasar \| `536–609` Cukup Baik \| `610–645` Baik | SE Strategis wajib tersertifikasi SMPI SNI ISO/IEC 27001 menurut PerBSSN 8/2020. |

---

### Pola Analisis Kasus Keamanan (Cara Cepat Jawab Soal CAT)

1. **Pola Tata Kelola Risiko (`ISO 31000` & `PermenPANRB 5/2020`):** Cek bagian mana yang rusak. Tidak dilibatkan di proyek/pengadaan → langgar prinsip *Integrated*; pimpinan enggan beri anggaran/otoritas → gagal *Leadership & Commitment*; prosedur sepihak & staf bagi sandi → langgar *Inclusive* + *Human & Cultural Factors*; nilai `K=1, D=5` → matriks non-linear memberi **20 (Tinggi)**, bukan `5`!
2. **Pola Kontrol & Kriptografi:** Tanya *kapan* dan *di lapisan mana* kontrol bekerja. Mencegah niat → *Deterrent*; blokir awal → *Preventive*; deteksi anomali → *Detective*; pulihkan pasca-deteksi → *Corrective*; pengaman sementara di atas sistem usang → *Compensating*. `TLS 1.3` hanya *in-transit*; kredensial di DB/Git butuh `KMS/Vault` (*at-rest*); bukti hukum dokumen butuh *Digital Signature* (*non-repudiation*), bukan `HMAC` atau `TLS`; file ratusan MB pakai *Hybrid Encryption* (`AES + RSA/ECDH`); sertifikat dicabut sebelum kedaluwarsa dicek via `OCSP / CRL`.
3. **Pola Insiden & Privasi (`NIST 800-61` & `UU PDP`):** Saat server terkompromi, **dilarang langsung *wipe/format*** atau *hard power off*—jalankan *Short-Term Containment* (isolasi + snapshot bukti) → *Long-Term Containment* → *Eradication* (tutup akar celah) → *Recovery*. Bila terjadi kebocoran data pribadi, hitung mundur **3 × 24 jam kalender** sejak diketahui oleh **Pengendali Data** ke **Subjek + Lembaga**—jangan tunda demi menunggu audit forensik rampung.
4. **Pola Arsitektur Lokasi & DRC (`PP 71/2019` & `BIA`):** Cek apakah instansinya **PSE Publik** (wajib RI per Pasal 20, bukan boleh luar RI dengan dalih murah) atau **Privat** (Pasal 21). Cek apakah `RTO + WRT ≤ MTD`, apakah DC & DRC terpisah zona bencana (*Geographic Diversity*), dan apakah ada *Single Point of Failure* di pihak ketiga (SSO/OTP vendor).
MD,
    'subtopics' => [
        [
            'slug' => 'kerangka-risiko-iso-31000-spbe-nist',
            'title' => 'ISO 31000, NIST SP 800-30 & Manajemen Risiko SPBE (PermenPANRB 5/2020)',
            'summary_md' => <<<'MD'
Subtopik ini membedah fondasi tata kelola risiko dari **ISO 31000:2018** (8 prinsip, 6 komponen kerangka kerja dengan *Leadership & Commitment* di pusat, dan proses risiko iteratif), **PermenPANRB No. 5 Tahun 2020** (struktur KMR–UPR–UKR, 16 kategori risiko vs 7 area dampak, matriks analisis non-linear 5×5 Formulir 2.9.A/2.9.B, *Risk Register*, serta opsi risiko negatif vs positif/peluang), hingga **NIST SP 800-30 Rev. 1** dan pendekatan identifikasi risiko **ISO/IEC 27005:2022**.
MD,
            'detail_md' => <<<'MD'
### 1. ISO 31000:2018 — Prinsip, Kerangka Kerja & Proses

Tujuan utama manajemen risiko menurut **ISO 31000:2018** adalah **penciptaan dan pelindungan nilai (*creation and protection of value*)**. Standar ini berdiri di atas tiga pilar: **Principles (Klausul 4)**, **Framework (Klausul 5)**, dan **Process (Klausul 6)**.

#### A. Delapan Prinsip ISO 31000:2018 (Klausul 4) & Indikator Pelanggarannya

| No | Prinsip | Makna Operasional | Contoh Kasus Pelanggaran di Instansi TI |
| :-: | :--- | :--- | :--- |
| 1 | **Integrated** (*Terintegrasi*) | Manajemen risiko menyatu dalam seluruh aktivitas, desain arsitektur, pengadaan, dan keputusan organisasi. | Analisis risiko hanya dibuat setahun sekali menjelang audit inspektorat dan absen saat desain aplikasi atau pengadaan. |
| 2 | **Structured & Comprehensive** (*Terstruktur & Komprehensif*) | Pendekatan sistematis menghasilkan luaran yang konsisten dan dapat dibandingkan. | Penilaian risiko antar-bidang dilakukan serampangan tanpa skala atau format baku. |
| 3 | **Customized** (*Disesuaikan*) | Kerangka dan proses disesuaikan dengan konteks internal/eksternal serta sasaran organisasi. | Memaksakan templat risiko perbankan ke sistem survei statistik tanpa penyesuaian konteks. |
| 4 | **Inclusive** (*Inklusif*) | Melibatkan pemangku kepentingan secara tepat waktu agar pengetahuan dan pandangannya terakomodasi. | Tim TI pusat membuat kebijakan kontrol akses secara sepihak tanpa berkonsultasi dengan koordinator lapangan daerah. |
| 5 | **Dynamic** (*Dinamis*) | Risiko muncul, berubah, dan hilang seiring perubahan konteks internal maupun ancaman eksternal. | Daftar risiko dibiarkan statis meskipun aplikasi sudah bermigrasi ke *cloud* atau muncul kerentanan *zero-day*. |
| 6 | **Best Available Information** (*Informasi Terbaik*) | Masukan analisis didasarkan pada data historis, kondisi kini, dan proyeksi masa depan beserta keterbatasannya. | Mengisi perkiraan frekuensi serangan hanya berdasarkan tebakan tanpa melihat log SOC atau catatan insiden sebelumnya. |
| 7 | **Human & Cultural Factors** (*Faktor Manusia & Budaya*) | Perilaku manusia dan budaya organisasi sangat memengaruhi setiap aspek manajemen risiko. | Petugas lapangan berbagi kata sandi admin lewat grup pesan instan demi mengejar target waktu input data. |
| 8 | **Continual Improvement** (*Perbaikan Berkelanjutan*) | Kerangka dan proses ditingkatkan terus-menerus melalui pembelajaran dan pengalaman. | Kesalahan konfigurasi pemicu insiden berulang setiap tahun karena tidak ada evaluasi pasca-insiden. |

#### B. Kerangka Kerja (*Framework* — Klausul 5)

Dalam diagram kerangka kerja ISO 31000:2018, **Kepemimpinan dan Komitmen (*Leadership and Commitment*)** berada di **pusat** yang menggerakkan lima komponen lainnya:
1. **Integration:** Menanamkan manajemen risiko ke dalam struktur tata kelola, proses bisnis, dan pengambilan keputusan.
2. **Design:** Memahami organisasi dan konteksnya, mengartikulasikan komitmen, menetapkan peran/akuntabilitas/otoritas, **mengalokasikan sumber daya**, serta membangun komunikasi & konsultasi.
3. **Implementation:** Menjalankan rencana implementasi dengan tenggat waktu dan indikator yang jelas.
4. **Evaluation:** Mengukur secara berkala apakah kerangka kerja efektif mendukung pencapaian tujuan organisasi.
5. **Improvement:** Mengadaptasi dan memperbaiki kerangka kerja serta proses secara berkesinambungan.

> **Kunci Kasus CAT:** Apabila pedoman sudah rapi (*Design*) dan staf sudah dilatih (*Implementation*), tetapi rencana mitigasi selalu macet karena pimpinan puncak menolak mengesahkan anggaran dan tidak menetapkan akuntabilitas pemegang risiko secara formal, komponen inti yang gagal ialah **Leadership and Commitment**.

#### C. Proses Manajemen Risiko (Klausul 6) & Konsep Batas Risiko

Proses ISO 31000 bersifat **iteratif** (bukan proyek sekali jalan di awal tahun) dan mencakup:
1. **Communication and Consultation:** Berjalan berkelanjutan sepanjang seluruh tahap untuk menyelaraskan pemahaman pemangku kepentingan.
2. **Scope, Context, and Criteria:** Menetapkan ruang lingkup, konteks internal/eksternal, serta **kriteria risiko** (skala kemungkinan, skala dampak, dan batas penerimaan/selera risiko).
3. **Risk Assessment (Penilaian Risiko):** Terdiri atas 3 sub-tahapan berurutan:
   - **Risk Identification:** Menemukan sumber risiko, ancaman, kerentanan, area dampak, dan pengendalian yang sudah berjalan (*existing controls*).
   - **Risk Analysis:** Menentukan sifat dan **besaran risiko** (menghasilkan nilai *Inherent Risk* sebelum kontrol tambahan maupun *Residual Risk* setelah kontrol).
   - **Risk Evaluation:** Membandingkan besaran hasil analisis dengan **kriteria/selera risiko** untuk menyusun peringkat prioritas dan memutuskan apakah perlu penanganan (*Risk Treatment*).
4. **Risk Treatment:** Memilih dan menerapkan opsi perlakuan risiko hingga *Residual Risk* berada di bawah batas penerimaan.
5. **Monitoring and Review:** Memantau efektivitas kontrol dan **Key Risk Indicators (KRI)** — indikator peringatan dini ketika paparan risiko mulai mendekati ambang bahaya (*threshold*).
6. **Recording and Reporting:** Mendokumentasikan seluruh proses ke dalam **Risk Register** untuk transparansi dan akuntabilitas keputusan.

**Pembeda Kritis Inherent, Residual, Appetite, Tolerance & Capacity:**
- **Inherent Risk (Risiko Bawaan):** Tingkat risiko awal sebelum pengendalian diterapkan/diperhitungkan.
- **Residual Risk (Risiko Sisa):** Tingkat risiko yang tersisa setelah kontrol mitigasi diterapkan. Jika **Residual Risk > Risk Appetite**, pengelola wajib melakukan iterasi mitigasi tambahan (atau kontrol kompensasi/transfer) atau **eskalasi persetujuan formal** ke Pemilik Risiko / KMR—**tidak boleh** menurunkan standar kriteria dampak ataupun menutup risiko begitu saja.
- **Risk Capacity:** Kapasitas maksimum mutlak yang sanggup diserap organisasi tanpa kolaps.
- **Risk Appetite (Selera Risiko):** Tingkat dan jenis risiko yang secara umum bersedia diambil/diterima organisasi untuk mencapai sasaran.
- **Risk Tolerance:** Batas penyimpangan (*variance*) yang masih dapat diterima di sekitar *risk appetite* untuk sasaran operasional tertentu (tetap berada di bawah *Risk Capacity*).

---

### 2. PermenPANRB No. 5 Tahun 2020 — Pedoman Manajemen Risiko SPBE

**PermenPANRB No. 5 Tahun 2020** mengadaptasi ISO 31000:2018 secara khusus ke dalam penyelenggaraan Sistem Pemerintahan Berbasis Elektronik (SPBE) pada instansi pusat dan pemerintah daerah.

#### A. Struktur Tata Kelola Manajemen Risiko SPBE (Lampiran Bab II)

| Peran / Unit | Tugas dan Akuntabilitas Utama | Posisi dalam *Three Lines Model* / Praktik Instansi |
| :--- | :--- | :--- |
| **Komite Manajemen Risiko (KMR)** | Merumuskan kebijakan strategis MR SPBE tingkat instansi, menetapkan **Selera Risiko** instansi, serta memutus eskalasi risiko strategis lintas unit. | Lapisan pengarah eksekutif (dipimpin pimpinan instansi / Koordinator SPBE). |
| **Unit Pemilik Risiko (UPR)** | Unit kerja (dari level instansi/eselon tertinggi hingga terendah) yang memiliki proses bisnis/aset SPBE dan menjalankan MR SPBE. | Lini Pertama (*First Line*) — biro, direktorat, atau unit teknis pemilik sistem. |
| **Pemilik Risiko** | **Pimpinan UPR** yang bertanggung jawab penuh atas penerapan MR SPBE di unitnya dan menyetujui *Risk Register* unit. | Kepala Biro / Direktur / Kepala Pusat pemilik layanan. |
| **Koordinator Risiko** | Pejabat/pegawai yang ditunjuk Pemilik Risiko untuk mengoordinasikan manajemen risiko antar-pemangku kepentingan internal maupun eksternal UPR. | Pejabat penghubung koordinasi risiko lintas bagian/instansi. |
| **Pengelola Risiko** | Pejabat/pegawai yang ditunjuk Pemilik Risiko untuk menjalankan **operasional harian** MR SPBE (identifikasi, analisis, penyusunan *Risk Register*, pemantauan). | Staf fungsional teknis seperti **Pranata Komputer Ahli Pertama**. |
| **Unit Kepatuhan Risiko (UKR)** | Mengawasi dan mengevaluasi kepatuhan proses penerapan MR SPBE terhadap pedoman dan kebijakan instansi. | Diemban oleh **APIP** (*Aparat Pengawasan Intern Pemerintah* / Inspektorat — Lini Ketiga). |

#### B. 16 Kategori Risiko SPBE (Formulir 2.6) vs 7 Area Dampak (Formulir 2.7)

Kesalahan paling sering di soal CAT adalah menukar **Kategori Risiko** (sumber/domain penyebab kejadian) dengan **Area Dampak** (konsekuensi/efek yang diderita instansi):

- **16 Kategori Risiko SPBE (Sumber / Penyebab):**
  1. Rencana Induk SPBE Nasional
  2. Arsitektur SPBE
  3. Peta Rencana SPBE
  4. Proses Bisnis
  5. Rencana dan Anggaran
  6. Inovasi
  7. Kepatuhan terhadap Peraturan
  8. Pengadaan Barang dan Jasa
  9. Proyek Pembangunan/Pengembangan Sistem
  10. Data dan Informasi
  11. Infrastruktur SPBE (pusat data, jaringan intra, perangkat keras/lunak)
  12. Aplikasi SPBE
  13. Keamanan SPBE (kerahasiaan, keutuhan, ketersediaan, keaslian, kenirsangkalan)
  14. Layanan SPBE
  15. SDM SPBE
  16. Bencana Alam

- **7 Area Dampak Risiko SPBE (Akibat / Konsekuensi):**
  1. **Finansial** (kerugian/pembengkakan biaya anggaran)
  2. **Reputasi** (penurunan kepercayaan masyarakat/pemangku kepentingan)
  3. **Kinerja** (terhambatnya pencapaian sasaran atau target kinerja SPBE)
  4. **Layanan Organisasi** (terganggunya pemberian layanan publik/internal)
  5. **Operasional dan Aset TIK** (kerusakan sistem, aset, dan aktivitas operasional TIK)
  6. **Hukum dan Regulasi** (potensi sanksi hukum, denda, atau tuntutan pelanggaran peraturan)
  7. **Sumber Daya Manusia** (dampak fisik maupun mental pegawai)

> **Contoh Klasifikasi Tepat:** Portal survei bocor akibat salah konfigurasi kontrol akses API → **Kategori Risiko:** *Aplikasi SPBE* dan *Keamanan SPBE*; **Area Dampak:** *Reputasi* (kepercayaan publik turun), *Layanan Organisasi* (jadwal rilis terganggu), dan *Hukum & Regulasi* (sanksi pelindungan data).

#### C. Kriteria Skala & Matriks Analisis Risiko 5×5 Non-Linear (Formulir 2.9.A & 2.9.B)

Skala **Level Kemungkinan** (1–5): `1 = Hampir Tidak Terjadi`, `2 = Jarang Terjadi`, `3 = Kadang-kadang Terjadi`, `4 = Sering Terjadi`, `5 = Hampir Pasti Terjadi`.
Skala **Level Dampak** (1–5): `1 = Tidak Signifikan`, `2 = Kurang Signifikan`, `3 = Cukup Signifikan`, `4 = Signifikan`, `5 = Sangat Signifikan`.

Berbeda dari matriks perkalian linear biasa (`K × D`), **Formulir 2.9.A PermenPANRB 5/2020** menggunakan pembobotan **non-linear** (skala unik `1–25`) yang memberi bobot tinggi pada risiko **Low-Frequency High-Impact** (jarang terjadi namun berdampak katastropik):

| Level Kemungkinan \ Level Dampak | 1 (Tidak Signifikan) | 2 (Kurang Signifikan) | 3 (Cukup Signifikan) | 4 (Signifikan) | 5 (Sangat Signifikan) |
| :--- | :-: | :-: | :-: | :-: | :-: |
| **5 (Hampir Pasti Terjadi)** | 9 | 15 | 18 | 23 | 25 |
| **4 (Sering Terjadi)** | 6 | 12 | 16 | 19 | 24 |
| **3 (Kadang-kadang Terjadi)** | 4 | 10 | 14 | 17 | 22 |
| **2 (Jarang Terjadi)** | 2 | 7 | 11 | 13 | 21 |
| **1 (Hampir Tidak Terjadi)** | 1 | 3 | 5 | 8 | **20** |

Pengelompokan **Level Risiko SPBE (Formulir 2.9.B)** berdasarkan Besaran Risiko di atas:
- **1 – 5 (Level 1 — Sangat Rendah, Biru):** Umumnya tidak diperlukan tindakan penanganan aktif (cukup pantau).
- **6 – 10 (Level 2 — Rendah, Hijau):** Diambil tindakan bila diperlukan / sesuai selera risiko.
- **11 – 15 (Level 3 — Sedang, Kuning):** Diambil tindakan sesuai prioritas dan ketersediaan sumber daya.
- **16 – 20 (Level 4 — Tinggi, Jingga):** Wajib ditangani prioritas tinggi (termasuk `K=1, D=5 → 20`!).
- **21 – 25 (Level 5 — Sangat Tinggi / Kritis, Merah):** Wajib segera ditangani dan dipantau ketat pimpinan puncak.

> **Jebakan CAT Utama:** Pada soal kegagalan total pasokan listrik ganda (`K = 1`, `D = 5`) dengan Selera Risiko `12`, perkalian naif `1 × 5 = 5` adalah **SALAH**. Matriks PermenPANRB 5/2020 memetakan `(K=1, D=5)` menjadi **20 (Level 4: Tinggi)** sehingga melampaui Selera Risiko `12` dan **wajib ditangani**! Demikian pula `(K=3, D=4)` menghasilkan **17 (Tinggi)**, dan `(K=3, D=2)` menghasilkan **10 (Rendah)**.

#### D. Opsi Penanganan Risiko Negatif vs Risiko Positif (Lampiran Bab III)

| Jenis Risiko | Opsi Penanganan Resmi PermenPANRB 5/2020 | Makna & Contoh Penerapan |
| :--- | :--- | :--- |
| **Risiko Negatif** *(Ancaman / Kegagalan)* | 1. **Eskalasi** | Menaikkan penanganan risiko ke tingkat otoritas/UPR lebih tinggi di luar kewenangan unit. |
| | 2. **Mitigasi** | Menurunkan kemungkinan dan/atau dampak (misal menerapkan MFA, enkripsi, *patching*, redundansi). |
| | 3. **Transfer** | Mengalihkan sebagian/seluruh beban kerugian ke pihak ketiga (asuransi siber, klausul penalti SLA vendor). |
| | 4. **Penghindaran (*Avoid*)** | Menghentikan atau mengganti aktivitas/aplikasi berisiko (misal mematikan aplikasi *legacy* rentan yang tak lagi bisa ditambal). |
| | 5. **Penerimaan (*Accept*)** | Menerima risiko secara sadar & terdokumentasi jika nilai di bawah Selera Risiko atau biaya kontrol melampaui nilai aset. |
| **Risiko Positif** *(Peluang Inovasi)* | 1. **Eskalasi** | Menaikkan peluang lintas unit ke level pimpinan yang berwenang. |
| | 2. **Eksploitasi** | Memastikan peluang pasti terwujud (mendorong probabilitas ke 100%, misal mengalokasikan tim terbaik ke proyek prioritas). |
| | 3. **Peningkatan (*Enhance*)** | Memperbesar peluang terjadinya atau meningkatkan dampak manfaat positifnya. |
| | 4. **Pembagian / Berbagi (*Share*)** | Bermitra dengan pihak/instansi lain agar peluang terwujud bersama ketika kapasitas internal terbatas (misal kerja sama GPU untuk model AI klasifikasi kuesioner). |
| | 5. **Penerimaan (*Accept*)** | Memanfaatkan peluang apabila muncul tanpa alokasi investasi ekstra khusus. |

#### E. Komponen Wajib Risk Register SPBE
Dokumen **Risk Register** (Profil Risiko & Rencana Penanganan Risiko) minimal memuat: kode/pernyataan risiko, kategori risiko, penyebab, dampak dan area dampak, pengendalian eksisting, skor kemungkinan/dampak/besaran risiko (*inherent*), perbandingan terhadap Selera Risiko, opsi & rencana aksi penanganan, penanggung jawab (*PIC*) & jadwal target, serta target nilai *Residual Risk*.

---

### 3. NIST SP 800-30 Rev. 1 & ISO/IEC 27005:2022

#### A. NIST SP 800-30 Rev. 1 (*Guide for Conducting Risk Assessments*)
Menjelaskan model risiko keamanan TI melalui interaksi komponen:
- **Threat Source (Sumber Ancaman):** Dibagi menjadi **Adversarial** (pelaku berkehendak/niat jahat seperti peretas eksternal, *APT*, *insider* nakal—dinilai berdasar *Capability, Intent, Targeting*) dan **Non-Adversarial** (ketidaksengajaan staf/*human error*, kegagalan perangkat keras/*structural*, serta bencana alam/*environmental*).
- **Threat Event:** Peristiwa aktual yang dipicu oleh sumber ancaman (misal eksploitasi SQLi, salah konfigurasi *bucket*, pemadaman gardu).
- **Vulnerability & Predisposing Conditions:** Kelemahan pada sistem/prosedur/kontrol serta kondisi pendukung (misal arsitektur datar tanpa segmentasi) yang memungkinkan *threat event* berhasil menimbulkan dampak.
- **4 Langkah Siklus Asesmen NIST SP 800-30:** *Prepare for Assessment → Conduct Assessment → Communicate Results → Maintain Assessment*.

#### B. ISO/IEC 27005:2022 — *Event-Based* vs *Asset-Based Approach* (Klausul 7.2)
**ISO/IEC 27005:2022** berfungsi sebagai pedoman teknis manajemen risiko keamanan informasi (*non-certifiable*) untuk mendukung SMKI ISO/IEC 27001. Pembaruan edisi 2022 pada Klausul 7.2 menegaskan organisasi bebas memilih salah satu atau kombinasi dua pendekatan identifikasi risiko berikut:

| Aspek | Pendekatan Berbasis Peristiwa (*Event-Based*) | Pendekatan Berbasis Aset (*Asset-Based*) |
| :--- | :--- | :--- |
| **Titik Awal Analisis** | Dimulai dari **skenario kejadian/peristiwa** strategis maupun operasional beserta sumber risiko dan konsekuensinya. | Dimulai dari **daftar/inventarisasi aset** (aset primer informasi/proses bisnis & aset pendukung TI), lalu memetakan ancaman dan kerentanannya. |
| **Kelebihan Utama** | Lebih ringkas, selaras langsung dengan bahasa proses bisnis & pimpinan, serta mudah mengaitkan skenario kompleks lintas sistem. | Sangat rinci pada level teknis infrastruktur/perangkat dan efektif memastikan tidak ada komponen TI yang terlewat dari kontrol. |
| **Kesesuaian Metode Analisis** | Dapat memakai metode kualitatif, semikuantitatif, maupun kuantitatif. | Dapat memakai metode kualitatif, semikuantitatif, maupun kuantitatif. |
| **Kepatuhan ISO 27001:2022** | Sah dipakai untuk memenuhi Klausul 6.1.2 SMKI. | Sah dipakai untuk memenuhi Klausul 6.1.2 SMKI. |
MD,
            'key_points' => [
                '8 Prinsip ISO 31000:2018: Integrated (menyatu ke keputusan/proyek), Structured & Comprehensive, Customized, Inclusive (libatkan stakeholder), Dynamic, Best Available Info, Human & Cultural Factors (perilaku SDM), Continual Improvement',
                'Pusat Kerangka Kerja (Framework) ISO 31000:2018 adalah Leadership and Commitment yang menyediakan anggaran, kebijakan, dan akuntabilitas',
                '3 Sub-tahapan Risk Assessment berurutan: Identifikasi -> Analisis (besaran skor) -> Evaluasi (bandingkan terhadap Selera Risiko & buat prioritas)',
                'Struktur PermenPANRB 5/2020: KMR (kebijakan/selera risiko) -> UPR (unit kerja pelaksana) -> Pemilik Risiko (pimpinan unit) -> Pengelola Risiko (harian/Prakom) -> UKR (APIP pengawas kepatuhan)',
                'PermenPANRB 5/2020: 16 Kategori Risiko = domain/sumber penyebab (Aplikasi, Keamanan SPBE, Infrastruktur); 7 Area Dampak = konsekuensi/akibat (Finansial, Reputasi, Kinerja, Layanan, Operasional TIK, Hukum, SDM)',
                'Matriks 5x5 Formulir 2.9.A bersifat non-linear (bukan kali biasa): Low-Frequency High-Impact (K=1, D=5) bernilai 20 (Tinggi), (K=3, D=4) = 17 (Tinggi), (K=3, D=2) = 10 (Rendah)',
                'Opsi Risiko Positif/Peluang PermenPANRB 5/2020: Eskalasi, Eksploitasi, Peningkatan, Berbagi (kemitraan keterbatasan GPU/SDM), Penerimaan — jangan tertukar Mitigasi/Transfer/Avoid untuk risiko negatif',
                'Residual Risk > Risk Appetite menuntut iterasi mitigasi tambahan atau eskalasi formal ke Pemilik Risiko/KMR, bukan mengubah kriteria dampak atau menutup risiko',
                'NIST SP 800-30 membedakan Threat Source Adversarial (niat + kapabilitas + target) vs Non-Adversarial; ISO/IEC 27005:2022 menyediakan identifikasi Event-based vs Asset-based',
            ],
        ],
        [
            'slug' => 'keamanan-informasi-iso-27001-dan-bcp-drp',
            'title' => 'Keamanan Informasi (ISO/IEC 27001, BSSN SPBE, UU PDP) & BCP/DRP',
            'summary_md' => <<<'MD'
Subtopik ini membahas implementasi teknis dan kepatuhan regulasi keamanan informasi: **ISO/IEC 27001:2022** (93 kontrol Annex A dalam 4 tema, SoA, Klausul 6.1.2, serta klasifikasi kontrol *Preventive/Detective/Corrective/Deterrent/Compensating*), **Kriptografi & PKI** (*Hybrid Encryption*, `HMAC` vs *Digital Signature*, `TLS 1.3` vs `KMS/Vault`, `CRL` vs `OCSP Stapling`), **Regulasi Nasional** (`UU PDP 27/2022`, `PerBSSN 4/2021`, `PerBSSN 8/2020`, `PP 71/2019`), **Indeks KAMI v4.2**, **CVSS v3.1**, **NIST SP 800-61**, serta arsitektur **BIA, BCP & DRP**.
MD,
            'detail_md' => <<<'MD'
### 1. ISO/IEC 27001:2022 — SMKI, Klausul 6.1.2, SoA & 93 Kontrol

#### A. ISO/IEC 27001:2022 (*Certifiable*) vs ISO/IEC 27005:2022 (*Non-Certifiable*)
- **ISO/IEC 27001:2022** adalah standar **persyaratan (*requirements*)** Sistem Manajemen Keamanan Informasi (SMKI) yang mencakup Klausul 4–10 dan kontrol Annex A serta **dapat diaudit untuk sertifikasi resmi**.
- **ISO/IEC 27005:2022** adalah standar **pedoman (*guidelines*)** teknis manajemen risiko yang **tidak untuk disertifikasi**, melainkan mendukung pelaksanaan Klausul 6.1.2 dan 8.2 pada ISO 27001.
- **Klausul 6.1.2 ISO/IEC 27001:2022:** Sejak edisi 2013 hingga 2022, standar ini menyelaraskan diri dengan ISO 31000 dan **tidak lagi memaksakan metode identifikasi kaku berbasis aset–ancaman–kerentanan**. Organisasi bebas memilih pendekatan (*event-based* maupun *asset-based*) selama mampu mengidentifikasi risiko hilangnya **Kerahasiaan, Keutuhan, dan Ketersediaan (CIA)** informasi dalam lingkup SMKI, menetapkan kriteria penerimaan risiko, dan menentukan **Pemilik Risiko (*Risk Owners*)** yang akuntabel.
- **Statement of Applicability (SoA — Klausul 6.1.3 d):** Dokumen wajib yang mencatat seluruh kontrol Annex A yang relevan/diterapkan, justifikasi pemilihan atau pengecualiannya (*exclusion*), serta status implementasi di organisasi.

#### B. Empat Tema & 93 Kontrol Annex A ISO/IEC 27001:2022
Edisi 2022 menyederhanakan dan memperbarui 114 kontrol (14 domain pada edisi 2013) menjadi **93 kontrol** dalam **4 tema**:
1. **Organizational Controls (Klausul 5 — 37 kontrol):** Kebijakan keamanan informasi, pemisahan tugas (*Segregation of Duties / SoD*), manajemen aset, hubungan pemasok (*Supplier Relationships* — menangkal *Supply Chain Attack*), intelijen ancaman, serta manajemen insiden.
2. **People Controls (Klausul 6 — 8 kontrol):** Penyaringan latar belakang kandidat (*background screening*) sebelum perekrutan, syarat kontrak kerja/NDA, pelatihan & kesadaran keamanan (anti-*phishing/spear phishing*), proses disipliner, serta aturan kerja jarak jauh (*remote working*).
3. **Physical Controls (Klausul 7 — 14 kontrol):** Perimeter keamanan fisik, kartu akses biometrik/CCTV ruang server, proteksi kelistrikan/lingkungan (UPS, genset, HVAC, pemadam non-air), kebijakan *clear desk & clear screen*, serta penghapusan/pembersihan media penyimpanan aman sebelum dibuang/dilelang (*media sanitization* sesuai **NIST SP 800-88**: *Clear, Purge, Destroy* agar data tidak dapat dipulihkan secara forensik).
4. **Technological Controls (Klausul 8 — 34 kontrol):** Manajemen autentikasi & hak akses (*RBAC/ABAC, Least Privilege, MFA*), kriptografi & manajemen kunci, keamanan jaringan & segmentasi, pencatatan log & pemantauan (*SIEM*), pencegahan kebocoran data (*DLP*), *backup*, *secure coding*, serta pengujian kerentanan (*VA/Pentest*).

#### C. Klasifikasi Kontrol Berdasarkan Dimensi & Fungsi Waktu

| Fungsi / Waktu Kontrol | Definisi Operasional | Contoh Konkret Teknis & Administratif |
| :--- | :--- | :--- |
| **Preventive** | Mencegah insiden atau akses tidak sah terjadi sejak awal. | *MFA*, *Firewall*, *RBAC/Least Privilege*, enkripsi, *Segregation of Duties* (SoD: pembuat kode ≠ operator rilis produksi), *background screening* kandidat DBA. |
| **Detective** | Mendeteksi, mencatat, atau memberi peringatan atas penyimpangan yang sedang/telah terjadi. | Agen *File Integrity Monitoring (FIM)* + alert SOC, *IDS*, korelasi log *SIEM*, audit rekonsiliasi hak akses kuartalan, rekaman CCTV. |
| **Corrective** | Memulihkan/memperbaiki sistem ke kondisi aman setelah penyimpangan terdeteksi. | Skrip orkestrasi me-*rollback* konfigurasi dari *immutable baseline* & memblokir IP sumber reaktif pasca-alert FIM, *patching* celah, *restore backup*. |
| **Deterrent** | Mengurungkan niat calon pelaku secara psikologis/hukum sebelum pelanggaran dilakukan. | Banner peringatan hukum resmi pada layar login *SSH* mengenai ancaman pidana akses ilegal; rambu pemberitahuan pengawasan kamera 24 jam di koridor pusat data. |
| **Compensating** | Kontrol alternatif/pengganti sementara ketika kontrol ideal utama belum layak dilakukan. | Memasang *WAF virtual patching*, isolasi akses via VPN khusus, dan audit log ketat untuk aplikasi di atas OS *End of Life* selama menunggu migrasi 8 bulan. |
| **Directive & Recovery** | *Directive* = aturan/SOP pengarah perilaku manusia; *Recovery* = pemulihan skala besar pasca-bencana. | *Directive:* SOP pengelolaan kata sandi; *Recovery:* failover ke situs DRC dan *rebuild* penuh server bersih. |

> **Pola Jebakan Kontrol:** Selalu pisahkan **Dimensi** (*Administratif/Organisasional* seperti SoD, *screening*, dan *access review* vs *Teknis* vs *Fisik*) dan **Fungsi** (banner = *Deterrent*, bukan *Preventive*; FIM = *Detective*, bukan *Preventive*; *rollback* otomatis = *Corrective*, bukan *Preventive*).

---

### 2. Prinsip Keamanan Modern, Kriptografi & PKI

#### A. Prinsip Pertahanan & Kontrol Akses Modern
- **Triad CIA + Authenticity + Non-repudiation:** *Confidentiality* (enkripsi, kontrol akses), *Integrity* (hashing, HMAC, tanda tangan digital), *Availability* (redundansi, load balancing, anti-DDoS), *Authenticity* (pembuktian keaslian identitas pengirim/sumber), dan *Non-repudiation* (nir-sangkal hukum).
- **Defense in Depth:** Pertahanan berlapis dari perimeter jaringan, host, aplikasi, data, hingga SDM sehingga kegagalan satu lapisan tidak langsung membobol aset utama.
- **Zero Trust Architecture (NIST SP 800-207):** Bertumpu pada prinsip ***Never Trust, Always Verify***—tidak mempercayai lalu lintas hanya karena sudah berada di jaringan internal/LAN; setiap permintaan wajib diautentikasi, diotorisasi secara kontekstual, dan dibatasi hak minimal (*Least Privilege*) + mikrosegmentasi.
- **Authentication vs Authorization:** *Authentication* memverifikasi identitas ("siapa Anda" — misal login + MFA); *Authorization* menentukan hak akses atas sumber daya ("apa yang boleh Anda lakukan" — via **RBAC** berbasis jabatan/peran atau **ABAC** berbasis atribut konteks).
- **Keamanan Kredensial & Aplikasi Web:**
  - Kata sandi pengguna wajib disimpan memakai **adaptive slow password hashing** seperti **Argon2id** atau **bcrypt** dengan **salt unik** per pengguna (bukan SHA-256 cepat tanpa salt yang rentan *GPU cracking* & *rainbow table*).
  - Serangan **Credential Stuffing** (pemanfaatan ulang kata sandi bocor dari situs lain) paling efektif diblokir oleh **Multi-Factor Authentication (MFA)**.
  - Berkas sensitif unggahan pengguna (KTP, SKD, dokumen mikro survei) dilarang ditaruh di folder `public/` web server tanpa otorisasi; harus disimpan di *private storage* dan disajikan lewat kontrol akses aplikasi.

#### B. Hybrid Encryption, HMAC vs Digital Signature & PKI X.509

| Mekanisme Kriptografi | Prinsip Kerja & Keunggulan | Batasan Kritis & Kasus Penggunaan Tepat |
| :--- | :--- | :--- |
| **Hybrid Encryption** *(Simetris + Asimetris)* | Berkas besar (ratusan MB) dienkripsi cepat menggunakan kunci simetris acak sekali pakai (**AES-256-GCM** dengan sifat *AEAD*), lalu kunci sesi kecil (32 byte) itu dienkripsi memakai kunci publik **RSA / ECDH** penerima. | Mengatasi keterbatasan ukuran blok dan kelambatan matematis enkripsi langsung RSA atas file besar; penerima mendekripsi kunci sesi menggunakan **kunci privatnya** (bukan kunci publik yang sama!). |
| **HMAC-SHA256** *(FIPS 198-1)* | Kode autentikasi pesan memakai **satu kunci rahasia bersama (*shared secret*)** antara pengirim dan penerima. Komputasi sangat cepat untuk payload teks, JSON, maupun biner. | Menjamin **Integrity + Authentication** internal (seperti *webhook* antar-*microservice*), namun **TIDAK memberi *Non-repudiation*** karena penerima juga memegang kunci rahasia yang sama dan bisa membuat tag identik. |
| **Digital Signature** *(ECDSA / RSA — FIPS 186)* | Pesan di-*hash* lalu ditandatangani memakai **kunci privat eksklusif** penanda tangan dan diverifikasi pihak mana pun lewat **kunci publik** pada sertifikat CA (misal BSrE BSSN). | Lebih lambat dibanding HMAC, tetapi menjamin **Integrity + Authenticity + Non-repudiation** persisten pada dokumen resmi (seperti SK pejabat atau PDF arsip). |
| **TLS 1.3** *(RFC 8446)* vs **KMS / Secrets Vault** | **TLS 1.3** mengenkripsi kanal komunikasi (*data-in-transit*) memakai *AEAD cipher suites* menggantikan SSLv3/TLS 1.0–1.1 yang usang. | TLS 1.3 **tidak** melindungi *data-at-rest* di disk/tabel DB, **tidak** mengamankan *hardcoded secret* di repositori Git, dan **tidak** memberi *non-repudiation* persisten pada file PDF setelah diterima. Kredensial API mitra yang harus dikirim ulang wajib memakai **enkripsi simetris dua arah** dengan kunci dikelola **KMS/HSM/Secrets Vault** (bukan *one-way hash* SHA-256). |
| **PKI X.509: CRL vs OCSP / OCSP Stapling** *(RFC 5280 & 6960)* | Memeriksa status pencabutan (*revocation*) sertifikat digital yang kunci privatnya bocor sebelum masa berlaku (`NotAfter`) habis. | Klien yang hanya mengecek rantai CA + tanggal kedaluwarsa, atau men-cache **CRL** lama dengan kebijakan *soft-fail*, tetap akan menerima sertifikat terkompromi. Wajib aktifkan pemeriksaan **OCSP / OCSP Stapling** dengan kebijakan penolakan ketat. |

---

### 3. Regulasi Keamanan Informasi & Privasi Data Nasional

#### A. UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)

1. **Pasal 4 — Klasifikasi Data Pribadi:**
   - **Data Pribadi yang Bersifat Umum:** Nama lengkap, jenis kelamin, kewarganegaraan, agama, status perkawinan, dan/atau data pribadi yang dikombinasikan untuk mengidentifikasi seseorang.
   - **Data Pribadi yang Bersifat Spesifik:** Data dan informasi **kesehatan**, **data biometrik**, **data genetika**, **catatan kejahatan**, **data anak**, **data keuangan pribadi**, dan/atau data lainnya sesuai ketentuan peraturan perundang-undangan. Pemrosesan data spesifik mewajibkan standar pengamanan ekstra, DPIA, dan DPO.
2. **Pasal 15 — Pengecualian Hak Subjek Data:** Hak-hak tertentu Subjek Data Pribadi (termasuk hak akses, koreksi, pembatasan, dan penghapusan) **dikecualikan** demi kepentingan: (a) pertahanan dan keamanan nasional, (b) proses penegakan hukum, (c) kepentingan umum penyelenggaraan negara, (d) pengawasan sektor jasa keuangan/moneter/stabilitas sistem keuangan, serta **(e) kepentingan statistik dan penelitian ilmiah** (ayat 2 menegaskan pengecualian hanya dalam rangka pelaksanaan ketentuan Undang-Undang, misal UU Statistik oleh BPS).
3. **Pasal 20 ayat (2) — Enam Dasar Pemrosesan yang Sah:** Persetujuan (*consent*) eksplisit **bukanlah satu-satunya dasar sah**! Enam dasar pemrosesan sah meliputi:
   - (1) Persetujuan yang sah secara eksplisit;
   - (2) Pemenuhan kewajiban perjanjian;
   - (3) **Pemenuhan kewajiban hukum Pengendali Data Pribadi**;
   - (4) Pelindungan kepentingan vital Subjek Data;
   - (5) **Pelaksanaan tugas dalam rangka kepentingan umum, pelayanan publik, atau pelaksanaan kewenangan Pengendali berdasarkan peraturan perundang-undangan**;
   - (6) Pemenuhan kepentingan yang sah lainnya (*legitimate interest*) dengan memperhatikan keseimbangan kepentingan.
   - *Implikasi Ujian:* Jika instansi memproses data bansos atau pencatatan wajib atas dasar (3) dan (5), surat pencabutan *consent* warga tidak otomatis memaksa penghapusan data tersebut.
4. **Pasal 34 — Penilaian Dampak Pelindungan Data Pribadi (*DPIA*):** Wajib dilakukan Pengendali Data jika pemrosesan berpotensi risiko tinggi (pengambilan keputusan otomatis berdampak hukum signifikan, pemrosesan **Data Pribadi Spesifik**, skala besar, evaluasi/penskoran sistematis, pencocokan data, penggunaan teknologi baru, atau pembatasan hak subjek data).
5. **Pasal 46 — Notifikasi Kegagalan Pelindungan Data (Maksimal 3 × 24 Jam):**
   - Pengendali Data Pribadi wajib menyampaikan pemberitahuan **secara tertulis** paling lambat **3 × 24 jam (72 jam)** sejak kegagalan diketahui kepada **Subjek Data Pribadi** **DAN** **Lembaga (Otoritas PDP)**.
   - Muatan minimal **3 hal wajib:** (1) Data Pribadi yang terungkap, (2) kapan dan bagaimana Data Pribadi terungkap, serta (3) upaya penanganan dan pemulihan.
   - **Jebakan CAT:** Kewajiban ini tetap melekat pada **Pengendali Data** walau kebocoran terjadi di sistem vendor pihak ketiga (**Prosesor Data**), dan **tidak boleh ditahan** menunggu laporan audit forensik pihak ketiga selesai (pembaruan hasil forensik dapat menyusul).
6. **Pasal 53 — Kewajiban Penunjukan Pejabat/Petugas PDP (*DPO*):**
   Pengendali dan Prosesor Data (baik badan publik maupun swasta) wajib menunjuk DPO apabila memenuhi **salah satu atau lebih** syarat berikut (**bersifat alternatif *dan/atau*, BUKAN kumulatif!**):
   - (a) Pemrosesan dilakukan untuk kepentingan pelayanan publik;
   - (b) Kegiatan inti Pengendali memiliki sifat/lingkup/tujuan yang memerlukan **pemantauan secara teratur dan sistematis dalam skala besar** (contoh: aplikasi mobilitas swasta melacak geolokasi jutaan pengguna rutin); **dan/atau**
   - (c) Kegiatan inti Pengendali terdiri dari pemrosesan **Data Pribadi yang bersifat spesifik** dan/atau data tindak pidana dalam skala besar.
7. **Pasal 57 vs GDPR — Sanksi Administratif:**
   - Sanksi administratif UU PDP meliputi peringatan tertulis, penghentian sementara kegiatan pemrosesan, penghapusan/pemusnahan data, dan **denda administratif paling tinggi 2% (dua persen) dari pendapatan tahunan atau penerimaan tahunan** terhadap variabel pelanggaran (jangan tertukar batas **4% omzet global** milik **GDPR**, dan jangan tertukar sanksi **pidana** miliaran rupiah di Pasal 67–73 untuk kejahatan kesengajaan!).

#### B. Peraturan BSSN No. 4 Tahun 2021, Peraturan BSSN No. 8 Tahun 2020 & PP No. 71 Tahun 2019

| Regulasi | Lingkup & Kewajiban Kunci yang Sering Diujikan |
| :--- | :--- |
| **Peraturan BSSN No. 4 Tahun 2021** *(5 Unsur Data SPBE)* | Mewajibkan keamanan Data dan Informasi SPBE menjamin **Kerahasiaan, Keutuhan, Ketersediaan, Keaslian (*Authenticity*), dan Kenirsangkalan (*Non-repudiation*)**. Karena TLS 1.3 hanya mengamankan kanal transit, berkas SK/PDF persisten tetap wajib dibubuhi **Tanda Tangan Digital**. |
| **Peraturan BSSN No. 4 Tahun 2021** *(5 Standar Teknis)* | Mencakup Data & Informasi, **Aplikasi SPBE** (wajib uji keamanan menyeluruh *Vulnerability Assessment* + **Penetration Testing**, kriptografi mutakhir, serta manajemen kunci aman tidak *hardcoded*), **SPL**, **Jaringan Intra SPBE** (pertukaran data antar-instansi wajib via SPL + Jaringan Intra, **dilarang mengekspos port DB langsung ke internet** meski memakai password/IP allowlist), dan Pusat Data SPBE. |
| **Peraturan BSSN No. 8 Tahun 2020** *(SMPI & Pasal 33)* | PSE (terutama **SE Kategori Strategis**) wajib menerapkan dan mensertifikasi SMPI berbasis **SNI ISO/IEC 27001** serta berkoordinasi dengan **CSIRT / Gov-CSIRT**. Menurut **Pasal 33**, sertifikat berlaku maks **3 tahun** dengan audit pengawasan (*surveillance*) minimal sekali setahun, dan **insiden keamanan dapat memicu audit khusus** di luar jadwal rutin. |
| **PP No. 71 Tahun 2019 — Pasal 20** *(PSE Lingkup Publik)* | Wajib mengelola, memproses, dan menyimpan Sistem Elektronik serta Data Elektronik **di wilayah Indonesia** (pengecualian luar negeri hanya bila **teknologi belum tersedia di dalam negeri** berdasar penetapan komite—bukan karena penghematan biaya!), serta wajib memiliki BCP/DRC teruji nyata. |
| **PP No. 71 Tahun 2019 — Pasal 21** *(PSE Lingkup Privat)* | Dapat mengelola, memproses, dan/atau menyimpan Sistem Elektronik serta Data Elektronik di dalam atau di luar wilayah Indonesia dengan syarat menjamin efektivitas pengawasan K/L dan akses penegakan hukum. |

---

### 4. Indeks KAMI v4.2 BSSN & CVSS v3.1

#### A. Indeks KAMI v4.2 BSSN (Skor Kesiapan Maksimal `645`)
**Indeks KAMI** adalah instrumen asesmen mandiri (*self-assessment*) berbasis SNI ISO/IEC 27001 yang mengukur kesiapan dan kematangan pengamanan informasi di instansi/PSE pada area Tata Kelola, Pengelolaan Risiko, Kerangka Kerja, Pengelolaan Aset, Teknologi Keamanan Informasi, serta Suplemen.

Evaluasi selalu dimulai dari **Kategorisasi Sistem Elektronik (Skor SE)**:
- **Kategori Rendah:** Skor SE `10 – 15`
- **Kategori Tinggi:** Skor SE `16 – 34`
- **Kategori Strategis:** Skor SE `35 – 50`

Skor kesiapan akhir yang sama menghasilkan predikat kelayakan berbeda tergantung Kategori SE-nya:

| Kategori SE (Skor SE) | Tidak Layak | Pemenuhan Kerangka Kerja Dasar | Cukup Baik | Baik |
| :--- | :-: | :-: | :-: | :-: |
| **Rendah** (`10 – 15`) | `0 – 174` | `175 – 312` | `313 – 535` | `536 – 645` |
| **Tinggi** (`16 – 34`) | `0 – 272` | `273 – 455` | `456 – 583` *(atau s.d. `589`)* | `584 – 645` |
| **Strategis** (`35 – 50`) | `0 – 333` | `334 – 535` | `536 – 609` | `610 – 645` |

- **Tingkat Kematangan (*Maturity Level* I – V):** Skala 9 tingkat (`I, I+, II, II+, III, III+, IV, IV+, V`). Untuk siap mengajukan audit sertifikasi formal **SNI ISO/IEC 27001**, organisasi wajib mencapai minimal **Tingkat III+** (terdefinisi, terdokumentasi, diterapkan konsisten, dan mulai terukur) di seluruh area evaluasi utama—bukan Tingkat II/II+ (masih sebagian/informal) dan tidak perlu menunggu Tingkat V (*Optimal*).

#### B. CVSS v3.1 (Common Vulnerability Scoring System)
- **Base Metrics** *(intrinsik & konstan terhadap kerentanan)*:
  - *Exploitability:* `Attack Vector (AV)`, `Attack Complexity (AC)`, `Privileges Required (PR)`, `User Interaction (UI)`.
  - *Scope (`S`):* **`Unchanged (S:U)`** jika dampak terbatas pada otoritas keamanan komponen rentan; **`Changed (S:C)`** jika eksploitasi melampaui batas otoritas komponen rentan dan memengaruhi sumber daya di otoritas komponen lain (*impacted component*, misal *container escape* ke sistem host). `Scope: Changed` **memperbesar *Impact Sub-Score*** dan ikut menaikkan bobot `PR` (*Low/High*).
  - *Impact:* `Confidentiality (C)`, `Integrity (I)`, `Availability (A)`.
- **Temporal Metrics** *(berubah seiring waktu)*: Kematangan kode eksploit (*Exploit Code Maturity*), **ketersediaan *patch* (*Remediation Level*)**, serta kepercayaan laporan (*Report Confidence*).
- **Environmental Metrics** *(konteks sistem internal organisasi)*: Mengukur paparan jaringan lokal (*Modified Attack Vector*, misal layanan hanya internal di balik VPN) dan kekritisan aset (*Confidentiality/Integrity/Availability Requirement*). **Prioritas *patching* internal** wajib memadukan skor Base dengan **metrik Environmental**.

---

### 5. Penanganan Insiden Siber (NIST SP 800-61 Rev. 2)

Empat fase siklus **NIST SP 800-61 Rev. 2** secara berurutan:
1. **Preparation:** Menyiapkan tim CSIRT, kebijakan, alat forensik, akses SIEM/log, serta koordinasi dengan Gov-CSIRT/BSSN.
2. **Detection & Analysis:** Mengidentifikasi anomali melalui SIEM/IDS, memverifikasi indikator kompromi (*IoC*), menentukan cakupan insiden, serta mendokumentasikan kronologi.
3. **Containment, Eradication & Recovery:**
   - **Short-Term Containment:** Hentikan eskalasi seketika sambil menjaga bukti forensik—**isolasi segmen jaringan / VLAN *quarantine***, cabut token/sesi, rotasi kredensial darurat, serta ambil **snapshot memori & disk forensik**. **KESALAHAN FATAL:** langsung memformat ulang (*wipe and rebuild*) atau mematikan daya mendadak (*hard power off*) karena memusnahkan bukti memori/jejak pelaku dan tidak menutup celah awal!
   - **Long-Term Containment:** Terapkan tambalan atau aturan firewall sementara agar sistem produksi terbatas tetap bertahan selagi lingkungan bersih disiapkan.
   - **Eradication:** Hapus seluruh artefak berbahaya, akun belakang (*backdoor*), dan **tutup akar penyebab/celah kerentanan** agar server tidak terinfeksi ulang.
   - **Recovery:** Bangun ulang server dari ***known-good image***, pulihkan data dari *backup* bersih yang terverifikasi, dan pantau ketat sebelum dibuka kembali.
4. **Post-Incident Activity:** Rapat evaluasi (*lessons learned*), pembaruan SOP, dan penyesuaian aturan deteksi.

---

### 6. BIA, BCP & DRP (ISO 22301, ISO/IEC 27031 & NIST SP 800-34)

#### A. Perbedaan BCP vs DRP & Hubungan Metrik Pemulihan
- **BCP (*Business Continuity Plan*):** Rencana menyeluruh untuk menjaga kelangsungan seluruh proses bisnis kritis organisasi (SDM, gedung kerja alternatif, proses manual darurat, komunikasi publik, vendor, serta TI) saat gangguan besar.
- **DRP (*Disaster Recovery Plan*):** Bagian teknis dari BCP yang berfokus pada pemulihan infrastruktur TI, sistem aplikasi, jaringan, dan basis data ke kondisi operasional.
- **Rumus Waktu Pemulihan Wajib:**
  - `RPO` (*Recovery Point Objective*): Batas maksimum kehilangan data ke belakang yang masih dapat diterima (menentukan frekuensi *backup*/replikasi). Wajib dilengkapi **monitoring & alerting atas *replication lag*** agar RPO desain tidak jebol diam-diam!
  - `RTO` (*Recovery Time Objective*): Batas waktu pemulihan infrastruktur/server dan aplikasi hingga kembali hidup.
  - `WRT` (*Work Recovery Time*): Waktu pasca-infrastruktur hidup yang dibutuhkan untuk memverifikasi integritas basis data, rekonsiliasi log transaksi, dan pengujian fungsional sebelum layanan dibuka ke publik.
  - `MTD` (*Maximum Tolerable Downtime*): Batas gangguan total maksimum sebelum kerusakan bisnis/layanan permanen terjadi. **Kewajiban mutlak:** `RTO + WRT ≤ MTD` (sehingga `RTO_maks = MTD - WRT`).

#### B. Perbandingan 4 Tipe DRC & Jebakan Arsitektur

| Tipe DRC | Kondisi Infrastruktur & Data | Estimasi RTO & Biaya | Jebakan Audit & Proporsionalitas |
| :--- | :--- | :--- | :--- |
| **Cold Site** | Hanya ruangan fisik berpendingin, rak kosong, jaringan listrik cadangan, dan genset **tanpa server/perangkat jaringan terpasang**. | RTO paling lama (berhari-hari hingga minggu); biaya terendah. | Sering disalahklaim sebagai *Warm Site* di dokumen DRP, padahal pengadaan & instalasi server dari nol pasti melanggar RTO beberapa jam serta melanggar kesiapan BCP Pasal 20 PP 71/2019. |
| **Warm Site** | Perangkat server dan jaringan **sudah terpasang**, tetapi data/aplikasi belum tersinkron *real-time* (harus *restore backup* saat bencana). | RTO menengah (jam hingga 1 hari); biaya moderat. | Proporsional untuk sistem prioritas menengah/rendah (misal `MTD = 48 jam`) daripada menghamburkan anggaran untuk *Mirror Site*. |
| **Hot Site** | Server, aplikasi, dan replikasi data tersinkronisasi dekat *real-time*, siap mengambil alih beban dengan cepat. | RTO cepat (menit hingga beberapa jam); biaya tinggi. | Tetap rentan apabila ditempatkan satu zona bencana dengan DC utama atau masih memiliki ketergantungan *Single Point of Failure* eksternal. |
| **Active-Active Mirror Site** | Replikasi sinkron penuh dua arah dan melayani beban bersamaan (`RPO = 0`). | RTO tercepat (detik s.d. ≤ 15 menit); biaya termahal. | Pemborosan (*misallocation of controls*) jika dipakai untuk aplikasi arsip non-kritis, dan bermasalah jika jaraknya terlalu dekat di satu kota rawan gempa/listrik sama. |

- **Tiga Aturan Kritis BIA & DRP:**
  1. **Geographic Diversity:** Jangan menempatkan DC utama dan DRC hanya berjarak dekat (misal 35 km) pada jalur patahan gempa, zona banjir, atau gardu induk listrik regional yang sama—risiko ***correlated / common-mode failure*** dapat melumpuhkan keduanya bersamaan (tetap pastikan keduanya di **wilayah Indonesia** untuk PSE Publik!).
  2. **End-to-End RTO & Dependensi Pihak Ketiga:** BIA harus memetakan ketergantungan eksternal (SSO, gerbang SMS OTP vendor tunggal, API mitra). Jika server DRC menyala dalam 45 menit tetapi SSO/SMS OTP vendor lumpuh 12 jam tanpa jalur cadangan (misal *multi-provider OTP* atau TOTP lokal), maka **RTO end-to-end gagal**.
  3. **Pengujian Berkala:** Dokumen DRP wajib diuji rutin via *Tabletop Exercise* maupun simulasi *Failover* nyata untuk memverifikasi akurasi `RTO`, `WRT`, dan skrip pemulihan sebelum bencana terjadi.
MD,
            'key_points' => [
                'ISO/IEC 27001:2022 = standar persyaratan SMKI (certifiable), Klausul 6.1.2 bebas metode fokus risiko hilangnya CIA + Risk Owner, wajib dokumen SoA, serta memuat 93 kontrol dalam 4 tema (37 Org, 8 People, 14 Physical, 34 Tech)',
                'Fungsi Kontrol: Deterrent (banner SSH, papan CCTV), Preventive (MFA, SoD, screening), Detective (FIM, SIEM, access review kuartalan), Corrective (rollback baseline, blokir IP reaktif), Compensating (WAF virtual patching + VPN di OS EoL)',
                'Kriptografi: Hybrid Encryption (AES-256-GCM payload + RSA/ECDH session key); HMAC (shared secret, cepat, TANPA non-repudiation) vs Digital Signature (kunci privat eksklusif, ADA non-repudiation); TLS 1.3 (in-transit) vs KMS/Vault (at-rest); cek pencabutan sertifikat via CRL/OCSP Stapling',
                'UU PDP 27/2022: Pasal 4 (Data Umum vs Spesifik: kesehatan, biometrik, genetika, kejahatan, anak, keuangan); Pasal 15 (pengecualian statistik/riset sesuai UU); Pasal 20 (6 dasar sah, bukan hanya consent); Pasal 34 (DPIA risiko tinggi)',
                'UU PDP Lanjutan: Pasal 46 (Pengendali wajib lapor tertulis maks 3x24 jam ke Subjek + Lembaga, jangan tunggu forensik rampung); Pasal 53 (3 syarat DPO bersifat alternatif dan/atau); Pasal 57 (denda administratif maks 2% pendapatan/penerimaan tahunan, bukan 4% GDPR)',
                'PerBSSN 4/2021: 5 unsur Data SPBE (Kerahasiaan, Keutuhan, Ketersediaan, Keaslian, Kenirsangkalan); aplikasi wajib VA & Pentest + kriptografi aman; pertukaran antar-instansi wajib via SPL + Jaringan Intra (jangan ekspos port DB ke internet)',
                'PerBSSN 8/2020 Pasal 33: Sertifikat SMPI berlaku 3 thn + surveillance tahunan, dan insiden keamanan dapat memicu Audit Khusus; PP 71/2019 Pasal 20 (PSE Publik wajib di RI kecuali teknologi tak tersedia) vs Pasal 21 (Privat boleh luar RI asal pengawasan efektif)',
                'Indeks KAMI v4.2 (maks 645): Ambang kelayakan berbeda per Kategori SE (Rendah 10-15, Tinggi 16-34, Strategis 35-50); kesiapan sertifikasi ISO 27001 minimal Tingkat Kematangan III+',
                'CVSS v3.1 Scope: Changed berarti dampak melintasi otoritas ke komponen lain dan menaikkan skor; prioritas patching internal memakai metrik Environmental, sedangkan ketersediaan patch ada di Temporal',
                'NIST SP 800-61: Short-Term Containment (isolasi + snapshot forensik, jangan langsung wipe/power off) -> Long-Term -> Eradication -> Recovery; BIA/DRP wajib memenuhi RTO + WRT <= MTD, Geographic Diversity, dan bebas SPOF vendor pihak ketiga',
            ],
        ],
        [
            'slug' => 'studi-kasus-ale-indeks-kami-dan-uu-pdp',
            'title' => 'Studi Kasus Kuantitatif ALE/CBA, Indeks KAMI, Kriptografi & Kepatuhan UU PDP',
            'summary_md' => <<<'MD'
Subtopik ini menyajikan **contoh pengerjaan langkah demi langkah (*worked examples*)** untuk tipe soal hitungan dan studi kasus tersulit di SKB CAT Prakom: kalkulasi `SLE`, `ALE`, `CBA`, perbandingan dua kontrol, serta *Break-Even Safeguard Analysis*; evaluasi waktu pemulihan `MTD ≥ RTO + WRT`, `RPO`, dan metrik keandalan `MTBF/MTTR/Availability`; diagnosa pergeseran skor Indeks KAMI (`SE 14 → 38`); pembacaan vektor `CVSS v3.1` & desain kriptografi; serta kasus terpadu kebocoran data hari Jumat pukul 14.00 WIB lintas UU PDP, PerBSSN, dan PP 71/2019.
MD,
            'detail_md' => <<<'MD'
### Studi Kasus 1 — Kalkulasi Kuantitatif `SLE`, `ALE`, `CBA` & Komparasi Kontrol

#### Kasus 1A: Menilai Kelayakan Satu Kontrol Berlapis
**Skenario:** Sebuah server basis data sensus bernilai aset (`AV`) **Rp600.000.000** menghadapi ancaman injeksi basis data dengan estimasi kerusakan (`EF`) **0,40** dan frekuensi kejadian (`ARO`) **0,50 kali/tahun**. Tim mengusulkan pengamanan berlapis dengan biaya tahunan (`ACS`) **Rp45.000.000** yang menekan `EF` menjadi **0,25** dan `ARO` menjadi **0,10 kali/tahun**. Berapa nilai manfaat bersih tahunan (`CBA`)?

**Langkah Penyelesaian:**
1. Hitung kerugian sebelum kontrol:
   - `SLE_before = AV × EF_before = Rp600.000.000 × 0,40 = Rp240.000.000`
   - `ALE_before = SLE_before × ARO_before = Rp240.000.000 × 0,50 = Rp120.000.000/tahun`
2. Hitung kerugian sesudah kontrol *(wajib pakai `EF` baru dan `ARO` baru)*:
   - `SLE_after = AV × EF_after = Rp600.000.000 × 0,25 = Rp150.000.000`
   - `ALE_after = SLE_after × ARO_after = Rp150.000.000 × 0,10 = Rp15.000.000/tahun`
3. Hitung manfaat bersih (`CBA`):
   - `CBA = ALE_before - ALE_after - ACS`
   - `CBA = Rp120.000.000 - Rp15.000.000 - Rp45.000.000 = +Rp60.000.000/tahun`
4. **Kesimpulan:** Karena `CBA > 0` (`+Rp60 juta/tahun`), investasi kontrol **layak secara ekonomi**.
   - *Waspadai jebakan opsi pengecoh:* `Rp105 jt` (lupa kurangi `ACS`), `Rp51 jt` (lupa ganti `EF` baru di `ALE_after`), `Rp180 jt` (pakai `SLE_before` bukan `ALE_before`), `Rp75 jt` (lupa kurangi `ALE_after`).

#### Kasus 1B: Memilih Alternatif Kontrol Paling Optimal (`Kontrol X` vs `Kontrol Y`)
**Skenario:** Aset aplikasi survei bernilai `AV = Rp600.000.000`, `EF = 0,50` (tetap), dan `ARO_before = 0,60/tahun` (`SLE = Rp300 jt`, `ALE_before = Rp180 jt`). Tersedia dua opsi tanpa mengubah `EF`:
- **Kontrol X:** `ACS_X = Rp50.000.000/tahun`, menurunkan `ARO` ke **0,20**.
- **Kontrol Y:** `ACS_Y = Rp90.000.000/tahun`, menurunkan `ARO` ke **0,05**.

**Langkah Penyelesaian:**
1. Evaluasi **Kontrol X**:
   - `ALE_after_X = Rp300.000.000 × 0,20 = Rp60.000.000`
   - `CBA_X = Rp180.000.000 - Rp60.000.000 - Rp50.000.000 = +Rp70.000.000/tahun`
2. Evaluasi **Kontrol Y**:
   - `ALE_after_Y = Rp300.000.000 × 0,05 = Rp15.000.000`
   - `CBA_Y = Rp180.000.000 - Rp15.000.000 - Rp90.000.000 = +Rp75.000.000/tahun`
3. **Kesimpulan:** Pilih **Kontrol Y**! Meskipun biaya tahunannya lebih mahal Rp40 juta dibanding X, pengurangan kerugiannya (`ΔALE = Rp165 jt - Rp120 jt = Rp45 jt`) lebih besar daripada tambahan biayanya (`ΔACS = Rp40 jt`), sehingga manfaat bersih `CBA_Y` unggul **+Rp5.000.000/tahun** atas `CBA_X`.

---

### Studi Kasus 2 — *Break-Even Safeguard Analysis* (Titik Impas & Batas Biaya Maksimal)

**Skenario:** Ruang peladen bernilai aset (`AV`) **Rp1.000.000.000** berisiko mengalami gangguan pendinginan kritis rata-rata **1 kali setiap 2 tahun** (`ARO = 0,50`). Kontrol otomatis berbiaya `ACS = Rp75.000.000/tahun` diasumsikan menghilangkan risiko sepenuhnya (`ALE_after = 0`). Berapakah nilai `EF` minimal agar investasi kontrol mencapai titik impas (`CBA = 0`)?

**Langkah Penyelesaian:**
1. Syarat titik impas (`CBA = 0`) dengan `ALE_after = 0`:
   - `ALE_before - 0 - ACS = 0` → `ALE_before = ACS = Rp75.000.000`
2. Cari `SLE` impas dengan membagi `ARO`:
   - `SLE_impas = ALE_before / ARO = Rp75.000.000 / 0,50 = Rp150.000.000`
3. Cari `EF` minimal:
   - `EF_min = SLE_impas / AV = Rp150.000.000 / Rp1.000.000.000 = 0,15` (**15%**)
4. **Catatan Praktis (*ACS Maksimal*):** Sebaliknya, jika soal menanyakan *biaya tahunan maksimal kontrol yang masih layak*, gunakan `ACS_maks = ALE_before - ALE_after`. Jika `ACS` melebihi `ACS_maks`, `CBA` menjadi negatif sehingga secara ekonomi tidak efisien (kecuali diwajibkan oleh hukum/regulasi atau menyangkut nyawa manusia).
   - *Jebakan CAT:* Banyak peserta lupa membagi `ARO = 0,50` sehingga langsung membagi `75 jt / 1.000 jt = 7,5%` (salah!).

---

### Studi Kasus 3 — Pemetaan Metrik `BIA/DRP` (`MTD`, `RTO`, `WRT`, `RPO`) & Reliabilitas (`MTBF`, `MTTR`)

#### Kasus 3A: Uji Kesesuaian `MTD ≥ RTO + WRT`
**Skenario:** BIA portal diseminasi menetapkan `MTD = 6 jam`. Uji coba DRP mencatat pemulihan server & jaringan hingga hidup (`RTO aktual`) memakan **4 jam 30 menit**, sementara verifikasi integritas DB, rekonsiliasi log, dan uji fungsional (`WRT`) butuh **1 jam 45 menit**.
- **Total waktu pemulihan aktual:** `4 jam 30 menit + 1 jam 45 menit = 6 jam 15 menit`.
- **Evaluasi:** `6 jam 15 menit > MTD (6 jam)` → **TIDAK MEMENUHI MTD** (terlambat 15 menit).
- **Batas maksimal RTO yang diizinkan:** `RTO_maks = MTD - WRT = 6 jam - 1 jam 45 menit = 4 jam 15 menit`.

#### Kasus 3B: Kehilangan Data Aktual Akibat *Replication Lag*
**Skenario:** Target `RPO = 15 menit`, `RTO = 2 jam`. Backup penuh harian pukul `00.00 WIB` dan replikasi log asinkron ke DRC tiap `10 menit`. Antrean replikasi macet tanpa sistem peringatan sejak pukul **10.10 WIB**, lalu penyimpanan server utama rusak total pukul **11.25 WIB**.
- **Titik data terakhir yang selamat di DRC:** pukul `10.10 WIB`.
- **Actual Data Loss:** `11.25 - 10.10 = 1 jam 15 menit` (**75 menit**).
- **Evaluasi:** Melampaui target `RPO = 15 menit` sebesar **60 menit** akibat ketiadaan pemantauan & peringatan dini (*monitoring & alerting*) atas *replication lag*.

#### Kasus 3C: Menghitung `MTBF`, `MTTR`, dan `Availability`
**Skenario:** Klaster server beroperasi penuh dalam periode 30 hari (**720 jam**), tercatat **3 kali gangguan** dengan total akumulasi waktu perbaikan (*total downtime*) **9 jam**.
1. `Total Uptime = 720 jam - 9 jam = 711 jam` *(wajib kurangi downtime dulu!)*
2. `MTBF = Total Uptime / Jumlah Kegagalan = 711 / 3 = 237 jam` *(jangan pakai `720 / 3 = 240 jam`!)*
3. `MTTR = Total Downtime / Jumlah Kegagalan = 9 / 3 = 3 jam`
4. `Availability = MTBF / (MTBF + MTTR) = 237 / (237 + 3) = 237 / 240 = 0,9875` (**98,75%**) — identik dengan `711 / 720 = 98,75%`.

---

### Studi Kasus 4 — Diagnosa Pergeseran Skor Indeks KAMI (`SE 14 → 38`) & Kesiapan Sertifikasi

**Skenario:** Pada evaluasi Indeks KAMI v4.2 BSSN (skor kesiapan maks `645`), pengelola sistem awalnya salah mengategorikan sistem elektronik sebagai `SE = 14` (Kategori Rendah) dengan total skor kesiapan kontrol **470 poin**. Setelah diverifikasi tim BSSN berdasar ketergantungan lintas instansi dan data mikro strategis, skor SE dikoreksi menjadi **38** (Kategori Strategis), sedangkan skor kesiapan tetap **470 poin**. Sementara itu, hasil pemetaan tingkat kematangan per area menunjukkan: Tata Kelola `II+`, Pengelolaan Risiko `II`, Kerangka Kerja `III`, dan Pengelolaan Aset/Teknologi `II+`.

**Analisis Lengkap:**
1. **Pergeseran Status Kelayakan:**
   - Pada **Kategori Rendah** (`SE 10–15`), rentang *Cukup Baik* adalah `313–535`, sehingga skor `470` tampak aman berpredikat **Cukup Baik**.
   - Setelah dikoreksi ke **Kategori Strategis** (`SE 35–50`), rentang status bergeser menjadi: *Tidak Layak* `0–333`, *Pemenuhan Kerangka Kerja Dasar* `334–535`, *Cukup Baik* `536–609`, *Baik* `610–645`.
   - Akibatnya, skor `470` **turun status** menjadi **Pemenuhan Kerangka Kerja Dasar** (bukan *Tidak Layak* yang batasnya `0–333`, dan bukan naik karena skor `SE 38` mengukur kekritisan/dampak sistem, bukan kesiapan kontrol!).
2. **Implikasi Sertifikasi & Kematangan:**
   - Karena sistem berkategori **Strategis**, regulasi **PerBSSN 8/2020** mewajibkan sertifikasi **SNI ISO/IEC 27001**.
   - Namun auditor internal wajib merekomendasikan **penundaan pengajuan audit sertifikasi formal**, karena tingkat kematangan minimal kesiapan audit ISO 27001 pada Indeks KAMI adalah **Tingkat III+** di area evaluasi utama, sedangkan unit kerja baru berada di **Tingkat II / II+**.

---

### Studi Kasus 5 — Pembacaan Vektor `CVSS v3.1` & Audit Desain Kriptografi

#### Kasus 5A: Interpretasi Vektor `CVSS v3.1` pada Gerbang API Kontainer
**Profil Kerentanan:** `AV:N / AC:L / PR:N / UI:N / S:C / C:H / I:H / A:H` (dapat dieksploitasi jarak jauh lewat jaringan tanpa login dan tanpa interaksi pengguna, serta menembus keluar dari kontainer ke sistem *host*).
1. **Makna `Scope: Changed (S:C)`:** Kerentanan pada *vulnerable component* (kontainer) melampaui batas otoritas keamanannya hingga memengaruhi sumber daya di otoritas komponen lain (*impacted component* = host), yang memperbesar *Impact Sub-Score* dan mengubah bobot `PR` dalam perhitungan CVSS v3.1 (berujung skor Base maksimum **10.0 Critical**).
2. **Menentukan Prioritas *Patching* Internal:** Jangan hanya terpaku pada skor *Base* yang statis—untuk *triage* penambalan internal (misal gerbang API hanya bisa diakses dari jaringan privat tertentu atau menjaga data strategis), gunakan **metrik Environmental** (*Modified AV*, *Security Requirements*), sedangkan status ketersediaan *patch* dan kematangan eksploit dinilai di **metrik Temporal**.

#### Kasus 5B: Memilih Primitif Kriptografi & Validasi Sertifikat yang Tepat
1. **Kirim berkas data mikro ratusan MB antar-kanwil via internet:** Gunakan **Hybrid Encryption** — enkripsi berkas memakai `AES-256-GCM` acak sekali pakai (cepat + integritas AEAD), lalu enkripsi kunci AES tersebut dengan kunci publik `RSA / ECDH` penerima.
2. **Otentikasi *webhook* antar-*microservice* vs penandatanganan SK Pejabat:** Gunakan **`HMAC-SHA256`** untuk *webhook* internal (sangat cepat), tetapi **wajib gunakan *Digital Signature* (`ECDSA / RSA` + sertifikat BSrE)** untuk SK pejabat karena `HMAC` memakai kunci rahasia bersama sehingga tidak memberikan **nir-sangkal (*non-repudiation*)** terhadap pihak ketiga.
3. **Kredensial API mitra di tabel DB & kunci AES di Git meski sudah pakai HTTPS `TLS 1.3`:** `TLS 1.3` hanya mengamankan *data-in-transit*. Kredensial API mitra yang harus dikirim ulang saat memanggil API eksternal **tidak boleh di-hash satu arah** dengan `SHA-256`, melainkan wajib dienkripsi dua arah (*at-rest*) memakai kunci dari **KMS / HSM / Secrets Vault** (bukan *hardcoded* di Git).
4. **Klien tetap memercayai sertifikat TLS mitra yang baru dicabut CA:** Klien gagal mengecek status pencabutan karena hanya memeriksa tanggal kedaluwarsa (`NotAfter`) atau memakai cache `CRL` lama dengan mode *soft-fail*. Solusi: aktifkan **OCSP / OCSP Stapling** dengan kebijakan validasi pencabutan ketat.

---

### Studi Kasus 6 — Studi Kasus Terpadu Lintas Regulasi (`Jumat 14.00 WIB` & Portal Data Sensitif)

**Skenario Lengkap:** Sebuah portal layanan publik instansi pemerintah memproses **pindai biometrik wajah, riwayat kesehatan, dan catatan kriminal** pelamar dalam skala besar. Pusat data cadangan rencananya mau disewa di luar negeri agar hemat biaya 40%. Pada **Jumat pukul 14.00 WIB**, tim SOC mengonfirmasi telah terjadi **eksfiltrasi data pribadi** dari basis data produksi yang dikelola bersama vendor komputasi awan (*Prosesor Data*). Tim legal mengusulkan menunda pelaporan 14 hari kerja sampai audit forensik pihak ketiga selesai, sementara operator menyarankan langsung memformat ulang (*wipe and rebuild*) server saat itu juga.

**Diagnosa Lintas 5 Kerangka & Regulasi:**
1. **Klasifikasi Data & Kewajiban Preventif (`UU PDP Pasal 4, 34, 53`):**
   - Biometrik, kesehatan, dan catatan kejahatan termasuk **Data Pribadi yang Bersifat Spesifik** (Pasal 4 ayat 2).
   - Karena diproses untuk pelayanan publik, skala besar, dan bersifat spesifik, instansi **wajib menunjuk DPO** (Pasal 53 — bahkan cukup memenuhi satu kondisi saja) serta **wajib menyusun DPIA** (Pasal 34).
2. **Respons Teknis Insiden (`NIST SP 800-61 Rev. 2`):**
   - **Tolak usulan langsung *wipe*!** Jalankan **Short-Term Containment** (isolasi jaringan/VLAN, cabut sesi/token, rotasi kredensial darurat, ambil **snapshot memori & disk forensik**), lanjut **Long-Term Containment**, tutup akar celah pada **Eradication**, lalu lakukan *rebuild* bersih di fase **Recovery**.
3. **Tenggat Notifikasi Kebocoran (`UU PDP Pasal 46`):**
   - **Tolak usulan penundaan 14 hari kerja!** Batas hukum mutlak ialah **3 × 24 jam** sejak diketahui pada **Jumat pukul 14.00 WIB**, artinya paling lambat **Senin pukul 14.00 WIB** (dihitung kalender 72 jam, bukan hari kerja!).
   - Yang wajib melapor adalah **Pengendali Data** (instansi pemilik portal, bukan melempar tanggung jawab ke vendor *Prosesor Data*), disampaikan **secara tertulis** kepada **Subjek Data Pribadi DAN Lembaga PDP**, memuat minimal: (1) data yang terungkap, (2) waktu & cara terungkap, (3) upaya penanganan & pemulihan.
4. **Dampak Audit & Sanksi (`PerBSSN 8/2020 Pasal 33` & `UU PDP Pasal 57`):**
   - Jika portal tersebut termasuk SE Kategori Strategis yang sudah bersertifikat SNI ISO/IEC 27001, insiden kebocoran memicu kewenangan Lembaga Sertifikasi melakukan **audit khusus** di samping audit pengawasan tahunan (**Pasal 33 PerBSSN 8/2020**).
   - Kegagalan pengamanan & keterlambatan notifikasi UU PDP berisiko sanksi administratif hingga denda maksimal **2% dari pendapatan/penerimaan tahunan** (Pasal 57 ayat 3 — bukan 4% GDPR).
5. **Kedaulatan Lokasi & Pengamanan Teknis (`PP 71/2019 Pasal 20` & `PerBSSN 4/2021`):**
   - **Tolak rencana memindah pusat data ke luar negeri!** Sebagai **PSE Lingkup Publik**, instansi terikat **Pasal 20 PP 71/2019** (wajib mengelola & menyimpan di **wilayah Indonesia** kecuali teknologi belum tersedia di dalam negeri—penghematan biaya bukan alasan sah).
   - Pertukaran data lintas instansi tetap wajib melalui **SPL & Jaringan Intra SPBE** dengan enkripsi *in-transit* + *at-rest* dan aplikasi lolos **VA + Penetration Testing** (**PerBSSN 4/2021**).
MD,
            'key_points' => [
                'Rumus Kuantitatif: SLE = AV x EF; ALE = SLE x ARO; CBA = ALE_before - ALE_after - ACS (wajib pakai EF baru & ARO baru pada ALE_after)',
                'Komparasi Kontrol: Pilih kontrol dengan CBA positif terbesar; kontrol berbiaya lebih mahal tetap unggul bila pengurangan ALE tambahannya melebihi kenaikan biaya kontrol (Delta ALE > Delta ACS)',
                'Break-Even (CBA = 0, ALE_after = 0): SLE_impas = ACS / ARO dan EF_min = ACS / (AV x ARO) — jangan lupa membagi ARO sebelum membagi AV',
                'Evaluasi Pemulihan BIA/DRP: Layanan hanya memenuhi MTD bila RTO + WRT <= MTD; batas maksimal RTO = MTD - WRT',
                'Reliabilitas Server: Uptime = Total_Time - Downtime; MTBF = Uptime / Failures; MTTR = Downtime / Failures; Availability = MTBF / (MTBF + MTTR)',
                'Indeks KAMI v4.2: Koreksi Kategori SE dari Rendah (SE 14) ke Strategis (SE 38) dengan skor kesiapan tetap 470 menurunkan status dari Cukup Baik menjadi Pemenuhan Kerangka Kerja Dasar (334-535)',
                'CVSS v3.1: Scope: Changed menandakan eksploitasi menembus batas otoritas komponen (misal container escape ke host) dan memperbesar Impact; triage internal memakai metrik Environmental',
                'Kriptografi Terpadu: Hybrid Encryption (AES-256-GCM + RSA/ECDH) untuk file besar; Digital Signature untuk non-repudiation dokumen (bukan HMAC); KMS/Vault untuk at-rest; OCSP Stapling untuk cek sertifikat dicabut',
                'Kasus Kebocoran Jumat 14.00 WIB: Deadline notifikasi tertulis 3 x 24 jam (Senin 14.00 WIB) oleh Pengendali Data ke Subjek + Lembaga walau terjadi di vendor Prosesor Data dan tanpa menunggu forensik selesai; tetap amankan snapshot sebelum rebuild dan waspadai Audit Khusus PerBSSN 8/2020 Pasal 33',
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
];
