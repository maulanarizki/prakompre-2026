<x-app-layout title="Benchmark &amp; Perankingan SKD + SKB CAT — PrakomPrep 2027">
    <div x-data="{ showUpload: false }" class="space-y-6">
        {{-- Header & Sync Controls --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    Benchmark &amp; Perankingan SKD + SKB CAT — Pranata Komputer Ahli Pertama
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                    Perankingan spesifik menggunakan <strong>40% SKD + 60% SKB CAT saja</strong> (mengabaikan tes praktik, psikotes, dan wawancara agar adil dengan skema Full CAT BPS), lengkap dengan skor log simulasi SKB terakhir Anda.
                </p>
            </div>
            <div class="flex flex-wrap gap-2 shrink-0">
                <form method="POST" action="{{ route('benchmarks.sync') }}">
                    @csrf
                    <button type="submit" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-xs sm:text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 cursor-pointer">
                        ⟳ Sinkronkan Folder PDF
                    </button>
                </form>
                <button @click="showUpload = !showUpload" type="button"
                        class="rounded-xl bg-[#0F2A4A] hover:bg-blue-700 text-white px-4 py-2 text-xs sm:text-sm font-semibold cursor-pointer">
                    + Upload PDF Pengumuman Baru
                </button>
            </div>
        </div>

        {{-- Drawer Upload PDF Baru --}}
        <div x-show="showUpload" x-transition style="display:none;"
             class="rounded-2xl bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-800 p-5 sm:p-6 space-y-3">
            <h2 class="font-bold text-base">Ekstrak Otomatis PDF Pengumuman SKD &amp; SKB Lainnya</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Mendukung format resmi <strong>Lampiran Rincian SSCASN BKN</strong> maupun <strong>Tabel Rekap Integrasi</strong>. Sistem otomatis hanya mengambil peserta berjabatan <strong>PRANATA KOMPUTER AHLI PERTAMA</strong>.
            </p>
            <form method="POST" action="{{ route('benchmarks.upload') }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row sm:items-center gap-3">
                @csrf
                <input type="file" name="pdf_file" accept=".pdf,application/pdf" required
                       class="flex-1 block text-xs sm:text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700">
                <div class="flex gap-2">
                    <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 text-xs sm:text-sm font-semibold cursor-pointer">
                        Ekstrak &amp; Simpan
                    </button>
                    <button type="button" @click="showUpload = false" class="rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2.5 text-xs sm:text-sm cursor-pointer">
                        Batal
                    </button>
                </div>
            </form>
        </div>

        {{-- Hero Comparison Banner: Skor Anda (SKD + Log Simulasi SKB Terakhir) vs Peraih Tertinggi SKD + SKB CAT --}}
        <div class="rounded-2xl bg-gradient-to-r from-[#0F2A4A] to-[#163a66] text-white p-5 grid grid-cols-1 xl:grid-cols-12 gap-5 items-center shadow-sm">
            <div class="xl:col-span-5 space-y-2">
                <div class="text-xs uppercase tracking-wider text-amber-300 font-semibold">
                    Posisi Anda vs Tertinggi SKD + SKB CAT (40% / 60%)
                </div>
                <div class="text-lg sm:text-xl font-bold leading-snug">
                    {{ auth()->user()->name }} — Total Aktual:
                    <span class="font-mono text-emerald-300">{{ number_format($userStats['final_score'], 3) }}</span>
                    <span class="text-sm font-normal text-blue-200">(Peringkat #{{ $userStats['cat_rank'] }} dari {{ $userStats['cat_pool_count'] }})</span>
                </div>
                <p class="text-xs text-blue-100/95 leading-relaxed">
                    SKD 2024: <strong>{{ $userStats['skd_total'] }}</strong> ({{ number_format($userStats['skd_weighted'], 3) }}/40%)
                    +
                    @if ($latestAttempt)
                        Log Simulasi SKB Terakhir:
                        <a href="{{ route('practice.attempts.show', $latestAttempt) }}" class="underline font-semibold text-amber-200 hover:text-white">
                            {{ number_format($userStats['skb_cat_score'], 2) }} ({{ number_format($userStats['skb_weighted'], 3) }}/60%) ↗
                        </a>.
                    @else
                        <span class="text-amber-200 font-semibold">Belum ada log simulasi SKB</span>
                        (<a href="{{ route('practice.index') }}" class="underline hover:text-white">Kerjakan Simulasi CAT →</a>).
                    @endif
                </p>

                @if ($topCatCompetitor)
                    @php
                        $topScore = $topCatCompetitor->catOnlyFinalScore();
                        $gap = $userStats['gap_to_top'];
                    @endphp
                    <div class="rounded-xl bg-white/10 border border-white/15 px-3 py-2 text-xs leading-relaxed">
                        <div>
                            Target Motivasi #1 SKD+CAT:
                            <strong class="text-amber-300">{{ $topCatCompetitor->participant_name }}</strong>
                            ({{ $topCatCompetitor->institution }}) = <strong class="font-mono">{{ number_format($topScore, 3) }}</strong>
                        </div>
                        <div class="mt-0.5 {{ $gap >= 0 ? 'text-emerald-300' : 'text-blue-100' }}">
                            @if ($gap >= 0)
                                🎉 Unggul <strong>+{{ number_format($gap, 3) }} poin</strong> di atas {{ $topCatCompetitor->participant_name }}! Pertahankan konsistensi Anda.
                            @else
                                🔥 Selisih <strong>{{ number_format($gap, 3) }} poin</strong> dari {{ $topCatCompetitor->participant_name }}
                                — kejar skor SKB CAT ≥ <strong class="font-mono text-amber-200">{{ number_format($userStats['needed_skb_for_top'], 2) }}</strong> untuk melampaui #1!
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <div class="xl:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                <div class="rounded-xl bg-white/10 p-3">
                    <div class="text-blue-200">Peringkat Anda (CAT)</div>
                    <div class="text-2xl font-bold font-mono mt-0.5 text-emerald-300">#{{ $userStats['cat_rank'] }}</div>
                    <div class="text-[11px] text-blue-100">dari {{ $userStats['cat_pool_count'] }} (CAT Murni + Anda)</div>
                </div>
                <div class="rounded-xl bg-white/10 p-3">
                    <div class="text-blue-200">SKD Anda vs Lulus CAT</div>
                    <div class="text-xl font-bold font-mono mt-0.5">{{ $userStats['skd_total'] }}</div>
                    <div class="text-[11px] text-emerald-300">Rata² Lulus: {{ $overallStats['avg_passed_skd'] ?? '-' }}</div>
                </div>
                <div class="rounded-xl bg-white/10 p-3">
                    <div class="text-blue-200">Log SKB Terakhir</div>
                    <div class="text-xl font-bold font-mono mt-0.5">{{ $latestAttempt ? number_format($userStats['skb_cat_score'], 2) : '-' }}</div>
                    <div class="text-[11px] text-blue-100">Rata² Lulus CAT: {{ $overallStats['avg_passed_skb_cat'] ?? '-' }}</div>
                </div>
                <div class="rounded-xl bg-white/10 p-3">
                    <div class="text-blue-200">Tertinggi SKD+CAT</div>
                    <div class="text-xl font-bold font-mono mt-0.5 text-amber-300">
                        {{ $topCatCompetitor ? number_format($topCatCompetitor->catOnlyFinalScore(), 3) : '-' }}
                    </div>
                    <div class="text-[11px] text-amber-200 truncate" title="{{ $topCatCompetitor?->participant_name }}">
                        {{ $topCatCompetitor?->participant_name ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Institution Summary Cards --}}
        <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach ($institutionSummaries as $sum)
                <a href="{{ route('benchmarks.index', array_merge($filters, ['institution' => $filters['institution'] === $sum['institution'] ? '' : $sum['institution'], 'cat_scope' => $filters['institution'] === $sum['institution'] ? 'explicit_cat' : 'all'])) }}"
                   class="rounded-2xl bg-white dark:bg-slate-900 border p-5 transition flex flex-col justify-between gap-3 {{ $filters['institution'] === $sum['institution'] ? 'border-blue-600 ring-2 ring-blue-500/30' : 'border-slate-200 dark:border-slate-800 hover:border-blue-400' }}">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="font-bold text-sm sm:text-base text-slate-900 dark:text-white leading-snug">{{ $sum['institution'] }}</h2>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300 shrink-0">
                                {{ $sum['passed_count'] }}/{{ $sum['total'] }} Lulus
                            </span>
                        </div>
                        <div class="mt-1 flex flex-wrap items-center gap-1.5 text-[10px]">
                            <span class="px-2 py-0.5 rounded font-semibold {{ $sum['has_explicit_cat'] ? 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' }}">
                                {{ $sum['has_explicit_cat'] ? '✓ Rincian SKB CAT Murni' : 'Rekap SKB Total (Sub-CAT tak dirinci PDF)' }}
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1.5 truncate" title="{{ implode(', ', $sum['source_files']) }}">
                            Sumber: {{ implode(', ', $sum['source_files']) }}
                        </p>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100 dark:border-slate-800 text-xs">
                        <div>
                            <div class="text-slate-400 text-[11px]">Min (SKD+CAT)</div>
                            <div class="font-mono font-bold text-slate-800 dark:text-slate-200">{{ $sum['min_passed_final'] !== null ? number_format($sum['min_passed_final'], 3) : '-' }}</div>
                        </div>
                        <div>
                            <div class="text-slate-400 text-[11px]">Rata² Lulus</div>
                            <div class="font-mono font-bold text-blue-600 dark:text-blue-400">{{ $sum['avg_passed_final'] !== null ? number_format($sum['avg_passed_final'], 3) : '-' }}</div>
                        </div>
                        <div>
                            <div class="text-slate-400 text-[11px]">Max (SKD+CAT)</div>
                            <div class="font-mono font-bold text-emerald-600 dark:text-emerald-400">{{ $sum['max_passed_final'] !== null ? number_format($sum['max_passed_final'], 3) : '-' }}</div>
                        </div>
                    </div>
                    <div class="text-[11px] text-slate-500 flex justify-between">
                        <span>Rata² SKD Lulus: <strong class="font-mono">{{ $sum['avg_passed_skd'] ?? '-' }}</strong></span>
                        <span>Rata² SKB {{ $sum['has_explicit_cat'] ? 'CAT' : 'Total' }}: <strong class="font-mono">{{ $sum['avg_passed_skb'] ?? '-' }}</strong></span>
                    </div>
                </a>
            @endforeach
        </section>

        {{-- Scope Tabs & Filters --}}
        <div class="space-y-3">
            <div class="flex flex-wrap gap-2 text-xs font-semibold">
                <a href="{{ route('benchmarks.index', array_merge($filters, ['cat_scope' => 'explicit_cat', 'institution' => ''])) }}"
                   class="px-4 py-2 rounded-xl border transition {{ $filters['catScope'] === 'explicit_cat' && $filters['institution'] === '' ? 'bg-[#0F2A4A] text-white border-[#0F2A4A]' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300' }}">
                    🏆 Perankingan SKD + SKB CAT Murni (BKN, KemenPANRB &amp; Anda)
                </a>
                <a href="{{ route('benchmarks.index', array_merge($filters, ['cat_scope' => 'all', 'institution' => ''])) }}"
                   class="px-4 py-2 rounded-xl border transition {{ $filters['catScope'] === 'all' && $filters['institution'] === '' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300' }}">
                    📋 Semua {{ $overallStats['all_institutions_count'] }} Instansi (termasuk Rekap SKB Total Pemprov Jatim)
                </a>
            </div>

            <form method="GET" action="{{ route('benchmarks.index') }}"
                  class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2.5">
                <input type="hidden" name="cat_scope" value="{{ $filters['catScope'] }}">
                <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama, no. peserta, lokasi..."
                       class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-xs sm:text-sm">

                <select name="institution" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-xs sm:text-sm">
                    <option value="">Semua Instansi (Sesuai Tab)</option>
                    @foreach ($institutions as $inst)
                        <option value="{{ $inst }}" @selected($filters['institution'] === $inst)>{{ $inst }}</option>
                    @endforeach
                </select>

                <select name="formation_type" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-xs sm:text-sm">
                    <option value="">Semua Jenis Formasi</option>
                    @foreach ($formationTypes as $ft)
                        <option value="{{ $ft }}" @selected($filters['formationType'] === $ft)>{{ $ft }}</option>
                    @endforeach
                </select>

                <select name="status_group" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-xs sm:text-sm">
                    <option value="all" @selected($filters['statusGroup'] === 'all')>Semua Status Hasil</option>
                    <option value="passed" @selected($filters['statusGroup'] === 'passed')>Lulus (P/L, U3, E3...)</option>
                    <option value="failed" @selected($filters['statusGroup'] === 'failed')>Tidak Lulus (TL)</option>
                    <option value="absent" @selected($filters['statusGroup'] === 'absent')>Tidak Hadir SKB (TH)</option>
                </select>

                <select name="sort" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-xs sm:text-sm">
                    <option value="final_desc" @selected($filters['sort'] === 'final_desc')>Ranking SKD+CAT Tertinggi</option>
                    <option value="final_asc" @selected($filters['sort'] === 'final_asc')>Ranking SKD+CAT Terendah</option>
                    <option value="skb_desc" @selected($filters['sort'] === 'skb_desc')>SKB CAT Tertinggi</option>
                    <option value="skd_desc" @selected($filters['sort'] === 'skd_desc')>SKD Tertinggi</option>
                    <option value="inst_asc" @selected($filters['sort'] === 'inst_asc')>Urut per Instansi</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 rounded-xl bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 text-xs sm:text-sm font-medium cursor-pointer">Filter</button>
                    <a href="{{ route('benchmarks.index') }}" class="rounded-xl border border-slate-200 dark:border-slate-700 px-3 py-2 text-xs sm:text-sm flex items-center">Reset</a>
                </div>
            </form>
        </div>

        {{-- MOBILE CARDS (< md) --}}
        <div class="md:hidden space-y-3">
            @forelse ($benchmarks as $row)
                <div class="rounded-2xl border p-4 space-y-2.5 text-xs {{ $row['is_user'] ? 'bg-blue-50/90 dark:bg-blue-950/40 border-blue-500 ring-1 ring-blue-500/40' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span class="px-1.5 py-0.5 rounded font-mono font-bold text-[11px] {{ $row['rank'] === 1 ? 'bg-amber-400 text-slate-950' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300' }}">
                                    #{{ $row['rank'] }}
                                </span>
                                <span class="font-bold text-sm text-slate-900 dark:text-white">{{ $row['participant_name'] }}</span>
                            </div>
                            <div class="font-mono text-[11px] text-slate-400 mt-0.5">{{ $row['participant_no'] }} • {{ $row['formation_type'] }}</div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold shrink-0 {{ $row['status_badge_class'] }}">
                            {{ $row['status_code'] }}
                        </span>
                    </div>
                    <div>
                        <div class="font-semibold text-blue-700 dark:text-blue-400">{{ $row['institution'] }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $row['location'] }}</div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 rounded-xl bg-white/80 dark:bg-slate-900/70 p-2.5 text-[11px]">
                        <div>
                            <div class="text-slate-400">SKD (40%)</div>
                            <div class="font-mono font-bold">{{ $row['skd_total'] }} <span class="text-slate-400">({{ number_format($row['skd_weighted'], 3) }})</span></div>
                        </div>
                        <div>
                            <div class="text-slate-400">SKB CAT (60%)</div>
                            <div class="font-mono font-bold">{{ number_format($row['skb_cat_100'], 2) }} <span class="text-slate-400">({{ number_format($row['skb_cat_weighted'], 3) }})</span></div>
                        </div>
                        <div>
                            <div class="text-slate-400">Total (SKD+CAT)</div>
                            <div class="font-mono text-sm font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($row['cat_final_score'], 3) }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl bg-white dark:bg-slate-900 border p-6 text-center text-sm text-slate-500">Tidak ada data benchmark yang cocok.</div>
            @endforelse
        </div>

        {{-- DESKTOP RANKING TABLE (>= md) --}}
        <div class="hidden md:block rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-500 dark:text-slate-300 uppercase tracking-wider text-[11px]">
                        <tr>
                            <th class="px-3.5 py-3">Rank</th>
                            <th class="px-3.5 py-3">Instansi, Formasi &amp; Lokasi</th>
                            <th class="px-3.5 py-3">Peserta &amp; Pendidikan</th>
                            <th class="px-3.5 py-3">SKD (Bobot 40%)</th>
                            <th class="px-3.5 py-3">SKB CAT (Bobot 60%)</th>
                            <th class="px-3.5 py-3 text-right">Total (SKD + CAT)</th>
                            <th class="px-3.5 py-3">Status Hasil</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($benchmarks as $row)
                            <tr class="align-top transition {{ $row['is_user'] ? 'bg-blue-50/90 dark:bg-blue-950/40 ring-1 ring-inset ring-blue-500/40' : 'hover:bg-slate-50/80 dark:hover:bg-slate-800/40' }}">
                                <td class="px-3.5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center min-w-8 px-2 py-1 rounded-lg font-mono font-bold text-xs {{ $row['rank'] === 1 ? 'bg-amber-400 text-slate-950 shadow-xs' : ($row['is_user'] ? 'bg-blue-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200') }}">
                                        #{{ $row['rank'] }}
                                    </span>
                                </td>
                                <td class="px-3.5 py-3.5 max-w-xs space-y-1">
                                    <div class="font-bold {{ $row['is_user'] ? 'text-blue-700 dark:text-blue-300' : 'text-slate-900 dark:text-white' }}">
                                        {{ $row['institution'] }}
                                    </div>
                                    <div class="flex flex-wrap gap-1.5">
                                        <span class="px-1.5 py-0.5 rounded bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 font-semibold text-[10px]">
                                            {{ $row['formation_name'] }}
                                        </span>
                                        <span class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-mono text-[10px]">
                                            {{ $row['formation_type'] }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">
                                        {{ $row['location'] }}
                                    </p>
                                </td>
                                <td class="px-3.5 py-3.5 whitespace-nowrap">
                                    <div class="font-bold {{ $row['is_user'] ? 'text-blue-700 dark:text-blue-300' : 'text-slate-900 dark:text-white' }}">
                                        {{ $row['participant_name'] }}
                                    </div>
                                    <div class="font-mono text-[11px] text-slate-500">{{ $row['participant_no'] }}</div>
                                    @if ($row['education'] || $row['gpa'])
                                        <div class="text-[11px] text-slate-500 mt-1">
                                            {{ $row['education'] }}
                                            @if ($row['gpa'])
                                                <span class="font-mono font-semibold">• IPK {{ number_format($row['gpa'], 2) }}</span>
                                            @endif
                                        </div>
                                    @endif
                                    @if ($row['is_user'] && ! empty($row['attempt_id']))
                                        <a href="{{ route('practice.attempts.show', $row['attempt_id']) }}" class="mt-1 inline-block text-[11px] font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                                            Lihat Log Simulasi Terakhir ↗
                                        </a>
                                    @endif
                                </td>
                                <td class="px-3.5 py-3.5 whitespace-nowrap">
                                    <div class="font-mono font-bold text-slate-900 dark:text-white">
                                        {{ $row['skd_total'] }}
                                        <span class="text-[11px] font-normal text-slate-500">({{ number_format($row['skd_scale_100'], 3) }})</span>
                                    </div>
                                    <div class="font-mono text-[11px] text-blue-600 dark:text-blue-400 font-semibold">
                                        40%: {{ number_format($row['skd_weighted'], 3) }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5 font-mono">
                                        TWK {{ $row['twk'] }} • TIU {{ $row['tiu'] }} • TKP {{ $row['tkp'] }}
                                    </div>
                                </td>
                                <td class="px-3.5 py-3.5 min-w-[215px]">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-mono font-bold text-slate-900 dark:text-white">
                                            {{ number_format($row['skb_cat_100'], 2) }}
                                        </span>
                                        <span class="text-[10px] px-1.5 py-0.5 rounded {{ $row['has_explicit_cat'] ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300 font-semibold' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' }}">
                                            {{ $row['has_explicit_cat'] ? 'CAT Murni' : 'SKB Total' }}
                                        </span>
                                    </div>
                                    <div class="font-mono text-[11px] text-indigo-600 dark:text-indigo-400 font-semibold">
                                        60% CAT: {{ number_format($row['skb_cat_weighted'], 3) }}
                                    </div>
                                    @if (! empty($row['skb_breakdown']) && $row['has_explicit_cat'])
                                        <div class="mt-1 space-y-0.5 text-[10px] text-slate-400">
                                            @foreach ($row['skb_breakdown'] as $part)
                                                @if (! str_contains(strtoupper((string) ($part['method'] ?? '')), 'CAT'))
                                                    <div class="line-through">
                                                        {{ $part['method'] ?? '-' }}: {{ $part['scale_100'] ?? $part['raw'] ?? '-' }} (diabaikan)
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="px-3.5 py-3.5 text-right whitespace-nowrap">
                                    <div class="font-mono text-base font-bold {{ $row['is_user'] ? 'text-blue-700 dark:text-blue-300' : ($row['is_passed'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-600 dark:text-slate-300') }}">
                                        {{ number_format($row['cat_final_score'], 3) }}
                                    </div>
                                    @if ($row['has_explicit_cat'] && abs($row['official_final_score'] - $row['cat_final_score']) > 0.005)
                                        <div class="text-[10px] text-slate-400 font-mono" title="Nilai resmi PDF termasuk sub-tes non-CAT">
                                            (PDF: {{ number_format($row['official_final_score'], 3) }})
                                        </div>
                                    @endif
                                </td>
                                <td class="px-3.5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $row['status_badge_class'] }}">
                                        {{ $row['status_code'] }}
                                    </span>
                                    <div class="text-[11px] text-slate-600 dark:text-slate-300 mt-1">
                                        {{ $row['status_label'] }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                                    Tidak ada data benchmark yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $benchmarks->links() }}
        </div>
    </div>
</x-app-layout>
