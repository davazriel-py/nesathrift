@extends('layouts.app')

@section('title', $product->title . ' - NesaThrift')

@section('content')
<section class="mx-auto max-w-5xl">
    {{-- Navigasi Atas --}}
    <div class="mb-4 flex items-center justify-between gap-4 font-mono text-xs">
        <a
            href="{{ route('home') }}"
            class="inline-flex items-center gap-2 uppercase tracking-wider text-neutral-600 transition hover:text-ink dark:text-neutral-400 dark:hover:text-tag"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Kembali ke katalog
        </a>
    </div>

    {{-- Kontainer Utama --}}
    <div class="grid border border-ink bg-white dark:border-neutral-700 dark:bg-neutral-950 lg:grid-cols-[1.05fr_1fr]">
        {{-- Kolom Kiri: Foto Barang --}}
        <div class="relative aspect-square overflow-hidden border-b border-ink bg-stone-200 dark:border-neutral-700 dark:bg-neutral-900 lg:border-b-0 lg:border-r">
            <img
                src="{{ $product->image_url }}"
                alt="{{ $product->title }}"
                class="h-full w-full object-cover {{ $product->isSold() ? 'opacity-55 grayscale' : '' }}"
            >

            @if ($product->usage_duration_label && ! $product->isSold())
                <span class="absolute left-0 top-0 bg-ink px-3 py-1.5 font-mono text-[11px] font-semibold uppercase tracking-wider text-white dark:bg-white dark:text-black">
                    {{ $product->usage_duration_label }}
                </span>
            @endif

            @if ($product->isSold())
                <div class="absolute inset-0 flex items-center justify-center bg-black/25">
                    <span class="-rotate-6 border-2 border-white bg-red-600 px-6 py-2 font-mono text-lg font-bold uppercase tracking-[.25em] text-white shadow-lg">
                        Terjual
                    </span>
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Detail & Aksi --}}
        <div class="flex flex-col justify-between p-6 sm:p-8">
            <div>
                {{-- Kategori --}}
                <p class="font-mono text-xs font-semibold uppercase tracking-[.18em] text-neutral-500 dark:text-neutral-400">
                    {{ $product->category->name }}
                </p>

                {{-- Judul Barang --}}
                <h1 class="mt-2 text-2xl font-black uppercase leading-tight tracking-tight [font-stretch:75%] sm:text-3xl">
                    {{ $product->title }}
                </h1>

                {{-- Harga Tag --}}
                <div class="mt-4">
                    <span class="inline-block -rotate-1 bg-tag px-3 py-1.5 font-mono text-xl font-bold text-black sm:text-2xl">
                        {{ $product->formatted_price }}
                    </span>
                </div>

                {{-- Spesifikasi Ringkas --}}
                <div class="mt-6 grid grid-cols-2 gap-3 border-y border-dashed border-neutral-300 py-3.5 font-mono text-xs dark:border-neutral-800 sm:grid-cols-3">
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider text-neutral-500">Kondisi</span>
                        <span class="mt-0.5 block font-semibold">{{ $product->condition_label }}</span>
                    </div>

                    <div>
                        <span class="block text-[10px] uppercase tracking-wider text-neutral-500">Pemakaian</span>
                        <span class="mt-0.5 block font-semibold">{{ $product->usage_duration_label ?? '-' }}</span>
                    </div>

                    <div class="col-span-2 sm:col-span-1">
                        <span class="block text-[10px] uppercase tracking-wider text-neutral-500">Metode</span>
                        <span class="mt-0.5 block font-semibold">COD Area Kampus</span>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="mt-5">
                    <p class="font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">
                        Deskripsi Barang
                    </p>
                    <div class="mt-2 text-sm leading-relaxed text-neutral-700 dark:text-neutral-300">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                </div>

                {{-- Info Penjual (Klik untuk lihat profil & semua barang penjual) --}}
                @php
                    $sellerProfileUrl = $product->seller?->username
                        ? route('sellers.show', $product->seller->username)
                        : '#';

                    $sellerInitials = collect(explode(' ', trim($product->seller->name ?? 'U')))
                        ->filter()
                        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
                        ->take(2)
                        ->implode('');
                @endphp

                <a
                    href="{{ $sellerProfileUrl }}"
                    class="group mt-6 block border border-ink bg-bone p-4 transition hover:border-cobalt dark:border-neutral-700 dark:bg-black dark:hover:border-tag"
                >
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="flex items-start gap-3">
                            @if ($product->seller->avatar_url)
                                <img
                                    src="{{ $product->seller->avatar_url }}"
                                    alt="{{ $product->seller->name }}"
                                    class="h-10 w-10 shrink-0 border border-ink object-cover dark:border-neutral-700"
                                >
                            @else
                                <span class="grid h-10 w-10 shrink-0 place-items-center bg-ink font-mono text-xs font-bold text-white dark:bg-white dark:text-black">
                                    {{ $sellerInitials ?: 'U' }}
                                </span>
                            @endif

                            <div>
                                <p class="font-mono text-[10px] uppercase tracking-[.18em] text-neutral-500">
                                    Penjual
                                </p>
                                <p class="mt-0.5 text-sm font-bold group-hover:underline">
                                    {{ $product->seller->name }}
                                    @if ($product->seller->username)
                                        <span class="font-mono text-xs font-normal text-neutral-500">({{ '@' . $product->seller->username }})</span>
                                    @endif
                                </p>

                                @if ($product->seller->faculty || $product->seller->study_program)
                                    <p class="mt-0.5 font-mono text-xs text-neutral-500">
                                        {{ collect([$product->seller->faculty, $product->seller->study_program])->filter()->implode(' · ') }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if ($product->seller->isUnesaVerified())
                            <x-unesa-badge size="xs" />
                        @else
                            <span class="inline-flex items-center border border-neutral-400 px-2 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-neutral-600 dark:border-neutral-700 dark:text-neutral-300">
                                Akun Umum
                            </span>
                        @endif
                    </div>

                    @if (! empty($product->seller->bio))
                        <p class="mt-2.5 line-clamp-2 border-t border-dashed border-neutral-300 pt-2 text-xs text-neutral-600 dark:border-neutral-800 dark:text-neutral-400">
                            {{ $product->seller->bio }}
                        </p>
                    @endif

                    <div class="mt-2.5 flex items-center justify-end font-mono text-[11px] font-semibold uppercase tracking-wider text-cobalt group-hover:underline dark:text-tag">
                        Lihat Profil & Semua Barang Penjual &rarr;
                    </div>
                </a>
            </div>

            {{-- Tombol Transaksi & Kontrol Pemilik --}}
            <div class="mt-6">
                @if ($product->isSold())
                    <div class="border border-red-600 bg-red-600/10 px-4 py-3 font-mono text-xs text-red-600 dark:text-red-400">
                        {{ $product->sold_info ?? 'Barang ini sudah terjual.' }}
                    </div>
                @elseif (auth()->id() === $product->user_id)
                    <div class="border border-dashed border-neutral-400 px-4 py-3 text-center font-mono text-xs text-neutral-500 dark:border-neutral-700">
                        Ini adalah barang jualanmu sendiri.
                    </div>
                @else
                    @auth
                        @if (auth()->user()->hasVerifiedOtp())
                            <div class="grid gap-2.5 {{ $product->whatsapp_chat_url ? 'sm:grid-cols-2' : 'grid-cols-1' }}">
                                {{-- Tombol 1: Chat langsung di Web --}}
                                <form action="{{ route('chat.start', $product) }}" method="POST">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="inline-flex h-12 w-full items-center justify-center gap-2 bg-ink px-4 font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:-translate-y-0.5 hover:bg-cobalt dark:bg-tag dark:text-black dark:hover:opacity-90"
                                    >
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 shrink-0">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                        </svg>
                                        Chat di Web
                                    </button>
                                </form>

                                {{-- Tombol 2: Chat via WhatsApp (tercatat otomatis per user) --}}
                                @if ($product->whatsapp_chat_url)
                                    <a
                                        href="{{ route('products.whatsapp', $product) }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="inline-flex h-12 w-full items-center justify-center gap-2 border border-ink bg-white px-4 font-mono text-xs font-semibold uppercase tracking-wider text-ink transition hover:-translate-y-0.5 hover:border-emerald-600 hover:bg-emerald-600 hover:text-white dark:border-neutral-600 dark:bg-neutral-900 dark:text-white dark:hover:border-emerald-500 dark:hover:bg-emerald-600"
                                    >
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 shrink-0">
                                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                                        </svg>
                                        Chat via WhatsApp
                                    </a>
                                @endif
                            </div>

                            <p class="mt-2 text-center font-mono text-[11px] text-neutral-500">
                                Disarankan bertemu langsung (COD) di area kampus sebelum membayar.
                            </p>
                        @else
                            <a
                                href="{{ route('otp.notice') }}"
                                class="inline-flex h-12 w-full items-center justify-center gap-2 border border-amber-500 bg-amber-500/15 font-mono text-xs font-semibold uppercase tracking-wider text-amber-700 transition hover:bg-amber-500 hover:text-black dark:text-amber-300"
                            >
                                Verifikasi OTP untuk Chat & Transaksi
                            </a>
                        @endif
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex h-12 w-full items-center justify-center gap-2 bg-ink font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:-translate-y-0.5 dark:bg-tag dark:text-black"
                        >
                            Masuk untuk Chat & Transaksi
                        </a>
                        <p class="mt-2 text-center font-mono text-[11px] text-neutral-500">
                            Wajib login untuk menghubungi penjual dan bertransaksi.
                        </p>
                    @endauth
                @endif

                {{-- Kontrol Pemilik / Moderator Barang --}}
                @if (auth()->user()?->can('update', $product) || auth()->user()?->can('delete', $product))
                    <div class="mt-5 border-t border-dashed border-neutral-300 pt-4 font-mono text-xs dark:border-neutral-800">
                        @if (auth()->id() !== $product->user_id)
                            <p class="mb-2.5 text-[10px] font-semibold uppercase tracking-[.18em] text-amber-600 dark:text-tag">
                                Kontrol {{ strtoupper(auth()->user()->role) }} · Barang Milik {{ '@' . ($product->seller->username ?? 'user') }}
                            </p>
                        @endif

                        <div class="grid grid-cols-2 gap-3">
                            @can('update', $product)
                                <a
                                    href="{{ route('products.edit', $product) }}"
                                    class="inline-flex h-10 items-center justify-center border border-ink font-semibold uppercase tracking-wider transition hover:bg-ink hover:text-white dark:border-neutral-600 dark:hover:bg-white dark:hover:text-black"
                                >
                                    Edit Barang
                                </a>
                            @endcan

                            @can('delete', $product)
                                <button
                                    type="button"
                                    onclick="openDeleteModal('{{ route('products.destroy', $product) }}', '{{ addslashes($product->title) }}', {{ auth()->id() !== $product->user_id ? 'true' : 'false' }})"
                                    class="inline-flex h-10 items-center justify-center border border-red-600 font-semibold uppercase tracking-wider text-red-600 transition hover:bg-red-600 hover:text-white dark:text-red-400 dark:hover:bg-red-600 dark:hover:text-white"
                                >
                                    Hapus Barang
                                </button>
                            @endcan
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@include('components.delete-modal')
@endsection