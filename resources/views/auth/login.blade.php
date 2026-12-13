@extends('layouts.app')

@section('title', 'Masuk - NesaThrift')

@section('content')
<section class="mx-auto max-w-5xl py-4 sm:py-8">
    <div class="grid border border-ink bg-white dark:border-neutral-700 dark:bg-neutral-950 lg:grid-cols-[1fr_1.05fr]">
        {{-- Panel Kiri: Editorial --}}
        <div class="flex flex-col justify-between border-b border-ink bg-bone p-6 dark:border-neutral-700 dark:bg-black sm:p-8 lg:border-b-0 lg:border-r">
            <div>
                <p class="animate-fade-up font-mono text-[11px] uppercase tracking-[.2em] text-neutral-500">
                    Terbuka untuk mahasiswa & umum
                </p>

                <h1 class="mt-4 text-4xl font-black uppercase leading-[.94] tracking-tight [font-stretch:75%] sm:text-5xl">
                    <span class="block">Masuk dan</span>
                    <span class="block">lanjut</span>
                    <span class="block">
                        <span class="relative inline-block">
                            <span class="absolute inset-0 animate-wipe bg-tag"></span>
                            <span class="relative px-2 text-black">berburu</span>
                        </span>
                    </span>
                </h1>

                <p class="mt-5 max-w-sm text-sm leading-relaxed text-neutral-600 dark:text-neutral-400">
                    Semua pengguna terdaftar bisa bertransaksi. Akun dengan email <span class="font-mono font-medium text-ink dark:text-neutral-200">@mhs.unesa.ac.id</span> otomatis mendapat badge khusus.
                </p>

                <div class="mt-4">
                    <x-unesa-badge />
                </div>
            </div>

            <div class="mt-8 space-y-2.5 border-t border-dashed border-neutral-400 pt-5 font-mono text-xs dark:border-neutral-800">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-neutral-500">01 / AKSES</span>
                    <span class="font-semibold uppercase">Umum & Mahasiswa</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-neutral-500">02 / TRANSAKSI</span>
                    <span class="font-semibold uppercase text-ink dark:text-tag">Wajib Login</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-neutral-500">03 / BADGE UNESA</span>
                    <span class="font-semibold uppercase">Otomatis via Email</span>
                </div>
            </div>
        </div>

        {{-- Panel Kanan: Form Login --}}
        <div class="p-6 sm:p-8" x-data="{ showPass: false }">
            <div class="border-b border-ink pb-3 dark:border-neutral-700">
                <p class="font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">Form Masuk</p>
                <h2 class="mt-1 text-2xl font-black uppercase tracking-tight [font-stretch:75%]">
                    Masuk ke akunmu
                </h2>
            </div>

            @if($errors->any())
                <div class="mt-5 border border-red-600 bg-red-600/10 px-4 py-3 font-mono text-xs text-red-600 dark:text-red-400">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                        Email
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

                {{-- Password --}}
                <div>
                    <div class="mb-2 flex items-center justify-between gap-2">
                        <label for="password" class="font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                            Password
                        </label>
                        <a
                            href="{{ route('password.request') }}"
                            class="font-mono text-[11px] uppercase tracking-wider text-ink underline-offset-2 hover:underline dark:text-tag"
                        >
                            Lupa password?
                        </a>
                    </div>

                    <div class="relative">
                        <input
                            id="password"
                            :type="showPass ? 'text' : 'password'"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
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
                    @error('password')
                        <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Ingat Saya --}}
                <label class="flex cursor-pointer select-none items-center gap-2.5">
                    <input
                        type="checkbox"
                        name="remember"
                        @checked(old('remember'))
                        class="h-4 w-4 accent-ink dark:accent-tag"
                    >
                    <span class="font-mono text-xs text-neutral-600 dark:text-neutral-400">
                        Ingat saya
                    </span>
                </label>

                {{-- Tombol Submit --}}
                <button
                    type="submit"
                    class="inline-flex h-11 w-full items-center justify-center gap-2 bg-ink font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:-translate-y-0.5 active:translate-y-0 dark:bg-tag dark:text-black"
                >
                    Masuk
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </button>
            </form>

            {{-- Pemisah & Login Google --}}
            <div class="my-5 flex items-center gap-3">
                <span class="h-px flex-1 border-t border-dashed border-neutral-300 dark:border-neutral-800"></span>
                <span class="font-mono text-[10px] uppercase tracking-[.2em] text-neutral-400">Atau</span>
                <span class="h-px flex-1 border-t border-dashed border-neutral-300 dark:border-neutral-800"></span>
            </div>

            <a
                href="{{ route('auth.google') }}"
                class="inline-flex h-11 w-full items-center justify-center gap-2.5 border border-ink bg-bone font-mono text-xs font-semibold uppercase tracking-wider text-ink transition hover:-translate-y-0.5 hover:bg-tag hover:text-black active:translate-y-0 dark:border-neutral-700 dark:bg-black dark:text-neutral-100 dark:hover:border-tag dark:hover:bg-tag dark:hover:text-black"
            >
                <svg viewBox="0 0 24 24" class="h-4 w-4" aria-hidden="true">
                    <path fill="currentColor" d="M21.35 11.1h-9.17v2.73h6.51c-.33 3.81-3.5 5.44-6.5 5.44C8.36 19.27 5 16.25 5 12c0-4.1 3.2-7.27 7.2-7.27 3.09 0 4.9 1.97 4.9 1.97L19 4.72S16.56 2 12.1 2C6.42 2 2.03 6.8 2.03 12c0 5.05 4.13 10 10.22 10 5.35 0 9.25-3.67 9.25-9.09 0-1.15-.15-1.81-.15-1.81Z"/>
                </svg>
                Lanjutkan dengan Google
            </a>
            <p class="mt-2 text-center font-mono text-[10px] text-neutral-500">
                Email <span class="text-ink dark:text-neutral-300">@mhs.unesa.ac.id</span> otomatis terverifikasi mahasiswa UNESA.
            </p>

            <div class="mt-6 border-t border-dashed border-neutral-300 pt-5 text-center font-mono text-xs text-neutral-500 dark:border-neutral-800">
                Belum punya akun?
                <a
                    href="{{ route('register') }}"
                    class="ml-1 font-semibold uppercase text-ink underline underline-offset-4 dark:text-tag"
                >
                    Daftar
                </a>
            </div>
        </div>
    </div>
</section>
@endsection