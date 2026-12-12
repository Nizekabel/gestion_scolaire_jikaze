<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($user),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user),
            ],
        ]);

        $user->update([
            'name' => trim($data['name']),
            'username' => filled($data['username']) ? trim($data['username']) : null,
            'email' => trim($data['email']),
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Votre profil a été mis à jour.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => $data['password'],
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Votre mot de passe a été modifié.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'avatar' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'dimensions:max_width=2000,max_height=2000',
                'max:2048',
            ],
        ]);

        $user = $request->user();
        $oldAvatarPath = $user->avatar_path;
        $avatarPath = $data['avatar']->store('avatars', 'public');

        $user->update(['avatar_path' => $avatarPath]);

        if ($oldAvatarPath && $oldAvatarPath !== $avatarPath) {
            Storage::disk('public')->delete($oldAvatarPath);
        }

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Votre photo de profil a été mise à jour.');
    }
}
