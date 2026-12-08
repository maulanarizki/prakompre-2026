<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\Subtopic;
use App\Models\Topic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SubtopicController extends Controller
{
    public function store(Request $request, Topic $topic): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary_md' => ['nullable', 'string'],
            'detail_md' => ['nullable', 'string'],
            'key_points_text' => ['nullable', 'string'],
            'target_date' => ['nullable', 'date'],
        ]);

        $baseSlug = Str::slug($validated['title']) ?: 'subtopik';
        $slug = $baseSlug;
        $counter = 2;
        while ($topic->subtopics()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }

        $keyPoints = $this->parseKeyPoints($validated['key_points_text'] ?? null);

        $topic->subtopics()->create([
            'slug' => $slug,
            'title' => $validated['title'],
            'summary_md' => $validated['summary_md'] ?? null,
            'detail_md' => $validated['detail_md'] ?? null,
            'key_points' => $keyPoints,
            'target_date' => $validated['target_date'] ?? null,
            'sort_order' => ($topic->subtopics()->max('sort_order') ?? 0) + 1,
        ]);

        return back()->with('status', 'Sub-materi baru berhasil ditambahkan.');
    }

    public function update(Request $request, Subtopic $subtopic): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'summary_md' => ['nullable', 'string'],
            'detail_md' => ['nullable', 'string'],
            'key_points_text' => ['nullable', 'string'],
            'mastery_status' => ['sometimes', 'in:not_started,in_progress,understood,exam_ready'],
            'confidence_score' => ['sometimes', 'integer', 'min:1', 'max:5'],
            'target_date' => ['nullable', 'date'],
        ]);

        $payload = collect($validated)->except('key_points_text')->toArray();
        if ($request->has('key_points_text')) {
            $payload['key_points'] = $this->parseKeyPoints($validated['key_points_text']);
        }
        $payload['last_studied_at'] = now();

        $subtopic->update($payload);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'status_label' => $subtopic->statusLabel(),
                'mastery_status' => $subtopic->mastery_status,
            ]);
        }

        return back()->with('status', "Materi \"{$subtopic->title}\" berhasil disimpan.");
    }

    public function study(Request $request, Subtopic $subtopic): View
    {
        $subtopic->load([
            'topic.subtopics',
            'topic.resources',
            'notes' => fn ($q) => $q->where('user_id', auth()->id()),
        ]);

        $subtopic->update(['last_studied_at' => now()]);

        $topicResources = $subtopic->topic->resources;
        $selectedResourceId = $request->integer('resource');
        $activeResource = $selectedResourceId
            ? $topicResources->firstWhere('id', $selectedResourceId)
            : ($topicResources->firstWhere('type', 'pdf') ?? $topicResources->first());

        $pdfAndLinks = $topicResources->whereIn('type', ['pdf', 'link', 'image']);

        return view('study.split', [
            'subtopic' => $subtopic,
            'topic' => $subtopic->topic,
            'resources' => $topicResources,
            'viewableResources' => $pdfAndLinks,
            'activeResource' => $activeResource instanceof Resource ? $activeResource : null,
        ]);
    }

    private function parseKeyPoints(?string $text): ?array
    {
        if (! $text) {
            return null;
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($text)) ?: [];
        $items = array_values(array_filter(array_map('trim', $lines)));

        return $items ?: null;
    }
}
