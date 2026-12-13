<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Gagal masuk menggunakan akun Google. Silakan coba lagi.',
            ]);
        }

        $rawEmail = $googleUser->getEmail();
        if (! $rawEmail) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Google tidak menyertakan alamat email.',
            ]);
        }

        $email = Str::lower($rawEmail);

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if (! $user) {
            $baseUsername = Str::before($email, '@');
            $username = $this->generateUniqueUsername($baseUsername);

            $user = User::create([
                'name'              => $googleUser->getName() ?: $baseUsername,
                'username'          => $username,
                'email'             => $email,
                'google_id'         => $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar(),
                'password'          => null,
                'email_verified_at' => now(),
            ]);
        } else {
            $user->forceFill([
                'google_id'         => $user->google_id ?? $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar() ?? $user->avatar,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        }

        $user->markOtpVerified();

        Auth::login($user, remember: true);
        request()->session()->regenerate();

        $statusMessage = $user->isUnesaVerified()
            ? 'Berhasil masuk. Email @mhs.unesa.ac.id kamu otomatis terverifikasi sebagai mahasiswa UNESA.'
            : 'Berhasil masuk menggunakan akun Google.';

        return redirect()->intended(route('dashboard'))->with('status', $statusMessage);
    }

    private function generateUniqueUsername(string $base): string
    {
        $clean = Str::slug($base, '_');
        $clean = $clean !== '' ? substr($clean, 0, 20) : 'user';
        $candidate = $clean;

        while (User::where('username', $candidate)->exists()) {
            $candidate = $clean . '_' . random_int(100, 999);
        }

        return $candidate;
    }
}