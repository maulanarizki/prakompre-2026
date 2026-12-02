<?php

namespace App\Services;

use App\Models\Topic;
use App\Models\User;

class DiagnosticService
{
    public function analyzeForUser(User $user): array
    {
        $topics = Topic::with(['subtopics', 'resources' => fn ($q) => $q->where('type', 'pdf')->orderBy('sort_order')])
            ->where('category', 'inti')
            ->orderBy('sort_order')
            ->get();

        $attempts = $user->questionAttempts()->latest()->get();

        $topicAgg = [];
        foreach ($topics as $t) {
            $topicAgg[$t->short_label] = [
                'topic' => $t,
                'total' => 0,
                'correct' => 0,
            ];
        }

        $wrongIds = [];
        $sessionStats = [
            'session_1' => ['label' => 'Sesi 1 SKB Full', 'attempts' => 0, 'latest_score' => null, 'best_score' => null, 'latest_at' => null],
            'session_2' => ['label' => 'Sesi 2 SKB Full', 'attempts' => 0, 'latest_score' => null, 'best_score' => null, 'latest_at' => null],
            'session_3' => ['label' => 'Sesi 3 SKB Full', 'attempts' => 0, 'latest_score' => null, 'best_score' => null, 'latest_at' => null],
        ];

        foreach ($attempts as $att) {
            if ($att->session_pack && isset($sessionStats[$att->session_pack])) {
                $pack = $att->session_pack;
                $sessionStats[$pack]['attempts']++;
                if ($sessionStats[$pack]['latest_score'] === null) {
                    $sessionStats[$pack]['latest_score'] = $att->score;
                    $sessionStats[$pack]['latest_at'] = $att->created_at;
                }
                if ($sessionStats[$pack]['best_score'] === null || $att->score > $sessionStats[$pack]['best_score']) {
                    $sessionStats[$pack]['best_score'] = $att->score;
                }
            }

            foreach (($att->breakdown_json ?? []) as $label => $stat) {
                if (! isset($topicAgg[$label])) {
                    continue;
                }
                $topicAgg[$label]['total'] += (int) ($stat['total'] ?? 0);
                $topicAgg[$label]['correct'] += (int) ($stat['correct'] ?? 0);
            }

            foreach (($att->wrong_question_ids_json ?? []) as $wid) {
                $wrongIds[(int) $wid] = true;
            }
        }

        $topicDiagnostics = collect($topicAgg)->map(function ($item) {
            /** @var Topic $topic */
            $topic = $item['topic'];
            $total = $item['total'];
            $correct = $item['correct'];
            $accuracy = $total > 0 ? (int) round(($correct / $total) * 100) : null;

            $zone = match (true) {
                $accuracy === null => 'untested',
                $accuracy < 65 => 'red',
                $accuracy < 80 => 'amber',
                default => 'green',
            };

            return [
                'topic' => $topic,
                'code' => $topic->code,
                'title' => $topic->title,
                'short_label' => $topic->short_label,
                'total_answered' => $total,
                'total_correct' => $correct,
                'accuracy' => $accuracy,
                'zone' => $zone,
                'mastery_pct' => $topic->masteryPercent(),
                'primary_subtopic' => $topic->subtopics->first(),
                'primary_pdf' => $topic->resources->first(),
            ];
        })->values();

        $weakTopics = $topicDiagnostics
            ->filter(fn ($d) => in_array($d['zone'], ['red', 'amber'], true))
            ->sortBy('accuracy')
            ->values();

        $strongTopics = $topicDiagnostics
            ->filter(fn ($d) => $d['zone'] === 'green')
            ->sortByDesc('accuracy')
            ->values();

        $fullAttempts = $attempts->whereIn('session_pack', ['session_1', 'session_2', 'session_3']);
        $avgFullScore = $fullAttempts->isNotEmpty() ? round($fullAttempts->avg('score'), 2) : null;

        return [
            'has_attempts' => $attempts->isNotEmpty(),
            'total_attempts' => $attempts->count(),
            'session_stats' => $sessionStats,
            'topic_diagnostics' => $topicDiagnostics,
            'weak_topics' => $weakTopics,
            'strong_topics' => $strongTopics,
            'wrong_question_ids' => array_keys($wrongIds),
            'wrong_count' => count($wrongIds),
            'avg_full_score' => $avgFullScore,
        ];
    }
}
