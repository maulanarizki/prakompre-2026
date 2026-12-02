# Dokumen Proses Bisnis (PROBIS) — PrakomPrep 2027

Dokumen ini mendefinisikan alur proses bisnis operasional dalam sistem **PrakomPrep 2027** untuk mendukung siklus persiapan lengkap kandidat **Pranata Komputer Ahli Pertama — BPS Kantor Regional / Provinsi Jawa Timur (18 Formasi)** dengan skema **SKB 100% Full CAT BKN** (tanpa wawancara, psikotes, maupun tes praktik).

---

## 1. Peta Proses Bisnis End-to-End

```mermaid
flowchart LR
    A["PB-01: Autentikasi Privat & Validasi Administrasi SSCASN BPS"] --> B["PB-02: Penguasaan 6 Pokok Materi SKB CAT (Split-View & Catatan)"]
    C["PB-03: Kurasi Link Modul Valid & Sinkronisasi PDF Lokal"] --> B
    B --> D["PB-04: Simulasi CAT 3 Sesi (100 Soal/90m) & Diagnostik Kelemahan"]
    D -->|Akurasi < 80% Zona Merah/Kuning| B
    D -->|Latih Ulang Soal Salah| D
    D -->|Akurasi >= 80% Zona Hijau| E["PB-05: Active Recall Flashcard, Jurnal Belajar & Bekal JF Prakom 2027"]
    B --> E
```

---

## 2. Rincian Sub-Proses Bisnis

### PB-01: Autentikasi Privat, Validasi SKD 2024 & Administrasi SSCASN BPS
- **Aktor:** Kandidat (Pemilik Akun Privat)
- **Pemicu:** Membuka aplikasi atau memperbarui data profil/pendaftaran SSCASN.
- **Alur Kerja:**
  1. Sistem memblokir akses tamu pada seluruh rute studi (`redirect('/login')`) dan menonaktifkan registrasi publik (`ALLOW_PUBLIC_REGISTRATION=false`).
  2. Kandidat memverifikasi data SKD TA 2024 (`TWK 105`, `TIU 135`, `TKP 193`, Total `433`) terhadap ambang batas Umum (`65/80/166`), kesamaan NIK, dan kesamaan jenjang pendidikan (`S-1/D-IV`).
  3. Sistem menghitung otomatis skala 100 SKD (`433/550 × 100 = 78,73`) dan memproyeksikan Nilai Akhir BPS secara penuh untuk skema **Full CAT** (`40% SKD + 60% SKB CAT BKN`).
  4. Kandidat melacak kesiapan **2 Dokumen Wajib SSCASN BPS** (Scan Transkrip Nilai Asli + Bukti Akreditasi PT/Prodi dalam 1 PDF berwarna; Surat Lamaran & Surat Pernyataan gabungan kepada Kepala BPS c.q. Ketua Pansel ASN BPS di Jakarta + TTD + Meterai Rp10.000) dan syarat umum BPS (IPK ≥ 2,75, usia 18–35).
- **Output:** Status kelayakan penggunaan nilai SKD 2024, proyeksi skor akhir Full CAT, dan checklist administrasi tersimpan di DB.

---

### PB-02: Pembelajaran Terstruktur 6 Pokok Materi SKB CAT
- **Aktor:** Kandidat
- **Alur Kerja:**
  1. Kandidat memilih salah satu dari **6 Pokok Materi SKB CAT Pranata Komputer Ahli Pertama** di menu *Peta Materi SKB*:
     `IT Enterprise` → `Manajemen Layanan TI` → `Pengelolaan Data` → `Manajemen Risiko TI` → `Infrastruktur TI` → `Sistem Informasi dan Multimedia`.
  2. Membaca *Rangkuman Eksekutif* dan *Poin Kunci Hafalan SKB* per sub-topik.
  3. Membuka **Mode Split-View**:
     - **Panel Kiri:** Membaca PDF melalui PDF.js (dengan penyimpanan halaman terakhir otomatis via `PATCH /resources/{id}/page`) atau membuka tautan modul eksternal terverifikasi.
     - **Panel Kanan:** Menyunting rangkuman, menulis catatan pribadi Markdown bertanda halaman (`page_ref`), dan menyematkan (*pin*) catatan krusial.
  4. Memperbarui status penguasaan (`not_started` → `in_progress` → `understood` → `exam_ready`) dan skor keyakinan (`1–5`).
