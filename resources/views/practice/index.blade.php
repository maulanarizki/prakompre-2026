<x-app-layout title="Simulasi SKB &amp; Analisa Kelemahan — PrakomPrep 2027">
    <div x-data="{ showAdd: false, qType: 'mcq' }" class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Simulasi SKB Pranata Komputer (900+ Soal) &amp; Analisa Kelemahan</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                    9 Sesi SKB Full gabungan 6 Pokok Materi (100 soal × 90 menit/sesi) — Sesi 7–9 Standar CAT BKN CPNS 2024 (Proporsional 25/50/25 &amp; Soal Acak Lintas Materi), Sesi 4–6 HOTS Anti-Tebak, serta Sesi 1–3 Dasar/Menengah.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('practice.flashcards') }}"
                   class="rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 px-3.5 py-2 text-xs sm:text-sm font-semibold">
                    ⚡ Flashcard ({{ $totalFlashcards }})
                </a>
                <button @click="showAdd = !showAdd" type="button"
                        class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-xs sm:text-sm font-medium cursor-pointer">
                    + Tambah Soal
                </button>
            </div>
        </div>

        {{-- 9 SESI SIMULASI SKB FULL --}}
        @php
            $cpns2024Packs = $sessionPacks->where('tier', 'cpns_2024');
            $basicPacks = $sessionPacks->where('tier', 'dasar');
            $hotsPacks = $sessionPacks->where('tier', 'hots');
        @endphp
        <section class="space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">9 Paket Sesi Simulasi SKB CAT Full (Standar BKN)</h2>
                <span class="text-xs font-mono text-slate-500">Total Bank MCQ: {{ $totalMcq }} soal</span>
            </div>

            {{-- Paket Standar CPNS 2024 (Sesi 7-9) --}}
            @if ($cpns2024Packs->isNotEmpty())
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-600 text-white">BARU • STANDAR CAT BKN CPNS 2024</span>
                            <h3 class="text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-100">
                                Sesi 7–9: Paket Proporsional Mendekati Tes Prakom Ahli Pertama CPNS 2024
                            </h3>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-800/60 p-4 text-xs text-slate-700 dark:text-slate-300 space-y-2">
                        <div class="font-bold text-emerald-900 dark:text-emerald-200 flex flex-wrap items-center gap-2">
                            <span>Komposisi Standar CPNS 2024 (MenPANRB B/5457/2024 &amp; FR BKN):</span>
                            <span class="px-2 py-0.5 rounded-md bg-white/80 dark:bg-slate-900 border border-emerald-200 dark:border-emerald-800 font-mono text-[11px]">25% Mudah · 50% Sedang · 25% Sulit</span>
                            <span class="px-2 py-0.5 rounded-md bg-white/80 dark:bg-slate-900 border border-emerald-200 dark:border-emerald-800 font-mono text-[11px]">Urutan Acak Lintas Materi</span>
                            <span class="px-2 py-0.5 rounded-md bg-white/80 dark:bg-slate-900 border border-emerald-200 dark:border-emerald-800 font-mono text-[11px]">Tanpa Bocoran Label Topik</span>
                        </div>
                        <div class="flex flex-wrap gap-2 text-[11px] font-mono">
                            <span class="px-2 py-0.5 rounded bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">PRAKOM-01 IT Enterprise: 16</span>
                            <span class="px-2 py-0.5 rounded bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">PRAKOM-02 MLTI: 16</span>
                            <span class="px-2 py-0.5 rounded bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">PRAKOM-03 Pengelolaan Data: 18</span>
                            <span class="px-2 py-0.5 rounded bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">PRAKOM-04 Manrisk TI: 16</span>
                            <span class="px-2 py-0.5 rounded bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">PRAKOM-05 Infrastruktur TI: 17</span>
                            <span class="px-2 py-0.5 rounded bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">PRAKOM-06 SI &amp; Multimedia: 17</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach ($cpns2024Packs as $packKey => $packMeta)
                            @php
                                $stat = $diagnostics['session_stats'][$packKey] ?? ['attempts' => 0, 'latest_score' => null, 'best_score' => null];
                                $count = $sessionCounts[$packKey] ?? 0;
                            @endphp
                            <div class="rounded-2xl bg-white dark:bg-slate-900 border-2 border-emerald-300 dark:border-emerald-700 p-5 flex flex-col justify-between gap-4 shadow-xs">
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-1.5 text-xs mb-2">
                                        <span class="px-2.5 py-0.5 rounded-full font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200">
                                            {{ $count }} Soal • 90 Menit
                                        </span>
                                        @if ($stat['attempts'] > 0)
                                            <span class="px-2 py-0.5 rounded-full font-mono font-bold {{ $stat['best_score'] >= 80 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                                Terbaik: {{ number_format($stat['best_score'], 0) }}
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                                {{ $packMeta['tier_label'] }}
                                            </span>
                                        @endif
                                    </div>
                                    <h4 class="font-bold text-base text-slate-900 dark:text-white">{{ $packMeta['title'] }}</h4>
                                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                                        {{ $packMeta['description'] }}
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    @if ($stat['latest_score'] !== null)
                                        <div class="text-xs text-slate-500 flex justify-between">
                                            <span>Terakhir: <strong>{{ number_format($stat['latest_score'], 0) }}/100</strong></span>
                                            <span>{{ $stat['attempts'] }}x percobaan</span>
                                        </div>
                                    @endif
                                    <a href="{{ route('practice.quiz', ['session_pack' => $packKey]) }}"
                                       class="block w-full text-center rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white py-2.5 text-sm font-semibold transition shadow-xs">
                                        {{ $stat['attempts'] > 0 ? 'Kerjakan Ulang ' . $packMeta['title'] : 'Mulai ' . $packMeta['title'] . ' →' }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Paket Lanjutan HOTS (Sesi 4-6) --}}
            @if ($hotsPacks->isNotEmpty())
                <div class="space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-600 text-white">BARU • HOTS ANTI-TEBAK</span>
                            <h3 class="text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-100">
                                Sesi 4–6: Level Lanjutan, Studi Kasus, Kalkulasi &amp; Pembahasan Lengkap A–E
                            </h3>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach ($hotsPacks as $packKey => $packMeta)
                            @php
                                $stat = $diagnostics['session_stats'][$packKey] ?? ['attempts' => 0, 'latest_score' => null, 'best_score' => null];
                                $count = $sessionCounts[$packKey] ?? 0;
                            @endphp
                            <div class="rounded-2xl bg-blue-50/50 dark:bg-blue-950/20 border-2 border-blue-200 dark:border-blue-800 p-5 flex flex-col justify-between gap-4 shadow-xs">
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-1.5 text-xs mb-2">
                                        <span class="px-2.5 py-0.5 rounded-full font-semibold bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-200">
                                            {{ $count }} Soal • 90 Menit
                                        </span>
                                        @if ($stat['attempts'] > 0)
                                            <span class="px-2 py-0.5 rounded-full font-mono font-bold {{ $stat['best_score'] >= 80 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                                Terbaik: {{ number_format($stat['best_score'], 0) }}
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                                                {{ $packMeta['tier_label'] }}
                                            </span>
                                        @endif
                                    </div>
                                    <h4 class="font-bold text-base text-slate-900 dark:text-white">{{ $packMeta['title'] }}</h4>
                                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                                        {{ $packMeta['description'] }}
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    @if ($stat['latest_score'] !== null)
                                        <div class="text-xs text-slate-500 flex justify-between">
                                            <span>Terakhir: <strong>{{ number_format($stat['latest_score'], 0) }}/100</strong></span>
                                            <span>{{ $stat['attempts'] }}x percobaan</span>
                                        </div>
                                    @endif
                                    <a href="{{ route('practice.quiz', ['session_pack' => $packKey]) }}"
                                       class="block w-full text-center rounded-xl bg-blue-600 hover:bg-blue-700 text-white py-2.5 text-sm font-semibold transition shadow-xs">
                                        {{ $stat['attempts'] > 0 ? 'Kerjakan Ulang ' . $packMeta['title'] : 'Mulai ' . $packMeta['title'] . ' →' }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Paket Dasar & Menengah (Sesi 1-3) --}}
            @if ($basicPacks->isNotEmpty())
                <div class="space-y-2.5">
                    <h3 class="text-xs sm:text-sm font-semibold text-slate-600 dark:text-slate-400">
                        Sesi 1–3: Pondasi Konsep &amp; Komprehensif Standar
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach ($basicPacks as $packKey => $packMeta)
                            @php
                                $stat = $diagnostics['session_stats'][$packKey] ?? ['attempts' => 0, 'latest_score' => null, 'best_score' => null];
                                $count = $sessionCounts[$packKey] ?? 0;
                            @endphp
                            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 flex flex-col justify-between gap-4 shadow-xs">
                                <div>
                                    <div class="flex items-center justify-between text-xs mb-2">
                                        <span class="px-2.5 py-0.5 rounded-full font-semibold bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-200">
                                            {{ $count }} Soal • 90 Menit
                                        </span>
                                        @if ($stat['attempts'] > 0)
                                            <span class="px-2 py-0.5 rounded-full font-mono font-bold {{ $stat['best_score'] >= 80 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                                Terbaik: {{ number_format($stat['best_score'], 0) }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">Belum Dikerjakan</span>
                                        @endif
                                    </div>
                                    <h4 class="font-bold text-base text-slate-900 dark:text-white">{{ $packMeta['title'] }}</h4>
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        {{ $packMeta['description'] }}
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    @if ($stat['latest_score'] !== null)
                                        <div class="text-xs text-slate-500 flex justify-between">
                                            <span>Terakhir: <strong>{{ number_format($stat['latest_score'], 0) }}/100</strong></span>
                                            <span>{{ $stat['attempts'] }}x percobaan</span>
                                        </div>
                                    @endif
                                    <a href="{{ route('practice.quiz', ['session_pack' => $packKey]) }}"
                                       class="block w-full text-center rounded-xl bg-[#0F2A4A] hover:bg-blue-700 text-white py-2.5 text-sm font-semibold transition">
                                        {{ $stat['attempts'] > 0 ? 'Kerjakan Ulang ' . $packMeta['title'] : 'Mulai ' . $packMeta['title'] . ' →' }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        {{-- ANALISA KELEMAHAN MATERI (DIAGNOSTIC PANEL) --}}
        <section class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 sm:p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Analisa Kelemahan Materi (Lintas Semua Simulasi)</h2>
                    <p class="text-xs text-slate-500">
                        Zona Merah (&lt; 65%) • Zona Kuning (65–79%) • Zona Hijau (≥ 80% Siap Ujian)
                    </p>
                </div>
                @if ($diagnostics['wrong_count'] > 0)
                    <a href="{{ route('practice.quiz', ['retry_wrong' => 1]) }}"
                       class="rounded-xl bg-rose-600 hover:bg-rose-500 text-white px-4 py-2 text-xs font-semibold text-center shrink-0">
                        🎯 Latih Ulang Soal Salah ({{ $diagnostics['wrong_count'] }} Soal)
                    </a>
                @endif
            </div>

            @if (!$diagnostics['has_attempts'])
                <div class="rounded-xl bg-blue-50/70 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800/50 p-4 text-xs sm:text-sm text-blue-900 dark:text-blue-200">
                    Anda belum menyelesaikan simulasi SKB. Kerjakan <strong>Sesi 7: Simulasi CPNS 2024 #1 (Proporsional BKN)</strong> atau <strong>Sesi 4</strong> di atas agar sistem memetakan materi yang masih lemah dan memberi rekomendasi modul belajar.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach ($diagnostics['topic_diagnostics']->sortBy(fn ($d) => $d['accuracy'] ?? 999) as $diag)
                        @php
                            $badgeClass = match($diag['zone']) {
                                'red' => 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300',
                                'amber' => 'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300',
                                'green' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300',
                                default => 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400',
                            };
                            $zoneLabel = match($diag['zone']) {
                                'red' => 'Lemah — Prioritas Review',
                                'amber' => 'Cukup — Perlu Penguatan',
                                'green' => 'Kuat — Siap',
                                default => 'Belum Diuji',
                            };
                        @endphp
                        <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-3.5 space-y-2">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-bold text-slate-900 dark:text-white truncate">{{ $diag['title'] }}</span>
                                <span class="px-2 py-0.5 rounded-full font-semibold shrink-0 {{ $badgeClass }}">
                                    {{ $diag['accuracy'] !== null ? $diag['accuracy'].'%' : '-' }} • {{ $zoneLabel }}
                                </span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                <div class="h-full rounded-full {{ $diag['zone'] === 'red' ? 'bg-rose-500' : ($diag['zone'] === 'amber' ? 'bg-amber-500' : ($diag['zone'] === 'green' ? 'bg-emerald-500' : 'bg-slate-300')) }}"
                                     style="width: {{ $diag['accuracy'] ?? 0 }}%"></div>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                                <span>Benar {{ $diag['total_correct'] }}/{{ $diag['total_answered'] }} soal</span>
                                <div class="flex gap-2">
                                    @if ($diag['primary_subtopic'])
                                        <a href="{{ route('subtopics.study', $diag['primary_subtopic']) }}" class="text-blue-600 font-semibold hover:underline">Baca Materi &amp; PDF →</a>
                                    @endif
                                    <a href="{{ route('practice.quiz', ['topic_id' => $diag['topic']->id]) }}" class="text-slate-700 dark:text-slate-300 font-semibold hover:underline">Drill Topik</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Add Question Drawer --}}
        <div x-show="showAdd" x-transition style="display:none;"
             class="rounded-2xl bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-800 p-5 sm:p-6">
            <h2 class="font-bold text-base mb-4">Tambah Soal Kasus CAT / Flashcard</h2>
            <form method="POST" action="{{ route('practice.store-question') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium mb-1">Pokok Materi</label>
                        <select name="topic_id" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                            @foreach ($topics as $t)
                                <option value="{{ $t->id }}" @selected($selectedTopicId === $t->id)>{{ $t->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Tipe Item</label>
                        <select name="q_type" x-model="qType" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                            <option value="mcq">Soal Pilihan Ganda CAT</option>
                            <option value="flashcard">Kartu Flashcard Konsep</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Referensi Modul / Regulasi</label>
                        <input type="text" name="source_ref" placeholder="Misal: Modul IT Enterprise Pusdiklat BPS / Perpres 132/2022"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium mb-1">Pertanyaan / Skenario Kasus / Sisi Depan Kartu</label>
                    <textarea name="stem" rows="3" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 p-3 text-sm"></textarea>
                </div>

                <div x-show="qType === 'mcq'" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="option_a" placeholder="Opsi A (wajib jika PG)" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    <input type="text" name="option_b" placeholder="Opsi B (wajib jika PG)" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    <input type="text" name="option_c" placeholder="Opsi C" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    <input type="text" name="option_d" placeholder="Opsi D" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    <input type="text" name="option_e" placeholder="Opsi E" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-medium mb-1" x-text="qType === 'mcq' ? 'Kunci Jawaban (A/B/C/D/E)' : 'Jawaban Inti / Sisi Belakang Kartu'"></label>
                    <textarea name="correct_answer" rows="2" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 p-2.5 text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-medium mb-1">Pembahasan Lengkap (Markdown)</label>
                    <textarea name="explanation_md" rows="3" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 p-2.5 text-sm"></textarea>
                </div>

                <button type="submit" class="rounded-xl bg-blue-600 text-white px-4 py-2 text-sm font-semibold cursor-pointer">Simpan ke Bank Soal</button>
            </form>
        </div>

        {{-- Per-Topic Drill Launcher --}}
        <section class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Latihan Fokus per Pokok Materi (HOTS &amp; CPNS 2024 Sesi 4–9)</h2>
                <span class="text-xs text-slate-500">Default mengambil soal level lanjutan &amp; standar CPNS 2024 (35 soal/sesi)</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-4">
                @foreach ($topics->where('mcq_count', '>', 0) as $t)
                    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 sm:p-5 flex flex-col justify-between gap-3">
                        <div>
                            <span class="text-xs font-mono text-blue-600 dark:text-blue-400">{{ $t->code }}</span>
                            <h3 class="font-bold text-sm text-slate-900 dark:text-white mt-0.5">{{ $t->title }}</h3>
                            <p class="text-xs text-slate-500 mt-1">{{ $t->mcq_count }} Soal Kasus CAT • {{ $t->flashcard_count }} Flashcard</p>
                        </div>
                        <div class="flex gap-2 text-xs">
                            <a href="{{ route('practice.quiz', ['topic_id' => $t->id]) }}"
                               class="flex-1 text-center rounded-xl bg-blue-600 hover:bg-blue-700 text-white py-2.5 font-semibold">
                                Latihan HOTS Topik
                            </a>
                            @if ($t->flashcard_count > 0)
                                <a href="{{ route('practice.flashcards', ['topic_id' => $t->id]) }}"
                                   class="rounded-xl border border-slate-200 dark:border-slate-700 px-3.5 py-2.5 font-medium">
                                    Flashcard
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Strategi SKB Full CAT & Attempt History --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
            <div class="xl:col-span-7 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 sm:p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-bold">Strategi Ujian SKB 100% CAT BKN (BPS)</h2>
                    <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 font-semibold">Bobot 60% Full CAT</span>
                </div>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                    Seleksi SKB di BPS menggunakan <strong>100% CAT BKN</strong> (100 soal dalam 90 menit = ~54 detik/soal, tanpa wawancara, psikotes, maupun tes praktik). Fokuskan latihan pada akurasi tinggi dan manajemen waktu di seluruh 6 Pokok Materi MenPANRB B/5457/2024:
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                    @foreach ($topics->where('category', 'inti') as $coreTopic)
                        <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-3 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <div class="font-mono text-[11px] text-blue-600 dark:text-blue-400">{{ $coreTopic->code }}</div>
                                <div class="font-semibold text-slate-900 dark:text-white truncate">{{ $coreTopic->title }}</div>
                            </div>
                            <span class="font-mono text-slate-500 shrink-0">{{ $coreTopic->mcq_count }} MCQ</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="xl:col-span-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-bold">Log Tes &amp; Riwayat Simulasi CAT</h2>
                        <p class="text-[11px] text-slate-500">Klik log tes untuk melihat list soal, pembahasan detail &amp; link referensi.</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 shrink-0">
                        {{ $totalAttempts }} log
                    </span>
                </div>
                <div class="space-y-2.5 text-xs max-h-[420px] overflow-y-auto pr-1">
                    @forelse ($attempts as $att)
                        @php $wrongTotal = max(0, $att->total_questions - $att->correct_count); @endphp
                        <a href="{{ route('practice.attempts.show', $att) }}"
                           class="group block rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 hover:border-blue-500/60 hover:bg-blue-50/40 dark:hover:bg-blue-950/20 transition">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-semibold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">
                                            @if ($att->session_pack)
                                                Simulasi Full #{{ str_replace('session_', '', $att->session_pack) }}
                                            @elseif ($att->topic)
                                                {{ $att->topic->short_label }}
                                            @else
                                                Latihan Gabungan
                                            @endif
                                        </span>
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-medium {{ $att->mode === 'cat_simulation' ? 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}">
                                            {{ $att->mode === 'cat_simulation' ? 'CAT Full' : 'Latihan' }}
                                        </span>
                                    </div>
                                    <div class="text-slate-500 mt-1">
                                        {{ $att->created_at->format('d M Y H:i') }} • Benar {{ $att->correct_count }}/{{ $att->total_questions }}
                                        @if ($wrongTotal > 0)
                                            <span class="text-rose-600 dark:text-rose-400 font-medium">({{ $wrongTotal }} salah)</span>
                                        @endif
                                        • {{ gmdate('i\m s\s', (int) $att->duration_seconds) }}
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="font-mono text-base font-bold {{ $att->score >= 80 ? 'text-emerald-600' : ($att->score >= 65 ? 'text-amber-600' : 'text-rose-600') }}">
                                        {{ number_format($att->score, 0) }}
                                    </div>
                                    <div class="text-[11px] font-semibold text-blue-600 dark:text-blue-400 group-hover:underline">
                                        Pembahasan →
                                    </div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <p class="text-slate-500">Belum ada riwayat pengerjaan simulasi CAT. Mulai kerjakan salah satu sesi untuk mencatat log tes pertama Anda.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
