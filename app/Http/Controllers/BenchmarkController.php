<?php

namespace App\Http\Controllers;

use App\Models\SelectionBenchmark;
use App\Services\BenchmarkScannerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BenchmarkController extends Controller
{
    public function index(Request $request): View
    {
        $institution = trim((string) $request->query('institution'));
        $formationType = trim((string) $request->query('formation_type'));
        $statusGroup = trim((string) $request->query('status_group', 'all'));
        $sort = trim((string) $request->query('sort', 'final_desc'));
        $q = trim((string) $request->query('q'));

        $allRows = SelectionBenchmark::all();

        $institutionSummaries = $allRows
            ->groupBy('institution')
            ->map(function ($group, string $instName): array {
                $passed = $group->where('is_passed', true);

                return [
                    'institution' => $instName,
                    'total' => $group->count(),
                    'passed_count' => $passed->count(),
                    'failed_count' => $group->where('is_passed', false)->count(),
                    'min_passed_final' => $passed->isNotEmpty() ? round((float) $passed->min('final_score'), 3) : null,
                    'max_passed_final' => $passed->isNotEmpty() ? round((float) $passed->max('final_score'), 3) : null,
                    'avg_passed_skd' => $passed->isNotEmpty() ? round((float) $passed->avg('skd_total'), 1) : null,
                    'avg_passed_skb' => $passed->isNotEmpty() ? round((float) $passed->avg('skb_total'), 2) : null,
                    'avg_passed_final' => $passed->isNotEmpty() ? round((float) $passed->avg('final_score'), 3) : null,
                    'source_files' => $group->pluck('source_file')->unique()->values()->all(),
                ];
            })
            ->sortByDesc('avg_passed_final')
            ->values();

        $passedAll = $allRows->where('is_passed', true);
        $overallStats = [
            'total' => $allRows->count(),
            'institutions_count' => $institutionSummaries->count(),
            'passed_count' => $passedAll->count(),
            'min_passed_final' => $passedAll->isNotEmpty() ? round((float) $passedAll->min('final_score'), 3) : null,
            'avg_passed_final' => $passedAll->isNotEmpty() ? round((float) $passedAll->avg('final_score'), 3) : null,
            'max_passed_final' => $passedAll->isNotEmpty() ? round((float) $passedAll->max('final_score'), 3) : null,
            'avg_passed_skd' => $passedAll->isNotEmpty() ? round((float) $passedAll->avg('skd_total'), 1) : null,
            'avg_passed_skb' => $passedAll->isNotEmpty() ? round((float) $passedAll->avg('skb_total'), 2) : null,
        ];

        $query = SelectionBenchmark::query()
            ->when($institution !== '', fn ($query) => $query->where('institution', $institution))
            ->when($formationType !== '', fn ($query) => $query->where('formation_type', $formationType))
            ->when($statusGroup === 'passed', fn ($query) => $query->where('is_passed', true))
            ->when($statusGroup === 'failed', fn ($query) => $query->where('is_passed', false)->where('status_code', '!=', 'TH'))
            ->when($statusGroup === 'absent', fn ($query) => $query->where('status_code', 'TH'))
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('participant_name', 'like', "%{$q}%")
                    ->orWhere('participant_no', 'like', "%{$q}%")
                    ->orWhere('location', 'like', "%{$q}%")
                    ->orWhere('education', 'like', "%{$q}%")
                    ->orWhere('institution', 'like', "%{$q}%");
            }));

        match ($sort) {
            'final_asc' => $query->orderBy('final_score'),
            'skb_desc' => $query->orderByDesc('skb_total'),
            'skd_desc' => $query->orderByDesc('skd_total'),
            'inst_asc' => $query->orderBy('institution')->orderByDesc('final_score'),
            default => $query->orderByDesc('final_score'),
        };

        $benchmarks = $query->paginate(50)->withQueryString();
        $profile = $request->user()->studyProfile;

        return view('benchmarks.index', [
            'benchmarks' => $benchmarks,
            'institutionSummaries' => $institutionSummaries,
            'overallStats' => $overallStats,
            'institutions' => $allRows->pluck('institution')->unique()->sort()->values(),
            'formationTypes' => $allRows->pluck('formation_type')->unique()->sort()->values(),
            'filters' => compact('institution', 'formationType', 'statusGroup', 'sort', 'q'),
            'profile' => $profile,
            'projection' => $profile?->projectedFinalScore(),
        ]);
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
