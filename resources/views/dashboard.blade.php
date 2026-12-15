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
                    @php
                        $buyersPayload = $product->potentialBuyers()->map(fn ($item) => [
                            'id'           => $item['user']->id,
                            'name'         => $item['user']->name,
                            'username'     => $item['user']->username,
                            'avatar_url'   => $item['user']->avatar_url,
                            'source_label' => $item['source_label'],
                        ])->values();
                    @endphp

                    <article class="flex flex-col justify-between gap-4 border border-neutral-300 bg-white p-3.5 transition-colors hover:border-ink dark:border-neutral-800 dark:bg-neutral-950 dark:hover:border-tag lg:flex-row lg:items-center">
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

                                    @if ($product->isBoosted() && !$product->isSold())
                                        <span class="bg-cobalt px-1.5 py-0.5 font-semibold text-white dark:bg-white dark:text-black">
                                            Boost s/d {{ $product->boosted_until->translatedFormat('d M H:i') }}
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
                                    @if ($product->isSold() &&$product->formatted_sold_price && $product->sold_price !==$product->price)
                                        <span class="text-xs font-normal text-neutral-500">(Deal: {{ $product->formatted_sold_price }})</span>
                                    @endif
                                </p>

                                @if ($product->isSold())
                                    <p class="mt-1 truncate font-mono text-[11px] font-medium text-red-600 dark:text-red-400">
                                        {{ $product->sold_info }}
                                    </p>
                                @else
                                    <p class="mt-1 truncate font-mono text-[11px] text-neutral-500">
                                        {{ $product->condition_label }} · {{$product->usage_duration_label ?? 'Durasi tidak dicantumkan' }}
                                        @if ($buyersPayload->isNotEmpty())
                                            · <span class="text-ink dark:text-tag">{{ $buyersPayload->count() }} peminat</span>
                                        @endif
                                    </p>
                                @endif
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex flex-wrap shrink-0 items-center gap-2 border-t border-dashed border-neutral-300 pt-3 font-mono text-xs dark:border-neutral-800 lg:border-t-0 lg:pt-0">
                            <a
                                href="{{ route('products.show', $product) }}"
                                class="inline-flex h-9 items-center justify-center border border-neutral-300 px-3 font-semibold uppercase tracking-wider transition hover:border-ink dark:border-neutral-700 dark:hover:border-white"
                            >
                                Lihat
                            </a>

                            @can('update', $product)
                                @if (! $product->isSold())
                                    <button
                                        type="button"
                                        data-url="{{ route('products.mark-sold', $product) }}"
                                        data-title="{{ $product->title }}"
                                        data-price="{{ $product->price }}"
                                        data-buyers='@json($buyersPayload)'
                                        onclick="openSoldModal(this)"
                                        class="inline-flex h-9 items-center justify-center border border-emerald-600 bg-emerald-600 px-3 font-semibold uppercase tracking-wider text-white transition hover:bg-emerald-700"
                                    >
                                        Tandai Terjual
                                    </button>

                                    <button
                                        type="button"
                                        onclick="openBoostModal('{{ route('products.boost', $product) }}', '{{ addslashes($product->title) }}')"
                                        class="inline-flex h-9 items-center justify-center border border-cobalt bg-cobalt px-3 font-semibold uppercase tracking-wider text-white transition hover:opacity-90 dark:border-white dark:bg-white dark:text-black"
                                    >
                                        {{ $product->isBoosted() ? 'Perpanjang Boost' : 'Boost' }}
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        data-url="{{ route('products.mark-available', $product) }}"
                                        data-title="{{ $product->title }}"
                                        onclick="openUnsoldModal(this)"
                                        class="inline-flex h-9 items-center justify-center border border-amber-600 px-3 font-semibold uppercase tracking-wider text-amber-700 transition hover:bg-amber-600 hover:text-white dark:border-amber-400 dark:text-amber-300 dark:hover:bg-amber-500 dark:hover:text-black"
                                    >
                                        Batal Terjual
                                    </button>
                                @endif

                                <a
                                    href="{{ route('products.edit', $product) }}"
                                    class="inline-flex h-9 items-center justify-center border border-ink bg-ink px-3 font-semibold uppercase tracking-wider text-white transition hover:opacity-90 dark:border-tag dark:bg-tag dark:text-black"
                                >
                                    Edit
                                </a>
                            @endcan

                            @can('delete', $product)
                                <button
                                    type="button"
                                    onclick="openDeleteModal('{{ route('products.destroy', $product) }}', '{{ addslashes($product->title) }}')"
                                    class="inline-flex h-9 items-center justify-center border border-red-600 px-3 font-semibold uppercase tracking-wider text-red-600 transition hover:bg-red-600 hover:text-white dark:text-red-400 dark:hover:bg-red-600 dark:hover:text-white"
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

