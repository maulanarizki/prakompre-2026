# Product Requirements Document (PRD) — PrakomPrep 2027

**Aplikasi:** PrakomPrep 2027 — CPNS Pranata Komputer Ahli Pertama BPS Jawa Timur Study Cockpit  
**Versi:** 2.1 (Full SKB CAT BKN — 100% Terintegrasi Tanpa SKB Non-CAT)  
**Target Instansi & Formasi:** Badan Pusat Statistik (BPS) — Kantor Regional / Provinsi Jawa Timur (Kuota: **18 Formasi**)  
**Dasar Kisi-Kisi Resmi:** Surat Menteri PANRB Nomor `B/5457/M.SM.01.00/2024` (No. 404 — Pranata Komputer Ahli Pertama)

---

## 1. Latar Belakang & Tujuan Transformasi

Kandidat (**Maulana Rizki**) memutuskan mengalihkan target seleksi CPNS 2026–2027 dari jabatan *Auditor Ahli Pertama (BPKP)* ke jabatan **Pranata Komputer Ahli Pertama** pada **Badan Pusat Statistik (BPS) Kantor Regional / Provinsi Jawa Timur** dengan alokasi **18 formasi**.

Sesuai ketentuan resmi pengadaan CPNS di lingkungan **Badan Pusat Statistik (BPS)**, tahapan **Seleksi Kompetensi Bidang (SKB) dilaksanakan 100% menggunakan CAT BKN** — **tidak ada wawancara, psikotes, maupun tes praktik tambahan**. Dengan demikian, seluruh 100% porsi SKB ditentukan murni oleh skor CAT BKN atas 6 Pokok Materi Pranata Komputer Ahli Pertama.

Secara arsitektur dan konsep aplikasi, seluruh alur kerja *Study Cockpit* (Laravel 13 + Tailwind CSS v4 + Alpine.js + Chart.js + PDF.js) dipertahankan dan difokuskan penuh pada dominasi materi CAT BKN dan regulasi Jabatan Fungsional Pranata Komputer BPS.

---

## 2. Profil Kandidat & Aturan Seleksi BPS (Full CAT)

| Parameter | Nilai / Ketentuan |
| :--- | :--- |
| **Kandidat** | Maulana Rizki (`prakom@bps.local`) |
| **Jabatan Target** | Pranata Komputer Ahli Pertama (Kategori Keahlian — Gol. III/a) |
| **Instansi / Wilayah** | Badan Pusat Statistik (BPS) — Kantor Regional / Provinsi Jawa Timur |
| **Jumlah Formasi** | **18 Formasi** (Proyeksi kuota lolos pemeringkatan SKB 3× = **54 peserta**) |
| **Kualifikasi & Syarat Umum BPS** | D-IV / S-1 Rumpun Ilmu Komputer, Informatika, Sistem Informasi, Teknik Elektro/Komputer, Statistika/Sains Data; Usia 18–35 tahun; IPK minimal **2,75** (skala 4,00) |
| **Nilai SKD TA 2024 (Terverifikasi)** | TWK **105**, TIU **135**, TKP **193**, Total **433 / 550** (`78,73` skala 100), Sertifikat BKN No. `0C17B74204DEB0EEB9780E75891A7881` (Ujian 19 Oktober 2024) |
| **Status Passing Grade SKD Umum** | **Memenuhi** (PG Umum: TWK ≥ 65, TIU ≥ 80, TKP ≥ 166) |

### Formula Resmi Nilai Akhir CPNS BPS (Full CAT)
1. **Bobot Nasional SKD vs SKB:** **40% SKD + 60% SKB**.
2. **Komposisi SKB BPS (100% Full CAT BKN):**
   - **SKB CAT BKN:** `100% × 60%` = **60% Nilai Akhir**
   - **SKB Tambahan (Wawancara / Psikotes / Tes Praktik):** **Tidak Ada (0%)**
