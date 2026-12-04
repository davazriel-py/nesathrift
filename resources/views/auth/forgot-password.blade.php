@extends('layouts.app')

@section('title', 'Lupa Password - NesaThrift')

@section('content')
<section class="mx-auto max-w-5xl py-4 sm:py-8">
    <div class="grid border border-ink bg-white dark:border-neutral-700 dark:bg-neutral-950 lg:grid-cols-[1fr_1.05fr]">
        {{-- Panel Kiri: Editorial --}}
        <div class="flex flex-col justify-between border-b border-ink bg-bone p-6 dark:border-neutral-700 dark:bg-black sm:p-8 lg:border-b-0 lg:border-r">
            <div>
                <p class="animate-fade-up font-mono text-[11px] uppercase tracking-[.2em] text-neutral-500">
                    Pemulihan Akun
                </p>

                <h1 class="mt-4 text-4xl font-black uppercase leading-[.94] tracking-tight [font-stretch:75%] sm:text-5xl">
                    <span class="block">Lupa password?</span>
                    <span class="block">Tenang, kami</span>
                    <span class="block">
                        <span class="relative inline-block">
                            <span class="absolute inset-0 animate-wipe bg-tag"></span>
                            <span class="relative px-2 text-black">bantu</span>
                        </span>
                    </span>
                </h1>

                <p class="mt-5 max-w-sm text-sm leading-relaxed text-neutral-600 dark:text-neutral-400">
                    Masukkan email yang terdaftar di NesaThrift. Kami akan mengirimkan <span class="font-mono font-medium text-ink dark:text-neutral-200">6 digit kode OTP</span> untuk mengatur ulang password kamu.
                </p>
            </div>

            <div class="mt-8 space-y-2.5 border-t border-dashed border-neutral-400 pt-5 font-mono text-xs dark:border-neutral-800">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-neutral-500">01 / METODE</span>
                    <span class="font-semibold uppercase">Kode OTP 6 Digit</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-neutral-500">02 / PENGIRIMAN</span>
                    <span class="font-semibold uppercase text-cobalt dark:text-tag">Cek Inbox / Spam</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-neutral-500">03 / AKUN</span>
                    <span class="font-semibold uppercase">Umum & Mahasiswa</span>
                </div>
            </div>
        </div>

        {{-- Panel Kanan: Form Lupa Password --}}
        <div class="p-6 sm:p-8">
            <div class="border-b border-ink pb-3 dark:border-neutral-700">
                <p class="font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">Form Pemulihan</p>
                <h2 class="mt-1 text-2xl font-black uppercase tracking-tight [font-stretch:75%]">
                    Kirim kode OTP
                </h2>
            </div>

            @if (session('status'))
                <div class="mt-5 border border-ink bg-tag/25 px-4 py-3 font-mono text-xs text-ink dark:border-tag dark:text-tag">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-5 border border-red-600 bg-red-600/10 px-4 py-3 font-mono text-xs text-red-600 dark:text-red-400">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                        Email Terdaftar
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="nama@gmail.com atau nim@mhs.unesa.ac.id"
                        class="h-11 w-full border bg-white px-3.5 text-sm outline-none transition placeholder:text-neutral-400 dark:bg-black {{ $errors->has('email') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
                    >
                    @error('email')
                        <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="inline-flex h-11 w-full items-center justify-center gap-2 bg-ink font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:-translate-y-0.5 active:translate-y-0 dark:bg-tag dark:text-black"
                >
                    Kirim Kode OTP
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </button>
            </form>

            <div class="mt-6 border-t border-dashed border-neutral-300 pt-5 text-center font-mono text-xs text-neutral-500 dark:border-neutral-800">
                Ingat passwordmu?
                <a
                    href="{{ route('login') }}"
                    class="ml-1 font-semibold uppercase text-ink underline underline-offset-4 hover:text-cobalt dark:text-tag"
                >
                    Masuk
                </a>
            </div>
        </div>
    </div>
</section>
@endsection