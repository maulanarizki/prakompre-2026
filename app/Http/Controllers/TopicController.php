<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TopicController extends Controller
{
    public function index(Request $request): View
    {
        $phase = $request->query('phase');

        $topics = Topic::query()
            ->when($phase, fn ($q) => $q->where('focus_phase', $phase))
            ->with(['subtopics', 'resources', 'questions'])
            ->orderBy('sort_order')
            ->get();

        $grouped = [
            'inti' => $topics->where('category', 'inti'),
            'prakom_2027' => $topics->where('category', 'prakom_2027'),
        ];

        return view('topics.index', [
            'topics' => $topics,
            'grouped' => $grouped,
            'activePhase' => $phase,
        ]);
    }

    public function show(Topic $topic): View
    {
        $topic->load([
            'subtopics.notes' => fn ($q) => $q->where('user_id', auth()->id()),
            'resources',
            'questions',
        ]);

        return view('topics.show', [
            'topic' => $topic,
            'allTopics' => Topic::orderBy('sort_order')->get(['id', 'code', 'title', 'slug']),
        ]);
    }

    public function updateSummary(Request $request, Topic $topic): RedirectResponse
    {
        $validated = $request->validate([
            'summary_md' => ['nullable', 'string'],
        ]);

        $topic->update($validated);

        return back()->with('status', "Rangkuman pokok materi \"{$topic->title}\" berhasil diperbarui.");
    }
}
