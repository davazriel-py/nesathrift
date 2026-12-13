@extends('layouts.app')

@section('title', 'Daftar Akun - NesaThrift')

@section('content')
<section class="mx-auto max-w-5xl py-4 sm:py-8">
    <div class="grid border border-ink bg-white dark:border-neutral-700 dark:bg-neutral-950 lg:grid-cols-[0.9fr_1.2fr]">
        {{-- Panel Kiri: Editorial --}}
        <div class="flex flex-col justify-between border-b border-ink bg-bone p-6 dark:border-neutral-700 dark:bg-black sm:p-8 lg:border-b-0 lg:border-r">
            <div>
                <p class="animate-fade-up font-mono text-[11px] uppercase tracking-[.2em] text-neutral-500">
                    Terbuka untuk mahasiswa & umum
                </p>

                <h1 class="mt-4 text-4xl font-black uppercase leading-[.94] tracking-tight [font-stretch:75%] sm:text-5xl">
                    <span class="block">Buat akun</span>
                    <span class="block">dan mulai</span>
                    <span class="block">
                        <span class="relative inline-block">
                            <span class="absolute inset-0 animate-wipe bg-tag"></span>
                            <span class="relative px-2 text-black">jualan</span>
                        </span>
                    </span>
                </h1>

                <p class="mt-5 max-w-sm text-sm leading-relaxed text-neutral-600 dark:text-neutral-400">
                    Siapa saja bisa daftar menggunakan email aktif untuk mulai jual beli. Mahasiswa UNESA cukup daftar dengan email kampus untuk mendapat badge verifikasi.
                </p>
            </div>

            <div class="mt-8 border border-ink bg-white p-4 dark:border-neutral-700 dark:bg-neutral-950">
                <p class="border-b border-ink pb-2 font-mono text-xs font-semibold uppercase tracking-wider dark:border-neutral-700">
                    Jenis akun
                </p>
                <div class="mt-3 space-y-3 font-mono text-xs text-neutral-600 dark:text-neutral-400">
                    <div class="space-y-1.5">
                        <x-unesa-badge size="xs" />
                        <p>Daftar dengan email <span class="text-ink dark:text-neutral-200">@mhs.unesa.ac.id</span> untuk mendapat tanda mahasiswa terverifikasi di profil & lapakmu.</p>
                    </div>
                    <div class="border-t border-dashed border-neutral-300 pt-2.5 dark:border-neutral-800">
                        <span class="inline-block border border-neutral-400 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-neutral-600 dark:border-neutral-700 dark:text-neutral-300">Akun Umum</span>
                        <p class="mt-1">Daftar dengan Gmail atau email lain, tetap bebas login, jual barang, dan transaksi.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Panel Kanan: Form Daftar --}}
        <div
            class="p-6 sm:p-8"
            x-data="{
                email: @js(old('email', '')),
                showPass: false,
                showConfirm: false,
                get isUnesa() {
                    return this.email.trim().toLowerCase().endsWith('@mhs.unesa.ac.id');
                }
            }"
        >
            <div class="border-b border-ink pb-3 dark:border-neutral-700">
                <p class="font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">Form Pendaftaran</p>
                <h2 class="mt-1 text-2xl font-black uppercase tracking-tight [font-stretch:75%]">
                    Daftar Akun
                </h2>
            </div>

            @if($errors->any())
                <div class="mt-5 border border-red-600 bg-red-600/10 px-4 py-3 font-mono text-xs text-red-600 dark:text-red-400">
                    Periksa kembali kolom yang masih belum sesuai.
                </div>
            @endif

            {{-- Daftar / Masuk Cepat via Google --}}
            <div class="mt-6">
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
                    Pakai akun <span class="text-ink dark:text-neutral-300">@mhs.unesa.ac.id</span> untuk langsung mendapat status mahasiswa UNESA.
                </p>
            </div>

            <div class="my-5 flex items-center gap-3">
                <span class="h-px flex-1 border-t border-dashed border-neutral-300 dark:border-neutral-800"></span>
                <span class="font-mono text-[10px] uppercase tracking-[.2em] text-neutral-400">Atau isi form</span>
                <span class="h-px flex-1 border-t border-dashed border-neutral-300 dark:border-neutral-800"></span>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                {{-- Nama Lengkap & Username --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                            Nama Lengkap
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            placeholder="Nama lengkapmu"
                            class="h-11 w-full border bg-white px-3.5 text-sm outline-none transition placeholder:text-neutral-400 dark:bg-black {{ $errors->has('name') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
                        >
                        @error('name')
                            <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="username" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                            Username
                        </label>
                        <div class="flex h-11 w-full items-center border bg-white px-3 transition dark:bg-black {{ $errors->has('username') ? 'border-red-600 focus-within:border-red-600' : 'border-neutral-300 focus-within:border-ink dark:border-neutral-800 dark:focus-within:border-tag' }}">
                            <span class="mr-1.5 font-mono text-xs text-neutral-400">@</span>
                            <input
                                id="username"
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                required
                                autocomplete="off"
                                data-lpignore="true"
                                placeholder="username"
                                class="w-full min-w-0 bg-transparent text-sm outline-none placeholder:text-neutral-400"
                            >
                        </div>
                        @error('username')
                            <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Email (Bebas / UNESA) --}}
                <div>
                    <label for="email" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                        Email
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        x-model="email"
                        required
                        autocomplete="username"
                        placeholder="nama@gmail.com atau nim@mhs.unesa.ac.id"
                        class="h-11 w-full border bg-white px-3.5 text-sm outline-none transition placeholder:text-neutral-400 dark:bg-black {{ $errors->has('email') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
                    >
                    @error('email')
                        <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror

                    {{-- Indikator live badge UNESA --}}
                    <div x-show="isUnesa" x-cloak class="mt-2 flex items-center gap-2 border border-ink bg-tag/25 px-3 py-2 font-mono text-[11px] text-ink dark:border-tag/50 dark:bg-tag/10 dark:text-tag">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5 shrink-0">
                            <path d="M20 6 9 17l-5-5"/>
                        </svg>
                        <span>Email mahasiswa UNESA terdeteksi — berhak mendapat badge Terverifikasi UNESA.</span>
                    </div>
                    <p x-show="!isUnesa" class="mt-1.5 font-mono text-[11px] text-neutral-500">
                        Gunakan email <span class="text-ink dark:text-neutral-300">@mhs.unesa.ac.id</span> jika ingin mendapat badge Terverifikasi Mahasiswa UNESA.
                    </p>
                </div>

                {{-- Fakultas & Prodi (Opsional) --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="faculty" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                            Fakultas <span class="font-normal normal-case text-neutral-400">(opsional)</span>
                        </label>
                        <input
                            id="faculty"
                            type="text"
                            name="faculty"
                            value="{{ old('faculty') }}"
                            placeholder="Khusus mahasiswa, mis: FT"
                            class="h-11 w-full border bg-white px-3.5 text-sm outline-none transition placeholder:text-neutral-400 dark:bg-black {{ $errors->has('faculty') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
                        >
                        @error('faculty')
                            <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="study_program" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                            Prodi <span class="font-normal normal-case text-neutral-400">(opsional)</span>
                        </label>
                        <input
                            id="study_program"
                            type="text"
                            name="study_program"
                            value="{{ old('study_program') }}"
                            placeholder="Mis: Teknik Informatika"
                            class="h-11 w-full border bg-white px-3.5 text-sm outline-none transition placeholder:text-neutral-400 dark:bg-black {{ $errors->has('study_program') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
                        >
                        @error('study_program')
                            <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- No. WhatsApp --}}
                <div>
                    <label for="whatsapp" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                        No. WhatsApp
                    </label>
                    <input
                        id="whatsapp"
                        type="text"
                        name="whatsapp"
                        value="{{ old('whatsapp') }}"
                        placeholder="08xxxxxxxxxx"
                        class="h-11 w-full border bg-white px-3.5 font-mono text-sm outline-none transition placeholder:text-neutral-400 dark:bg-black {{ $errors->has('whatsapp') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
                    >
                    @error('whatsapp')
                        <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password & Konfirmasi Password --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                            Password
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                :type="showPass ? 'text' : 'password'"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Min. 8 karakter"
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

                    <div>
                        <label for="password_confirmation" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                            Konfirmasi Password
                        </label>
                        <div class="relative">
                            <input
                                id="password_confirmation"
                                :type="showConfirm ? 'text' : 'password'"
                                name="password_confirmation"
                                required
                                placeholder="Ketik ulang"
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
                </div>

                {{-- Tombol Submit --}}
                <button
                    type="submit"
                    class="mt-2 inline-flex h-11 w-full items-center justify-center gap-2 bg-ink font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:-translate-y-0.5 active:translate-y-0 dark:bg-tag dark:text-black"
                >
                    Daftar
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </button>
            </form>

            <div class="mt-6 border-t border-dashed border-neutral-300 pt-5 text-center font-mono text-xs text-neutral-500 dark:border-neutral-800">
                Sudah punya akun?
                <a
                    href="{{ route('login') }}"
                    class="ml-1 font-semibold uppercase text-ink underline underline-offset-4 dark:text-tag"
                >
                    Masuk
                </a>
            </div>
        </div>
    </div>
</section>
@endsection