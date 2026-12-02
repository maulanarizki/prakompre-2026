<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\Topic;
use App\Services\ModuleScannerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResourceController extends Controller
{
    public function index(Request $request): View
    {
        $topicId = $request->integer('topic_id');
        $type = $request->query('type');
        $tier = $request->query('tier');
        $q = trim((string) $request->query('q'));

        $resources = Resource::query()
            ->with(['topic', 'subtopic'])
            ->when($topicId, fn ($query) => $query->where('topic_id', $topicId))
            ->when($type, fn ($query) => $query->where('type', $type))
            ->when($tier, fn ($query) => $query->where('priority_tier', $tier))
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('original_filename', 'like', "%{$q}%")
                    ->orWhere('external_url', 'like', "%{$q}%");
            }))
            ->orderBy('priority_tier')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(24)
            ->withQueryString();

        return view('resources.index', [
            'resources' => $resources,
            'topics' => Topic::orderBy('sort_order')->get(),
            'filters' => compact('topicId', 'type', 'tier', 'q'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'topic_id' => ['required', 'exists:topics,id'],
            'subtopic_id' => ['nullable', 'exists:subtopics,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:pdf,link,office'],
            'priority_tier' => ['required', 'in:skb_core,prakom_2027'],
            'external_url' => ['required_if:type,link', 'nullable', 'url', 'max:1000'],
            'file' => ['required_unless:type,link', 'nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,csv,png,jpg,jpeg', 'max:65536'],
        ]);

        $data = [
            'topic_id' => $validated['topic_id'],
            'subtopic_id' => $validated['subtopic_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
            'priority_tier' => $validated['priority_tier'],
            'external_url' => $validated['type'] === 'link' ? $validated['external_url'] : null,
            'sort_order' => 5,
        ];

        if ($request->hasFile('file')) {
            $uploaded = $request->file('file');
            $ext = strtolower($uploaded->getClientOriginalExtension());
            $safeName = Str::slug(pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::random(6).'.'.$ext;
            $storedPath = $uploaded->storeAs('modules/uploads', $safeName, 'local');

            $data['file_path'] = $storedPath;
            $data['original_filename'] = $uploaded->getClientOriginalName();
            $data['file_ext'] = $ext;
            $data['file_size'] = $uploaded->getSize();
            $data['type'] = match (true) {
                $ext === 'pdf' => 'pdf',
                in_array($ext, ['png', 'jpg', 'jpeg'], true) => 'image',
                default => 'office',
            };
        }

        Resource::create($data);

        return back()->with('status', 'Sumber belajar baru berhasil ditambahkan.');
    }

    public function update(Request $request, Resource $resource): RedirectResponse
    {
        $validated = $request->validate([
            'topic_id' => ['required', 'exists:topics,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority_tier' => ['required', 'in:skb_core,prakom_2027'],
            'external_url' => ['nullable', 'url', 'max:1000'],
        ]);

        $resource->update($validated);

        return back()->with('status', 'Informasi sumber belajar diperbarui.');
    }

    public function destroy(Resource $resource): RedirectResponse
    {
        if ($resource->file_path && str_starts_with($resource->file_path, 'modules/uploads/')) {
            Storage::disk('local')->delete($resource->file_path);
        }

        $resource->delete();

        return back()->with('status', 'Sumber belajar berhasil dihapus.');
    }

    public function stream(Resource $resource): BinaryFileResponse
    {
        abort_unless($resource->file_path && Storage::disk('local')->exists($resource->file_path), 404, 'File tidak ditemukan.');

        $fullPath = Storage::disk('local')->path($resource->file_path);

        return response()->file($fullPath, [
            'Content-Disposition' => 'inline; filename="'.($resource->original_filename ?? basename($fullPath)).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function download(Resource $resource): StreamedResponse
    {
        abort_unless($resource->file_path && Storage::disk('local')->exists($resource->file_path), 404, 'File tidak ditemukan.');

        return Storage::disk('local')->download(
            $resource->file_path,
            $resource->original_filename ?? basename($resource->file_path)
        );
    }

    public function toggleRead(Resource $resource): RedirectResponse|JsonResponse
    {
        $resource->update(['is_read' => ! $resource->is_read]);

        if (request()->expectsJson()) {
            return response()->json(['ok' => true, 'is_read' => $resource->is_read]);
        }

        return back()->with('status', $resource->is_read ? 'Ditandai selesai dibaca.' : 'Ditandai belum dibaca.');
    }

    public function updatePage(Request $request, Resource $resource): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'last_page' => ['required', 'integer', 'min:1', 'max:5000'],
        ]);

        $resource->update($validated);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'last_page' => $resource->last_page]);
        }

        return back()->with('status', "Bookmark halaman PDF disimpan di halaman {$resource->last_page}.");
    }

    public function syncLocal(ModuleScannerService $scanner): RedirectResponse
    {
        $result = $scanner->syncAll();

        return back()->with('status', "Sinkronisasi selesai: {$result['imported']} file baru diimpor, {$result['skipped']} file dilewati (sudah ada).");
    }
}
