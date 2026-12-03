<x-app-layout title="Benchmark Nilai SKD &amp; SKB Prakom — PrakomPrep 2027">
    <div x-data="{ showUpload: false }" class="space-y-6">
        {{-- Header & Sync Controls --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    Benchmark Rincian Nilai SKD &amp; SKB — Pranata Komputer Ahli Pertama
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                    Data hasil integrasi resmi CPNS <strong>hanya untuk formasi Pranata Komputer Ahli Pertama</strong> dari folder <code class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-mono text-xs">referensiskdskbprakom/</code> &amp; unggahan PDF tambahan.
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
                Mendukung format resmi <strong>Lampiran Rincian SSCASN BKN</strong> (seperti BKN/KemenPANRB/Kementerian) maupun <strong>Tabel Rekap Integrasi</strong> (seperti Pemprov Jawa Timur). Sistem otomatis hanya mengambil peserta berjabatan <strong>PRANATA KOMPUTER AHLI PERTAMA</strong>.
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

        {{-- Candidate Position Comparison Banner --}}
        @if ($profile && $projection)
            <div class="rounded-2xl bg-gradient-to-r from-[#0F2A4A] to-[#163a66] text-white p-5 grid grid-cols-1 xl:grid-cols-12 gap-5 items-center shadow-sm">
                <div class="xl:col-span-5 space-y-1.5">
                    <div class="text-xs uppercase tracking-wider text-amber-300 font-semibold">Posisi Anda vs Referensi Lulus (P/L)</div>
                    <div class="text-lg sm:text-xl font-bold">{{ auth()->user()->name }} — SKD {{ $profile->skdTotal() }} ({{ $projection['skd_weighted'] }} / 40%)</div>
                    <p class="text-xs text-blue-100/90 leading-relaxed">
                        Dengan modal SKD <strong>{{ $profile->skdTotal() }}</strong> (TWK {{ $profile->skd_2024_twk }}, TIU {{ $profile->skd_2024_tiu }}, TKP {{ $profile->skd_2024_tkp }}) dan target SKB CAT <strong>{{ $projection['target_skb_cat'] }}</strong>, proyeksi nilai akhir Anda adalah <strong class="text-emerald-300 font-mono">{{ $projection['total_final'] }}</strong>.
                    </p>
                </div>
                <div class="xl:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    <div class="rounded-xl bg-white/10 p-3">
                        <div class="text-blue-200">Total Sampel</div>
                        <div class="text-xl font-bold font-mono mt-0.5">{{ $overallStats['total'] }}</div>
                        <div class="text-[11px] text-emerald-300">{{ $overallStats['passed_count'] }} Lulus • {{ $overallStats['institutions_count'] }} Instansi</div>
                    </div>
                    <div class="rounded-xl bg-white/10 p-3">
                        <div class="text-blue-200">Rata² SKD Lulus</div>
                        <div class="text-xl font-bold font-mono mt-0.5">{{ $overallStats['avg_passed_skd'] ?? '-' }}</div>
                        <div class="text-[11px] text-emerald-300">SKD Anda: {{ $profile->skdTotal() }}</div>
                    </div>
                    <div class="rounded-xl bg-white/10 p-3">
                        <div class="text-blue-200">Rata² SKB Lulus</div>
                        <div class="text-xl font-bold font-mono mt-0.5">{{ $overallStats['avg_passed_skb'] ?? '-' }}</div>
                        <div class="text-[11px] text-blue-100">Skala 100 (60%)</div>
                    </div>
                    <div class="rounded-xl bg-white/10 p-3">
                        <div class="text-blue-200">Rentang Akhir Lulus</div>
                        <div class="text-base sm:text-lg font-bold font-mono mt-0.5">
                            {{ $overallStats['min_passed_final'] !== null ? number_format($overallStats['min_passed_final'], 2).'–'.number_format($overallStats['max_passed_final'], 2) : '-' }}
                        </div>
                        <div class="text-[11px] text-amber-300">Rata²: {{ $overallStats['avg_passed_final'] !== null ? number_format($overallStats['avg_passed_final'], 2) : '-' }}</div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Institution Summary Cards --}}
        <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach ($institutionSummaries as $sum)
                <a href="{{ route('benchmarks.index', array_merge($filters, ['institution' => $filters['institution'] === $sum['institution'] ? '' : $sum['institution']])) }}"
                   class="rounded-2xl bg-white dark:bg-slate-900 border p-5 transition flex flex-col justify-between gap-3 {{ $filters['institution'] === $sum['institution'] ? 'border-blue-600 ring-2 ring-blue-500/30' : 'border-slate-200 dark:border-slate-800 hover:border-blue-400' }}">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="font-bold text-sm sm:text-base text-slate-900 dark:text-white leading-snug">{{ $sum['institution'] }}</h2>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300 shrink-0">
                                {{ $sum['passed_count'] }}/{{ $sum['total'] }} Lulus
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1 truncate" title="{{ implode(', ', $sum['source_files']) }}">
                            Sumber: {{ implode(', ', $sum['source_files']) }}
                        </p>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100 dark:border-slate-800 text-xs">
                        <div>
                            <div class="text-slate-400 text-[11px]">Min Lulus</div>
                            <div class="font-mono font-bold text-slate-800 dark:text-slate-200">{{ $sum['min_passed_final'] !== null ? number_format($sum['min_passed_final'], 3) : '-' }}</div>
                        </div>
                        <div>
                            <div class="text-slate-400 text-[11px]">Rata² Lulus</div>
                            <div class="font-mono font-bold text-blue-600 dark:text-blue-400">{{ $sum['avg_passed_final'] !== null ? number_format($sum['avg_passed_final'], 3) : '-' }}</div>
                        </div>
                        <div>
                            <div class="text-slate-400 text-[11px]">Max Lulus</div>
                            <div class="font-mono font-bold text-emerald-600 dark:text-emerald-400">{{ $sum['max_passed_final'] !== null ? number_format($sum['max_passed_final'], 3) : '-' }}</div>
                        </div>
                    </div>
                    <div class="text-[11px] text-slate-500 flex justify-between">
                        <span>Rata² SKD Lulus: <strong class="font-mono">{{ $sum['avg_passed_skd'] ?? '-' }}</strong></span>
                        <span>Rata² SKB Lulus: <strong class="font-mono">{{ $sum['avg_passed_skb'] ?? '-' }}</strong></span>
                    </div>
                </a>
            @endforeach
        </section>

        {{-- Filters --}}
        <form method="GET" action="{{ route('benchmarks.index') }}"
              class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2.5">
            <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama, no. peserta, lokasi..."
                   class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-xs sm:text-sm">

            <select name="institution" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-xs sm:text-sm">
                <option value="">Semua Instansi</option>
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
                <option value="final_desc" @selected($filters['sort'] === 'final_desc')>Nilai Akhir Tertinggi</option>
                <option value="final_asc" @selected($filters['sort'] === 'final_asc')>Nilai Akhir Terendah</option>
                <option value="skd_desc" @selected($filters['sort'] === 'skd_desc')>SKD Tertinggi</option>
                <option value="skb_desc" @selected($filters['sort'] === 'skb_desc')>SKB Tertinggi</option>
                <option value="inst_asc" @selected($filters['sort'] === 'inst_asc')>Urut per Instansi</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 text-xs sm:text-sm font-medium cursor-pointer">Filter</button>
                <a href="{{ route('benchmarks.index') }}" class="rounded-xl border border-slate-200 dark:border-slate-700 px-3 py-2 text-xs sm:text-sm flex items-center">Reset</a>
            </div>
        </form>

        {{-- MOBILE CARDS (< md) --}}
        <div class="md:hidden space-y-3">
            @forelse ($benchmarks as $row)
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 space-y-2.5 text-xs">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="font-bold text-sm text-slate-900 dark:text-white">{{ $row->participant_name }}</div>
                            <div class="font-mono text-[11px] text-slate-400">{{ $row->participant_no }} • {{ $row->formation_type }}</div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold shrink-0 {{ $row->statusBadgeClass() }}">
                            {{ $row->status_code }}
                        </span>
                    </div>
                    <div>
                        <div class="font-semibold text-blue-700 dark:text-blue-400">{{ $row->institution }}</div>
                        <div class="text-slate-500">{{ $row->formation_name }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $row->location }}</div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 rounded-xl bg-slate-50 dark:bg-slate-800/70 p-2.5 text-[11px]">
                        <div>
                            <div class="text-slate-400">SKD (40%)</div>
                            <div class="font-mono font-bold">{{ $row->skd_total }} <span class="text-slate-400">({{ $row->skd_weighted }})</span></div>
                            <div class="text-slate-400">{{ $row->twk }}/{{ $row->tiu }}/{{ $row->tkp }}</div>
                        </div>
                        <div>
                            <div class="text-slate-400">SKB (60%)</div>
                            <div class="font-mono font-bold">{{ $row->skb_total }} <span class="text-slate-400">({{ $row->skb_weighted }})</span></div>
                        </div>
                        <div>
                            <div class="text-slate-400">Nilai Akhir</div>
                            <div class="font-mono text-sm font-bold text-emerald-600 dark:text-emerald-400">{{ number_format((float) $row->final_score, 3) }}</div>
                        </div>
                    </div>
                    <div class="text-[11px] text-slate-500">
                        {{ $row->skbSummary() }} • <strong>{{ $row->status_label }}</strong>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl bg-white dark:bg-slate-900 border p-6 text-center text-sm text-slate-500">Tidak ada data benchmark yang cocok.</div>
            @endforelse
        </div>

        {{-- DESKTOP DETAIL TABLE (>= md) --}}
        <div class="hidden md:block rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-500 dark:text-slate-300 uppercase tracking-wider text-[11px]">
                        <tr>
                            <th class="px-3.5 py-3">#</th>
                            <th class="px-3.5 py-3">Instansi, Formasi &amp; Lokasi</th>
                            <th class="px-3.5 py-3">Peserta &amp; Pendidikan</th>
                            <th class="px-3.5 py-3">Rincian SKD (40%)</th>
                            <th class="px-3.5 py-3">Rincian SKB (60%)</th>
                            <th class="px-3.5 py-3 text-right">Nilai Akhir</th>
                            <th class="px-3.5 py-3">Status Hasil</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($benchmarks as $idx => $row)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 align-top">
                                <td class="px-3.5 py-3.5 font-mono text-slate-400">
                                    {{ $benchmarks->firstItem() + $idx }}
                                </td>
                                <td class="px-3.5 py-3.5 max-w-xs space-y-1">
                                    <div class="font-bold text-slate-900 dark:text-white">{{ $row->institution }}</div>
                                    <div class="flex flex-wrap gap-1.5">
                                        <span class="px-1.5 py-0.5 rounded bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 font-semibold text-[10px]">
                                            {{ $row->formation_name }}
                                        </span>
                                        <span class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-mono text-[10px]">
                                            {{ $row->formation_type }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">
                                        {{ $row->location }}
                                    </p>
                                </td>
                                <td class="px-3.5 py-3.5 whitespace-nowrap">
                                    <div class="font-bold text-slate-900 dark:text-white">{{ $row->participant_name }}</div>
                                    <div class="font-mono text-[11px] text-slate-500">{{ $row->participant_no }}</div>
                                    @if ($row->education || $row->gpa)
                                        <div class="text-[11px] text-slate-500 mt-1">
                                            {{ $row->education }}
                                            @if ($row->gpa)
                                                <span class="font-mono font-semibold">• IPK {{ number_format($row->gpa, 2) }}</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="px-3.5 py-3.5 whitespace-nowrap">
                                    <div class="font-mono font-bold text-slate-900 dark:text-white">
                                        {{ $row->skd_total }}
                                        <span class="text-[11px] font-normal text-slate-500">({{ number_format((float) $row->skd_scale_100, 3) }})</span>
                                    </div>
                                    <div class="font-mono text-[11px] text-blue-600 dark:text-blue-400 font-semibold">
                                        Bobot 40%: {{ number_format((float) $row->skd_weighted, 3) }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5 font-mono">
                                        TWK {{ $row->twk }} • TIU {{ $row->tiu }} • TKP {{ $row->tkp }}
                                    </div>
                                </td>
                                <td class="px-3.5 py-3.5 min-w-[210px]">
                                    <div class="font-mono font-bold text-slate-900 dark:text-white">
                                        {{ number_format((float) $row->skb_total, 3) }}
                                    </div>
                                    <div class="font-mono text-[11px] text-indigo-600 dark:text-indigo-400 font-semibold">
                                        Bobot 60%: {{ number_format((float) $row->skb_weighted, 3) }}
                                    </div>
                                    @if (! empty($row->skb_breakdown_json))
                                        <div class="mt-1 space-y-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                            @foreach ($row->skb_breakdown_json as $part)
                                                <div class="flex items-center justify-between gap-2">
                                                    <span>{{ $part['method'] ?? 'SKB' }} ({{ $part['weight'] ?? '-' }})</span>
                                                    <span class="font-mono font-medium">{{ $part['scale_100'] ?? $part['raw'] ?? '-' }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="px-3.5 py-3.5 text-right whitespace-nowrap">
                                    <div class="font-mono text-base font-bold {{ $row->is_passed ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-600 dark:text-slate-300' }}">
                                        {{ number_format((float) $row->final_score, 3) }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-mono">/ 100</div>
                                </td>
                                <td class="px-3.5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $row->statusBadgeClass() }}">
                                        {{ $row->status_code }}
                                    </span>
                                    <div class="text-[11px] text-slate-600 dark:text-slate-300 mt-1">
                                        {{ $row->status_label }}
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

