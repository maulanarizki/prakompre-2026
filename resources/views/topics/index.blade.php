<x-app-layout title="Peta Materi SKB (6 Pokok) — PrakomPrep 2027">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Peta Materi SKB Pranata Komputer Ahli Pertama</h1>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Kisi-kisi resmi MenPANRB B/5457/2024 (6 Pokok Materi Inti SKB 100% CAT BKN) &amp; Regulasi JF Prakom BPS.
                </p>
            </div>
            <div class="flex flex-wrap gap-2 text-xs font-medium">
                <a href="{{ route('topics.index') }}"
                   class="px-3 py-1.5 rounded-xl border {{ !$activePhase ? 'bg-[#0F2A4A] text-white border-[#0F2A4A]' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300' }}">
                    Semua ({{ $topics->count() }})
                </a>
                <a href="{{ route('topics.index', ['phase' => 'skb_cat']) }}"
                   class="px-3 py-1.5 rounded-xl border {{ $activePhase === 'skb_cat' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300' }}">
                    Fokus SKB CAT (6 Pokok)
                </a>
                <a href="{{ route('topics.index', ['phase' => 'prakom_2027']) }}"
                   class="px-3 py-1.5 rounded-xl border {{ $activePhase === 'prakom_2027' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300' }}">
                    Bekal JF Prakom 2027
                </a>
            </div>
        </div>

        @foreach ([
            'inti' => ['label' => '6 Pokok Materi Inti SKB CAT BKN (MenPANRB B/5457/2024)', 'badge' => 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-200'],
            'prakom_2027' => ['label' => 'Regulasi & Bekal Jabatan Fungsional Pranata Komputer BPS 2027', 'badge' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200'],
        ] as $key => $meta)
            @if ($grouped[$key]->isNotEmpty())
                <section class="space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold {{ $meta['badge'] }}">
                            {{ $meta['label'] }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        @foreach ($grouped[$key] as $topic)
                            @php
                                $pct = $topic->masteryPercent();
                                $pdfCount = $topic->resources->where('type', 'pdf')->count();
                                $linkCount = $topic->resources->where('type', 'link')->count();
                                $otherCount = $topic->resources->whereNotIn('type', ['pdf', 'link'])->count();
                            @endphp
                            <a href="{{ route('topics.show', $topic) }}"
                               class="group rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 hover:border-blue-500/60 hover:shadow-md transition flex flex-col justify-between gap-4">
                                <div>
                                    <div class="flex items-center justify-between gap-2 text-xs mb-2">
                                        <span class="font-mono font-semibold text-blue-700 dark:text-blue-400">{{ $topic->code }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-medium {{ $pct >= 75 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : ($pct > 0 ? 'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400') }}">
                                            {{ $pct }}% Penguasaan
                                        </span>
                                    </div>
                                    <h2 class="font-bold text-base text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">
                                        {{ $topic->title }}
                                    </h2>
                                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 line-clamp-2">
                                        {{ Str::limit(strip_tags(\App\Support\Markdown::toHtml($topic->summary_md)), 125) }}
                                    </p>
                                </div>

                                <div class="space-y-3">
                                    <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                        <div class="h-full rounded-full transition-all {{ $pct >= 75 ? 'bg-emerald-500' : ($pct > 0 ? 'bg-blue-600' : 'bg-slate-300 dark:bg-slate-700') }}"
                                             style="width: {{ $pct }}%"></div>
                                    </div>
                                    <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                                        <div class="flex items-center gap-3">
                                            <span>{{ $pdfCount }} PDF</span>
                                            <span>{{ $linkCount }} Link</span>
                                            @if ($otherCount > 0)
                                                <span>{{ $otherCount }} Dok</span>
                                            @endif
                                        </div>
                                        <span>{{ $topic->questions->count() }} Soal</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach
    </div>
</x-app-layout>

