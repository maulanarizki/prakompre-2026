<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        abort_unless(config('prakom.allow_public_registration'), 403, 'Registrasi publik dinonaktifkan untuk menjaga privasi ruang belajar.');

        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(config('prakom.allow_public_registration'), 403, 'Registrasi publik dinonaktifkan untuk menjaga privasi ruang belajar.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create($validated);
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
