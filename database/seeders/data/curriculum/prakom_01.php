<?php

return [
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

**IT Enterprise** adalah disiplin strategis yang memastikan arsitektur sistem informasi, investasi teknologi, portofolio aplikasi, dan tata kelola TI berjalan selaras dengan mandat bisnis organisasi pemerintahan — khususnya penyelenggaraan **Sistem Pemerintahan Berbasis Elektronik (SPBE)** dan ekosistem statistik nasional (**BPS**). Berdasarkan kisi-kisi resmi MenPANRB `B/5457/2024`, topik ini berbobot tinggi karena menguji kemampuan analis konseptual, pemahaman regulasi SPBE & JF Pranata Komputer, tata kelola proyek/investasi, serta pemecahan studi kasus lintas kerangka kerja (*TOGAF ADM, Zachman, COBIT 2019, SAM, McFarlan, IT BSC*).

### Peta 4 Pilar Utama & Kewenangan Prakom Ahli Pertama

1. **Pilar 1 — Enterprise Architecture:** *TOGAF ADM* (Preliminary, Fase A–H, Requirements Management), *Architecture Repository* (SIB, TRM), *Enterprise Continuum*, *ABB vs SBB*, *Architecture Partitioning*, *Gap Analysis Matrix*, dan *Zachman Framework 6×6*.
2. **Pilar 2 — Arsitektur & Tata Kelola SPBE Nasional:** *Perpres 95/2018* (payung makro SPBE, PDN, Jaringan Intra, SPLP, Audit TIK), *Perpres 132/2022* (5 muatan, 6 Domain, Referensi Arsitektur `RAB/RAD/RAI/RAA/RAK/RAL–RALay`, Wali Layanan), *Perpres 39/2019* (Satu Data Indonesia — Romantik & SIRUSA), *Clearance* Belanja TIK 4 Kementerian, dan *PermenPANRB 59/2020* (Evaluasi SPBE: 4 Domain, 8 Aspek, 47 Indikator).
3. **Pilar 3 — Tata Kelola & Penyelarasan Strategis TI:** *COBIT 2019* (6+3 Prinsip, 7 Komponen, 40 Objektif EDM/APO/BAI/DSS/MEA, *Goals Cascade*, 11 *Design Factors*, *Capability Level 0–5*), Aturan Emas *RACI & Segregation of Duties*, *Strategic Alignment Model (SAM)*, *McFarlan Strategic Grid*, *IT Balanced Scorecard*, *Make vs Buy vs Rent (SaaS)*, serta tata kelola konstruktif *Shadow IT*.
4. **Pilar 4 — Manajemen Investasi, Portofolio & Proyek TI:** Valuasi kelayakan (*NPV, TCO, Simple & Discounted Payback Period, Profitability Index / Capital Rationing, Weighted Scoring Model*), pengendalian proyek (*CPM Forward/Backward Pass, Total vs Free Float, PERT 3-Point & Varians, EVM SPI/CPI/EAC*), serta perhitungan *Indeks SPBE* dan *IT BSC*.

#### Batas Kewenangan JF Pranata Komputer pada Ranah IT Enterprise

Sesuai **PermenPANRB No. 32 Tahun 2020** (Pasal 6–9 & Pasal 38), **Badan Pusat Statistik (BPS)** adalah **Instansi Pembina JF Pranata Komputer** yang membina 3 unsur tugas utama: **(1) Tata Kelola dan Tata Laksana TI, (2) Infrastruktur TI, dan (3) Sistem Informasi dan Multimedia**. Diperkuat oleh paket regulasi pembinaan ASN modern: **PermenPANRB 1/2023** (evaluasi kinerja berbasis ekspektasi pimpinan/SKP dan konversi predikat langsung ke angka kredit tahunan tanpa DUPAK konvensional), **Peraturan BPS 7/2023** (Pedoman Teknis Uji Kompetensi JF Prakom), dan **Keputusan Kepala BPS 846/2023** (Kamus Kompetensi Teknis JF Prakom).

| Jenjang Jabatan | Kategori & Golongan | Fokus Kewenangan IT Enterprise (PermenPANRB 32/2020 Pasal 7–9) | Contoh Hasil Kerja yang Sah |
| :--- | :--- | :--- | :--- |
| **Terampil / Mahir** | Keterampilan (`II/c–III/b`) | Pelaksanaan teknis operasional dasar & pemeliharaan *end-user* | Instalasi LAN, perakitan PC, perekaman data spasial, *query* sederhana, perawatan basis data rutin |
| **Penyelia** | Keterampilan Puncak (`III/c–III/d`) | Pengendalian operasional lanjutan & infrastruktur/pengujian SI | Analisis kapasitas infrastruktur, pengelolaan fasilitas pusat data, implementasi *data warehouse*, pengujian SI, penyusunan **KAK (ToR)** pengembangan SI |
| **Ahli Pertama** | Keahlian (`III/a–III/b`) | **Perancangan awal konseptual, katalog layanan, arsitektur data & kajian awal tata kelola** | Mengelola **katalog layanan TI**, menyusun **taksonomi & arsitektur data**, layanan akses data, kajian kelayakan/proposal/framework audit TI, identifikasi kebutuhan & tren teknologi awal |
| **Ahli Muda** | Keahlian (`III/c–III/d`) | **Pengukuran kinerja & perencanaan operasional/pembiayaan TI** | Melakukan **pengukuran performa TI**, menyusun **rencana pembiayaan TI**, strategi operasional rencana TI, pengelolaan proyek TI tingkat lanjut |
| **Ahli Madya** | Keahlian (`IV/a–IV/c`) | **Reviu strategis TI eksisting/tren & penyusunan kerangka strategi** | Melakukan **reviu TI saat ini atau tren TI terkini**, analisis dampak tren TI terhadap strategi bisnis, menyusun/mengkaji kerangka strategi TI & komponen EA |
| **Ahli Utama** | Keahlian (`IV/d–IV/e`) | **Pengkajian tingkat tinggi kelayakan strategi & roadmap EA korporat** | Melakukan **pengkajian kelayakan strategi implementasi Enterprise Architecture**, mengkaji analisis kesenjangan & usulan *roadmap* EA menyeluruh |

> **Jebakan Klasik Ujian:** Soal CAT sering mencampur butir **Ahli Pertama** (katalog layanan TI, taksonomi & arsitektur data) dengan **Penyelia** (pusat data, kapasitas infrastruktur, KAK SI), **Ahli Muda** (pengukuran performa TI), **Ahli Madya** (reviu tren TI terkini), dan **Ahli Utama** (kajian kelayakan strategi implementasi EA).

---

### Tabel Komparasi Cepat Jebakan CAT

#### 1. Jebakan TOGAF ADM, Konten Arsitektur & Tata Kelola

| Konsep / Pasangan | Pembeda Tegas (Anti-Tertukar) | Jebakan Klasik di Soal CAT |
| :--- | :--- | :--- |
| **Ketergantungan Fase B → C → D** | **B (Business)** → **C (Data & Application)** → **D (Technology)**; *Requirements Management* di pusat siklus | Menetapkan spesifikasi klaster server/cloud (Fase D) sebelum merancang model entitas data & katalog API (Fase C) |
| **ABB vs SBB** | **ABB** (*Architecture Building Block*): spesifikasi kapabilitas logis/abstrak (mis. *Identity Provider*). **SBB** (*Solution Building Block*): produk/implementasi fisik nyata (mis. *Keycloak SSO*) | Menukar ABB sebagai perangkat keras fisik atau menyebut SBB disusun sebelum Preliminary Phase |
| **Enterprise Continuum** | Sumbu generik → spesifik pada *Architecture Continuum*: **Foundation → Common Systems → Industry → Organization-Specific** | Membalik urutan ke Foundation atau menukar *Solutions Continuum* dengan *Transition Architecture* |
| **Architecture Partitioning** | 3 lapis granularitas: **Strategic** (arah korporat jangka panjang) → **Segment** (klaster area bisnis/program menengah) → **Capability** (satu kenaikan kapabilitas proyek) | Mengira *Segment Architecture* sama dengan *Foundation Architecture* atau *Solution Architecture* |
| **Gap Analysis Matrix** | Baris = *Baseline*, Kolom = *Target*. Ada di Baseline saja = **Eliminated/Retired**; ada di Target saja = **New**; ada di keduanya = **Retained/Enhanced** | Membalik label *New* vs *Eliminated* pada komponen yang tidak lagi ada di arsitektur sasaran |
| **Fase E vs Fase F** | **Fase E**: *Consolidated Gaps Matrix*, opsi *Make/Buy/Reuse*, paket kerja, *Transition Architectures*, *Roadmap* awal. **Fase F**: prioritas biaya-risiko, *Implementation Factor Matrix*, finalisasi *Implementation & Migration Plan* | Menempatkan rencana migrasi final di Fase E atau menukar audit kepatuhan Fase G ke Fase F |
| **Dispensation vs Contract vs Change Request (Fase G)** | **Architecture Contract**: perjanjian kepatuhan proyek di Fase G. Jika menyimpang (*Non-Conformant*), proses lewat **Change Request** atau terbitkan **Architecture Dispensation** (berbatas waktu, ada mitigasi & rencana migrasi balik ke **SIB**) | Melegalkan penyimpangan proyek dengan mengubah **SIB** (*Standards Information Base*) di Fase H atau sekadar mencatat di *Governance Log* tanpa batas waktu |
| **Fase H Change Types** | **Simplification** (perubahan teknis minor tanpa ubah struktur arsitektur) vs **Incremental** (pembaruan terbatas komponen/segmen) vs **Re-architecting** (perombakan total memicu siklus ADM baru) | Menganggap pembaruan minor *library* sebagai *Incremental* atau penambahan 1 modul segmen sebagai *Re-architecting* |
| **Ivory Tower Architecture** | Kegagalan akibat menyusun dokumen EA raksasa secara tertutup & *waterfall* tanpa **ADM Iteration**, partisi *increment*, dan pelibatan *stakeholder* sejak Fase A | Menyalahkan *Requirements Management* atau pembentukan *Architecture Board* sebagai penyebab keusangan dokumen |

#### 2. Jebakan COBIT 2019, RACI & Kapabilitas

| Konsep / Pasangan | Pembeda Tegas (Anti-Tertukar) | Jebakan Klasik di Soal CAT |
| :--- | :--- | :--- |
| **Governance vs Management** | **Governance (`EDM` — 5 objektif)**: *Evaluate, Direct, Monitor* oleh Dewan Pengarah/Pimpinan. **Management (`APO` 14, `BAI` 11, `DSS` 6, `MEA` 4 = 35 objektif)**: *Plan, Build, Run, Monitor* harian | Menukar `EDM01` (dewan menetapkan kerangka tata kelola) dengan `APO01` (manajemen membentuk struktur & kebijakan operasional) |
| **6 System vs 3 Framework Principles** | **6 Governance System Principles**: *Stakeholder Value, Holistic, Dynamic, Governance ≠ Management, Tailored, End-to-End*. **3 Framework Principles**: *Conceptual Model, Open & Flexible, Aligned to Major Standards* | Mencampur prinsip struktur kerangka kerja (*Open & Flexible*) ke dalam prinsip sistem tata kelola organisasi |
| **7 Governance Components** | *Processes; Organizational Structures; Principles/Policies/Frameworks; Information; Culture/Ethics/Behavior; People/Skills; Services/Infrastructure/Applications* | Menyamakan dengan 7 lapisan OSI atau menyangka COBIT 2019 masih memakai istilah "enabler" (COBIT 5) |
| **Goals Cascade** | *Stakeholder Needs* → **13 Enterprise Goals (EG)** → **13 Alignment Goals (AG)** → **40 Objectives** lewat relasi **Primary (P) / Secondary (S)** | Mengira *Goals Cascade* bertujuan menyamaratakan target semua 40 objektif ke Level 5 sejak awal |
| **Objektif Kembar Berisiko Tertukar** | `EDM02` (realisasi manfaat di dewan) vs `APO05` (seleksi/hentikan portofolio) vs `APO06` (anggaran & alokasi biaya); `BAI05` (adopsi budaya/ADKAR) vs `BAI06` (kontrol perubahan) vs `BAI07` (*cutover/acceptance/backout*); `APO14` (tata kelola & *lineage* data); `MEA02/04` (kontrol internal & *assurance*) vs `MEA03` (kepatuhan regulasi eksternal) | Menukar `BAI05` (manusia/budaya) dengan `APO07` (SDM umum) atau `BAI07` (kesiapan teknis rilis & *fallback*) |
| **11 Design Factors (DF)** | **DF5 Threat Landscape** → `APO12, APO13, DSS05`; **DF6 Compliance** → `MEA03`; **DF7 Role of I&T** (*Support, Factory, Turnaround, Strategic*); **DF8 Sourcing** (Cloud/Outsource) → `APO09, APO10`; **DF9 Implementation** (Agile/DevOps) → `BAI03, BAI06, BAI07` | Memilih istilah rekaan seperti *Dual-Factory* pada DF7 atau mengabaikan `APO10/BAI06/MEA03` pada instansi *outsourced Agile* berisiko tinggi |
| **Capability Level (0–5)** | Skala: `N (<15%)`, `P (15–50%)`, `L (>50–85%)`, `F (>85–100%)`. Level `k` sah hanya jika `k` **dan seluruh level di bawahnya** minimal **Largely Achieved (`> 50%`)**. Skor selalu bilangan bulat `0–5` | Menghitung rata-rata aritmetika lintas level, memberi skor pecahan (`2,5`), atau membiarkan Level 3 (`78%`) menutupi Level 2 (`42%`) |
| **Aturan Emas RACI & SoD** | Tepat **1 `A`** (*Accountable*), minimal **1 `R`** (*Responsible*). Terapkan **Segregation of Duties**: `R` pembuat/pelaksana kontrol kritis (`BAI06/07`) tidak boleh merangkap `A` pemberi persetujuan akhir. Pemilik bisnis terdampak wajib `C` dan/atau `I` | Memberi 2 tanda `A` pada satu aktivitas atau menyatukan `R` pengembang kode dengan `A` persetujuan rilis produksi |

#### 3. Jebakan Model Strategis (SAM, McFarlan, Zachman, IT BSC)

| Kerangka | Struktur Kunci | Jebakan Klasik di Soal CAT |
| :--- | :--- | :--- |
| **SAM (Henderson & Venkatraman)** | 2 Sumbu: **Strategic Fit** (vertikal: Strategi Eksternal ↔ Infrastruktur Internal) & **Functional Integration** (horizontal: Bisnis ↔ TI). 4 Perspektif: **Strategy Execution** (`BS→OI→ISI`), **Technology Transformation** (`BS→ITS→ISI`), **Competitive Potential** (`ITS→BS→OI`), **Service Level** (`ITS→ISI→OI`) | Tertukar antara *Technology Transformation* (pendorong = Strategi Bisnis) dan *Competitive Potential* (pendorong = Strategi TI mengubah Strategi Bisnis), atau menyebut celah vertikal sebagai *Functional Integration* |
| **McFarlan Strategic Grid** | 4 Kuadran: **High Potential / Turnaround** (inovasi baru, ops kini rendah), **Strategic** (kritis kini & masa depan), **Key Operational / Factory** (tulang punggung ops kini, pembeda masa depan rendah), **Support** (efisiensi rutin) | Membalik siklus alami inovasi sukses: **High Potential → Strategic → Key Operational → Support** |
| **Zachman Framework 6×6** | Baris: **1. Planner**, **2. Owner**, **3. Designer**, **4. Builder**, **5. Subcontractor**, **6. Functioning Enterprise**. Kolom: **What** (Data), **How** (Function), **Where** (Network), **Who** (People), **When** (Time), **Why** (Motivation) | Menukar ERD logis (`Row 3 Designer × What`) ke kolom *How* atau topologi node server (`Row 4 Builder × Where`) ke kolom *When* |
| **IT BSC (Van Grembergen)** | Rantai sebab-akibat: **Future Orientation** (SDM & inovasi) → **Operational Excellence** (proses & rilis) → **User Orientation** (kepuasan) → **Corporate Contribution** (nilai bisnis) | Membalik arah rantai (menaruh *Corporate Contribution* sebagai pemicu) atau mengabaikan skor rendah *Future Orientation* hanya karena bobotnya kecil |

#### 4. Jebakan Regulasi SPBE (Perpres 95/2018, 132/2022, 39/2019 & PermenPANRB 59/2020)

| Regulasi / Mekanisme | Ketentuan Presisi | Jebakan Klasik di Soal CAT |
| :--- | :--- | :--- |
| **Perpres 95/2018 vs 132/2022** | **95/2018** = payung makro SPBE (tata kelola, manajemen, Audit TIK, keamanan). **132/2022** = aturan pelaksana (tidak mencabut 95/2018) berisi 5 muatan & 6 Domain Arsitektur SPBE mengikat Pusat (2022) & Pemda (2023); Peta Rencana **5 tahun** selaras Renstra | Mengira Perpres 132/2022 mencabut Perpres 95/2018, menggantikan Perpres 39/2019 (SDI), atau hanya mengikat Pemda |
| **6 Domain & Referensi Arsitektur** | **Proses Bisnis (`RAB`)**, **Data & Informasi (`RAD`)**, **Infrastruktur (`RAI`)**, **Aplikasi (`RAA`: Umum vs Khusus)**, **Keamanan (`RAK`)**, **Layanan (`RAL/RALay`: Administrasi & Publik)**. Pengelola layanan ditetapkan Menteri PANRB = **Wali Layanan** (Pasal 1 angka 8); Koordinator SPBE Instansi = **Sesmen/Sestama/Sekda** | Menukar definisi *Referensi Arsitektur* (acuan komponen baku) dengan *Domain Arsitektur* (6 bidang substansi), atau menyamakan *Wali Layanan* dengan Koordinator SPBE / auditor TIK |
| **Clearance Belanja TIK/SPBE** | **KemenPANRB** (arsitektur/tata kelola), **Kominfo/Komdigi** (infrastruktur PDN/Jaringan Intra & cegah duplikasi aplikasi), **Bappenas** (selaras RPJMN/RKP & Satu Data Indonesia), **Kemenkeu** (syarat penelaahan pagu RKA-KL) | Menukar kewenangan RKA-KL (Kemenkeu) dengan pengelolaan PDN (Kominfo) atau mengira cukup disahkan Koordinator SPBE internal |
| **Audit TIK (Perpres 95/2018)** | Wajib mencakup **3 aspek**: **Audit Infrastruktur SPBE**, **Audit Aplikasi SPBE**, dan **Audit Keamanan SPBE** (Pasal 55–58) | Mengira Audit Keuangan atau audit infrastruktur saja sudah memenuhi Audit TIK SPBE |
| **Evaluasi SPBE (PermenPANRB 59/2020)** | **4 Domain, 8 Aspek, 47 Indikator**. Bobot: Kebijakan **13%**, Tata Kelola **25%**, Manajemen **16,5%**, Layanan **45,5%**. Predikat: `<1,8` Kurang; `1,8–<2,6` Cukup; `2,6–<3,5` Baik; `3,5–<4,2` Sangat Baik; `4,2–5,0` Memuaskan | Menghitung rata-rata aritmetika tanpa bobot, menyamakan batas *Sangat Baik* (`3,50`) dengan `3,80`, atau menukar **Skala Proses** (*Rintisan–Terkelola–Terdefinisi–Terpadu & Terukur–Optimum*) ke Domain 4 yang wajib memakai **Skala Layanan** (*Informasi–Interaksi–Transaksi–Kolaborasi–Optimum*) |

---

### Cheat-Sheet Rumus Investasi & Proyek TI

| Indikator / Metode | Rumus Inti | Aturan Keputusan & Jebakan Perhitungan |
| :--- | :--- | :--- |
| **Net Present Value (NPV)** | `NPV = Σ [CF_t ÷ (1 + r)^t] - I_0` | Layak jika `NPV > 0`. **Jebakan:** wajib mendiskontokan tiap tahun dengan pangkat bertingkat `(1+r)¹, (1+r)², (1+r)³` sebelum dikurangi `I_0` |
| **Total Cost of Ownership (TCO)** | `TCO = Akuisisi/CapEx + Instalasi/Migrasi + Pelatihan + (OpEx Tahunan × Lama Tahun) + Dekomisioning` | Pilih opsi dengan **TCO terendah**. **Jebakan:** jangan lupakan biaya satu kali (*setup, pelatihan, dekomisioning*) |
| **Discounted Payback Period** | `Tahun sebelum lunas + (Sisa Investasi Belum Tertutup ÷ PV Arus Kas Tahun Berikutnya)` | Diskontokan dulu tiap `CF_t` menjadi `PV_t`, baru akumulasikan. Selalu lebih lama daripada *Simple Payback* |
| **Profitability Index (PI) & Capital Rationing** | `PI = Total PV Arus Kas Masuk ÷ I_0 = 1 + (NPV ÷ I_0)` | Untuk proyek **indivisible** di bawah pagu ketat, uji seluruh kombinasi layak (`Total Biaya ≤ Pagu`) dengan **Total NPV maksimum**; jangan sekadar *greedy* ambil PI tertinggi |
| **Weighted Scoring Model** | `Skor_kandidat = Σ (Bobot_kriteria × Nilai_kriteria)` | Pastikan total bobot = `100%` (`1,00`). Kriteria berbobot besar (mis. Keamanan `40%`) dapat membalik peringkat rata-rata polos |
| **PERT (3-Point Estimation)** | `Te = (O + 4M + P) ÷ 6`; `σ = (P - O) ÷ 6`; `Varians = σ²`; `σ_total = √(Σ σ_i²)` | `Te` dijumlahkan langsung, tetapi **simpangan baku gabungan wajib melalui akar jumlah varians**, bukan menjumlahkan `σ_1 + σ_2` langsung! |
| **CPM (Critical Path Method)** | `EF = ES + Durasi`; `LS = LF - Durasi`; `Total Float = LS - ES`; `Free Float = min(ES penerus) - EF` | Jalur kritis = jalur terpanjang (`Total Float = 0`). Selalu berlaku `Free Float ≤ Total Float` |
| **Earned Value Management (EVM)** | `SPI = EV ÷ PV`; `CPI = EV ÷ AC`; `SV = EV - PV`; `CV = EV - AC`; `EAC = BAC ÷ CPI`; `ETC = EAC - AC` | `EV` selalu pembilang pada SPI & CPI. Nilai `< 1,0` = terlambat/boros. Jangan bandingkan `AC` dengan `PV` tanpa `EV`! |
| **Indeks SPBE (PermenPANRB 59/2020)** | `Indeks = (0,13 × D1) + (0,25 × D2) + (0,165 × D3) + (0,455 × D4)` | Domain 4 (Layanan) menyumbang hampir separuh skor (`45,5%`). Ambang: Baik `≥ 2,60`, Sangat Baik `≥ 3,50`, Memuaskan `≥ 4,20` |
| **Skor IT Balanced Scorecard** | `Skor IT BSC = Σ (Bobot_perspektif × Skor_perspektif)` | Selain skor akhir, periksa apakah *Future Orientation* rendah (titik rapuh pendorong kapabilitas jangka panjang) |

---

### Panduan 4 Langkah Menjawab Soal Studi Kasus HOTS CAT

1. **Identifikasi Kerangka & Regulasi Rujukan:** Cek kata kunci di soal — apakah menanyakan urutan fase *TOGAF ADM*, objektif/desain *COBIT 2019*, matriks *Zachman/SAM/McFarlan/IT BSC*, kewenangan *PermenPANRB 32/2020*, atau skala *SPBE (Perpres 95/2018, 132/2022, PermenPANRB 59/2020)*.
2. **Ekstrak Aktor, Lapisan, atau Parameter Numerik:** Catat siapa yang bertindak (Dewan Pengarah vs Manajemen, Penyelia vs Ahli Pertama, Pengembang vs *Architecture Board*), di fase mana masalah terjadi (sebelum *go-live* vs operasional pasca-rilis), atau tabelkan angka `CF_t, r, ES/EF, EV/PV/AC, bobot`.
3. **Waspadai 5 Jebakan Klasik Pengecoh:** (a) rata-rata polos tanpa bobot pada Indeks SPBE/Weighted Scoring/IT BSC; (b) lupa faktor diskonto bertingkat `(1+r)^t` pada NPV/Payback; (c) menjumlahkan `σ` langsung pada PERT; (d) membalik pembilang-penyebut EVM atau melupakan *Free Float* vs *Total Float*; (e) mencampur level proses vs layanan SPBE atau menukar `BAI05` vs `BAI07` dan `EDM01` vs `APO01`.
4. **Eliminasi 4 Opsi Secara Presisi:** Pada soal kompleks (2–3 sub-pertanyaan dalam satu stem), uji kecocokan **seluruh bagian opsi** secara berurutan; satu komponen saja yang tertukar langsung menggugurkan opsi tersebut.
MD,
    'subtopics' => [
        [
            'slug' => 'arsitektur-enterprise-togaf-dan-spbe',
            'title' => 'Arsitektur Enterprise (TOGAF ADM), Zachman 6×6 & Arsitektur SPBE Nasional',
            'summary_md' => '**TOGAF ADM** memandu perancangan arsitektur enterprise melalui siklus iteratif *Preliminary* dan Fase A–H yang berpusat pada *Requirements Management*, dipetakan secara terstruktur lewat **Zachman Framework 6×6**. Di sektor pemerintahan Indonesia, penerapannya wajib mengacu pada **Perpres 95/2018**, **Perpres 132/2022** (**6 Domain & Referensi Arsitektur SPBE**), **Perpres 39/2019 (Satu Data Indonesia)**, mekanisme **Clearance SPBE**, **Audit TIK**, serta **PermenPANRB 59/2020**.',
            'detail_md' => <<<'MD'
### 1. Siklus TOGAF ADM: Fase, Ketergantungan, Teknik & Artefak Inti

**TOGAF Architecture Development Method (ADM)** adalah metode iteratif untuk membangun, mengelola, dan memelihara kapabilitas arsitektur enterprise. Menjalankan ADM secara kaku seperti model *waterfall* sekali jadi selama berbulan-bulan tanpa melibatkan pemangku kepentingan memicu anti-pola **Ivory Tower Architecture** (arsitektur menara gading yang tebal, lambat, usang sebelum rilis, dan ditolak tim teknis). Solusinya adalah **ADM Iteration**, partisi bertahap (*time-boxed capability increments*), serta pelibatan aktif *stakeholder* sejak Fase A.

#### Peta 10 Komponen Siklus TOGAF ADM

| Fase TOGAF ADM | Fokus Utama & Urutan Ketergantungan | Teknik & Instrumen Kunci | Artefak Inti yang Ditetapkan / Dihasilkan |
| :--- | :--- | :--- | :--- |
| **Preliminary Phase** | Menetapkan kesiapan kapabilitas arsitektur organisasi, prinsip dasar, dan kerangka tata kelola awal | Tailoring kerangka TOGAF, penetapan prinsip & *Architecture Board* | **Architecture Principles**, Organizational Model for EA, Tailored Architecture Framework |
| **Fase A — Architecture Vision** | Mengunci ruang lingkup siklus, menyelaraskan ekspektasi pimpinan, dan meraih mandat awal sebelum merancang B–D | **Stakeholder Management Matrix** (*Power vs Interest*) & teknik **Business Scenarios** (validasi masalah bisnis & aktor) | **Statement of Architecture Work** (disetujui/disahkan di Fase A), Architecture Vision, Stakeholder Map |
| **Fase B — Business Architecture** | Memetakan strategi layanan, aktor, struktur organisasi, serta alur proses bisnis (*Baseline* vs *Target*) | Business Process Modeling, Value Stream Mapping, **Gap Analysis Matrix** | Architecture Definition Document (bagian Bisnis), Business Requirements & Gap Analysis |
| **Fase C — Information Systems Architectures** | Terdiri dari 2 domain kembar: **Data Architecture** (entitas logis, standar data) & **Application Architecture** (katalog aplikasi, layanan API, interaksi) — wajib rampung sebelum Fase D | Data Modeling, Application Interaction Matrix, **Gap Analysis Matrix** | Architecture Definition Document (Data & Aplikasi), Katalog Antarmuka & Entitas Data |
| **Fase D — Technology Architecture** | Merancang infrastruktur fisik/logis (server, cloud, jaringan, middleware, keamanan platform) **berdasarkan kebutuhan beban & integrasi dari Fase C** | Technology Portfolio Catalog, **Gap Analysis Matrix**, TRM Mapping | Architecture Definition Document (Teknologi), Target Infrastructure & Platform Specification |
| **Fase E — Opportunities & Solutions** | Mengonsolidasikan seluruh kesenjangan B–D, menilai opsi solusi (*Make / Buy / Reuse*), memaketkan proyek, dan menyusun arsitektur transisi | **Consolidated Gaps, Solutions & Dependencies Matrix**, **Weighted Scoring Model** (evaluasi kandidat SBB), *Architecture Definition Increments* | **Transition Architectures** (kondisi antara yang bernilai bisnis), **Architecture Roadmap** versi awal, Work Packages |
| **Fase F — Migration Planning** | Memprioritaskan proyek berdasarkan biaya, manfaat bisnis, ketergantungan, dan faktor risiko hingga finalisasi rencana migrasi | **Implementation Factor Assessment & Deduction Matrix**, Cost-Benefit & Risk Prioritization | **Implementation and Migration Plan** (final), Architecture Roadmap final, Project Charters |
| **Fase G — Implementation Governance** | Mengawal proyek implementasi agar patuh terhadap cetak biru arsitektur dan standar organisasi | **Architecture Compliance Review / Assessment**, *Dispensation Review*, *Change Control* | **Architecture Contract**, **Architecture Compliance Assessment**, **Architecture Dispensation** (bila ada pengecualian resmi) |
| **Fase H — Architecture Change Management** | Memantau perubahan teknologi, bisnis, dan regulasi pasca-implementasi untuk menjaga arsitektur tetap mutakhir | Pemantauan pemicu perubahan (*Simplification, Incremental, Re-architecting*) | Architecture Change Request, **Request for Architecture Work** baru (bila *Re-architecting*) |
| **Requirements Management** *(Pusat)* | Mengelola perubahan kebutuhan bisnis dan teknis secara berkelanjutan serta menyalurkannya ke seluruh fase A–H | Requirements Impact Assessment & Traceability | Architecture Requirements Repository & Requirements Specification |

> **Aturan Ketergantungan Inti B → C → D:** Jangan pernah menetapkan spesifikasi klaster server, Kubernetes, atau ukuran infrastruktur pada **Fase D** sebelum model entitas data logis serta katalog layanan/antarmuka aplikasi ditetapkan pada **Fase C**. Perancangan Fase D tanpa dasar Fase C bersifat spekulatif (*technology-driven*) dan rawan salah kapasitas.

#### Teknik Gap Analysis Matrix (Fase B, C, D)

Dalam matriks analisis kesenjangan, **Baris** merepresentasikan komponen *Baseline Architecture* (As-Is) dan **Kolom** merepresentasikan komponen *Target Architecture* (To-Be):

| Pola Posisi Komponen | Status Gap | Makna Tindakan Arsitektur |
| :--- | :--- | :--- |
| Ada di **Baseline (Baris)**, kosong di **Target (Kolom)** | **Eliminated / Retired** | Komponen lama (mis. *Entry-Desktop-V1*) dihapus, dimatikan, atau digantikan |
| Kosong di **Baseline (Baris)**, ada di **Target (Kolom)** | **New** | Komponen baru (mis. *API-Gateway-SPBE*) harus dibangun atau diadakan |
| Ada di **Baseline (Baris)** sekaligus **Target (Kolom)** | **Retained / Enhanced** | Komponen eksisting (mis. *LDAP-Identity*) dipertahankan atau ditingkatkan (mis. integrasi SSO) |

#### Tata Kelola Penyimpangan di Fase G & Klasifikasi Perubahan di Fase H

1. **Architecture Compliance Assessment & Dispensation (Fase G):** Ketika tim proyek melanggar **Architecture Contract** (mis. tetap memakai basis data NoSQL komersial berbayar alih-alih standar PostgreSQL di *Standards Information Base / SIB*, atau mengganti otorisasi OAuth 2.0 menjadi API Key statis), hasil *Compliance Assessment* berstatus **Non-Conformant**. Penyelesaian yang sah oleh *Architecture Board* adalah menghentikan penyimpangan sepihak, menjalankan *Compliance/Change Request*, atau — bila ada alasan mendesak yang terjustifikasi — menerbitkan **Architecture Dispensation** yang wajib: **(a) berbatas waktu (*time-bound*), (b) memuat analisis risiko dan mitigasi, serta (c) mengikat jadwal migrasi kembali ke standar SIB**. Tidak boleh melegalkan penyimpangan dengan memaksa mengubah SIB di Fase H atau sekadar mencatat di *Governance Log* tanpa batas waktu.
2. **Tiga Jenis Perubahan pada Fase H (Architecture Change Management):**
   - **Simplification Change:** Perubahan operasional/teknis kecil (mis. pembaruan minor versi *library* enkripsi tanpa mengubah struktur maupun antarmuka arsitektur) → ditangani di tingkat operasional tanpa mengulang ADM.
   - **Incremental Change:** Perubahan terarah pada satu segmen atau komponen terbatas (mis. penambahan modul pertukaran data pada satu segmen layanan) → pemutakhiran terbatas komponen arsitektur terkait.
   - **Re-architecting Change:** Perubahan fundamental akibat disrupsi strategis atau regulasi nasional baru yang merombak total proses bisnis → wajib menerbitkan *Request for Architecture Work* untuk memulai siklus ADM baru.

---

### 2. Architecture Repository, Enterprise Continuum, ABB vs SBB & Partitioning

#### A. Komponen Architecture Repository
*Architecture Repository* adalah gudang penyimpanan terpusat seluruh aset arsitektur organisasi yang terdiri atas:
- **Architecture Metamodel:** Aturan struktur, jenis artefak, dan hubungan antar-komponen arsitektur yang digunakan.
- **Architecture Capability:** Parameter tata kelola, peran, dan struktur *Architecture Board*.
- **Architecture Landscape:** Gambaran aset arsitektur yang benar-benar ada/direncanakan pada tingkat *Strategic, Segment,* dan *Capability*.
- **Standards Information Base (SIB) & Technical Reference Model (TRM):** Daftar baku standar teknologi, protokol (mis. OAuth 2.0/OIDC, TLS 1.3, REST JSON, PostgreSQL), dan taksonomi layanan platform yang wajib dipatuhi proyek.
- **Reference Library:** Pedoman eksternal, pola referensi industri, dan *template*.
- **Governance Log:** Catatan keputusan *Architecture Board*, hasil *Compliance Assessment*, dan riwayat *Dispensation*.

#### B. Enterprise Continuum (Sumbu Generik → Spesifik)
*Enterprise Continuum* mengelompokkan aset di *Architecture Continuum* (model konseptual/blok bangunan) dan *Solutions Continuum* (implementasi/produk nyata) pada empat tingkat spesialisasi berurutan:
1. **Foundation Architectures:** Prinsip dan standar universal paling dasar lintas organisasi/industri (mis. protokol HTTP, OAuth 2.0/OIDC, enkripsi dasar).
2. **Common Systems Architectures:** Pola arsitektur umum lintas fungsi sistem (mis. layanan keamanan terpadu, manajemen dokumen, *enterprise service bus*).
3. **Industry Architectures:** Model referensi khusus sektor tertentu (mis. standar arsitektur pemerintahan/SPBE Nasional atau statistik resmi GSBPM).
4. **Organization-Specific Architectures:** Desain arsitektur khusus sesuai misi dan aturan unik satu instansi (mis. modul validasi kuesioner mikrodata khas BPS).

#### C. Perbedaan ABB vs SBB & Hierarki Architecture Partitioning

| Konsep | Definisi & Ciri Utama | Contoh Konkret |
| :--- | :--- | :--- |
| **ABB (Architecture Building Block)** | Menjelaskan **apa** kapabilitas dan spesifikasi antarmuka yang dibutuhkan (*konseptual/logis*, bebas vendor) | Kapabilitas *Identity Provider & Single Sign-On* dengan dukungan OIDC, audit log, dan MFA |
| **SBB (Solution Building Block)** | Menjelaskan **bagaimana** produk/komponen fisik konkret mewujudkan ABB (*spesifik vendor/teknologi*) | Implementasi klaster *Keycloak* atau *Auth0* pada server Linux dengan basis data PostgreSQL |

Sedangkan **Architecture Partitioning** menata kedalaman dokumen *Architecture Landscape* ke dalam tiga lapis:
1. **Strategic Architecture:** Visi dan arah jangka panjang di tingkat seluruh korporasi (lapis makro organisasi).
2. **Segment Architecture:** Model operasi terpadu dalam horizon menengah untuk satu area bisnis, portofolio program, atau domain layanan spesifik (mis. klaster Statistik Ekonomi dan Harga).
3. **Capability Architecture:** Rancangan terperinci satu kenaikan kapabilitas fungsional jangka pendek (mis. sistem pengumpulan harga produsen) yang diturunkan menjadi *Solution Architecture* proyek.

---

### 3. Zachman Enterprise Architecture Framework (Matriks 6×6)

**Zachman Framework** adalah skema ontologi 6×6 (36 sel) yang menyilangkan **6 Pertanyaan Komunikasi (Kolom)** dengan **6 Perspektif Pemangku Kepentingan (Baris)**. Setiap sel bersifat unik dan tidak boleh bertukar dimensi.

| Baris Perspektif | **What** (Data) | **How** (Function) | **Where** (Network) | **Who** (People) | **When** (Time) | **Why** (Motivation) |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Row 1 — Planner** *(Contextual)* | Daftar entitas data makro | Daftar proses bisnis inti | Daftar lokasi operasi | Daftar unit/mitra organisasi | Daftar jadwal/siklus utama | Daftar visi, misi & arah kebijakan |
| **Row 2 — Owner** *(Conceptual)* | Model semantik / ERD konseptual | Model proses bisnis (BPMN) | Sistem jaringan logistik | Struktur organisasi & kewenangan | Siklus jadwal master bisnis | Rencana bisnis & tujuan strategis |
| **Row 3 — Designer** *(Logical)* | **Model data logis (ERD 3NF)** | Arsitektur aplikasi & *DFD* | Arsitektur sistem terdistribusi | Antarmuka peran & alur akses | Struktur jadwal & pemicu *event* | Aturan bisnis logis (*Business Rules*) |
| **Row 4 — Builder** *(Physical)* | Skema tabel fisik DBMS | Desain modul kode & API | **Penempatan node server & topologi jaringan/IP** | Desain keamanan peran & kontrol akses | Desain kontrol waktu/batch | Spesifikasi aturan teknis kontrol |
| **Row 5 — Subcontractor** *(Detailed)* | Definisi DDL/kolom rinci | Kode program/komponen detail | Alamat jaringan & konfigurasi port rinci | Spesifikasi identitas/kredensial | Konfigurasi *cron/timing* rinci | Implementasi *rule engine* rinci |
| **Row 6 — Functioning Enterprise** | Data produksi aktual | Layanan berjalan aktual | Node jaringan operasional | Pegawai & pengguna aktual | Eksekusi waktu nyata | Kinerja & kepatuhan nyata |

---

### 4. Regulasi SPBE Nasional, Satu Data Indonesia, Clearance & Audit TIK

#### A. Perpres 95/2018 vs Perpres 132/2022 & Satu Data Indonesia (Perpres 39/2019)
- **Perpres No. 95 Tahun 2018 tentang SPBE:** Regulasi induk yang mengatur tata kelola SPBE, manajemen SPBE, **Audit TIK**, penyelenggara SPBE, serta percepatan transformasi digital nasional. Menetapkan **Arsitektur SPBE** dan **Peta Rencana SPBE** instansi disusun untuk jangka waktu **5 tahun** selaras dengan Renstra instansi (Pasal 6–9).
- **Perpres No. 132 Tahun 2022 tentang Arsitektur SPBE Nasional:** Peraturan pelaksana amanat Pasal 9 ayat (4) dan Pasal 74 Perpres 95/2018 (**bukan** pencabut Perpres 95/2018 dan bukan pengganti Perpres 39/2019). Memuat **5 unsur pokok** (Pasal 2–3): (1) arah kebijakan & strategi, (2) kerangka kerja Arsitektur SPBE Nasional, (3) **Referensi Arsitektur SPBE Nasional**, (4) **6 Domain Arsitektur SPBE Nasional**, dan (5) inisiatif strategis. Mengikat penuh **Instansi Pusat** (batas penetapan 2022) dan **Pemerintah Daerah** (batas penetapan 2023) sebagai pedoman penyusunan rencana dan anggaran.
- **Pembedaan 3 Konsep Inti Perpres 132/2022 (Pasal 1–3):**
  1. **Referensi Arsitektur SPBE:** Kerangka dasar yang mendeskripsikan komponen arsitektur baku sebagai acuan penyusunan setiap domain agar seragam dan interoperabel secara nasional (`RAB, RAD, RAI, RAA, RAK, RAL/RALay`).
  2. **Domain Arsitektur SPBE:** Enam bidang substansi arsitektur nyata yang saling terintegrasi.
  3. **Wali Layanan (Pasal 1 angka 8):** **Instansi Pusat atau Pemerintah Daerah** yang ditetapkan oleh Menteri PANRB untuk melakukan pengelolaan layanan SPBE sesuai Arsitektur SPBE Nasional (berbeda dari **Koordinator SPBE Instansi**, yaitu Sekretaris Kementerian/Lembaga atau Sekretaris Daerah sesuai Perpres 95/2018).

#### B. Pemetaan Terpadu 6 Domain SPBE ↔ Referensi Arsitektur ↔ TOGAF ↔ Zachman ↔ BPS/SDI

| No. | Domain Arsitektur SPBE (Perpres 132/2022) | Kode Referensi Baku | Padanan TOGAF ADM | Padanan Kolom Zachman | Implementasi Nyata di Ekosistem BPS & SDI (Perpres 39/2019) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **1** | **Proses Bisnis** | **RAB** (*Referensi Arsitektur Proses Bisnis*) | **Fase B** (*Business Architecture*) | **How** (proses/alur) & **Why** (arah kebijakan) | Alur permohonan & penerbitan rekomendasi survei statistik pada aplikasi **Romantik** |
| **2** | **Data dan Informasi** | **RAD** (*Referensi Arsitektur Data dan Informasi*) | **Fase C — Data** (*Data Architecture*) | **What** (entitas data) | **SIRUSA** (rujukan metadata statistik nasional), standar data, kode referensi/data induk sesuai **4 Prinsip SDI** (BPS = Pembina Data Statistik) |
| **3** | **Infrastruktur SPBE** | **RAI** (*Referensi Arsitektur Infrastruktur*) | **Fase D** (*Technology Architecture*) | **Where** (lokasi & jaringan) | **Pusat Data Nasional (PDN)**, **Jaringan Intra Pemerintah**, dan **Sistem Penghubung Layanan Pemerintah (SPLP)** |
| **4** | **Aplikasi SPBE** | **RAA** (*Referensi Arsitektur Aplikasi*) | **Fase C — Application** (*Application Architecture*) | **How** (pemrosesan sistem) | **Aplikasi Umum** (berbagi pakai lintas instansi, mis. SRIKANDI) vs **Aplikasi Khusus** (spesifik K/L/D setelah *clearance*, mis. pengolah mikrodata sensus); layanan API lewat **SPLP** |
| **5** | **Keamanan SPBE** | **RAK** (*Referensi Arsitektur Keamanan*) | Lintas Fase **B–D & G** (*Cross-cutting*) | Lintas kolom kontrol (*Why/Who/Where*) | Pengamanan data, enkripsi, manajemen identitas (OAuth/OIDC/SSO), kontrol otorisasi endpoint API, standar BSSN |
| **6** | **Layanan SPBE** | **RAL / RALay** (*Referensi Arsitektur Layanan*) | **Fase A & B** (*Value Delivery*) + **Fase G** | **How & Who** (*Wali Layanan*) | **Layanan Administrasi Pemerintahan** (internal birokrasi) & **Layanan Publik** (masyarakat/dunia usaha, mis. diseminasi data & Romantik) |

#### C. Mekanisme Clearance Belanja TIK/SPBE & Audit TIK (Perpres 95/2018)

Untuk menghentikan pengadaan aplikasi *silo* dan server mandiri yang duplikatif di tiap unit kerja, usulan anggaran belanja TIK/SPBE instansi pusat wajib melewati **Clearance Tim Koordinasi SPBE Nasional** sebelum pagu anggaran disetujui:

| Kementerian dalam Tim Koordinasi SPBE | Kewenangan Spesifik dalam Proses Clearance |
| :--- | :--- |
| **KemenPANRB** | Mengawal kesesuaian tata kelola, proses bisnis, Arsitektur SPBE, dan Peta Rencana SPBE |
| **Kemenkominfo / Komdigi** | Menguji kelayakan Domain Infrastruktur (wajib pemanfaatan PDN/Jaringan Intra) dan mencegah duplikasi Domain Aplikasi (cek Aplikasi Umum/Khusus) |
| **Kementerian PPN / Bappenas** | Menjamin keselarasan program digitalisasi dengan RPJMN/RKP dan kepatuhan prinsip **Satu Data Indonesia** (Perpres 39/2019) |
| **Kementerian Keuangan** | Menelaah kelayakan fiskal **RKA-KL** dengan menjadikan rekomendasi *clearance* sebagai syarat persetujuan/pembukaan blokir anggaran TIK |

Sedangkan **Audit TIK SPBE** (Perpres 95/2018 Pasal 55–58) wajib dilaksanakan secara berkala atas **3 aspek**: **(1) Audit Infrastruktur SPBE, (2) Audit Aplikasi SPBE, dan (3) Audit Keamanan SPBE** oleh lembaga pelaksana audit TIK pemerintah (BSSN untuk keamanan / BRIN-Kominfo untuk infrastruktur & aplikasi) atau lembaga audit TIK terakreditasi.

#### D. Evaluasi SPBE (PermenPANRB No. 59 Tahun 2020)

Struktur resmi evaluasi kematangan SPBE terdiri atas **4 Domain, 8 Aspek, dan 47 Indikator**, dengan dua skala tingkat kematangan yang **tidak boleh ditukar**:

| Domain Evaluasi SPBE | Bobot | Aspek & Jumlah Indikator | Skala Tingkat Kematangan yang Berlaku |
| :--- | :---: | :--- | :--- |
| **Domain 1 — Kebijakan Internal SPBE** | **13,0%** | 1 Aspek (Kebijakan Internal Tata Kelola SPBE) — 10 Indikator (No. 1–10) | **Skala Kapabilitas Proses:** `1. Rintisan` → `2. Terkelola` → `3. Terdefinisi` *(Terstandarisasi)* → `4. Terpadu & Terukur` → `5. Optimum` |
| **Domain 2 — Tata Kelola SPBE** | **25,0%** | 3 Aspek (Perencanaan Strategis, TIK, Penyelenggara SPBE) — 10 Indikator (No. 11–20) | **Skala Kapabilitas Proses:** `1. Rintisan` → `2. Terkelola` → `3. Terdefinisi` → `4. Terpadu & Terukur` → `5. Optimum` |
| **Domain 3 — Manajemen SPBE** | **16,5%** | 2 Aspek (Penerapan Manajemen SPBE [8], Pelaksanaan Audit TIK [3]) — 11 Indikator (No. 21–31) | **Skala Kapabilitas Proses:** `1. Rintisan` → `2. Terkelola` → `3. Terdefinisi` → `4. Terpadu & Terukur` → `5. Optimum` |
| **Domain 4 — Layanan SPBE** | **45,5%** | 2 Aspek (Layanan Administrasi Pemerintahan [10], Layanan Publik [6]) — 16 Indikator (No. 32–47) | **Skala Kapabilitas Layanan:** `1. Informasi` (satu arah) → `2. Interaksi` (2 arah/unduh form) → `3. Transaksi` (tuntas *end-to-end* di 1 sistem) → `4. Kolaborasi` (**terintegrasi lintas sistem/instansi**) → `5. Optimum` |

**Rentang Predikat Indeks SPBE (PermenPANRB 59/2020):**
- `< 1,80` : **Kurang**
- `1,80 – < 2,60` : **Cukup**
- `2,60 – < 3,50` : **Baik**
- `3,50 – < 4,20` : **Sangat Baik**
- `4,20 – 5,00` : **Memuaskan**

> **Catatan Kunci Evaluasi Layanan:** Layanan pengaduan atau perizinan yang sudah menyelesaikan seluruh pengajuan hingga penyelesaian tiket secara daring penuh di dalam satu sistem internal berada di **Level 3 — Transaksi**, bukan *Level 4 Kolaborasi* (syarat mutlak Level 4 adalah integrasi/pertukaran data lintas sistem atau lintas instansi melalui SPLP), dan bukan *Level 3 Terdefinisi* (istilah skala proses milik Domain 1–3).
MD,
            'key_points' => [
                'Ketergantungan TOGAF ADM berurutan: Preliminary -> A (Vision) -> B (Business) -> C (Data & App) -> D (Technology) -> E -> F -> G -> H (berpusat di Requirements Management)',
                'Titik lahir artefak TOGAF: Principles (Preliminary), Statement of Architecture Work (A), Gap Matrix (B-D), Transition Architectures (E), Migration Plan (F), Architecture Contract & Compliance Assessment (G)',
                'Penyimpangan standar SIB di Fase G diproses lewat Architecture Dispensation berbatas waktu + mitigasi + rencana migrasi balik, bukan mengubah SIB sepihak',
                'Enterprise Continuum bergerak dari Foundation -> Common Systems -> Industry -> Organization-Specific; Partitioning berurutan Strategic -> Segment -> Capability',
                'Gap Analysis Matrix TOGAF: Baseline saja = Eliminated/Retired; Target saja = New; Keduanya = Retained/Enhanced',
                'Fase H membagi 3 jenis perubahan: Simplification (teknis minor), Incremental (parsial/segmen), Re-architecting (perombakan total -> siklus ADM baru)',
                'Zachman 6x6: Row 1-6 (Planner, Owner, Designer, Builder, Subcontractor, Functioning Enterprise) x Col 1-6 (What=Data, How=Function, Where=Network, Who=People, When=Time, Why=Motivation)',
                'Perpres 95/2018 (induk makro SPBE & Audit TIK 3 aspek) dijabarkan oleh Perpres 132/2022 (5 muatan, 6 Domain + Referensi RAB/RAD/RAI/RAA/RAK/RAL-RALay, Wali Layanan Pasal 1 angka 8)',
                'Clearance SPBE melibatkan KemenPANRB (arsitektur), Kominfo/Komdigi (aplikasi & PDN/Jaringan Intra), Bappenas (RPJMN & SDI 39/2019), dan Kemenkeu (RKA-KL)',
                'PermenPANRB 59/2020: 4 Domain (Kebijakan 13%, Tata Kelola 25%, Manajemen 16,5%, Layanan 45,5%), 8 Aspek, 47 Indikator; Skala Proses (Domain 1-3) berbeda dengan Skala Layanan (Domain 4)',
            ],
        ],
        [
            'slug' => 'tata-kelola-ti-cobit-dan-strategi-ti',
            'title' => 'Tata Kelola TI (COBIT 2019), Strategi Penyelarasan, Portofolio & Shadow IT',
            'summary_md' => '**COBIT 2019** memisahkan tata kelola (**EDM**) dari manajemen (**APO, BAI, DSS, MEA**) melalui 6+3 prinsip, 7 komponen sistem tata kelola, *Goals Cascade*, 11 *Design Factors*, aturan ketat *RACI/SoD*, serta skala kapabilitas CMMI `0–5`. Penyelarasan bisnis–TI dilengkapi **Strategic Alignment Model (SAM)**, **McFarlan Strategic Grid**, **IT Balanced Scorecard**, kajian **Make vs Buy vs Rent**, serta tata kelola konstruktif **Shadow IT**.',
            'detail_md' => <<<'MD'
### 1. Prinsip, Komponen & Goals Cascade COBIT 2019

#### A. 6 Governance System Principles vs 3 Governance Framework Principles

| Kategori Prinsip COBIT 2019 | Daftar Prinsip Resmi | Makna & Penerapan dalam Tata Kelola |
| :--- | :--- | :--- |
| **6 Governance System Principles** *(Atribut Sistem Tata Kelola Organisasi)* | (1) **Provide Stakeholder Value**; (2) **Holistic Approach**; (3) **Dynamic Governance System**; (4) **Governance Distinct from Management**; (5) **Tailored to Enterprise Needs**; (6) **End-to-End Governance System** | Menyeimbangkan manfaat, risiko, dan sumber daya; mengintegrasikan seluruh komponen (*holistic*); menyesuaikan perubahan faktor desain (*dynamic/tailored*); memisahkan Dewan Pengarah (`EDM`) dari Manajemen (`APO/BAI/DSS/MEA`); mencakup seluruh pemrosesan informasi hingga unit kerja/cloud/Shadow IT (*end-to-end*) |
| **3 Governance Framework Principles** *(Atribut Kerangka Kerja COBIT)* | (1) **Based on a Conceptual Model**; (2) **Open and Flexible**; (3) **Aligned to Major Standards, Frameworks, and Regulations** | Dibangun di atas model konseptual yang konsisten; terbuka menampung isu baru/pergeseran regulasi tanpa merusak struktur; berfungsi sebagai kerangka payung (*umbrella*) yang selaras dengan TOGAF, ITIL 4, ISO 27001, dan regulasi SPBE |

#### B. 7 Components of a Governance System & Goals Cascade
COBIT 2019 mendefinisikan **7 komponen pembentuk sistem tata kelola** (menggantikan istilah *enabler* pada COBIT 5):
1. **Processes** (proses & praktik tata kelola/manajemen)
2. **Organizational Structures** (struktur organisasi & dewan pengambil keputusan)
3. **Principles, Policies, and Frameworks** (prinsip, kebijakan, dan kerangka acuan)
4. **Information** (arus informasi dan laporan tata kelola)
5. **Culture, Ethics, and Behavior** (budaya organisasi, etika, dan perilaku SDM)
6. **People, Skills, and Competencies** (keahlian dan kompetensi pelaksana)
7. **Services, Infrastructure, and Applications** (layanan TI, infrastruktur, dan perangkat lunak pendukung)

**Mekanisme COBIT 2019 Goals Cascade:**
`Stakeholder Drivers & Needs` → **13 Enterprise Goals (EG)** pada 4 dimensi BSC → **13 Alignment Goals (AG)** → **40 Governance & Management Objectives** melalui pemetaan hubungan **Primary (P)** dan **Secondary (S)**. Tujuan metodologis *Goals Cascade* adalah menjamin **keterlusuran (*traceability*) yang objektif** dan memfokuskan sumber daya pada objektif berdampak paling tinggi, bukan mengejar semua 40 objektif secara serentak.

---

### 2. Peta Lengkap 40 Objectives COBIT 2019 (EDM, APO, BAI, DSS, MEA)

| Domain | Kode & Nama Objektif Lengkap | Fokus Kasus & Pembeda Utama di Ujian CAT |
| :--- | :--- | :--- |
| **EDM (5)** *Governance — Evaluate, Direct, Monitor* | **EDM01** Ensured Governance Framework Setting & Maintenance | Dewan Pengarah menetapkan piagam/prinsip & struktur akuntabilitas tata kelola (bukan pelaksana kebijakan harian) |
| | **EDM02** Ensured Benefits Delivery | Dewan memastikan nilai dan manfaat penghematan proyek benar-benar terealisasi sesuai *business case* pasca-implementasi |
| | **EDM03** Ensured Risk Optimization | Dewan menetapkan selera risiko (*risk appetite*) & toleransi risiko instansi |
| | **EDM04** Ensured Resource Optimization | Dewan memastikan kecukupan & optimasi kapabilitas sumber daya TI secara makro |
| | **EDM05** Ensured Stakeholder Engagement | Dewan memastikan pelaporan transparan & keterlibatan pemangku kepentingan utama |
| **APO (14)** *Align, Plan, and Organize* | **APO01** Managed I&T Management Framework | Manajemen menjabarkan arahan `EDM01` ke struktur organisasi TI, pembagian peran, dan kebijakan teknis operasional |
| | **APO02** Managed Strategy | Menyusun Renstra TI dan arah transformasi strategis TI selaras bisnis |
| | **APO03** Managed Enterprise Architecture | Merancang & memelihara cetak biru arsitektur enterprise (bersinergi dengan TOGAF ADM & Arsitektur SPBE) |
| | **APO04** Managed Innovation | Memantau tren teknologi baru (AI, Big Data, satelit) dan menguji kelayakan inovasinya |
| | **APO05** Managed Portfolio | Mengevaluasi, menyeleksi, mendanai ulang, dan **menghentikan proyek/aplikasi duplikatif/berkinerja rendah** dalam pagu dana |
| | **APO06** Managed Budget and Costs | Mengelola anggaran TI, akuntansi biaya, dan **alokasi biaya (*chargeback/showback*) listrik/lisensi ke unit pengguna** |
| | **APO07** Managed Human Resources | Siklus kepegawaian SDM TI, penempatan, pelatihan kompetensi umum, evaluasi kinerja |
| | **APO08** Managed Relationships | Menjaga komunikasi dan kemitraan antara unit TI dengan unit pemilik bisnis |
| | **APO09** Managed Service Agreements | Mengelola katalog layanan, **SLA, OLA**, dan kualitas kesepakatan penyampaian layanan (penting pada *outsourcing/Shadow IT*) |
| | **APO10** Managed Vendors | Memilih, mengontrak, dan memantau kinerja serta kepatuhan **vendor/pihak ketiga & penyedia cloud** |
| | **APO11** Managed Quality | Sistem manajemen mutu pengembangan & layanan TI |
| | **APO12** Managed Risk | Identifikasi, analisis, penilaian, dan mitigasi risiko TI |
| | **APO13** Managed Security | Sistem manajemen keamanan informasi (ISMS), kebijakan keamanan & kontrol akses |
| | **APO14** Managed Data *(Baru di COBIT 2019)* | Tata kelola siklus hidup data, kualitas data, metadata, serta **pencatatan asal-usul dan transformasi data (*data lineage*)** |
| **BAI (11)** *Build, Acquire, and Implement* | **BAI01** Managed Programs | Mengelola sekumpulan proyek terkait dalam satu **program** terkoordinasi untuk meraih manfaat strategis |
| | **BAI02** Managed Requirements Definition | Mendefinisikan kebutuhan bisnis/fungsional dan studi kelayakan di awal proyek |
| | **BAI03** Managed Solutions Identification & Build | Desain teknis, pengkodean/perakitan, dan pengujian solusi (prioritas tinggi pada tim **Agile/DevOps**) |
| | **BAI04** Managed Availability and Capacity | Perencanaan kapasitas server/bandwidth agar layanan memenuhi kebutuhan puncak |
| | **BAI05** Managed Organizational Change | **Kesiapan manusia & budaya organisasi** saat adopsi sistem baru (model **ADKAR**: *Awareness, Desire, Knowledge, Ability, Reinforcement*) |
| | **BAI06** Managed IT Changes | Kontrol perubahan teknis (*Change Request*, otorisasi perubahan, pencegahan perubahan sepihak di proyek/produksi) |
| | **BAI07** Managed IT Change Acceptance & Transitioning | **Uji penerimaan akhir, verifikasi kesiapan operasional, rencana *cutover*, dan prosedur *fallback/backout*** sebelum *go-live* |
| | **BAI08** Managed Knowledge | Repositori pengetahuan dan dokumentasi pembelajaran |
| | **BAI09** Managed Assets | Manajemen siklus hidup aset fisik perangkat keras & lisensi perangkat lunak (ITAM) |
| | **BAI10** Managed Configuration | Pengelolaan item konfigurasi (*CI*) dan CMDB |
| | **BAI11** Managed Projects *(Dipisah dari BAI01)* | Manajemen eksekusi **proyek tunggal** (jadwal/CPM/PERT, anggaran/EVM, *scope creep*, risiko proyek) |
| **DSS (6)** *Deliver, Service, and Support* | **DSS01** Managed Operations | Operasi harian pusat data, *monitoring batch/job*, pemeliharaan infrastruktur berjalan |
| | **DSS02** Managed Service Requests & Incidents | Menangani permintaan layanan dan **pemulihan cepat insiden** (selaras ITIL *Incident Management & Service Desk*) |
| | **DSS03** Managed Problems | Investigasi **akar penyebab (*root cause*)** insiden berulang & *Known Error* (selaras ITIL *Problem Management*) |
| | **DSS04** Managed Continuity | Ketahanan bisnis, *Business Continuity Plan (BCP)*, *Disaster Recovery Plan (DRP)*, uji pemulihan (RTO/RPO) |
| | **DSS05** Managed Security Services | Operasi keamanan harian (firewall, proteksi malware, endpoint, enkripsi, monitoring akses) |
| | **DSS06** Managed Business Process Controls | Kontrol otomatis/manual transaksi di dalam proses bisnis aplikasi |
| **MEA (4)** *Monitor, Evaluate, and Assess* | **MEA01** Managed Performance & Conformance Monitoring | Pemantauan KPI/KGI, kepatuhan kinerja layanan & laporan performa manajemen |
| | **MEA02** Managed System of Internal Control | Evaluasi kecukupan & efektivitas **pengendalian intern** TI (SPIP) |
| | **MEA03** Managed Compliance with External Requirements | Kepatuhan terhadap **undang-undang, regulasi perlindungan data pribadi, UU Statistik, dan aturan SPBE eksternal** |
| | **MEA04** Managed Assurance | Pemberian **jaminan (*assurance*) & audit independen** oleh unit pengawas internal/auditor eksternal |

---

### 3. 11 Design Factors & Tailoring Governance System

COBIT 2019 menyesuaikan sistem tata kelola (*Tailored to Enterprise Needs*) melalui **11 Design Factors (DF1–DF11)**:

| Kode | Design Factor | Pengaruh Spesifik terhadap Prioritas Objektif COBIT 2019 |
| :--- | :--- | :--- |
| **DF1** | *Enterprise Strategy* | *Innovation/Differentiation* → `APO04, BAI03`; *Cost Leadership* → `APO06, DSS01`; *Client Service/Stability* → `DSS01, DSS02, DSS04` |
| **DF2** | *Enterprise Goals* | Memetakan 13 *Enterprise Goals* ke prioritas objektif melalui *Goals Cascade* |
| **DF3** | *Risk Profile* | Jenis risiko dominan (keamanan, proyek gagal, kegagalan vendor) menaikkan objektif mitigasinya (`APO12, BAI11, APO10`) |
| **DF4** | *I&T-Related Issues* | Titik sakit berjalan (*pain points*, mis. insiden tinggi → `DSS02/03`; biaya bengkak → `APO06`) |
| **DF5** | ***Threat Landscape*** | Ancaman siber tinggi → menaikkan wajib target `APO12` (Risiko), `APO13` (Keamanan), dan `DSS05` (Layanan Keamanan) |
| **DF6** | ***Compliance Requirements*** | Regulasi ketat (UU PDP, UU Statistik, Audit SPBE) → mengangkat prioritas `MEA03` (Kepatuhan Eksternal) |
| **DF7** | ***Role of I&T*** | Mengadopsi 4 kategori McFarlan Grid: **Support** (rendah-rendah → fokus `APO06, DSS01`), **Factory** (kritis ops kini → `DSS01, DSS04`), **Turnaround** (inovasi masa depan → `APO04, BAI03`), **Strategic** (kritis operasi berjalan **DAN** inovasi masa depan → seimbangkan ketahanan `DSS01, DSS04` + strategi/arsitektur/inovasi `APO02–APO05`) |
| **DF8** | ***Sourcing Model for I&T*** | Porsi besar *outsourcing* & *cloud publik* → menaikkan urgensi `APO10` (Vendors) dan `APO09` (Service Agreements/SLA) |
| **DF9** | ***I&T Implementation Methods*** | Metode **Agile / DevOps** rilis mingguan → menaikkan fokus `BAI03` (Build), `BAI06` (Changes), dan `BAI07` (Transitioning) |
| **DF10** | *Technology Adoption Strategy* | *First Mover* → `APO04, APO02`; *Follower / Slow Adopter* → fokus stabilitas `DSS01` |
| **DF11** | *Enterprise Size* | Menyesuaikan bobot kompleksitas antara organisasi besar vs skala kecil/menengah (SME) |

> **Peringatan Jebakan DF7:** Tidak ada kategori bernama *Dual-Factory* dalam DF7 COBIT 2019; empat kategori resminya hanyalah **Support, Factory, Turnaround, dan Strategic**.

---

### 4. Performance Management: Capability Level 0–5 & Aturan Rating Scale

COBIT 2019 menilai kematangan proses per objektif menggunakan **Capability Level 0–5** (berbasis CMMI) dengan empat rentang pencapaian per level:

- **Not Achieved (`N`):** `< 15%`
- **Partially Achieved (`P`):** `15% – 50%`
- **Largely Achieved (`L`):** `> 50% – 85%`
- **Fully Achieved (`F`):** `> 85% – 100%`

| Capability Level | Nama & Ciri Pokok Proses | Syarat Sah Pencapaian Level |
| :---: | :--- | :--- |
| **Level 0** | *Incomplete* — Praktik dasar tidak berjalan atau gagal mencapai tujuan dasar | Level 1 gagal mencapai status `> 50%` (*Not/Partially Achieved*) |
| **Level 1** | *Initial* — Praktik dasar berjalan secara *ad hoc*, tujuan tercapai tanpa prosedur baku | Level 1 mencapai minimal **Largely Achieved (`> 50%`)** |
| **Level 2** | *Managed* — Proses direncanakan, dipantau, dan dikendalikan di tingkat proyek/unit | Level 1 & Level 2 masing-masing minimal **Largely Achieved (`> 50%`)** |
| **Level 3** | *Defined* — Proses telah distandarisasi, terdokumentasi seragam menggunakan aset proses organisasi | Level 1, 2, dan 3 masing-masing minimal **Largely Achieved (`> 50%`)** |
| **Level 4** | *Quantitatively Managed* — Proses dikendalikan secara statistik dan indikator kuantitatif | Level 1 s.d. 4 masing-masing minimal **Largely Achieved (`> 50%`)** |
| **Level 5** | *Optimizing* — Peningkatan dan inovasi proses berkelanjutan berbasis umpan balik kuantitatif | Level 1 s.d. 5 seluruhnya minimal **Largely Achieved (`> 50%`)** |

**Contoh Aturan Kumulatif (Anti-Jebakan):** Bila hasil asesmen `APO12` mencatat Level 1 = `92%` (*Fully*), Level 2 = `42%` (*Partially*), dan Level 3 = `78%` (*Largely*), maka **skor sah `APO12` tertahan di Capability Level 1**. Kekurangan di Level 2 (`≤ 50%`) **tidak boleh** dikompensasi oleh skor Level 3 atau dirata-ratakan lintas level, dan skor **selalu bilangan bulat** (tidak ada `2,5`).

---

### 5. Aturan Emas Matriks RACI & Segregation of Duties (SoD)

Matriks **RACI** memetakan akuntabilitas peran dalam setiap aktivitas COBIT:
- **R (Responsible):** Pihak yang **mengerjakan/mengeksekusi** tugas secara operasional (boleh lebih dari satu pihak).
- **A (Accountable):** Pihak yang memegang **otoritas keputusan akhir dan akuntabilitas tunggal** (wajib **tepat satu pihak** per aktivitas).
- **C (Consulted):** Pihak pemilik keahlian/kepentingan yang dimintai masukan dua arah **sebelum** keputusan diambil.
- **I (Informed):** Pihak terdampak yang diberi tahu satu arah mengenai hasil atau jadwal keputusan.

**Tiga Pelanggaran Klasik RACI di Soal CAT:**
1. **Multiple Accountable:** Menunjuk dua pihak sekaligus sebagai `A` (mis. Kabag Hukum dan Kepala Pusat Data sama-sama `A`) mengaburkan tanggung jawab akhir.
2. **Melanggar Segregation of Duties (SoD):** Menyatukan `R` pelaksana teknis (mis. Ketua Tim Pengembang pembuat kode) dengan `A` pemberi otorisasi akhir kelayakan rilis produksi (`BAI07`) atau persetujuan perubahan (`BAI06`).
3. **Melewatkan Pemilik Bisnis pada `C/I`:** Menjadwalkan penghentian layanan produksi tanpa melibatkan unit pemilik proses bisnis sebagai *Consulted* dan/atau *Informed*.

---

### 6. Strategi Penyelarasan, Portofolio, Pengadaan & Shadow IT

#### A. Strategic Alignment Model (SAM) — Henderson & Venkatraman

SAM memetakan empat domain melalui dua sumbu:
- **Strategic Fit (Sumbu Vertikal):** Keselarasan antara **domain eksternal** (*Business Strategy, IT Strategy*) dan **domain internal** (*Organizational Infrastructure & Processes, I/S Infrastructure & Processes*). Bila visi digital & strategi *cloud* sudah tersusun rapi tetapi struktur organisasi, SDM, dan prosedur kerja internal tertinggal, maka celah utamanya adalah lemahnya **Strategic Fit**.
- **Functional Integration (Sumbu Horizontal):** Keselarasan antara sisi **Bisnis** dan sisi **TI**.

| Perspektif Penyelarasan SAM | Pendorong Awal (*Driver*) | Jalur 3 Domain Berurutan | Contoh Kasus Pemerintahan / BPS |
| :--- | :--- | :--- | :--- |
| **1. Strategy Execution** | *Business Strategy* | `Business Strategy` → `Org. Infrastructure` → `I/S Infrastructure` | Misi reformasi birokrasi menata ulang SOP unit kerja dulu, lalu unit TI membangun aplikasi pendukungnya |
| **2. Technology Transformation** | *Business Strategy* | `Business Strategy` → `IT Strategy` → `I/S Infrastructure` | Mandat diseminasi data terbuka mendorong pimpinan merumuskan arsitektur *cloud/API*, lalu tim TI membangun platformnya |
| **3. Competitive Potential** | *IT Strategy* | `IT Strategy` → `Business Strategy` → `Org. Infrastructure` | Terobosan AI citra satelit membuka produk **statistik pertanian real-time baru** yang mengubah strategi layanan lembaga dan struktur kerja lapangan |
| **4. Service Level** | *IT Strategy* | `IT Strategy` → `I/S Infrastructure` → `Org. Infrastructure` | Strategi layanan *self-service* TI mendorong penguatan infrastruktur cloud internal untuk meningkatkan kepuasan unit operasional |

#### B. McFarlan Application Portfolio Strategic Grid

| Kuadran Portofolio | Dampak Operasional Saat Ini | Dampak Strategis Masa Depan | Strategi Pengelolaan & Evolusi Alami |
| :--- | :---: | :---: | :--- |
| **High Potential** *(Turnaround)* | Rendah | Tinggi | Proyek R&D/purwarupa berisiko tinggi (mis. asisten AI konsultasi statistik 5 tahun lalu). Dikelola lewat eksperimen terukur; jika sukses naik ke **Strategic** |
| **Strategic** | Tinggi | Tinggi | Penentu utama kinerja & keunggulan layanan masa depan (mis. asisten AI saat menjadi kanal utama diseminasi publik). Prioritas investasi & arsitektur ketat |
| **Key Operational** *(Factory)* | Tinggi | Rendah | Tulang punggung operasi harian saat ini tanpa nilai pembeda baru (mis. sistem payroll/pengolahan rutin mapan). Fokus keandalan, SLA tinggi & otomasi |
| **Support** | Rendah | Rendah | Utilitas administrasi standar (mis. aplikasi pengajuan cuti pegawai). Efisiensi biaya, gunakan COTS atau Aplikasi Umum SPBE |

> **Siklus Alami Inovasi Sukses:** **High Potential (Turnaround) → Strategic → Key Operational (Factory) → Support** seiring teknologi menjadi matang dan terkomoditisasi.

#### C. IT Balanced Scorecard (Van Grembergen) — Rantai Sebab-Akibat & KPI vs KGI

IT BSC memetakan kinerja unit TI dalam **4 perspektif** yang terhubung dalam rantai **cause-and-effect** dari fondasi kapabilitas menuju dampak organisasi:
1. **Future Orientation** *(Leading Foundation)*: Kompetensi SDM (mis. *microservices*, otomasi pengujian), riset teknologi, kesiapan arsitektur.
2. **Operational Excellence** *(Internal Process)*: Kecepatan siklus rilis fitur, keandalan perubahan, efisiensi operasi pusat data.
3. **User Orientation** *(Stakeholder/User)*: Kepuasan pengguna layanan, pemenuhan SLA, ketepatan waktu pembaruan fitur.
4. **Corporate Contribution** *(Lagging Value)*: Kontribusi terhadap misi organisasi, efisiensi anggaran, kepatuhan regulasi nasional.

**Jebakan Diagnostik:** Skor **Future Orientation** yang rendah (mis. `40` dari `100`) sering tertutup dalam total skor tertimbang karena bobotnya relatif kecil (`15%`), namun merupakan **titik rapuh paling berbahaya** karena menghambat *Operational Excellence* dan *User Orientation* di masa depan. Bedakan pula **Leading Indicator (KPI)** (pendorong selama proses berjalan, mis. `% kepatuhan patch mingguan`) vs **Lagging Indicator (KGI)** (hasil akhir pasca-periode, mis. indeks kepuasan pengguna akhir tahun).

#### D. Strategi Pengadaan: Make vs Buy vs Rent (SaaS)

| Kriteria Penilaian | **Make** (Bangun Mandiri / Kustomisasi Terkelola) | **Buy** (Beli Lisensi COTS) | **Rent** (Sewa Cloud SaaS) |
| :--- | :--- | :--- | :--- |
| **Keunikan Proses Bisnis** | Proses sangat unik & strategis (mis. metode imputasi mikrodata sensus BPS yang tidak ada di pasar) | Proses standar umum dengan sedikit penyesuaian konfigurasi | Proses komoditas seragam lintas organisasi |
| **Kedaulatan & Kerahasiaan Data** | Penuh di infrastruktur terkendali / PDN / Jaringan Intra Pemerintah (wajib untuk data rahasia UU Statistik) | Berada di infrastruktur instansi namun bergantung pembaruan kode vendor | Data berada di cloud multi-tenant penyedia eksternal; berisiko yurisdiksi/integrasi Intra |
| **Risiko & Biaya** | Waktu rilis lebih lambat, butuh SDM internal kompeten; bebas *vendor lock-in* | Biaya lisensi & pemeliharaan tinggi; risiko *vendor lock-in* | CapEx rendah, cepat *go-live*; OpEx berulang jangka panjang |
| **Klasifikasi SPBE** | Terdaftar sebagai **Aplikasi Khusus SPBE** (setelah kajian kelayakan & *clearance*) | Dievaluasi terhadap ketersediaan Aplikasi Umum SPBE terlebih dulu | Terbatas pada layanan non-rahasia sesuai kebijakan keamanan & *clearance* |

#### E. Tata Kelola Konstruktif Shadow IT (*Enabling Governance*)

**Shadow IT** muncul ketika unit bisnis memakai aplikasi/formulir cloud gratis tanpa persetujuan unit TI akibat **agility gap** (mis. antrean layanan TI resmi memakan waktu 3 minggu). Memblokir firewall secara represif saja **gagal** karena mendorong pengguna memakai jaringan seluler pribadi di luar pengawasan TI. Pendekatan tata kelola konstruktif (*COBIT APO09/APO12/APO13*):
1. **Discovery & Risk Assessment (`APO12/APO13`):** Petakan seluruh layanan liar yang dipakai dan klasifikasikan sensitivitas datanya (termasuk data responden lapangan meski belum terhubung ke DB produksi utama).
2. **Perbaiki Katalog & SLA Internal (`APO09`):** Sediakan platform *self-service* resmi yang cepat, aman, dan mudah diakses agar akar penyebab antrean 3 minggu hilang.
3. **Onboarding & Migrasi Terkelola:** Pindahkan data dan alur kerja resmi ke platform terproteksi SSO, enkripsi, dan DLP instansi.
MD,
            'key_points' => [
                'COBIT 2019: 6 Governance System Principles (Stakeholder Value, Holistic, Dynamic, Distinct from Management, Tailored, End-to-End) vs 3 Framework Principles (Conceptual Model, Open & Flexible, Aligned to Standards)',
                '7 Governance Components: Processes, Org Structures, Principles/Policies, Information, Culture/Ethics, People/Skills, Services/Infra/Apps',
                'Goals Cascade: Stakeholder Needs -> 13 EG -> 13 AG -> 40 Objectives lewat relasi P/S untuk menjamin keterlusuran prioritas',
                'Pemisahan krusial COBIT: EDM01 vs APO01 vs MEA02/04; EDM02 vs APO05 vs APO06; BAI05 (ADKAR/budaya) vs BAI06 (kontrol change) vs BAI07 (cutover/fallback); APO14 (data lineage)',
                'Design Factors kunci: DF5 Threat -> APO12/13/DSS05; DF6 Compliance -> MEA03; DF7 Role of I&T (Support/Factory/Turnaround/Strategic); DF8 Sourcing -> APO09/10; DF9 Agile -> BAI03/06/07',
                'Capability Level COBIT 2019 (0-5): syarat naik ke level k adalah level k dan seluruh level di bawahnya minimal Largely Achieved (>50%); tidak ada rata-rata atau angka pecahan',
                'Aturan Emas RACI: tepat 1 Accountable (A), minimal 1 Responsible (R), terapkan SoD (R eksekutor != A pemberi izin rilis), serta libatkan pemilik bisnis lewat C/I',
                'SAM: Strategic Fit (vertikal: eksternal <-> internal) & Functional Integration (horizontal: bisnis <-> TI); 4 jalur (Strategy Execution, Technology Transformation, Competitive Potential, Service Level)',
                'McFarlan Grid: High Potential -> Strategic -> Key Operational -> Support; IT BSC: Future Orientation -> Operational Excellence -> User Orientation -> Corporate Contribution',
                'Make (Aplikasi Khusus SPBE di infra terkendali) unggul saat proses unik & data rahasia UU; Shadow IT diatasi lewat Discovery/Risk + Self-Service cepat + Migrasi Terkelola',
            ],
        ],
        [
            'slug' => 'studi-kasus-dan-kalkulasi-it-enterprise',
            'title' => 'Studi Kasus, Kalkulasi Investasi & Panduan Jawab Soal HOTS',
            'summary_md' => 'Kumpulan **worked examples** langkah demi langkah untuk seluruh rumus yang keluar di CAT SKB Sesi 5 (NPV, TCO 4 tahun, *Discounted Payback*, CPM *Total vs Free Float*, PERT varians gabungan, EVM *SPI/CPI/EAC*, *Capital Rationing* vs *Profitability Index*, *Weighted Scoring Model*, Indeks SPBE berbobot, dan *IT BSC*) beserta **6 pola studi kasus lintas domain** (PermenPANRB 32/2020, *Clearance*, SPBE, TOGAF–COBIT–ITIL).',
            'detail_md' => <<<'MD'
### Bagian A — Worked Examples Kalkulasi Kuantitatif (Langkah demi Langkah)

#### 1. Net Present Value (NPV) dengan Faktor Diskonto Bertingkat

**Kasus:** Proyek otomasi validasi survei membutuhkan investasi awal `I_0 = Rp500 juta` (Tahun 0), dengan arus kas bersih Tahun 1 = `Rp220 juta`, Tahun 2 = `Rp242 juta`, Tahun 3 = `Rp266,2 juta`, dan tingkat diskonto `r = 10%` per tahun.

**Langkah Perhitungan:**
```text
Rumus: NPV = [CF1 ÷ (1 + r)¹] + [CF2 ÷ (1 + r)²] + [CF3 ÷ (1 + r)³] - I0

Faktor diskonto untuk r = 10% (0,10):
- Tahun 1: (1,10)¹ = 1,100  → PV1 = 220,0 ÷ 1,100 = Rp200,0 juta
- Tahun 2: (1,10)² = 1,210  → PV2 = 242,0 ÷ 1,210 = Rp200,0 juta
- Tahun 3: (1,10)³ = 1,331  → PV3 = 266,2 ÷ 1,331 = Rp200,0 juta

Total PV Arus Kas Masuk = 200,0 + 200,0 + 200,0 = Rp600,0 juta
NPV = Rp600,0 juta - Rp500,0 juta = +Rp100,0 juta
```
- **Keputusan:** Karena `NPV > 0` (`+Rp100,0 juta`), proyek **layak secara finansial**.
- **Waspadai Pengecoh CAT:**
  - `Rp228,2 juta` = menjumlahkan nominal tanpa diskonto (`220 + 242 + 266,2 - 500`).
  - `Rp162,0 juta` = salah membagi seluruh `728,2` dengan `1,10` pangkat satu.
  - `Rp600,0 juta` = lupa mengurangi investasi awal `I_0 = 500 juta`.

---

#### 2. Total Cost of Ownership (TCO) 4 Tahun: On-Premise vs Cloud IaaS

**Kasus:** Perbandingan biaya 4 tahun (abaikan nilai waktu uang):
- **On-Premise:** Beli server & lisensi `Rp480 jt`; instalasi & migrasi `Rp40 jt`; listrik, pendingin & pemeliharaan `Rp60 jt/tahun` (Tahun 1–4); biaya dekomisioning akhir Tahun 4 `Rp20 jt`.
- **Cloud IaaS:** Setup & migrasi awal `Rp50 jt`; langganan cloud `Rp150 jt/tahun` (Tahun 1–4); pelatihan tim sekali di Tahun 1 `Rp30 jt`.

```text
TCO On-Premise (4 tahun):
  CapEx Awal     = 480 jt
  Setup/Migrasi  =  40 jt
  OpEx (4 × 60)  = 240 jt
  Dekomisioning  =  20 jt
  ----------------------- +
  Total TCO      = Rp780 juta

TCO Cloud IaaS (4 tahun):
  Setup/Migrasi  =  50 jt
  Langganan (4×150)= 600 jt
  Pelatihan      =  30 jt
  ----------------------- +
  Total TCO      = Rp680 juta

Selisih TCO = 780 - 680 = Rp100 juta → Cloud IaaS lebih hemat Rp100 juta
```
- **Waspadai Pengecoh CAT:** Jangan mengabaikan biaya instalasi (`40 jt`), pelatihan (`30 jt`), dan dekomisioning (`20 jt`) yang menghasilkan angka palsu `720 vs 600`.

---

#### 3. Discounted Payback Period (vs Simple Payback Period)

**Kasus:** Investasi awal `I_0 = Rp300 juta`, `r = 10%`. Arus kas bersih: Thn 1 = `Rp132 juta`, Thn 2 = `Rp145,2 juta`, Thn 3 = `Rp159,72 juta`, Thn 4 = `Rp146,41 juta`.

| Tahun (`t`) | Arus Kas Nominal (`CF_t`) | Faktor `(1,10)^t` | Present Value (`PV_t`) | Kumulatif `PV` | Sisa Investasi Belum Lunas |
| :---: | :---: | :---: | :---: | :---: | :---: |
| 0 | `-300,00` | `1,000` | `-300,00` | `-300,00` | `Rp300,0 juta` |
| 1 | `132,00` | `1,100` | `Rp120,0 juta` | `Rp120,0 juta` | `300 - 120 = Rp180,0 juta` |
| 2 | `145,20` | `1,210` | `Rp120,0 juta` | `Rp240,0 juta` | `300 - 240 = Rp60,0 juta` |
| 3 | `159,72` | `1,331` | `Rp120,0 juta` | `Rp360,0 juta` | *(Lunas di tengah Tahun 3)* |

```text
Discounted Payback Period = 2 + (Sisa Tahun 2 ÷ PV Tahun 3)
                          = 2 + (60,0 ÷ 120,0) = 2 + 0,50 = 2,50 tahun (2 thn 6 bln)
```
- **Waspadai Pengecoh CAT:** `2,14 tahun` adalah hasil *Simple Payback Period* tanpa diskonto (`132 + 145,2 = 277,2`; sisa `22,8 ÷ 159,72 ≈ 0,14`). *Discounted Payback* selalu lebih lama daripada *Simple Payback*.

---

#### 4. Critical Path Method (CPM): ES, EF, LS, LF, Total Float & Free Float

**Kasus:** Jaringan aktivitas proyek integrasi SPBE (dalam minggu):
- `A` (durasi `4`, pendahulu `-`); `B` (`6`, dari `A`); `C` (`3`, dari `A`); `D` (`5`, dari `B`); `E` (`4`, dari `C`); `F` (`2`, dari `D` & `E`).

**Langkah 1 — Hitung Jalur:**
- Jalur 1 (`A-B-D-F`): `4 + 6 + 5 + 2 = 17 minggu` → **Jalur Kritis (terpanjang)**
- Jalur 2 (`A-C-E-F`): `4 + 3 + 4 + 2 = 13 minggu`

**Langkah 2 — Tabel Forward Pass (`ES, EF`) & Backward Pass (`LS, LF`):**

| Aktivitas | Durasi | Pendahulu | `ES` | `EF` (`ES+D`) | `LS` (`LF-D`) | `LF` | **Total Float** (`LS-ES`) | **Free Float** (`min(ES penerus)-EF`) | Kritis? |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **A** | 4 | — | 0 | 4 | 0 | 4 | `0` | `min(4,4) - 4 = 0` | **Ya** |
| **B** | 6 | A | 4 | 10 | 4 | 10 | `0` | `10 - 10 = 0` | **Ya** |
| **C** | 3 | A | 4 | 7 | 8 | 11 | **`4`** | **`ES(E) - EF(C) = 7 - 7 = 0`** | Tidak |
| **D** | 5 | B | 10 | 15 | 10 | 15 | `0` | `15 - 15 = 0` | **Ya** |
| **E** | 4 | C | 7 | 11 | 11 | 15 | **`4`** | `ES(F) - EF(E) = 15 - 11 = 4` | Tidak |
| **F** | 2 | D, E | `max(15,11)=15` | 17 | 15 | 17 | `0` | `0` | **Ya** |

- **Pelajaran Krusial:** Aktivitas **C** bukan jalur kritis sehingga punya **Total Float = 4 minggu** (boleh mundur 4 minggu tanpa menunda akhir proyek minggu ke-17), tetapi **Free Float C = 0 minggu** karena mundurnya C langsung menggeser `ES` aktivitas penerusnya (`E`) dari minggu 7! Angka `Total Float = 4` dan `Free Float = 4` adalah milik **E**, bukan **C**.

---

#### 5. PERT Three-Point Estimation & Simpangan Baku Gabungan

**Kasus:** Dua aktivitas berurutan di jalur kritis:
- Aktivitas 1: `O = 6`, `M = 9`, `P = 24` hari
- Aktivitas 2: `O = 2`, `M = 5`, `P = 26` hari

```text
Aktivitas 1:
  Te1     = (6 + 4×9 + 24) ÷ 6 = 66 ÷ 6 = 11 hari
  σ1      = (24 - 6) ÷ 6       = 18 ÷ 6 = 3 hari
  Varians1 = σ1² = 3² = 9

Aktivitas 2:
  Te2     = (2 + 4×5 + 26) ÷ 6 = 48 ÷ 6 = 8 hari
  σ2      = (26 - 2) ÷ 6       = 24 ÷ 6 = 4 hari
  Varians2 = σ2² = 4² = 16

Gabungan Jalur Kritis Sekuensial:
  Te_total      = 11 + 8 = 19 hari
  Varians_total = 9 + 16 = 25
  σ_total       = √25    = 5 hari
```
- **Waspadai Pengecoh CAT:** Jangan menjumlahkan langsung `σ1 + σ2 = 3 + 4 = 7 hari` (salah!) dan jangan berhenti pada `25` (itu masih varians, belum diakarkan!).

---

#### 6. Earned Value Management (EVM)

**Kasus:** Proyek Data Warehouse SPBE memiliki `BAC = Rp1,2 miliar` (`Rp1.200 juta`), durasi 12 bulan. Akhir bulan ke-4: `PV = Rp400 juta`, `EV = Rp320 juta`, `AC = Rp400 juta`.

```text
SPI = EV ÷ PV = 320 ÷ 400 = 0,80  → (< 1,0) Proyek TERLAMBAT dari jadwal
CPI = EV ÷ AC = 320 ÷ 400 = 0,80  → (< 1,0) Biaya BOROS / melebihi anggaran output

SV  = EV - PV = 320 - 400 = -Rp80 juta  (defisit progres jadwal)
CV  = EV - AC = 320 - 400 = -Rp80 juta  (pembengkakan biaya berjalan)

EAC (asumsi efisiensi berlanjut) = BAC ÷ CPI = 1.200 ÷ 0,80 = Rp1.500 juta = Rp1,5 miliar
ETC (sisa biaya dibutuhkan)      = EAC - AC  = 1.500 - 400  = Rp1.100 juta
```
- **Waspadai Pengecoh CAT:** Menyamakan `AC = PV = Rp400 juta` sebagai "tepat jadwal/anggaran" adalah jebakan klasik karena `EV` baru `Rp320 juta`. Jangan pula membalik `CPI` menjadi `AC ÷ EV = 1,25`.

---

#### 7. Capital Rationing (`PI` vs Optimasi `NPV`) & Weighted Scoring Model (`SBB`)

**7a. Capital Rationing (Pagu Ketat `Rp700 juta`, Proyek *Indivisible*):**
- `Proyek W`: Biaya `500 jt`, NPV `+160 jt` (`PI = 1,32`)
- `Proyek X`: Biaya `400 jt`, NPV `+140 jt` (`PI = 1,35` — tertinggi!)
- `Proyek Y`: Biaya `350 jt`, NPV `+105 jt` (`PI = 1,30`)
- `Proyek Z`: Biaya `200 jt`, NPV `+62 jt` (`PI = 1,31`)

| Kombinasi Proyek | Total Biaya (Pagu `≤ 700 jt`) | Sisa Pagu Menganggur | Total NPV | Status Keputusan |
| :--- | :---: | :---: | :---: | :--- |
| `X + Y` | `750 jt` | Melebihi pagu! | — | Tidak layak (*Infeasible*) |
| `X + Z` *(jebakan greedy PI)* | `600 jt` | `100 jt` | `140 + 62 = Rp202 jt` | Sub-optimal |
| `Y + Z` | `550 jt` | `150 jt` | `105 + 62 = Rp167 jt` | Sub-optimal |
| **`W + Z`** | **`700 jt`** | **`0 jt`** | **`160 + 62 = Rp222 jt`** | **OPTIMAL (Total NPV Maksimum)** |

**7b. Weighted Scoring Model Evaluasi Kandidat SBB (Fase E TOGAF):**
Bobot: Keamanan & Kedaulatan `40%`, Biaya `25%`, Interoperabilitas API `20%`, Kecepatan `15%`.
- **Alpha (Custom):** `(0,40×9) + (0,25×6) + (0,20×9) + (0,15×4) = 3,60 + 1,50 + 1,80 + 0,60 = 7,50` *(Terpilih!)*
- **Beta (COTS):** `(0,40×7) + (0,25×5) + (0,20×7) + (0,15×8) = 2,80 + 1,25 + 1,40 + 1,20 = 6,65`
- **Gamma (SaaS):** `(0,40×5) + (0,25×9) + (0,20×9) + (0,15×9) = 2,00 + 2,25 + 1,80 + 1,35 = 7,40`
*(Bandingkan jebakan rata-rata polos: Gamma `8,00` > Alpha `7,00`, padahal bobot keamanan 40% memenangkan Alpha `7,50`!)*

---

#### 8. Indeks SPBE Berbobot (PermenPANRB 59/2020) & Skor IT BSC

**8a. Indeks SPBE Instansi:**
Diketahui skor domain: `D1 Kebijakan = 4,00`; `D2 Tata Kelola = 3,60`; `D3 Manajemen = 2,00`; `D4 Layanan = 4,00`.
```text
D1 Kebijakan (13,0%)  : 0,130 × 4,00 = 0,520
D2 Tata Kelola (25,0%): 0,250 × 3,60 = 0,900
D3 Manajemen (16,5%)  : 0,165 × 2,00 = 0,330
D4 Layanan (45,5%)    : 0,455 × 4,00 = 1,820
--------------------------------------------- +
Indeks SPBE Gabungan                 = 3,570 (3,57)
```
- **Predikat:** Karena `3,57` berada pada rentang `3,50 – < 4,20`, predikatnya adalah **Sangat Baik** (waspadai jebakan rata-rata polos `(4+3,6+2+4)/4 = 3,40`!).

**8b. Skor IT BSC Tertimbang & Titik Rapuh:**
Bobot `Corporate Contribution 35%`, `User Orientation 25%`, `Operational Excellence 25%`, `Future Orientation 15%` dengan skor capaian kuartal berturut-turut `80, 60, 88, 40`:
- Total = `(0,35×80) + (0,25×60) + (0,25×88) + (0,15×40) = 28,0 + 15,0 + 22,0 + 6,0 = 71,0`.
- Titik rapuh kapabilitas jangka panjang adalah **Future Orientation (`40`)**, meski kontribusinya di skor kuartal berjalan tertutupi bobot kecil `15%`.

---

### Bagian B — 6 Pola Kasus Lintas Domain (Panduan Jawab Soal HOTS)

1. **Pola 1 — Memilah Kewenangan Jenjang PermenPANRB 32/2020 (Ahli Pertama vs Lainnya):**
   - *Ciri Soal:* Disajikan daftar 4–5 kegiatan proyek TI atau kolaborasi tim Penyelia + Ahli Pertama di BPS Provinsi.
   - *Kunci Jawab:* Kunci posisi **Ahli Pertama** pada perancangan awal konseptual/katalog (**katalog layanan TI, taksonomi & arsitektur data, layanan akses data, kajian awal risiko/audit**); pisahkan tegas dari **Penyelia** (kapasitas infrastruktur, pusat data, implementasi *data warehouse*, pengujian SI, **KAK SI**), **Ahli Muda** (pengukuran performa TI & pembiayaan TI), **Ahli Madya** (reviu TI eksisting & tren TI terkini), dan **Ahli Utama** (kelayakan strategi implementasi EA).

2. **Pola 2 — Pelanggaran Standar & Kontrak Proyek di Tengah Sprint (TOGAF Fase G + COBIT BAI06/BAI11):**
   - *Ciri Soal:* Manajer Proyek atau tim pengembang mengganti standar keamanan/basis data (mis. OAuth 2.0 → API Key statis atau PostgreSQL → NoSQL komersial) demi kejar tenggat tanpa izin.
   - *Kunci Jawab:* Instrumen yang dilanggar adalah **Architecture Contract** (TOGAF Fase G) + standar **SIB** + pengendalian **COBIT BAI06/BAI11**. Hentikan perubahan liar, lakukan **Architecture Compliance Assessment**, lalu proses **Change Request** atau terbitkan **Architecture Dispensation** resmi (wajib berbatas waktu, ada analisis risiko/mitigasi, dan komitmen migrasi balik ke SIB). Tolak opsi yang menyuruh memutakhirkan SIB secara sepihak di Fase H.

3. **Pola 3 — Pemetaan Harmonisasi Lintas Kerangka Sektor Publik (TOGAF + SPBE 132/2022 + SDI 39/2019 + Zachman):**
   - *Ciri Soal:* Studi kasus integrasi aplikasi layanan statistik (seperti **Romantik** & **SIRUSA**) dan pertukaran data antar-instansi melalui **SPLP**.
   - *Kunci Jawab:* Alur permohonan layanan = TOGAF Fase B ↔ Domain Proses Bisnis (`How`); metadata SIRUSA, standar data & *data lineage* = TOGAF Fase C Data ↔ Domain Data (`What`) + **Satu Data Indonesia (Perpres 39/2019)** + **COBIT APO14**; layanan API pertukaran = TOGAF Fase C App ↔ Domain Aplikasi + **SPLP**; enkripsi/otorisasi API = Domain Keamanan + **Audit TIK (Perpres 95/2018)**; infrastruktur = TOGAF Fase D ↔ Domain Infrastruktur (`Where`) + **PDN/Jaringan Intra**.

4. **Pola 4 — Paket Reformasi Indeks SPBE Rendah & Aplikasi Silo (Perpres 95/2018 + 132/2022 + PermenPANRB 59/2020 + COBIT):**
   - *Ciri Soal:* Instansi mendapat indeks Cukup (`2,45`), tiap deputi bikin puluhan aplikasi sendiri tanpa *clearance*, tidak ada Audit TIK, layanan masih unggah PDF.
   - *Kunci Jawab:* Wajib ada **4 tuas serentak**: (a) tetapkan Arsitektur & Peta Rencana SPBE 5 tahun sebagai **syarat wajib *clearance* RKA-KL** (KemenPANRB–Kominfo–Bappenas–Kemenkeu); (b) konsolidasi/hentikan aplikasi duplikatif lewat **COBIT APO05 & APO03** + pakai Aplikasi Umum; (c) jalankan **3 aspek Audit TIK** (Infrastruktur, Aplikasi, Keamanan) berkala (`MEA03/MEA04`); dan (d) naikkan bobot terbesar **Domain Layanan (`45,5%`)** dari **Level 2 Interaksi** menjadi **Level 3 Transaksi** & **Level 4 Kolaborasi** via SPLP.

5. **Pola 5 — Tata Kelola Pasca-Produksi & Klasifikasi Perubahan/Evaluasi (TOGAF G–H + COBIT + ITIL 4 + PermenPANRB 59/2020):**
   - *Ciri Soal:* Menggabungkan pemantauan arsitektur pasca-*go-live*, penanganan gangguan harian, dan evaluasi nilai bisnis; atau mengoreksi salah isi skala kematangan SPBE.
   - *Kunci Jawab:* Kepatuhan & evolusi arsitektur = **TOGAF Fase G–H** (*Simplification / Incremental / Re-architecting*) + **COBIT APO03/BAI06**; gangguan cepat & akar insiden = **ITIL 4 Incident/Problem** + **COBIT DSS02/DSS03**; evaluasi nilai = **COBIT EDM02/MEA01**. Pada koreksi evaluasi SPBE, pastikan Domain 1–3 memakai skala **Proses** (*Rintisan–Terkelola–Terdefinisi–Terpadu & Terukur–Optimum*) dan Domain 4 memakai skala **Layanan** (*Informasi–Interaksi–Transaksi–Kolaborasi–Optimum*).

6. **Pola 6 — Diagnosis Penyelarasan Strategis & Kegagalan Adopsi Pasca-Rilis (`SAM`, `IT BSC`, `DF7`, `BAI05 vs BAI07`):**
   - *Ciri Soal:* Visi digital & strategi cloud sudah ada tetapi unit kerja/SDM tertinggal; atau aplikasi sukses secara kode tetapi pengguna menolak memakai dan sempat gagal saat *cutover*.
   - *Kunci Jawab:* Kesenjangan strategi eksternal vs struktur/SDM internal = **lemahnya Strategic Fit** pada SAM; penolakan budaya/pengguna = kegagalan **BAI05 (Organizational Change / ADKAR)**; gagal rilis akibat absen uji penerimaan operasional & *backout plan* = kegagalan **BAI07 (Change Acceptance & Transitioning)**; bila ditanya prioritas objektif *outsourced Agile* berisiko siber & regulasi ketat = prioritaskan **APO09, APO10, BAI03, BAI06/07, APO12/13, DSS05, MEA03**.
MD,
            'key_points' => [
                'NPV wajib mendiskontokan tiap arus kas tahunan dengan pangkat bertingkat (1+r)^t sebelum dikurangi investasi awal I_0; layak bila NPV > 0',
                'TCO menjumlahkan seluruh biaya siklus hidup: Akuisisi/CapEx + Setup/Migrasi + Pelatihan + (OpEx tahunan x tahun) + Dekomisioning',
                'Discounted Payback = Tahun sebelum lunas + (Sisa investasi ÷ PV arus kas tahun berikutnya), selalu lebih lama dari Simple Payback',
                'CPM: Jalur kritis = jalur terpanjang (Total Float = 0); Free Float = min(ES penerus) - EF dan selalu <= Total Float',
                'PERT: Te = (O + 4M + P) ÷ 6; σ = (P - O) ÷ 6; σ gabungan jalur kritis = √(Σ σ_i²) — JANGAN jumlahkan σ langsung',
                'EVM: EV selalu pembilang (SPI = EV ÷ PV, CPI = EV ÷ AC); < 1 berarti terlambat/boros; EAC = BAC ÷ CPI; jangan bandingkan AC langsung ke PV tanpa EV',
                'Capital Rationing proyek indivisible: uji kombinasi feasible <= pagu anggaran dengan Total NPV maksimum, jangan berhenti di ranking PI tertinggi',
                'Weighted Scoring Model & Indeks SPBE (0,13×D1 + 0,25×D2 + 0,165×D3 + 0,455×D4): jangan tertipu rata-rata aritmetika tanpa bobot',
                'Batas jenjang PermenPANRB 32/2020: Ahli Pertama (katalog layanan, taksonomi/arsitektur data) != Penyelia (pusat data, kapasitas infra, KAK SI) != Muda/Madya/Utama',
                'Integrasi lintas standar: Masalah data/lineage (SDI 39/2019 + APO14), API/aplikasi silo (Clearance + APO05 + Audit TIK), pasca-rilis (TOGAF G-H + BAI06 + DSS02/03 + EDM02)',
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
];
