<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NesaThrift - Marketplace Barang Bekas Kampus')</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,400..900&family=IBM+Plex+Mono:wght@400;500;600&display=swap">
    <script>
        (function () {
            try {
                const saved = localStorage.getItem('nt-theme');
                const isDark = saved ? saved === 'dark' : true;
                document.documentElement.classList.toggle('dark', isDark);
            } catch (e) {}
        })();
    </script>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Archivo', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"IBM Plex Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace']
                    },
                    colors: {
                        ink: '#0B0B0C',
                        bone: '#ECEDEF',
                        tag: '#FFD60A',
                        cobalt: '#2340FF'
                    },
                    keyframes: {
                        fadeUp: {
                            '0%': { opacity: '0', transform: 'translateY(14px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        swing: {
                            '0%,100%': { transform: 'rotate(-2deg)' },
                            '30%': { transform: 'rotate(3deg)' },
                            '60%': { transform: 'rotate(-4deg)' }
                        },
                        wipe: {
                            '0%': { clipPath: 'inset(0 100% 0 0)' },
                            '100%': { clipPath: 'inset(0 0 0 0)' }
                        },
                        marquee: {
                            '0%': { transform: 'translateX(0)' },
                            '100%': { transform: 'translateX(-50%)' }
                        }
                    },
                    animation: {
                        'fade-up': 'fadeUp .45s cubic-bezier(.22,1,.36,1)',
                        swing: 'swing .7s ease-in-out',
                        wipe: 'wipe .6s .25s cubic-bezier(.65,0,.35,1) backwards',
                        marquee: 'marquee 35s linear infinite'
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body
    x-data="{
        dark: document.documentElement.classList.contains('dark'),
        profileOpen: false,
        toggleTheme() {
            this.dark = !this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            try { localStorage.setItem('nt-theme', this.dark ? 'dark' : 'light'); } catch (e) {}
        }
    }"
    class="flex min-h-screen flex-col bg-bone font-sans text-ink antialiased dark:bg-black dark:text-neutral-100 motion-reduce:[&_*]:!animate-none motion-reduce:[&_*]:!transition-none"
>
    {{-- NAVBAR --}}
    <header class="sticky top-0 z-40 border-b border-neutral-300 bg-bone dark:border-neutral-800 dark:bg-black">
        <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-2.5">
                <span class="relative grid h-9 w-9 place-items-center bg-tag font-mono text-xs font-semibold text-black transition duration-300 group-hover:-rotate-6">
                    <span class="absolute left-1 top-1 h-1.5 w-1.5 rounded-full bg-bone dark:bg-black"></span>NT
                </span>
                <span class="hidden text-2xl font-black uppercase tracking-tight [font-stretch:75%] sm:block">
                    Nesa<span class="font-light">Thrift</span>
                </span>
            </a>

            {{-- Search Desktop --}}
            <form action="{{ route('home') }}#katalog" method="GET" class="relative hidden max-w-lg flex-1 sm:block">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"
                    class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-400">
                    <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari kalkulator, buku, jaket, perabot kos"
                    class="h-10 w-full border border-neutral-300 bg-white pl-9 pr-9 text-sm outline-none placeholder:text-neutral-400 focus:border-ink dark:border-neutral-800 dark:bg-neutral-950 dark:focus:border-tag"
                >
                @if(request()->filled('q'))
                    <a
                        href="{{ route('home', request()->except('q', 'page')) }}#katalog"
                        aria-label="Hapus pencarian"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 font-mono text-base leading-none text-neutral-400 transition hover:text-ink dark:hover:text-tag"
                    >
                        &times;
                    </a>
                @endif
            </form>

            {{-- Aksi Pojok Kanan Atas --}}
            <div class="ml-auto flex shrink-0 items-center gap-1.5">
                {{-- Toggle Tema --}}
                <button
                    type="button"
                    @click="toggleTheme()"
                    class="grid h-10 w-10 place-items-center transition hover:bg-black/5 dark:hover:bg-white/10"
                    aria-label="Ganti tema"
                >
                    <svg x-show="dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                        <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
                    </svg>
                    <svg x-show="!dark" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                    </svg>
                </button>

                @auth
                    @php
                        $unreadChatCount = \App\Models\Message::whereNull('read_at')
                            ->where('sender_id', '!=', auth()->id())
                            ->whereHas('conversation', function ($q) {
                                $q->where('buyer_id', auth()->id())
                                  ->orWhere('seller_id', auth()->id());
                            })
                            ->count();

                        $unreadNotifCount = auth()->user()->unreadNotificationsCount();

                        $initials = collect(explode(' ', trim(auth()->user()->name ?? 'U')))
                            ->filter()
                            ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                            ->take(2)
                            ->implode('');
                    @endphp

                    {{-- Tombol Riwayat Notifikasi --}}
                    <a
                        href="{{ route('notifications.index') }}"
                        aria-label="Riwayat notifikasi"
                        title="Notifikasi"
                        class="relative grid h-10 w-10 place-items-center transition hover:bg-black/5 dark:hover:bg-white/10 {{ request()->routeIs('notifications.*') ? 'bg-black/5 text-cobalt dark:bg-white/10 dark:text-tag' : '' }}"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                        </svg>
                        @if($unreadNotifCount > 0)
                            <span class="absolute right-1 top-1 inline-flex h-4 min-w-4 items-center justify-center bg-red-600 px-1 font-mono text-[10px] font-bold leading-none text-white">
                                {{ $unreadNotifCount > 99 ? '99+' : $unreadNotifCount }}
                            </span>
                        @endif
                    </a>

                    {{-- Tombol Kotak Masuk / Chat Web --}}
                    <a
                        href="{{ route('chat.index') }}"
                        aria-label="Pesan masuk"
                        title="Chat"
                        class="relative grid h-10 w-10 place-items-center transition hover:bg-black/5 dark:hover:bg-white/10 {{ request()->routeIs('chat.*') ? 'bg-black/5 text-cobalt dark:bg-white/10 dark:text-tag' : '' }}"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                        @if($unreadChatCount > 0)
                            <span class="absolute right-1 top-1 inline-flex h-4 min-w-4 items-center justify-center bg-red-600 px-1 font-mono text-[10px] font-bold leading-none text-white">
                                {{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}
                            </span>
                        @endif
                    </a>

                    <a
                        href="{{ route('products.create') }}"
                        class="hidden h-10 items-center gap-1.5 bg-tag px-4 font-mono text-xs font-semibold uppercase tracking-wider text-black transition hover:-translate-y-0.5 active:translate-y-0 sm:inline-flex"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        Jual Barang
                    </a>

                    <div class="relative" @click.outside="profileOpen = false">
                        <button
                            type="button"
                            @click="profileOpen = !profileOpen"
                            class="flex items-center gap-1.5"
                            aria-label="Menu akun"
                        >
                            @if(auth()->user()->avatar_url)
                                <img
                                    src="{{ auth()->user()->avatar_url }}"
                                    alt="{{ auth()->user()->name }}"
                                    class="h-9 w-9 border border-ink object-cover dark:border-neutral-700"
                                >
                            @else
                                <span class="grid h-9 w-9 place-items-center bg-ink font-mono text-xs font-semibold text-white dark:bg-white dark:text-black">
                                    {{ $initials ?: 'U' }}
                                </span>
                            @endif
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="hidden h-4 w-4 text-neutral-500 sm:block">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>

                        <div
                            x-show="profileOpen"
                            x-cloak
                            x-transition.origin.top.right.duration.150ms
                            class="absolute right-0 mt-2 w-60 border border-ink bg-white dark:border-neutral-700 dark:bg-neutral-950"
                        >
                            <div class="border-b border-neutral-200 px-4 py-3 dark:border-neutral-800">
                                <p class="truncate text-sm font-bold">{{ auth()->user()->name }}</p>
                                @if(!empty(auth()->user()->username))
                                    <p class="truncate font-mono text-xs text-neutral-500">{{ '@' . auth()->user()->username }}</p>
                                @endif
                            </div>

                            @if(auth()->user()->isStaff())
                                <a href="{{ route('admin.index') }}" class="flex items-center justify-between border-b border-neutral-200 bg-tag/15 px-4 py-2.5 text-sm font-semibold hover:bg-tag/25 dark:border-neutral-800">
                                    <span class="flex items-center gap-3">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                        </svg>
                                        Panel {{ auth()->user()->isOwner() ? 'Owner' : 'Admin' }}
                                    </span>
                                    <span class="bg-tag px-1.5 py-0.5 font-mono text-[10px] font-bold uppercase text-black">
                                        {{ auth()->user()->role }}
                                    </span>
                                </a>
                            @endif

                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-neutral-100 dark:hover:bg-neutral-900">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                    <rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/>
                                </svg>
                                Lapak Saya
                            </a>

                            <a href="{{ route('notifications.index') }}" class="flex items-center justify-between px-4 py-2.5 text-sm hover:bg-neutral-100 dark:hover:bg-neutral-900">
                                <span class="flex items-center gap-3">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                                    </svg>
                                    Notifikasi
                                </span>
                                @if($unreadNotifCount > 0)
                                    <span class="bg-red-600 px-1.5 py-0.5 font-mono text-[10px] font-bold text-white">
                                        {{ $unreadNotifCount }}
                                    </span>
                                @endif
                            </a>

                            <a href="{{ route('chat.index') }}" class="flex items-center justify-between px-4 py-2.5 text-sm hover:bg-neutral-100 dark:hover:bg-neutral-900">
                                <span class="flex items-center gap-3">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                    Pesan Chat
                                </span>
                                @if($unreadChatCount > 0)
                                    <span class="bg-red-600 px-1.5 py-0.5 font-mono text-[10px] font-bold text-white">
                                        {{ $unreadChatCount }}
                                    </span>
                                @endif
                            </a>

                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-neutral-100 dark:hover:bg-neutral-900">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                                </svg>
                                Edit Profil
                            </a>

                            <a href="{{ route('products.create') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-neutral-100 dark:hover:bg-neutral-900 sm:hidden">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                    <path d="M12 5v14M5 12h14"/>
                                </svg>
                                Jual Barang
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="border-t border-neutral-200 dark:border-neutral-800">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-3 px-4 py-2.5 text-left text-sm font-semibold text-red-600 hover:bg-red-500/10 dark:text-red-400">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                                    </svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth

                @guest
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex h-10 items-center px-3 font-mono text-xs font-semibold uppercase tracking-wider transition hover:bg-black/5 dark:hover:bg-white/10"
                    >
                        Masuk
                    </a>
                    <a
                        href="{{ route('register') }}"
                        class="inline-flex h-10 items-center bg-ink px-4 font-mono text-xs font-semibold uppercase tracking-wider text-white transition hover:opacity-90 dark:bg-tag dark:text-black"
                    >
                        Daftar
                    </a>
                @endguest
            </div>
        </div>

        {{-- Search Mobile --}}
        <form action="{{ route('home') }}" method="GET" class="px-4 pb-3 sm:hidden">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <div class="relative">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"
                    class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-400">
                    <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari barang di kampus"
                    class="h-10 w-full border border-neutral-300 bg-white pl-9 pr-3 text-sm outline-none placeholder:text-neutral-400 focus:border-ink dark:border-neutral-800 dark:bg-neutral-950 dark:focus:border-tag"
                >
            </div>
        </form>
    </header>

    {{-- Banner Peringatan dari Admin/Owner --}}
    @auth
        @php $unreadWarnings = auth()->user()->unreadWarnings; @endphp
        @if($unreadWarnings->isNotEmpty())
            <div class="mx-auto w-full max-w-7xl space-y-2 px-4 pt-4">
                @foreach($unreadWarnings as $warning)
                    <div class="flex flex-wrap items-center justify-between gap-3 border border-ink bg-tag px-4 py-3 text-black">
                        <div class="text-xs">
                            <span class="font-mono font-bold uppercase tracking-wider">Peringatan Moderator:</span>
                            <span class="ml-1 font-medium">{{ $warning->message }}</span>
                        </div>
                        <form method="POST" action="{{ route('warnings.dismiss', $warning) }}" class="shrink-0">
                            @csrf
                            <button type="submit" class="bg-ink px-3 py-1.5 font-mono text-[11px] font-semibold uppercase tracking-wider text-white transition hover:opacity-90">
                                Saya Mengerti
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    @endauth

    {{-- Flash Message --}}
    @if(session('status') || session('success') || session('error'))
        <div class="mx-auto w-full max-w-7xl px-4 pt-4">
            @if(session('status') || session('success'))
                <div class="border border-ink bg-tag px-4 py-3 font-mono text-xs font-medium text-black">
                    {{ session('status') ?? session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="border border-red-600 bg-red-600/10 px-4 py-3 font-mono text-xs font-medium text-red-600 dark:text-red-400">
                    {{ session('error') }}
                </div>
            @endif
        </div>
    @endif

    {{-- KONTEN UTAMA --}}
    <main class="mx-auto w-full max-w-7xl flex-1 px-4 pb-16 pt-6">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('partials.footer')
    
    @stack('scripts')
</body>
</html>