{{-- Modal Tandai Barang Terjual (Ala FB Marketplace) --}}
<div id="sold-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4">
    <form
        id="sold-modal-form"
        method="POST"
        class="w-full max-w-md border border-ink bg-white p-6 shadow-2xl dark:border-neutral-700 dark:bg-neutral-950"
    >
        @csrf

        <div class="flex items-start justify-between border-b border-ink pb-3 dark:border-neutral-700">
            <div>
                <p class="font-mono text-[10px] uppercase tracking-[.2em] text-emerald-600 dark:text-emerald-400">
                    Konfirmasi Transaksi
                </p>
                <h3 class="mt-1 text-xl font-black uppercase tracking-tight [font-stretch:75%]">
                    Tandai Barang Terjual
                </h3>
            </div>
            <button
                type="button"
                onclick="closeSoldModal()"
                aria-label="Tutup modal"
                class="font-mono text-sm text-neutral-500 hover:text-ink dark:hover:text-white"
            >
                ✕
            </button>
        </div>

        <p class="mt-3 text-sm text-neutral-600 dark:text-neutral-400">
            Siapa yang membeli <strong id="sold-product-title" class="text-ink dark:text-white"></strong>?
        </p>

        {{-- Daftar Calon Pembeli (Gabungan Chat Web & Klik WA tanpa duplikat) --}}
        <div class="mt-4">
            <label class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-wider text-neutral-500">
                Pilih Pembeli
            </label>

            <div id="sold-buyers-list" class="max-h-56 space-y-2 overflow-y-auto pr-1"></div>
        </div>

        {{-- HargaDeal Terjual --}}
        <div class="mt-4">
            <label for="sold-price-input" class="mb-1.5 block font-mono text-[11px] font-semibold uppercase tracking-wider text-neutral-500">
                Harga Terjual (Rp)
            </label>
            <input
                id="sold-price-input"
                type="text"
                name="sold_price"
                inputmode="numeric"
                required
                class="h-10 w-full border border-neutral-300 bg-white px-3 font-mono text-sm outline-none focus:border-ink dark:border-neutral-700 dark:bg-black dark:focus:border-tag"
            >
            <p class="mt-1 font-mono text-[10px] text-neutral-500">
                Otomatis ditambahkan ke statistik total pendapatanmu.
            </p>
        </div>

        <div class="mt-5 grid grid-cols-2 gap-3 border-t border-dashed border-neutral-300 pt-4 font-mono text-xs dark:border-neutral-800">
            <button
                type="button"
                onclick="closeSoldModal()"
                class="h-10 border border-neutral-300 font-semibold uppercase tracking-wider hover:border-ink dark:border-neutral-700 dark:hover:border-white"
            >
                Batal
            </button>
            <button
                type="submit"
                class="h-10 bg-emerald-600 font-semibold uppercase tracking-wider text-white transition hover:bg-emerald-700"
            >
                Konfirmasi Terjual
            </button>
        </div>
    </form>
</div>

{{-- Modal Batalkan Status Terjual --}}
<div id="unsold-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4">
    <form
        id="unsold-modal-form"
        method="POST"
        class="w-full max-w-sm border border-ink bg-white p-6 shadow-2xl dark:border-neutral-700 dark:bg-neutral-950"
    >
        @csrf

        <div class="flex items-center justify-between border-b border-ink pb-3 dark:border-neutral-700">
            <span class="bg-tag px-2 py-0.5 font-mono text-[10px] font-bold uppercase tracking-widest text-black">
                Konfirmasi
            </span>
            <button
                type="button"
                onclick="closeUnsoldModal()"
                aria-label="Tutup modal"
                class="font-mono text-sm text-neutral-500 hover:text-ink dark:hover:text-white"
            >
                ✕
            </button>
        </div>

        <h3 class="mt-4 text-2xl font-black uppercase leading-none tracking-tight [font-stretch:75%]">
            Jual Lagi Barang?
        </h3>
        <p class="mt-2.5 text-sm leading-relaxed text-neutral-600 dark:text-neutral-400">
            Kembalikan <strong id="unsold-product-title" class="font-mono text-ink dark:text-tag"></strong> menjadi tersedia di katalog publik?
        </p>

        <div class="mt-6 grid grid-cols-2 gap-3 border-t border-dashed border-neutral-300 pt-4 font-mono text-xs dark:border-neutral-800">
            <button
                type="button"
                onclick="closeUnsoldModal()"
                class="h-10 border border-neutral-300 font-semibold uppercase tracking-wider hover:border-ink dark:border-neutral-700 dark:hover:border-white"
            >
                Batal
            </button>
            <button
                type="submit"
                class="h-10 bg-ink font-semibold uppercase tracking-wider text-white dark:bg-tag dark:text-black"
            >
                Ya, Tersedia Lagi
            </button>
        </div>
    </form>
