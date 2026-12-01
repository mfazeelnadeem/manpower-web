@props([
    'index' => null,
    'eyebrow' => null,
    'title' => null,
    'lead' => null,
    'align' => 'left',
    'tone' => 'light',
    'as' => 'h2',
])

@php
    $isDarkSurface = $tone === 'dark';
    $alignClasses = $align === 'center' ? 'text-center items-center mx-auto' : 'text-left items-start';
    $titleColor = $isDarkSurface ? 'text-ivory' : 'text-navy-950';
    $leadColor = $isDarkSurface ? 'text-ivory/75' : 'text-ink-muted';
    $eyebrowColor = $isDarkSurface ? 'text-sandstone' : 'text-brand-blue';
    $tag = in_array($as, ['h1', 'h2', 'h3'], true) ? $as : 'h2';
    $headingClasses = $tag === 'h1'
        ? 'text-4xl sm:text-5xl lg:text-6xl font-semibold tracking-[-0.025em] leading-[1.06]'
        : 'text-3xl sm:text-4xl font-semibold tracking-[-0.02em] leading-[1.12]';
@endphp

<div {{ $attributes->merge(['class' => "flex flex-col gap-4 max-w-3xl {$alignClasses}"]) }}>
    @if ($index || $eyebrow)
        <div class="inline-flex items-center gap-3 font-mono text-xs uppercase tracking-[0.18em] {{ $eyebrowColor }}">
            <span class="h-px w-6 bg-accent-orange" aria-hidden="true"></span>
            <span>
                @if ($index)
                    <span class="font-medium">{{ $index }}</span>
                @endif
                @if ($index && $eyebrow)
                    <span class="mx-1.5 opacity-45" aria-hidden="true">//</span>
                @endif
                @if ($eyebrow)
                    <span>{{ $eyebrow }}</span>
                @endif
            </span>
        </div>
    @endif

    <{{ $tag }} class="{{ $headingClasses }} {{ $titleColor }}">
        {{ $title ?? $slot }}
    </{{ $tag }}>

    @if ($lead)
        <p class="text-base sm:text-lg leading-relaxed {{ $leadColor }} max-w-2xl">
            {{ $lead }}
        </p>
    @endif
</div>
