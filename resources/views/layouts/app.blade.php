<!DOCTYPE html>
<html lang="id" x-data="{
    dark: localStorage.getItem('theme') === 'dark',
    sidebarOpen: false,
    toggleDark() {
        this.dark = !this.dark;
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');
    }
}" :class="{ 'dark': dark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'PrakomPrep 2027 — CPNS BPS Jatim' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-100">
    @php
        $user = auth()->user();
        $hasAvatar = $user?->studyProfile?->avatar_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($user->studyProfile->avatar_path);
        $navItems = [
            ['route' => 'dashboard', 'match' => 'dashboard', 'label' => 'Dashboard Cockpit', 'short' => 'Home', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
            ['route' => 'topics.index', 'match' => 'topics.*|subtopics.*|study.*', 'label' => 'Peta Materi SKB (6)', 'short' => 'Materi', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
            ['route' => 'practice.index', 'match' => 'practice.*', 'label' => 'Simulasi SKB & Soal (900+)', 'short' => 'Simulasi', 'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'],
            ['route' => 'resources.index', 'match' => 'resources.*', 'label' => 'Bank PDF & Link', 'short' => 'PDF/Link', 'icon' => 'M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z'],
            ['route' => 'sscasn.index', 'match' => 'sscasn.*', 'label' => 'SSCASN & SKD 2024', 'short' => 'SSCASN', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
            ['route' => 'benchmarks.index', 'match' => 'benchmarks.*', 'label' => 'Benchmark SKD/SKB', 'short' => 'Benchmark', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            ['route' => 'journal.index', 'match' => 'journal.*', 'label' => 'Jurnal & Bekal 2027', 'short' => 'Jurnal', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ];
    @endphp

    <div class="min-h-screen flex">
        {{-- Mobile drawer backdrop --}}
        <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-950/60 lg:hidden" style="display: none;"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 w-72 bg-[#0F2A4A] text-slate-100 flex flex-col transition-transform duration-200 lg:static lg:shrink-0 border-r border-slate-800/40">
            <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-500/20 border border-blue-400/40 flex items-center justify-center text-blue-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-bold text-sm tracking-wide text-white">PrakomPrep 2027</div>
                        <div class="text-[11px] text-blue-200/80">BPS Jatim • Prakom Ahli Pertama</div>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden p-1.5 text-slate-300 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto text-sm">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs(explode('|', $item['match'])); @endphp
                    <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $active ? 'bg-blue-600 text-white font-medium shadow-sm' : 'text-slate-200/90 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/>
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-white/10 space-y-3 text-xs">
                <div class="rounded-xl bg-white/5 p-3 border border-white/10 flex items-center gap-3">
                    @if ($hasAvatar)
                        <img src="{{ route('profile.avatar') }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full object-cover object-top border border-blue-300/40 shrink-0">
                    @else
                        <div class="w-10 h-10 rounded-full bg-blue-500/30 flex items-center justify-center font-bold text-white shrink-0">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <div class="font-semibold text-white truncate">{{ $user->name }}</div>
                        <div class="text-[11px] text-emerald-300 font-mono">SKD 2024: {{ $user?->studyProfile?->skdTotal() ?? '-' }}</div>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <a href="{{ route('profile.edit') }}" class="text-slate-300 hover:text-white font-medium">
                        Pengaturan Akun
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-rose-300 hover:text-rose-200 font-medium cursor-pointer">Keluar</button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main content --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-30 bg-white/95 dark:bg-slate-900/95 backdrop-blur border-b border-slate-200 dark:border-slate-800 px-3 sm:px-6 py-2.5 flex items-center justify-between gap-2 sm:gap-4">
                <div class="flex items-center gap-2 sm:gap-3 flex-1 max-w-xl">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    @if (Route::has('search.index'))
                        <form action="{{ route('search.index') }}" method="GET" class="relative flex-1">
                            <input id="global-search-input" type="search" name="q" value="{{ request('q') }}"
                                   placeholder="Cari materi, PDF, link, atau soal..."
                                   class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 pl-9 pr-3 py-2 text-xs sm:text-sm focus:border-blue-500 focus:ring-blue-500">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </form>
                    @endif
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button @click="toggleDark()" type="button" title="Ganti Tema Terang/Gelap"
                            class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">
                        <svg x-show="!dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <svg x-show="dark" style="display:none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </button>
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 px-2 sm:px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700">
                        @if ($hasAvatar)
                            <img src="{{ route('profile.avatar') }}" alt="{{ $user->name }}" class="w-6 h-6 rounded-full object-cover object-top">
                        @else
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        @endif
                        <span class="hidden sm:inline">{{ $user->name }}</span>
                    </a>
                </div>
            </header>

            <main class="flex-1 p-3 sm:p-6 pb-24 lg:pb-8 max-w-[1600px] w-full mx-auto">
                @if (session('status'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 dark:bg-emerald-950/40 dark:border-emerald-800 px-4 py-3 text-xs sm:text-sm text-emerald-800 dark:text-emerald-200">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 dark:bg-rose-950/40 dark:border-rose-800 px-4 py-3 text-xs sm:text-sm text-rose-800 dark:text-rose-200">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    {{-- Mobile Bottom Navigation Bar (thumb-friendly daily access) --}}
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 dark:bg-slate-900/95 backdrop-blur border-t border-slate-200 dark:border-slate-800 px-1 py-1.5 grid grid-cols-5 gap-1">
        @foreach (array_slice($navItems, 0, 5) as $item)
            @php $active = request()->routeIs(explode('|', $item['match'])); @endphp
            <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
               class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-medium transition {{ $active ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/40 font-semibold' : 'text-slate-500 dark:text-slate-400' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="{{ $item['icon'] }}"/>
                </svg>
                <span class="truncate max-w-full px-0.5">{{ $item['short'] }}</span>
            </a>
        @endforeach
    </nav>
</body>
</html>
