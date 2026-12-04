@extends('layouts.app')

@section('title', 'Verifikasi Email - NesaThrift')

@section('content')
<section class="mx-auto max-w-5xl py-4 sm:py-8">
    <div class="grid border border-ink bg-white dark:border-neutral-700 dark:bg-neutral-950 lg:grid-cols-[1fr_1.05fr]">
        {{-- Panel Kiri: Editorial --}}
        <div class="flex flex-col justify-between border-b border-ink bg-bone p-6 dark:border-neutral-700 dark:bg-black sm:p-8 lg:border-b-0 lg:border-r">
            <div>
                <p class="animate-fade-up font-mono text-[11px] uppercase tracking-[.2em] text-neutral-500">
                    Verifikasi Akun
                </p>

                <h1 class="mt-4 text-4xl font-black uppercase leading-[.94] tracking-tight [font-stretch:75%] sm:text-5xl">
                    <span class="block">Satu langkah</span>
                    <span class="block">lagi untuk</span>
                    <span class="block">
                        <span class="relative inline-block">
                            <span class="absolute inset-0 animate-wipe bg-tag"></span>
                            <span class="relative px-2 text-black">aktif</span>
                        </span>
                    </span>
                </h1>

                <p class="mt-5 max-w-sm text-sm leading-relaxed text-neutral-600 dark:text-neutral-400">
                    Kami telah mengirimkan 6 digit kode verifikasi ke
                    <span class="break-all font-mono font-medium text-ink dark:text-neutral-200">{{ auth()->user()->email }}</span>.
                </p>
            </div>

            <div class="mt-8 space-y-2.5 border-t border-dashed border-neutral-400 pt-5 font-mono text-xs dark:border-neutral-800">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-neutral-500">01 / KODE</span>
                    <span class="font-semibold uppercase">6 Digit Numerik</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-neutral-500">02 / PENGIRIMAN</span>
                    <span class="font-semibold uppercase text-cobalt dark:text-tag">Cek Inbox / Spam</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-neutral-500">03 / AKSES</span>
                    <span class="font-semibold uppercase">Jual & Beli Penuh</span>
                </div>
            </div>
        </div>

        {{-- Panel Kanan: Form Verifikasi OTP --}}
        <div class="p-6 sm:p-8">
            <div class="border-b border-ink pb-3 dark:border-neutral-700">
                <p class="font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">Verifikasi Email</p>
                <h2 class="mt-1 text-2xl font-black uppercase tracking-tight [font-stretch:75%]">
                    Masukkan kode OTP
                </h2>
            </div>

            @if (session('status'))
                <div class="mt-5 border border-ink bg-tag/25 px-4 py-3 font-mono text-xs text-ink dark:border-tag dark:text-tag">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('warning'))
                <div class="mt-5 border border-amber-500 bg-amber-500/15 px-4 py-3 font-mono text-xs text-amber-800 dark:text-amber-300">
                    {{ session('warning') }}
                </div>
            @endif

            <form method="POST" action="{{ route('otp.verify') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="otp" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
                        Kode OTP (6 Digit)
                    </label>
                    <input
                        id="otp"
                        type="text"
                        name="otp"
                        value="{{ old('otp') }}"
                        inputmode="numeric"
                        maxlength="6"
                        autocomplete="one-time-code"
                        required
                        autofocus
                        placeholder="000000"
                        class="h-14 w-full border bg-white px-3.5 text-center font-mono text-2xl font-bold tracking-[0.5em] outline-none transition placeholder:font-normal placeholder:text-neutral-300 dark:bg-black dark:placeholder:text-neutral-700 {{ $errors->has('otp') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
                    >
                    @error('otp')
                        <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="inline-flex h-11 w-full items-center justify-center gap-2 bg-ink font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:-translate-y-0.5 active:translate-y-0 dark:bg-tag dark:text-black"
                >
                    Verifikasi
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </button>
            </form>

            <div class="mt-6 space-y-3 border-t border-dashed border-neutral-300 pt-5 text-center font-mono text-xs text-neutral-500 dark:border-neutral-800">
                <form method="POST" action="{{ route('otp.resend') }}">
                    @csrf
                    <button
                        id="resendBtn"
                        type="submit"
                        class="cursor-pointer font-semibold uppercase text-ink underline underline-offset-4 transition hover:text-cobalt disabled:cursor-not-allowed disabled:text-neutral-400 disabled:no-underline dark:text-tag dark:disabled:text-neutral-600"
                    >
                        Kirim ulang OTP <span id="countdown"></span>
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="cursor-pointer uppercase tracking-wider text-neutral-500 transition hover:text-red-600 dark:text-neutral-400 dark:hover:text-red-400"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
    let sisa = {{ (int) ($cooldown ?? 0) }};
    const btn = document.getElementById('resendBtn');
    const label = document.getElementById('countdown');

    function tick() {
        if (sisa > 0) {
            btn.disabled = true;
            label.textContent = '(' + sisa + 'd)';
            sisa--;
            setTimeout(tick, 1000);
        } else {
            btn.disabled = false;
            label.textContent = '';
        }
    }
    tick();
</script>
@endsection