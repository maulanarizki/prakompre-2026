<x-app-layout :title="'Belajar: ' . $subtopic->title">
    <div x-data="{
        mobilePane: 'notes',
        rightTab: 'read',
        lastPage: {{ $activeResource?->last_page ?? 1 }}
    }" class="space-y-3 sm:space-y-4">
        {{-- Top Control Bar --}}
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 px-3.5 py-3 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <a href="{{ route('topics.show', $topic) }}" class="rounded-xl border border-slate-200 dark:border-slate-700 px-3 py-1.5 text-xs font-medium hover:bg-slate-50 dark:hover:bg-slate-800 shrink-0">
                    ← Kembali
                </a>
                <div class="min-w-0">
                    <div class="text-[11px] font-mono text-blue-600 dark:text-blue-400 truncate">{{ $topic->title }}</div>
                    <h1 class="font-bold text-sm sm:text-base text-slate-900 dark:text-white truncate">{{ $subtopic->title }}</h1>
                </div>
            </div>

            {{-- Quick Mastery Update --}}
            <form method="POST" action="{{ route('subtopics.update', $subtopic) }}" class="flex flex-wrap items-center gap-2 text-xs">
                @csrf
                @method('PUT')
                <select name="mastery_status" class="flex-1 sm:flex-none rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2.5 py-2">
                    @foreach (\App\Models\Subtopic::STATUS_LABELS as $k => $lbl)
                        <option value="{{ $k }}" @selected($subtopic->mastery_status === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
                <select name="confidence_score" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2.5 py-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" @selected($subtopic->confidence_score === $i)>Keyakinan {{ $i }}/5</option>
                    @endfor
                </select>
                <button type="submit" class="rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white px-3.5 py-2 font-semibold cursor-pointer">
                    Simpan Status
                </button>
            </form>
        </div>

        @if ($topic->subtopics->count() > 1)
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 px-3.5 py-2.5 flex flex-wrap items-center gap-1.5 text-xs">
                <span class="font-semibold text-slate-400 uppercase tracking-wider mr-1">Sub-Topik:</span>
                @foreach ($topic->subtopics as $sibling)
                    <a href="{{ route('subtopics.study', $sibling) }}"
                       class="px-3 py-1.5 rounded-xl font-medium transition {{ $sibling->id === $subtopic->id ? 'bg-[#0F2A4A] text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-blue-50 dark:hover:bg-blue-950/40' }}">
                        {{ $loop->iteration }}. {{ $sibling->title }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Mobile Pane Switcher (< xl) --}}
        <div class="xl:hidden sticky top-14 z-20 grid grid-cols-2 gap-2 rounded-2xl bg-white/95 dark:bg-slate-900/95 backdrop-blur border border-slate-200 dark:border-slate-800 p-1.5 shadow-sm text-xs font-semibold">
            <button @click="mobilePane = 'notes'" type="button"
                    :class="mobilePane === 'notes' ? 'bg-[#0F2A4A] text-white shadow' : 'text-slate-600 dark:text-slate-300'"
                    class="py-2.5 rounded-xl cursor-pointer transition">
                📝 Rangkuman &amp; Catatan
            </button>
            <button @click="mobilePane = 'pdf'" type="button"
                    :class="mobilePane === 'pdf' ? 'bg-[#0F2A4A] text-white shadow' : 'text-slate-600 dark:text-slate-300'"
                    class="py-2.5 rounded-xl cursor-pointer transition">
                📄 Baca PDF / Sumber ({{ $resources->count() }})
            </button>
        </div>

        {{-- Split Grid --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4 items-start">
            {{-- LEFT PANE: PDF.js Canvas Reader / Resource Viewer --}}
            <div :class="mobilePane === 'pdf' ? 'flex' : 'hidden xl:flex'"
                 class="xl:col-span-7 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden flex-col">
                <div class="p-3 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2 bg-slate-50 dark:bg-slate-800/60">
                    <form method="GET" action="{{ route('subtopics.study', $subtopic) }}" class="flex items-center gap-2 flex-1 min-w-[180px]">
                        <select name="resource" onchange="this.form.submit()"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs font-medium">
                            @forelse ($resources as $res)
                                <option value="{{ $res->id }}" @selected($activeResource && $activeResource->id === $res->id)>
                                    [{{ strtoupper($res->type) }}] {{ $res->title }}
                                </option>
                            @empty
                                <option value="">Belum ada sumber PDF/Link di topik ini</option>
                            @endforelse
                        </select>
                    </form>

                    @if ($activeResource)
                        <div class="flex flex-wrap items-center gap-1.5 text-xs">
                            @if ($activeResource->file_path)
                                <a href="{{ route('resources.download', $activeResource) }}"
                                   class="rounded-lg border border-slate-300 dark:border-slate-700 px-2.5 py-1.5 font-medium">Unduh</a>
                            @endif
                            <form method="POST" action="{{ route('resources.toggle-read', $activeResource) }}">
                                @csrf
                                <button type="submit" class="rounded-lg px-2.5 py-1.5 font-medium cursor-pointer {{ $activeResource->is_read ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-200' }}">
                                    {{ $activeResource->is_read ? '✓ Dibaca' : 'Tandai Dibaca' }}
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                @if ($activeResource && $activeResource->type === 'pdf')
                    <div x-data="window.createPdfViewer({
                        url: '{{ route('resources.stream', $activeResource) }}',
                        saveUrl: '{{ route('resources.update-page', $activeResource) }}',
                        initialPage: {{ $activeResource->last_page }}
                    })" class="flex flex-col">
                        {{-- PDF.js Mobile & Desktop Toolbar --}}
                        <div class="px-3 py-2 border-b border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-800/80 flex flex-wrap items-center justify-between gap-2 text-xs">
                            <div class="flex items-center gap-1.5">
                                <button @click="prevPage()" :disabled="pageNum <= 1" type="button"
                                        class="rounded-lg bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 px-3 py-1.5 font-semibold disabled:opacity-40 cursor-pointer">
                                    ‹ Prev
                                </button>
                                <div class="flex items-center gap-1">
                                    <input type="number" min="1" :max="totalPages" x-model.number="pageNum" @change="goToPage(pageNum)"
                                           class="w-14 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 py-1 px-1.5 text-center font-mono">
                                    <span class="text-slate-500">/ <span x-text="totalPages || '?'"></span></span>
                                </div>
                                <button @click="nextPage()" :disabled="totalPages > 0 && pageNum >= totalPages" type="button"
                                        class="rounded-lg bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 px-3 py-1.5 font-semibold disabled:opacity-40 cursor-pointer">
                                    Next ›
                                </button>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <button @click="zoomOut()" type="button" class="rounded-lg bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 px-2.5 py-1.5 font-bold cursor-pointer">-</button>
                                <span class="font-mono w-10 text-center" x-text="Math.round(scale * 100) + '%'"></span>
                                <button @click="zoomIn()" type="button" class="rounded-lg bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 px-2.5 py-1.5 font-bold cursor-pointer">+</button>
                                <span x-show="saveMsg" x-text="saveMsg" class="text-emerald-600 font-semibold ml-1"></span>
                            </div>
                        </div>

                        {{-- Canvas Viewport --}}
                        <div x-ref="pdfContainer" class="h-[68vh] xl:h-[75vh] overflow-auto bg-slate-200 dark:bg-slate-950 p-3 flex flex-col items-center">
                            <div x-show="loading" class="py-12 text-xs text-slate-500">Memuat halaman PDF...</div>
                            <div x-show="error" style="display:none;" class="p-4 rounded-xl bg-rose-50 text-rose-700 text-xs text-center space-y-2">
                                <p x-text="error"></p>
                                <a href="{{ route('resources.stream', $activeResource) }}" target="_blank" class="inline-block underline font-semibold">Buka PDF Langsung ↗</a>
                            </div>
                            <canvas x-ref="pdfCanvas" x-show="!loading && !error" class="shadow-lg rounded bg-white max-w-full"></canvas>
                        </div>
                    </div>
                @elseif ($activeResource && $activeResource->type === 'image')
                    <div class="h-[64vh] xl:h-[76vh] bg-slate-100 dark:bg-slate-950 flex items-center justify-center p-4">
                        <img src="{{ route('resources.stream', $activeResource) }}" alt="{{ $activeResource->title }}" class="max-h-full max-w-full object-contain">
                    </div>
                @elseif ($activeResource && $activeResource->type === 'link')
                    <div class="h-[50vh] xl:h-[76vh] bg-slate-100 dark:bg-slate-950 flex items-center justify-center p-6 text-center">
                        <div class="max-w-md space-y-4">
                            <div class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $activeResource->title }}</div>
                            <p class="text-xs text-slate-500">{{ $activeResource->description }}</p>
                            <a href="{{ $activeResource->external_url }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white px-4 py-2.5 text-sm font-medium">
                                Buka Link Sumber Eksternal ↗
                            </a>
                        </div>
                    </div>
                @elseif ($activeResource)
                    <div class="h-[50vh] xl:h-[76vh] bg-slate-100 dark:bg-slate-950 flex items-center justify-center p-6 text-center">
                        <div class="max-w-md space-y-4">
                            <div class="text-sm font-semibold">File {{ strtoupper($activeResource->file_ext) }}: {{ $activeResource->title }}</div>
                            <p class="text-xs text-slate-500">Dokumen Office (.docx/.pptx/.xlsx) dapat diunduh lalu dicatat intisarinya di panel catatan.</p>
                            <a href="{{ route('resources.download', $activeResource) }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 text-white px-4 py-2.5 text-sm font-medium">
                                Unduh File ({{ $activeResource->humanFileSize() }})
                            </a>
                        </div>
                    </div>
                @else
                    <div class="p-8 text-center text-sm text-slate-500">Belum ada file terlampir pada topik ini.</div>
                @endif
            </div>

            {{-- RIGHT PANE: Rangkuman, Detail & Catatan Pribadi --}}
            <div :class="mobilePane === 'notes' ? 'flex' : 'hidden xl:flex'"
                 class="xl:col-span-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex-col xl:max-h-[84vh]">
                <div class="p-2.5 sm:p-3 border-b border-slate-200 dark:border-slate-800 flex gap-1.5 text-xs font-medium bg-slate-50 dark:bg-slate-800/60 overflow-x-auto">
                    <button @click="rightTab = 'read'" :class="rightTab === 'read' ? 'bg-[#0F2A4A] text-white' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
                            class="px-3 py-2 rounded-lg cursor-pointer shrink-0">Baca Materi</button>
                    <button @click="rightTab = 'edit'" :class="rightTab === 'edit' ? 'bg-[#0F2A4A] text-white' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
                            class="px-3 py-2 rounded-lg cursor-pointer shrink-0">Edit Rangkuman</button>
                    <button @click="rightTab = 'notes'" :class="rightTab === 'notes' ? 'bg-[#0F2A4A] text-white' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
                            class="px-3 py-2 rounded-lg cursor-pointer shrink-0">Catatan ({{ $subtopic->notes->count() }})</button>
                </div>

                <div class="p-4 sm:p-5 overflow-y-auto flex-1 space-y-5">
                    {{-- Tab 1: Read Rangkuman + Detail --}}
                    <div x-show="rightTab === 'read'" class="space-y-4">
                        @if ($subtopic->key_points)
                            <div class="rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/50 p-3.5">
                                <div class="text-[11px] font-bold uppercase text-amber-800 dark:text-amber-300 mb-1.5">Poin Kunci Hafalan</div>
                                <ul class="list-disc pl-4 space-y-1 text-xs text-slate-700 dark:text-slate-200">
                                    @foreach ($subtopic->key_points as $kp)
                                        <li>{{ $kp }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if ($subtopic->summary_md)
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Rangkuman Inti</div>
                                <div class="markdown-prose text-sm">{!! \App\Support\Markdown::toHtml($subtopic->summary_md) !!}</div>
                            </div>
                        @endif

                        @if ($subtopic->detail_md)
                            <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Detail Materi</div>
                                <div class="markdown-prose text-sm">{!! \App\Support\Markdown::toHtml($subtopic->detail_md) !!}</div>
                            </div>
                        @endif
                    </div>

                    {{-- Tab 2: Edit Rangkuman & Detail --}}
                    <form x-show="rightTab === 'edit'" style="display:none;" method="POST" action="{{ route('subtopics.update', $subtopic) }}" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-xs font-medium mb-1">Rangkuman Singkat (Markdown)</label>
                            <textarea name="summary_md" rows="5" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-2.5 font-mono text-xs">{{ $subtopic->summary_md }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Detail Materi Lengkap (Markdown)</label>
                            <textarea name="detail_md" rows="10" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-2.5 font-mono text-xs">{{ $subtopic->detail_md }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Poin Kunci (1 baris = 1 poin)</label>
                            <textarea name="key_points_text" rows="3" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-2.5 text-xs">{{ $subtopic->key_points ? implode("\n", $subtopic->key_points) : '' }}</textarea>
                        </div>
                        <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-500 text-white py-2.5 text-sm font-semibold cursor-pointer">
                            Simpan Rangkuman &amp; Detail
                        </button>
                    </form>

                    {{-- Tab 3: Notes --}}
                    <div x-show="rightTab === 'notes'" style="display:none;" class="space-y-4">
                        <form method="POST" action="{{ route('notes.store') }}" class="rounded-xl bg-slate-50 dark:bg-slate-800/70 p-3.5 space-y-2.5 border border-slate-200 dark:border-slate-700">
                            @csrf
                            <input type="hidden" name="subtopic_id" value="{{ $subtopic->id }}">
                            @if ($activeResource)
                                <input type="hidden" name="resource_id" value="{{ $activeResource->id }}">
                            @endif
                            <div class="grid grid-cols-3 gap-2">
                                <input type="text" name="title" required placeholder="Judul catatan..." class="col-span-2 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-2.5 py-2 text-xs">
                                <input type="number" name="page_ref" min="1" x-model="lastPage" placeholder="Hal." class="rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-2.5 py-2 text-xs">
                            </div>
                            <textarea name="content_md" rows="3" required placeholder="Tulis intisari halaman PDF ini (mendukung Markdown)..." class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 p-2.5 text-xs"></textarea>
                            <div class="flex items-center justify-between">
                                <label class="inline-flex items-center gap-1.5 text-xs text-slate-600 dark:text-slate-300">
                                    <input type="checkbox" name="is_pinned" value="1" class="rounded">
                                    <span>Pin catatan ini</span>
                                </label>
                                <button type="submit" class="rounded-lg bg-blue-600 text-white px-3.5 py-2 text-xs font-semibold cursor-pointer">+ Simpan Catatan</button>
                            </div>
                        </form>

                        <div class="space-y-3">
                            @forelse ($subtopic->notes as $note)
                                <div class="rounded-xl border p-3.5 text-xs {{ $note->is_pinned ? 'border-amber-300 bg-amber-50/50 dark:border-amber-700 dark:bg-amber-950/20' : 'border-slate-200 dark:border-slate-800' }}">
                                    <div class="flex items-center justify-between gap-2 mb-1.5">
                                        <span class="font-bold text-slate-900 dark:text-white">{{ $note->title }}</span>
                                        <div class="flex items-center gap-2 text-[11px] text-slate-400">
                                            @if ($note->page_ref)
                                                <span>Hal. {{ $note->page_ref }}</span>
                                            @endif
                                            <form method="POST" action="{{ route('notes.toggle-pin', $note) }}">
                                                @csrf
                                                <button type="submit" class="hover:text-amber-600 cursor-pointer">{{ $note->is_pinned ? '★' : '☆' }}</button>
                                            </form>
                                            <form method="POST" action="{{ route('notes.destroy', $note) }}" onsubmit="return confirm('Hapus catatan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-500 hover:underline cursor-pointer">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="markdown-prose text-xs">{!! \App\Support\Markdown::toHtml($note->content_md) !!}</div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-500 text-center py-4">Belum ada catatan pribadi untuk sub-topik ini.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
