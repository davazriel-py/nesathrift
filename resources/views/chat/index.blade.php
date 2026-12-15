@extends('layouts.app')

@section('title', 'Pesan - NesaThrift')

@section('content')
@php
    $currentUser = auth()->user();
    $showThreadOnMobile = $activeConversation && request()->has('c');
@endphp

<section class="space-y-4">
    {{-- Header Halaman --}}
    <div class="flex flex-wrap items-end justify-between gap-3 border-b border-ink pb-4 dark:border-neutral-700">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[.2em] text-neutral-500">
                Kotak Masuk
            </p>
            <h1 class="mt-1 text-3xl font-black uppercase leading-none tracking-tight [font-stretch:75%] sm:text-4xl">
                Chat NesaThrift
            </h1>
        </div>

        <p class="font-mono text-xs text-neutral-500">
            {{ $conversations->count() }} percakapan
        </p>
    </div>

    @if ($conversations->isEmpty())
        {{-- Empty State --}}
        <div class="border border-dashed border-neutral-400 px-6 py-16 text-center dark:border-neutral-700">
            <p class="text-2xl font-black uppercase tracking-tight [font-stretch:75%]">
                Belum ada percakapan
            </p>
            <p class="mx-auto mt-2 max-w-md text-sm text-neutral-500">
                Mulai chat langsung dengan penjual dari halaman detail barang, atau tunggu pembeli menghubungi lapakmu.
            </p>
            <a
                href="{{ route('home') }}"
                class="mt-5 inline-flex h-10 items-center bg-ink px-5 font-mono text-xs font-semibold uppercase tracking-wider text-white dark:bg-tag dark:text-black"
            >
                Jelajahi Katalog
            </a>
        </div>
    @else
        {{-- Layout Split Chat --}}
        <div class="grid min-h-[70vh] overflow-hidden border border-ink bg-white dark:border-neutral-700 dark:bg-neutral-950 lg:grid-cols-12">
            {{-- Kolom Kiri: Daftar Percakapan --}}
            <aside class="{{ $showThreadOnMobile ? 'hidden lg:flex' : 'flex' }} flex-col border-b border-ink dark:border-neutral-700 lg:col-span-4 lg:border-b-0 lg:border-r">
                <div class="border-b border-neutral-200 px-4 py-3 font-mono text-[11px] font-semibold uppercase tracking-wider text-neutral-500 dark:border-neutral-800">
                    Daftar Obrolan
                </div>

                <div class="max-h-[70vh] flex-1 divide-y divide-neutral-200 overflow-y-auto dark:divide-neutral-800">
                    @foreach ($conversations as $conv)
                        @php
                            $other = $conv->otherUser($currentUser->id);
                            $isActive = $activeConversation && $activeConversation->id === $conv->id;
                            $unread = $conv->unreadCountFor($currentUser->id);
                            $isSeller = $conv->seller_id === $currentUser->id;
                        @endphp

                        <a
                            href="{{ route('chat.index', ['c' => $conv->id]) }}"
                            class="flex items-start gap-3 p-3.5 transition {{ $isActive ? 'bg-stone-100 dark:bg-neutral-900' : 'hover:bg-stone-50 dark:hover:bg-neutral-900/50' }}"
                        >
                            {{-- Thumbnail Produk --}}
                            <div class="relative h-12 w-12 shrink-0 overflow-hidden border border-neutral-300 bg-stone-200 dark:border-neutral-700 dark:bg-neutral-800">
                                @if ($conv->product?->image_url)
                                    <img
                                        src="{{ $conv->product->image_url }}"
                                        alt="{{ $conv->product->title }}"
                                        class="h-full w-full object-cover {{ $conv->product->isSold() ? 'opacity-50 grayscale' : '' }}"
                                    >
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="truncate text-sm font-bold">
                                        {{ $other?->name ?? 'Pengguna' }}
                                    </p>
                                    <span class="shrink-0 font-mono text-[10px] text-neutral-400">
                                        {{ ($conv->last_message_at ?? $conv->created_at)?->format('H:i') }}
                                    </span>
                                </div>

                                <div class="mt-0.5 flex items-center gap-1.5">
                                    <span class="shrink-0 px-1 py-0.2 font-mono text-[9px] font-semibold uppercase {{ $isSeller ? 'bg-tag text-black' : 'border border-neutral-400 text-neutral-600 dark:border-neutral-600 dark:text-neutral-300' }}">
                                        {{ $isSeller ? 'Pembeli' : 'Penjual' }}
                                    </span>
                                    <p class="truncate font-mono text-[11px] font-medium text-neutral-600 dark:text-neutral-400">
                                        {{ $conv->product?->title ?? 'Barang dihapus' }}
                                    </p>
                                </div>

                                <div class="mt-1 flex items-center justify-between gap-2">
                                    <p class="truncate text-xs {{ $unread > 0 ? 'font-bold text-ink dark:text-white' : 'text-neutral-500' }}">
                                        @if ($conv->latestMessage)
                                            {{ $conv->latestMessage->sender_id === $currentUser->id ? 'Kamu: ' : '' }}{{ $conv->latestMessage->body }}
                                        @else
                                            <span class="italic">Belum ada pesan</span>
                                        @endif
                                    </p>

                                    @if ($unread > 0)
                                        <span class="inline-flex h-5 min-w-5 shrink-0 items-center justify-center bg-ink px-1.5 font-mono text-[10px] font-bold text-white dark:bg-tag dark:text-black">
                                            {{ $unread }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </aside>

            {{-- Kolom Kanan: Ruang Obrolan Aktif --}}
            <div class="{{ $showThreadOnMobile ? 'flex' : 'hidden lg:flex' }} flex-col lg:col-span-8">
                @if ($activeConversation)
                    @php
                        $otherUser = $activeConversation->otherUser($currentUser->id);
                        $product = $activeConversation->product;
                        $amISeller = $activeConversation->seller_id === $currentUser->id;
                    @endphp

                    {{-- Header Lawan Bicara --}}
                    <div class="flex items-center justify-between gap-3 border-b border-neutral-200 px-4 py-3 dark:border-neutral-800">
                        <div class="flex min-w-0 items-center gap-3">
                            <a
                                href="{{ route('chat.index') }}"
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center border border-neutral-300 font-mono text-xs hover:border-ink dark:border-neutral-700 lg:hidden"
                                aria-label="Kembali ke daftar chat"
                            >
                                ←
                            </a>

                            @if ($otherUser?->avatar_url)
                                <img
                                    src="{{ $otherUser->avatar_url }}"
                                    alt="{{ $otherUser->name }}"
                                    class="h-9 w-9 shrink-0 border border-ink object-cover dark:border-neutral-700"
                                >
                            @else
                                <span class="grid h-9 w-9 shrink-0 place-items-center bg-ink font-mono text-xs font-bold text-white dark:bg-tag dark:text-black">
                                    {{ $otherUser?->initials ?? 'U' }}
                                </span>
                            @endif

                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    @if ($otherUser?->username)
                                        <a href="{{ route('sellers.show', $otherUser) }}" class="truncate text-sm font-bold hover:underline">
                                            {{ $otherUser->name }}
                                        </a>
                                    @else
                                        <p class="truncate text-sm font-bold">{{ $otherUser?->name ?? 'Pengguna' }}</p>
                                    @endif

                                    @if ($otherUser?->isUnesaVerified())
                                        <x-unesa-badge size="xs" />
                                    @endif
                                </div>
                                <p class="truncate font-mono text-[11px] text-neutral-500">
                                    {{ $otherUser?->username ? '@' . $otherUser->username : '' }}
                                    {{ $otherUser?->study_program ? ' · ' . $otherUser->study_program : '' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Banner Info Barang Terkait --}}
                    @if ($product)
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-ink bg-stone-100 px-4 py-2.5 dark:border-neutral-700 dark:bg-neutral-900">
                            <a href="{{ route('products.show', $product) }}" class="flex min-w-0 items-center gap-3 hover:opacity-85">
                                <img
                                    src="{{ $product->image_url }}"
                                    alt="{{ $product->title }}"
                                    class="h-11 w-11 shrink-0 border border-neutral-300 object-cover dark:border-neutral-700"
                                >
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p class="truncate text-xs font-bold sm:text-sm">{{ $product->title }}</p>
                                        @if ($product->isSold())
                                            <span class="shrink-0 bg-red-600 px-1.5 py-0.5 font-mono text-[9px] font-bold uppercase text-white">
                                                Terjual
                                            </span>
                                        @endif
                                    </div>
                                    <p class="font-mono text-xs font-semibold text-ink dark:text-tag">
                                        {{ $product->formatted_price }}
                                    </p>
                                </div>
                            </a>

                            <div class="flex items-center gap-2 font-mono text-[11px]">
                                @if ($amISeller && ! $product->isSold())
                                    <button
                                        type="button"
                                        onclick="openChatSoldModal()"
                                        class="inline-flex h-8 items-center bg-emerald-600 px-3 font-semibold uppercase tracking-wider text-white transition hover:bg-emerald-700"
                                    >
                                        Tandai Terjual
                                    </button>
                                @endif

                                <a
                                    href="{{ route('products.show', $product) }}"
                                    class="inline-flex h-8 items-center border border-ink bg-white px-3 font-semibold uppercase tracking-wider hover:bg-ink hover:text-white dark:border-neutral-700 dark:bg-black dark:hover:border-tag"
                                >
                                    Detail
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- Area Bubble Pesan --}}
                    <div
                        id="chat-messages-box"
                        class="flex h-[46vh] flex-1 flex-col gap-2.5 overflow-y-auto bg-stone-50 p-4 dark:bg-black"
                    >
                        @forelse ($messages as $msg)
                            @php $isMine = $msg->sender_id === $currentUser->id; @endphp
                            <div
                                data-message-id="{{ $msg->id }}"
                                class="flex flex-col {{ $isMine ? 'items-end' : 'items-start' }}"
                            >
                                <div class="max-w-[82%] border px-3.5 py-2 text-sm leading-relaxed sm:max-w-[70%] {{ $isMine ? 'border-ink bg-ink text-white dark:border-tag dark:bg-tag dark:text-black' : 'border-neutral-300 bg-white text-ink dark:border-neutral-700 dark:bg-neutral-900 dark:text-white' }}">
                                    <p class="whitespace-pre-wrap break-words">{{ $msg->body }}</p>
                                </div>
                                <span class="mt-1 font-mono text-[10px] text-neutral-400">
                                    {{ $msg->created_at?->format('H:i') }}
                                </span>
                            </div>
                        @empty
                            <div id="chat-empty-hint" class="my-auto text-center font-mono text-xs text-neutral-500">
                                Kirim pesan pertama untuk menanyakan kondisi barang atau jadwal COD di kampus.
                            </div>
                        @endforelse
                    </div>

                    {{-- Chip Template Pesan Cepat (khusus pembeli saat barang tersedia) --}}
                    @if (! $amISeller && $product && ! $product->isSold())
                        <div class="flex gap-2 overflow-x-auto border-t border-neutral-200 bg-white px-4 py-2 font-mono text-[11px] dark:border-neutral-800 dark:bg-neutral-950">
                            @foreach ([
                                'Halo kak, barang ini masih ada?',
                                'Bisa COD di Kampus Ketintang?',
                                'Bisa COD di Kampus Lidah Wetan?',
                                'Boleh nego tipis kak?',
                            ] as $quickText)
                                <button
                                    type="button"
                                    onclick="fillQuickMessage('{{ $quickText }}')"
                                    class="shrink-0 border border-neutral-300 px-2.5 py-1 text-neutral-700 transition hover:border-ink hover:text-ink dark:border-neutral-700 dark:text-neutral-300 dark:hover:border-tag dark:hover:text-tag"
                                >
                                    {{ $quickText }}
                                </button>
                            @endforeach
                        </div>
                    @endif

                    {{-- Form Kirim Pesan --}}
                    <form
                        id="chat-send-form"
                        action="{{ route('chat.send', $activeConversation) }}"
                        method="POST"
                        class="flex items-end gap-2 border-t border-ink bg-white p-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                        @csrf
                        <textarea
                            id="chat-body-input"
                            name="body"
                            rows="1"
                            maxlength="2000"
                            required
                            placeholder="Tulis pesan... (Enter untuk kirim)"
                            class="max-h-28 min-h-[42px] flex-1 resize-none border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-ink dark:border-neutral-700 dark:bg-black dark:focus:border-tag"
                        ></textarea>

                        <button
                            id="chat-send-btn"
                            type="submit"
                            class="inline-flex h-[42px] shrink-0 items-center justify-center bg-ink px-5 font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:opacity-90 disabled:opacity-50 dark:bg-tag dark:text-black"
                        >
                            Kirim
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif
</section>

