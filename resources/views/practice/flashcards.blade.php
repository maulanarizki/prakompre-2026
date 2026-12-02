<x-app-layout title="Mode Flashcard SKB — PrakomPrep 2027">
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Flashcard Hafalan Konsep Inti SKB</h1>
                <p class="text-sm text-slate-500">Klik kartu untuk membuka jawaban &amp; tandai tingkat penguasaan Anda.</p>
            </div>
            <a href="{{ route('practice.index') }}" class="rounded-xl border border-slate-200 dark:border-slate-700 px-3.5 py-2 text-xs font-medium">← Kembali</a>
        </div>

        <form method="GET" class="flex gap-2">
            <select name="topic_id" onchange="this.form.submit()" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-sm">
                <option value="">Semua Pokok Materi</option>
                @foreach ($topics as $t)
                    <option value="{{ $t->id }}" @selected($activeTopicId === $t->id)>{{ $t->title }}</option>
                @endforeach
            </select>
        </form>

        <div class="space-y-4">
            @forelse ($cards as $card)
                <div x-data="{ flipped: false }" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-mono font-semibold text-blue-600">{{ $card->topic->short_label }}</span>
                        <span class="px-2.5 py-0.5 rounded-full {{ $card->flashcard_confidence === 2 ? 'bg-emerald-100 text-emerald-700' : ($card->flashcard_confidence === 1 ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                            {{ $card->flashcard_confidence === 2 ? 'Sudah Hafal' : ($card->flashcard_confidence === 1 ? 'Perlu Diulang' : 'Baru') }}
                        </span>
                    </div>

                    <div @click="flipped = !flipped" class="cursor-pointer rounded-xl bg-slate-50 dark:bg-slate-800/70 p-5 min-h-[110px] flex flex-col justify-center">
                        <div x-show="!flipped" class="text-base font-bold text-slate-900 dark:text-white">
                            {{ $card->stem }}
                            <div class="mt-2 text-xs font-normal text-blue-600">Klik untuk melihat jawaban ↻</div>
                        </div>
                        <div x-show="flipped" style="display:none;" class="space-y-2">
                            <div class="text-sm font-semibold text-emerald-700 dark:text-emerald-300">{{ $card->correct_answer }}</div>
                            @if ($card->explanation_md)
                                <div class="text-xs text-slate-500">{!! \App\Support\Markdown::toHtml($card->explanation_md) !!}</div>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400">Sumber: {{ $card->source_ref }}</span>
                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('practice.rate-flashcard', $card) }}">
                                @csrf
                                <input type="hidden" name="confidence" value="1">
                                <button type="submit" class="rounded-lg bg-amber-100 text-amber-800 px-3 py-1.5 font-semibold cursor-pointer">Ulangi Lagi</button>
                            </form>
                            <form method="POST" action="{{ route('practice.rate-flashcard', $card) }}">
                                @csrf
                                <input type="hidden" name="confidence" value="2">
                                <button type="submit" class="rounded-lg bg-emerald-600 text-white px-3 py-1.5 font-semibold cursor-pointer">✓ Sudah Hafal</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-8 text-center text-sm text-slate-500">
                    Belum ada flashcard pada filter ini.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>

