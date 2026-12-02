<?php

namespace Database\Seeders;

use App\Models\AdminChecklist;
use App\Models\ExamMilestone;
use App\Models\StudyProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PrakomProfileSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'prakom@bps.local'],
            [
                'name' => 'Maulana Rizki',
                'password' => Hash::make('prakom2027'),
                'email_verified_at' => now(),
            ]
        );

        $avatarAsset = database_path('seeders/assets/avatar.jpg');
        $certAsset = database_path('seeders/assets/skd-2024.jpg');

        $avatarPath = null;
        if (is_file($avatarAsset)) {
            $avatarPath = 'profile/avatar.jpg';
            Storage::disk('local')->put($avatarPath, file_get_contents($avatarAsset));
        }

        $certPath = null;
        if (is_file($certAsset)) {
            $certPath = 'certificates/skd-2024.jpg';
            Storage::disk('local')->put($certPath, file_get_contents($certAsset));
        }

        StudyProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'formation_title' => 'Pranata Komputer Ahli Pertama',
                'agency' => 'Badan Pusat Statistik (BPS) — Kantor Regional Jawa Timur',
                'education_major' => 'S-1 / D-IV Rumpun Ilmu Komputer, Informatika & Sistem Informasi',
                'avatar_path' => $avatarPath,
                'skd_2024_twk' => 105,
                'skd_2024_tiu' => 135,
                'skd_2024_tkp' => 193,
                'skd_2024_cert_no' => '0C17B74204DEB0EEB9780E75891A7881',
                'skd_2024_exam_date' => '2024-10-19',
                'use_skd_2024' => true,
                'nik_verified' => true,
                'education_level_verified' => true,
                'skd_certificate_path' => $certPath,
                'sscasn_status' => 'drafting',
                'target_skb_cat' => 85.00,
                'notes' => 'Target Formasi: Pranata Komputer Ahli Pertama BPS Kanreg/Provinsi Jawa Timur (18 Formasi). Sertifikat SKD TA 2024 (Ujian 19 Oktober 2024, Total 433: TWK 105, TIU 135, TKP 193) memenuhi passing grade Umum CPNS (65/80/166). Fokus 100% menguasai 6 Pokok Materi SKB CAT BKN (bobot 60% nilai akhir, tanpa wawancara/psikotes/tes praktik).',
            ]
        );

        $checklists = [
            [
                'code' => 'doc_transkrip_akreditasi',
                'category' => 'dokumen_wajib',
                'title' => 'Dokumen 1: Scan Transkrip Nilai Asli + Bukti Akreditasi PT/Prodi (PDF Berwarna)',
                'description' => 'Transkrip asli (bukan fotokopi legalisir) yang memuat IPK (min. 2,75 untuk BPS) serta bukti akreditasi PT dan/atau Prodi dari BAN-PT/PDDikti/LAM pada tanggal kelulusan. Scan berwarna dan terbaca jelas.',
                'external_url' => 'https://sscasn.bkn.go.id/',
                'is_required' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'doc_lamaran_pernyataan',
                'category' => 'dokumen_wajib',
                'title' => 'Dokumen 2: Surat Lamaran & Pernyataan SSCASN BPS + TTD + Meterai Rp10.000',
                'description' => 'Unduh format gabungan dari portal SSCASN, cek penulisan tujuan kepada Kepala Badan Pusat Statistik c.q. Ketua Panitia Seleksi Pengadaan ASN BPS di Jakarta, tandatangani (basah/elektronik) dan bubuhi meterai/e-meterai Rp10.000.',
                'external_url' => 'https://sscasn.bkn.go.id/',
                'is_required' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'skd24_sertificat',
                'category' => 'syarat_skd_2024',
                'title' => 'Validasi Sertifikat SKD TA 2024 (Total 433: TWK 105, TIU 135, TKP 193)',
                'description' => 'Sertifikat No. 0C17B74204DEB0EEB9780E75891A7881 (Ujian 19 Oktober 2024) memenuhi passing grade Kebutuhan Umum (65/80/166) untuk opsi penggunaan Nilai SKD 2024 di SSCASN.',
                'external_url' => 'https://sscasn.bkn.go.id/',
                'is_required' => true,
                'is_completed' => true,
                'completed_at' => now(),
                'sort_order' => 3,
            ],
            [
                'code' => 'skd24_nik_jenjang',
                'category' => 'syarat_skd_2024',
                'title' => 'Verifikasi Kesamaan NIK, Jenjang S-1/D-IV & Konfirmasi SKD 2024 di SSCASN',
                'description' => 'Pastikan NIK dan jenjang pendidikan sama persis dengan peserta SKD 2024 serta pilih opsi memakai Nilai SKD 2024 sebelum klik Akhiri Pendaftaran (Resume) di SSCASN.',
                'external_url' => 'https://sscasn.bkn.go.id/',
                'is_required' => true,
                'sort_order' => 4,
            ],
            [
                'code' => 'bps_syarat_formasi_jatim',
                'category' => 'syarat_skd_2024',
                'title' => 'Verifikasi Kualifikasi Prodi, Usia (18–35), IPK ≥ 2,75 & Penempatan BPS Jatim',
                'description' => 'Pastikan program studi linier pada formasi Pranata Komputer Ahli Pertama BPS Kanreg/Provinsi Jawa Timur (18 Formasi) dan kesediaan penempatan satuan kerja BPS.',
                'external_url' => 'https://jatim.bps.go.id/id',
                'is_required' => true,
                'sort_order' => 5,
            ],
            [
                'code' => 'pemberkasan_2027_prep',
                'category' => 'pemberkasan_2027',
                'title' => 'Persiapan Pemberkasan NIP & Onboarding JF Pranata Komputer BPS 2027',
                'description' => 'Checklist pasca-kelulusan: pengisian DRH SSCASN, SKCK, Surat Keterangan Sehat Jasmani/Rohani, Bebas NAPZA, serta persiapan Diklat Fungsional Pranata Komputer Pusdiklat BPS.',
                'external_url' => 'https://pusdiklat.bps.go.id/',
                'is_required' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($checklists as $item) {
            AdminChecklist::firstOrCreate(
                ['user_id' => $user->id, 'code' => $item['code']],
                $item
            );
        }

        $milestones = [
            [
                'phase_code' => 'pendaftaran_sscasn',
                'title' => 'Pendaftaran Seleksi Online SSCASN & Unggah Berkas BPS',
                'start_date' => '2026-11-27',
                'end_date' => '2026-12-21',
                'description' => 'Pilih formasi Pranata Komputer Ahli Pertama BPS Kanreg Jawa Timur (18 Formasi), unggah 2 dokumen wajib, dan konfirmasi penggunaan Nilai SKD 2024.',
                'status' => 'in_progress',
                'is_critical' => true,
                'sort_order' => 1,
            ],
            [
                'phase_code' => 'seleksi_administrasi',
                'title' => 'Seleksi Administrasi, Pengumuman & Masa Sanggah BPS',
                'start_date' => '2026-11-27',
                'end_date' => '2027-01-16',
                'description' => 'Verifikasi dokumen oleh Pansel BPS, pengumuman hasil administrasi, masa sanggah, dan finalisasi daftar peserta lolos administrasi.',
                'status' => 'pending',
                'is_critical' => false,
                'sort_order' => 2,
            ],
            [
                'phase_code' => 'periode_skd_2026',
                'title' => 'Pelaksanaan SKD CAT (Peserta Baru) — Jendela Emas Belajar 6 Materi Prakom',
                'start_date' => '2027-02-02',
                'end_date' => '2027-02-21',
                'description' => 'Dengan menggunakan Nilai SKD 2024 (433), kandidat memiliki waktu penuh mematangkan 6 Pokok Materi SKB Prakom dan menuntaskan Simulasi Sesi 1–2.',
                'status' => 'pending',
                'is_critical' => false,
                'sort_order' => 3,
            ],
            [
                'phase_code' => 'pengumuman_skd',
                'title' => 'Pengumuman Hasil SKD & Pemeringkatan 3× Formasi (54 Besar Jatim)',
                'start_date' => '2027-03-01',
                'end_date' => '2027-03-29',
                'description' => 'Konfirmasi peringkat masuk kuota 3×18 = 54 peserta menuju SKB serta pengumuman daftar peserta, waktu, dan titik lokasi ujian SKB.',
                'status' => 'pending',
                'is_critical' => true,
                'sort_order' => 4,
            ],
            [
                'phase_code' => 'skb_cat',
                'title' => 'Pelaksanaan SKB 100% CAT BKN (60% Bobot Nilai Akhir)',
                'start_date' => '2027-03-30',
                'end_date' => '2027-04-06',
                'description' => 'Ujian tunggal SKB BPS menggunakan CAT BKN (tanpa wawancara, psikotes, maupun tes praktik) pada 6 Pokok Materi Pranata Komputer Ahli Pertama.',
                'status' => 'pending',
                'is_critical' => true,
                'sort_order' => 5,
            ],
            [
                'phase_code' => 'pengumuman_akhir',
                'title' => 'Integrasi Nilai (40% SKD + 60% SKB CAT) & Pengumuman Kelulusan BPS',
                'start_date' => '2027-04-13',
                'end_date' => '2027-04-20',
                'description' => 'Integrasi nilai akhir menuju penetapan 18 formasi terpilih BPS Kanreg Jawa Timur, dilanjutkan pemberkasan NIP dan Diklat JF Pranata Komputer 2027.',
                'status' => 'pending',
                'is_critical' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($milestones as $milestone) {
            ExamMilestone::firstOrCreate(
                ['user_id' => $user->id, 'phase_code' => $milestone['phase_code']],
                $milestone
            );
        }
    }
}
