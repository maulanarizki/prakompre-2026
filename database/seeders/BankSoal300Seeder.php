<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\QuestionAttempt;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class BankSoal300Seeder extends Seeder
{
    public function run(): void
    {
        self::seedDirectory(database_path('seeders/data/bank_soal'));
    }

    public static function seedDirectory(string $directory, bool $pruneStaleInTargetPacks = false): void
    {
        $topics = Topic::pluck('id', 'code');

        $fileMap = [
            'PRAKOM-01' => $directory.'/prakom_01.php',
            'PRAKOM-02' => $directory.'/prakom_02.php',
            'PRAKOM-03' => $directory.'/prakom_03.php',
            'PRAKOM-04' => $directory.'/prakom_04.php',
            'PRAKOM-05' => $directory.'/prakom_05.php',
            'PRAKOM-06' => $directory.'/prakom_06.php',
        ];

        $validStemsByPack = [];

        foreach ($fileMap as $topicCode => $path) {
            $topicId = $topics[$topicCode] ?? null;
            if (! $topicId || ! is_file($path)) {
                continue;
            }

            $items = require $path;

            foreach ($items as $item) {
                $pack = (string) $item['session_pack'];
                $validStemsByPack[$pack][] = $item['stem'];

                Question::updateOrCreate(
                    [
                        'topic_id' => $topicId,
                        'q_type' => 'mcq',
                        'stem' => $item['stem'],
                    ],
                    [
                        'session_pack' => $pack,
                        'options' => $item['options'],
                        'correct_answer' => $item['correct_answer'],
                        'explanation_md' => $item['explanation_md'],
                        'source_ref' => $item['source_ref'],
                        'difficulty' => $item['difficulty'] ?? 'sedang',
                    ]
                );
            }
        }

        if ($pruneStaleInTargetPacks && ! empty($validStemsByPack)) {
            $protectedIds = [];
            QuestionAttempt::query()
                ->select(['answers_json', 'wrong_question_ids_json'])
                ->each(function (QuestionAttempt $attempt) use (&$protectedIds): void {
                    foreach (array_keys($attempt->answers_json ?? []) as $qid) {
                        $protectedIds[(int) $qid] = true;
                    }
                    foreach (($attempt->wrong_question_ids_json ?? []) as $qid) {
                        $protectedIds[(int) $qid] = true;
                    }
                });

            $protectedIdList = array_keys($protectedIds);

            foreach ($validStemsByPack as $pack => $stems) {
                Question::where('q_type', 'mcq')
                    ->where('session_pack', $pack)
                    ->whereNotIn('stem', $stems)
                    ->when(! empty($protectedIdList), fn ($q) => $q->whereNotIn('id', $protectedIdList))
                    ->delete();
            }
        }
    }
}
