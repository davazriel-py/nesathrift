@extends('layouts.app')

@section('title', 'Buat Password Baru - NesaThrift')

@section('content')
<section class="mx-auto max-w-5xl py-4 sm:py-8">
    <div class="grid border border-ink bg-white dark:border-neutral-700 dark:bg-neutral-950 lg:grid-cols-[1fr_1.05fr]">
        {{-- Panel Kiri: Editorial --}}
        <div class="flex flex-col justify-between border-b border-ink bg-bone p-6 dark:border-neutral-700 dark:bg-black sm:p-8 lg:border-b-0 lg:border-r">
            <div>
                <p class="animate-fade-up font-mono text-[11px] uppercase tracking-[.2em] text-neutral-500">
                    Atur Ulang Akses
                </p>

                <h1 class="mt-4 text-4xl font-black uppercase leading-[.94] tracking-tight [font-stretch:75%] sm:text-5xl">
                    <span class="block">Buat</span>
                    <span class="block">password</span>
                    <span class="block">
                        <span class="relative inline-block">
                            <span class="absolute inset-0 animate-wipe bg-tag"></span>
                            <span class="relative px-2 text-black">baru</span>
                        </span>
                    </span>
                </h1>

                <p class="mt-5 max-w-sm text-sm leading-relaxed text-neutral-600 dark:text-neutral-400">
                    Masukkan <span class="font-mono font-medium text-ink dark:text-neutral-200">6 digit kode OTP</span> yang dikirim ke email kamu, lalu buat password baru yang aman.
                </p>
            </div>

            <div class="mt-8 space-y-2.5 border-t border-dashed border-neutral-400 pt-5 font-mono text-xs dark:border-neutral-800">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-neutral-500">01 / VERIFIKASI</span>
                    <span class="font-semibold uppercase">6 Digit OTP Email</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-neutral-500">02 / KEAMANAN</span>
                    <span class="font-semibold uppercase text-cobalt dark:text-tag">Min. 8 Karakter</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-neutral-500">03 / STATUS</span>
                    <span class="font-semibold uppercase">Langsung Bisa Masuk</span>
                </div>
            </div>
        </div>

        {{-- Panel Kanan: Form Reset Password --}}
        <div class="p-6 sm:p-8" x-data="{ showPass: false, showConfirm: false }">
            <div class="border-b border-ink pb-3 dark:border-neutral-700">
                <p class="font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">Form Reset</p>
                <h2 class="mt-1 text-2xl font-black uppercase tracking-tight [font-stretch:75%]">
                    Simpan password baru
                </h2>
            </div>

            @if (session('status'))
                <div class="mt-5 border border-ink bg-tag/25 px-4 py-3 font-mono text-xs text-ink dark:border-tag dark:text-tag">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-5 border border-red-600 bg-red-600/10 px-4 py-3 font-mono text-xs text-red-600 dark:text-red-400">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                        Email Terdaftar
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $email ?? request('email')) }}"
                        required
                        readonly
                        class="h-11 w-full cursor-not-allowed border border-neutral-300 bg-neutral-100 px-3.5 text-sm text-neutral-500 outline-none dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-400"
                    >
                </div>

                {{-- OTP --}}
                <div>
                    <label for="otp" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                        Kode OTP (6 Digit)
                    </label>
                    <input
                        id="otp"
                        type="text"
                        name="otp"
                        value="{{ old('otp') }}"
                        maxlength="6"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        required
                        autofocus
                        placeholder="123456"
                        class="h-11 w-full border bg-white px-3.5 font-mono text-base font-semibold tracking-[.35em] outline-none transition placeholder:font-normal placeholder:tracking-[.35em] placeholder:text-neutral-400 dark:bg-black {{ $errors->has('otp') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
                    >
                </div>

                {{-- Password Baru --}}
                <div>
                    <label for="password" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                        Password Baru (Min. 8 Karakter)
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            :type="showPass ? 'text' : 'password'"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Masukkan password baru"
                            class="h-11 w-full border bg-white pl-3.5 pr-11 text-sm outline-none transition placeholder:text-neutral-400 dark:bg-black {{ $errors->has('password') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
                        >
                        <button
                            type="button"
                            @click="showPass = !showPass"
                            class="absolute right-0 top-0 grid h-11 w-11 place-items-center text-neutral-500 transition hover:text-ink dark:hover:text-tag"
                            aria-label="Tampilkan atau sembunyikan password"
                        >
                            <svg x-show="!showPass" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg x-show="showPass" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <label for="password_confirmation" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                        Konfirmasi Password Baru
                    </label>
                    <div class="relative">
                        <input
                            id="password_confirmation"
                            :type="showConfirm ? 'text' : 'password'"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi password baru"
                            class="h-11 w-full border border-neutral-300 bg-white pl-3.5 pr-11 text-sm outline-none transition placeholder:text-neutral-400 focus:border-ink dark:border-neutral-800 dark:bg-black dark:focus:border-tag"
                        >
                        <button
                            type="button"
                            @click="showConfirm = !showConfirm"
                            class="absolute right-0 top-0 grid h-11 w-11 place-items-center text-neutral-500 transition hover:text-ink dark:hover:text-tag"
                            aria-label="Tampilkan atau sembunyikan konfirmasi password"
                        >
                            <svg x-show="!showConfirm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg x-show="showConfirm" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Tombol Submit --}}
                <button
                    type="submit"
                    class="inline-flex h-11 w-full items-center justify-center gap-2 bg-ink font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:-translate-y-0.5 active:translate-y-0 dark:bg-tag dark:text-black"
                >
                    Simpan Password Baru
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </button>
            </form>

            <div class="mt-6 border-t border-dashed border-neutral-300 pt-5 text-center font-mono text-xs text-neutral-500 dark:border-neutral-800">
                Tidak menerima kode?
                <a
                    href="{{ route('password.request') }}"
                    class="ml-1 font-semibold uppercase text-ink underline underline-offset-4 hover:text-cobalt dark:text-tag"
                >
                    Kirim ulang OTP
                </a>
            </div>
        </div>
    </div>
</section>
@endsection