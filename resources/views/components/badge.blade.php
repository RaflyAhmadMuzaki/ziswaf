@props([
    'variant' => 'privacy',
    'monospace' => false,
    'solid' => false,
])

@php
    $variants = [
        'pending' => 'bg-warning-soft text-warning-ink border-accent/60',
        'verified' => 'bg-success-soft text-success-ink border-success-border/50',
        'rejected' => 'bg-danger-soft text-danger-ink border-danger/40',
        'privacy' => $solid
            ? 'bg-privacy text-white border-privacy'
            : 'bg-privacy-soft text-privacy-ink border-privacy/30',
    ];

    $dotColors = [
        'pending' => 'bg-warning-ink',
        'verified' => 'bg-success-ink',
        'rejected' => 'bg-danger-ink',
        'privacy' => $solid ? 'bg-white' : 'bg-privacy-ink',
    ];

    $variantClasses = $variants[$variant] ?? $variants['privacy'];
    $dotClasses = $dotColors[$variant] ?? $dotColors['privacy'];
    $fontClasses = $monospace ? 'font-mono text-xs font-medium' : 'font-sans text-xs font-medium tracking-[0.02px]';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-3 py-1 leading-4 $variantClasses $fontClasses"]) }}>
    @if ($variant === 'privacy' && $solid)
        <img src="{{ asset('assets/icons/privacy-lock.svg') }}" width="14" height="14" alt="" class="shrink-0">
    @else
        <span class="size-1.5 rounded-full shrink-0 {{ $dotClasses }}" aria-hidden="true"></span>
    @endif
    <span>{{ $slot }}</span>
</span>
