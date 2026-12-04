<x-app-layout title="Dashboard Cockpit — PrakomPrep 2027">
    @php
        $user = auth()->user();
        $hasAvatar = $profile?->avatar_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($profile->avatar_path);
    @endphp
    <div class="space-y-5 sm:space-y-6">
        {{-- Candidate Identity + Urgent Milestone Banner --}}
        <div class="rounded-2xl bg-gradient-to-r from-[#0F2A4A] to-[#163a66] text-white p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-3.5 sm:gap-4">
                @if ($hasAvatar)
                    <img src="{{ route('profile.avatar') }}" alt="{{ $user->name }}"
                         class="w-14 h-16 sm:w-16 sm:h-20 rounded-xl object-cover object-top border-2 border-amber-300/70 shadow shrink-0">
                @endif
                <div class="space-y-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold text-amber-300">
                        <span>{{ $user->name }}</span>
                        <span>•</span>
                        <span>SKD 2024: {{ $profile?->skdTotal() ?? '-' }} (Lolos PG)</span>
                        <span>•</span>
                        <span>Pranata Komputer Ahli Pertama — {{ $formation['short_agency'] ?? 'BPS Jatim' }} ({{ $formation['quota'] ?? 18 }} Formasi)</span>
                    </div>
                    @if ($nextCriticalMilestone)
                        @php $daysLeft = $nextCriticalMilestone->daysRemaining(); @endphp
                        <h2 class="text-sm sm:text-lg font-bold leading-snug">
                            [H-{{ $daysLeft }}] {{ $nextCriticalMilestone->title }}
                        </h2>
                        <p class="text-xs text-blue-100/90 line-clamp-2">{{ $nextCriticalMilestone->description }}</p>
                    @endif
                </div>
            </div>
            <div class="flex flex-wrap gap-2 shrink-0">
                <a href="{{ route('practice.index') }}"
                   class="flex-1 sm:flex-none text-center rounded-xl bg-blue-500 hover:bg-blue-400 text-white px-4 py-2.5 text-xs font-bold transition">
                    Simulasi 6 Sesi SKB →
                </a>
                <a href="{{ route('sscasn.index') }}"
                   class="flex-1 sm:flex-none text-center rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 px-4 py-2.5 text-xs font-bold transition">
                    Cek SKD &amp; Berkas
                </a>
            </div>
        </div>

        {{-- Top 4 KPI Cards --}}
        <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
            {{-- Card 1: SKD 2024 Status --}}
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 sm:p-5">
                <div class="flex items-center justify-between text-[11px] sm:text-xs text-slate-500">
                    <span>SKD 2024 (40%)</span>
                    <span class="font-mono font-semibold text-emerald-600">✓ PG Lolos</span>
                </div>
                @if ($profile && $profile->hasSkdScores())
                    <div class="mt-1.5 flex items-baseline gap-1.5">
                        <span class="text-2xl font-bold font-mono text-slate-900 dark:text-white">{{ $profile->skdTotal() }}</span>
                        <span class="text-xs text-slate-400">/ 550</span>
                    </div>
                    <div class="mt-1.5 text-[11px] sm:text-xs text-slate-500">
                        TWK {{ $profile->skd_2024_twk }} • TIU {{ $profile->skd_2024_tiu }} • TKP {{ $profile->skd_2024_tkp }}
                    </div>
                @else
                    <div class="mt-2 text-base font-bold text-amber-600">Belum Diinput</div>
                @endif
            </div>

            {{-- Card 2: Penguasaan 6 Pokok Materi --}}
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 sm:p-5">
                <div class="flex items-center justify-between text-[11px] sm:text-xs text-slate-500">
                    <span>Materi SKB</span>
                    <span class="font-mono font-semibold text-indigo-600">60% Total (Full CAT)</span>
                </div>
                <div class="mt-1.5 flex items-baseline gap-1.5">
                    <span class="text-2xl font-bold font-mono text-slate-900 dark:text-white">{{ $overallMastery }}%</span>
                    <span class="text-xs text-slate-400">6 Pokok</span>
                </div>
                <div class="mt-2.5 w-full h-2 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                    <div class="h-full bg-blue-600 rounded-full" style="width: {{ $overallMastery }}%"></div>
                </div>
            </div>

            {{-- Card 3: Simulasi Full & Berkas --}}
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 sm:p-5">
                <div class="flex items-center justify-between text-[11px] sm:text-xs text-slate-500">
                    <span>Sesi SKB Full</span>
                    <span class="font-mono text-emerald-600">{{ $skbCatDaysLeft !== null ? 'H-'.$skbCatDaysLeft : '' }}</span>
                </div>
                <div class="mt-1.5 flex items-baseline gap-1.5">
                    <span class="text-2xl font-bold font-mono text-slate-900 dark:text-white">
                        {{ $diagnostics['avg_full_score'] !== null ? number_format($diagnostics['avg_full_score'], 0) : '-' }}
                    </span>
                    <span class="text-xs text-slate-500">rata-rata</span>
                </div>
                <div class="mt-1.5 text-[11px] sm:text-xs text-slate-500">
                    Berkas SSCASN: <strong>{{ $requiredDocsDone }}/{{ $requiredDocsTotal }}</strong> • Modul: {{ $resourceStats['core_read'] }}/{{ $resourceStats['core_total'] }}
                </div>
            </div>

            {{-- Card 4: Proyeksi Nilai Akhir --}}
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 sm:p-5">
                <div class="flex items-center justify-between text-[11px] sm:text-xs text-slate-500">
                    <span>Proyeksi Akhir</span>
                    <span class="font-mono text-slate-400">7h: {{ $weeklyMinutes }}m</span>
                </div>
                <div class="mt-1.5 flex items-baseline gap-1.5">
                    <span class="text-2xl font-bold font-mono text-emerald-600 dark:text-emerald-400">
                        {{ $projection['total_final'] ?? '0.00' }}
                    </span>
                    <span class="text-xs text-slate-400">/ 100</span>
                </div>
                <div class="mt-1.5 text-[11px] sm:text-xs text-slate-500">
                    SKD {{ $projection['skd_weighted'] ?? 0 }} + SKB CAT {{ $projection['skb_cat_weighted'] ?? 0 }}
                </div>
            </div>
        </div>

        {{-- Analisa Kelemahan & Quick Resume --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">Lanjut Belajar Terakhir</div>
                    @if ($lastStudied)
                        <h3 class="mt-1 text-base sm:text-lg font-bold text-slate-900 dark:text-white">{{ $lastStudied->title }}</h3>
                        <p class="text-xs text-slate-500">{{ $lastStudied->topic->title }} • Status: {{ $lastStudied->statusLabel() }}</p>
                    @else
                        <p class="mt-1 text-sm text-slate-500">Pilih materi pertama Anda dari Peta Materi SKB.</p>
                    @endif
                </div>
                @if ($lastStudied)
                    <a href="{{ route('subtopics.study', $lastStudied) }}"
                       class="rounded-xl bg-[#0F2A4A] hover:bg-blue-700 text-white px-4 py-2.5 text-xs sm:text-sm font-semibold shrink-0 text-center">
                        Baca PDF &amp; Rangkuman →
                    </a>
                @endif
            </div>

            <div class="rounded-2xl bg-amber-50/70 dark:bg-amber-950/20 border border-amber-200 dark:border-amber-800/50 p-5 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-800 dark:text-amber-300">
                        {{ $diagnostics['has_attempts'] ? 'Kelemahan Dari Simulasi' : 'Prioritas Review' }}
                    </span>
                    <a href="{{ route('practice.index') }}" class="text-[11px] text-blue-600 font-semibold hover:underline">Detail →</a>
                </div>

                @if ($diagnostics['has_attempts'] && $diagnostics['weak_topics']->isNotEmpty())
                    @foreach ($diagnostics['weak_topics']->take(3) as $wt)
                        <a href="{{ route('topics.show', $wt['topic']) }}" class="flex items-center justify-between text-xs py-0.5 hover:underline">
                            <span class="font-medium text-slate-800 dark:text-slate-200 truncate pr-2">{{ $wt['title'] }}</span>
                            <span class="font-mono font-bold {{ $wt['zone'] === 'red' ? 'text-rose-600' : 'text-amber-700' }}">{{ $wt['accuracy'] }}%</span>
                        </a>
                    @endforeach
                @else
                    @foreach ($weakestTopics as $wt)
                        <a href="{{ route('topics.show', $wt['slug']) }}" class="flex items-center justify-between text-xs py-0.5 hover:underline">
                            <span class="font-medium text-slate-800 dark:text-slate-200 truncate pr-2">{{ $wt['title'] }}</span>
                            <span class="font-mono font-bold text-amber-700 dark:text-amber-300">{{ $wt['percent'] }}%</span>
                        </a>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- 6 Pokok Materi Progress + Radar Chart --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
            <div class="xl:col-span-7 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">Progres 6 Pokok Materi SKB CAT</h2>
                        <p class="text-xs text-slate-500">Kisi-kisi MenPANRB 2024 • Klik materi untuk membaca rangkuman, PDF &amp; link modul valid.</p>
                    </div>
                    <a href="{{ route('topics.index') }}" class="text-xs font-medium text-blue-600 hover:underline shrink-0">Lihat Semua →</a>
                </div>

                <div class="space-y-3">
                    @foreach ($topicMetrics as $tm)
                        <a href="{{ route('topics.show', $tm['slug']) }}" class="block group">
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-medium text-slate-700 dark:text-slate-200 group-hover:text-blue-600 truncate pr-2">
                                    <span class="font-mono text-slate-400 mr-1">{{ $tm['code'] }}</span> {{ $tm['title'] }}
                                </span>
                                <span class="font-mono font-semibold shrink-0">{{ $tm['percent'] }}%</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                <div class="h-full rounded-full transition-all {{ $tm['percent'] >= 75 ? 'bg-emerald-500' : ($tm['percent'] > 0 ? 'bg-blue-600' : 'bg-slate-300 dark:bg-slate-700') }}"
                                     style="width: {{ $tm['percent'] }}%"></div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="xl:col-span-5 space-y-6">
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 sm:p-6">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white mb-2">Radar Kesiapan Kompetensi SKB</h2>
                    <div class="h-64 sm:h-72 flex items-center justify-center">
                        <canvas id="masteryRadarChart"></canvas>
                    </div>
                </div>

                {{-- Official Portals --}}
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Tautan Resmi Seleksi BPS 2026</h3>
                    <div class="space-y-2 text-xs">
                        @foreach ($officialLinks as $ol)
                            <a href="{{ $ol['url'] }}" target="_blank" rel="noopener noreferrer"
                               class="flex items-center justify-between rounded-xl border border-slate-100 dark:border-slate-800 px-3 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-800">
                                <span class="font-medium text-blue-600 dark:text-blue-400">{{ $ol['title'] }}</span>
                                <span class="text-slate-400">↗</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('masteryRadarChart');
            if (!ctx || !window.Chart) return;

            const labels = @json($topicMetrics->pluck('short_label')->values());
            const values = @json($topicMetrics->pluck('percent')->values());

            new window.Chart(ctx, {
                type: 'radar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Penguasaan (%)',
                        data: values,
                        backgroundColor: 'rgba(37, 99, 235, 0.18)',
                        borderColor: '#2563EB',
                        borderWidth: 2,
                        pointBackgroundColor: '#0F2A4A',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            min: 0,
                            max: 100,
                            ticks: { stepSize: 25, display: false },
                            pointLabels: { font: { size: 10 } }
                        }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        });
    </script>
</x-app-layout>
