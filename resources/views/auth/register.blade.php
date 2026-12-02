<x-guest-layout title="Daftar — PrakomPrep 2027">
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-slate-300">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                   class="mt-1 block w-full rounded-xl border border-slate-700 bg-slate-800/80 px-3.5 py-2 text-sm text-white">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-300">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   class="mt-1 block w-full rounded-xl border border-slate-700 bg-slate-800/80 px-3.5 py-2 text-sm text-white">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-300">Password</label>
            <input id="password" name="password" type="password" required
                   class="mt-1 block w-full rounded-xl border border-slate-700 bg-slate-800/80 px-3.5 py-2 text-sm text-white">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-300">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                   class="mt-1 block w-full rounded-xl border border-slate-700 bg-slate-800/80 px-3.5 py-2 text-sm text-white">
        </div>

        <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2.5 text-sm font-semibold text-white cursor-pointer">
            Buat Akun
        </button>
    </form>
</x-guest-layout>

