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

                                    @if ($product->isBoosted())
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
                                @if (! $product->isSold())
                                    <button
                                        type="button"
                                        onclick="openBoostModal('{{ route('products.boost', $product) }}', '{{ addslashes($product->title) }}')"
                                        class="inline-flex h-9 flex-1 items-center justify-center border border-cobalt bg-cobalt px-3 font-semibold uppercase tracking-wider text-white transition hover:opacity-90 dark:border-white dark:bg-white dark:text-black sm:flex-initial"
                                    >
                                        {{ $product->isBoosted() ? 'Perpanjang Boost' : 'Boost' }}
                                    </button>
                                @endif
                            @endcan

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