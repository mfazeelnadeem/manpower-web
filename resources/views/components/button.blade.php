@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'transition' => true,
])

@php
    $variantClasses = match ($variant) {
        'secondary' => 'bg-ivory text-navy-950 border border-sandstone/60 hover:border-sandstone hover:bg-sandstone-light/40',
        'outline' => 'bg-transparent text-navy-950 border border-navy-950/25 hover:border-navy-950 hover:bg-navy-950/5',
        'outline-light' => 'bg-transparent text-ivory border border-ivory/25 hover:border-sandstone hover:text-sandstone',
        'accent' => 'bg-accent-orange text-navy-950 border border-accent-orange hover:bg-accent-orange-hover hover:border-accent-orange-hover',
        'ghost' => 'bg-transparent text-navy-950 hover:text-brand-blue border border-transparent px-0',
        default => 'bg-navy-950 text-ivory border border-navy-950 hover:bg-brand-blue hover:border-brand-blue',
    };

    $sizeClasses = match ($size) {
        'sm' => 'px-4 py-2 text-xs tracking-[0.12em]',
        'lg' => 'px-7 py-3.5 text-sm tracking-[0.1em]',
        default => 'px-5 py-2.5 text-xs tracking-[0.12em]',
    };

    if ($variant === 'ghost') {
        $sizeClasses = 'py-1.5 text-xs tracking-[0.12em]';
    }

    $baseClasses = 'group inline-flex items-center justify-center gap-2.5 font-medium uppercase transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-orange cursor-pointer whitespace-nowrap';
    $classes = "{$baseClasses} {$variantClasses} {$sizeClasses}";
    $shouldTransition = $href && $transition && ! str_starts_with($href, '#');
@endphp

@if ($href)
    <a
        href="{{ $href }}"
        @if ($shouldTransition) data-transition @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => $classes]) }}
    >
        {{ $slot }}
    </button>
@endif
