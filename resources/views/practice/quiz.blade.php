<x-app-layout :title="$quizTitle . ' — PrakomPrep 2027'">
    @php
        $draftKey = 'cat_draft_' . ($sessionPack ?? ($topic?->id ?? ($retryWrong ? 'wrong' : 'mix')));
        $questionsPayload = $questions->values()->map(fn ($q, $idx) => [
            'id' => $q->id,
            'number' => $idx + 1,
            'topic' => $q->topic->short_label,
            'difficulty' => $q->difficulty,
            'stem' => $q->stem,
            'options' => $q->options ?? [],
        ]);
    @endphp

    <div x-data="{
        questions: @js($questionsPayload),
        currentIndex: 0,
        answers: {},
        flagged: {},
        showMap: false,
        showConfirm: false,
        authenticCatMode: @js($authenticCatMode ?? false),
        showTopicHint: @js(! ($authenticCatMode ?? false)),
        remaining: {{ $durationSeconds }},
        elapsed: 0,
        draftKey: @js($draftKey),

        init() {
            const saved = localStorage.getItem(this.draftKey);
            if (saved) {
                try {
                    const parsed = JSON.parse(saved);
                    if (parsed.answers) this.answers = parsed.answers;
                    if (parsed.flagged) this.flagged = parsed.flagged;
                    if (typeof parsed.currentIndex === 'number' && parsed.currentIndex < this.questions.length) {
                        this.currentIndex = parsed.currentIndex;
                    }
                } catch (e) {}
            }

            setInterval(() => {
                if (this.remaining > 0) {
                    this.remaining--;
                    this.elapsed++;
                }
            }, 1000);
        },

        saveDraft() {
            localStorage.setItem(this.draftKey, JSON.stringify({
                answers: this.answers,
                flagged: this.flagged,
                currentIndex: this.currentIndex
            }));
        },

        clearDraft() {
            localStorage.removeItem(this.draftKey);
        },

        get current() {
            return this.questions[this.currentIndex] || null;
        },

        selectOption(qId, optKey) {
            this.answers[qId] = optKey;
            this.saveDraft();
        },

        toggleFlag(qId) {
            this.flagged[qId] = !this.flagged[qId];
            this.saveDraft();
        },

        jumpTo(idx) {
            this.currentIndex = idx;
            this.showMap = false;
            this.saveDraft();
        },

        answeredCount() {
            return Object.keys(this.answers).filter(k => this.answers[k]).length;
        },

        formatTime(sec) {
            const h = Math.floor(sec / 3600);
            const m = Math.floor((sec % 3600) / 60).toString().padStart(2, '0');
            const s = (sec % 60).toString().padStart(2, '0');
            return h > 0 ? `${h}:${m}:${s}` : `${m}:${s}`;
        },

        handleKeydown(event) {
            if (this.showMap || this.showConfirm || !this.current) return;
            if (['INPUT', 'SELECT', 'TEXTAREA'].includes(event.target.tagName)) return;

            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                this.jumpTo(Math.max(this.currentIndex - 1, 0));
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                this.jumpTo(Math.min(this.currentIndex + 1, this.questions.length - 1));
            } else {
                const map = { '1': 'A', '2': 'B', '3': 'C', '4': 'D', '5': 'E', 'a': 'A', 'b': 'B', 'c': 'C', 'd': 'D', 'e': 'E' };
                const letter = map[event.key.toLowerCase()];
                if (letter && this.current.options && this.current.options[letter]) {
                    this.selectOption(this.current.id, letter);
                }
            }
        }
    }" @keydown.window="handleKeydown($event)" class="max-w-4xl mx-auto space-y-4">
        {{-- Sticky CAT Header --}}
        <div class="sticky top-12 sm:top-14 z-20 rounded-2xl bg-[#0F2A4A] text-white px-4 py-3 flex items-center justify-between gap-2 shadow-md">
            <div class="min-w-0">
                <div class="text-[11px] text-blue-200 truncate">{{ $quizTitle }}</div>
                <div class="font-bold text-xs sm:text-sm">
                    Terjawab: <span x-text="answeredCount()"></span> / <span x-text="questions.length"></span>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button @click="showMap = true" type="button"
                        class="rounded-xl bg-white/15 hover:bg-white/25 px-3 py-1.5 text-xs font-semibold cursor-pointer">
                    Peta Soal
                </button>
                <div class="font-mono text-sm sm:text-base font-bold px-3 py-1.5 rounded-xl bg-amber-500/20 border border-amber-400/40 text-amber-200"
                     x-text="formatTime(remaining)"></div>
            </div>
        </div>

        @if ($questions->isEmpty())
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-8 text-center space-y-3">
                <p class="text-sm text-slate-500">Tidak ada soal pada mode ini (atau seluruh soal sebelumnya sudah benar).</p>
                <a href="{{ route('practice.index') }}" class="inline-block rounded-xl bg-blue-600 text-white px-4 py-2 text-xs font-semibold">← Kembali ke Simulasi</a>
            </div>
        @else
            <form id="cat-quiz-form" method="POST" action="{{ route('practice.submit-quiz') }}" @submit="clearDraft()">
                @csrf
                <input type="hidden" name="mode" value="{{ $mode }}">
                @if ($sessionPack)
                    <input type="hidden" name="session_pack" value="{{ $sessionPack }}">
                @endif
                @if ($topic)
                    <input type="hidden" name="topic_id" value="{{ $topic->id }}">
                @endif
                <input type="hidden" name="elapsed_seconds" :value="elapsed">

                <template x-for="q in questions" :key="'hidden-' + q.id">
                    <div>
                        <input type="hidden" name="question_ids[]" :value="q.id">
                        <template x-if="answers[q.id]">
                            <input type="hidden" :name="'answers[' + q.id + ']'" :value="answers[q.id]">
                        </template>
                    </div>
                </template>

                {{-- Active Single Question Card (Mobile-First) --}}
                <template x-if="current">
                    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 sm:p-6 space-y-4 shadow-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <span class="font-bold text-blue-600 dark:text-blue-400">
                                Soal #<span x-text="current.number"></span> dari <span x-text="questions.length"></span>
                                <span x-show="showTopicHint"> • <span x-text="current.topic"></span></span>
                                <span x-show="!showTopicHint" class="text-emerald-600 dark:text-emerald-400"> • Simulasi Standar CAT BKN</span>
                            </span>
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($authenticCatMode ?? false)
                                    <button @click="showTopicHint = !showTopicHint" type="button"
                                            class="rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 dark:text-emerald-300 cursor-pointer"
                                            x-text="showTopicHint ? '🔒 Mode CAT Murni' : '👁️ Hint Materi'"></button>
                                @endif
                                @if ($mode === 'cat_simulation')
                                    <span class="uppercase font-mono px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500">CAT BKN</span>
                                @else
                                    <span class="uppercase font-mono px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500" x-text="current.difficulty"></span>
                                @endif
                                <button @click="toggleFlag(current.id)" type="button"
                                        :class="flagged[current.id] ? 'bg-amber-400 text-slate-950 font-bold' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
                                        class="rounded-lg px-2.5 py-1 cursor-pointer">
                                    ⚑ Ragu
                                </button>
                            </div>
                        </div>

                        <p class="text-sm sm:text-base font-medium text-slate-900 dark:text-white leading-relaxed whitespace-pre-line" x-text="current.stem"></p>

                        <div class="space-y-2.5">
                            <template x-for="(optText, optKey) in current.options" :key="current.id + '-' + optKey">
                                <button type="button" @click="selectOption(current.id, optKey)"
                                        :class="answers[current.id] === optKey ? 'border-blue-600 bg-blue-50 dark:bg-blue-950/50 ring-1 ring-blue-600' : 'border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/60'"
                                        class="w-full text-left flex items-start gap-3 rounded-xl border px-3.5 py-3 text-sm transition cursor-pointer">
                                    <span :class="answers[current.id] === optKey ? 'bg-blue-600 text-white border-blue-600' : 'border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200'"
                                          class="w-7 h-7 rounded-lg border font-mono font-bold text-xs flex items-center justify-center shrink-0 mt-0.5"
                                          x-text="optKey"></span>
                                    <span class="leading-snug text-slate-800 dark:text-slate-100" x-text="optText"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Sticky Exam Controls (Thumb-Friendly) --}}
                <div class="mt-4 grid grid-cols-3 sm:flex sm:items-center sm:justify-between gap-2">
                    <button type="button" @click="jumpTo(Math.max(currentIndex - 1, 0))" :disabled="currentIndex === 0"
                            class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 py-3 px-4 text-xs sm:text-sm font-semibold disabled:opacity-40 cursor-pointer">
                        ‹ Sebelum
                    </button>

                    <button type="button" @click="showConfirm = true"
                            class="rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white py-3 px-5 text-xs sm:text-sm font-bold cursor-pointer">
                        Selesai &amp; Nilai
                    </button>

                    <button type="button" @click="jumpTo(Math.min(currentIndex + 1, questions.length - 1))" :disabled="currentIndex >= questions.length - 1"
                            class="rounded-xl bg-[#0F2A4A] hover:bg-blue-700 text-white py-3 px-4 text-xs sm:text-sm font-semibold disabled:opacity-40 cursor-pointer">
                        Lanjut ›
                    </button>
                </div>

                <p class="mt-2 text-center text-[11px] text-slate-400 hidden sm:block">
                    Pintasan CAT: tekan <span class="font-mono font-semibold">A–E</span> atau <span class="font-mono font-semibold">1–5</span> untuk memilih opsi • <span class="font-mono font-semibold">← / →</span> untuk berpindah soal.
                </p>
            </form>

            {{-- Question Number Map Modal --}}
            <div x-show="showMap" x-transition.opacity @click.self="showMap = false" style="display:none;"
                 class="fixed inset-0 z-50 bg-slate-950/75 p-4 flex items-end sm:items-center justify-center">
                <div class="w-full max-w-2xl bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800 max-h-[82vh] flex flex-col gap-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-bold text-base">Peta Navigasi Soal (<span x-text="questions.length"></span> Nomor)</h3>
                            <div class="mt-1 flex flex-wrap gap-3 text-[11px] text-slate-500">
                                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-emerald-600 inline-block"></span> Terjawab</span>
                                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-amber-400 inline-block"></span> Ragu</span>
                                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-slate-200 dark:bg-slate-700 inline-block"></span> Kosong</span>
                            </div>
                        </div>
                        <button @click="showMap = false" type="button" class="rounded-lg bg-slate-100 dark:bg-slate-800 px-3 py-1.5 text-xs font-semibold cursor-pointer">Tutup</button>
                    </div>

                    <div class="grid grid-cols-5 sm:grid-cols-10 gap-2 overflow-y-auto p-1">
                        <template x-for="(q, idx) in questions" :key="'map-' + q.id">
                            <button type="button" @click="jumpTo(idx)"
                                    :class="[
                                        idx === currentIndex ? 'ring-2 ring-blue-600 ring-offset-1' : '',
                                        flagged[q.id] ? 'bg-amber-400 text-slate-950' : (answers[q.id] ? 'bg-emerald-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300')
                                    ]"
                                    class="h-10 rounded-xl font-mono text-xs font-bold cursor-pointer transition"
                                    x-text="q.number"></button>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Confirm Submit Modal --}}
            <div x-show="showConfirm" x-transition.opacity @click.self="showConfirm = false" style="display:none;"
                 class="fixed inset-0 z-50 bg-slate-950/75 p-4 flex items-center justify-center">
                <div class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-800 space-y-4">
                    <h3 class="font-bold text-lg text-slate-900 dark:text-white">Kumpulkan Simulasi CAT?</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">
                        Anda sudah menjawab <strong x-text="answeredCount()"></strong> dari <strong x-text="questions.length"></strong> soal.
                        <span x-show="answeredCount() < questions.length" class="text-amber-600 font-medium">
                            Masih ada <span x-text="questions.length - answeredCount()"></span> soal belum dijawab.
                        </span>
                    </p>
                    <div class="flex gap-2 justify-end">
                        <button @click="showConfirm = false" type="button" class="rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2 text-sm font-medium cursor-pointer">Lanjut Cek</button>
                        <button @click="clearDraft(); document.getElementById('cat-quiz-form').submit()" type="button"
                                class="rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2 text-sm font-bold cursor-pointer">
                            Ya, Kumpulkan &amp; Analisa
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
