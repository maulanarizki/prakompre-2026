<x-app-layout title="Pencarian Global — PrakomPrep 2027">
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Hasil Pencarian: "{{ $q }}"</h1>
            <p class="text-sm text-slate-500">Mencari di seluruh pokok materi, rangkuman, detail materi, catatan, PDF, link, dan bank soal.</p>
        </div>

        @if ($q === '')
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-8 text-center text-sm text-slate-500">
                Ketik kata kunci di kotak pencarian atas (misal: <code>TOGAF</code>, <code>ITIL</code>, <code>Normalisasi</code>, <code>ISO 27001</code>, <code>Subnetting</code>, <code>OWASP</code>).
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                    <h2 class="font-bold text-sm">Pokok &amp; Sub-Materi ({{ $topics->count() + $subtopics->count() }})</h2>
                    @foreach ($topics as $t)
                        <a href="{{ route('topics.show', $t) }}" class="block rounded-xl border border-slate-100 dark:border-slate-800 p-3 hover:bg-slate-50 dark:hover:bg-slate-800 text-sm">
                            <div class="font-semibold text-blue-600">{{ $t->title }}</div>
                        </a>
                    @endforeach
                    @foreach ($subtopics as $st)
                        <a href="{{ route('subtopics.study', $st) }}" class="block rounded-xl border border-slate-100 dark:border-slate-800 p-3 hover:bg-slate-50 dark:hover:bg-slate-800 text-sm">
                            <div class="text-xs text-slate-400">{{ $st->topic->short_label }}</div>
                            <div class="font-semibold">{{ $st->title }}</div>
                        </a>
                    @endforeach
                </div>

                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                    <h2 class="font-bold text-sm">PDF, Link &amp; Dokumen ({{ $resources->count() }})</h2>
                    @forelse ($resources as $res)
                        <div class="rounded-xl border border-slate-100 dark:border-slate-800 p-3 flex items-center justify-between gap-3 text-xs">
                            <div>
                                <div class="font-semibold text-sm">{{ $res->title }}</div>
                                <div class="text-slate-400">{{ $res->topic->short_label }} • {{ strtoupper($res->type) }}</div>
                            </div>
                            @if ($res->type === 'link' && $res->external_url)
                                <a href="{{ $res->external_url }}" target="_blank" class="text-blue-600 font-medium">Buka ↗</a>
                            @elseif ($res->type === 'pdf')
                                <a href="{{ route('resources.stream', $res) }}" target="_blank" class="text-blue-600 font-medium">Baca PDF</a>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Tidak ditemukan file/link yang cocok.</p>
                    @endforelse
                </div>

                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                    <h2 class="font-bold text-sm">Catatan Pribadi ({{ $notes->count() }})</h2>
                    @forelse ($notes as $n)
                        <div class="rounded-xl border border-slate-100 dark:border-slate-800 p-3 text-xs">
                            <div class="font-semibold text-sm">{{ $n->title }}</div>
                            <p class="text-slate-500 mt-1">{{ Str::limit($n->content_md, 140) }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Tidak ada catatan yang cocok.</p>
                    @endforelse
                </div>

                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                    <h2 class="font-bold text-sm">Bank Soal &amp; Flashcard ({{ $questions->count() }})</h2>
                    @forelse ($questions as $qu)
                        <div class="rounded-xl border border-slate-100 dark:border-slate-800 p-3 text-xs">
                            <div class="font-mono text-blue-600">{{ $qu->topic->short_label }} • {{ strtoupper($qu->q_type) }}</div>
                            <p class="font-medium mt-1">{{ Str::limit($qu->stem, 150) }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Tidak ada soal yang cocok.</p>
                    @endforelse
                </div>
            </div>
        @endif
    </div>
</x-app-layout>