3. **Contoh Kalkulasi Kandidat:**
   - Kontribusi SKD 2024: `78,73 × 40%` = **31,49**.
   - Jika Target SKB CAT BKN = `85,00`: `85,00 × 60%` = **51,00**.
   - **Proyeksi Nilai Akhir Total:** `31,49 + 51,00` = **82,49 / 100**.

---

## 3. Struktur Kurikulum & Materi Pokok (TA 2024)

Sesuai Lampiran Surat MenPANRB `B/5457/M.SM.01.00/2024` nomor urut **404 (Pranata Komputer Ahli Pertama)**, kurikulum inti SKB CAT terdiri dari **6 Pokok Materi Utama** ditambah 1 klaster regulasi JF Pranata Komputer BPS:

| Kode | Kategori | Pokok Materi | Fokus Sub-Materi & Standar Acuan |
| :--- | :--- | :--- | :--- |
| `PRAKOM-01` | Inti SKB CAT | **1. IT Enterprise** | TOGAF ADM, Arsitektur SPBE Nasional (Perpres 95/2018 & Perpres 132/2022), Tata Kelola TI (COBIT 2019), Penyelarasan Bisnis–TI & Portofolio TI |
| `PRAKOM-02` | Inti SKB CAT | **2. Manajemen Layanan TI** | ITIL 4 (Service Value System, Service Value Chain), Katalog Layanan, SLA/OLA/UC, Incident vs Problem vs Change Management, ISO/IEC 20000 & FitSM |
| `PRAKOM-03` | Inti SKB CAT | **3. Pengelolaan Data** | ERD & Normalisasi (1NF–BCNF), RDBMS & Optimasi Kueri SQL, Data Warehouse & ETL/BI, DAMA-DMBOK, Backup/Recovery & Satu Data Indonesia (Perpres 39/2019) |
| `PRAKOM-04` | Inti SKB CAT | **4. Manajemen Risiko TI** | ISO 31000, ISO/IEC 27005, PermenPANRB 5/2020 (Manrisk SPBE), NIST SP 800-30, SMKI ISO/IEC 27001, Perban BSSN 4/2021 & 8/2020, UU PDP 27/2022, BCP/DRP |
| `PRAKOM-05` | Inti SKB CAT | **5. Infrastruktur TI** | Model OSI & TCP/IP, Subnetting CIDR/VLSM, Routing/Switching/VLAN, Keamanan Jaringan (Firewall/VPN/IDS), Data Center (Tier/UPS/Cooling), Virtualisasi, Container/Kubernetes & Cloud (NIST SP 800-145) |
| `PRAKOM-06` | Inti SKB CAT | **6. Sistem Informasi dan Multimedia** | SDLC (Waterfall, Agile/Scrum, DevOps), Pemodelan UML, Arsitektur Web/REST API, Software Testing/QA & OWASP Top 10, Sistem Multimedia (Teks, Citra, Audio, Video, Animasi, Kompresi) & SIG/GIS |
| `PRAKOM-2027` | Bekal Jafung | **7. Regulasi & Bekal JF Prakom BPS 2027** | PermenPANRB 32/2020, PermenPANRB 1/2023, Kepka BPS 846/2023 (Kamus Kompetensi Teknis Prakom), Perban BPS 7/2023 (Ujikom Prakom) & Ekosistem Statistik BPS (SIRUSA/Romantik) |

---

## 4. Kebutuhan Fungsional (Mempertahankan Konsep Sistem Eksisting)

1. **Private Auth Gate & Profil Kandidat:**
   - Autentikasi privat Laravel (`ALLOW_PUBLIC_REGISTRATION=false`), proteksi seluruh rute pembelajaran dan file lokal (`storage/app/private`).
   - Foto formal kandidat & sertifikat SKD 2024 terintegrasi di Dashboard, Sidebar, dan SSCASN Cockpit.
2. **Command Center Dashboard:**
   - Banner identitas + countdown H-X milestone kritis berikutnya.
   - 4 Kartu KPI (`SKD 2024 40%`, `Penguasaan 6 Pokok Materi SKB CAT (60%)`, `Sesi SKB Full CAT & Berkas SSCASN`, `Proyeksi Nilai Akhir Full CAT`).
   - Quick Resume sub-topik terakhir, Panel Prioritas Review (otomatis dari hasil diagnosa simulasi atau penguasaan terendah), Progress bar 6 Pokok Materi, Radar Chart 6 sumbu (*hexagon*), dan Tautan Resmi Seleksi BPS.
