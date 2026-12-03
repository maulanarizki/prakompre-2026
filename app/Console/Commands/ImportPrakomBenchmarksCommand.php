<?php

namespace App\Console\Commands;

use App\Services\BenchmarkScannerService;
use Illuminate\Console\Command;

class ImportPrakomBenchmarksCommand extends Command
{
    protected $signature = 'prakom:import-benchmarks {--force : Re-scan semua PDF meskipun sudah pernah diimpor}';

    protected $description = 'Ekstrak dan sinkronkan tabel nilai SKD & SKB Pranata Komputer Ahli Pertama dari folder referensiskdskbprakom.';

    public function handle(BenchmarkScannerService $scanner): int
    {
        $this->info('Memindai folder referensi PDF SKD/SKB Pranata Komputer Ahli Pertama...');

        $result = $scanner->syncAll((bool) $this->option('force'));

        if (! empty($result['errors'])) {
            foreach ($result['errors'] as $err) {
                $this->error($err);
            }

            return self::FAILURE;
        }

        $this->info("Selesai ({$result['parsed_files']} PDF dipindai, {$result['skipped_files']} dilewati): {$result['imported']} baris baru, {$result['updated']} diperbarui.");

        return self::SUCCESS;
    }
}
