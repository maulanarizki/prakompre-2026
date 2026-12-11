<?php

namespace Tests\Feature;

use App\Models\AdminChecklist;
use App\Models\Question;
use App\Models\QuestionAttempt;
use App\Models\Resource;
use App\Models\SelectionBenchmark;
use App\Models\StudyNote;
use App\Models\StudySession;
use App\Models\Subtopic;
use App\Models\Topic;
use App\Models\User;
use App\Services\DiagnosticService;
use Database\Seeders\BankSoalAdvancedSeeder;
use Database\Seeders\BankSoalCpns2024Seeder;
use Database\Seeders\CurriculumSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrakomAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_for_private_pages_and_files(): void
    {
        $privateGetRoutes = [
            '/',
            '/dashboard',
            '/topics',
            '/resources',
            '/sscasn',
            '/practice',
            '/practice/quiz',
            '/practice/attempts/1',
            '/practice/flashcards',
            '/journal',
            '/benchmarks',
            '/search',
            '/profile',
            '/profile/avatar',
            '/sscasn/certificate',
        ];

        foreach ($privateGetRoutes as $route) {
            $this->get($route)->assertRedirect('/login');
        }

        $this->post('/practice/quiz', [])->assertRedirect('/login');
        $this->post('/journal', [])->assertRedirect('/login');
        $this->post('/notes', [])->assertRedirect('/login');
        $this->post('/benchmarks/sync', [])->assertRedirect('/login');
        $this->post('/benchmarks/upload', [])->assertRedirect('/login');
    }

    public function test_public_registration_is_blocked_when_disabled(): void
    {
        config(['prakom.allow_public_registration' => false]);

        $this->get('/register')->assertStatus(403);

        $this->post('/register', [
            'name' => 'Penyusup',
            'email' => 'intruder@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertStatus(403);

        $this->assertDatabaseMissing('users', ['email' => 'intruder@example.com']);
    }

    public function test_seeded_user_maulana_rizki_and_private_assets(): void
    {
        Storage::fake('local');
        $this->seed();

        $user = User::where('email', 'prakom@bps.local')->firstOrFail();
        $profile = $user->studyProfile;

        $this->assertSame('Maulana Rizki', $user->name);
        $this->assertNotNull($profile);
        $this->assertSame(433, $profile->skdTotal());
        $this->assertSame('0C17B74204DEB0EEB9780E75891A7881', $profile->skd_2024_cert_no);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Progres 6 Pokok Materi SKB CAT')
            ->assertSee('Maulana Rizki')
            ->assertSee('Badan Pusat Statistik');

        $this->actingAs($user)
            ->get('/topics')
            ->assertOk()
            ->assertSee('1. IT Enterprise')
            ->assertSee('2. Manajemen Layanan TI')
            ->assertSee('3. Pengelolaan Data')
            ->assertSee('4. Manajemen Risiko TI')
            ->assertSee('5. Infrastruktur TI')
            ->assertSee('6. Sistem Informasi dan Multimedia')
            ->assertDontSee('SKB Tambahan');

        $this->actingAs($user)->get('/profile/avatar')->assertOk();
        $this->actingAs($user)->get('/sscasn/certificate')->assertOk();
    }

    public function test_skd_2024_validator_and_bps_final_score_projection(): void
    {
        Storage::fake('local');
        $this->seed();

        $user = User::where('email', 'prakom@bps.local')->firstOrFail();

        $this->actingAs($user)
            ->put('/sscasn/profile', [
                'skd_2024_twk' => 110,
                'skd_2024_tiu' => 145,
                'skd_2024_tkp' => 195,
                'skd_2024_participant_no' => '2430012011000404',
                'skd_2024_cert_no' => 'CERT-JATIM-2024',
                'skd_2024_exam_date' => '2024-10-19',
                'use_skd_2024' => '1',
                'nik_verified' => '1',
                'education_level_verified' => '1',
                'sscasn_status' => 'verified_pass',
                'target_skb_cat' => 85,
                'notes' => 'Simulasi target kelulusan BPS Kanreg Jatim (Full CAT BKN).',
            ])
            ->assertRedirect();

        $profile = $user->studyProfile()->firstOrFail()->fresh();

        $this->assertSame(450, $profile->skdTotal());
        $this->assertTrue($profile->passesPassingGrade2026());
        $this->assertTrue($profile->isEligibleForSkd2024Reuse());

        $projection = $profile->projectedFinalScore();

        $this->assertSame(81.82, $projection['skd_100']);
        $this->assertSame(32.73, $projection['skd_weighted']);
        $this->assertSame(51.0, $projection['skb_cat_weighted']);
        $this->assertSame(85.0, $projection['target_skb_cat']);
        $this->assertSame(83.73, $projection['total_final']);
    }

    public function test_resource_upload_link_stream_bookmark_and_subtopic_update(): void
    {
        Storage::fake('local');
        $this->seed();

        $user = User::where('email', 'prakom@bps.local')->firstOrFail();
        $topic1 = Topic::where('code', 'PRAKOM-01')->firstOrFail();
        $topic3 = Topic::where('code', 'PRAKOM-03')->firstOrFail();
        $subtopic = Subtopic::where('topic_id', $topic1->id)->firstOrFail();

        $pdfFile = UploadedFile::fake()->create('modul-arsitektur-spbe.pdf', 120, 'application/pdf');

        $this->actingAs($user)
            ->post('/resources', [
                'topic_id' => $topic1->id,
                'subtopic_id' => $subtopic->id,
                'title' => 'Modul Arsitektur SPBE Uji',
                'description' => 'Lampiran pengujian upload PDF.',
                'type' => 'pdf',
                'priority_tier' => 'skb_core',
                'file' => $pdfFile,
            ])
            ->assertRedirect();

        $uploadedResource = Resource::where('title', 'Modul Arsitektur SPBE Uji')->firstOrFail();
        Storage::disk('local')->assertExists($uploadedResource->file_path);

        $this->actingAs($user)
            ->post('/resources', [
                'topic_id' => $topic3->id,
                'title' => 'Dokumentasi Resmi PostgreSQL Uji',
                'type' => 'link',
                'priority_tier' => 'skb_core',
                'external_url' => 'https://www.postgresql.org/docs/current/',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('resources', [
            'topic_id' => $topic3->id,
            'title' => 'Dokumentasi Resmi PostgreSQL Uji',
            'type' => 'link',
        ]);

        $this->actingAs($user)->get("/resources/{$uploadedResource->id}/stream")->assertOk();
        $this->actingAs($user)->get("/resources/{$uploadedResource->id}/download")->assertOk();

        $this->actingAs($user)
            ->patchJson("/resources/{$uploadedResource->id}/page", ['last_page' => 17])
            ->assertOk()
            ->assertJson(['ok' => true, 'last_page' => 17]);

        $this->actingAs($user)
            ->post("/resources/{$uploadedResource->id}/toggle-read")
            ->assertRedirect();

        $this->assertSame(17, $uploadedResource->fresh()->last_page);
        $this->assertTrue($uploadedResource->fresh()->is_read);

        $this->actingAs($user)
            ->put("/subtopics/{$subtopic->id}", [
                'mastery_status' => 'understood',
                'confidence_score' => 4,
                'key_points_text' => "TOGAF ADM\nCOBIT 2019\nPerpres 132/2022",
            ])
            ->assertRedirect();

        $freshSubtopic = $subtopic->fresh();
        $this->assertSame('understood', $freshSubtopic->mastery_status);
        $this->assertSame(4, $freshSubtopic->confidence_score);
        $this->assertSame(['TOGAF ADM', 'COBIT 2019', 'Perpres 132/2022'], $freshSubtopic->key_points);
    }

    public function test_cat_quiz_submission_grades_and_persists_attempt(): void
    {
        Storage::fake('local');
        $this->seed();

        $user = User::where('email', 'prakom@bps.local')->firstOrFail();
        $topic = Topic::where('code', 'PRAKOM-01')->firstOrFail();
        $questions = Question::where('topic_id', $topic->id)
            ->where('q_type', 'mcq')
            ->take(5)
            ->get();

        $this->assertCount(5, $questions);

        $answers = [];
        foreach ($questions as $index => $question) {
            $answers[$question->id] = $index < 4
                ? $question->correct_answer
                : ($question->correct_answer === 'A' ? 'B' : 'A');
        }

        $this->actingAs($user)
            ->post('/practice/quiz', [
                'question_ids' => $questions->pluck('id')->all(),
                'answers' => $answers,
                'topic_id' => $topic->id,
                'mode' => 'practice',
                'elapsed_seconds' => 180,
            ])
            ->assertOk()
            ->assertViewIs('practice.result');

        $attempt = QuestionAttempt::where('user_id', $user->id)->latest('id')->firstOrFail();

        $this->assertSame(5, $attempt->total_questions);
        $this->assertSame(4, $attempt->correct_count);
        $this->assertEquals(80.0, (float) $attempt->score);
        $this->assertCount(1, $attempt->wrong_question_ids_json);
    }

    public function test_practice_log_attempt_shows_questions_explanations_and_reference_links(): void
    {
        Storage::fake('local');
        $this->seed();

        $user = User::where('email', 'prakom@bps.local')->firstOrFail();
        $otherUser = User::factory()->create();
        $topic = Topic::where('code', 'PRAKOM-01')->firstOrFail();
        $questions = Question::where('topic_id', $topic->id)
            ->where('q_type', 'mcq')
            ->take(5)
            ->get();

        $this->assertCount(5, $questions);

        // 3 benar, 1 salah, 1 tidak dijawab (kosong)
        $answers = [];
        foreach ($questions as $index => $question) {
            if ($index < 3) {
                $answers[$question->id] = $question->correct_answer;
            } elseif ($index === 3) {
                $answers[$question->id] = $question->correct_answer === 'A' ? 'B' : 'A';
            }
        }

        $this->actingAs($user)
            ->post('/practice/quiz', [
                'question_ids' => $questions->pluck('id')->all(),
                'answers' => $answers,
                'topic_id' => $topic->id,
                'mode' => 'practice',
                'elapsed_seconds' => 245,
            ])
            ->assertOk()
            ->assertViewIs('practice.result');

        $attempt = QuestionAttempt::where('user_id', $user->id)->latest('id')->firstOrFail();

        $this->actingAs($user)
            ->get('/practice')
            ->assertOk()
            ->assertSee(route('practice.attempts.show', $attempt))
            ->assertSee('Pembahasan →');

        $detailResponse = $this->actingAs($user)
            ->get(route('practice.attempts.show', $attempt))
            ->assertOk()
            ->assertViewIs('practice.result')
            ->assertSee('Log Tes')
            ->assertSee('Soal Nomor 1')
            ->assertSee('Pembahasan Nomor 1')
            ->assertSee('Daftar Nomor Soal')
            ->assertSee('Pokok Materi / Kategori Soal')
            ->assertSee('Evaluasi Kesalahan')
            ->assertSee('Pembahasan Mendetail')
            ->assertSee('Referensi &amp; Modul untuk Belajar Lebih Dalam', false)
            ->assertSee('belum Anda jawab', false)
            ->assertSee('Buka Rangkuman &amp; Catatan', false);

        foreach ($questions as $question) {
            $detailResponse->assertSee($question->stem, false);
        }

        $this->actingAs($otherUser)
            ->get(route('practice.attempts.show', $attempt))
            ->assertForbidden();
    }

    public function test_secondary_study_flows_and_search(): void
    {
        Storage::fake('local');
        $this->seed();

        $user = User::where('email', 'prakom@bps.local')->firstOrFail();
        $topic = Topic::where('code', 'PRAKOM-01')->firstOrFail();
        $subtopic = Subtopic::where('topic_id', $topic->id)->firstOrFail();
        $checklist = AdminChecklist::firstOrFail();
        $flashcard = Question::where('q_type', 'flashcard')->firstOrFail();

        $this->actingAs($user)->get("/topics/{$topic->slug}")->assertOk()->assertSee('IT Enterprise');
        $this->actingAs($user)->get("/study/{$subtopic->id}")->assertOk()->assertSee($subtopic->title);
        $this->actingAs($user)->get('/resources')->assertOk()->assertSee('Bank PDF');
        $this->actingAs($user)->get('/sscasn')->assertOk()->assertSee('Validator SKD 2024');
        $this->actingAs($user)
            ->get('/practice')
            ->assertOk()
            ->assertSee('Strategi Ujian SKB 100% CAT BKN')
            ->assertSee('Log Tes')
            ->assertDontSee('Simulasi Wawancara (Metode STAR)');
        $this->actingAs($user)->get('/practice/flashcards')->assertOk();
        $this->actingAs($user)->get('/journal')->assertOk();
        $this->actingAs($user)->get('/profile')->assertOk()->assertSee('Maulana Rizki');

        $this->actingAs($user)
            ->get('/search?q=TOGAF')
            ->assertOk()
            ->assertSee('IT Enterprise');

        $this->actingAs($user)
            ->post('/notes', [
                'subtopic_id' => $subtopic->id,
                'title' => 'Catatan Arsitektur SPBE',
                'content_md' => 'Fokus pada 6 domain Arsitektur SPBE Nasional.',
                'is_pinned' => '1',
            ])
            ->assertRedirect();

        $note = StudyNote::where('title', 'Catatan Arsitektur SPBE')->firstOrFail();
        $this->assertTrue($note->is_pinned);

        $this->actingAs($user)->post("/notes/{$note->id}/toggle-pin")->assertRedirect();
        $this->assertFalse($note->fresh()->is_pinned);

        $initialCompleted = $checklist->is_completed;
        $this->actingAs($user)->post("/sscasn/checklists/{$checklist->id}/toggle")->assertRedirect();
        $this->assertSame(! $initialCompleted, $checklist->fresh()->is_completed);

        $this->actingAs($user)
            ->post("/practice/flashcards/{$flashcard->id}/rate", ['confidence' => 2])
            ->assertRedirect();
        $this->assertSame(2, $flashcard->fresh()->flashcard_confidence);

        $this->actingAs($user)
            ->post('/journal', [
                'topic_id' => $topic->id,
                'studied_on' => now()->toDateString(),
                'duration_minutes' => 90,
                'confidence_after' => 4,
                'reflection_note' => 'Membahas TOGAF ADM & Perpres 132/2022.',
            ])
            ->assertRedirect();

        $this->assertSame(1, StudySession::where('user_id', $user->id)->count());
    }

    public function test_six_full_skb_sessions_have_100_unique_questions_diagnostics_and_retry_wrong(): void
    {
        Storage::fake('local');
        $this->seed();

        $user = User::where('email', 'prakom@bps.local')->firstOrFail();
        $allStems = collect();
        $sessionPacks = array_keys(config('prakom.session_packs', []));

        $this->assertSame(['session_1', 'session_2', 'session_3', 'session_4', 'session_5', 'session_6', 'session_7', 'session_8', 'session_9'], $sessionPacks);

        $this->actingAs($user)
            ->get('/practice')
            ->assertOk()
            ->assertSee('Simulasi SKB Pranata Komputer (900+ Soal)')
            ->assertSee('Sesi 4: Simulasi Full #4')
            ->assertSee('Sesi 5: Simulasi Full #5')
            ->assertSee('Sesi 6: Simulasi Full #6')
            ->assertSee('Sesi 7: Simulasi CPNS 2024 #1')
            ->assertSee('Sesi 8: Simulasi CPNS 2024 #2')
            ->assertSee('Sesi 9: Simulasi CPNS 2024 #3')
            ->assertSee('bg-blue-600', false)
            ->assertDontSee('bg-indigo-600', false);

        foreach ($sessionPacks as $pack) {
            $response = $this->actingAs($user)->get("/practice/quiz?session_pack={$pack}");
            $response->assertOk();

            $questions = $response->viewData('questions');
            $this->assertCount(100, $questions, "Paket {$pack} harus berisi tepat 100 soal unik.");
            $this->assertSame(100, $questions->pluck('stem')->unique()->count());

            $allStems = $allStems->merge($questions->pluck('stem'));
        }

        $this->assertSame(900, $allStems->unique()->count(), 'Total 900 soal di 9 sesi harus semuanya unik.');

        $topicRisk = Topic::where('code', 'PRAKOM-04')->firstOrFail();
        $session1Questions = Question::where('q_type', 'mcq')
            ->where('session_pack', 'session_1')
            ->get();

        $riskSeen = 0;
        $answers = [];
        $expectedWrongIds = [];

        foreach ($session1Questions as $question) {
            if ($question->topic_id === $topicRisk->id) {
                $riskSeen++;
                // Buat 20% benar pada PRAKOM-04 (mis. benar 3 dari 15 atau hanya kelipatan ke-5)
                $shouldBeCorrect = ($riskSeen % 5) === 0;
                if ($shouldBeCorrect) {
                    $answers[$question->id] = $question->correct_answer;
                } else {
                    $answers[$question->id] = $question->correct_answer === 'A' ? 'B' : 'A';
                    $expectedWrongIds[] = $question->id;
                }
            } else {
                $answers[$question->id] = $question->correct_answer;
            }
        }

        $this->actingAs($user)
            ->post('/practice/quiz', [
                'question_ids' => $session1Questions->pluck('id')->all(),
                'answers' => $answers,
                'session_pack' => 'session_1',
                'mode' => 'cat_simulation',
                'elapsed_seconds' => 3600,
            ])
            ->assertOk()
            ->assertViewIs('practice.result');

        $diagnostics = app(DiagnosticService::class)->analyzeForUser($user);
        $riskDiag = $diagnostics['topic_diagnostics']->firstWhere('code', 'PRAKOM-04');

        $this->assertNotNull($riskDiag);
        $this->assertSame('red', $riskDiag['zone']);
        $this->assertLessThan(30, $riskDiag['accuracy']);
        $this->assertContains('PRAKOM-04', $diagnostics['weak_topics']->pluck('code')->all());
        $this->assertSameSize($expectedWrongIds, $diagnostics['wrong_question_ids']);

        $retryResponse = $this->actingAs($user)->get('/practice/quiz?retry_wrong=1');
        $retryResponse->assertOk();
        $retryQuestions = $retryResponse->viewData('questions');

        $this->assertCount(count($expectedWrongIds), $retryQuestions);
        $this->assertEqualsCanonicalizing($expectedWrongIds, $retryQuestions->pluck('id')->all());
    }

    public function test_advanced_sessions_4_to_6_enforce_anti_guessing_balance_and_full_option_explanations(): void
    {
        Storage::fake('local');
        $this->seed();

        $user = User::where('email', 'prakom@bps.local')->firstOrFail();

        foreach (['session_4', 'session_5', 'session_6'] as $pack) {
            $questions = Question::where('q_type', 'mcq')
                ->where('session_pack', $pack)
                ->get();

            $this->assertCount(100, $questions, "{$pack} wajib berisi tepat 100 soal.");

            $keyCounts = $questions->countBy('correct_answer')->all();
            foreach (['A', 'B', 'C', 'D', 'E'] as $letter) {
                $this->assertSame(20, $keyCounts[$letter] ?? 0, "{$pack} kunci {$letter} wajib tepat 20 soal.");
            }

            $this->assertSame(0, $questions->where('difficulty', 'mudah')->count(), "{$pack} tidak boleh berisi soal mudah.");

            foreach ($questions as $question) {
                $options = $question->options ?? [];
                $this->assertSame(['A', 'B', 'C', 'D', 'E'], array_keys($options));

                $lengths = array_map(fn (string $text): int => mb_strlen(trim($text)), $options);
                $correctLen = $lengths[$question->correct_answer];
                $wrongLens = array_values(array_diff_key($lengths, [$question->correct_answer => true]));
                $avgWrongLen = array_sum($wrongLens) / count($wrongLens);

                $this->assertLessThanOrEqual(
                    1.28,
                    $correctLen / max(1, $avgWrongLen),
                    "{$pack} soal ID {$question->id} memiliki bias panjang opsi benar."
                );

                $explanation = (string) $question->explanation_md;
                $this->assertStringContainsString('Analisis Jawaban Benar', $explanation);
                $this->assertStringContainsString('Mengapa Opsi Lain Salah', $explanation);
                $this->assertStringContainsString('Poin Kunci', $explanation);

                foreach (['A', 'B', 'C', 'D', 'E'] as $letter) {
                    if ($letter !== $question->correct_answer) {
                        $this->assertStringContainsString("Opsi {$letter}", $explanation);
                    }
                }
            }
        }

        // Verifikasi drill per topik default memprioritaskan soal HOTS & CPNS 2024 (Sesi 4-9)
        $topic1 = Topic::where('code', 'PRAKOM-01')->firstOrFail();
        $topicDrillResponse = $this->actingAs($user)->get("/practice/quiz?topic_id={$topic1->id}");
        $topicDrillResponse->assertOk();
        $drillQuestions = $topicDrillResponse->viewData('questions');
        $this->assertCount(35, $drillQuestions);
        $this->assertSame(
            0,
            $drillQuestions->reject(fn (Question $q) => in_array($q->session_pack, ['session_4', 'session_5', 'session_6', 'session_7', 'session_8', 'session_9'], true))->count()
        );

        // Verifikasi pengerjaan & Log Tes pada Sesi 5 menampilkan pembahasan lengkap & terdeteksi DiagnosticService
        $this->actingAs($user)
            ->get('/practice/quiz?session_pack=session_5')
            ->assertOk()
            ->assertSee('CAT BKN')
            ->assertDontSee('x-text="current.difficulty"', false);

        $session5Sample = Question::where('q_type', 'mcq')
            ->where('session_pack', 'session_5')
            ->take(5)
            ->get();

        $answers = [];
        foreach ($session5Sample as $idx => $q) {
            $answers[$q->id] = $idx === 0 ? ($q->correct_answer === 'A' ? 'B' : 'A') : $q->correct_answer;
        }

        $this->actingAs($user)
            ->post('/practice/quiz', [
                'question_ids' => $session5Sample->pluck('id')->all(),
                'answers' => $answers,
                'session_pack' => 'session_5',
                'mode' => 'cat_simulation',
                'elapsed_seconds' => 420,
            ])
            ->assertOk()
            ->assertSee('Pembahasan Mendetail')
            ->assertSee('Mengapa Opsi Lain Salah:');

        $diagnostics = app(DiagnosticService::class)->analyzeForUser($user);
        $this->assertSame(1, $diagnostics['session_stats']['session_5']['attempts']);
        $this->assertSame(80.0, (float) $diagnostics['session_stats']['session_5']['latest_score']);

        // Simulasikan soal usang tak terpakai di session_6 dibersihkan saat re-seed BankSoalAdvancedSeeder
        Question::create([
            'topic_id' => $topic1->id,
            'q_type' => 'mcq',
            'session_pack' => 'session_6',
            'stem' => 'Stem usang simulasi prune Sesi 6 yang tidak terpakai.',
            'options' => ['A' => 'A', 'B' => 'B', 'C' => 'C', 'D' => 'D', 'E' => 'E'],
            'correct_answer' => 'A',
            'difficulty' => 'sulit',
        ]);
        $this->assertSame(101, Question::where('q_type', 'mcq')->where('session_pack', 'session_6')->count());

        $this->seed(BankSoalAdvancedSeeder::class);
        $this->assertSame(100, Question::where('q_type', 'mcq')->where('session_pack', 'session_6')->count());
    }

    public function test_selection_benchmarks_seeded_filtered_and_synced_cleanly(): void
    {
        Storage::fake('local');
        $this->seed();

        $user = User::where('email', 'prakom@bps.local')->firstOrFail();

        $this->assertSame(41, SelectionBenchmark::count());
        $this->assertSame(
            0,
            SelectionBenchmark::where('formation_name', '!=', 'PRANATA KOMPUTER AHLI PERTAMA')->count()
        );

        $this->actingAs($user)
            ->get('/benchmarks')
            ->assertOk()
            ->assertSee('Benchmark & Perankingan SKD + SKB CAT')
            ->assertSee('Target Motivasi #1 SKD+CAT')
            ->assertSee('MAULANA NURHENDRONOTO')
            ->assertSee('71.982')
            ->assertSee('Maulana Rizki (ANDA)')
            ->assertSee('SKD-ONLY')
            ->assertSee('Badan Kepegawaian Negara')
            ->assertSee('Kementerian Pendayagunaan Aparatur Negara dan Reformasi Birokrasi')
            ->assertSee('Pemerintah Provinsi Jawa Timur')
            ->assertSee('BENNO PUTRA SITINJAK')
            ->assertDontSee('PRANATA KOMPUTER TERAMPIL');

        $this->actingAs($user)
            ->get('/benchmarks?institution='.urlencode('Pemerintah Provinsi Jawa Timur').'&status_group=passed')
            ->assertOk()
            ->assertSee('ARIB RAHMAN SUTRISNA')
            ->assertDontSee('MUHAMMAD BHUWANA PUTRA');

        $this->actingAs($user)
            ->get('/benchmarks?q=ELDY+KURNIADI')
            ->assertOk()
            ->assertSee('56.873')
            ->assertSee('(PDF: 57.223)');

        QuestionAttempt::create([
            'user_id' => $user->id,
            'mode' => 'cat_simulation',
            'session_pack' => 'session_1',
            'total_questions' => 100,
            'correct_count' => 75,
            'score' => 75.00,
            'duration_seconds' => 3600,
        ]);

        $this->actingAs($user)
            ->get('/benchmarks')
            ->assertOk()
            ->assertSee('SIMULASI')
            ->assertSee('Maulana Rizki (ANDA)')
            ->assertSee('76.491')
            ->assertSee('MAULANA NURHENDRONOTO')
            ->assertSee('+4.509');

        $this->actingAs($user)
            ->post('/benchmarks/sync')
            ->assertRedirect();

        $this->assertSame(41, SelectionBenchmark::count());
    }

    public function test_enriched_curriculum_renders_complete_topics_and_navigation(): void
    {
        $this->seed();

        $user = User::where('email', 'prakom@bps.local')->firstOrFail();

        $this->assertSame(7, Topic::count());
        $this->assertSame(20, Subtopic::count());

        $enterprise = Topic::where('code', 'PRAKOM-01')->firstOrFail();
        $this->assertCount(3, $enterprise->subtopics);

        $firstSubtopic = $enterprise->subtopics()->orderBy('sort_order')->firstOrFail();
        $firstSubtopic->update([
            'mastery_status' => 'dikuasai',
            'confidence_score' => 95,
        ]);

        // Re-running CurriculumSeeder must refresh content cleanly without resetting user progress
        $this->seed(CurriculumSeeder::class);

        $firstSubtopic->refresh();
        $this->assertSame('dikuasai', $firstSubtopic->mastery_status);
        $this->assertSame(95, $firstSubtopic->confidence_score);
        $this->assertSame(7, Topic::count());
        $this->assertSame(20, Subtopic::count());

        // Zero raw LaTeX dollar-sign markers anywhere in topic/subtopic Markdown
        foreach (Topic::all() as $topic) {
            $this->assertSame(0, substr_count($topic->summary_md, '$'), "Unexpected '$' in {$topic->code} summary_md");
        }
        foreach (Subtopic::all() as $subtopic) {
            $this->assertGreaterThanOrEqual(8, count($subtopic->key_points ?? []), "Expected >= 8 key points on {$subtopic->slug}");
            $this->assertSame(0, substr_count($subtopic->summary_md.$subtopic->detail_md, '$'), "Unexpected '$' in {$subtopic->slug}");
        }

        // Verify enriched Rangkuman Inti, rendered tables, Quick Jump bar, and Latihan HOTS Topik button
        $this->actingAs($user)
            ->get('/topics/it-enterprise')
            ->assertOk()
            ->assertSee('Latihan HOTS Topik')
            ->assertSee('Loncat ke Bagian')
            ->assertSee('id="subtopic-1"', false)
            ->assertSee('id="subtopic-3"', false)
            ->assertSee('<table>', false)
            ->assertSee('Studi Kasus, Kalkulasi Investasi');

        $this->actingAs($user)
            ->get('/topics/infrastruktur-ti')
            ->assertOk()
            ->assertSee('Peta Konsep Infrastruktur TI')
            ->assertSee('Studi Kasus VLSM, Route Summarization, LPM, RAID IOPS');

        $this->actingAs($user)
            ->get('/topics/bekal-jf-pranata-komputer-bps-2027')
            ->assertOk()
            ->assertSee('id="subtopic-2"', false)
            ->assertSee('Matriks Kewenangan Ahli Pertama');

        // Verify Split-View renders sibling subtopic switcher pills cleanly
        $infraTopic = Topic::where('code', 'PRAKOM-05')->firstOrFail();
        $infraSub1 = $infraTopic->subtopics()->orderBy('sort_order')->firstOrFail();
        $infraSub3 = $infraTopic->subtopics()->orderByDesc('sort_order')->firstOrFail();

        $this->actingAs($user)
            ->get("/study/{$infraSub1->id}")
            ->assertOk()
            ->assertSee(route('subtopics.study', $infraSub3), false)
            ->assertSee($infraSub3->title);
    }

    public function test_cpns_2024_sessions_7_to_9_enforce_proportional_blueprint_and_authentic_cat_mode(): void
    {
        Storage::fake('local');
        $this->seed();

        $user = User::where('email', 'prakom@bps.local')->firstOrFail();
        $expectedTopicDistribution = [
            'PRAKOM-01' => 16,
            'PRAKOM-02' => 16,
            'PRAKOM-03' => 18,
            'PRAKOM-04' => 16,
            'PRAKOM-05' => 17,
            'PRAKOM-06' => 17,
        ];

        $topicCodesById = Topic::pluck('code', 'id')->all();

        foreach (['session_7', 'session_8', 'session_9'] as $pack) {
            $questions = Question::where('q_type', 'mcq')
                ->where('session_pack', $pack)
                ->get();

            $this->assertCount(100, $questions, "{$pack} wajib berisi tepat 100 soal.");

            // Proporsi 6 Pokok Materi tepat (16, 16, 18, 16, 17, 17)
            $topicCounts = [];
            foreach ($questions as $q) {
                $code = $topicCodesById[$q->topic_id] ?? 'UNKNOWN';
                $topicCounts[$code] = ($topicCounts[$code] ?? 0) + 1;
            }
            foreach ($expectedTopicDistribution as $code => $expectedCount) {
                $this->assertSame($expectedCount, $topicCounts[$code] ?? 0, "{$pack} topik {$code} harus tepat {$expectedCount} soal.");
            }

            // Proporsi kesulitan seimbang standar CAT BKN: 25 mudah, 50 sedang, 25 sulit
            $this->assertSame(25, $questions->where('difficulty', 'mudah')->count(), "{$pack} wajib 25 soal mudah.");
            $this->assertSame(50, $questions->where('difficulty', 'sedang')->count(), "{$pack} wajib 50 soal sedang.");
            $this->assertSame(25, $questions->where('difficulty', 'sulit')->count(), "{$pack} wajib 25 soal sulit.");

            // Distribusi kunci jawaban tepat 20 per opsi A-E
            $keyCounts = $questions->countBy('correct_answer')->all();
            foreach (['A', 'B', 'C', 'D', 'E'] as $letter) {
                $this->assertSame(20, $keyCounts[$letter] ?? 0, "{$pack} kunci {$letter} wajib tepat 20 soal.");
            }

            foreach ($questions as $question) {
                $options = $question->options ?? [];
                $this->assertSame(['A', 'B', 'C', 'D', 'E'], array_keys($options));

                $lengths = array_map(fn (string $text): int => mb_strlen(trim($text)), $options);
                $correctLen = $lengths[$question->correct_answer];
                $wrongLens = array_values(array_diff_key($lengths, [$question->correct_answer => true]));
                $avgWrongLen = array_sum($wrongLens) / count($wrongLens);

                $this->assertLessThanOrEqual(
                    1.28,
                    $correctLen / max(1, $avgWrongLen),
                    "{$pack} soal ID {$question->id} memiliki bias panjang opsi benar."
                );

                $this->assertSame(0, substr_count($question->stem.$question->explanation_md.implode(' ', $options), '$'));

                $explanation = (string) $question->explanation_md;
                $this->assertStringContainsString('Analisis Jawaban Benar', $explanation);
                $this->assertStringContainsString('Mengapa Opsi Lain Salah', $explanation);
                $this->assertStringContainsString('Poin Kunci', $explanation);

                foreach (['A', 'B', 'C', 'D', 'E'] as $letter) {
                    if ($letter !== $question->correct_answer) {
                        $this->assertStringContainsString("Opsi {$letter}", $explanation);
                    }
                }
            }

            // Verifikasi Simulasi CAT BKN: urutan diacak lintas 6 Pokok Materi & mode tanpa bocoran topik
            $quizResponse = $this->actingAs($user)
                ->get("/practice/quiz?session_pack={$pack}")
                ->assertOk()
                ->assertSee('Simulasi Standar CAT BKN')
                ->assertSee('Hint Materi');

            $orderedQuestions = $quizResponse->viewData('questions');
            $this->assertCount(100, $orderedQuestions);
            $this->assertTrue((bool) $quizResponse->viewData('authenticCatMode'));
            $firstSixTopicCount = $orderedQuestions->take(6)->pluck('topic_id')->unique()->count();
            $this->assertGreaterThanOrEqual(5, $firstSixTopicCount, "{$pack} harus menyilang lintas topik sejak 6 soal pertama.");
        }

        // Uji submit dan Log Tes Sesi 7 serta prune seeder
        $session7Sample = Question::where('q_type', 'mcq')
            ->where('session_pack', 'session_7')
            ->take(5)
            ->get();

        $answers = [];
        foreach ($session7Sample as $idx => $q) {
            $answers[$q->id] = $idx === 0 ? ($q->correct_answer === 'A' ? 'B' : 'A') : $q->correct_answer;
        }

        $this->actingAs($user)
            ->post('/practice/quiz', [
                'question_ids' => $session7Sample->pluck('id')->all(),
                'answers' => $answers,
                'session_pack' => 'session_7',
                'mode' => 'cat_simulation',
                'elapsed_seconds' => 300,
            ])
            ->assertOk()
            ->assertSee('Simulasi Full #7')
            ->assertSee('Pembahasan Mendetail');

        $diagnostics = app(DiagnosticService::class)->analyzeForUser($user);
        $this->assertSame(1, $diagnostics['session_stats']['session_7']['attempts']);

        $topic1 = Topic::where('code', 'PRAKOM-01')->firstOrFail();
        Question::create([
            'topic_id' => $topic1->id,
            'q_type' => 'mcq',
            'session_pack' => 'session_9',
            'stem' => 'Stem usang simulasi prune Sesi 9 yang tidak terpakai.',
            'options' => ['A' => 'A', 'B' => 'B', 'C' => 'C', 'D' => 'D', 'E' => 'E'],
            'correct_answer' => 'A',
            'difficulty' => 'sedang',
        ]);
        $this->assertSame(101, Question::where('q_type', 'mcq')->where('session_pack', 'session_9')->count());

        $this->seed(BankSoalCpns2024Seeder::class);
        $this->assertSame(100, Question::where('q_type', 'mcq')->where('session_pack', 'session_9')->count());
    }
}
