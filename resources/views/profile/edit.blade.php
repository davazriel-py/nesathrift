@extends('layouts.app')

@section('title', 'Edit Profil - NesaThrift')

@section('content')
@php
    $initials = collect(explode(' ', trim($user->name ?? 'U')))
        ->filter()
        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<section
    x-data="{ confirmDeleteAvatar: false }"
    @keydown.escape.window="confirmDeleteAvatar = false"
    class="mx-auto max-w-4xl space-y-8"
>
    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 border-b border-ink pb-6 dark:border-neutral-700 sm:flex-row sm:items-end">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[.2em] text-neutral-500">
                Pengaturan Akun
            </p>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h1 class="text-3xl font-black uppercase leading-none tracking-tight [font-stretch:75%] sm:text-5xl">
                    Edit Profil
                </h1>
                @if ($user->isUnesaVerified())
                    <x-unesa-badge size="xs" />
                @else
                    <span class="inline-flex items-center border border-neutral-400 px-2 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-neutral-600 dark:border-neutral-700 dark:text-neutral-300">
                        Akun Umum
                    </span>
                @endif
            </div>
            <p class="mt-2 font-mono text-xs text-neutral-500">
                Kelola informasi kontak WhatsApp, bio lapak, data kampus, dan keamanan akunmu.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($user->username)
                <a
                    href="{{ route('sellers.show', $user->username) }}"
                    class="inline-flex h-10 shrink-0 items-center justify-center border border-neutral-300 px-4 font-mono text-xs font-semibold uppercase tracking-wider transition hover:border-ink dark:border-neutral-700 dark:hover:border-tag"
                >
                    Lihat Profil Publik
                </a>
            @endif

            <a
                href="{{ route('dashboard') }}"
                class="inline-flex h-10 shrink-0 items-center justify-center border border-ink px-4 font-mono text-xs font-semibold uppercase tracking-wider transition hover:bg-ink hover:text-white dark:border-neutral-600 dark:hover:bg-white dark:hover:text-black"
            >
                &larr; Kembali ke Lapak
            </a>
        </div>
    </div>

    {{-- KARTU 1: INFORMASI PROFIL --}}
    <div class="border border-ink bg-white p-5 dark:border-neutral-700 dark:bg-neutral-950 sm:p-7">
        <div class="mb-6 border-b border-neutral-200 pb-3 dark:border-neutral-800">
            <h2 class="text-xl font-black uppercase tracking-tight [font-stretch:75%] sm:text-2xl">
                Informasi Profil
            </h2>
            <p class="mt-1 font-mono text-xs text-neutral-500">
                Data ini ditampilkan kepada calon pembeli di halaman produk dan profil publikmu.
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('profile.update') }}"
            enctype="multipart/form-data"
            class="space-y-6"
            x-data="{
                preview: @js($user->avatar_url),
                bioText: @js(old('bio', $user->bio ?? ''))
            }"
        >
            @csrf
            @method('PATCH')

            {{-- Foto Profil --}}
            <div class="flex flex-col gap-4 border-b border-dashed border-neutral-300 pb-6 dark:border-neutral-800 sm:flex-row sm:items-center">
                <div class="relative h-20 w-20 shrink-0 overflow-hidden border border-ink bg-ink text-white dark:border-neutral-600 dark:bg-neutral-900">
                    <template x-if="preview">
                        <img :src="preview" alt="Foto profil" class="h-full w-full object-cover">
                    </template>
                    <template x-if="!preview">
                        <span class="grid h-full w-full place-items-center font-mono text-xl font-bold dark:text-tag">
                            {{ $initials ?: 'U' }}
                        </span>
                    </template>
                </div>

                <div class="flex-1 space-y-2">
                    <p class="font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">Foto Profil</p>
                    <div class="flex flex-wrap items-center gap-2">
                        <label class="inline-flex h-9 cursor-pointer items-center border border-ink bg-ink px-3.5 font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:opacity-90 dark:border-tag dark:bg-tag dark:text-black">
                            Pilih Foto
                            <input
                                type="file"
                                name="avatar"
                                accept="image/png,image/jpeg,image/webp"
                                class="hidden"
                                @change="
                                    const file = $event.target.files[0];
                                    if (file) {
                                        const reader = new FileReader();
                                        reader.onload = (e) => preview = e.target.result;
                                        reader.readAsDataURL(file);
                                    }
                                "
                            >
                        </label>

                        @if ($user->avatar)
                            <button
                                type="button"
                                @click="confirmDeleteAvatar = true"
                                class="inline-flex h-9 items-center border border-red-600 px-3.5 font-mono text-xs font-semibold uppercase tracking-wider text-red-600 transition hover:bg-red-600 hover:text-white dark:text-red-400"
                            >
                                Hapus Foto
                            </button>
                        @endif
                    </div>
                    <p class="font-mono text-[11px] text-neutral-500">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                    @error('avatar')
                        <p class="font-mono text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Grid Input --}}
            <div class="grid gap-5 sm:grid-cols-2">
                {{-- Nama Lengkap --}}
                <div>
                    <label for="name" class="mb-1.5 block font-mono text-[11px] uppercase tracking-[.16em] text-neutral-500">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        class="h-10 w-full border border-neutral-300 bg-white px-3 text-sm outline-none focus:border-ink dark:border-neutral-800 dark:bg-black dark:focus:border-tag"
                    >
                    @error('name')
                        <p class="mt-1 font-mono text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Username --}}
                <div>
                    <label for="username" class="mb-1.5 block font-mono text-[11px] uppercase tracking-[.16em] text-neutral-500">
                        Username <span class="text-red-500">*</span>
                    </label>
                    <div class="flex h-10 items-center border border-neutral-300 bg-white px-3 focus-within:border-ink dark:border-neutral-800 dark:bg-black dark:focus-within:border-tag">
                        <span class="mr-1 font-mono text-sm text-neutral-400">@</span>
                        <input
                            id="username"
                            type="text"
                            name="username"
                            value="{{ old('username', $user->username) }}"
                            required
                            class="w-full bg-transparent font-mono text-sm outline-none"
                        >
                    </div>
                    @error('username')
                        <p class="mt-1 font-mono text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email (Read-only) --}}
                <div>
                    <label class="mb-1.5 block font-mono text-[11px] uppercase tracking-[.16em] text-neutral-500">
                        Email Terdaftar
                    </label>
                    <input
                        type="email"
                        value="{{ $user->email }}"
                        disabled
                        class="h-10 w-full cursor-not-allowed border border-neutral-200 bg-neutral-100 px-3 font-mono text-sm text-neutral-500 dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-400"
                    >
                    <p class="mt-1 font-mono text-[11px] text-neutral-500">
                        Email terikat pada verifikasi akun dan tidak dapat diubah.
                    </p>
                </div>

                {{-- WhatsApp --}}
                <div>
                    <label for="whatsapp" class="mb-1.5 block font-mono text-[11px] uppercase tracking-[.16em] text-neutral-500">
                        Nomor WhatsApp
                    </label>
                    <input
                        id="whatsapp"
                        type="tel"
                        name="whatsapp"
                        value="{{ old('whatsapp', $user->whatsapp) }}"
                        placeholder="081234567890"
                        class="h-10 w-full border border-neutral-300 bg-white px-3 font-mono text-sm outline-none placeholder:text-neutral-400 focus:border-ink dark:border-neutral-800 dark:bg-black dark:focus:border-tag"
                    >
                    <p class="mt-1 font-mono text-[11px] text-neutral-500">
                        Otomatis diformat ke 628... untuk tombol chat pembeli.
                    </p>
                    @error('whatsapp')
                        <p class="mt-1 font-mono text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NIM --}}
                <div>
                    <label for="nim" class="mb-1.5 block font-mono text-[11px] uppercase tracking-[.16em] text-neutral-500">
                        NIM (Opsional)
                    </label>
                    <input
                        id="nim"
                        type="text"
                        name="nim"
                        value="{{ old('nim', $user->nim) }}"
                        placeholder="Contoh: 23051204001"
                        class="h-10 w-full border border-neutral-300 bg-white px-3 font-mono text-sm outline-none placeholder:text-neutral-400 focus:border-ink dark:border-neutral-800 dark:bg-black dark:focus:border-tag"
                    >
                    @error('nim')
                        <p class="mt-1 font-mono text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Fakultas --}}
                <div>
                    <label for="faculty" class="mb-1.5 block font-mono text-[11px] uppercase tracking-[.16em] text-neutral-500">
                        Fakultas (Opsional)
                    </label>
                    <input
                        id="faculty"
                        type="text"
                        name="faculty"
                        value="{{ old('faculty', $user->faculty) }}"
                        placeholder="Contoh: Fakultas Teknik"
                        class="h-10 w-full border border-neutral-300 bg-white px-3 text-sm outline-none placeholder:text-neutral-400 focus:border-ink dark:border-neutral-800 dark:bg-black dark:focus:border-tag"
                    >
                    @error('faculty')
                        <p class="mt-1 font-mono text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Program Studi --}}
                <div class="sm:col-span-2">
                    <label for="study_program" class="mb-1.5 block font-mono text-[11px] uppercase tracking-[.16em] text-neutral-500">
                        Program Studi (Opsional)
                    </label>
                    <input
                        id="study_program"
                        type="text"
                        name="study_program"
                        value="{{ old('study_program', $user->study_program) }}"
                        placeholder="Contoh: S1 Teknik Informatika"
                        class="h-10 w-full border border-neutral-300 bg-white px-3 text-sm outline-none placeholder:text-neutral-400 focus:border-ink dark:border-neutral-800 dark:bg-black dark:focus:border-tag"
                    >
                    @error('study_program')
                        <p class="mt-1 font-mono text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Bio Singkat --}}
                <div class="sm:col-span-2">
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="bio" class="block font-mono text-[11px] uppercase tracking-[.16em] text-neutral-500">
                            Bio Singkat (Opsional)
                        </label>
                        <span class="font-mono text-[11px] text-neutral-400" x-text="bioText.length + ' / 300'"></span>
                    </div>
                    <textarea
                        id="bio"
                        name="bio"
                        rows="3"
                        maxlength="300"
                        x-model="bioText"
                        placeholder="Tulis info singkat lapakmu, area COD favorit (misal: Ketintang / Lidah Wetan), atau jam aktif..."
                        class="w-full border border-neutral-300 bg-white p-3 text-sm outline-none placeholder:text-neutral-400 focus:border-ink dark:border-neutral-800 dark:bg-black dark:focus:border-tag"
                    ></textarea>
                    <p class="mt-1 font-mono text-[11px] text-neutral-500">
                        Ditampilkan di halaman profil publik dan cuplikan info penjual pada setiap barangmu.
                    </p>
                    @error('bio')
                        <p class="mt-1 font-mono text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end border-t border-neutral-200 pt-5 dark:border-neutral-800">
                <button
                    type="submit"
                    class="h-11 bg-ink px-6 font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:-translate-y-0.5 dark:bg-tag dark:text-black"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- KARTU 2: UBAH PASSWORD --}}
    <div class="border border-ink bg-white p-5 dark:border-neutral-700 dark:bg-neutral-950 sm:p-7">
        <div class="mb-6 border-b border-neutral-200 pb-3 dark:border-neutral-800">
            <h2 class="text-xl font-black uppercase tracking-tight [font-stretch:75%] sm:text-2xl">
                Ubah Password
            </h2>
            <p class="mt-1 font-mono text-xs text-neutral-500">
                Gunakan minimal 8 karakter yang kuat dan tidak dipakai di situs lain.
            </p>
        </div>

        <form method="POST" action="{{ route('profile.password') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="mb-1.5 block font-mono text-[11px] uppercase tracking-[.16em] text-neutral-500">
                    Password Saat Ini
                </label>
                <input
                    id="current_password"
                    type="password"
                    name="current_password"
                    required
                    autocomplete="current-password"
                    class="h-10 w-full border border-neutral-300 bg-white px-3 text-sm outline-none focus:border-ink dark:border-neutral-800 dark:bg-black dark:focus:border-tag sm:max-w-md"
                >
                @error('current_password')
                    <p class="mt-1 font-mono text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="password" class="mb-1.5 block font-mono text-[11px] uppercase tracking-[.16em] text-neutral-500">
                        Password Baru
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="h-10 w-full border border-neutral-300 bg-white px-3 text-sm outline-none focus:border-ink dark:border-neutral-800 dark:bg-black dark:focus:border-tag"
                    >
                    @error('password')
                        <p class="mt-1 font-mono text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block font-mono text-[11px] uppercase tracking-[.16em] text-neutral-500">
                        Konfirmasi Password Baru
                    </label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="h-10 w-full border border-neutral-300 bg-white px-3 text-sm outline-none focus:border-ink dark:border-neutral-800 dark:bg-black dark:focus:border-tag"
                    >
                </div>
            </div>

            <div class="flex flex-col items-start justify-between gap-3 border-t border-neutral-200 pt-5 dark:border-neutral-800 sm:flex-row sm:items-center">
                @if ($user->google_id)
                    <p class="font-mono text-[11px] text-neutral-500">
                        Daftar via Google dan belum tahu password saat ini? Gunakan fitur Lupa Password di halaman Masuk.
                    </p>
                @else
                    <span></span>
                @endif

                <button
                    type="submit"
                    class="h-11 shrink-0 border border-ink px-6 font-mono text-xs font-semibold uppercase tracking-wider transition hover:bg-ink hover:text-white dark:border-neutral-600 dark:hover:bg-white dark:hover:text-black"
                >
                    Perbarui Password
                </button>
            </div>
        </form>
    </div>

    {{-- Modal Konfirmasi Hapus Foto Profil --}}
    @if ($user->avatar)
        <div
            x-show="confirmDeleteAvatar"
            x-cloak
            @click.self="confirmDeleteAvatar = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4"
        >
            <form
                method="POST"
                action="{{ route('profile.avatar.destroy') }}"
                class="w-full max-w-md border border-ink bg-white p-6 shadow-2xl dark:border-neutral-700 dark:bg-neutral-950"
            >
                @csrf
                @method('DELETE')

                <div class="flex items-center justify-between border-b border-neutral-200 pb-3.5 dark:border-neutral-800">
                    <span class="bg-red-600 px-2.5 py-1 font-mono text-[11px] font-bold uppercase tracking-wider text-white">
                        PERINGATAN
                    </span>

                    <button
                        type="button"
                        @click="confirmDeleteAvatar = false"
                        aria-label="Tutup modal"
                        class="text-neutral-400 transition hover:text-ink dark:hover:text-white"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                            <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <h3 class="mt-4 text-2xl font-black uppercase tracking-tight [font-stretch:75%]">
                    HAPUS FOTO PROFIL?
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-neutral-600 dark:text-neutral-300">
                    Yakin ingin menghapus foto profil saat ini? Foto akan diganti dengan inisial namamu.
                </p>

                <div class="my-5 border-t border-dashed border-neutral-300 dark:border-neutral-800"></div>

                <div class="grid grid-cols-2 gap-3 font-mono text-xs font-semibold uppercase tracking-wider">
                    <button
                        type="button"
                        @click="confirmDeleteAvatar = false"
                        class="h-11 border border-neutral-300 transition hover:border-ink dark:border-neutral-700 dark:hover:border-white"
                    >
                        BATAL
                    </button>
                    <button
                        type="submit"
                        class="h-11 bg-red-600 text-white transition hover:bg-red-700"
                    >
                        YA, HAPUS
                    </button>
                </div>
            </form>
        </div>
    @endif
</section>
@endsection