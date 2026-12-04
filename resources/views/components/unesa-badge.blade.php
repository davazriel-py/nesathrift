@props(['size' => 'sm'])

@php
    $sizeClass = $size === 'xs'
        ? 'px-1.5 py-0.5 text-[10px] gap-1'
        : 'px-2 py-0.5 text-[11px] gap-1.5';
@endphp

<span
    title="Terverifikasi Mahasiswa UNESA"
    {{ $attributes->merge([
        'class' => "inline-flex items-center border border-cobalt bg-cobalt/10 font-mono font-semibold uppercase tracking-wider text-cobalt dark:border-tag/60 dark:bg-tag/15 dark:text-tag {$sizeClass}"
    ]) }}
>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3 shrink-0">
        <path d="M20 6 9 17l-5-5"/>
    </svg>
    <span>Terverifikasi UNESA</span>
</span>