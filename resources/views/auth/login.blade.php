<x-guest-layout title="Masuk — PrakomPrep 2027">
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-300">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="mt-1.5 block w-full rounded-xl border border-slate-700 bg-slate-800/80 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:ring-blue-500">
            @error('email')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-300">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   class="mt-1.5 block w-full rounded-xl border border-slate-700 bg-slate-800/80 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:ring-blue-500">
            @error('password')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between text-xs">
            <label class="inline-flex items-center gap-2 text-slate-300 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-slate-600 bg-slate-800 text-blue-600 focus:ring-blue-500">
                <span>Tetap masuk di perangkat ini</span>
            </label>
            @if (config('prakom.allow_public_registration'))
                <a href="{{ route('register') }}" class="text-blue-400 hover:underline">Daftar akun</a>
            @endif
        </div>

        <button type="submit"
                class="w-full rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2.5 text-sm font-semibold text-white shadow transition cursor-pointer">
            Masuk ke Ruang Belajar
        </button>
    </form>
</x-guest-layout>

