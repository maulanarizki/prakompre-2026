<?php

namespace App\Services;

use App\Models\Resource;
use App\Models\Topic;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class ModuleScannerService
{
    /**
     * Memindai dan mengimpor dokumen resmi SKB MenPANRB 2024 serta modul lokal Pranata Komputer Ahli Pertama.
     *
     * @return array{imported: int, skipped: int, errors: array<int, string>}
     */
    public function syncAll(): array
    {
        $topics = Topic::with('subtopics')->get()->keyBy('code');
        if ($topics->isEmpty()) {
            return ['imported' => 0, 'skipped' => 0, 'errors' => ['Belum ada data Topic. Jalankan CurriculumSeeder terlebih dahulu.']];
        }

        $stats = ['imported' => 0, 'skipped' => 0, 'errors' => []];

        // 1. Impor PDF SKB 2024 MenPANRB (No. 404 Pranata Komputer Ahli Pertama)
        $skbPdf = config('prakom.skb_pdf_source_path');
        if ($skbPdf && is_file($skbPdf)) {
            $this->importSingleFile(
                $skbPdf,
                'modules/regulasi/5457_Materi-Pokok-SKB-dengan-CAT-Pengadaan-CPNS-TA-2024.pdf',
                'regulasi/5457_Materi-Pokok-SKB-dengan-CAT-Pengadaan-CPNS-TA-2024.pdf',
                $topics,
                $stats
            );
        }

        // 2. Pindai folder lokal Modul Pranata Komputer Ahli Pertama jika tersedia
        $sourceRoot = config('prakom.modules_source_path');
        if ($sourceRoot && is_dir($sourceRoot)) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($sourceRoot, RecursiveDirectoryIterator::SKIP_DOTS)
            );

            $allowedExts = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'csv', 'png', 'jpg', 'jpeg'];

            foreach ($iterator as $fileInfo) {
                if (! $fileInfo->isFile()) {
                    continue;
                }

                $ext = strtolower($fileInfo->getExtension());
                if (! in_array($ext, $allowedExts, true)) {
                    continue;
                }

                $fullPath = $fileInfo->getPathname();
                $relative = ltrim(str_replace($sourceRoot, '', $fullPath), '/\\');
                $relativeUnix = str_replace('\\', '/', $relative);
                $storageRel = 'modules/'.$relativeUnix;

                $this->importSingleFile($fullPath, $storageRel, $relativeUnix, $topics, $stats);
            }
        }

        return $stats;
    }

    private function importSingleFile(
        string $sourcePath,
        string $storageRelPath,
        string $relativeKey,
        $topics,
        array &$stats,
        bool $copyIntoStorage = true
    ): void {
        $size = filesize($sourcePath) ?: 0;
        $hash = hash('sha256', $relativeKey.'|'.$size);

        if (Resource::where('source_hash', $hash)->exists()) {
            $stats['skipped']++;

            return;
        }

        if ($copyIntoStorage && ! Storage::disk('local')->exists($storageRelPath)) {
            $stream = fopen($sourcePath, 'rb');
            if ($stream === false) {
                $stats['errors'][] = "Gagal membaca {$relativeKey}";

                return;
            }
            Storage::disk('local')->put($storageRelPath, $stream);
            fclose($stream);
        }

        [$topicCode, $priorityTier, $description] = $this->classifyFile($relativeKey);
        $topic = $topics[$topicCode] ?? $topics['PRAKOM-2027'] ?? $topics->first();

        $ext = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));
        $type = match (true) {
            $ext === 'pdf' => 'pdf',
            in_array($ext, ['png', 'jpg', 'jpeg'], true) => 'image',
            default => 'office',
        };

        $filename = basename($sourcePath);
        $title = Str::of(pathinfo($filename, PATHINFO_FILENAME))
            ->replace(['_', '-'], ' ')
            ->squish()
            ->toString();

        $totalPages = null;
        if ($type === 'pdf') {
            $totalPages = $this->detectPdfPageCount(Storage::disk('local')->path($storageRelPath));
        }

        Resource::create([
            'topic_id' => $topic->id,
            'subtopic_id' => $topic->subtopics->first()?->id,
            'title' => $title,
            'description' => $description,
            'type' => $type,
            'file_path' => $storageRelPath,
            'original_filename' => $filename,
            'file_ext' => $ext,
            'file_size' => $size,
            'last_page' => 1,
            'total_pages' => $totalPages,
            'priority_tier' => $priorityTier,
            'source_hash' => $hash,
            'sort_order' => $priorityTier === 'skb_core' ? 10 : 50,
        ]);

        $stats['imported']++;
    }

    /**
     * @return array{0: string, 1: string, 2: string}
     */
    private function classifyFile(string $relativePath): array
    {
        $lower = strtolower($relativePath);

        if (str_contains($lower, '5457_materi-pokok-skb')) {
            return ['PRAKOM-01', 'skb_core', 'Surat Menteri PANRB B/5457/2024 — Kisi-kisi resmi Pokok Materi SKB Pranata Komputer Ahli Pertama (No. 404).'];
        }

        if (str_contains($lower, 'enterprise') || str_contains($lower, 'togaf') || str_contains($lower, 'cobit') || str_contains($lower, 'spbe')) {
            return ['PRAKOM-01', 'skb_core', 'Modul IT Enterprise, Arsitektur SPBE, TOGAF & Tata Kelola TI.'];
        }

        if (str_contains($lower, 'layanan') || str_contains($lower, 'itsm') || str_contains($lower, 'itil') || str_contains($lower, 'fitsm') || str_contains($lower, '20000')) {
            return ['PRAKOM-02', 'skb_core', 'Modul Manajemen Layanan TI (ITSM), ITIL, SLA & Katalog Layanan.'];
        }

        if (str_contains($lower, 'data') || str_contains($lower, 'sql') || str_contains($lower, 'dmbok') || str_contains($lower, 'basis') || str_contains($lower, 'erd') || str_contains($lower, 'warehouse')) {
            return ['PRAKOM-03', 'skb_core', 'Modul Pengelolaan Data, Basis Data, Normalisasi, DMBOK & Satu Data.'];
        }

        if (str_contains($lower, 'risiko') || str_contains($lower, 'risk') || str_contains($lower, '27001') || str_contains($lower, '31000') || str_contains($lower, 'keamanan') || str_contains($lower, 'bssn')) {
            return ['PRAKOM-04', 'skb_core', 'Modul Manajemen Risiko TI, Keamanan Informasi (ISO 27001) & BSSN SPBE.'];
        }

        if (str_contains($lower, 'infrastruktur') || str_contains($lower, 'jaringan') || str_contains($lower, 'network') || str_contains($lower, 'cloud') || str_contains($lower, 'server') || str_contains($lower, 'osi')) {
            return ['PRAKOM-05', 'skb_core', 'Modul Infrastruktur TI, Jaringan Komputer (OSI/TCP-IP/Subnetting) & Cloud.'];
        }

        if (str_contains($lower, 'sistem informasi') || str_contains($lower, 'multimedia') || str_contains($lower, 'sdlc') || str_contains($lower, 'uml') || str_contains($lower, 'rpl') || str_contains($lower, 'gis')) {
            return ['PRAKOM-06', 'skb_core', 'Modul Sistem Informasi, SDLC, UML, Keamanan Aplikasi & Multimedia.'];
        }

        return ['PRAKOM-2027', 'prakom_2027', 'Referensi regulasi dan bekal Jabatan Fungsional Pranata Komputer BPS 2027.'];
    }

    private function detectPdfPageCount(string $path): ?int
    {
        if (! is_file($path)) {
            return null;
        }

        $escaped = escapeshellarg($path);
        $output = @shell_exec("pdfinfo {$escaped} 2>/dev/null");
        if ($output && preg_match('/Pages:\s+(\d+)/', $output, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }
}