3. **Peta Materi & Split-View Study Mode:**
   - Filter fase (`Semua`, `Fokus SKB CAT (6 Pokok)`, `Bekal JF Prakom 2027`).
   - Detail topik: Rangkuman Inti (editable Markdown), Sub-topik + Poin Kunci Hafalan + Detail Materi, Daftar Sumber PDF/Link, Pratinjau Soal.
   - Split-View Study Mode: Viewer PDF.js (bookmark halaman otomatis) / Card Link Eksternal + Catatan Markdown pribadi dengan *pinning* & referensi halaman.
4. **Bank PDF, Link & Sinkronisasi Modul:**
   - Terisi kurasi tautan modul resmi & akademik terverifikasi (HTTP 200 OK) pada seluruh 6 domain + regulasi JF Prakom.
   - Dukungan upload PDF/Office baru, tambah link baru, tandai selesai dibaca, dan sinkronisasi folder lokal (`php artisan prakom:import-modules`) termasuk PDF MenPANRB `B/5457/2024`.
5. **SSCASN 2026 & Validator Nilai SKD 2024 BPS:**
   - Verifikasi ambang batas SKD 2024 (TWK/TIU/TKP), kesamaan NIK & jenjang pendidikan, kalkulator nilai akhir Full CAT (`40% SKD + 60% SKB CAT BKN`).
   - Checklist 2 dokumen wajib SSCASN BPS (Transkrip + Akreditasi; Surat Lamaran & Pernyataan gabungan kepada Kepala BPS c.q. Pansel ASN BPS + meterai Rp10.000) dan Linimasa Seleksi BPS 2026–2027 (tanpa tahapan SKB tambahan).
6. **Simulasi SKB CAT (300+ Soal), Diagnostik Kelemahan & Flashcard:**
   - 3 Paket Simulasi SKB Full (`session_1`, `session_2`, `session_3`), masing-masing **100 soal unik × 90 menit** dengan distribusi proporsional di 6 Pokok Materi.
   - Drill per Pokok Materi, Latih Ulang Soal yang Pernah Salah (`retry_wrong=1`), Peta Navigasi Soal & autosave `localStorage`, Pembahasan lengkap per soal.
   - Analisa kelemahan otomatis lintas simulasi (Zona Merah `< 65%`, Zona Kuning `65–79%`, Zona Hijau `≥ 80%`) lengkap dengan tautan langsung ke materi & PDF terkait, serta Ringkasan Target Skor & Riwayat Simulasi.
   - Mode Flashcard 2 arah (`Baru`, `Perlu Diulang`, `Sudah Hafal`) untuk penguatan hafalan 6 Pokok Materi CAT.
7. **Jurnal Belajar, Arsip Bekal 2027 & Pencarian Global:**
   - Pencatatan durasi & refleksi harian (`Ctrl+K` / `Cmd+K` pencarian lintas topik, sub-topik, catatan, link/PDF, dan bank soal).

---

## 5. Kebutuhan Non-Fungsional & Kualitas Teknis

- **Keamanan:** Proteksi middleware `auth`, validasi kepemilikan `user_id` pada checklist/milestone/catatan, sanitasi Markdown, file privat di disk `local`.
- **Responsivitas & UI/UX:** Mobile-first bottom navigation bar, mode gelap/terang (`dark` class Tailwind v4), tipografi *Instrument Sans*.
- **Standar Kode & Pengujian:** Mematuhi pedoman Laravel Boost (`pint --format agent`), PHPUnit feature test terstruktur (`PrakomAppTest.php`) yang memverifikasi kontrak autentikasi, validasi SKD & kalkulator Full CAT 40/60, split-view PDF, 3 sesi × 100 soal unik, dan diagnostic service.
