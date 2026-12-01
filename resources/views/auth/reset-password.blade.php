@extends('layouts.guest')

@section('content')
<h1 class="text-xl font-semibold mb-2">Buat Password Baru</h1>
<p class="text-sm text-slate-600 mb-5">
    Masukkan 6 digit kode OTP yang dikirim ke email kamu, lalu buat password baru.
</p>

@if (session('status'))
    <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-sm text-emerald-700">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-600">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('password.update') }}" class="space-y-4">
    @csrf

    <div>
        <label class="block text-sm font-medium mb-1">Email UNESA</label>
        <input type="email" name="email" value="{{ old('email', $email ?? request('email')) }}" required readonly
               class="w-full rounded-lg border border-slate-300 bg-slate-100 text-slate-600 px-3 py-2 cursor-not-allowed">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Kode OTP (6 Digit)</label>
        <input type="text" name="otp" value="{{ old('otp') }}" maxlength="6" required autofocus
               placeholder="123456"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 font-mono tracking-widest focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Password Baru (Minimal 8 karakter)</label>
        <input type="password" name="password" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg py-2.5">
        Simpan Password Baru
    </button>
</form>

<p class="text-sm text-center text-slate-600 mt-5">
    Tidak menerima kode? <a href="{{ route('password.request') }}" class="text-blue-600 font-medium hover:underline">Kirim ulang OTP</a>
</p>
@endsection