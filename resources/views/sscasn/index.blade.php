<x-app-layout title="SSCASN &amp; Validator SKD 2024 — PrakomPrep 2027">
    @php
        $hasCert = $profile?->skd_certificate_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($profile->skd_certificate_path);
    @endphp
    <div x-data="{ showCertModal: false }" class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">SSCASN 2026 &amp; Validator Nilai SKD 2024</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                    Kelola syarat penggunaan nilai SKD TA 2024, checklist 2 dokumen wajib BPS, dan jadwal seleksi Pranata Komputer Ahli Pertama.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <div class="rounded-xl bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 px-3.5 py-2 text-xs text-blue-800 dark:text-blue-200">
                    Formasi: <strong>{{ $formation['title'] }}</strong> ({{ $formation['short_agency'] }}) • Kuota: <strong>{{ $formation['quota'] }} Formasi</strong> • Min. IPK: <strong>{{ number_format($formation['min_ipk'], 2) }}</strong>
                </div>
                <a href="{{ route('benchmarks.index') }}" class="rounded-xl bg-[#0F2A4A] hover:bg-blue-700 text-white px-3.5 py-2 text-xs font-semibold">
                    Bandingkan Nilai SKD &amp; SKB Lulus →
                </a>
            </div>
        </div>

        {{-- Certificate Highlight Banner --}}
        @if ($profile?->hasSkdScores())
            <div class="rounded-2xl bg-gradient-to-br from-[#0F2A4A] to-[#163a66] text-white p-5 grid grid-cols-1 lg:grid-cols-12 gap-5 items-center shadow-sm">
                <div class="lg:col-span-7 space-y-3">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-400/40 text-emerald-200 font-semibold">
                            ✓ Sertifikat BKN Terverifikasi
                        </span>
                        @if ($profile->skd_2024_cert_no)
                            <span class="font-mono text-blue-200">No: {{ $profile->skd_2024_cert_no }}</span>
                        @endif
                    </div>
                    <div>
                        <div class="text-xs text-blue-200">Peserta: {{ auth()->user()->name }} • Ujian: {{ optional($profile->skd_2024_exam_date)->translatedFormat('d F Y') ?? '19 Oktober 2024' }}</div>
                        <div class="text-3xl font-bold font-mono mt-1">{{ $profile->skdTotal() }} <span class="text-sm font-normal text-blue-200">/ 550 ({{ $profile->skdScale100() }})</span></div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 sm:gap-3 text-xs">
                        <div class="rounded-xl bg-white/10 p-2.5">
                            <div class="text-blue-200">TWK (PG {{ $pg['twk'] }})</div>
                            <div class="text-lg font-bold font-mono">{{ $profile->skd_2024_twk }} <span class="text-[11px] text-emerald-300">(+{{ $profile->skd_2024_twk - $pg['twk'] }})</span></div>
                        </div>
                        <div class="rounded-xl bg-white/10 p-2.5">
                            <div class="text-blue-200">TIU (PG {{ $pg['tiu'] }})</div>
                            <div class="text-lg font-bold font-mono">{{ $profile->skd_2024_tiu }} <span class="text-[11px] text-emerald-300">(+{{ $profile->skd_2024_tiu - $pg['tiu'] }})</span></div>
                        </div>
                        <div class="rounded-xl bg-white/10 p-2.5">
                            <div class="text-blue-200">TKP (PG {{ $pg['tkp'] }})</div>
                            <div class="text-lg font-bold font-mono">{{ $profile->skd_2024_tkp }} <span class="text-[11px] text-emerald-300">(+{{ $profile->skd_2024_tkp - $pg['tkp'] }})</span></div>
                        </div>
                    </div>
                </div>

                @if ($hasCert)
                    <div class="lg:col-span-5 flex flex-col items-center lg:items-end gap-2">
                        <button @click="showCertModal = true" type="button" class="group relative rounded-xl overflow-hidden border-2 border-amber-300/60 shadow-lg cursor-pointer max-w-xs w-full">
                            <img src="{{ route('sscasn.certificate') }}" alt="Sertifikat SKD 2024" class="w-full h-40 object-cover group-hover:scale-105 transition">
                            <span class="absolute bottom-2 right-2 rounded-lg bg-slate-950/80 px-2.5 py-1 text-[11px] font-medium text-white">Perbesar Sertifikat ⤢</span>
                        </button>
                    </div>
                @endif
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
            {{-- Left Column: SKD 2024 Validator & Score Simulator --}}
            <div class="xl:col-span-6 space-y-6">
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 sm:p-6 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-base font-bold">Validator SKD 2024 &amp; Kalkulator Full CAT BPS (40/60)</h2>
                        @if ($profile->isEligibleForSkd2024Reuse())
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                                ✓ Memenuhi Syarat Pakai SKD 2024
                            </span>
                        @elseif ($profile->hasSkdScores() && $profile->passesPassingGrade2026() === false)
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-700">
                                ✗ Tidak Lolos PG 2026 (Harus Tes Baru)
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300">
                                Lengkapi Verifikasi
                            </span>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('sscasn.update-profile') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-3 gap-2 sm:gap-3">
                            <div>
                                <label class="block text-xs font-medium mb-1">TWK (≥ {{ $pg['twk'] }})</label>
                                <input type="number" name="skd_2024_twk" min="0" max="150" value="{{ old('skd_2024_twk', $profile->skd_2024_twk) }}"
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm font-mono">
                            </div>
                            <div>
                                <label class="block text-xs font-medium mb-1">TIU (≥ {{ $pg['tiu'] }})</label>
                                <input type="number" name="skd_2024_tiu" min="0" max="175" value="{{ old('skd_2024_tiu', $profile->skd_2024_tiu) }}"
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm font-mono">
                            </div>
                            <div>
                                <label class="block text-xs font-medium mb-1">TKP (≥ {{ $pg['tkp'] }})</label>
                                <input type="number" name="skd_2024_tkp" min="0" max="225" value="{{ old('skd_2024_tkp', $profile->skd_2024_tkp) }}"
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm font-mono">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium mb-1">No. Sertifikat BKN</label>
                                <input type="text" name="skd_2024_cert_no" value="{{ old('skd_2024_cert_no', $profile->skd_2024_cert_no) }}"
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-xs font-mono">
                            </div>
                            <div>
                                <label class="block text-xs font-medium mb-1">Tanggal Ujian SKD</label>
                                <input type="date" name="skd_2024_exam_date" value="{{ old('skd_2024_exam_date', optional($profile->skd_2024_exam_date)->format('Y-m-d')) }}"
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium mb-1">No. Peserta SKD 2024</label>
                                <input type="text" name="skd_2024_participant_no" value="{{ old('skd_2024_participant_no', $profile->skd_2024_participant_no) }}"
                                       placeholder="Opsional untuk cek di sertificat.bkn.go.id"
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium mb-1">Status Pendaftaran SSCASN</label>
                                <select name="sscasn_status" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                                    <option value="not_started" @selected($profile->sscasn_status === 'not_started')>Belum Mulai</option>
                                    <option value="drafting" @selected($profile->sscasn_status === 'drafting')>Sedang Menyiapkan Berkas</option>
                                    <option value="submitted" @selected($profile->sscasn_status === 'submitted')>Sudah Resume / Submit SSCASN</option>
                                    <option value="verified_pass" @selected($profile->sscasn_status === 'verified_pass')>Lulus Seleksi Administrasi</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2 rounded-xl bg-slate-50 dark:bg-slate-800/60 p-3.5 text-xs">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="use_skd_2024" value="1" @checked($profile->use_skd_2024) class="rounded">
                                <span>Menggunakan Nilai SKD 2024 (tidak ikut tes SKD CAT 2026)</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="nik_verified" value="1" @checked($profile->nik_verified) class="rounded">
                                <span>NIK sama persis dengan akun peserta SKD 2024</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="education_level_verified" value="1" @checked($profile->education_level_verified) class="rounded">
                                <span>Jenjang pendidikan (S-1 / D-IV) sama dengan pendaftaran 2024</span>
                            </label>
                        </div>

                        <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                            <label class="block text-xs font-medium mb-1">Target Skor SKB CAT BKN (60% Total — Full CAT, Tanpa Wawancara/Psikotes/Praktik)</label>
                            <input type="number" step="0.5" min="0" max="100" name="target_skb_cat" value="{{ old('target_skb_cat', $profile->target_skb_cat) }}"
                                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm font-mono">
                        </div>

                        <div>
                            <label class="block text-xs font-medium mb-1">Perbarui File Sertifikat SKD 2024 (PDF/Gambar)</label>
                            <input type="file" name="certificate_file" class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
                            @if ($hasCert)
                                <a href="{{ route('sscasn.certificate') }}" target="_blank" class="mt-1 inline-block text-xs text-blue-600 hover:underline">
                                    Buka File Sertifikat di Tab Baru ↗
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="w-full rounded-xl bg-[#0F2A4A] hover:bg-blue-700 text-white py-2.5 text-sm font-semibold cursor-pointer">
                            Simpan &amp; Hitung Ulang Proyeksi Nilai
                        </button>
                    </form>

                    @if ($projection)
                        <div class="rounded-xl bg-slate-900 text-slate-100 p-4 text-xs space-y-2">
                            <div class="font-bold text-blue-300">Rincian Simulasi Nilai Akhir CPNS BPS (40% SKD + 60% SKB CAT BKN)</div>
                            <div class="flex justify-between"><span>Kontribusi SKD 2024 (40% × {{ $projection['skd_100'] }})</span><span class="font-mono font-bold">{{ $projection['skd_weighted'] }}</span></div>
                            <div class="flex justify-between"><span>Kontribusi SKB 100% CAT BKN (60% × {{ $projection['target_skb_cat'] }})</span><span class="font-mono font-bold">{{ $projection['skb_cat_weighted'] }}</span></div>
                            <div class="pt-2 border-t border-slate-700 flex justify-between text-sm font-bold text-emerald-400">
                                <span>Total Proyeksi Nilai Akhir (Full CAT BPS)</span>
                                <span class="font-mono">{{ $projection['total_final'] }} / 100</span>
                            </div>
                            <div class="text-[11px] text-slate-400">
                                Ketentuan BPS: SKB dilaksanakan 100% via CAT BKN (tanpa wawancara, psikotes, maupun tes praktik).
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right Column: Checklist 2 Dokumen Wajib & Timeline BKN 2026-2027 --}}
            <div class="xl:col-span-6 space-y-6">
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 sm:p-6 space-y-4">
                    <h2 class="text-base font-bold">Checklist Persyaratan Administrasi &amp; Syarat SKD 2024</h2>
                    <div class="space-y-3">
                        @foreach ($checklists as $item)
                            <div class="rounded-xl border p-4 {{ $item->is_completed ? 'border-emerald-200 bg-emerald-50/40 dark:border-emerald-800/50 dark:bg-emerald-950/20' : 'border-slate-200 dark:border-slate-800' }}">
                                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            <span class="text-[11px] uppercase font-mono px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">{{ str_replace('_', ' ', $item->category) }}</span>
                                            @if ($item->is_required)
                                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                                            @endif
                                        </div>
                                        <h3 class="font-semibold text-sm text-slate-900 dark:text-white">{{ $item->title }}</h3>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">{{ $item->description }}</p>
                                        @if ($item->external_url)
                                            <a href="{{ $item->external_url }}" target="_blank" rel="noopener noreferrer" class="inline-block text-xs text-blue-600 hover:underline">
                                                Buka Portal Terkait ↗
                                            </a>
                                        @endif
                                    </div>
                                    <form method="POST" action="{{ route('sscasn.toggle-checklist', $item) }}" class="shrink-0">
                                        @csrf
                                        <button type="submit"
                                                class="w-full sm:w-auto rounded-xl px-3.5 py-2 text-xs font-semibold cursor-pointer {{ $item->is_completed ? 'bg-emerald-600 text-white' : 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200' }}">
                                            {{ $item->is_completed ? '✓ Selesai' : 'Tandai Siap' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 sm:p-6 space-y-4">
                    <h2 class="text-base font-bold">Jadwal Seleksi CPNS BPS 2026 → 2027 (Kanreg Jawa Timur — 18 Formasi)</h2>
                    <div class="space-y-3">
                        @foreach ($milestones as $m)
                            <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                        <span class="font-mono">{{ optional($m->start_date)->format('d M Y') }} – {{ optional($m->end_date)->format('d M Y') }}</span>
                                        @if ($m->daysRemaining() !== null && $m->daysRemaining() >= 0)
                                            <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300 font-semibold">H-{{ $m->daysRemaining() }}</span>
                                        @endif
                                    </div>
                                    <div class="font-semibold text-sm text-slate-900 dark:text-white mt-0.5">{{ $m->title }}</div>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $m->description }}</p>
                                </div>
                                <form method="POST" action="{{ route('sscasn.update-milestone', $m) }}" class="shrink-0">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()"
                                            class="w-full sm:w-auto rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2.5 py-2 text-xs font-medium">
                                        <option value="pending" @selected($m->status === 'pending')>Pending</option>
                                        <option value="in_progress" @selected($m->status === 'in_progress')>Berjalan</option>
                                        <option value="done" @selected($m->status === 'done')>Selesai</option>
                                    </select>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Certificate Zoom Modal --}}
        @if ($hasCert)
            <div x-show="showCertModal" x-transition.opacity @click.self="showCertModal = false" style="display:none;"
                 class="fixed inset-0 z-50 bg-slate-950/80 p-4 flex items-center justify-center">
                <div class="relative max-w-4xl w-full bg-slate-900 rounded-2xl p-3 border border-slate-700">
                    <div class="flex items-center justify-between px-2 pb-2 text-xs text-slate-200">
                        <span>Sertifikat SKD BKN 2024 — {{ auth()->user()->name }}</span>
                        <button @click="showCertModal = false" class="rounded-lg bg-slate-800 px-3 py-1 font-semibold cursor-pointer">Tutup ✕</button>
                    </div>
                    <img src="{{ route('sscasn.certificate') }}" alt="Sertifikat SKD 2024" class="w-full max-h-[82vh] object-contain rounded-xl">
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
