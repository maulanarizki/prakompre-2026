<x-app-layout title="Log Tes, Pembahasan &amp; Referensi Belajar — PrakomPrep 2027">
    @php
        $wrongTotal = max(0, $attempt->total_questions - $attempt->correct_count);
        $sessionTitle = $attempt->session_pack
            ? 'Simulasi Full #'.str_replace('session_', '', $attempt->session_pack)
            : ($attempt->topic ? 'Latihan Topik: '.$attempt->topic->short_label : 'Simulasi / Latihan Gabungan');

        $navMeta = collect($results)->values()->map(fn (array $item, int $idx) => [
            'idx' => $idx,
            'topic' => $item['question']->topic?->code ?? 'UMUM',
            'is_correct' => (bool) $item['is_correct'],
        ])->all();
    @endphp

    <div x-data="{
        items: @js($navMeta),
        activeIndex: {{ count($results) > 0 ? 0 : -1 }},
        filterMode: 'all',
        topicFilter: 'all',
        activeTab: 'pembahasan',
        showExplanation: true,
        showAnalytics: false,

        matchesFilter(item) {
            const statusOk = this.filterMode === 'all'
                || (this.filterMode === 'wrong' && !item.is_correct)
                || (this.filterMode === 'correct' && item.is_correct);
            const topicOk = this.topicFilter === 'all' || this.topicFilter === item.topic;
            return statusOk && topicOk;
        },

        get filteredIndices() {
            return this.items.filter(i => this.matchesFilter(i)).map(i => i.idx);
        },

        get currentPosition() {
            return this.filteredIndices.indexOf(this.activeIndex);
        },

        selectFirstMatching() {
            const list = this.filteredIndices;
            this.activeIndex = list.length > 0 ? list[0] : -1;
        },

        jumpTo(idx) {
            this.activeIndex = idx;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        prevQuestion() {
            const pos = this.currentPosition;
            if (pos > 0) {
                this.jumpTo(this.filteredIndices[pos - 1]);
            }
        },

        nextQuestion() {
            const pos = this.currentPosition;
            if (pos >= 0 && pos < this.filteredIndices.length - 1) {
                this.jumpTo(this.filteredIndices[pos + 1]);
            }
        }
    }"
    @keydown.window.arrow-left="if (!['INPUT','SELECT','TEXTAREA'].includes($event.target.tagName)) prevQuestion()"
    @keydown.window.arrow-right="if (!['INPUT','SELECT','TEXTAREA'].includes($event.target.tagName)) nextQuestion()"
    class="max-w-6xl mx-auto space-y-5">

        {{-- Top Compact Header Bar --}}
        <div class="rounded-2xl bg-[#0F2A4A] text-white p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-sm">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2 text-xs text-blue-200">
                    <a href="{{ route('practice.index') }}" class="inline-flex items-center gap-1 font-semibold text-white hover:underline">
                        ← Kembali ke Log Tes
                    </a>
                    <span>•</span>
                    <span>{{ ($isLogView ?? false) ? 'Log Tes' : 'Hasil Ujian Baru' }} — {{ $sessionTitle }}</span>
                    <span>•</span>
                    <span class="font-mono">{{ $attempt->created_at->format('d M Y H:i') }}</span>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="text-2xl sm:text-3xl font-bold font-mono">
                        {{ number_format($attempt->score, 0) }}<span class="text-sm font-normal text-blue-200">/100</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $attempt->score >= 80 ? 'bg-emerald-500/20 text-emerald-200 border border-emerald-400/40' : ($attempt->score >= 65 ? 'bg-amber-500/20 text-amber-200 border border-amber-400/40' : 'bg-rose-500/20 text-rose-200 border border-rose-400/40') }}">
                        {{ $attempt->score >= 80 ? 'Zona Hijau (Siap)' : ($attempt->score >= 65 ? 'Zona Kuning (Penguatan)' : 'Zona Merah (Prioritas Review)') }}
                    </span>
                    <span class="text-xs text-blue-100">
                        Benar <strong>{{ $attempt->correct_count }}</strong>/{{ $attempt->total_questions }}
                        ({{ $wrongTotal }} salah/kosong) • <span class="font-mono">{{ gmdate('H:i:s', (int) $attempt->duration_seconds) }}</span>
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap gap-2 shrink-0 text-xs">
                <button type="button" @click="showAnalytics = !showAnalytics"
                        class="rounded-xl bg-white/10 hover:bg-white/20 px-3.5 py-2 font-medium cursor-pointer">
                    <span x-text="showAnalytics ? 'Tutup Analisa Skor' : 'Analisa per Materi'"></span>
                </button>
                @if ($wrongTotal > 0)
                    <a href="{{ route('practice.quiz', ['retry_wrong' => 1]) }}"
                       class="rounded-xl bg-rose-500 hover:bg-rose-400 text-white px-3.5 py-2 font-semibold">
                        🎯 Latih Ulang Soal Salah
                    </a>
                @endif
                <a href="{{ route('practice.quiz', ['session_pack' => $attempt->session_pack, 'mode' => $attempt->mode, 'topic_id' => $attempt->topic_id]) }}"
                   class="rounded-xl bg-blue-500 hover:bg-blue-400 text-white px-3.5 py-2 font-semibold">
                    Ulangi Sesi Ini
                </a>
            </div>
        </div>

        {{-- Collapsible Breakdown & Weak Topics Analytics --}}
        <div x-show="showAnalytics" x-transition style="display:none;" class="space-y-4">
            @if (!empty($weakTopics))
                <div class="rounded-2xl bg-rose-50/70 dark:bg-rose-950/20 border border-rose-200 dark:border-rose-800/50 p-5 space-y-3">
                    <h2 class="font-bold text-sm text-rose-900 dark:text-rose-200">Prioritas Perbaikan Materi dari Sesi Ini (&lt; 80%)</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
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
                                       class="rounded-lg bg-[#0F2A4A] hover:bg-blue-700 text-white px-3 py-1.5 font-semibold shrink-0">
                                        Review Materi →
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
                <h2 class="font-bold text-sm mb-3">Rincian Skor per Pokok Materi</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 text-xs">
                    @foreach ($breakdown as $label => $stat)
                        @php
                            $pct = $stat['total'] > 0 ? round(($stat['correct'] / $stat['total']) * 100) : 0;
                            $topicCode = $topicRefs[$label]?->code ?? $label;
                        @endphp
                        <button type="button"
                                @click="topicFilter = (topicFilter === @js($topicCode) ? 'all' : @js($topicCode)); selectFirstMatching()"
                                :class="topicFilter === @js($topicCode) ? 'ring-2 ring-blue-500 border-blue-500' : 'border-slate-100 dark:border-slate-800'"
                                class="rounded-xl border p-3 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer">
                            <span class="font-medium text-slate-900 dark:text-white">{{ $label }}</span>
                            <span class="font-mono font-bold {{ $pct >= 80 ? 'text-emerald-600' : ($pct >= 65 ? 'text-amber-600' : 'text-rose-600') }}">
                                {{ $stat['correct'] }}/{{ $stat['total'] }} ({{ $pct }}%)
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        @if (empty($results))
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-8 text-center text-sm text-slate-500">
                Tidak ada rincian soal yang tersimpan pada log tes ini.
            </div>
        @else
            {{-- 2-Column Single-Question Navigator Layout (Concept Inspired by CAT Tryout Review) --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                {{-- LEFT COLUMN (8 Cols): Active Question Card + Pembahasan & Referensi Card --}}
                <div class="lg:col-span-8 space-y-5">
                    {{-- Empty filter state --}}
                    <div x-show="filteredIndices.length === 0" style="display:none;"
                         class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-8 text-center space-y-3">
                        <p class="text-sm text-slate-500">Tidak ada soal pada kombinasi filter status dan pokok materi ini.</p>
                        <button type="button" @click="filterMode = 'all'; topicFilter = 'all'; selectFirstMatching()"
                                class="rounded-xl bg-blue-600 text-white px-4 py-2 text-xs font-semibold cursor-pointer">
                            Reset Filter
                        </button>
                    </div>

                    @foreach ($results as $idx => $item)
                        @php
                            $q = $item['question'];
                            $options = $q->options ?? [];
                            $userAns = $item['user_answer'];
                            $isCorrect = $item['is_correct'];
                            $references = $item['references'] ?? collect();
                            $primarySubtopic = $item['primary_subtopic'] ?? null;
                            $topicCode = $q->topic?->code ?? 'UMUM';
                            $userAnsText = $userAns && isset($options[$userAns]) ? $options[$userAns] : null;
                            $correctAnsText = isset($options[$q->correct_answer]) ? $options[$q->correct_answer] : null;
                        @endphp

                        <div x-show="activeIndex === {{ $idx }}"
                             style="{{ $idx === 0 ? '' : 'display:none;' }}"
                             class="space-y-4">
                            {{-- CARD 1: SOAL NOMOR N --}}
                            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 sm:p-6 space-y-4 shadow-xs">
                                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100 dark:border-slate-800">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <span class="text-sm font-bold text-slate-900 dark:text-white">Soal Nomor {{ $idx + 1 }}</span>
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 font-mono text-slate-600 dark:text-slate-300">
                                            {{ $topicCode }}
                                        </span>
                                        <span class="text-slate-500 dark:text-slate-400 font-medium">{{ $q->topic?->short_label ?? 'SKB' }}</span>
                                        @if ($q->difficulty)
                                            <span class="px-2 py-0.5 rounded-full text-[11px] bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 capitalize">
                                                {{ $q->difficulty }}
                                            </span>
                                        @endif
                                    </div>
                                    <button type="button" @click="showExplanation = !showExplanation"
                                            class="px-3 py-1 rounded-lg text-xs font-semibold cursor-pointer transition {{ $isCorrect ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-blue-100 text-blue-700 hover:bg-blue-200 dark:bg-blue-950 dark:text-blue-300' }}">
                                        <span x-text="showExplanation ? 'Sembunyikan Pembahasan ▲' : 'Tampilkan Pembahasan ▼'"></span>
                                    </button>
                                </div>

                                {{-- Pertanyaan --}}
                                <div class="text-sm sm:text-base font-medium text-slate-900 dark:text-white leading-relaxed space-y-2">
                                    {!! \App\Support\Markdown::toHtml($q->stem, true) !!}
                                </div>

                                {{-- Pilihan A-E --}}
                                <div class="space-y-2.5 text-xs sm:text-sm">
                                    @foreach ($options as $k => $text)
                                        @php
                                            $isKeyOption = strtoupper((string) $k) === strtoupper((string) $q->correct_answer);
                                            $isWrongPick = ! $isCorrect && $userAns && strtoupper((string) $k) === $userAns;
                                        @endphp
                                        <div class="px-4 py-3 rounded-xl border flex items-start justify-between gap-3 {{ $isKeyOption ? 'bg-emerald-600 border-emerald-600 text-white font-semibold shadow-xs' : ($isWrongPick ? 'bg-rose-50 border-rose-300 dark:bg-rose-950/40 dark:border-rose-700 text-rose-800 dark:text-rose-200 font-medium' : 'bg-slate-50/70 dark:bg-slate-800/50 border-slate-200/80 dark:border-slate-800 text-slate-700 dark:text-slate-300') }}">
                                            <div class="flex items-start gap-2.5">
                                                <span class="font-mono font-bold shrink-0">{{ $k }}.</span>
                                                <span class="leading-snug">{{ $text }}</span>
                                            </div>
                                            @if ($isKeyOption)
                                                <span class="text-[11px] px-2 py-0.5 rounded bg-white/20 text-white shrink-0">✓ Kunci</span>
                                            @elseif ($isWrongPick)
                                                <span class="text-[11px] px-2 py-0.5 rounded bg-rose-200/80 dark:bg-rose-900 text-rose-800 dark:text-rose-200 shrink-0">✗ Pilihan Anda</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- CARD 2: PEMBAHASAN & REFERENSI NOMOR N --}}
                            <div x-show="showExplanation" x-transition class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 sm:p-6 space-y-4 shadow-xs">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <h2 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white">
                                            Pembahasan Nomor {{ $idx + 1 }}
                                        </h2>
                                        <div class="mt-1 flex flex-wrap items-center gap-2 text-xs">
                                            <span class="text-slate-600 dark:text-slate-300">
                                                Jawaban kamu: <strong class="font-mono">{{ $userAns ?? '-' }}</strong>
                                            </span>
                                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $isCorrect ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : ($userAns ? 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300') }}">
                                                {{ $isCorrect ? '✓ Benar' : ($userAns ? '✗ Salah' : '⚠ Tidak Dijawab') }}
                                            </span>
                                            <span class="text-slate-500 dark:text-slate-400">
                                                • Kunci: <strong class="font-mono text-emerald-600 dark:text-emerald-400">{{ $q->correct_answer }}</strong>
                                            </span>
                                        </div>
                                    </div>
                                    @if ($q->source_ref)
                                        <span class="text-[11px] px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-medium">
                                            {{ $q->source_ref }}
                                        </span>
                                    @endif
                                </div>

                                {{-- 2 Tabs inside Discussion Card (Pembahasan Soal | Referensi Belajar) --}}
                                <div class="grid grid-cols-2 rounded-xl bg-slate-100 dark:bg-slate-800/80 p-1 text-xs font-semibold">
                                    <button type="button" @click="activeTab = 'pembahasan'"
                                            :class="activeTab === 'pembahasan' ? 'bg-white dark:bg-slate-900 text-[#0F2A4A] dark:text-white shadow-xs' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200'"
                                            class="py-2 px-3 rounded-lg transition cursor-pointer flex items-center justify-center gap-1.5">
                                        <span>📖 Pembahasan Soal</span>
                                    </button>
                                    <button type="button" @click="activeTab = 'referensi'"
                                            :class="activeTab === 'referensi' ? 'bg-white dark:bg-slate-900 text-[#0F2A4A] dark:text-white shadow-xs' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200'"
                                            class="py-2 px-3 rounded-lg transition cursor-pointer flex items-center justify-center gap-1.5">
                                        <span>📚 Referensi Belajar ({{ $references->count() + ($primarySubtopic ? 1 : 0) }})</span>
                                    </button>
                                </div>

                                {{-- TAB 1: Pembahasan Mendetail + Evaluasi Kesalahan --}}
                                <div x-show="activeTab === 'pembahasan'" class="space-y-3">
                                    @if (! $isCorrect)
                                        <div class="rounded-xl bg-rose-50/70 dark:bg-rose-950/25 border border-rose-200/80 dark:border-rose-800/50 p-3.5 text-xs space-y-1.5">
                                            <div class="font-bold text-rose-800 dark:text-rose-200">Evaluasi Kesalahan</div>
                                            @if ($userAnsText)
                                                <p class="text-rose-700 dark:text-rose-300">
                                                    <strong>Pilihan Anda ({{ $userAns }}):</strong> {{ $userAnsText }}
                                                </p>
                                            @else
                                                <p class="text-rose-700 dark:text-rose-300">
                                                    <strong>Status:</strong> Soal ini belum Anda jawab saat ujian berlangsung.
                                                </p>
                                            @endif
                                            @if ($correctAnsText)
                                                <p class="text-emerald-800 dark:text-emerald-300">
                                                    <strong>Konsep Benar ({{ $q->correct_answer }}):</strong> {{ $correctAnsText }}
                                                </p>
                                            @endif
                                        </div>
                                    @endif

                                    <div class="rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/60 p-4 text-xs sm:text-sm space-y-2">
                                        <div class="font-bold text-slate-800 dark:text-slate-100">Pembahasan Mendetail &amp; Analisis Semua Opsi</div>
                                        @if ($q->explanation_md)
                                            <div class="markdown-prose text-xs sm:text-sm text-slate-700 dark:text-slate-200 leading-relaxed">
                                                {!! \App\Support\Markdown::toHtml($q->explanation_md) !!}
                                            </div>
                                        @else
                                            <p class="text-xs text-slate-500">Gunakan kunci jawaban dan referensi modul pada tab sebelah untuk meninjau konsep materi terkait.</p>
                                        @endif
                                        <div class="pt-1 text-xs font-bold text-slate-900 dark:text-white">
                                            Jawaban: <span class="font-mono text-emerald-600 dark:text-emerald-400">{{ $q->correct_answer }}</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- TAB 2: Referensi & Link Belajar Lebih Dalam --}}
                                <div x-show="activeTab === 'referensi'" style="display:none;" class="space-y-3">
                                    <div class="rounded-xl bg-blue-50/60 dark:bg-blue-950/20 border border-blue-200/70 dark:border-blue-800/50 p-4 space-y-3">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <div class="text-xs font-bold text-blue-900 dark:text-blue-200">
                                                Referensi &amp; Modul untuk Belajar Lebih Dalam
                                            </div>
                                            <div class="flex flex-wrap gap-2 text-[11px]">
                                                @if ($primarySubtopic)
                                                    <a href="{{ route('subtopics.study', $primarySubtopic) }}"
                                                       class="rounded-lg bg-[#0F2A4A] hover:bg-blue-700 text-white px-2.5 py-1 font-semibold">
                                                        Buka Rangkuman &amp; Catatan →
                                                    </a>
                                                @endif
                                                @if ($q->topic)
                                                    <a href="{{ route('practice.quiz', ['topic_id' => $q->topic_id]) }}"
                                                       class="rounded-lg border border-blue-300 dark:border-blue-700 bg-white dark:bg-slate-900 text-blue-700 dark:text-blue-300 px-2.5 py-1 font-semibold hover:bg-blue-50">
                                                        Drill Topik Ini
                                                    </a>
                                                @endif
                                            </div>
                                        </div>

                                        @if ($references->isNotEmpty())
                                            <div class="grid grid-cols-1 gap-2.5 text-xs">
                                                @foreach ($references as $ref)
                                                    @php
                                                        $refUrl = $ref->type === 'link'
                                                            ? $ref->external_url
                                                            : ($ref->type === 'pdf' ? route('resources.stream', $ref) : route('resources.download', $ref));
                                                    @endphp
                                                    <a href="{{ $refUrl }}" target="_blank" rel="noopener noreferrer"
                                                       class="group rounded-xl bg-white dark:bg-slate-900 border border-blue-100 dark:border-blue-900/60 p-3.5 hover:border-blue-500 transition flex items-start justify-between gap-3">
                                                        <div class="space-y-1 min-w-0">
                                                            <div class="flex items-center gap-2">
                                                                <span class="px-1.5 py-0.5 rounded font-mono text-[10px] font-semibold uppercase {{ $ref->type === 'pdf' ? 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300' : 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300' }}">
                                                                    {{ strtoupper($ref->type) }}
                                                                </span>
                                                                <span class="font-semibold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">
                                                                    {{ $ref->title }}
                                                                </span>
                                                            </div>
                                                            @if ($ref->description)
                                                                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">
                                                                    {{ $ref->description }}
                                                                </p>
                                                            @endif
                                                        </div>
                                                        <span class="text-blue-600 dark:text-blue-400 text-[11px] font-semibold group-hover:underline shrink-0">Buka ↗</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Footer Prev/Next Buttons inside Question Flow --}}
                                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-3">
                                    <button type="button" @click="prevQuestion()" :disabled="currentPosition <= 0"
                                            class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800 px-4 py-2.5 text-xs sm:text-sm font-semibold disabled:opacity-40 cursor-pointer transition">
                                        ‹ Sebelumnya
                                    </button>
                                    <div class="text-xs font-mono text-slate-500 dark:text-slate-400">
                                        <span x-text="currentPosition + 1"></span> / <span x-text="filteredIndices.length"></span>
                                    </div>
                                    <button type="button" @click="nextQuestion()" :disabled="currentPosition < 0 || currentPosition >= filteredIndices.length - 1"
                                            class="rounded-xl bg-[#0F2A4A] hover:bg-blue-700 text-white px-4 py-2.5 text-xs sm:text-sm font-semibold disabled:opacity-40 cursor-pointer transition">
                                        Selanjutnya ›
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- RIGHT COLUMN (4 Cols): Pokok Materi Dropdown, Status Filter & Nomor Grid --}}
                <aside class="lg:col-span-4 space-y-4 lg:sticky lg:top-20">
                    {{-- Filter Pokok Materi & Status --}}
                    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 sm:p-5 space-y-3 shadow-xs">
                        <div>
                            <label for="topic-filter-select" class="block text-xs font-bold text-slate-900 dark:text-white mb-2">
                                Pokok Materi / Kategori Soal
                            </label>
                            <select id="topic-filter-select" x-model="topicFilter" @change="selectFirstMatching()"
                                    class="w-full rounded-xl bg-[#0F2A4A] text-white border border-[#0F2A4A] px-3.5 py-2.5 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                <option value="all">Semua Pokok Materi ({{ count($results) }})</option>
                                @foreach ($topicRefs as $label => $tRef)
                                    @php $stat = $breakdown[$label] ?? ['correct' => 0, 'total' => 0]; @endphp
                                    <option value="{{ $tRef->code }}">
                                        {{ $tRef->short_label }} ({{ $stat['correct'] }}/{{ $stat['total'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-3 gap-1.5 text-[11px] font-semibold">
                            <button type="button" @click="filterMode = 'all'; selectFirstMatching()"
                                    :class="filterMode === 'all' ? 'bg-[#0F2A4A] text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
                                    class="py-2 px-2 rounded-xl cursor-pointer transition text-center">
                                Semua ({{ count($results) }})
                            </button>
                            <button type="button" @click="filterMode = 'wrong'; selectFirstMatching()"
                                    :class="filterMode === 'wrong' ? 'bg-rose-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
                                    class="py-2 px-2 rounded-xl cursor-pointer transition text-center">
                                Salah ({{ $wrongTotal }})
                            </button>
                            <button type="button" @click="filterMode = 'correct'; selectFirstMatching()"
                                    :class="filterMode === 'correct' ? 'bg-emerald-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
                                    class="py-2 px-2 rounded-xl cursor-pointer transition text-center">
                                Benar ({{ $attempt->correct_count }})
                            </button>
                        </div>
                    </div>

                    {{-- Peta Daftar Nomor Soal --}}
                    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 sm:p-5 space-y-3 shadow-xs">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-bold text-slate-900 dark:text-white">Daftar Nomor Soal</h3>
                            <span class="text-[11px] font-mono text-slate-500">
                                <span x-text="filteredIndices.length"></span> nomor
                            </span>
                        </div>

                        <div class="grid grid-cols-5 gap-2 max-h-[340px] overflow-y-auto p-1">
                            @foreach ($results as $idx => $item)
                                @php
                                    $q = $item['question'];
                                    $userAns = $item['user_answer'];
                                    $isCorrect = $item['is_correct'];
                                    $topicCode = $q->topic?->code ?? 'UMUM';
                                    $cellColor = $isCorrect
                                        ? 'bg-emerald-600 hover:bg-emerald-500 text-white'
                                        : ($userAns ? 'bg-rose-600 hover:bg-rose-500 text-white' : 'bg-amber-500 hover:bg-amber-400 text-slate-950');
                                @endphp
                                <button type="button"
                                        x-show="matchesFilter(items[{{ $idx }}])"
                                        @click="jumpTo({{ $idx }})"
                                        :class="activeIndex === {{ $idx }} ? 'ring-2 ring-offset-2 ring-blue-600 dark:ring-offset-slate-900 scale-105 shadow-md' : 'opacity-90 hover:opacity-100'"
                                        class="relative h-10 rounded-xl font-mono text-xs font-bold flex items-center justify-center cursor-pointer transition {{ $cellColor }}">
                                    <span>{{ $idx + 1 }}</span>
                                    @if ($userAns)
                                        <span class="absolute top-0.5 right-1 text-[9px] opacity-85">{{ $userAns }}</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>

                        <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex flex-wrap gap-3 text-[11px] text-slate-500">
                            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded bg-emerald-600 inline-block"></span> Benar</span>
                            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded bg-rose-600 inline-block"></span> Salah</span>
                            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded bg-amber-500 inline-block"></span> Kosong</span>
                        </div>
                    </div>

                    {{-- Quick Retake Action --}}
                    <a href="{{ route('practice.quiz', ['session_pack' => $attempt->session_pack, 'mode' => $attempt->mode, 'topic_id' => $attempt->topic_id]) }}"
                       class="block w-full text-center rounded-2xl border border-amber-300 dark:border-amber-700/60 bg-amber-50 dark:bg-amber-950/30 hover:bg-amber-100 dark:hover:bg-amber-950/50 text-amber-800 dark:text-amber-300 py-3 px-4 text-xs sm:text-sm font-bold transition">
                        Kerjakan Ulang Sesi Ini
                    </a>
                </aside>
            </div>
        @endif
    </div>
</x-app-layout>
