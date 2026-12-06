<?php

namespace App\Http\Controllers;

use App\Support\Gamification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user()->load(['department', 'company']);

        return view('profile', [
            'user' => $user,
            'tier' => Gamification::tierFor($user),
            'achievements' => $user->isAdmin() ? collect() : Gamification::achievements($user),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            // Raster images only (no SVG, which can carry scripts), max 2 MB.
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=64,min_height=64,max_width=4000,max_height=4000'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        if ($request->hasFile('avatar')) {
            // Random file name from the server, never the client-supplied name.
            $path = $request->file('avatar')->store('avatars', 'public');
            $this->deleteAvatarFile($user->getAttributes()['avatar_path'] ?? null);
            $user->avatar_path = $path;
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profile updated');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update(['password' => $data['password']]);

        // Sign out other devices that used the old password.
        Auth::logoutOtherDevices($data['password']);
        $request->session()->regenerate();

        return redirect()->route('profile.edit')->with('success', 'Password changed');
    }

    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();
        $this->deleteAvatarFile($user->getAttributes()['avatar_path'] ?? null);
        $user->avatar_path = null;
        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profile picture removed');
    }

    private function deleteAvatarFile(?string $path): void
    {
        // Only ever delete files inside the avatars directory.
        if ($path && str_starts_with($path, 'avatars/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
