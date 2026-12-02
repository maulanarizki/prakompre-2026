<x-app-layout title="Bank PDF &amp; Link — PrakomPrep 2027">
    <div x-data="{ showUpload: false, uploadType: 'pdf' }" class="space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Bank PDF, Link &amp; Dokumen Modul</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                    Seluruh file lokal tersimpan aman di penyimpanan privat &amp; langsung bisa dibuka di HP melalui PDF.js.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <form method="POST" action="{{ route('resources.sync') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-medium cursor-pointer">
                        ↻ Sinkronkan Modul Lokal
                    </button>
                </form>
                <button @click="showUpload = !showUpload" type="button"
                        class="rounded-xl bg-[#0F2A4A] hover:bg-blue-700 text-white px-4 py-2 text-xs sm:text-sm font-medium cursor-pointer">
                    + Tambah PDF / Link
                </button>
            </div>
        </div>

        {{-- Upload / Add Link Drawer --}}
        <div x-show="showUpload" x-transition style="display:none;"
             class="rounded-2xl bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-800 p-5">
            <h2 class="font-bold text-base mb-4">Tambah PDF, Dokumen, atau Link Eksternal</h2>
            <form method="POST" action="{{ route('resources.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-xs font-medium mb-1">Pokok Materi</label>
                        <select name="topic_id" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                            @foreach ($topics as $t)
                                <option value="{{ $t->id }}">{{ $t->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Tipe Sumber</label>
                        <select name="type" x-model="uploadType" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                            <option value="pdf">File PDF</option>
                            <option value="link">Link URL (Web/YouTube/JDIH)</option>
                            <option value="office">Dokumen Office (.docx/.pptx/.xlsx)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Prioritas</label>
                        <select name="priority_tier" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                            <option value="skb_core">Core SKB CAT</option>
                            <option value="prakom_2027">Bekal JF Prakom 2027</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Judul</label>
                        <input type="text" name="title" required placeholder="Judul sumber belajar"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div x-show="uploadType === 'link'" style="display:none;">
                        <label class="block text-xs font-medium mb-1">URL Link</label>
                        <input type="url" name="external_url" placeholder="https://..."
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    </div>
                    <div x-show="uploadType !== 'link'">
                        <label class="block text-xs font-medium mb-1">File (maks. 64 MB)</label>
                        <input type="file" name="file" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Deskripsi</label>
                        <input type="text" name="description" placeholder="Catatan singkat isi file/link"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="rounded-xl bg-blue-600 text-white px-4 py-2 text-sm font-medium cursor-pointer">Simpan</button>
                    <button type="button" @click="showUpload = false" class="rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2 text-sm cursor-pointer">Batal</button>
                </div>
            </form>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('resources.index') }}"
              class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
            <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama file atau URL..."
                   class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
            <select name="topic_id" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                <option value="">Semua Pokok Materi</option>
                @foreach ($topics as $t)
                    <option value="{{ $t->id }}" @selected($filters['topicId'] === $t->id)>{{ $t->title }}</option>
                @endforeach
            </select>
            <select name="type" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                <option value="">Semua Tipe</option>
                <option value="pdf" @selected($filters['type'] === 'pdf')>PDF</option>
                <option value="link" @selected($filters['type'] === 'link')>Link Eksternal</option>
                <option value="office" @selected($filters['type'] === 'office')>Office (.docx/.pptx/.xlsx)</option>
                <option value="image" @selected($filters['type'] === 'image')>Gambar</option>
            </select>
            <select name="tier" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm">
                <option value="">Semua Prioritas</option>
                <option value="skb_core" @selected($filters['tier'] === 'skb_core')>Core SKB CAT</option>
                <option value="prakom_2027" @selected($filters['tier'] === 'prakom_2027')>Bekal JF Prakom 2027</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-blue-600 text-white px-4 py-2 text-sm font-medium cursor-pointer">Filter</button>
                <a href="{{ route('resources.index') }}" class="rounded-xl border border-slate-200 dark:border-slate-700 px-3 py-2 text-sm flex items-center">Reset</a>
            </div>
        </form>

        {{-- MOBILE CARD LIST (< md) --}}
        <div class="md:hidden space-y-3">
            @forelse ($resources as $res)
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="px-2 py-0.5 rounded font-mono font-semibold uppercase {{ $res->type === 'pdf' ? 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300' : ($res->type === 'link' ? 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300') }}">
                            {{ $res->file_ext ?? $res->type }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-[11px] text-slate-600 dark:text-slate-300">
                            {{ $res->tierLabel() }}
                        </span>
                    </div>

                    <div>
                        <h3 class="font-semibold text-sm text-slate-900 dark:text-white">{{ $res->title }}</h3>
                        <a href="{{ route('topics.show', $res->topic) }}" class="text-xs text-blue-600 dark:text-blue-400 font-medium">
                            {{ $res->topic->short_label }}
                        </a>
                        @if ($res->description)
                            <p class="mt-1 text-xs text-slate-500 line-clamp-2">{{ $res->description }}</p>
                        @endif
                        <div class="mt-1 text-[11px] text-slate-400">
                            @if ($res->file_size) {{ $res->humanFileSize() }} @endif
                            @if ($res->type === 'pdf') • Hal. {{ $res->last_page }}{{ $res->total_pages ? ' / '.$res->total_pages : '' }} @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 dark:border-slate-800 text-xs">
                        @if ($res->type === 'pdf' && $res->subtopic)
                            <a href="{{ route('subtopics.study', [$res->subtopic, 'resource' => $res->id]) }}"
                               class="text-center rounded-xl bg-[#0F2A4A] text-white py-2.5 font-semibold">
                                Baca PDF (HP)
                            </a>
                        @elseif ($res->type === 'link' && $res->external_url)
                            <a href="{{ $res->external_url }}" target="_blank" rel="noopener noreferrer"
                               class="text-center rounded-xl bg-blue-600 text-white py-2.5 font-semibold">
                                Buka Link ↗
                            </a>
                        @elseif ($res->file_path)
                            <a href="{{ route('resources.download', $res) }}"
                               class="text-center rounded-xl bg-emerald-600 text-white py-2.5 font-semibold">
                                Unduh File
                            </a>
                        @endif

                        <form method="POST" action="{{ route('resources.toggle-read', $res) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-xl py-2.5 font-semibold cursor-pointer {{ $res->is_read ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                {{ $res->is_read ? '✓ Sudah Dibaca' : 'Tandai Dibaca' }}
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-8 text-center text-sm text-slate-500">
                    Tidak ada sumber ditemukan.
                </div>
            @endforelse
            <div class="pt-2">{{ $resources->links() }}</div>
        </div>

        {{-- DESKTOP TABLE (>= md) --}}
        <div class="hidden md:block rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left">Sumber Materi</th>
                            <th class="px-4 py-3 text-left">Pokok Materi</th>
                            <th class="px-4 py-3 text-left">Prioritas</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($resources as $res)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3">
                                    <div class="flex items-start gap-2.5">
                                        <span class="mt-0.5 px-2 py-0.5 rounded text-[11px] font-mono font-semibold uppercase shrink-0 {{ $res->type === 'pdf' ? 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300' : ($res->type === 'link' ? 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300') }}">
                                            {{ $res->file_ext ?? $res->type }}
                                        </span>
                                        <div>
                                            <div class="font-semibold text-slate-900 dark:text-white">{{ $res->title }}</div>
                                            @if ($res->description)
                                                <div class="text-xs text-slate-500 line-clamp-1">{{ $res->description }}</div>
                                            @endif
                                            <div class="text-[11px] text-slate-400 mt-0.5">
                                                @if ($res->file_size) {{ $res->humanFileSize() }} @endif
                                                @if ($res->type === 'pdf') • Hal. {{ $res->last_page }}{{ $res->total_pages ? ' / '.$res->total_pages : '' }} @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <a href="{{ route('topics.show', $res->topic) }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">
                                        {{ $res->topic->short_label }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                        {{ $res->tierLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <form method="POST" action="{{ route('resources.toggle-read', $res) }}">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg font-medium cursor-pointer {{ $res->is_read ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' }}">
                                            {{ $res->is_read ? '✓ Selesai' : 'Belum' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right text-xs whitespace-nowrap space-x-1.5">
                                    @if ($res->type === 'pdf')
                                        @if ($res->subtopic)
                                            <a href="{{ route('subtopics.study', [$res->subtopic, 'resource' => $res->id]) }}"
                                               class="inline-block rounded-lg bg-[#0F2A4A] text-white px-2.5 py-1 font-medium">Split-View</a>
                                        @endif
                                        <a href="{{ route('resources.stream', $res) }}" target="_blank"
                                           class="inline-block rounded-lg border border-slate-200 dark:border-slate-700 px-2.5 py-1 font-medium">Tab Baru</a>
                                    @elseif ($res->type === 'link' && $res->external_url)
                                        <a href="{{ $res->external_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-block rounded-lg bg-blue-600 text-white px-2.5 py-1 font-medium">Buka Link ↗</a>
                                    @endif

                                    @if ($res->file_path)
                                        <a href="{{ route('resources.download', $res) }}"
                                           class="inline-block rounded-lg border border-slate-200 dark:border-slate-700 px-2.5 py-1 font-medium">Unduh</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada sumber ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800">
                {{ $resources->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
