@extends('layouts.app')

@section('title', 'Riwayat Notifikasi - NesaThrift')

@section('content')
<section class="mx-auto max-w-4xl space-y-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-ink pb-4 dark:border-neutral-700">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[.2em] text-neutral-500">
                Pusat Informasi & Riwayat
            </p>
            <h1 class="mt-1 text-3xl font-black uppercase leading-none tracking-tight [font-stretch:75%] sm:text-4xl">
                Notifikasi
                @if ($unreadCount > 0)
                    <span class="ml-1 inline-block align-middle bg-red-600 px-2 py-0.5 font-mono text-xs font-bold text-white">
                        {{ $unreadCount }} Baru
                    </span>
                @endif
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2 font-mono text-xs">
            @if ($unreadCount > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex h-9 items-center border border-ink bg-white px-3.5 font-semibold uppercase tracking-wider transition hover:bg-ink hover:text-white dark:border-neutral-600 dark:bg-neutral-900 dark:hover:bg-tag dark:hover:text-black"
                    >
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif

            <form
                action="{{ route('notifications.clear-read') }}"
                method="POST"
                onsubmit="return confirm('Hapus semua riwayat notifikasi yang sudah dibaca?')"
            >
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    class="inline-flex h-9 items-center border border-neutral-300 px-3.5 font-semibold uppercase tracking-wider text-neutral-600 transition hover:border-red-600 hover:text-red-600 dark:border-neutral-700 dark:text-neutral-400 dark:hover:border-red-500 dark:hover:text-red-400"
                >
                    Bersihkan Dibaca
                </button>
            </form>
        </div>
    </div>

    {{-- Form Buat Pengumuman (Khusus Owner & Admin) --}}
    @if (auth()->user()->isStaff())
        <div x-data="{ openAnnouncement: {{ $errors->has('subject') || $errors->has('body') ? 'true' : 'false' }} }" class="border border-ink bg-white dark:border-neutral-700 dark:bg-neutral-950">
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5">
                <div class="flex items-center gap-2.5">
                    <span class="bg-tag px-2 py-0.5 font-mono text-[10px] font-bold uppercase tracking-wider text-black">
                        {{ strtoupper(auth()->user()->role) }}
                    </span>
                    <p class="text-sm font-bold">
                        Kirim Pengumuman ke Semua Pengguna
                    </p>
                </div>

                <button
                    type="button"
                    @click="openAnnouncement = !openAnnouncement"
                    class="inline-flex h-8 items-center bg-ink px-3.5 font-mono text-[11px] font-semibold uppercase tracking-wider text-white transition hover:opacity-90 dark:bg-tag dark:text-black"
                >
                    <span x-show="!openAnnouncement">+ Buat Pengumuman</span>
                    <span x-show="openAnnouncement" x-cloak>✕ Tutup Form</span>
                </button>
            </div>

            <form
                x-show="openAnnouncement"
                x-cloak
                action="{{ route('admin.announcements.store') }}"
                method="POST"
                class="space-y-4 border-t border-dashed border-neutral-300 bg-stone-50 p-5 dark:border-neutral-800 dark:bg-black/60"
            >
                @csrf

                <div>
                    <label for="announcement-subject" class="mb-1.5 block font-mono text-[11px] font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-400">
                        Subjek Pengumuman
                    </label>
                    <input
                        id="announcement-subject"
                        type="text"
                        name="subject"
                        maxlength="120"
                        required
                        value="{{ old('subject', 'Pengumuman Resmi NesaThrift') }}"
                        placeholder="Contoh: Jadwal Maintenance / Aturan Baru COD Kampus"
                        class="h-10 w-full border border-neutral-300 bg-white px-3 text-sm outline-none focus:border-ink dark:border-neutral-700 dark:bg-neutral-950 dark:focus:border-tag"
                    >
                    @error('subject')
                        <p class="mt-1 font-mono text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="announcement-body" class="mb-1.5 block font-mono text-[11px] font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-400">
                        Isi Pengumuman
                    </label>
                    <textarea
                        id="announcement-body"
                        name="body"
                        rows="3"
                        maxlength="2000"
                        required
                        placeholder="Tulis informasi pengumuman yang akan muncul di riwayat notifikasi seluruh pengguna..."
                        class="w-full border border-neutral-300 bg-white p-3 text-sm outline-none focus:border-ink dark:border-neutral-700 dark:bg-neutral-950 dark:focus:border-tag"
                    >{{ old('body') }}</textarea>
                    @error('body')
                        <p class="mt-1 font-mono text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="announcement-url" class="mb-1.5 block font-mono text-[11px] font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-400">
                        Tautan Tujuan (Opsional)
                    </label>
                    <input
                        id="announcement-url"
                        type="text"
                        name="url"
                        maxlength="255"
                        value="{{ old('url') }}"
                        placeholder="Contoh: / atau /barang/tambah"
                        class="h-10 w-full border border-neutral-300 bg-white px-3 font-mono text-xs outline-none focus:border-ink dark:border-neutral-700 dark:bg-neutral-950 dark:focus:border-tag"
                    >
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex h-10 items-center bg-ink px-5 font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:opacity-90 dark:bg-tag dark:text-black"
                    >
                        Kirim ke Semua Pengguna
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Tab Filter Riwayat --}}
    <div class="flex gap-2 overflow-x-auto pb-1 font-mono text-xs">
        @foreach ([
            'all'          => 'Semua',
            'unread'       => 'Belum Dibaca',
            'announcement' => 'Pengumuman',
            'moderation'   => 'Moderasi & Peringatan',
            'activity'     => 'Komentar, Chat & Transaksi',
        ] as $key => $label)
            <a
                href="{{ route('notifications.index', $key === 'all' ? [] : ['filter' => $key]) }}"
                class="shrink-0 border px-3.5 py-2 font-semibold uppercase tracking-wider transition {{ $filter === $key ? 'border-ink bg-ink text-white dark:border-tag dark:bg-tag dark:text-black' : 'border-neutral-300 bg-white text-neutral-600 hover:border-ink dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-400 dark:hover:border-neutral-600' }}"
            >
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Daftar Riwayat Notifikasi --}}
    <div class="divide-y divide-neutral-200 border border-ink bg-white dark:divide-neutral-800 dark:border-neutral-700 dark:bg-neutral-950">
        @forelse ($notifications as $notif)
            <div class="flex items-start justify-between gap-4 p-4 transition sm:p-5 {{ $notif->isUnread() ? 'bg-tag/10 dark:bg-tag/5' : '' }}">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($notif->isUnread())
                            <span class="h-2 w-2 shrink-0 rounded-full bg-cobalt dark:bg-tag" title="Belum dibaca"></span>
                        @endif

                        <span class="px-2 py-0.5 font-mono text-[10px] uppercase tracking-wider {{ $notif->badgeClass() }}">
                            {{ $notif->typeLabel() }}
                        </span>

                        <span class="font-mono text-[11px] text-neutral-400">
                            {{ $notif->created_at?->diffForHumans() }} · {{ $notif->created_at?->format('d M Y, H:i') }}
                        </span>
                    </div>

                    <h2 class="mt-2 text-sm font-bold sm:text-base">
                        {{ $notif->title }}
                    </h2>

                    <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-neutral-700 dark:text-neutral-300">
                        {{ $notif->body }}
                    </p>

                    @if ($notif->actor)
                        <p class="mt-1.5 font-mono text-[11px] text-neutral-500">
                            Oleh: {{ $notif->actor->name }} {{ $notif->actor->username ? '(@' . $notif->actor->username . ')' : '' }}
                        </p>
                    @endif

                    <div class="mt-3 flex flex-wrap items-center gap-3 font-mono text-[11px]">
                        @if ($notif->url)
                            <form action="{{ route('notifications.read', $notif) }}" method="POST" class="inline">
                                @csrf
                                <button
                                    type="submit"
                                    class="inline-flex h-8 items-center bg-ink px-3 font-semibold uppercase tracking-wider text-white transition hover:opacity-90 dark:bg-tag dark:text-black"
                                >
                                    Buka Detail &rarr;
                                </button>
                            </form>
                        @elseif ($notif->isUnread())
                            <form action="{{ route('notifications.read', $notif) }}" method="POST" class="inline">
                                @csrf
                                <button
                                    type="submit"
                                    class="inline-flex h-8 items-center border border-ink px-3 font-semibold uppercase tracking-wider transition hover:bg-ink hover:text-white dark:border-neutral-600 dark:hover:bg-white dark:hover:text-black"
                                >
                                    Tandai Dibaca
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Hapus 1 Item Riwayat --}}
                <form
                    action="{{ route('notifications.destroy', $notif) }}"
                    method="POST"
                    class="shrink-0"
                >
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        aria-label="Hapus notifikasi"
                        title="Hapus dari riwayat"
                        class="grid h-8 w-8 place-items-center font-mono text-xs text-neutral-400 transition hover:bg-red-600/10 hover:text-red-600 dark:hover:text-red-400"
                    >
                        ✕
                    </button>
                </form>
            </div>
        @empty
            <div class="px-6 py-16 text-center">
                <p class="text-xl font-black uppercase tracking-tight [font-stretch:75%]">
                    Belum ada riwayat notifikasi
                </p>
                <p class="mt-1.5 text-sm text-neutral-500">
                    Semua pengumuman, peringatan moderator, komentar, chat, dan status transaksi akan tersimpan di sini.
                </p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if ($notifications->hasPages())
        <div>
            {{ $notifications->links() }}
        </div>
    @endif
</section>
@endsection