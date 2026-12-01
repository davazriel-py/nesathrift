@extends('layouts.guest')

@section('content')
<h1 class="text-xl font-semibold mb-2">Lupa Password?</h1>
<p class="text-sm text-slate-600 mb-5">
    Masukkan email akun NesaThrift kamu. Kami akan mengirimkan 6 digit kode OTP untuk mengatur ulang password.
</p>

@if (session('status'))
    <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-sm text-emerald-700">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-600">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}" class="space-y-4">
    @csrf

    <div>
        <label class="block text-sm font-medium mb-1">Email UNESA</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus
               placeholder="nama@mhs.unesa.ac.id"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg py-2.5">
        Kirim Kode OTP
    </button>
</form>

<p class="text-sm text-center text-slate-600 mt-5">
    <a href="{{ route('login') }}" class="text-blue-600 font-medium hover:underline">
        &larr; Kembali ke halaman Masuk
    </a>
</p>
@endsection