<?php

namespace App\Http\Controllers;

use App\Models\QuestionAttempt;
use App\Models\SelectionBenchmark;
use App\Services\BenchmarkScannerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BenchmarkController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $profile = $user->studyProfile;

        $institution = trim((string) $request->query('institution'));
        $formationType = trim((string) $request->query('formation_type'));
        $statusGroup = trim((string) $request->query('status_group', 'all'));
        $catScope = trim((string) $request->query('cat_scope', $institution !== '' ? 'all' : 'explicit_cat'));
        $sort = trim((string) $request->query('sort', 'final_desc'));
        $q = trim((string) $request->query('q'));

        $allRows = SelectionBenchmark::all();

        // Nilai simulasi SKB terakhir dari log (utamakan mode cat_simulation, fallback ke attempt terakhir apa saja)
        $latestAttempt = $user->questionAttempts()
            ->where('mode', 'cat_simulation')
            ->orderByDesc('id')
            ->first()
            ?? $user->questionAttempts()->orderByDesc('id')->first();

        $userStats = $this->buildUserComparisonStats($user->name, $profile, $latestAttempt);

        // Kelompok peserta dengan rincian SKB CAT murni eksplisit (tanpa Psikotes/Praktik/Wawancara)
        $explicitCatRows = $allRows->filter(fn (SelectionBenchmark $r) => $r->hasExplicitCatScore())->values();
        $passedCatRows = $explicitCatRows->where('is_passed', true)->values();

        $topCatCompetitor = $explicitCatRows
            ->sortByDesc(fn (SelectionBenchmark $r) => $r->catOnlyFinalScore() ?? 0.0)
            ->first();

        $topPassedCatCompetitor = $passedCatRows
            ->sortByDesc(fn (SelectionBenchmark $r) => $r->catOnlyFinalScore() ?? 0.0)
            ->first()
            ?? $topCatCompetitor;

        $topCatScore = $topPassedCatCompetitor?->catOnlyFinalScore();
        $userStats['gap_to_top'] = $topCatScore !== null ? round($userStats['final_score'] - $topCatScore, 3) : null;
        $userStats['needed_skb_for_top'] = $topCatScore !== null
            ? round(max(0.0, ($topCatScore - $userStats['skd_weighted']) / 0.60), 2)
            : null;

        // Posisi ranking user dibandingkan seluruh peserta SKB CAT murni
        $betterThanUser = $explicitCatRows
            ->filter(fn (SelectionBenchmark $r) => ($r->catOnlyFinalScore() ?? 0.0) > $userStats['final_score'])
            ->count();
        $userStats['cat_rank'] = $betterThanUser + 1;
        $userStats['cat_pool_count'] = $explicitCatRows->count() + 1;

        $overallCatStats = [
            'total' => $explicitCatRows->count(),
            'institutions_count' => $explicitCatRows->pluck('institution')->unique()->count(),
            'all_institutions_count' => $allRows->pluck('institution')->unique()->count(),
            'passed_count' => $passedCatRows->count(),
            'min_passed_final' => $passedCatRows->isNotEmpty() ? round((float) $passedCatRows->min(fn ($r) => $r->catOnlyFinalScore()), 3) : null,
            'avg_passed_final' => $passedCatRows->isNotEmpty() ? round((float) $passedCatRows->avg(fn ($r) => $r->catOnlyFinalScore()), 3) : null,
            'max_passed_final' => $topCatScore,
            'avg_passed_skd' => $passedCatRows->isNotEmpty() ? round((float) $passedCatRows->avg('skd_total'), 1) : null,
            'avg_passed_skb_cat' => $passedCatRows->isNotEmpty() ? round((float) $passedCatRows->avg(fn ($r) => $r->explicitCatScale100()), 2) : null,
        ];

        $institutionSummaries = $allRows
            ->groupBy('institution')
            ->map(function (Collection $group, string $instName): array {
                $passed = $group->where('is_passed', true);
                $hasCat = $group->contains(fn (SelectionBenchmark $r) => $r->hasExplicitCatScore());

                return [
                    'institution' => $instName,
                    'has_explicit_cat' => $hasCat,
                    'total' => $group->count(),
                    'passed_count' => $passed->count(),
                    'min_passed_final' => $passed->isNotEmpty() ? round((float) $passed->min(fn ($r) => $r->comparableFinalScore()), 3) : null,
                    'max_passed_final' => $passed->isNotEmpty() ? round((float) $passed->max(fn ($r) => $r->comparableFinalScore()), 3) : null,
                    'avg_passed_skd' => $passed->isNotEmpty() ? round((float) $passed->avg('skd_total'), 1) : null,
                    'avg_passed_skb' => $passed->isNotEmpty() ? round((float) $passed->avg(fn ($r) => $r->comparableSkb100()), 2) : null,
                    'avg_passed_final' => $passed->isNotEmpty() ? round((float) $passed->avg(fn ($r) => $r->comparableFinalScore()), 3) : null,
                    'source_files' => $group->pluck('source_file')->unique()->values()->all(),
                ];
            })
            ->sortByDesc('avg_passed_final')
            ->values();

        // Bangun daftar terintegrasi untuk perankingan (Peserta Instansi + Baris Anda)
        $scopedRows = $allRows
            ->when($catScope === 'explicit_cat', fn (Collection $col) => $col->filter(fn (SelectionBenchmark $r) => $r->hasExplicitCatScore()))
            ->when($institution !== '', fn (Collection $col) => $col->where('institution', $institution))
            ->when($formationType !== '', fn (Collection $col) => $col->where('formation_type', $formationType))
            ->when($statusGroup === 'passed', fn (Collection $col) => $col->where('is_passed', true))
            ->when($statusGroup === 'failed', fn (Collection $col) => $col->filter(fn (SelectionBenchmark $r) => ! $r->is_passed && $r->status_code !== 'TH'))
            ->when($statusGroup === 'absent', fn (Collection $col) => $col->where('status_code', 'TH'))
            ->when($q !== '', fn (Collection $col) => $col->filter(function (SelectionBenchmark $r) use ($q): bool {
                $needle = Str::lower($q);

                return str_contains(Str::lower($r->participant_name), $needle)
                    || str_contains(Str::lower($r->participant_no), $needle)
                    || str_contains(Str::lower((string) $r->location), $needle)
                    || str_contains(Str::lower((string) $r->education), $needle)
                    || str_contains(Str::lower($r->institution), $needle);
            }))
            ->map(fn (SelectionBenchmark $r) => [
                'is_user' => false,
                'has_explicit_cat' => $r->hasExplicitCatScore(),
                'institution' => $r->institution,
                'formation_name' => $r->formation_name,
                'location' => $r->location,
                'formation_type' => $r->formation_type,
                'participant_no' => $r->participant_no,
                'participant_name' => $r->participant_name,
                'education' => $r->education,
                'gpa' => $r->gpa,
                'twk' => $r->twk,
                'tiu' => $r->tiu,
                'tkp' => $r->tkp,
                'skd_total' => $r->skd_total,
                'skd_scale_100' => (float) $r->skd_scale_100,
                'skd_weighted' => (float) $r->skd_weighted,
                'skb_cat_100' => $r->comparableSkb100(),
                'skb_cat_weighted' => $r->comparableSkbWeighted(),
                'skb_breakdown' => $r->skb_breakdown_json ?? [],
                'official_final_score' => (float) $r->final_score,
                'cat_final_score' => $r->comparableFinalScore(),
                'status_code' => $r->status_code,
                'status_label' => $r->status_label,
                'status_badge_class' => $r->statusBadgeClass(),
                'is_passed' => $r->is_passed,
                'source_note' => $r->hasExplicitCatScore() ? 'SKB CAT Murni (60%)' : 'Rekap SKB Total (Sub-CAT tak dirinci PDF)',
            ])
            ->values();

        // Sisipkan baris "ANDA" dalam perankingan ketika tidak disaring keluar oleh filter spesifik kompetitor
        $shouldIncludeUser = $institution === ''
            && ($formationType === '' || $formationType === 'UMUM')
            && in_array($statusGroup, ['all', 'passed'], true)
            && ($q === '' || str_contains(Str::lower($user->name.' anda simulasi'), Str::lower($q)));

        if ($shouldIncludeUser) {
            $scopedRows->push([
                'is_user' => true,
                'has_explicit_cat' => true,
                'institution' => 'BPS Kanreg Jawa Timur (Target Anda)',
                'formation_name' => 'PRANATA KOMPUTER AHLI PERTAMA',
                'location' => $latestAttempt
                    ? 'Sumber SKB: '.($latestAttempt->session_pack ? 'Simulasi Full #'.str_replace('session_', '', $latestAttempt->session_pack) : ($latestAttempt->topic?->short_label ?? 'Latihan CAT')).' ('.$latestAttempt->created_at->format('d M Y H:i').')'
                    : 'Belum ada log simulasi SKB — Kerjakan Simulasi di menu Simulasi SKB',
                'formation_type' => 'UMUM',
                'participant_no' => $profile?->skd_2024_cert_no ?: 'SKD-2024',
                'participant_name' => $user->name.' (ANDA)',
                'education' => $profile?->education_major ?? 'S-1 / D-IV TI',
                'gpa' => null,
                'twk' => $userStats['twk'],
                'tiu' => $userStats['tiu'],
                'tkp' => $userStats['tkp'],
                'skd_total' => $userStats['skd_total'],
                'skd_scale_100' => $userStats['skd_scale_100'],
                'skd_weighted' => $userStats['skd_weighted'],
                'skb_cat_100' => $userStats['skb_cat_score'],
                'skb_cat_weighted' => $userStats['skb_weighted'],
                'skb_breakdown' => [],
                'official_final_score' => $userStats['final_score'],
                'cat_final_score' => $userStats['final_score'],
                'status_code' => $latestAttempt ? 'SIMULASI' : 'SKD-ONLY',
                'status_label' => $latestAttempt ? 'Skor Log Simulasi Terakhir' : 'Belum Ada Log Simulasi',
                'status_badge_class' => 'bg-blue-600 text-white',
                'is_passed' => true,
                'source_note' => 'SKB CAT (60%)',
                'attempt_id' => $latestAttempt?->id,
            ]);
        }

        // Hitung peringkat SKD + SKB CAT di pool aktif sebelum disort sesuai pilihan
        $rankedByCat = $scopedRows->sortByDesc('cat_final_score')->values()->map(function (array $row, int $idx): array {
            $row['rank'] = $idx + 1;

            return $row;
        });

        $sortedRows = match ($sort) {
            'final_asc' => $rankedByCat->sortBy('cat_final_score')->values(),
            'skb_desc' => $rankedByCat->sortByDesc('skb_cat_100')->values(),
            'skd_desc' => $rankedByCat->sortByDesc('skd_total')->values(),
            'inst_asc' => $rankedByCat->sortBy([['institution', 'asc'], ['cat_final_score', 'desc']])->values(),
            default => $rankedByCat,
        };

        $page = max(1, (int) $request->query('page', 1));
        $perPage = 50;
        $benchmarks = new LengthAwarePaginator(
            $sortedRows->forPage($page, $perPage)->values(),
            $sortedRows->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('benchmarks.index', [
            'benchmarks' => $benchmarks,
            'institutionSummaries' => $institutionSummaries,
            'overallStats' => $overallCatStats,
            'institutions' => $allRows->pluck('institution')->unique()->sort()->values(),
            'formationTypes' => $allRows->pluck('formation_type')->unique()->sort()->values(),
            'filters' => compact('institution', 'formationType', 'statusGroup', 'catScope', 'sort', 'q'),
            'profile' => $profile,
            'userStats' => $userStats,
            'latestAttempt' => $latestAttempt,
            'topCatCompetitor' => $topPassedCatCompetitor,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildUserComparisonStats(string $name, mixed $profile, ?QuestionAttempt $latestAttempt): array
    {
        $twk = (int) ($profile?->skd_2024_twk ?? 0);
        $tiu = (int) ($profile?->skd_2024_tiu ?? 0);
        $tkp = (int) ($profile?->skd_2024_tkp ?? 0);
        $skdTotal = $twk + $tiu + $tkp;
        $skdScale100 = $skdTotal > 0 ? round(($skdTotal / 550) * 100, 3) : 0.0;
        $skdWeighted = round($skdScale100 * 0.40, 3);

        $skbCatScore = $latestAttempt ? round((float) $latestAttempt->score, 3) : 0.0;
        $skbWeighted = round($skbCatScore * 0.60, 3);
        $finalScore = round($skdWeighted + $skbWeighted, 3);

        return [
            'name' => $name,
            'twk' => $twk,
            'tiu' => $tiu,
            'tkp' => $tkp,
            'skd_total' => $skdTotal,
            'skd_scale_100' => $skdScale100,
            'skd_weighted' => $skdWeighted,
            'has_attempt' => $latestAttempt !== null,
            'skb_cat_score' => $skbCatScore,
            'skb_weighted' => $skbWeighted,
            'final_score' => $finalScore,
        ];
    }

    public function syncLocal(BenchmarkScannerService $scanner): RedirectResponse
    {
        $result = $scanner->syncAll(false);

        if (! empty($result['errors'])) {
            return back()->with('status', 'Gagal memindai PDF benchmark: '.implode('; ', $result['errors']));
        }

        return back()->with(
            'status',
            "Sinkronisasi selesai ({$result['parsed_files']} PDF baru dipindai, {$result['skipped_files']} sudah ada): {$result['imported']} data baru ditambahkan, {$result['updated']} diperbarui."
        );
    }

    public function uploadPdf(Request $request, BenchmarkScannerService $scanner): RedirectResponse
    {
        $validated = $request->validate([
            'pdf_file' => ['required', 'file', 'mimes:pdf', 'max:51200'],
        ]);

        $uploaded = $validated['pdf_file'];
        $baseName = pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME);
        $safeName = Str::slug($baseName ?: 'benchmark-cpns').'-'.Str::random(5).'.pdf';
        $storedPath = $uploaded->storeAs('benchmarks', $safeName, 'local');

        $result = $scanner->importSinglePdf(Storage::disk('local')->path($storedPath));

        if (! empty($result['errors'])) {
            return back()->with('status', 'File PDF tersimpan, namun ekstraksi otomatis gagal: '.implode('; ', $result['errors']));
        }

        $total = $result['imported'] + $result['updated'];
        if ($total === 0) {
            return back()->with('status', 'PDF dipindai, tetapi tidak ditemukan baris formasi "PRANATA KOMPUTER AHLI PERTAMA".');
        }

        return back()->with('status', "Berhasil mengekstrak {$total} data Pranata Komputer Ahli Pertama ({$result['imported']} baru, {$result['updated']} diperbarui) dari {$uploaded->getClientOriginalName()}.");
    }
}
