# PrakomPrep 2027 — CPNS Pranata Komputer Ahli Pertama BPS Study Cockpit

Aplikasi workspace belajar pribadi berbasis Laravel 13 untuk persiapan seleksi **CPNS Pranata Komputer Ahli Pertama** pada **Badan Pusat Statistik (BPS) Kantor Regional / Provinsi Jawa Timur (18 Formasi)** dengan skema seleksi **SKB 100% Full CAT BKN** (tanpa wawancara, psikotes, ataupun tes praktik).

## Dokumen Perencanaan

- [Product Requirements Document (PRD)](docs/PRD.md)
- [Proses Bisnis (Probis)](docs/PROBIS.md)
- [Milestone Pelaksanaan](docs/MILESTONE.md)

## Cakupan Kurikulum Resmi

Mengacu pada Surat MenPANRB No. `B/5457/M.SM.01.00/2024` (Jabatan No. 404 — Pranata Komputer Ahli Pertama):

1. **IT Enterprise** (`PRAKOM-01`)
2. **Manajemen Layanan TI** (`PRAKOM-02`)
3. **Pengelolaan Data** (`PRAKOM-03`)
4. **Manajemen Risiko TI** (`PRAKOM-04`)
5. **Infrastruktur TI** (`PRAKOM-05`)
6. **Sistem Informasi dan Multimedia** (`PRAKOM-06`)
7. **Bekal JF Pranata Komputer BPS 2027** (`PRAKOM-2027`)

## Fitur Utama

- **Dashboard & Pelacakan 6 Pokok Materi:** Monitoring progres sub-topik, status belajar, radar kesiapan 6 domain, dan prioritas evaluasi.
- **Validator SKD 2024 & Kalkulator Full CAT BPS:** Verifikasi sertifikat SKD 2024 dan simulasi nilai akhir resmi BPS (**40% SKD + 60% SKB CAT BKN**).
- **Perpustakaan Modul & Split-Screen Reader:** Koleksi tautan modul terkurasi, unggah PDF lokal, pembaca PDF berbasis PDF.js, bookmark halaman, serta catatan belajar side-by-side.
- **Bank Soal CAT 3×100 & Latihan Adaptif:** 3 paket tryout lengkap (`session_1`, `session_2`, `session_3`) masing-masing 100 soal unik (total 300 soal), diagnostik kelemahan per domain, mode ulangi soal salah, dan flashcards active recall.
- **Jurnal Belajar & Pencarian Terpusat:** Pencatatan progres harian, arsip regulasi JF Prakom 2027, dan pencarian lintas topik, sumber belajar, serta soal.

## Menjalankan Aplikasi Secara Lokal

- **Akun Default (Seeder):** `prakom@bps.local` / password: `prakom2027`

```sh
composer install
npm install
php artisan migrate:fresh --seed --no-interaction
php artisan prakom:import-modules --no-interaction
npm run build
php artisan test
```
