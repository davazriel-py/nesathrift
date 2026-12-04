@extends('layouts.app')

@section('title', 'Jual Barang - NesaThrift')

@section('content')
<section class="mx-auto max-w-3xl">
    <div class="mb-4 flex items-center justify-between gap-4 font-mono text-xs">
        <a
            href="{{ route('dashboard') }}"
            class="inline-flex items-center gap-2 uppercase tracking-wider text-neutral-600 transition hover:text-ink dark:text-neutral-400 dark:hover:text-tag"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Kembali ke dashboard
        </a>

        <span class="text-neutral-500">FORM PENJUAL</span>
    </div>

    <div class="border border-ink bg-white p-6 dark:border-neutral-700 dark:bg-neutral-950 sm:p-8">
        <div class="border-b border-ink pb-4 dark:border-neutral-700">
            <p class="font-mono text-[11px] uppercase tracking-[.2em] text-neutral-500">
                Pasang Iklan Baru
            </p>
            <h1 class="mt-1.5 text-3xl font-black uppercase leading-none tracking-tight [font-stretch:75%] sm:text-4xl">
                Jual Barang
            </h1>
        </div>

        @if ($errors->any())
            <div class="mt-5 border border-red-600 bg-red-600/10 px-4 py-3 font-mono text-xs text-red-600 dark:text-red-400">
                Periksa kembali kolom yang masih belum sesuai.
            </div>
        @endif

        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf
            @include('products._form')

            <div class="flex flex-col gap-3 border-t border-dashed border-neutral-300 pt-5 dark:border-neutral-800 sm:flex-row">
                <button
                    type="submit"
                    class="inline-flex h-11 items-center justify-center gap-2 bg-ink px-6 font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:-translate-y-0.5 dark:bg-tag dark:text-black"
                >
                    Simpan & Tayangkan
                </button>
                <a
                    href="{{ route('dashboard') }}"
                    class="inline-flex h-11 items-center justify-center border border-neutral-300 px-6 font-mono text-xs font-semibold uppercase tracking-wider text-neutral-600 transition hover:border-ink hover:text-ink dark:border-neutral-700 dark:text-neutral-400 dark:hover:border-white dark:hover:text-white"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
</section>
@endsection