<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BankSoalCpns2024Seeder extends Seeder
{
    public function run(): void
    {
        BankSoal300Seeder::seedDirectory(database_path('seeders/data/bank_soal_v7_9'), true);
    }
}
