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
    <section id="katalog" class="mt-8 scroll-mt-24 lg:grid lg:grid-cols-[16rem_1fr] lg:items-start lg:gap-8">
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
            id="catalog-filter-sidebar"
            :class="filterOpen ? 'translate-y-0' : 'translate-y-full lg:translate-y-0'"
            class="fixed inset-x-0 bottom-0 z-50 max-h-[85vh] overflow-y-auto border-t border-ink bg-bone p-5 transition-transform duration-300 dark:border-neutral-700 dark:bg-black lg:sticky lg:top-20 lg:z-10 lg:max-h-none lg:self-start lg:overflow-visible lg:border-0 lg:bg-transparent lg:p-0 lg:dark:bg-transparent"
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
                <div
                    id="catalog-grid"
                    data-next-url="{{ $products->nextPageUrl() }}"
                    data-total="{{ $products->total() }}"
                    class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3 xl:grid-cols-4"
                >
                    @include('products._product_cards', ['products' => $products])
                </div>

                <div id="infinite-scroll-status" class="mt-8">
                    @if($products->hasMorePages())
                        <div
                            id="infinite-sentinel"
                            class="border border-dashed border-neutral-300 px-4 py-3 text-center font-mono text-xs uppercase tracking-[.16em] text-neutral-500 dark:border-neutral-800"
                        >
                            Scroll untuk memuat barang lainnya...
                        </div>
                    @else
                        <div class="border-t border-dashed border-neutral-300 pt-4 text-center font-mono text-xs uppercase tracking-[.16em] text-neutral-500 dark:border-neutral-800">
                            Semua barang ({{ $products->total() }}) sudah ditampilkan
                        </div>
                    @endif

                    <noscript class="mt-4 block">
                        {{ $products->withQueryString()->links() }}
                    </noscript>
                </div>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Independent Sidebar Scroll on Hover + Sticky Lock on Right Scroll
    const katalogSection = document.getElementById('katalog');
    const sidebar = document.getElementById('catalog-filter-sidebar');

    if (katalogSection && sidebar) {
        const TOP_OFFSET = 80;     // 5rem (lg:top-20)
        const BOTTOM_OFFSET = 24;  // jarak aman dari bawah layar
        let currentTop = TOP_OFFSET;

        const getMinTop = () => {
            const available = window.innerHeight - sidebar.offsetHeight - BOTTOM_OFFSET;
            return Math.min(TOP_OFFSET, available);
        };

        const applyTop = (nextTop) => {
            const minTop = getMinTop();
            currentTop = Math.min(TOP_OFFSET, Math.max(minTop, nextTop));
            sidebar.style.top = window.innerWidth >= 1024 ? `${currentTop}px` : '';
        };

        // Saat kursor berada di atas panel Filter kiri, scroll hanya menggeser Filter sampai mentok
        sidebar.addEventListener('wheel', (e) => {
            if (window.innerWidth < 1024) return;

            const minTop = getMinTop();
            if (minTop >= TOP_OFFSET) return; // Filter sudah muat penuh di layar

            const deltaY = e.deltaMode === 1 ? e.deltaY * 16 : e.deltaY;
            const targetTop = Math.min(TOP_OFFSET, Math.max(minTop, currentTop - deltaY));

            // Jika belum mentok atas/bawah, tahan scroll halaman kanan dan geser panel kiri saja
            if (Math.abs(targetTop - currentTop) > 0.5) {
                e.preventDefault();
                applyTop(targetTop);
            }
        }, { passive: false });

        // Saat halaman utama (kanan) di-scroll, kiri tetap diam di posisinya;
        // hanya reset kembali ke TOP_OFFSET jika user scroll naik sampai ke atas Hero
        window.addEventListener('scroll', () => {
            if (window.innerWidth < 1024) return;

            const katalogTop = katalogSection.getBoundingClientRect().top;
            if (katalogTop > TOP_OFFSET && currentTop !== TOP_OFFSET) {
                applyTop(TOP_OFFSET);
            }
        }, { passive: true });

        window.addEventListener('resize', () => {
            applyTop(currentTop);
        }, { passive: true });

        applyTop(TOP_OFFSET);
    }

    // 2. Infinite Scroll Katalog
    const grid = document.getElementById('catalog-grid');
    const statusBox = document.getElementById('infinite-scroll-status');
    if (!grid || !statusBox) return;

    let nextUrl = grid.dataset.nextUrl || '';
    const totalItems = grid.dataset.total || '';
    let isFetching = false;
    let observer = null;

    const renderFinishedState = () => {
        statusBox.innerHTML = `
            <div class="border-t border-dashed border-neutral-300 pt-4 text-center font-mono text-xs uppercase tracking-[.16em] text-neutral-500 dark:border-neutral-800">
                Semua barang (${totalItems}) sudah ditampilkan
            </div>
        `;
        if (observer) {
            observer.disconnect();
        }
    };

    const loadNextPage = async () => {
        if (!nextUrl || isFetching) return;
        isFetching = true;

        const sentinel = document.getElementById('infinite-sentinel');
        if (sentinel) {
            sentinel.textContent = 'Memuat barang lainnya...';
        }

        try {
            const requestUrl = new URL(nextUrl, window.location.origin);
            requestUrl.searchParams.set('ajax', '1');

            const response = await fetch(requestUrl.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            const data = await response.json();

            if (data.html) {
                grid.insertAdjacentHTML('beforeend', data.html);
            }

            const cleanUrl = new URL(nextUrl, window.location.origin);
            cleanUrl.searchParams.delete('ajax');
            window.history.replaceState({}, '', cleanUrl.pathname + cleanUrl.search + window.location.hash);

            nextUrl = data.next_url || '';

            if (!nextUrl) {
                renderFinishedState();
            } else if (sentinel) {
                sentinel.textContent = 'Scroll untuk memuat barang lainnya...';
            }
        } catch (error) {
            statusBox.innerHTML = `
                <div class="text-center">
                    <button
                        type="button"
                        id="retry-infinite-load"
                        class="inline-flex h-10 items-center border border-ink bg-tag px-5 font-mono text-xs font-bold uppercase tracking-wider text-black transition hover:-translate-y-0.5"
                    >
                        Gagal memuat — coba lagi
                    </button>
                </div>
            `;
            document.getElementById('retry-infinite-load')?.addEventListener('click', () => {
                isFetching = false;
                statusBox.innerHTML = `
                    <div id="infinite-sentinel" class="border border-dashed border-neutral-300 px-4 py-3 text-center font-mono text-xs uppercase tracking-[.16em] text-neutral-500 dark:border-neutral-800">
                        Memuat barang lainnya...
                    </div>
                `;
                observeSentinel();
                loadNextPage();
            }, { once: true });
        } finally {
            isFetching = false;
        }
    };

    const observeSentinel = () => {
        const sentinel = document.getElementById('infinite-sentinel');
        if (!sentinel || !nextUrl) return;

        if (!('IntersectionObserver' in window)) {
            window.addEventListener('scroll', () => {
                const nearBottom = window.innerHeight + window.scrollY >= document.body.offsetHeight - 350;
                if (nearBottom) loadNextPage();
            }, { passive: true });
            return;
        }

        observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    loadNextPage();
                }
            });
        }, {
            rootMargin: '250px 0px',
        });

        observer.observe(sentinel);
    };

    if (nextUrl) {
        observeSentinel();
    }
});
</script>
@endpush