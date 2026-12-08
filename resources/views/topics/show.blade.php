<x-app-layout :title="$topic->title . ' — PrakomPrep 2027'">
    <div x-data="{ tab: 'rangkuman', showEditSummary: false, showAddSubtopic: false, showAddResource: false, resourceType: 'link' }" class="space-y-6">
        {{-- Breadcrumb & Header --}}
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 text-xs mb-2">
                        <a href="{{ route('topics.index') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Peta Materi SKB</a>
                        <span class="text-slate-400">/</span>
                        <span class="px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 font-medium">{{ $topic->categoryLabel() }}</span>
                        <span class="font-mono text-slate-500">{{ $topic->code }}</span>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $topic->title }}</h1>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @php $firstSub = $topic->subtopics->first(); @endphp
                    @if ($firstSub)
                        <a href="{{ route('subtopics.study', $firstSub) }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-[#0F2A4A] hover:bg-blue-700 text-white px-4 py-2 text-sm font-medium transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7"/></svg>
                            <span>Buka Mode Split-View</span>
                        </a>
                    @endif
                    @if ($topic->questions->where('q_type', 'mcq')->isNotEmpty())
                        <a href="{{ route('practice.quiz', ['topic_id' => $topic->id]) }}"
                           class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-sm font-medium transition">
                            <span>🎯 Latihan HOTS Topik</span>
                        </a>
                    @endif
                    <button @click="showAddSubtopic = !showAddSubtopic" type="button"
                            class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 px-3.5 py-2 text-sm font-medium cursor-pointer">
                        + Sub-Materi
                    </button>
                    <button @click="showAddResource = !showAddResource; tab = 'resources'" type="button"
                            class="rounded-xl border border-blue-200 dark:border-blue-800 bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 px-3.5 py-2 text-sm font-medium cursor-pointer">
                        + PDF / Link
                    </button>
                </div>
            </div>

            {{-- Progress Strip --}}
            @php $pct = $topic->masteryPercent(); @endphp
            <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="flex-1 h-2.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                    <div class="h-full bg-blue-600 rounded-full" style="width: {{ $pct }}%"></div>
                </div>
                <div class="text-xs font-medium text-slate-600 dark:text-slate-300 shrink-0">
                    Penguasaan: <span class="font-bold">{{ $pct }}%</span> • {{ $topic->subtopics->count() }} Sub-topik • {{ $topic->resources->count() }} Sumber PDF/Link
                </div>
            </div>
        </div>

        {{-- Add Subtopic Form --}}
        <div x-show="showAddSubtopic" x-transition style="display:none;"
             class="rounded-2xl bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-800 p-5">
            <h3 class="font-semibold text-base mb-3">Tambah Sub-Materi Baru</h3>
            <form method="POST" action="{{ route('subtopics.store', $topic) }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium mb-1">Judul Sub-Materi</label>
                        <input type="text" name="title" required placeholder="Misal: Arsitektur SPBE Nasional (Perpres 132/2022)"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Target Selesai</label>
                        <input type="date" name="target_date"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Rangkuman Singkat (Markdown)</label>
                    <textarea name="summary_md" rows="3" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Detail Materi Lengkap (Markdown)</label>
                    <textarea name="detail_md" rows="5" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Poin Kunci Hafalan (satu poin per baris)</label>
                    <textarea name="key_points_text" rows="3" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm"></textarea>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="rounded-xl bg-blue-600 text-white px-4 py-2 text-sm font-medium cursor-pointer">Simpan Sub-Materi</button>
                    <button type="button" @click="showAddSubtopic = false" class="rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2 text-sm cursor-pointer">Batal</button>
                </div>
            </form>
        </div>

        {{-- Tabs Navigation --}}
        <div class="flex flex-wrap gap-2 border-b border-slate-200 dark:border-slate-800 pb-3 text-sm">
            <button @click="tab = 'rangkuman'" :class="tab === 'rangkuman' ? 'bg-[#0F2A4A] text-white' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-800'"
                    class="px-4 py-2 rounded-xl font-medium cursor-pointer transition">Rangkuman Inti</button>
            <button @click="tab = 'detail'" :class="tab === 'detail' ? 'bg-[#0F2A4A] text-white' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-800'"
                    class="px-4 py-2 rounded-xl font-medium cursor-pointer transition">Detail Materi ({{ $topic->subtopics->count() }})</button>
            <button @click="tab = 'resources'" :class="tab === 'resources' ? 'bg-[#0F2A4A] text-white' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-800'"
                    class="px-4 py-2 rounded-xl font-medium cursor-pointer transition">PDF, Link &amp; Dokumen ({{ $topic->resources->count() }})</button>
            <button @click="tab = 'questions'" :class="tab === 'questions' ? 'bg-[#0F2A4A] text-white' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-800'"
                    class="px-4 py-2 rounded-xl font-medium cursor-pointer transition">Latihan &amp; Flashcard ({{ $topic->questions->count() }})</button>
        </div>

        {{-- Tab 1: Rangkuman Inti --}}
        <div x-show="tab === 'rangkuman'" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold">Rangkuman Eksekutif Pokok Materi</h2>
                <button @click="showEditSummary = !showEditSummary" type="button"
                        class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline cursor-pointer">
                    <span x-text="showEditSummary ? 'Tutup Editor' : 'Edit Rangkuman'"></span>
                </button>
            </div>

            <div x-show="!showEditSummary" class="markdown-prose">
                {!! \App\Support\Markdown::toHtml($topic->summary_md) !!}
            </div>

            <form x-show="showEditSummary" style="display:none;" method="POST" action="{{ route('topics.update-summary', $topic) }}" class="space-y-3">
                @csrf
                @method('PUT')
                <textarea name="summary_md" rows="10" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-3 font-mono text-sm">{{ $topic->summary_md }}</textarea>
                <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 text-sm font-medium cursor-pointer">
                    Simpan Rangkuman
                </button>
            </form>
        </div>

        {{-- Tab 2: Detail Materi & Sub-Topik --}}
        <div x-show="tab === 'detail'" style="display:none;" class="space-y-4">
            @if ($topic->subtopics->count() > 1)
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-semibold text-slate-500 uppercase tracking-wider mr-1">Loncat ke Bagian:</span>
                    @foreach ($topic->subtopics as $navSub)
                        <a href="#subtopic-{{ $loop->iteration }}"
                           class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-blue-50 dark:hover:bg-blue-950/40 text-slate-700 dark:text-slate-200 hover:text-blue-600 font-medium transition">
                            {{ $loop->iteration }}. {{ $navSub->title }}
                        </a>
                    @endforeach
                </div>
            @endif

            @forelse ($topic->subtopics as $sub)
                <div id="subtopic-{{ $loop->iteration }}" x-data="{ editing: false }" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4 scroll-mt-20">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-slate-100 dark:border-slate-800">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $sub->title }}</h3>
                            <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                <span class="px-2 py-0.5 rounded-full font-medium {{ $sub->mastery_status === 'exam_ready' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300' }}">
                                    {{ $sub->statusLabel() }}
                                </span>
                                <span>Keyakinan: {{ $sub->confidence_score }}/5</span>
                                @if ($sub->last_studied_at)
                                    <span>Terakhir dipelajari: {{ $sub->last_studied_at->diffForHumans() }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('subtopics.study', $sub) }}"
                               class="rounded-xl bg-blue-600 hover:bg-blue-500 text-white px-3.5 py-1.5 text-xs font-semibold">
                                Split-View PDF + Catatan
                            </a>
                            <button @click="editing = !editing" type="button"
                                    class="rounded-xl border border-slate-200 dark:border-slate-700 px-3 py-1.5 text-xs font-medium cursor-pointer">
                                <span x-text="editing ? 'Tutup' : 'Edit Materi'"></span>
                            </button>
                        </div>
                    </div>

                    <div x-show="!editing" class="space-y-4">
                        @if ($sub->key_points)
                            <div class="rounded-xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/50 p-4">
                                <div class="text-xs font-bold uppercase tracking-wider text-amber-800 dark:text-amber-300 mb-2">Poin Kunci Hafalan SKB</div>
                                <ul class="list-disc pl-5 space-y-1 text-sm text-slate-700 dark:text-slate-200">
                                    @foreach ($sub->key_points as $kp)
                                        <li>{{ $kp }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if ($sub->summary_md)
                            <div class="rounded-xl bg-slate-50 dark:bg-slate-800/60 p-4">
                                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Ringkasan Sub-Topik</div>
                                <div class="markdown-prose text-sm">{!! \App\Support\Markdown::toHtml($sub->summary_md) !!}</div>
                            </div>
                        @endif

                        @if ($sub->detail_md)
                            <div class="markdown-prose">
                                {!! \App\Support\Markdown::toHtml($sub->detail_md) !!}
                            </div>
                        @endif
                    </div>

                    <form x-show="editing" style="display:none;" method="POST" action="{{ route('subtopics.update', $sub) }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-medium mb-1">Status Penguasaan</label>
                                <select name="mastery_status" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                                    @foreach (\App\Models\Subtopic::STATUS_LABELS as $k => $lbl)
                                        <option value="{{ $k }}" @selected($sub->mastery_status === $k)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium mb-1">Tingkat Keyakinan (1-5)</label>
                                <select name="confidence_score" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" @selected($sub->confidence_score === $i)>{{ $i }} / 5</option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium mb-1">Target Selesai</label>
                                <input type="date" name="target_date" value="{{ optional($sub->target_date)->format('Y-m-d') }}"
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Rangkuman Singkat (Markdown)</label>
                            <textarea name="summary_md" rows="3" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-3 font-mono text-sm">{{ $sub->summary_md }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Detail Materi Lengkap (Markdown)</label>
                            <textarea name="detail_md" rows="8" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-3 font-mono text-sm">{{ $sub->detail_md }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Poin Kunci Hafalan (1 baris = 1 poin)</label>
                            <textarea name="key_points_text" rows="3" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-3 text-sm">{{ $sub->key_points ? implode("\n", $sub->key_points) : '' }}</textarea>
                        </div>
                        <button type="submit" class="rounded-xl bg-blue-600 text-white px-4 py-2 text-sm font-medium cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            @empty
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-8 text-center text-sm text-slate-500">
                    Belum ada sub-materi. Klik tombol <strong>+ Sub-Materi</strong> di atas untuk menambahkan.
                </div>
            @endforelse
        </div>

        {{-- Tab 3: Resources (PDF, Link & Office) --}}
        <div x-show="tab === 'resources'" style="display:none;" class="space-y-4">
            {{-- Form Tambah PDF / Link --}}
            <div x-show="showAddResource" x-transition class="rounded-2xl bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-800 p-5">
                <h3 class="font-semibold text-base mb-3">Tambah Sumber Belajar (Link atau Upload PDF/Dokumen)</h3>
                <form method="POST" action="{{ route('resources.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="topic_id" value="{{ $topic->id }}">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium mb-1">Tipe Sumber</label>
                            <select name="type" x-model="resourceType" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                                <option value="link">Link URL (Web / Video / Regulasi)</option>
                                <option value="pdf">Upload File PDF</option>
                                <option value="office">Upload Office (.docx/.pptx/.xlsx)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Prioritas</label>
                            <select name="priority_tier" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                                <option value="skb_core">Core SKB CAT</option>
                                <option value="prakom_2027">Bekal JF Prakom 2027</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Judul</label>
                            <input type="text" name="title" required placeholder="Judul PDF / Link"
                                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                        </div>
                    </div>

                    <div x-show="resourceType === 'link'">
                        <label class="block text-xs font-medium mb-1">URL Eksternal</label>
                        <input type="url" name="external_url" placeholder="https://..."
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    </div>

                    <div x-show="resourceType !== 'link'" style="display:none;">
                        <label class="block text-xs font-medium mb-1">Pilih File (maks. 64 MB)</label>
                        <input type="file" name="file" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>

                    <div>
                        <label class="block text-xs font-medium mb-1">Deskripsi Singkat</label>
                        <input type="text" name="description" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="rounded-xl bg-blue-600 text-white px-4 py-2 text-sm font-medium cursor-pointer">Simpan Sumber</button>
                        <button type="button" @click="showAddResource = false" class="rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2 text-sm cursor-pointer">Tutup</button>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse ($topic->resources as $res)
                    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 text-xs mb-2">
                                <span class="px-2 py-0.5 rounded-md font-mono font-semibold uppercase {{ $res->type === 'pdf' ? 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300' : ($res->type === 'link' ? 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300') }}">
                                    {{ $res->file_ext ?? $res->type }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[11px] bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                    {{ $res->tierLabel() }}
                                </span>
                            </div>
                            <h4 class="font-semibold text-sm text-slate-900 dark:text-white">{{ $res->title }}</h4>
                            @if ($res->description)
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $res->description }}</p>
                            @endif
                            <div class="mt-2 flex flex-wrap gap-3 text-[11px] text-slate-400">
                                @if ($res->file_size)
                                    <span>{{ $res->humanFileSize() }}</span>
                                @endif
                                @if ($res->type === 'pdf')
                                    <span>Hal. terakhir: {{ $res->last_page }}{{ $res->total_pages ? ' / '.$res->total_pages : '' }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs">
                            <div class="flex flex-wrap gap-2">
                                @if ($res->type === 'pdf' && $firstSub)
                                    <a href="{{ route('subtopics.study', [$firstSub, 'resource' => $res->id]) }}"
                                       class="rounded-lg bg-[#0F2A4A] text-white px-3 py-1.5 font-medium">
                                        Baca Split-View
                                    </a>
                                @endif
                                @if ($res->type === 'link' && $res->external_url)
                                    <a href="{{ $res->external_url }}" target="_blank" rel="noopener noreferrer"
                                       class="rounded-lg bg-blue-600 text-white px-3 py-1.5 font-medium">
                                        Buka Link ↗
                                    </a>
                                @elseif ($res->file_path)
                                    <a href="{{ route('resources.download', $res) }}"
                                       class="rounded-lg border border-slate-200 dark:border-slate-700 px-3 py-1.5 font-medium">
                                        Unduh
                                    </a>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('resources.toggle-read', $res) }}">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded-lg font-medium cursor-pointer {{ $res->is_read ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}">
                                    {{ $res->is_read ? '✓ Sudah Dibaca' : 'Tandai Dibaca' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-8 text-center text-sm text-slate-500">
                        Belum ada file atau link di pokok materi ini.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Tab 4: Latihan & Flashcard --}}
        <div x-show="tab === 'questions'" style="display:none;" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold">Latihan Soal Kasus &amp; Flashcard</h2>
                    <p class="text-xs text-slate-500">Uji pemahaman konsep &amp; studi kasus pada skenario CAT BPS.</p>
                </div>
                <a href="{{ route('practice.index', ['topic_id' => $topic->id]) }}"
                   class="rounded-xl bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 text-sm font-medium">
                    Mulai Latihan Topik Ini →
                </a>
            </div>

            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($topic->questions as $q)
                    <div class="py-3 text-sm">
                        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                            <span class="uppercase font-mono px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800">{{ $q->q_type }}</span>
                            <span>{{ $q->source_ref }}</span>
                        </div>
                        <p class="font-medium text-slate-900 dark:text-slate-100">{{ Str::limit($q->stem, 180) }}</p>
                    </div>
                @empty
                    <p class="py-4 text-sm text-slate-500">Belum ada soal untuk topik ini. Anda bisa menambahkannya di menu Latihan &amp; Flashcard.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

