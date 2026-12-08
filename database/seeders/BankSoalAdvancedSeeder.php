<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BankSoalAdvancedSeeder extends Seeder
{
    public function run(): void
    {
        BankSoal300Seeder::seedDirectory(database_path('seeders/data/bank_soal_v4_6'), true);
    }
}
