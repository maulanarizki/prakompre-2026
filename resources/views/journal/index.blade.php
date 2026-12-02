<x-app-layout title="Jurnal Belajar &amp; Bekal JF Prakom 2027 — PrakomPrep 2027">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Jurnal Belajar &amp; Bekal JF Pranata Komputer 2027</h1>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Total tercatat: <strong>{{ $totalSessions }} sesi</strong> ({{ number_format($totalMinutes / 60, 1) }} jam belajar).
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
            {{-- Log Study Session Form --}}
            <div class="xl:col-span-5 space-y-6">
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6">
                    <h2 class="text-base font-bold mb-4">Catat Sesi Belajar Hari Ini</h2>
                    <form method="POST" action="{{ route('journal.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium mb-1">Pokok Materi yang Dipelajari</label>
                            <select name="topic_id" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                                <option value="">Umum / Campuran</option>
                                @foreach ($topics as $t)
                                    <option value="{{ $t->id }}">{{ $t->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-medium mb-1">Tanggal</label>
                                <input type="date" name="studied_on" value="{{ date('Y-m-d') }}" required
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2.5 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium mb-1">Durasi (Menit)</label>
                                <input type="number" name="duration_minutes" min="5" max="720" value="45" required
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium mb-1">Keyakinan (1-5)</label>
                                <select name="confidence_after" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2.5 py-2 text-sm">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" @selected($i === 4)>{{ $i }} / 5</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Refleksi / Poin Penting yang Didapat</label>
                            <textarea name="reflection_note" rows="3" placeholder="Misal: Sudah paham perhitungan subnetting /26, normalisasi 1NF–3NF, dan perbedaan SLA vs OLA."
                                      class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-3 text-sm"></textarea>
                        </div>
                        <button type="submit" class="w-full rounded-xl bg-[#0F2A4A] hover:bg-blue-700 text-white py-2.5 text-sm font-semibold cursor-pointer">
                            + Simpan Log Belajar
                        </button>
                    </form>
                </div>

                {{-- Arsip JF Prakom 2027 --}}
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold">Referensi &amp; Regulasi JF Prakom 2027</h2>
                        <a href="{{ route('resources.index', ['tier' => 'prakom_2027']) }}" class="text-xs text-blue-600 hover:underline">Lihat Semua →</a>
                    </div>
                    <p class="text-xs text-slate-500">Kumpulan regulasi BPS/MenPANRB dan ekosistem data statistik (SIRUSA, Romantik) untuk bekal pasca-kelulusan 2027.</p>
                    <div class="space-y-2 text-xs">
                        @foreach ($prakomResources->take(6) as $pr)
                            <div class="flex items-center justify-between rounded-xl border border-slate-100 dark:border-slate-800 px-3 py-2">
                                <span class="truncate pr-2 font-medium">{{ $pr->title }}</span>
                                @if ($pr->type === 'link' && $pr->external_url)
                                    <a href="{{ $pr->external_url }}" target="_blank" rel="noopener noreferrer" class="text-blue-600 shrink-0 hover:underline">Buka ↗</a>
                                @elseif ($pr->file_path)
                                    <a href="{{ route('resources.download', $pr) }}" class="text-blue-600 shrink-0 hover:underline">Unduh</a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Session History --}}
            <div class="xl:col-span-7 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4">
                <h2 class="text-base font-bold">Riwayat Aktivitas Belajar</h2>
                <div class="space-y-3">
                    @forelse ($sessions as $s)
                        <div class="rounded-xl border border-slate-100 dark:border-slate-800 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="text-xs text-slate-400 font-mono">
                                    {{ $s->studied_on->format('d M Y') }} • {{ $s->duration_minutes }} menit
                                    @if ($s->confidence_after)
                                        • Keyakinan {{ $s->confidence_after }}/5
                                    @endif
                                </div>
                                <div class="font-semibold text-sm text-slate-900 dark:text-white mt-0.5">
                                    {{ $s->topic ? $s->topic->title : 'Belajar Umum' }}
                                </div>
                                @if ($s->reflection_note)
                                    <p class="text-xs text-slate-500 mt-1">{{ $s->reflection_note }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-6 text-center">Belum ada sesi belajar tercatat. Mulai catat hari ini untuk menjaga konsistensi menuju April 2027!</p>
                    @endforelse
                </div>
                <div>{{ $sessions->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