</div>

{{-- Modal Pilih Paket Boost --}}
<div id="boost-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4">
    <div class="w-full max-w-md border border-ink bg-white p-6 dark:border-neutral-700 dark:bg-neutral-950">
        <div class="flex items-start justify-between border-b border-ink pb-3 dark:border-neutral-700">
            <div>
                <p class="font-mono text-[10px] uppercase tracking-[.2em] text-neutral-500">Promosi Lapak</p>
                <h3 class="mt-1 text-xl font-black uppercase tracking-tight [font-stretch:75%]">Boost Barang</h3>
            </div>
            <button type="button" onclick="closeBoostModal()" class="font-mono text-sm text-neutral-500 hover:text-ink dark:hover:text-white">✕</button>
        </div>

        <p class="mt-3 text-sm text-neutral-600 dark:text-neutral-400">
            Tampilkan <strong id="boost-product-title" class="text-ink dark:text-white"></strong> di urutan teratas katalog beranda.
        </p>

        <div class="mt-4 space-y-2 font-mono text-xs">
            <label class="flex cursor-pointer items-center justify-between border border-neutral-300 p-3 has-[:checked]:border-ink has-[:checked]:bg-stone-100 dark:border-neutral-700 dark:has-[:checked]:border-tag dark:has-[:checked]:bg-neutral-900">
                <span class="flex items-center gap-2">
                    <input type="radio" name="boost_package" value="3" checked class="accent-black dark:accent-tag">
                    <span class="font-semibold uppercase">3 Hari</span>
                </span>
                <span class="font-bold">Rp 5.000</span>
            </label>

            <label class="flex cursor-pointer items-center justify-between border border-neutral-300 p-3 has-[:checked]:border-ink has-[:checked]:bg-stone-100 dark:border-neutral-700 dark:has-[:checked]:border-tag dark:has-[:checked]:bg-neutral-900">
                <span class="flex items-center gap-2">
                    <input type="radio" name="boost_package" value="7" class="accent-black dark:accent-tag">
                    <span class="font-semibold uppercase">7 Hari</span>
                </span>
                <span class="font-bold">Rp 10.000</span>
            </label>

            <label class="flex cursor-pointer items-center justify-between border border-neutral-300 p-3 has-[:checked]:border-ink has-[:checked]:bg-stone-100 dark:border-neutral-700 dark:has-[:checked]:border-tag dark:has-[:checked]:bg-neutral-900">
                <span class="flex items-center gap-2">
                    <input type="radio" name="boost_package" value="14" class="accent-black dark:accent-tag">
                    <span class="font-semibold uppercase">14 Hari</span>
                </span>
                <span class="font-bold">Rp 18.000</span>
            </label>
        </div>

        <p id="boost-error" class="mt-3 hidden font-mono text-xs text-red-600 dark:text-red-400"></p>

        <div class="mt-5 flex justify-end gap-2 font-mono text-xs">
            <button
                type="button"
                onclick="closeBoostModal()"
                class="h-10 border border-neutral-300 px-4 font-semibold uppercase tracking-wider hover:border-ink dark:border-neutral-700 dark:hover:border-white"
            >
                Batal
            </button>
            <button
                type="button"
                id="boost-pay-btn"
                onclick="submitBoostPayment()"
                class="h-10 bg-ink px-4 font-semibold uppercase tracking-wider text-white hover:opacity-90 disabled:opacity-50 dark:bg-tag dark:text-black"
            >
                Bayar Sekarang
            </button>
        </div>
    </div>
</div>

{{-- Midtrans Snap JS --}}
<script
    src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
    data-client-key="{{ config('midtrans.client_key') }}"
></script>

