<x-app-layout title="Pengaturan Akun &amp; Foto — PrakomPrep 2027">
    @php
        $hasAvatar = $profile?->avatar_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($profile->avatar_path);
    @endphp
    <div class="max-w-3xl space-y-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Pengaturan Akun, Foto &amp; Privasi</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Kelola foto formal, nama akun, email login, dan password agar ruang belajar SKB Anda tetap privat.
            </p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 sm:p-6">
            <h2 class="text-base font-semibold mb-4">Informasi &amp; Foto Kandidat</h2>
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PATCH')
                <div class="flex flex-col sm:flex-row sm:items-center gap-4 pb-3 border-b border-slate-100 dark:border-slate-800">
                    @if ($hasAvatar)
                        <img src="{{ route('profile.avatar') }}" alt="{{ $user->name }}"
                             class="w-20 h-24 rounded-xl object-cover object-top border border-slate-200 dark:border-slate-700 shadow-sm shrink-0">
                    @else
                        <div class="w-20 h-24 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center font-bold text-xl text-slate-500 shrink-0">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium">Ganti Foto Formal (Latar Merah)</label>
                        <input type="file" name="avatar_file" accept="image/*"
                               class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Nama Kandidat</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email Login</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
                </div>
                <button type="submit" class="w-full sm:w-auto rounded-xl bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 text-sm font-medium cursor-pointer">
                    Simpan Profil &amp; Foto
                </button>
            </form>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 sm:p-6">
            <h2 class="text-base font-semibold mb-4">Ganti Password</h2>
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium mb-1">Password Saat Ini</label>
                    <input type="password" name="current_password" required
                           class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Password Baru</label>
                    <input type="password" name="password" required
                           class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
                </div>
                <button type="submit" class="w-full sm:w-auto rounded-xl bg-slate-900 dark:bg-blue-600 hover:bg-slate-800 text-white px-5 py-2.5 text-sm font-medium cursor-pointer">
                    Perbarui Password
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
