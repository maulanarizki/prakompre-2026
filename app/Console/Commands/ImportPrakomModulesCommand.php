<?php

namespace App\Console\Commands;

use App\Services\ModuleScannerService;
use Illuminate\Console\Command;

class ImportPrakomModulesCommand extends Command
{
    protected $signature = 'prakom:import-modules';

    protected $description = 'Impor PDF resmi MenPANRB B/5457/2024 dan modul lokal Pranata Komputer Ahli Pertama ke penyimpanan privat';

    public function handle(ModuleScannerService $scanner): int
    {
        $this->info('Memulai pemindaian dan impor modul Pranata Komputer Ahli Pertama...');
        $result = $scanner->syncAll();

        $this->info("Selesai: {$result['imported']} file baru diimpor, {$result['skipped']} file sudah ada.");

        foreach ($result['errors'] as $error) {
            $this->warn($error);
        }

        return self::SUCCESS;
    }
}
