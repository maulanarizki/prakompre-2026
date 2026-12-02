<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class BankSoal300Seeder extends Seeder
{
    public function run(): void
    {
        $topics = Topic::pluck('id', 'code');

        $fileMap = [
            'PRAKOM-01' => database_path('seeders/data/bank_soal/prakom_01.php'),
            'PRAKOM-02' => database_path('seeders/data/bank_soal/prakom_02.php'),
            'PRAKOM-03' => database_path('seeders/data/bank_soal/prakom_03.php'),
            'PRAKOM-04' => database_path('seeders/data/bank_soal/prakom_04.php'),
            'PRAKOM-05' => database_path('seeders/data/bank_soal/prakom_05.php'),
            'PRAKOM-06' => database_path('seeders/data/bank_soal/prakom_06.php'),
        ];

        foreach ($fileMap as $topicCode => $path) {
            $topicId = $topics[$topicCode] ?? null;
            if (! $topicId || ! is_file($path)) {
                continue;
            }

            $items = require $path;

            foreach ($items as $item) {
                Question::updateOrCreate(
                    [
                        'topic_id' => $topicId,
                        'q_type' => 'mcq',
                        'stem' => $item['stem'],
                    ],
                    [
                        'session_pack' => $item['session_pack'],
                        'options' => $item['options'],
                        'correct_answer' => $item['correct_answer'],
                        'explanation_md' => $item['explanation_md'],
                        'source_ref' => $item['source_ref'],
                        'difficulty' => $item['difficulty'] ?? 'sedang',
                    ]
                );
            }
        }
    }
}