<script>
    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function openSoldModal(btn) {
        const modal = document.getElementById('sold-modal');
        const form = document.getElementById('sold-modal-form');
        const titleEl = document.getElementById('sold-product-title');
        const priceInput = document.getElementById('sold-price-input');
        const listEl = document.getElementById('sold-buyers-list');

        form.action = btn.dataset.url;
        titleEl.textContent = `"${btn.dataset.title}"`;
        priceInput.value = Number(btn.dataset.price || 0).toLocaleString('id-ID');

        let buyers = [];
        try {
            buyers = JSON.parse(btn.dataset.buyers || '[]');
        } catch (e) {
            buyers = [];
        }

        let html = '';

        buyers.forEach((buyer, idx) => {
            const initials = (buyer.name || 'U')
                .trim()
                .split(/\s+/)
                .map(w => w[0]?.toUpperCase() || '')
                .slice(0, 2)
                .join('') || 'U';

            const avatarHtml = buyer.avatar_url
                ? `<img src="${escapeHtml(buyer.avatar_url)}" alt="${escapeHtml(buyer.name)}" class="h-9 w-9 shrink-0 border border-ink object-cover dark:border-neutral-700">`
                : `<span class="grid h-9 w-9 shrink-0 place-items-center bg-ink font-mono text-xs font-bold text-white dark:bg-tag dark:text-black">${escapeHtml(initials)}</span>`;

            html += `
                <label class="flex cursor-pointer items-center justify-between gap-3 border border-neutral-300 p-3 transition has-[:checked]:border-ink has-[:checked]:bg-stone-100 dark:border-neutral-700 dark:has-[:checked]:border-tag dark:has-[:checked]:bg-neutral-900">
                    <div class="flex min-w-0 items-center gap-3">
                        <input type="radio" name="buyer_id" value="${buyer.id}" ${idx === 0 ? 'checked' : ''} class="accent-black dark:accent-tag">
                        ${avatarHtml}
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold">${escapeHtml(buyer.name)}</p>
                            <p class="truncate font-mono text-[11px] text-neutral-500">@${escapeHtml(buyer.username)}</p>
                        </div>
                    </div>
                    <span class="shrink-0 border border-neutral-400 px-1.5 py-0.5 font-mono text-[10px] font-semibold uppercase text-neutral-700 dark:border-neutral-600 dark:text-neutral-300">
                        ${escapeHtml(buyer.source_label)}
                    </span>
                </label>
            `;
        });

        html += `
            <label class="flex cursor-pointer items-center gap-3 border border-neutral-300 p-3 transition has-[:checked]:border-ink has-[:checked]:bg-stone-100 dark:border-neutral-700 dark:has-[:checked]:border-tag dark:has-[:checked]:bg-neutral-900">
                <input type="radio" name="buyer_id" value="" ${buyers.length === 0 ? 'checked' : ''} class="accent-black dark:accent-tag">
                <div>
                    <p class="text-sm font-bold">Terjual di luar chat / Pembeli lainnya</p>
                    <p class="font-mono text-[11px] text-neutral-500">
                        ${buyers.length === 0 ? 'Belum ada riwayat chat atau klik WA pada barang ini.' : 'Pilih jika pembeli tidak ada di daftar atas.'}
                    </p>
                </div>
            </label>
        `;

        listEl.innerHTML = html;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeSoldModal() {
        const modal = document.getElementById('sold-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('sold-price-input')?.addEventListener('input', function () {
        const digits = this.value.replace(/\D+/g, '');
        this.value = digits ? Number(digits).toLocaleString('id-ID') : '';
    });

    function openUnsoldModal(btn) {
        const modal = document.getElementById('unsold-modal');
        document.getElementById('unsold-modal-form').action = btn.dataset.url;
        document.getElementById('unsold-product-title').textContent = `"${btn.dataset.title}"`;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeUnsoldModal() {
        const modal = document.getElementById('unsold-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    let currentBoostUrl = '';

    function openBoostModal(url, title) {
        currentBoostUrl = url;
        document.getElementById('boost-product-title').textContent = title;
        document.getElementById('boost-error').classList.add('hidden');
        const modal = document.getElementById('boost-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeBoostModal() {
        const modal = document.getElementById('boost-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    async function submitBoostPayment() {
        const payBtn = document.getElementById('boost-pay-btn');
        const errorEl = document.getElementById('boost-error');
        const selected = document.querySelector('input[name="boost_package"]:checked')?.value || '3';

        errorEl.classList.add('hidden');
        payBtn.disabled = true;
        payBtn.textContent = 'Memproses...';

        try {
            const response = await fetch(currentBoostUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ package: Number(selected) }),
            });

            const data = await response.json();

            if (!response.ok || !data.snap_token) {
                throw new Error(data.message || 'Gagal memulai pembayaran.');
            }

            closeBoostModal();

            window.snap.pay(data.snap_token, {
                onSuccess: async function () {
                    await fetch(`/boost/${data.order_id}/sync`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                    });
                    window.location.reload();
                },
                onPending: function () {
                    alert('Pembayaran masih menunggu diselesaikan. Silakan selesaikan pembayaranmu.');
                    window.location.reload();
                },
                onError: function () {
                    alert('Pembayaran gagal. Silakan coba lagi.');
                },
                onClose: function () {
                    // Pop-up ditutup sebelum pembayaran selesai
                }
            });
        } catch (err) {
            errorEl.textContent = err.message;
            errorEl.classList.remove('hidden');
        } finally {
            payBtn.disabled = false;
            payBtn.textContent = 'Bayar Sekarang';
        }
    }
</script>
@endsection