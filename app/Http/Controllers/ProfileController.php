<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'profile' => $request->user()->studyProfile,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$request->user()->id],
            'avatar_file' => ['nullable', 'image', 'max:5120'],
        ]);

        $request->user()->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($request->hasFile('avatar_file') && $request->user()->studyProfile) {
            $profile = $request->user()->studyProfile;
            if ($profile->avatar_path) {
                Storage::disk('local')->delete($profile->avatar_path);
            }
            $path = $request->file('avatar_file')->store('profile', 'local');
            $profile->update(['avatar_path' => $path]);
        }

        return back()->with('status', 'Profil akun berhasil diperbarui.');
    }

    public function avatar(Request $request): BinaryFileResponse
    {
        $profile = $request->user()->studyProfile;
        abort_unless($profile?->avatar_path && Storage::disk('local')->exists($profile->avatar_path), 404);

        return response()->file(Storage::disk('local')->path($profile->avatar_path), [
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'Password berhasil diganti.');
    }
}
