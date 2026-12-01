@props([
    'name',
    'size' => 'md',
])

@php
    $sizeClasses = match ($size) {
        'xs' => 'h-3.5 w-3.5',
        'sm' => 'h-4 w-4',
        'lg' => 'h-6 w-6',
        default => 'h-5 w-5',
    };
@endphp

<i
    data-lucide="{{ $name }}"
    aria-hidden="true"
    {{ $attributes->merge(['class' => "inline-block shrink-0 {$sizeClasses}"]) }}
></i>
