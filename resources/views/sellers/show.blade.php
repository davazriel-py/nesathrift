@extends('layouts.app')

@section('title', $seller->name . ' (@' . $seller->username . ') - NesaThrift')

@section('content')
<section class="mx-auto max-w-6xl space-y-8">
    {{-- Navigasi Atas --}}
    <div class="flex items-center justify-between gap-4 font-mono text-xs">
        <a
            href="{{ route('home') }}"
            class="inline-flex items-center gap-2 uppercase tracking-wider text-neutral-600 transition hover:text-ink dark:text-neutral-400 dark:hover:text-tag"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Kembali ke katalog
        </a>

        @if (auth()->id() === $seller->id)
            <a
                href="{{ route('profile.edit') }}"
                class="inline-flex items-center gap-1.5 border border-ink px-3 py-1.5 font-semibold uppercase tracking-wider transition hover:bg-ink hover:text-white dark:border-neutral-700 dark:hover:bg-tag dark:hover:text-black"
            >
                Edit Profil & Bio
            </a>
        @endif
    </div>

    {{-- Banner Khusus Staff jika Akun Penjual Diblokir --}}
    @if ($seller->isBanned())
        <div class="border border-red-600 bg-red-600/10 px-4 py-3 font-mono text-xs text-red-600 dark:text-red-400">
            AKUN INI SEDANG DIBLOKIR · Alasan: {{ $seller->ban_reason }}
        </div>
    @endif

    {{-- Kartu Header Profil Penjual --}}
    <div class="border border-ink bg-white p-6 dark:border-neutral-700 dark:bg-neutral-950 sm:p-8">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex items-start gap-4 sm:gap-5">
                @php
                    $initials = collect(explode(' ', trim($seller->name ?? 'U')))
                        ->filter()
                        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
                        ->take(2)
                        ->implode('');
                @endphp

                @if ($seller->avatar_url)
                    <img
                        src="{{ $seller->avatar_url }}"
                        alt="{{ $seller->name }}"
                        class="h-20 w-20 shrink-0 border border-ink object-cover dark:border-neutral-700 sm:h-24 sm:w-24"
                    >
                @else
                    <div class="grid h-20 w-20 shrink-0 place-items-center bg-ink font-mono text-2xl font-bold text-white dark:bg-tag dark:text-black sm:h-24 sm:w-24">
                        {{ $initials ?: 'U' }}
                    </div>
                @endif

                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-black uppercase tracking-tight [font-stretch:75%] sm:text-3xl">
                            {{ $seller->name }}
                        </h1>

                        @if ($seller->isUnesaVerified())
                            <x-unesa-badge size="xs" />
                        @else
                            <span class="inline-flex items-center border border-neutral-400 px-2 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-neutral-600 dark:border-neutral-700 dark:text-neutral-300">
                                Akun Umum
                            </span>
                        @endif

                        @if ($seller->isOwner())
                            <span class="bg-tag px-2 py-0.5 font-mono text-[10px] font-bold uppercase text-black">Owner</span>
                        @elseif ($seller->isAdmin())
                            <span class="border border-ink px-2 py-0.5 font-mono text-[10px] font-bold uppercase dark:border-white">Admin</span>
                        @endif
                    </div>

                    <p class="mt-1 font-mono text-xs text-neutral-500">
                        {{ '@' . $seller->username }}
                        @if ($seller->faculty || $seller->study_program)
                            · {{ collect([$seller->faculty, $seller->study_program])->filter()->implode(' · ') }}
                        @endif
                    </p>

                    @if ($seller->created_at)
                        <p class="mt-0.5 font-mono text-[11px] text-neutral-400">
                            Bergabung sejak {{ $seller->created_at->translatedFormat('F Y') }}
                        </p>
                    @endif

                    {{-- Bio Penjual --}}
                    @if (! empty($seller->bio))
                        <div class="mt-4 border-l-2 border-tag pl-3.5 text-sm leading-relaxed text-neutral-700 dark:text-neutral-300">
                            {!! nl2br(e($seller->bio)) !!}
                        </div>
                    @elseif (auth()->id() === $seller->id)
                        <p class="mt-4 font-mono text-xs text-neutral-400">
                            Belum ada bio. <a href="{{ route('profile.edit') }}" class="underline hover:text-ink dark:hover:text-tag">Tambahkan bio</a> agar pembeli lebih percaya.
                        </p>
                    @endif
                </div>
            </div>

            {{-- Ringkasan Statistik Lapak --}}
            <div class="grid shrink-0 grid-cols-3 border border-neutral-300 font-mono dark:border-neutral-800 sm:w-72">
                <div class="border-r border-neutral-300 p-3 text-center dark:border-neutral-800">
                    <span class="block text-[10px] uppercase tracking-wider text-neutral-500">Total</span>
                    <span class="mt-1 block text-xl font-black">{{ $totalCount }}</span>
                </div>
                <div class="border-r border-neutral-300 p-3 text-center dark:border-neutral-800">
                    <span class="block text-[10px] uppercase tracking-wider text-neutral-500">Tersedia</span>
                    <span class="mt-1 block text-xl font-black text-emerald-600 dark:text-emerald-400">{{ $availableCount }}</span>
                </div>
                <div class="p-3 text-center">
                    <span class="block text-[10px] uppercase tracking-wider text-neutral-500">Terjual</span>
                    <span class="mt-1 block text-xl font-black text-neutral-500">{{ $soldCount }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Semua Produk Penjual --}}
    <div>
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-neutral-300 pb-3 dark:border-neutral-800">
            <h2 class="text-xl font-black uppercase tracking-tight [font-stretch:75%]">
                Etalase {{ $seller->name }}
            </h2>

            <div class="flex items-center gap-1.5 font-mono text-xs">
                <a
                    href="{{ route('sellers.show', ['user' => $seller->username]) }}"
                    class="px-3 py-1.5 uppercase transition {{ $tab === 'all' ? 'bg-ink font-semibold text-white dark:bg-tag dark:text-black' : 'border border-neutral-300 hover:border-ink dark:border-neutral-800 dark:hover:border-white' }}"
                >
                    Semua ({{ $totalCount }})
                </a>
                <a
                    href="{{ route('sellers.show', ['user' => $seller->username, 'tab' => 'tersedia']) }}"
                    class="px-3 py-1.5 uppercase transition {{ $tab === 'tersedia' ? 'bg-ink font-semibold text-white dark:bg-tag dark:text-black' : 'border border-neutral-300 hover:border-ink dark:border-neutral-800 dark:hover:border-white' }}"
                >
                    Tersedia ({{ $availableCount }})
                </a>
                <a
                    href="{{ route('sellers.show', ['user' => $seller->username, 'tab' => 'terjual']) }}"
                    class="px-3 py-1.5 uppercase transition {{ $tab === 'terjual' ? 'bg-ink font-semibold text-white dark:bg-tag dark:text-black' : 'border border-neutral-300 hover:border-ink dark:border-neutral-800 dark:hover:border-white' }}"
                >
                    Terjual ({{ $soldCount }})
                </a>
            </div>
        </div>

        @if ($products->isEmpty())
            <div class="border border-dashed border-neutral-300 bg-white p-12 text-center font-mono text-xs text-neutral-500 dark:border-neutral-800 dark:bg-neutral-950">
                Belum ada barang pada kategori ini.
            </div>
        @else
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($products as $item)
                    <a
                        href="{{ route('products.show', $item) }}"
                        class="group flex flex-col border border-neutral-300 bg-white transition hover:-translate-y-0.5 hover:border-ink dark:border-neutral-800 dark:bg-neutral-950 dark:hover:border-tag"
                    >
                        <div class="relative aspect-square overflow-hidden border-b border-neutral-200 bg-stone-200 dark:border-neutral-800 dark:bg-neutral-900">
                            <img
                                src="{{ $item->image_url }}"
                                alt="{{ $item->title }}"
                                loading="lazy"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105 {{ $item->isSold() ? 'opacity-55 grayscale' : '' }}"
                            >

                            @if ($item->usage_duration_label && ! $item->isSold())
                                <span class="absolute left-0 top-0 bg-ink px-2 py-1 font-mono text-[10px] font-semibold uppercase tracking-wider text-white dark:bg-white dark:text-black">
                                    {{ $item->usage_duration_label }}
                                </span>
                            @endif

                            @if ($item->isSold())
                                <div class="absolute inset-0 flex items-center justify-center bg-black/25">
                                    <span class="-rotate-6 border border-white bg-red-600 px-3 py-1 font-mono text-xs font-bold uppercase tracking-[.2em] text-white">
                                        Terjual
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-3.5">
                            <div>
                                <p class="font-mono text-[10px] uppercase tracking-wider text-neutral-500">
                                    {{ $item->category?->name ?? 'Umum' }} · {{ $item->condition_label }}
                                </p>
                                <h3 class="mt-1 line-clamp-2 text-sm font-bold leading-snug group-hover:underline">
                                    {{ $item->title }}
                                </h3>
                            </div>

                            <div class="mt-3">
                                <span class="inline-block -rotate-1 bg-tag px-2 py-0.5 font-mono text-xs font-bold text-black">
                                    {{ $item->formatted_price }}
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection