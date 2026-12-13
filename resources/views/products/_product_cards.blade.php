@foreach($products as $product)
    @php
        $productTitle = $product->title ?? $product->name;
        $usageLabel = $product->usage_duration_label ?? $product->usage_duration ?? null;
        $imageUrl = $product->image_url
            ?? ($product->image_path
                ? (str_starts_with($product->image_path, 'http')
                    ? $product->image_path
                    : asset('storage/' . ltrim($product->image_path, '/')))
                : null);
        $sellerHandle = $product->seller?->username ?? $product->seller?->name ?? 'penjual';
    @endphp

    <article class="group border bg-white transition-colors duration-200 dark:bg-neutral-950 {{ $product->isBoosted() ? 'border-ink ring-1 ring-ink dark:border-tag dark:ring-tag' : 'border-neutral-300 hover:border-ink dark:border-neutral-800 dark:hover:border-tag' }}">
        <a href="{{ route('products.show', $product) }}" class="block">
            <div class="relative aspect-square overflow-hidden bg-stone-200 dark:bg-neutral-900">
                @if($imageUrl)
                    <img
                        src="{{ $imageUrl }}"
                        alt="{{ $productTitle }}"
                        loading="lazy"
                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                    >
                @else
                    <div class="absolute inset-0 bg-[repeating-linear-gradient(135deg,transparent_0_10px,rgba(0,0,0,.06)_10px_11px)] dark:bg-[repeating-linear-gradient(135deg,transparent_0_10px,rgba(255,255,255,.06)_10px_11px)]"></div>
                    <div class="absolute inset-0 grid place-items-center text-neutral-400 dark:text-neutral-700">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="h-10 w-10">
                            <rect x="3" y="3" width="18" height="18"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/>
                        </svg>
                    </div>
                @endif

                @if(!empty($usageLabel))
                    <span class="absolute left-0 top-0 max-w-[85%] truncate bg-ink px-2 py-1 font-mono text-[10px] font-medium uppercase tracking-wider text-white dark:bg-white dark:text-black">
                        {{ $usageLabel }}
                    </span>
                @endif

                @if($product->isBoosted())
                    <span class="absolute right-0 top-0 bg-cobalt px-2 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-white dark:bg-tag dark:text-black">
                        ★ Boost
                    </span>
                @endif

                <span class="absolute bottom-2 left-2 max-w-[calc(100%-1rem)] origin-top-left -rotate-2 truncate bg-tag px-2 py-1 font-mono text-xs font-semibold text-black group-hover:animate-swing sm:text-sm">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </span>
            </div>

            <div class="p-3">
                <p class="truncate font-mono text-[10px] uppercase tracking-[.16em] text-neutral-500 dark:text-neutral-400">
                    {{ $product->category->name ?? 'Umum' }}
                </p>
                <h3 class="mt-1 line-clamp-2 min-h-[2.4rem] text-sm font-semibold leading-tight">
                    {{ $productTitle }}
                </h3>
                <div class="mt-3 flex items-center justify-between gap-2 border-t border-dashed border-neutral-300 pt-2 font-mono text-[11px] text-neutral-500 dark:border-neutral-800">
                    <span class="flex min-w-0 items-center gap-1">
                        <span class="truncate">{{ '@' . $sellerHandle }}</span>
                        @if($product->seller?->isUnesaVerified())
                            <span title="Terverifikasi Mahasiswa UNESA" class="inline-flex h-3.5 w-3.5 shrink-0 items-center justify-center bg-cobalt text-white dark:bg-tag dark:text-black">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="h-2.5 w-2.5">
                                    <path d="M20 6 9 17l-5-5"/>
                                </svg>
                            </span>
                        @endif
                    </span>
                </div>
            </div>
        </a>
    </article>
@endforeach