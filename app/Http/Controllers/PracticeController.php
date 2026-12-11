<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\QuestionAttempt;
use App\Models\Resource;
use App\Models\Topic;
use App\Services\DiagnosticService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PracticeController extends Controller
{
    public function index(Request $request, DiagnosticService $diagnosticService): View
    {
        $selectedTopicId = $request->integer('topic_id');

        $topics = Topic::withCount([
            'questions as mcq_count' => fn ($q) => $q->where('q_type', 'mcq'),
            'questions as flashcard_count' => fn ($q) => $q->where('q_type', 'flashcard'),
        ])->orderBy('sort_order')->get();

        $sessionPacks = collect(config('prakom.session_packs', []));
        $rawSessionCounts = Question::where('q_type', 'mcq')
            ->whereNotNull('session_pack')
            ->selectRaw('session_pack, count(*) as total')
            ->groupBy('session_pack')
            ->pluck('total', 'session_pack');

        $sessionCounts = $sessionPacks
            ->mapWithKeys(fn (array $pack, string $key): array => [$key => (int) ($rawSessionCounts[$key] ?? 0)])
            ->all();

        $attempts = $request->user()->questionAttempts()
            ->with('topic')
            ->orderByDesc('id')
            ->take(25)
            ->get();

        $diagnostics = $diagnosticService->analyzeForUser($request->user());

        return view('practice.index', [
            'topics' => $topics,
            'selectedTopicId' => $selectedTopicId,
            'sessionPacks' => $sessionPacks,
            'sessionCounts' => $sessionCounts,
            'diagnostics' => $diagnostics,
            'attempts' => $attempts,
            'totalAttempts' => $request->user()->questionAttempts()->count(),
            'totalMcq' => Question::where('q_type', 'mcq')->count(),
            'totalFlashcards' => Question::where('q_type', 'flashcard')->count(),
        ]);
    }

    public function quiz(Request $request, DiagnosticService $diagnosticService): View
    {
        $topicId = $request->integer('topic_id');
        $sessionPack = $request->query('session_pack');
        $retryWrong = $request->boolean('retry_wrong');
        $mode = $request->query('mode', $topicId ? 'practice' : 'cat_simulation');
        $sessionPacks = config('prakom.session_packs', []);

        $packMeta = is_string($sessionPack) && array_key_exists($sessionPack, $sessionPacks)
            ? $sessionPacks[$sessionPack]
            : null;
        $authenticCatMode = ($packMeta['tier'] ?? null) === 'cpns_2024';

        $query = Question::with('topic')->where('q_type', 'mcq');

        if ($retryWrong) {
            $diagnostics = $diagnosticService->analyzeForUser($request->user());
            $wrongIds = $diagnostics['wrong_question_ids'];
            $questions = empty($wrongIds)
                ? collect()
                : $query->whereIn('id', $wrongIds)->inRandomOrder()->get();
            $title = 'Latih Ulang Soal yang Pernah Salah';
            $durationSeconds = max($questions->count() * 60, 300);
        } elseif ($packMeta !== null) {
            $questions = $query->where('session_pack', $sessionPack)
                ->orderBy('topic_id')
                ->orderBy('id')
                ->get();
            if ($authenticCatMode) {
                $questions = $this->interleaveQuestionsForCatSimulation($questions, $sessionPack);
            }
            $packNumber = $packMeta['number'] ?? str_replace('session_', '', (string) $sessionPack);
            $title = ($authenticCatMode ? 'Simulasi CAT CPNS 2024' : 'Simulasi SKB Full')." — Sesi {$packNumber} ({$questions->count()} Soal)";
            $durationSeconds = 90 * 60; // 90 menit standar CAT
            $mode = 'cat_simulation';
        } elseif ($topicId) {
            $tier = $request->query('tier', 'hots');
            $topicQuery = (clone $query)->where('topic_id', $topicId);
            if ($tier !== 'all') {
                $hotsQuery = (clone $topicQuery)->whereIn('session_pack', ['session_4', 'session_5', 'session_6', 'session_7', 'session_8', 'session_9']);
                $questions = $hotsQuery->inRandomOrder()->take(35)->get();
                if ($questions->isEmpty()) {
                    $questions = $topicQuery->inRandomOrder()->take(35)->get();
                }
            } else {
                $questions = $topicQuery->inRandomOrder()->take(35)->get();
            }
            $topic = Topic::find($topicId);
            $title = 'Latihan Topik'.($tier !== 'all' ? ' (HOTS & CPNS 2024 Sesi 4–9)' : '').': '.($topic?->title ?? 'SKB');
            $durationSeconds = max($questions->count() * 60, 600);
        } else {
            $tier = $request->query('tier', 'hots');
            $mixQuery = clone $query;
            if ($tier !== 'all') {
                $hotsMix = (clone $mixQuery)->whereIn('session_pack', ['session_4', 'session_5', 'session_6', 'session_7', 'session_8', 'session_9'])->inRandomOrder()->take(24)->get();
                $questions = $hotsMix->isNotEmpty() ? $hotsMix : $mixQuery->inRandomOrder()->take(24)->get();
            } else {
                $questions = $mixQuery->inRandomOrder()->take(24)->get();
            }
            $title = 'Latihan Acak Gabungan 6 Pokok Materi'.($tier !== 'all' ? ' (Sesi 4–9)' : '');
            $durationSeconds = max($questions->count() * 60, 900);
        }

        $topic = $topicId ? Topic::find($topicId) : null;

        return view('practice.quiz', [
            'questions' => $questions,
            'topic' => $topic,
            'sessionPack' => $sessionPack,
            'retryWrong' => $retryWrong,
            'mode' => $mode,
            'authenticCatMode' => $authenticCatMode,
            'quizTitle' => $title,
            'durationSeconds' => $durationSeconds,
        ]);
    }

    /**
     * Menyusun urutan soal lintas 6 Pokok Materi secara deterministik untuk simulasi CAT BKN realistis.
     *
     * @param  Collection<int, Question>  $questions
     * @return Collection<int, Question>
     */
    private function interleaveQuestionsForCatSimulation(Collection $questions, string $sessionPack): Collection
    {
        $buckets = $questions
            ->groupBy('topic_id')
            ->map(function (Collection $group) use ($sessionPack): array {
                return $group
                    ->sortBy(fn (Question $q) => sprintf('%010u_%06d', crc32($sessionPack.':'.$q->id), $q->id))
                    ->values()
                    ->all();
            })
            ->sortBy(fn (array $group, int|string $topicId) => crc32($sessionPack.':topic:'.$topicId))
            ->all();

        $ordered = collect();
        while (! empty($buckets)) {
            foreach (array_keys($buckets) as $topicKey) {
                $item = array_shift($buckets[$topicKey]);
                if ($item !== null) {
                    $ordered->push($item);
                }
                if (empty($buckets[$topicKey])) {
                    unset($buckets[$topicKey]);
                }
            }
        }

        return $ordered->values();
    }

    public function submitQuiz(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'question_ids' => ['required', 'array', 'min:1'],
            'question_ids.*' => ['integer', 'exists:questions,id'],
            'answers' => ['nullable', 'array'],
            'topic_id' => ['nullable', 'integer', 'exists:topics,id'],
            'session_pack' => ['nullable', 'string', 'max:30'],
            'mode' => ['required', 'in:practice,cat_simulation'],
            'elapsed_seconds' => ['nullable', 'integer', 'min:0'],
        ]);

        $questionsMap = Question::with(['topic.subtopics', 'topic.resources' => fn ($q) => $q->orderBy('sort_order')])
            ->whereIn('id', $validated['question_ids'])
            ->get()
            ->keyBy('id');

        $orderedQuestions = collect($validated['question_ids'])
            ->map(fn ($id) => $questionsMap->get($id))
            ->filter()
            ->values();

        $answers = $validated['answers'] ?? [];
        $review = $this->buildAttemptReviewData($orderedQuestions, $answers);

        $attempt = QuestionAttempt::create([
            'user_id' => $request->user()->id,
            'topic_id' => $validated['topic_id'] ?? null,
            'mode' => $validated['mode'],
            'session_pack' => $validated['session_pack'] ?? null,
            'total_questions' => $review['total'],
            'correct_count' => $review['correct_count'],
            'score' => $review['score'],
            'duration_seconds' => $validated['elapsed_seconds'] ?? 0,
            'answers_json' => $answers,
            'breakdown_json' => $review['breakdown'],
            'weak_topics_json' => $review['weak_topics'],
            'wrong_question_ids_json' => $review['wrong_question_ids'],
        ]);

        return view('practice.result', [
            'attempt' => $attempt->load('topic'),
            'results' => $review['results'],
            'breakdown' => $review['breakdown'],
            'weakTopics' => $review['weak_topics'],
            'topicRefs' => $review['topic_refs'],
            'isLogView' => false,
        ]);
    }

    /**
     * Menampilkan log detail satu sesi pengerjaan tes beserta soal, pembahasan, dan link referensi materi.
     */
    public function showAttempt(Request $request, QuestionAttempt $attempt): View
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        $answers = $attempt->answers_json ?? [];
        $questionIds = collect(array_keys($answers))
            ->merge($attempt->wrong_question_ids_json ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values()
            ->all();

        $questions = empty($questionIds)
            ? collect()
            : Question::with(['topic.subtopics', 'topic.resources' => fn ($q) => $q->orderBy('sort_order')])
                ->whereIn('id', $questionIds)
                ->orderBy('topic_id')
                ->orderBy('id')
                ->get();

        $review = $this->buildAttemptReviewData($questions, $answers);

        return view('practice.result', [
            'attempt' => $attempt->load('topic'),
            'results' => $review['results'],
            'breakdown' => $review['breakdown'],
            'weakTopics' => $review['weak_topics'],
            'topicRefs' => $review['topic_refs'],
            'isLogView' => true,
        ]);
    }

    /**
     * @param  Collection<int, Question>  $questions
     * @param  array<int|string, mixed>  $answers
     * @return array{
     *     results: array<int, array<string, mixed>>,
     *     breakdown: array<string, array{total: int, correct: int}>,
     *     weak_topics: array<int, array<string, mixed>>,
     *     topic_refs: array<string, Topic>,
     *     correct_count: int,
     *     wrong_question_ids: array<int, int>,
     *     total: int,
     *     score: float
     * }
     */
    private function buildAttemptReviewData(Collection $questions, array $answers): array
    {
        $correctCount = 0;
        $breakdown = [];
        $topicRefs = [];
        $wrongQuestionIds = [];
        $results = [];

        foreach ($questions as $q) {
            $userAns = $answers[$q->id] ?? $answers[(string) $q->id] ?? null;
            $isCorrect = $userAns !== null && strtoupper((string) $userAns) === strtoupper((string) $q->correct_answer);

            if ($isCorrect) {
                $correctCount++;
            } else {
                $wrongQuestionIds[] = $q->id;
            }

            $topicLabel = $q->topic?->short_label ?? 'Umum';
            $breakdown[$topicLabel] ??= ['total' => 0, 'correct' => 0];
            $breakdown[$topicLabel]['total']++;
            if ($isCorrect) {
                $breakdown[$topicLabel]['correct']++;
            }
            if ($q->topic) {
                $topicRefs[$topicLabel] ??= $q->topic;
            }

            $results[] = [
                'question' => $q,
                'user_answer' => $userAns ? strtoupper((string) $userAns) : null,
                'is_correct' => $isCorrect,
                'references' => $this->findRelevantResourcesForQuestion($q),
                'primary_subtopic' => $q->topic?->subtopics?->first(),
            ];
        }

        $weakTopics = [];
        foreach ($breakdown as $label => $stat) {
            $pct = $stat['total'] > 0 ? (int) round(($stat['correct'] / $stat['total']) * 100) : 0;
            if ($pct < 80) {
                $weakTopics[] = [
                    'label' => $label,
                    'accuracy' => $pct,
                    'correct' => $stat['correct'],
                    'total' => $stat['total'],
                    'zone' => $pct < 65 ? 'red' : 'amber',
                    'topic_slug' => $topicRefs[$label]?->slug,
                    'subtopic_id' => $topicRefs[$label]?->subtopics->first()?->id,
                ];
            }
        }
        usort($weakTopics, fn ($a, $b) => $a['accuracy'] <=> $b['accuracy']);

        $total = count($results);
        $score = $total > 0 ? round(($correctCount / $total) * 100, 2) : 0.0;

        return [
            'results' => $results,
            'breakdown' => $breakdown,
            'weak_topics' => $weakTopics,
            'topic_refs' => $topicRefs,
            'correct_count' => $correctCount,
            'wrong_question_ids' => $wrongQuestionIds,
            'total' => $total,
            'score' => $score,
        ];
    }

    /**
     * Memilih maksimal 3 referensi modul/PDF paling relevan untuk belajar lebih dalam dari suatu soal.
     *
     * @return Collection<int, resource>
     */
    private function findRelevantResourcesForQuestion(Question $question): Collection
    {
        $resources = $question->topic?->resources;
        if (! $resources || $resources->isEmpty()) {
            return collect();
        }

        $haystack = Str::lower(implode(' ', [
            (string) $question->source_ref,
            (string) $question->stem,
            (string) $question->explanation_md,
        ]));

        $stopWords = [
            'yang', 'dan', 'atau', 'untuk', 'pada', 'dalam', 'dari', 'dengan', 'adalah', 'sebagai',
            'tentang', 'modul', 'pranata', 'komputer', 'bps', 'tahun', 'nomor', 'data', 'sistem',
            'manajemen', 'teknologi', 'informasi', 'nasional', 'tingkat', 'ahli', 'pertama',
        ];

        $tokens = collect(preg_split('/[^a-z0-9]+/', $haystack) ?: [])
            ->filter(fn (string $tok) => strlen($tok) >= 3 && ! in_array($tok, $stopWords, true))
            ->unique()
            ->values();

        return $resources
            ->map(function (Resource $resource) use ($tokens): array {
                $targetText = Str::lower(implode(' ', [
                    (string) $resource->title,
                    (string) $resource->description,
                    (string) $resource->external_url,
                ]));

                $score = 0;
                foreach ($tokens as $token) {
                    if (str_contains($targetText, $token)) {
                        $score += 2;
                    }
                }

                if ($resource->type === 'link' || $resource->type === 'pdf') {
                    $score += 1;
                }

                return [
                    'resource' => $resource,
                    'score' => $score,
                ];
            })
            ->sortByDesc('score')
            ->take(3)
            ->pluck('resource')
            ->values();
    }

    public function flashcards(Request $request): View
    {
        $topicId = $request->integer('topic_id');

        $cards = Question::with('topic')
            ->where('q_type', 'flashcard')
            ->when($topicId, fn ($q) => $q->where('topic_id', $topicId))
            ->orderBy('flashcard_confidence')
            ->orderBy('id')
            ->get();

        return view('practice.flashcards', [
            'cards' => $cards,
            'topics' => Topic::orderBy('sort_order')->get(),
            'activeTopicId' => $topicId,
        ]);
    }

    public function rateFlashcard(Request $request, Question $question): RedirectResponse
    {
        $validated = $request->validate([
            'confidence' => ['required', 'integer', 'in:1,2'],
        ]);

        $question->update([
            'flashcard_confidence' => $validated['confidence'],
            'last_reviewed_at' => now(),
        ]);

        return back()->with('status', $validated['confidence'] === 2 ? 'Kartu ditandai sudah hafal.' : 'Kartu ditandai untuk diulang lagi.');
    }

    public function storeQuestion(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'topic_id' => ['required', 'exists:topics,id'],
            'q_type' => ['required', 'in:mcq,flashcard'],
            'stem' => ['required', 'string'],
            'option_a' => ['required_if:q_type,mcq', 'nullable', 'string'],
            'option_b' => ['required_if:q_type,mcq', 'nullable', 'string'],
            'option_c' => ['nullable', 'string'],
            'option_d' => ['nullable', 'string'],
            'option_e' => ['nullable', 'string'],
            'correct_answer' => ['required', 'string'],
            'explanation_md' => ['nullable', 'string'],
            'source_ref' => ['nullable', 'string', 'max:255'],
        ]);

        $options = null;
        if ($validated['q_type'] === 'mcq') {
            $options = array_filter([
                'A' => $validated['option_a'] ?? null,
                'B' => $validated['option_b'] ?? null,
                'C' => $validated['option_c'] ?? null,
                'D' => $validated['option_d'] ?? null,
                'E' => $validated['option_e'] ?? null,
            ]);
        }

        Question::create([
            'topic_id' => $validated['topic_id'],
            'q_type' => $validated['q_type'],
            'stem' => $validated['stem'],
            'options' => $options,
            'correct_answer' => $validated['q_type'] === 'mcq' ? strtoupper($validated['correct_answer']) : $validated['correct_answer'],
            'explanation_md' => $validated['explanation_md'] ?? null,
            'source_ref' => $validated['source_ref'] ?? 'Catatan Mandiri',
        ]);

        return back()->with('status', 'Item bank soal/flashcard baru berhasil ditambahkan.');
    }
}
