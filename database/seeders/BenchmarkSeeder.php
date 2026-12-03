<?php

namespace Database\Seeders;

use App\Services\BenchmarkScannerService;
use Illuminate\Database\Seeder;

class BenchmarkSeeder extends Seeder
{
    public function run(BenchmarkScannerService $scanner): void
    {
        $jsonPath = database_path('seeders/data/benchmarks_2024.json');
        if (! is_file($jsonPath)) {
            return;
        }

        $payload = json_decode((string) file_get_contents($jsonPath), true);
        if (! is_array($payload) || ! isset($payload['rows']) || ! is_array($payload['rows'])) {
            return;
        }

        $scanner->upsertRows($payload['rows']);
    }
}
