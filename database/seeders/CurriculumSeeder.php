<?php

namespace Database\Seeders;

use App\Models\Resource;
use App\Models\Subtopic;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $topicsData = [
            require __DIR__.'/data/curriculum/prakom_01.php',
            require __DIR__.'/data/curriculum/prakom_02.php',
            require __DIR__.'/data/curriculum/prakom_03.php',
            require __DIR__.'/data/curriculum/prakom_04.php',
            require __DIR__.'/data/curriculum/prakom_05.php',
            require __DIR__.'/data/curriculum/prakom_06.php',
            require __DIR__.'/data/curriculum/prakom_2027.php',
        ];

        foreach ($topicsData as $tData) {
            $subtopics = $tData['subtopics'] ?? [];
            $links = $tData['links'] ?? [];
            unset($tData['subtopics'], $tData['links']);

            $topic = Topic::updateOrCreate(
                ['code' => $tData['code']],
                $tData
            );

            foreach ($subtopics as $idx => $sData) {
                Subtopic::updateOrCreate(
                    ['topic_id' => $topic->id, 'slug' => $sData['slug']],
                    array_merge($sData, ['sort_order' => $idx + 1])
                );
            }

            foreach ($links as $idx => $lData) {
                Resource::firstOrCreate(
                    [
                        'topic_id' => $topic->id,
                        'type' => 'link',
                        'external_url' => $lData['url'],
                    ],
                    [
                        'subtopic_id' => $topic->subtopics()->first()?->id,
                        'title' => $lData['title'],
                        'description' => $lData['desc'],
                        'priority_tier' => $topic->focus_phase === 'prakom_2027' ? 'prakom_2027' : 'skb_core',
                        'sort_order' => $idx + 1,
                    ]
                );
            }
        }
    }
}