- **Output:** Persentase penguasaan per topik terhitung real-time menuju grafik Radar 6 sumbu dan KPI Dashboard.

---

### PB-03: Kurasi Link Modul Valid, Upload & Sinkronisasi Lokal
- **Aktor:** Kandidat & Sistem (`ModuleScannerService`)
- **Alur Kerja:**
  1. Pada fase seeding, sistem menanamkan tautan modul valid (HTTP 200 OK) dari JDIH BPK, JDIH BPS, Pusdiklat BPS, Pustaka UT, LMS SPADA Kemdiktisaintek, Repository Universitas (`.ac.id`), FitSM, OWASP, PostgreSQL, MDN, QGIS, dan Open Group ke masing-masing topik.
  2. PDF resmi `5457_Materi-Pokok-SKB-dengan-CAT-Pengadaan-CPNS-TA-2024.pdf` disinkronkan ke penyimpanan privat (`storage/app/private/modules/regulasi/`).
  3. Kandidat dapat menambahkan tautan tambahan, mengunggah PDF modul Pusdiklat BPS/eksternal baru (maks. 64 MB), atau menekan tombol **Sinkronkan Modul Lokal** (`php artisan prakom:import-modules`) untuk memindai folder `Modul Pranata Komputer Ahli Pertama`.
- **Output:** Seluruh sumber belajar terindeks, aman di penyimpanan privat, dan siap dicari melalui pencarian global (`Ctrl+K`).

---

### PB-04: Siklus Simulasi CAT BKN & Diagnostik Kelemahan Otomatis
- **Aktor:** Kandidat & `DiagnosticService`
- **Alur Kerja:**
  1. Kandidat memilih salah satu mode latihan di `/practice`:
     - **3 Paket Simulasi SKB Full:** Masing-masing **100 soal unik** dengan timer **90 menit** (proporsional across 6 Pokok Materi: 16–18 soal/topik).
     - **Latihan Fokus per Pokok Materi:** Drill spesifik untuk satu domain.
     - **Latih Ulang Soal Salah (`retry_wrong=1`):** Mengambil seluruh soal yang pernah salah dari riwayat attempt.
  2. Selama ujian, jawaban dan status *ragu-ragu* tersimpan otomatis di `localStorage` dan navigasi nomor tersedia lewat *Peta Soal*.
  3. Setelah dikumpulkan (`POST /practice/quiz`), sistem menghitung skor CAT, menampilkan kontribusi terhadap bobot akhir **60%**, dan menyimpan `breakdown_json`, `weak_topics_json`, serta `wrong_question_ids_json`.
  4. `DiagnosticService` mengelompokkan akurasi tiap domain ke:
     - **Zona Merah (< 65%):** Lemah — Prioritas Review.
     - **Zona Kuning (65–79%):** Cukup — Perlu Penguatan.
     - **Zona Hijau (≥ 80%):** Kuat — Siap Ujian.
  5. Halaman hasil & dashboard langsung menyajikan tombol **Review PDF / Baca Materi** ke sub-topik terkait topik lemah.
- **Output:** Peta kekuatan/kelemahan objektif berbasis riwayat skor CAT dan umpan balik terarah ke modul terkait.

---

### PB-05: Active Recall Flashcard, Jurnal Belajar & Bekal JF Prakom 2027
- **Aktor:** Kandidat
- **Alur Kerja:**
  1. Kandidat berlatih hafalan definisi, regulasi, dan rumus jaringan/normalisasi menggunakan **Flashcard** (menandai `Perlu Diulang` atau `Sudah Hafal`) untuk memperkuat akurasi soal CAT konseptual.
  2. Kandidat mencatat sesi belajar harian di **Jurnal Belajar** (topik, durasi menit, keyakinan, refleksi) untuk memantau konsistensi mingguan (7 hari terakhir) di Dashboard.
  3. Kandidat mengakses arsip regulasi JF Pranata Komputer (`PermenPANRB 32/2020`, `PermenPANRB 1/2023`, `Perban BPS 7/2023`, `Kepka BPS 846/2023`, SIRUSA & Romantik BPS) sebagai pengayaan soal tata kelola/regulasi dan bekal bertugas pasca-pemberkasan NIP 2027.
- **Output:** Kesiapan 100% menghadapi ujian **SKB CAT BKN** hingga orientasi Jabatan Fungsional Pranata Komputer BPS 2027.
