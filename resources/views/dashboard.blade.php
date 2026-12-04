@extends('layouts.app')

@section('title', 'Dashboard - NesaThrift')

@section('content')
<section class="space-y-8">
    {{-- Header Dashboard --}}
    <div class="flex flex-col justify-between gap-4 border-b border-ink pb-6 dark:border-neutral-700 sm:flex-row sm:items-end">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[.2em] text-neutral-500">
                Panel Penjual
            </p>

            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h1 class="text-3xl font-black uppercase leading-none tracking-tight [font-stretch:75%] sm:text-5xl">
                    {{ auth()->user()->name }}
                </h1>

                @if (auth()->user()->isUnesaVerified())
                    <x-unesa-badge size="xs" />
                @else
                    <span class="inline-flex items-center border border-neutral-400 px-2 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-neutral-600 dark:border-neutral-700 dark:text-neutral-300">
                        Akun Umum
                    </span>
                @endif
            </div>

            <p class="mt-2 font-mono text-xs text-neutral-500">
                {{ '@' . auth()->user()->username }}
                @if (auth()->user()->study_program)
                    · {{ auth()->user()->study_program }}
                @endif
            </p>
        </div>

        <a
            href="{{ route('products.create') }}"
            class="inline-flex h-11 shrink-0 items-center justify-center gap-2 bg-ink px-5 font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:-translate-y-0.5 dark:bg-tag dark:text-black"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Jual Barang
        </a>
    </div>

    {{-- Ringkasan Statistik --}}
    <div class="grid divide-y divide-ink border border-ink bg-white dark:divide-neutral-700 dark:border-neutral-700 dark:bg-neutral-950 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
        <div class="p-5">
            <p class="font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">
                Barang Aktif
            </p>
            <p class="mt-2 font-mono text-3xl font-bold text-ink dark:text-tag">
                {{ $activeCount }}
            </p>
        </div>

        <div class="p-5">
            <p class="font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">
                Barang Terjual
            </p>
            <p class="mt-2 font-mono text-3xl font-bold">
                {{ $soldCount }}
            </p>
        </div>

        <div class="p-5">
            <p class="font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">
                Total Pendapatan
            </p>
            <p class="mt-2 font-mono text-2xl font-bold sm:text-3xl">
                Rp {{ number_format($revenue, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Daftar Barang Saya --}}
    <div>
        <div class="mb-4 flex items-end justify-between gap-3 border-b border-ink pb-2 dark:border-neutral-700">
            <div>
                <h2 class="text-2xl font-black uppercase leading-none tracking-tight [font-stretch:75%] sm:text-3xl">
                    Barang Saya
                </h2>
                <p class="mt-1 font-mono text-xs text-neutral-500">
                    {{ $products->total() }} barang terdaftar di lapakmu
                </p>
            </div>
        </div>

        @if ($products->isNotEmpty())
            <div class="space-y-3">
                @foreach ($products as $product)
                    <article class="flex flex-col justify-between gap-4 border border-neutral-300 bg-white p-3.5 transition-colors hover:border-ink dark:border-neutral-800 dark:bg-neutral-950 dark:hover:border-tag sm:flex-row sm:items-center">
                        <div class="flex min-w-0 items-start gap-3.5 sm:items-center">
                            <a href="{{ route('products.show', $product) }}" class="relative h-20 w-20 shrink-0 overflow-hidden border border-neutral-300 bg-stone-200 dark:border-neutral-800 dark:bg-neutral-900 sm:h-24 sm:w-24">
                                <img
                                    src="{{ $product->image_url }}"
                                    alt="{{ $product->title }}"
                                    class="h-full w-full object-cover {{ $product->isSold() ? 'opacity-50 grayscale' : '' }}"
                                >
                            </a>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2 font-mono text-[10px] uppercase tracking-wider">
                                    <span class="text-neutral-600 dark:text-tag">{{ $product->category->name }}</span>

                                    @if ($product->isSold())
                                        <span class="bg-red-600 px-1.5 py-0.5 font-semibold text-white">
                                            Terjual
                                        </span>
                                    @else
                                        <span class="bg-tag px-1.5 py-0.5 font-semibold text-black">
                                            Tersedia
                                        </span>
                                    @endif
                                </div>

                                <h3 class="mt-1 truncate text-base font-bold">
                                    <a href="{{ route('products.show', $product) }}" class="hover:underline">
                                        {{ $product->title }}
                                    </a>
                                </h3>

                                <p class="mt-0.5 font-mono text-sm font-semibold">
                                    {{ $product->formatted_price }}
                                </p>

                                <p class="mt-1 truncate font-mono text-[11px] text-neutral-500">
                                    {{ $product->condition_label }} · {{ $product->usage_duration_label ?? 'Durasi tidak dicantumkan' }}
                                </p>
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex shrink-0 items-center gap-2 border-t border-dashed border-neutral-300 pt-3 font-mono text-xs dark:border-neutral-800 sm:border-t-0 sm:pt-0">
                            <a
                                href="{{ route('products.show', $product) }}"
                                class="inline-flex h-9 flex-1 items-center justify-center border border-neutral-300 px-3 font-semibold uppercase tracking-wider transition hover:border-ink dark:border-neutral-700 dark:hover:border-white sm:flex-initial"
                            >
                                Lihat
                            </a>

                            @can('update', $product)
                                <a
                                    href="{{ route('products.edit', $product) }}"
                                    class="inline-flex h-9 flex-1 items-center justify-center border border-ink bg-ink px-3 font-semibold uppercase tracking-wider text-white transition hover:opacity-90 dark:border-tag dark:bg-tag dark:text-black sm:flex-initial"
                                >
                                    Edit
                                </a>
                            @endcan

                            @can('delete', $product)
                                <button
                                    type="button"
                                    onclick="openDeleteModal('{{ route('products.destroy', $product) }}', '{{ addslashes($product->title) }}')"
                                    class="inline-flex h-9 flex-1 items-center justify-center border border-red-600 px-3 font-semibold uppercase tracking-wider text-red-600 transition hover:bg-red-600 hover:text-white dark:text-red-400 dark:hover:bg-red-600 dark:hover:text-white sm:flex-initial"
                                >
                                    Hapus
                                </button>
                            @endcan
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($products->hasPages())
                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            @endif
        @else
            <div class="border border-dashed border-neutral-400 px-6 py-14 text-center dark:border-neutral-700">
                <p class="text-2xl font-black uppercase tracking-tight [font-stretch:75%]">
                    Lapakmu masih kosong
                </p>
                <p class="mt-1 text-sm text-neutral-500">
                    Mulai unggah barang bekas yang sudah tidak terpakai untuk dijual COD di kampus.
                </p>
                <a
                    href="{{ route('products.create') }}"
                    class="mt-5 inline-flex h-10 items-center bg-ink px-5 font-mono text-xs font-semibold uppercase tracking-wider text-white dark:bg-tag dark:text-black"
                >
                    + Jual barang pertamamu
                </a>
            </div>
        @endif
    </div>
</section>

@include('components.delete-modal')
@endsection