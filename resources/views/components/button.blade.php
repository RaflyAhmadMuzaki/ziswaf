@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
])

@php
    $variants = [
        'primary' => 'bg-primary text-white border border-primary hover:bg-primary-dark focus-visible:outline-primary',
        'secondary' => 'bg-surface-muted text-primary border border-primary hover:bg-surface-track focus-visible:outline-primary',
        'danger' => 'bg-danger text-white border border-danger hover:bg-danger-ink focus-visible:outline-danger',
        'accent' => 'bg-accent text-ink border border-accent hover:bg-accent-hover focus-visible:outline-ink',
    ];

    $sizes = [
        'md' => 'min-h-11 px-6 py-3 text-sm leading-5',
        'sm' => 'min-h-9 px-3.5 py-2 text-xs leading-4',
    ];

    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-btn font-semibold transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed focus-visible:outline-2 focus-visible:outline-offset-2';
    $variantClasses = $variants[$variant] ?? $variants['primary'];
    $sizeClasses = $sizes[$size] ?? $sizes['md'];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "$baseClasses $variantClasses $sizeClasses"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "$baseClasses $variantClasses $sizeClasses"]) }}>
        {{ $slot }}
    </button>
@endif