{{-- Modal Tandai Terjual langsung dari Chat (khusus Penjual) --}}
@if ($activeConversation && $activeConversation->seller_id === $currentUser->id && $activeConversation->product && ! $activeConversation->product->isSold())
    @php
        $chatProduct = $activeConversation->product;
        $chatBuyerId = $activeConversation->buyer_id;
    @endphp
    <div id="chat-sold-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4">
        <form
            action="{{ route('products.mark-sold', $chatProduct) }}"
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
                    onclick="closeChatSoldModal()"
                    class="font-mono text-sm text-neutral-500 hover:text-ink dark:hover:text-white"
                >
                    ✕
                </button>
            </div>

            <p class="mt-3 text-sm text-neutral-600 dark:text-neutral-400">
                Pilih pembeli untuk <strong class="text-ink dark:text-white">"{{ $chatProduct->title }}"</strong>:
            </p>

            <div class="mt-4 max-h-56 space-y-2 overflow-y-auto pr-1">
                @foreach ($potentialBuyers as $item)
                    @php $candidate = $item['user']; @endphp
                    <label class="flex cursor-pointer items-center justify-between gap-3 border border-neutral-300 p-3 transition has-[:checked]:border-ink has-[:checked]:bg-stone-100 dark:border-neutral-700 dark:has-[:checked]:border-tag dark:has-[:checked]:bg-neutral-900">
                        <div class="flex min-w-0 items-center gap-3">
                            <input
                                type="radio"
                                name="buyer_id"
                                value="{{ $candidate->id }}"
                                {{ $candidate->id === $chatBuyerId ? 'checked' : '' }}
                                class="accent-black dark:accent-tag"
                            >
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold">{{ $candidate->name }}</p>
                                <p class="truncate font-mono text-[11px] text-neutral-500">{{ '@' . $candidate->username }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 border border-neutral-400 px-1.5 py-0.5 font-mono text-[10px] font-semibold uppercase text-neutral-700 dark:border-neutral-600 dark:text-neutral-300">
                            {{ $item['source_label'] }}
                        </span>
                    </label>
                @endforeach

                <label class="flex cursor-pointer items-center gap-3 border border-neutral-300 p-3 transition has-[:checked]:border-ink has-[:checked]:bg-stone-100 dark:border-neutral-700 dark:has-[:checked]:border-tag dark:has-[:checked]:bg-neutral-900">
                    <input type="radio" name="buyer_id" value="" class="accent-black dark:accent-tag">
                    <div>
                        <p class="text-sm font-bold">Terjual di luar chat / Pembeli lainnya</p>
                        <p class="font-mono text-[11px] text-neutral-500">Pilih jika pembeli tidak ada di daftar atas.</p>
                    </div>
                </label>
            </div>

            <div class="mt-4">
                <label for="chat-sold-price" class="mb-1.5 block font-mono text-[11px] font-semibold uppercase tracking-wider text-neutral-500">
                    Harga Terjual (Rp)
                </label>
                <input
                    id="chat-sold-price"
                    type="text"
                    name="sold_price"
                    inputmode="numeric"
                    required
                    value="{{ number_format($chatProduct->price, 0, ',', '.') }}"
                    class="h-10 w-full border border-neutral-300 bg-white px-3 font-mono text-sm outline-none focus:border-ink dark:border-neutral-700 dark:bg-black dark:focus:border-tag"
                >
            </div>

            <div class="mt-5 grid grid-cols-2 gap-3 border-t border-dashed border-neutral-300 pt-4 font-mono text-xs dark:border-neutral-800">
                <button
                    type="button"
                    onclick="closeChatSoldModal()"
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
@endif

@if ($activeConversation)
<script>
    const messagesBox = document.getElementById('chat-messages-box');
    const sendForm = document.getElementById('chat-send-form');
    const bodyInput = document.getElementById('chat-body-input');
    const sendBtn = document.getElementById('chat-send-btn');

    const renderedMessageIds = new Set(
        Array.from(document.querySelectorAll('[data-message-id]'))
            .map(el => Number(el.dataset.messageId))
    );

    let lastMessageId = renderedMessageIds.size > 0
        ? Math.max(...renderedMessageIds)
        : 0;

    function scrollToBottom() {
        if (messagesBox) {
            messagesBox.scrollTop = messagesBox.scrollHeight;
        }
    }

    function escapeHtml(text) {
        return String(text ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function appendMessageBubble(msg) {
        const id = Number(msg.id);
        if (renderedMessageIds.has(id)) return;

        renderedMessageIds.add(id);
        if (id > lastMessageId) lastMessageId = id;

        document.getElementById('chat-empty-hint')?.remove();

        const wrapper = document.createElement('div');
        wrapper.dataset.messageId = id;
        wrapper.className = `flex flex-col ${msg.is_mine ? 'items-end' : 'items-start'}`;

        const bubbleClass = msg.is_mine
            ? 'border-ink bg-ink text-white dark:border-tag dark:bg-tag dark:text-black'
            : 'border-neutral-300 bg-white text-ink dark:border-neutral-700 dark:bg-neutral-900 dark:text-white';

        wrapper.innerHTML = `
            <div class="max-w-[82%] border px-3.5 py-2 text-sm leading-relaxed sm:max-w-[70%] ${bubbleClass}">
                <p class="whitespace-pre-wrap break-words">${escapeHtml(msg.body)}</p>
            </div>
            <span class="mt-1 font-mono text-[10px] text-neutral-400">${escapeHtml(msg.created_at)}</span>
        `;

        messagesBox.appendChild(wrapper);
        scrollToBottom();
    }

    function fillQuickMessage(text) {
        if (!bodyInput) return;
        bodyInput.value = text;
        bodyInput.focus();
    }

    bodyInput?.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendForm?.requestSubmit();
        }
    });

    sendForm?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const text = bodyInput.value.trim();
        if (!text) return;

        sendBtn.disabled = true;

        try {
            const response = await fetch(sendForm.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ body: text }),
            });

            if (response.ok) {
                const data = await response.json();
                if (data.message) {
                    appendMessageBubble(data.message);
                }
                bodyInput.value = '';
            }
        } finally {
            sendBtn.disabled = false;
            bodyInput.focus();
        }
    });

    // Polling pesan baru tiap 3.5 detik
    setInterval(async () => {
        try {
            const url = `{{ route('chat.messages', $activeConversation) }}?after_id=${lastMessageId}`;
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' },
            });
            if (!response.ok) return;

            const data = await response.json();
            (data.messages || []).forEach(appendMessageBubble);
        } catch (err) {
            // Abaikan error jaringan sementara
        }
    }, 3500);

    function openChatSoldModal() {
        const modal = document.getElementById('chat-sold-modal');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeChatSoldModal() {
        const modal = document.getElementById('chat-sold-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('chat-sold-price')?.addEventListener('input', function () {
        const digits = this.value.replace(/\D+/g, '');
        this.value = digits ? Number(digits).toLocaleString('id-ID') : '';
    });

    scrollToBottom();
</script>
@endif
@endsection