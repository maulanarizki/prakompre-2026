# Dokumen Milestone — PrakomPrep 2027

Dokumen ini memuat dua lapisan milestone:
1. **Milestone A — Transformasi Teknis Sistem** (dari *AuditorPrep* menjadi *PrakomPrep 2027 — Full CAT BKN*).
2. **Milestone B — Roadmap Persiapan & Seleksi CPNS BPS 2026–2027** (Target: **Pranata Komputer Ahli Pertama — BPS Kanreg/Provinsi Jawa Timur, 18 Formasi, SKB 100% Full CAT BKN**).

---

## Milestone A: Transformasi & Eksekusi Sistem Aplikasi

| Kode | Fase Eksekusi | Deliverables Utama | Kriteria Penerimaan (Acceptance Criteria) | Status |
| :--- | :--- | :--- | :--- | :--- |
| **M-SYS-01** | **Dokumen Perencanaan** | Penyusunan `docs/PRD.md`, `docs/PROBIS.md`, `docs/MILESTONE.md`, serta kurasi & verifikasi HTTP 200 OK seluruh link modul Pranata Komputer | Seluruh arsitektur kebutuhan, proses bisnis, formula **40% SKD + 60% SKB Full CAT BKN**, dan daftar link valid terdokumentasi lengkap | Selesai |
| **M-SYS-02** | **Konfigurasi, Model & Layanan Inti** | `config/prakom.php`, pembaruan skema `study_profiles`, `StudyProfile`, `Topic`, `Resource`, `DiagnosticService`, `ModuleScannerService`, `ImportPrakomModulesCommand`, & Controller terkait | Kalkulator proyeksi BPS Full CAT (`40% SKD + 60% SKB CAT`), penghapusan komponen Psikotes/Wawancara/Tes Praktik, zero referensi Auditor yang tertinggal | Selesai |
| **M-SYS-03** | **Kurikulum, Link Modul & Bank Soal 300+** | `PrakomProfileSeeder`, `CurriculumSeeder` (6 Pokok Materi SKB + Bekal Prakom 2027 + link modul valid), `QuestionSeeder`, `BankSoal300Seeder` (300 soal CAT unik di 3 sesi + 18 soal inti + 12 flashcard) | Total 300 soal CAT pada 3 paket simulasi (`100` soal per `session_1`, `session_2`, `session_3`), zero item wawancara/psikotes, seluruh link modul aktif dan valid | Selesai |
| **M-SYS-04** | **Pembaruan Antarmuka UI/UX & Asset Build** | Seluruh Blade views (`layouts/app`, `dashboard`, `topics/*`, `practice/*`, `resources/*`, `sscasn/*`, `journal/*`, `search/*`, `profile/*`, `README.md`) & `npm run build` | Seluruh label, navigasi, radar chart 6 sumbu, dan kalkulator menampilkan skema **SKB 100% CAT BKN (60%)** | Selesai |
| **M-SYS-05** | **Migrasi DB, Pint & Pengujian End-to-End** | `migrate:fresh --seed`, `prakom:import-modules`, `vendor/bin/pint --format agent`, & `PrakomAppTest.php` (`php artisan test`) | Seluruh test suite lulus 100%, format Pint bersih, aset Vite terkompilasi, aplikasi siap pakai di MySQL lokal | Selesai |

---

## Milestone B: Linimasa Persiapan & Seleksi CPNS BPS 2026–2027

> **Strategi Inti Kandidat (Pengguna Nilai SKD TA 2024 — Skor 433 + SKB 100% Full CAT):**  
> Karena skor SKD 2024 (`TWK 105 / TIU 135 / TKP 193 = 433`) sudah lolos passing grade Umum (`65/80/166`) dan seleksi SKB di BPS dilaksanakan **100% melalui CAT BKN tanpa wawancara, psikotes, ataupun tes praktik**, seluruh hasil akhir (`60%` bobot penentu) ditentukan murni oleh ketajaman menjawab soal CAT atas **6 Pokok Materi Pranata Komputer Ahli Pertama**.

| Tahap | Periode Jadwal (Proyeksi BKN/BPS) | Target Strategis & Aksi Konkret | Indikator Keberhasilan |
| :--- | :--- | :--- | :--- |
| **1. Pendaftaran & Validasi SSCASN** | 27 Nov – 21 Des 2026 | Verifikasi NIK & ijazah S-1/D-IV, pilih formasi **Pranata Komputer Ahli Pertama — BPS Jawa Timur (18 formasi)**, unggah 2 dokumen wajib BPS (Transkrip + Akreditasi; Lamaran & Pernyataan gabungan bermeterai Rp10.000), konfirmasi pakai Nilai SKD 2024 | Status SSCASN `submitted` sebelum batas akhir |
| **2. Seleksi Administrasi & Fondasi Domain 1–3** | 27 Nov 2026 – 16 Jan 2027 | Pengumuman administrasi & masa sanggah. Tuntaskan **IT Enterprise (`PRAKOM-01`)**, **Manajemen Layanan TI (`PRAKOM-02`)**, dan **Pengelolaan Data (`PRAKOM-03`)** | Penguasaan Domain 1–3 mencapai ≥ 75% (`understood` / `exam_ready`) |
| **3. Jendela Emas SKB (Domain 4–6 & Simulasi 1–2)** | 2 – 21 Feb 2027 | Saat peserta baru mengikuti SKD CAT, kandidat menuntaskan **Manajemen Risiko TI (`PRAKOM-04`)**, **Infrastruktur TI (`PRAKOM-05`)**, dan **SI & Multimedia (`PRAKOM-06`)** + kerjakan **Simulasi Full #1 & #2** | Skor Simulasi #1 & #2 ≥ 75/100; peta kelemahan per 6 domain teridentifikasi |
| **4. Pemeringkatan 3× Formasi & Drill Zona Merah** | 1 – 29 Mar 2027 | Konfirmasi masuk kuota 3× formasi (**54 peserta terbaik untuk 18 formasi**), pilih titik lokasi SKB Jawa Timur. Fokus *Latih Ulang Soal Salah*, hafalan Flashcard 12 konsep inti, dan **Simulasi Full #3** | Semua 6 Pokok Materi di `DiagnosticService` masuk Zona Hijau (≥ 80%) |
| **5. Pelaksanaan Ujian Final SKB CAT BKN (60% Total)** | 30 Mar – 6 Apr 2027 | Eksekusi **SKB 100% CAT BKN** (90 menit) pada 6 Pokok Materi Pranata Komputer Ahli Pertama sebagai penentu tunggal komponen SKB (bobot 60% nilai akhir) | Target skor SKB CAT ≥ 85 / 100 (proyeksi nilai akhir ≥ 82,49) |
| **6. Integrasi Nilai (40% SKD + 60% CAT) & Pemberkasan 2027** | 13 Apr 2027 dst. | Pemantauan integrasi nilai akhir BKN, pengumuman kelulusan 18 formasi BPS Jawa Timur, pemberkasan DRH/NIP, serta penguasaan bekal regulasi JF Prakom (`PermenPANRB 32/2020`, `Kepka BPS 846/2023`, `Perban BPS 7/2023`) | Lulus CPNS BPS Jawa Timur 2026 & siap bertugas sebagai JF Prakom Ahli Pertama |
