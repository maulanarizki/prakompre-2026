<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\StudySession;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $sessions = $user->studySessions()
            ->with(['topic', 'subtopic'])
            ->paginate(15);

        $prakomResources = Resource::with('topic')
            ->where('priority_tier', 'prakom_2027')
            ->orderBy('topic_id')
            ->take(20)
            ->get();

        return view('journal.index', [
            'sessions' => $sessions,
            'topics' => Topic::orderBy('sort_order')->get(),
            'totalMinutes' => (int) $user->studySessions()->sum('duration_minutes'),
            'totalSessions' => $user->studySessions()->count(),
            'prakomResources' => $prakomResources,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'topic_id' => ['nullable', 'exists:topics,id'],
            'studied_on' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:720'],
            'confidence_after' => ['nullable', 'integer', 'min:1', 'max:5'],
            'reflection_note' => ['nullable', 'string'],
        ]);

        StudySession::create([
            'user_id' => $request->user()->id,
            'topic_id' => $validated['topic_id'] ?? null,
            'studied_on' => $validated['studied_on'],
            'duration_minutes' => $validated['duration_minutes'],
            'confidence_after' => $validated['confidence_after'] ?? null,
            'reflection_note' => $validated['reflection_note'] ?? null,
        ]);

        return back()->with('status', 'Sesi belajar harian dicatat.');
    }
}
