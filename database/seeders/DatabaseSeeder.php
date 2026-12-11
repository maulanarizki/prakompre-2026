<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            PrakomProfileSeeder::class,
            CurriculumSeeder::class,
            QuestionSeeder::class,
            BankSoal300Seeder::class,
            BankSoalAdvancedSeeder::class,
            BankSoalCpns2024Seeder::class,
            BenchmarkSeeder::class,
        ]);
    }
}
