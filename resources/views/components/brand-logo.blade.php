@props([
    'variant' => 'dark',
    'size' => 'md',
    'showSubtitle' => true,
])

@php
    $logoRelativePath = config("site.logos.{$variant}", config('site.logos.dark'));
    $hasLocalLogoFile = $logoRelativePath && file_exists(public_path($logoRelativePath));

    $heightClass = match ($size) {
        'sm' => 'h-7',
        'lg' => 'h-12',
        default => 'h-9',
    };

    $isLightOnDark = $variant === 'light';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    @if ($hasLocalLogoFile)
        <img
            src="{{ asset($logoRelativePath) }}"
            alt="{{ config('site.brand.legal_name') }}"
            class="block {{ $heightClass }} w-auto max-w-full object-contain select-none"
            decoding="async"
        >
    @else
        {{-- Architectural fallback emblem shown until the two supplied TAQDEES logo images are placed in public/images/brand/ --}}
        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center border {{ $isLightOnDark ? 'border-sandstone/45 bg-navy-900 text-sandstone' : 'border-navy-950/20 bg-navy-950 text-sandstone' }}">
            <svg viewBox="0 0 32 32" fill="none" class="h-5 w-5" aria-hidden="true">
                <path d="M5 7H27M16 7V26M9 12H23" stroke="currentColor" stroke-width="1.8" stroke-linecap="square" />
                <path d="M16 26L21 21" stroke="#F58220" stroke-width="1.8" stroke-linecap="square" />
            </svg>
        </span>
        <span class="flex flex-col leading-none">
            <span class="font-sans text-[15px] font-semibold tracking-[0.2em] uppercase {{ $isLightOnDark ? 'text-ivory' : 'text-navy-950' }}">
                {{ config('site.brand.name') }}
            </span>
            @if ($showSubtitle)
                <span class="mt-1 font-mono text-[10px] tracking-[0.14em] uppercase {{ $isLightOnDark ? 'text-sandstone/80' : 'text-ink-muted' }}">
                    Technical Services L.L.C S.O.C.
                </span>
            @endif
        </span>
    @endif
</span>
