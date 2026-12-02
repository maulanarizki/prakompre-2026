<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\Subtopic;
use App\Models\Topic;
use App\Services\DiagnosticService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, DiagnosticService $diagnosticService): View
    {
        $user = $request->user();
        $profile = $user->studyProfile;
        $checklists = $user->adminChecklists;
        $milestones = $user->examMilestones;
        $diagnostics = $diagnosticService->analyzeForUser($user);

        $skbTopics = Topic::with('subtopics')
            ->where('category', 'inti')
            ->orderBy('sort_order')
            ->get();

        $allTopics = Topic::with('subtopics')->orderBy('sort_order')->get();

        $topicMetrics = $skbTopics->map(fn (Topic $t) => [
            'id' => $t->id,
            'code' => $t->code,
            'slug' => $t->slug,
            'title' => $t->title,
            'short_label' => $t->short_label,
            'category' => $t->categoryLabel(),
            'percent' => $t->masteryPercent(),
        ]);

        $overallMastery = $topicMetrics->isNotEmpty()
            ? (int) round($topicMetrics->avg('percent'))
            : 0;

        $weakestTopics = $topicMetrics->sortBy('percent')->take(2)->values();

        $lastStudied = Subtopic::with('topic')
            ->whereNotNull('last_studied_at')
            ->latest('last_studied_at')
            ->first()
            ?? Subtopic::with('topic')->first();

        $nextCriticalMilestone = $milestones
            ->where('status', '!=', 'done')
            ->filter(fn ($m) => $m->daysRemaining() !== null && $m->daysRemaining() >= 0)
            ->sortBy('end_date')
            ->first();

        $skbCatMilestone = $milestones->firstWhere('phase_code', 'skb_cat');
        $weeklyMinutes = (int) $user->studySessions()
            ->where('studied_on', '>=', Carbon::today()->subDays(6))
            ->sum('duration_minutes');

        $resourceStats = [
            'total' => Resource::count(),
            'read' => Resource::where('is_read', true)->count(),
            'core_total' => Resource::where('priority_tier', 'skb_core')->count(),
            'core_read' => Resource::where('priority_tier', 'skb_core')->where('is_read', true)->count(),
        ];

        $recentAttempts = $user->questionAttempts()->with('topic')->take(4)->get();

        return view('dashboard', [
            'profile' => $profile,
            'projection' => $profile ? $profile->projectedFinalScore() : null,
            'diagnostics' => $diagnostics,
            'checklistsDone' => $checklists->where('is_completed', true)->count(),
            'checklistsTotal' => $checklists->count(),
            'requiredDocsDone' => $checklists->where('category', 'dokumen_wajib')->where('is_completed', true)->count(),
            'requiredDocsTotal' => $checklists->where('category', 'dokumen_wajib')->count(),
            'topicMetrics' => $topicMetrics,
            'allTopics' => $allTopics,
            'overallMastery' => $overallMastery,
            'weakestTopics' => $weakestTopics,
            'lastStudied' => $lastStudied,
            'nextCriticalMilestone' => $nextCriticalMilestone,
            'skbCatDaysLeft' => $skbCatMilestone?->daysRemaining(),
            'weeklyMinutes' => $weeklyMinutes,
            'resourceStats' => $resourceStats,
            'recentAttempts' => $recentAttempts,
            'officialLinks' => config('prakom.official_links'),
            'formation' => config('prakom.formation'),
        ]);
    }
}
