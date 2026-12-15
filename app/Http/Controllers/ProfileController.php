<?php

namespace App\Http\Controllers;

use App\Services\CloudinaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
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

        // Normalisasi username (hapus @ jika ikut diketik) & nomor WA (08... -> 628...)
        $rawUsername = ltrim(strtolower(trim((string) $request->input('username'))), '@');
        $rawWa = preg_replace('/\D+/', '', (string) $request->input('whatsapp'));
        if ($rawWa !== '' && str_starts_with($rawWa, '0')) {
            $rawWa = '62' . substr($rawWa, 1);
        }
        $rawBio = trim((string) $request->input('bio'));

        $request->merge([
            'username' => $rawUsername,
            'whatsapp' => $rawWa !== '' ? $rawWa : null,
            'bio'      => $rawBio !== '' ? $rawBio : null,
        ]);

        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'username'      => [
                'required', 'string', 'min:3', 'max:30',
                'regex:/^[a-z0-9._]+$/',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'whatsapp'      => ['nullable', 'string', 'regex:/^62[0-9]{8,13}$/'],
            'nim'           => ['nullable', 'string', 'max:20', Rule::unique('users', 'nim')->ignore($user->id)],
            'faculty'       => ['nullable', 'string', 'max:100'],
            'study_program' => ['nullable', 'string', 'max:100'],
            'bio'           => ['nullable', 'string', 'max:300'],
            'avatar'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'username.regex' => 'Username hanya boleh berisi huruf kecil, angka, titik, atau underscore.',
            'whatsapp.regex' => 'Format nomor WhatsApp tidak valid (contoh: 081234567890 atau 6281234567890).',
            'bio.max'        => 'Bio maksimal 300 karakter.',
            'avatar.max'     => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        if ($request->hasFile('avatar')) {
            $this->deleteLocalAvatar($user->avatar);
            $validated['avatar'] = CloudinaryService::upload($request->file('avatar'));
        } else {
            unset($validated['avatar']);
        }

        $user->update($validated);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        $this->deleteLocalAvatar($user->avatar);
        $user->update(['avatar' => null]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Foto profil berhasil dihapus.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.confirmed'                => 'Konfirmasi password baru tidak cocok.',
            'password.min'                      => 'Password baru minimal 8 karakter.',
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Password berhasil diperbarui.');
    }

    private function deleteLocalAvatar(?string $avatar): void
    {
        if ($avatar && ! str_starts_with($avatar, 'http://') && ! str_starts_with($avatar, 'https://')) {
            Storage::disk('public')->delete($avatar);
        }
    }
}