<x-app-layout title="Hasil &amp; Analisa Simulasi CAT — PrakomPrep 2027">
    <div x-data="{ filterMode: 'all' }" class="max-w-4xl mx-auto space-y-6">
        <div class="rounded-2xl bg-[#0F2A4A] text-white p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="text-xs uppercase tracking-wider text-blue-200">
                    Hasil {{ $attempt->session_pack ? 'Simulasi Full #'.str_replace('session_', '', $attempt->session_pack) : 'Simulasi CAT' }}
                </div>
                <h1 class="text-3xl font-bold font-mono mt-1">{{ number_format($attempt->score, 0) }} / 100</h1>
                <p class="text-sm text-blue-100 mt-1">
                    Benar {{ $attempt->correct_count }} dari {{ $attempt->total_questions }} soal • Waktu: {{ gmdate('H:i:s', $attempt->duration_seconds) }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('practice.index') }}" class="rounded-xl bg-white/10 hover:bg-white/20 px-4 py-2 text-xs sm:text-sm font-medium">Kembali &amp; Analisa Lintas Sesi</a>
                <a href="{{ route('practice.quiz', ['session_pack' => $attempt->session_pack, 'mode' => $attempt->mode, 'topic_id' => $attempt->topic_id]) }}"
                   class="rounded-xl bg-blue-500 hover:bg-blue-400 px-4 py-2 text-xs sm:text-sm font-semibold">Ulangi Sesi Ini</a>
            </div>
        </div>

        {{-- Rekomendasi Materi Lemah dari Sesi Ini --}}
        @if (!empty($weakTopics))
            <div class="rounded-2xl bg-rose-50/70 dark:bg-rose-950/20 border border-rose-200 dark:border-rose-800/50 p-5 space-y-3">
                <h2 class="font-bold text-sm text-rose-900 dark:text-rose-200">Prioritas Perbaikan Materi dari Sesi Ini (&lt; 80%)</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    @foreach ($weakTopics as $wt)
                        <div class="rounded-xl bg-white dark:bg-slate-900 border border-rose-200/80 dark:border-rose-800/60 p-3 flex items-center justify-between gap-2">
                            <div>
                                <div class="font-bold text-slate-900 dark:text-white">{{ $wt['label'] }}</div>
                                <div class="{{ $wt['zone'] === 'red' ? 'text-rose-600' : 'text-amber-600' }} font-mono font-semibold">
                                    Akurasi {{ $wt['accuracy'] }}% ({{ $wt['correct'] }}/{{ $wt['total'] }})
                                </div>
                            </div>
                            @if ($wt['subtopic_id'])
                                <a href="{{ route('subtopics.study', $wt['subtopic_id']) }}"
                                   class="rounded-lg bg-[#0F2A4A] text-white px-3 py-1.5 font-semibold shrink-0">
                                    Review PDF →
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Breakdown per Topic --}}
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            <h2 class="font-bold text-sm mb-3">Rincian Skor per Pokok Materi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 text-xs">
                @foreach ($breakdown as $label => $stat)
                    @php $pct = $stat['total'] > 0 ? round(($stat['correct'] / $stat['total']) * 100) : 0; @endphp
                    <div class="rounded-xl border border-slate-100 dark:border-slate-800 p-3 flex items-center justify-between">
                        <span class="font-medium">{{ $label }}</span>
                        <span class="font-mono font-bold {{ $pct >= 80 ? 'text-emerald-600' : ($pct >= 65 ? 'text-amber-600' : 'text-rose-600') }}">
                            {{ $stat['correct'] }}/{{ $stat['total'] }} ({{ $pct }}%)
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Filter Review --}}
        <div class="flex gap-2 text-xs font-semibold">
            <button @click="filterMode = 'all'" :class="filterMode === 'all' ? 'bg-[#0F2A4A] text-white' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800'"
                    class="px-4 py-2 rounded-xl cursor-pointer">Semua Soal ({{ count($results) }})</button>
            <button @click="filterMode = 'wrong'" :class="filterMode === 'wrong' ? 'bg-rose-600 text-white' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800'"
                    class="px-4 py-2 rounded-xl cursor-pointer">Hanya yang Salah ({{ $attempt->total_questions - $attempt->correct_count }})</button>
        </div>

        {{-- Detailed Review --}}
        <div class="space-y-4">
            @foreach ($results as $idx => $item)
                @php $q = $item['question']; @endphp
                <div x-show="filterMode === 'all' || {{ $item['is_correct'] ? 'false' : 'true' }}"
                     class="rounded-2xl bg-white dark:bg-slate-900 border p-5 sm:p-6 space-y-3 {{ $item['is_correct'] ? 'border-emerald-200 dark:border-emerald-800/60' : 'border-rose-200 dark:border-rose-800/60' }}">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="font-bold">Soal #{{ $idx + 1 }} • {{ $q->topic->short_label }}</span>
                        <span class="px-2.5 py-0.5 rounded-full font-semibold {{ $item['is_correct'] ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ $item['is_correct'] ? '✓ Benar' : '✗ Salah (Anda: ' . ($item['user_answer'] ?? '-') . ' | Kunci: ' . $q->correct_answer . ')' }}
                        </span>
                    </div>
                    <p class="text-sm font-medium text-slate-900 dark:text-white">{{ $q->stem }}</p>

                    <div class="space-y-1.5 text-xs">
                        @foreach ($q->options ?? [] as $k => $text)
                            <div class="px-3 py-2 rounded-lg {{ $k === $q->correct_answer ? 'bg-emerald-50 dark:bg-emerald-950/40 font-semibold text-emerald-800 dark:text-emerald-200' : ($k === $item['user_answer'] && !$item['is_correct'] ? 'bg-rose-50 dark:bg-rose-950/40 text-rose-700' : 'text-slate-600 dark:text-slate-400') }}">
                                <span class="font-mono mr-1">{{ $k }}.</span> {{ $text }}
                            </div>
                        @endforeach
                    </div>

                    @if ($q->explanation_md)
                        <div class="rounded-xl bg-slate-50 dark:bg-slate-800/60 p-3.5 text-xs space-y-1">
                            <div class="font-bold text-slate-700 dark:text-slate-200">Pembahasan ({{ $q->source_ref }})</div>
                            <div class="markdown-prose text-xs">{!! \App\Support\Markdown::toHtml($q->explanation_md) !!}</div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
