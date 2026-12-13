@extends('layouts.app')

@section('title', 'NesaThrift - Barang Bekas Kampus')

@section('content')
@php
    $hasActiveFilter = request()->filled('q')
        || request()->filled('category')
        || request()->filled('min_price')
        || request()->filled('max_price');

    $activeCategory = $categories->firstWhere('id', (int) request('category'));
@endphp

<div x-data="{ filterOpen: false }">
    {{-- HERO --}}
    <section class="grid gap-8 border-b border-neutral-300 pb-8 dark:border-neutral-800 lg:grid-cols-[1.25fr_1fr] lg:items-end lg:gap-12">
        <div>
            <p class="animate-fade-up font-mono text-[11px] uppercase tracking-[.2em] text-neutral-500">
                Jual beli barang bekas, kampus & sekitar
            </p>

            <h1 class="mt-4 text-4xl font-black uppercase leading-[.94] tracking-tight [font-stretch:75%] sm:text-6xl lg:text-7xl">
                <span class="block">Barang bekas</span>
                <span class="block">kampus,</span>
                <span class="block">
                    harga
                    <span class="relative inline-block">
                        <span class="absolute inset-0 animate-wipe bg-tag"></span>
                        <span class="relative px-2 text-black">anak kos</span>
                    </span>
                </span>
            </h1>

            <p class="mt-5 max-w-md text-sm leading-relaxed text-neutral-600 dark:text-neutral-400 sm:text-base">
                Temui penjual di area kampus, cek barangnya langsung, bayar saat ketemu. Tanpa ongkir, tanpa biaya admin.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a
                    href="#katalog"
                    class="inline-flex h-11 items-center gap-2 bg-ink px-5 font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:-translate-y-0.5 dark:bg-tag dark:text-black"
                >
                    Lihat barang
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>

                <a
                    href="{{ auth()->check() ? route('products.create') : route('login') }}"
                    class="inline-flex h-11 items-center border border-ink px-5 font-mono text-xs font-semibold uppercase tracking-wider transition hover:bg-ink hover:text-white dark:border-neutral-600 dark:hover:bg-white dark:hover:text-black"
                >
                    Mulai jualan
                </a>
            </div>
        </div>

        {{-- Daftar Harga Terbaru --}}
        <aside class="border border-ink bg-white p-4 dark:border-neutral-700 dark:bg-neutral-950">
            <div class="flex items-center justify-between border-b border-ink pb-2 dark:border-neutral-700">
                <p class="font-mono text-xs font-semibold uppercase tracking-wider">Daftar harga terbaru</p>
                <p class="font-mono text-[11px] text-neutral-500">{{ $totalProducts }} item</p>
            </div>

            @forelse($latestProducts as $item)
                <a
                    href="{{ route('products.show', $item) }}"
                    class="flex w-full items-baseline gap-2 py-2.5 text-left transition hover:underline dark:hover:text-tag"
                >
                    <span class="truncate text-sm font-medium">{{ $item->title ?? $item->name }}</span>
                    <span class="mb-1 min-w-4 flex-1 border-b border-dotted border-neutral-400"></span>
                    <span class="shrink-0 font-mono text-sm font-semibold">
                        Rp {{ number_format($item->price, 0, ',', '.') }}
                    </span>
                </a>
            @empty
                <div class="py-8 text-center">
                    <p class="font-mono text-xs text-neutral-500">Belum ada barang yang dijual.</p>
                </div>
            @endforelse
        </aside>
    </section>

    {{-- TICKER KATEGORI --}}
    @if($categories->isNotEmpty())
        <div class="overflow-hidden border-b border-neutral-300 py-2.5 dark:border-neutral-800">
            <div class="flex w-max animate-marquee items-center gap-6 font-mono text-xs uppercase tracking-[.18em] text-neutral-500 hover:[animation-play-state:paused]">
                @for($repeat = 0; $repeat < 4; $repeat++)
                    @foreach($categories as $category)
                        <span class="flex items-center gap-6">
                            <a
                                href="{{ route('home', ['category' => $category->id]) }}#katalog"
                                class="whitespace-nowrap transition hover:text-ink dark:hover:text-tag"
                            >
                                {{ $category->name }}
                            </a>
                            <span class="text-tag">/</span>
                        </span>
                    @endforeach
                @endfor
            </div>
        </div>
    @endif

    {{-- KATALOG --}}
    <section id="katalog" class="mt-8 scroll-mt-24 lg:grid lg:grid-cols-[16rem_1fr] lg:gap-8">
        {{-- Backdrop Filter Mobile --}}
        <div
            x-show="filterOpen"
            x-cloak
            x-transition.opacity
            @click="filterOpen = false"
            class="fixed inset-0 z-40 bg-black/70 lg:hidden"
        ></div>

        {{-- Sidebar Filter --}}
        <aside
            :class="filterOpen ? 'translate-y-0' : 'translate-y-full lg:translate-y-0'"
            class="fixed inset-x-0 bottom-0 z-50 max-h-[85vh] overflow-y-auto border-t border-ink bg-bone p-5 transition-transform duration-300 dark:border-neutral-700 dark:bg-black lg:sticky lg:top-20 lg:z-10 lg:max-h-none lg:self-start lg:border-0 lg:bg-transparent lg:p-0 lg:dark:bg-transparent"
        >
            <div class="mb-4 flex items-center justify-between border-b border-ink pb-2 dark:border-neutral-700">
                <h2 class="text-2xl font-black uppercase tracking-tight [font-stretch:75%]">Filter</h2>
                <div class="flex items-center gap-3">
                    @if($hasActiveFilter || request()->filled('sort'))
                        <a
                            href="{{ route('home') }}#katalog"
                            class="font-mono text-[11px] uppercase tracking-wider text-neutral-600 underline-offset-2 hover:text-ink hover:underline dark:text-neutral-400 dark:hover:text-tag"
                        >
                            Reset
                        </a>
                    @endif
                    <button type="button" @click="filterOpen = false" class="lg:hidden" aria-label="Tutup filter">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                            <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <form action="{{ route('home') }}#katalog" method="GET" class="space-y-6">
                @if(request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif

                {{-- Kategori --}}
                <fieldset>
                    <legend class="mb-2 font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">Kategori</legend>
                    <div class="space-y-0.5">
                        <a
                            href="{{ route('home', array_filter(request()->except('category', 'page'))) }}#katalog"
                            class="flex w-full items-center justify-between px-3 py-2 text-sm font-medium transition {{ !request('category') ? 'bg-ink text-white dark:bg-tag dark:text-black' : 'hover:bg-black/5 dark:hover:bg-white/10' }}"
                        >
                            <span>Semua</span>
                            <span class="font-mono text-xs opacity-70">{{ $totalProducts }}</span>
                        </a>

                        @foreach($categories as $category)
                            <a
                                href="{{ route('home', array_merge(request()->except('page'), ['category' => $category->id])) }}#katalog"
                                class="flex w-full items-center justify-between px-3 py-2 text-sm font-medium transition {{ (string) request('category') === (string) $category->id ? 'bg-ink text-white dark:bg-tag dark:text-black' : 'hover:bg-black/5 dark:hover:bg-white/10' }}"
                            >
                                <span class="truncate pr-2">{{ $category->name }}</span>
                                <span class="shrink-0 font-mono text-xs opacity-70">{{ $category->products_count ?? 0 }}</span>
                            </a>
                        @endforeach
                    </div>
                </fieldset>

                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                {{-- Rentang Harga --}}
                <fieldset>
                    <legend class="mb-2 font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">Rentang harga</legend>
                    <div class="space-y-2">
                        <label class="flex h-10 w-full items-center border border-neutral-300 bg-white px-2.5 font-mono text-sm focus-within:border-ink dark:border-neutral-800 dark:bg-neutral-950 dark:focus-within:border-tag">
                            <span class="mr-2 text-xs text-neutral-400">Rp</span>
                            <input
                                type="text"
                                inputmode="numeric"
                                pattern="[0-9]*"
                                name="min_price"
                                value="{{ request('min_price') }}"
                                placeholder="Harga minimal"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                class="w-full min-w-0 bg-transparent outline-none placeholder:text-neutral-400"
                            >
                        </label>

                        <label class="flex h-10 w-full items-center border border-neutral-300 bg-white px-2.5 font-mono text-sm focus-within:border-ink dark:border-neutral-800 dark:bg-neutral-950 dark:focus-within:border-tag">
                            <span class="mr-2 text-xs text-neutral-400">Rp</span>
                            <input
                                type="text"
                                inputmode="numeric"
                                pattern="[0-9]*"
                                name="max_price"
                                value="{{ request('max_price') }}"
                                placeholder="Harga maksimal"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                class="w-full min-w-0 bg-transparent outline-none placeholder:text-neutral-400"
                            >
                        </label>
                    </div>
                </fieldset>

                {{-- Urutkan --}}
                <fieldset>
                    <legend class="mb-2 font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">Urutkan</legend>
                    <select
                        name="sort"
                        class="h-10 w-full border border-neutral-300 bg-white px-2.5 text-sm outline-none focus:border-ink dark:border-neutral-800 dark:bg-neutral-950 dark:focus:border-tag"
                    >
                        <option value="newest" @selected(request('sort', 'newest') === 'newest')>Terbaru</option>
                        <option value="cheap" @selected(request('sort') === 'cheap')>Harga termurah</option>
                        <option value="expensive" @selected(request('sort') === 'expensive')>Harga termahal</option>
                    </select>
                </fieldset>

                <button
                    type="submit"
                    class="h-11 w-full bg-ink font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:opacity-90 dark:bg-tag dark:text-black"
                >
                    Terapkan Filter
                </button>
            </form>
        </aside>

        {{-- Grid Produk --}}
        <div class="mt-4 lg:mt-0">
            <div class="mb-4 flex items-end justify-between gap-3 border-b border-ink pb-2 dark:border-neutral-700">
                <div>
                    <h2 class="text-3xl font-black uppercase leading-none tracking-tight [font-stretch:75%] sm:text-4xl">
                        Barang terbaru
                    </h2>
                    <p class="mt-1 font-mono text-xs text-neutral-500">
                        {{ $products->total() }} barang
                        @if($activeCategory)
                            di {{ $activeCategory->name }}
                        @endif
                        @if(request('q'))
                            untuk "{{ request('q') }}"
                        @endif
                    </p>
                </div>

                <button
                    type="button"
                    @click="filterOpen = true"
                    class="inline-flex h-10 shrink-0 items-center gap-2 border border-ink px-3 font-mono text-xs font-semibold uppercase tracking-wider dark:border-neutral-600 lg:hidden"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/>
                    </svg>
                    Filter
                </button>
            </div>

            @if($products->isNotEmpty())
                <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach($products as $product)
                        @php
                            $productTitle = $product->title ?? $product->name;
                            $usageLabel = $product->usage_duration_label ?? $product->usage_duration ?? null;
                            $imageUrl = $product->image_url
                                ?? ($product->image_path
                                    ? (str_starts_with($product->image_path, 'http')
                                        ? $product->image_path
                                        : asset('storage/' . ltrim($product->image_path, '/')))
                                    : null);
                            $sellerHandle = $product->seller?->username ?? $product->seller?->name ?? 'penjual';
                        @endphp

                        <article class="group border bg-white transition-colors duration-200 dark:bg-neutral-950 {{ $product->isBoosted() ? 'border-ink ring-1 ring-ink dark:border-tag dark:ring-tag' : 'border-neutral-300 hover:border-ink dark:border-neutral-800 dark:hover:border-tag' }}">
                            <a href="{{ route('products.show', $product) }}" class="block">
                                <div class="relative aspect-square overflow-hidden bg-stone-200 dark:bg-neutral-900">
                                    @if($imageUrl)
                                        <img
                                            src="{{ $imageUrl }}"
                                            alt="{{ $productTitle }}"
                                            loading="lazy"
                                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                        >
                                    @else
                                        <div class="absolute inset-0 bg-[repeating-linear-gradient(135deg,transparent_0_10px,rgba(0,0,0,.06)_10px_11px)] dark:bg-[repeating-linear-gradient(135deg,transparent_0_10px,rgba(255,255,255,.06)_10px_11px)]"></div>
                                        <div class="absolute inset-0 grid place-items-center text-neutral-400 dark:text-neutral-700">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="h-10 w-10">
                                                <rect x="3" y="3" width="18" height="18"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/>
                                            </svg>
                                        </div>
                                    @endif

                                    @if(!empty($usageLabel))
                                        <span class="absolute left-0 top-0 max-w-[85%] truncate bg-ink px-2 py-1 font-mono text-[10px] font-medium uppercase tracking-wider text-white dark:bg-white dark:text-black">
                                            {{ $usageLabel }}
                                        </span>
                                    @endif

                                    @if($product->isBoosted())
                                        <span class="absolute right-0 top-0 bg-cobalt px-2 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-white dark:bg-tag dark:text-black">
                                            ★ Boost
                                        </span>
                                    @endif

                                    <span class="absolute bottom-2 left-2 max-w-[calc(100%-1rem)] origin-top-left -rotate-2 truncate bg-tag px-2 py-1 font-mono text-xs font-semibold text-black group-hover:animate-swing sm:text-sm">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="p-3">
                                    <p class="truncate font-mono text-[10px] uppercase tracking-[.16em] text-neutral-500 dark:text-neutral-400">
                                        {{ $product->category->name ?? 'Umum' }}
                                    </p>
                                    <h3 class="mt-1 line-clamp-2 min-h-[2.4rem] text-sm font-semibold leading-tight">
                                        {{ $productTitle }}
                                    </h3>
                                    <div class="mt-3 flex items-center justify-between gap-2 border-t border-dashed border-neutral-300 pt-2 font-mono text-[11px] text-neutral-500 dark:border-neutral-800">
                                        <span class="flex min-w-0 items-center gap-1">
                                            <span class="truncate">{{ '@' . $sellerHandle }}</span>
                                            @if($product->seller?->isUnesaVerified())
                                                <span title="Terverifikasi Mahasiswa UNESA" class="inline-flex h-3.5 w-3.5 shrink-0 items-center justify-center bg-cobalt text-white dark:bg-tag dark:text-black">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="h-2.5 w-2.5">
                                                        <path d="M20 6 9 17l-5-5"/>
                                                    </svg>
                                                </span>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>

                @if($products->hasPages())
                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @endif
            @else
                <div class="border border-dashed border-neutral-400 px-6 py-16 text-center dark:border-neutral-700">
                    @if($hasActiveFilter)
                        <p class="text-2xl font-black uppercase tracking-tight [font-stretch:75%] sm:text-3xl">
                            Belum ada yang cocok
                        </p>
                        <p class="mt-1 text-sm text-neutral-500">
                            Coba ubah kata kunci atau reset filter pencarian.
                        </p>
                        <a
                            href="{{ route('home') }}#katalog"
                            class="mt-4 inline-flex h-10 items-center bg-ink px-5 font-mono text-xs font-semibold uppercase tracking-wider text-white dark:bg-tag dark:text-black"
                        >
                            Reset filter
                        </a>
                    @else
                        <p class="text-2xl font-black uppercase tracking-tight [font-stretch:75%] sm:text-3xl">
                            Belum ada barang tersedia
                        </p>
                        <p class="mt-1 text-sm text-neutral-500">
                            Katalog masih kosong. Barang yang dijual akan muncul di sini.
                        </p>
                        <a
                            href="{{ auth()->check() ? route('products.create') : route('login') }}"
                            class="mt-4 inline-flex h-10 items-center bg-ink px-5 font-mono text-xs font-semibold uppercase tracking-wider text-white dark:bg-tag dark:text-black"
                        >
                            Mulai jualan
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </section>
</div>
@endsection