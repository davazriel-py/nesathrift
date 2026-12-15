@extends('layouts.app')

@section('title', 'Panel Kontrol - NesaThrift')

@section('content')
<div
    x-data="{
        modal: {
            open: false,
            badge: 'PERINGATAN',
            tone: 'danger',
            title: '',
            before: '',
            highlight: '',
            after: '',
            note: '',
            confirmText: 'YA, LANJUTKAN',
            form: null
        },
        openConfirm(opts) {
            this.modal = { open: true, ...opts };
        },
        closeConfirm() {
            this.modal.open = false;
            this.modal.form = null;
        },
        submitConfirm() {
            if (this.modal.form) {
                this.modal.form.submit();
            }
        }
    }"
    @keydown.escape.window="if (modal.open) closeConfirm()"
    class="space-y-8"
>
    {{-- Header & Pencarian User --}}
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-neutral-300 pb-6 dark:border-neutral-800">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[.18em] text-neutral-500">
                Moderasi Kampus · Login sebagai {{ strtoupper(auth()->user()->role) }}
            </p>
            <h1 class="mt-1 text-3xl font-black uppercase tracking-tight [font-stretch:75%] sm:text-4xl">
                Panel Kontrol
            </h1>
        </div>

        <form method="GET" action="{{ route('admin.index') }}" class="flex flex-wrap items-center gap-2">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama, @username, email..."
                class="h-10 w-64 border border-neutral-300 bg-white px-3 text-sm outline-none focus:border-ink dark:border-neutral-800 dark:bg-neutral-950 dark:focus:border-tag"
            >
            <button type="submit" class="h-10 bg-tag px-4 font-mono text-xs font-semibold uppercase tracking-wider text-black">
                Cari
            </button>
            @if($search !== '')
                <a href="{{ route('admin.index') }}" class="inline-flex h-10 items-center border border-neutral-300 px-3 font-mono text-xs uppercase dark:border-neutral-800">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Ringkasan Statistik --}}
    <div class="grid grid-cols-2 border border-neutral-300 dark:border-neutral-800 sm:grid-cols-4">
        <div class="border-b border-r border-neutral-300 p-5 dark:border-neutral-800 sm:border-b-0">
            <p class="font-mono text-[11px] uppercase tracking-wider text-neutral-500">Total User</p>
            <p class="mt-2 text-3xl font-black">{{ $stats['total_users'] }}</p>
        </div>
        <div class="border-b border-neutral-300 p-5 dark:border-neutral-800 sm:border-b-0 sm:border-r">
            <p class="font-mono text-[11px] uppercase tracking-wider text-neutral-500">Admin Aktif</p>
            <p class="mt-2 text-3xl font-black">{{ $stats['total_admins'] }}</p>
        </div>
        <div class="border-r border-neutral-300 p-5 dark:border-neutral-800">
            <p class="font-mono text-[11px] uppercase tracking-wider text-neutral-500">Total Barang</p>
            <p class="mt-2 text-3xl font-black">{{ $stats['total_products'] }}</p>
        </div>
        <div class="p-5">
            <p class="font-mono text-[11px] uppercase tracking-wider text-neutral-500">Akun Diblokir</p>
            <p class="mt-2 text-3xl font-black text-red-600 dark:text-red-400">{{ $stats['total_banned'] }}</p>
        </div>
    </div>

    {{-- Manajemen Pengguna --}}
    <section>
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-xl font-black uppercase tracking-tight [font-stretch:75%]">Daftar Pengguna</h2>
            <span class="font-mono text-xs text-neutral-500">{{ $users->total() }} akun</span>
        </div>

        <div class="overflow-x-auto border border-neutral-300 bg-white dark:border-neutral-800 dark:bg-neutral-950">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-neutral-300 font-mono text-[11px] uppercase tracking-wider text-neutral-500 dark:border-neutral-800">
                    <tr>
                        <th class="p-3.5">Pengguna</th>
                        <th class="p-3.5">Role</th>
                        <th class="p-3.5">Status</th>
                        <th class="p-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                    @forelse($users as $u)
                        <tr>
                            <td class="p-3.5">
                                <div class="flex items-center gap-2 font-bold">
                                    <span>{{ $u->name }}</span>
                                    @if($u->isUnesaVerified())
                                        <span class="border border-cobalt px-1.5 py-0.5 font-mono text-[10px] font-semibold uppercase text-cobalt">UNESA</span>
                                    @endif
                                </div>
                                <div class="font-mono text-xs text-neutral-500">
                                    {{ '@' . $u->username }} · {{ $u->email }} · {{ $u->products_count }} barang
                                </div>
                            </td>
                            <td class="p-3.5 font-mono text-xs uppercase">
                                @if($u->isOwner())
                                    <span class="bg-tag px-2 py-0.5 font-bold text-black">OWNER (PERMANEN)</span>
                                @elseif($u->isAdmin())
                                    <span class="border border-ink px-2 py-0.5 font-bold dark:border-white">ADMIN</span>
                                @else
                                    <span class="text-neutral-500">USER</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-xs">
                                @if($u->isBanned())
                                    <span class="font-mono font-bold uppercase text-red-600 dark:text-red-400">Diblokir</span>
                                    <p class="mt-0.5 text-neutral-500">{{ $u->ban_reason }}</p>
                                @else
                                    <span>Aktif</span>
                                    <span class="font-mono text-neutral-500">({{ $u->warnings_count }} peringatan)</span>
                                @endif
                            </td>
                            <td class="p-3.5">
                                @if($u->isOwner())
                                    <span class="font-mono text-xs text-neutral-400">Tidak dapat diubah</span>
                                @else
                                    <div class="flex flex-wrap items-center gap-2">
                                        {{-- Angkat / Berhentikan Admin (Khusus Owner) --}}
                                        @if(auth()->user()->isOwner())
                                            @if($u->isAdmin())
                                                <form x-ref="demoteForm{{ $u->id }}" method="POST" action="{{ route('admin.users.demote', $u) }}">
                                                    @csrf
                                                    <button
                                                        type="button"
                                                        @click="openConfirm({
                                                            badge: 'PERINGATAN',
                                                            tone: 'danger',
                                                            title: 'BERHENTIKAN ADMIN?',
                                                            before: 'Yakin ingin mencabut jabatan Admin dari ',
                                                            highlight: @js($u->name . ' (@' . $u->username . ')'),
                                                            after: '?',
                                                            note: 'Akun ini akan kembali menjadi pengguna biasa.',
                                                            confirmText: 'YA, BERHENTIKAN',
                                                            form: $refs.demoteForm{{ $u->id }}
                                                        })"
                                                        class="border border-red-600 px-2.5 py-1 font-mono text-[11px] font-semibold uppercase text-red-600 transition hover:bg-red-600 hover:text-white dark:border-red-400 dark:text-red-400"
                                                    >
                                                        Berhentikan Admin
                                                    </button>
                                                </form>
                                            @elseif(! $u->isBanned())
                                                <form x-ref="promoteForm{{ $u->id }}" method="POST" action="{{ route('admin.users.promote', $u) }}">
                                                    @csrf
                                                    <button
                                                        type="button"
                                                        @click="openConfirm({
                                                            badge: 'KONFIRMASI',
                                                            tone: 'tag',
                                                            title: 'JADIKAN ADMIN?',
                                                            before: 'Yakin ingin mengangkat ',
                                                            highlight: @js($u->name . ' (@' . $u->username . ')'),
                                                            after: ' menjadi Admin?',
                                                            note: 'Admin dapat memblokir user biasa serta mengedit atau menghapus barang.',
                                                            confirmText: 'YA, JADIKAN',
                                                            form: $refs.promoteForm{{ $u->id }}
                                                        })"
                                                        class="bg-tag px-2.5 py-1 font-mono text-[11px] font-semibold uppercase text-black transition hover:opacity-90"
                                                    >
                                                        Jadikan Admin
                                                    </button>
                                                </form>
                                            @endif
                                        @endif

                                        {{-- Peringatan & Blokir (Hanya untuk User Biasa) --}}
                                        @if(! $u->isAdmin())
                                            <form method="POST" action="{{ route('admin.users.warn', $u) }}" class="flex gap-1">
                                                @csrf
                                                <input
                                                    type="text"
                                                    name="message"
                                                    required
                                                    placeholder="Isi peringatan..."
                                                    class="w-40 border border-neutral-300 bg-transparent px-2 py-1 text-xs outline-none focus:border-ink dark:border-neutral-700 dark:focus:border-tag"
                                                >
                                                <button type="submit" class="border border-neutral-400 px-2.5 py-1 font-mono text-[11px] uppercase hover:border-ink dark:border-neutral-600 dark:hover:border-white">
                                                    Peringatkan
                                                </button>
                                            </form>

                                            @if($u->isBanned())
                                                <form method="POST" action="{{ route('admin.users.unban', $u) }}">
                                                    @csrf
                                                    <button type="submit" class="border border-emerald-600 px-2.5 py-1 font-mono text-[11px] font-semibold uppercase text-emerald-600 dark:border-emerald-400 dark:text-emerald-400">
                                                        Buka Blokir
                                                    </button>
                                                </form>
                                            @else
                                                <form x-ref="banForm{{ $u->id }}" method="POST" action="{{ route('admin.users.ban', $u) }}" class="flex gap-1">
                                                    @csrf
                                                    <input
                                                        type="text"
                                                        name="ban_reason"
                                                        required
                                                        placeholder="Alasan blokir..."
                                                        class="w-36 border border-neutral-300 bg-transparent px-2 py-1 text-xs outline-none focus:border-red-600 dark:border-neutral-700"
                                                    >
                                                    <button
                                                        type="button"
                                                        @click="if ($refs.banForm{{ $u->id }}.reportValidity()) {
                                                            openConfirm({
                                                                badge: 'PERINGATAN',
                                                                tone: 'danger',
                                                                title: 'BLOKIR AKUN?',
                                                                before: 'Yakin ingin memblokir akun ',
                                                                highlight: @js('@' . $u->username),
                                                                after: '?',
                                                                note: 'Pengguna akan otomatis keluar dan barang jualannya disembunyikan.',
                                                                confirmText: 'YA, BLOKIR',
                                                                form: $refs.banForm{{ $u->id }}
                                                            })
                                                        }"
                                                        class="bg-red-600 px-2.5 py-1 font-mono text-[11px] font-semibold uppercase text-white"
                                                    >
                                                        Blokir
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center font-mono text-xs text-neutral-500">
                                Pengguna tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </section>

    {{-- Moderasi Semua Produk --}}
    <section>
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-xl font-black uppercase tracking-tight [font-stretch:75%]">Semua Produk</h2>
            <span class="font-mono text-xs text-neutral-500">{{ $products->total() }} barang</span>
        </div>

        <div class="overflow-x-auto border border-neutral-300 bg-white dark:border-neutral-800 dark:bg-neutral-950">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-neutral-300 font-mono text-[11px] uppercase tracking-wider text-neutral-500 dark:border-neutral-800">
                    <tr>
                        <th class="p-3.5">Barang</th>
                        <th class="p-3.5">Penjual</th>
                        <th class="p-3.5">Harga</th>
                        <th class="p-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                    @forelse($products as $item)
                        <tr>
                            <td class="p-3.5">
                                <a href="{{ route('products.show', $item) }}" class="font-bold hover:underline">
                                    {{ $item->title }}
                                </a>
                                <div class="font-mono text-xs text-neutral-500">
                                    {{ $item->category?->name ?? '-' }}
                                    @if($item->isSold())
                                        · <span class="text-red-500">TERJUAL</span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-3.5 font-mono text-xs">
                                {{ '@' . ($item->seller?->username ?? 'user') }}
                            </td>
                            <td class="p-3.5 font-mono text-xs font-semibold">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="p-3.5">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('products.edit', $item) }}" class="border border-neutral-400 px-2.5 py-1 font-mono text-[11px] uppercase hover:border-ink dark:border-neutral-600 dark:hover:border-white">
                                        Edit
                                    </a>
                                    <form x-ref="deleteProductForm{{ $item->id }}" method="POST" action="{{ route('products.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="button"
                                            @click="openConfirm({
                                                badge: 'PERINGATAN',
                                                tone: 'danger',
                                                title: 'HAPUS BARANG?',
                                                before: 'Yakin ingin menghapus ',
                                                highlight: @js('"' . strtoupper($item->title) . '"'),
                                                after: '?',
                                                note: 'Tindakan ini tidak bisa dibatalkan.',
                                                confirmText: 'YA, HAPUS',
                                                form: $refs.deleteProductForm{{ $item->id }}
                                            })"
                                            class="bg-red-600 px-2.5 py-1 font-mono text-[11px] font-semibold uppercase text-white"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center font-mono text-xs text-neutral-500">
                                Belum ada barang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $products->links() }}
        </div>
    </section>

    {{-- Modal Konfirmasi Custom --}}
    <div
        x-show="modal.open"
        x-cloak
        @click.self="closeConfirm()"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4"
    >
        <div class="w-full max-w-md border border-ink bg-white p-6 shadow-2xl dark:border-neutral-700 dark:bg-neutral-950">
            <div class="flex items-center justify-between border-b border-neutral-200 pb-3.5 dark:border-neutral-800">
                <span
                    :class="modal.tone === 'tag' ? 'bg-tag text-black' : 'bg-red-600 text-white'"
                    class="px-2.5 py-1 font-mono text-[11px] font-bold uppercase tracking-wider"
                    x-text="modal.badge"
                ></span>

                <button
                    type="button"
                    @click="closeConfirm()"
                    aria-label="Tutup modal"
                    class="text-neutral-400 transition hover:text-ink dark:hover:text-white"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3
                class="mt-4 text-2xl font-black uppercase tracking-tight [font-stretch:75%]"
                x-text="modal.title"
            ></h3>

            <p class="mt-2 text-sm leading-relaxed text-neutral-600 dark:text-neutral-300">
                <span x-text="modal.before"></span><span class="font-mono font-bold text-ink dark:text-white" x-text="modal.highlight"></span><span x-text="modal.after"></span>
            </p>
            <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400" x-text="modal.note"></p>

            <div class="my-5 border-t border-dashed border-neutral-300 dark:border-neutral-800"></div>

            <div class="grid grid-cols-2 gap-3 font-mono text-xs font-semibold uppercase tracking-wider">
                <button
                    type="button"
                    @click="closeConfirm()"
                    class="h-11 border border-neutral-300 transition hover:border-ink dark:border-neutral-700 dark:hover:border-white"
                >
                    BATAL
                </button>
                <button
                    type="button"
                    @click="submitConfirm()"
                    :class="modal.tone === 'tag' ? 'bg-tag text-black hover:opacity-90' : 'bg-red-600 text-white hover:bg-red-700'"
                    class="h-11 transition"
                    x-text="modal.confirmText"
                ></button>
            </div>
        </div>
    </div>
</div>
@endsection