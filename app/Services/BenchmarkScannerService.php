<?php

namespace App\Services;

use App\Models\SelectionBenchmark;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class BenchmarkScannerService
{
    /**
     * Memindai folder referensi SKD/SKB lokal dan folder upload privat,
     * lalu mengekstrak seluruh rincian nilai formasi Pranata Komputer Ahli Pertama.
     *
     * @return array{imported: int, updated: int, skipped_files: int, parsed_files: int, errors: array<int, string>}
     */
    public function syncAll(bool $force = false): array
    {
        $stats = [
            'imported' => 0,
            'updated' => 0,
            'skipped_files' => 0,
            'parsed_files' => 0,
            'errors' => [],
        ];

        $pdfPaths = $this->collectPdfPaths();
        if (empty($pdfPaths)) {
            return $stats;
        }

        $filesToParse = [];
        foreach ($pdfPaths as $path) {
            $hash = hash_file('sha256', $path);
            if (! $force && SelectionBenchmark::where('source_hash', $hash)->exists()) {
                $stats['skipped_files']++;

                continue;
            }
            $filesToParse[] = $path;
        }

        if (empty($filesToParse)) {
            return $stats;
        }

        return $this->parseAndPersist($filesToParse, $stats);
    }

    /**
     * Mengekstrak satu file PDF pengumuman CPNS yang baru diunggah atau ditambahkan.
     *
     * @return array{imported: int, updated: int, skipped_files: int, parsed_files: int, errors: array<int, string>}
     */
    public function importSinglePdf(string $absolutePath): array
    {
        $stats = [
            'imported' => 0,
            'updated' => 0,
            'skipped_files' => 0,
            'parsed_files' => 0,
            'errors' => [],
        ];

        if (! is_file($absolutePath)) {
            $stats['errors'][] = 'File PDF tidak ditemukan.';

            return $stats;
        }

        return $this->parseAndPersist([$absolutePath], $stats);
    }

    /**
     * @param  array<int, string>  $pdfPaths
     * @param  array{imported: int, updated: int, skipped_files: int, parsed_files: int, errors: array<int, string>}  $stats
     * @return array{imported: int, updated: int, skipped_files: int, parsed_files: int, errors: array<int, string>}
     */
    private function parseAndPersist(array $pdfPaths, array $stats): array
    {
        $scriptPath = app_path('Support/parse_benchmarks.py');
        if (! is_file($scriptPath)) {
            $stats['errors'][] = 'Script ekstraktor benchmark tidak ditemukan.';

            return $stats;
        }

        $process = new Process(array_merge(['python3', $scriptPath], $pdfPaths), base_path(), null, null, 120);
        $process->run();

        if (! $process->isSuccessful()) {
            $err = trim($process->getErrorOutput()) ?: trim($process->getOutput()) ?: 'Gagal menjalankan parser PDF (pastikan python3 & pdftotext tersedia).';
            $stats['errors'][] = $err;

            return $stats;
        }

        $decoded = json_decode($process->getOutput(), true);
        if (! is_array($decoded) || ! isset($decoded['rows'])) {
            $stats['errors'][] = 'Output parser PDF tidak valid.';

            return $stats;
        }

        $stats['parsed_files'] += count($decoded['files'] ?? $pdfPaths);

        $rowStats = $this->upsertRows($decoded['rows']);
        $stats['imported'] += $rowStats['imported'];
        $stats['updated'] += $rowStats['updated'];

        return $stats;
    }

    /**
     * Menyimpan atau memperbarui baris hasil ekstraksi SKD/SKB secara idempoten.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @return array{imported: int, updated: int}
     */
    public function upsertRows(array $rows): array
    {
        $imported = 0;
        $updated = 0;

        foreach ($rows as $row) {
            $existing = SelectionBenchmark::where('source_hash', $row['source_hash'])
                ->where('participant_no', $row['participant_no'])
                ->exists();

            SelectionBenchmark::updateOrCreate(
                [
                    'source_hash' => $row['source_hash'],
                    'participant_no' => $row['participant_no'],
                ],
                [
                    'source_file' => $row['source_file'],
                    'year' => $row['year'] ?? 2024,
                    'institution' => $row['institution'],
                    'formation_name' => $row['formation_name'] ?? 'PRANATA KOMPUTER AHLI PERTAMA',
                    'location' => $row['location'] ?? '-',
                    'formation_type' => $row['formation_type'] ?? 'UMUM',
                    'participant_name' => $row['participant_name'],
                    'education' => $row['education'] ?? null,
                    'gpa' => $row['gpa'] ?? null,
                    'twk' => $row['twk'] ?? null,
                    'tiu' => $row['tiu'] ?? null,
                    'tkp' => $row['tkp'] ?? null,
                    'skd_total' => $row['skd_total'] ?? null,
                    'skd_scale_100' => $row['skd_scale_100'] ?? null,
                    'skd_weighted' => $row['skd_weighted'] ?? null,
                    'skb_total' => $row['skb_total'] ?? null,
                    'skb_weighted' => $row['skb_weighted'] ?? null,
                    'skb_breakdown_json' => $row['skb_breakdown'] ?? ($row['skb_breakdown_json'] ?? []),
                    'final_score' => $row['final_score'] ?? null,
                    'status_code' => $row['status_code'],
                    'status_label' => $row['status_label'],
                    'is_passed' => (bool) ($row['is_passed'] ?? false),
                ]
            );

            if ($existing) {
                $updated++;
            } else {
                $imported++;
            }
        }

        return ['imported' => $imported, 'updated' => $updated];
    }

    /**
     * @return array<int, string>
     */
    private function collectPdfPaths(): array
    {
        $paths = [];
        $sourceDir = config('prakom.benchmarks_source_path');
        if ($sourceDir && is_dir($sourceDir)) {
            foreach (scandir($sourceDir) ?: [] as $entry) {
                $full = rtrim($sourceDir, '/').'/'.$entry;
                if (is_file($full) && strtolower(pathinfo($full, PATHINFO_EXTENSION)) === 'pdf') {
                    $paths[] = $full;
                }
            }
        }

        if (Storage::disk('local')->exists('benchmarks')) {
            foreach (Storage::disk('local')->files('benchmarks') as $rel) {
                if (strtolower(pathinfo($rel, PATHINFO_EXTENSION)) === 'pdf') {
                    $paths[] = Storage::disk('local')->path($rel);
                }
            }
        }

        return array_values(array_unique($paths));
    }
}
