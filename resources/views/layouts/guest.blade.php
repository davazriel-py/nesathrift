<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NesaThrift')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@75..125,400..900&family=IBM+Plex+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        (function () {
            const saved = localStorage.getItem('theme') || localStorage.getItem('nesathrift-theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
</head>
<body class="min-h-screen bg-bone font-sans text-ink antialiased selection:bg-tag selection:text-black dark:bg-black dark:text-neutral-100">
    <div class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-4 py-12">
        {{-- Header Brand & Toggle Tema --}}
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                <span class="inline-flex h-9 w-9 items-center justify-center bg-tag font-mono text-sm font-bold tracking-tighter text-black">
                    NT
                </span>
                <span class="text-xl font-black uppercase tracking-tight [font-stretch:75%]">
                    NesaThrift
                </span>
            </a>

            <button
                type="button"
                onclick="
                    const isDark = document.documentElement.classList.toggle('dark');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                "
                aria-label="Ganti tema"
                class="inline-flex h-9 w-9 items-center justify-center border border-neutral-300 bg-white text-neutral-700 transition hover:border-ink dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-300 dark:hover:border-tag"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="hidden h-4 w-4 dark:block">
                    <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
                </svg>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="block h-4 w-4 dark:hidden">
                    <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                </svg>
            </button>
        </div>

        {{-- Card Konten --}}
        <div class="border border-ink bg-white p-6 sm:p-8 dark:border-neutral-700 dark:bg-neutral-950">
            @if (session('status'))
                <div class="mb-5 border border-ink bg-tag/25 p-3 font-mono text-xs text-ink dark:border-tag dark:text-tag">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('warning'))
                <div class="mb-5 border border-amber-500 bg-amber-500/15 p-3 font-mono text-xs text-amber-800 dark:text-amber-300">
                    {{ session('warning') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>