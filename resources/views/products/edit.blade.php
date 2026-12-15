@extends('layouts.app')

@section('title', 'Edit Barang - NesaThrift')

@section('content')
@php
    $isModeratorEdit = auth()->id() !== $product->user_id;
    $backUrl = $isModeratorEdit ? route('admin.index') : route('dashboard');
@endphp

<section class="mx-auto max-w-3xl">
    <div class="mb-4 flex items-center justify-between gap-4 font-mono text-xs">
        <a
            href="{{ $backUrl }}"
            class="inline-flex items-center gap-2 uppercase tracking-wider text-neutral-600 transition hover:text-ink dark:text-neutral-400 dark:hover:text-tag"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            {{ $isModeratorEdit ? 'Kembali ke panel kontrol' : 'Kembali ke lapak saya' }}
        </a>

        @if ($isModeratorEdit)
            <a
                href="{{ route('products.show', $product) }}"
                class="uppercase tracking-wider text-neutral-500 underline hover:text-ink dark:hover:text-tag"
            >
                Lihat Halaman Barang &rarr;
            </a>
        @endif
    </div>

    <div class="border border-ink bg-white p-6 dark:border-neutral-700 dark:bg-neutral-950 sm:p-8">
        <div class="border-b border-ink pb-4 dark:border-neutral-700">
            <p class="font-mono text-[11px] uppercase tracking-[.2em] text-neutral-500">
                {{ $isModeratorEdit
                    ? 'Moderasi ' . strtoupper(auth()->user()->role) . ' · Barang Milik @' . ($product->seller->username ?? 'user')
                    : 'Perbarui Data Lapak' }}
            </p>
            <h1 class="mt-1.5 text-3xl font-black uppercase leading-none tracking-tight [font-stretch:75%] sm:text-4xl">
                Edit Barang
            </h1>
        </div>

        @if ($errors->any())
            <div class="mt-5 border border-red-600 bg-red-600/10 px-4 py-3 font-mono text-xs text-red-600 dark:text-red-400">
                Periksa kembali kolom yang masih belum sesuai.
            </div>
        @endif

        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf
            @method('PUT')
            @include('products._form')

            {{-- Kolom Alasan Wajib jika Diedit oleh Admin/Owner --}}
            @if ($isModeratorEdit)
                <div class="border border-amber-500 bg-amber-500/10 p-4 dark:border-tag dark:bg-tag/10">
                    <div class="flex items-center justify-between gap-2">
                        <label
                            for="moderation_reason"
                            class="block font-mono text-[11px] font-bold uppercase tracking-[.16em] text-amber-800 dark:text-tag"
                        >
                            Alasan Edit Moderator (Dikirim ke Penjual) <span class="text-red-500">*</span>
                        </label>
                        <span class="bg-tag px-1.5 py-0.5 font-mono text-[10px] font-bold uppercase text-black">
                            Wajib
                        </span>
                    </div>

                    <textarea
                        id="moderation_reason"
                        name="moderation_reason"
                        rows="3"
                        maxlength="500"
                        required
                        placeholder="Contoh: Menyesuaikan kategori barang / merapikan deskripsi agar sesuai aturan kampus..."
                        class="mt-2 w-full border border-neutral-300 bg-white p-3 text-sm outline-none placeholder:text-neutral-400 focus:border-ink dark:border-neutral-700 dark:bg-black dark:focus:border-tag"
                    >{{ old('moderation_reason') }}</textarea>

                    <p class="mt-1.5 font-mono text-[11px] text-neutral-600 dark:text-neutral-400">
                        Catatan ini akan muncul sebagai banner peringatan kuning di akun penjual ({{ '@' . ($product->seller->username ?? 'user') }}).
                    </p>

                    @error('moderation_reason')
                        <p class="mt-1 font-mono text-xs font-semibold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            <div class="flex flex-col gap-3 border-t border-dashed border-neutral-300 pt-5 dark:border-neutral-800 sm:flex-row">
                <button
                    type="submit"
                    class="inline-flex h-11 items-center justify-center gap-2 bg-ink px-6 font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:-translate-y-0.5 dark:bg-tag dark:text-black"
                >
                    {{ $isModeratorEdit ? 'Simpan & Kirim Pemberitahuan' : 'Simpan Perubahan' }}
                </button>
                <a
                    href="{{ $backUrl }}"
                    class="inline-flex h-11 items-center justify-center border border-neutral-300 px-6 font-mono text-xs font-semibold uppercase tracking-wider text-neutral-600 transition hover:border-ink hover:text-ink dark:border-neutral-700 dark:text-neutral-400 dark:hover:border-white dark:hover:text-white"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
</section>
@endsection