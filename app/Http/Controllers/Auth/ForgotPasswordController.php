<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email'], [
            'email.exists' => 'Email tersebut tidak terdaftar di NesaThrift.',
        ]);

        $otp = rand(100000, 999999);
        Cache::put('reset_otp_' . $request->email, $otp, now()->addMinutes(10));

        Mail::raw("Kode OTP Reset Password NesaThrift kamu adalah: {$otp} (Berlaku 10 menit).", function ($message) use ($request) {
            $message->to($request->email)->subject('Kode Reset Password - NesaThrift');
        });

        return redirect()->route('password.reset.form', ['email' => $request->email])
            ->with('status', 'Kode OTP telah dikirim ke email kamu.');
    }

    public function showResetForm(Request $request)
    {
        return view('auth.reset-password', ['email' => $request->email]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|digits:6',
            'password' => 'required|min:8|confirmed',
        ]);

        $cachedOtp = Cache::get('reset_otp_' . $request->email);

        if (!$cachedOtp || $cachedOtp != $request->otp) {
            return back()->withErrors(['otp' => 'Kode OTP salah atau sudah kedaluwarsa.'])->withInput();
        }

        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password),
        ]);

        Cache::forget('reset_otp_' . $request->email);

        return redirect()->route('login')->with('status', 'Password berhasil diubah! Silakan login.');
    }
}