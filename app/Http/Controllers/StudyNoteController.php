<?php

namespace App\Http\Controllers;

use App\Models\StudyNote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudyNoteController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subtopic_id' => ['nullable', 'exists:subtopics,id'],
            'resource_id' => ['nullable', 'exists:resources,id'],
            'title' => ['required', 'string', 'max:255'],
            'content_md' => ['required', 'string'],
            'page_ref' => ['nullable', 'integer', 'min:1'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        $request->user()->studyNotes()->create([
            'subtopic_id' => $validated['subtopic_id'] ?? null,
            'resource_id' => $validated['resource_id'] ?? null,
            'title' => $validated['title'],
            'content_md' => $validated['content_md'],
            'page_ref' => $validated['page_ref'] ?? null,
            'is_pinned' => (bool) ($validated['is_pinned'] ?? false),
        ]);

        return back()->with('status', 'Catatan belajar tersimpan.');
    }

    public function togglePin(Request $request, StudyNote $note): RedirectResponse
    {
        abort_unless($note->user_id === $request->user()->id, 403);
        $note->update(['is_pinned' => ! $note->is_pinned]);

        return back()->with('status', 'Status pin catatan diperbarui.');
    }

    public function destroy(Request $request, StudyNote $note): RedirectResponse
    {
        abort_unless($note->user_id === $request->user()->id, 403);
        $note->delete();

        return back()->with('status', 'Catatan dihapus.');
    }
}
