@props([
    'label',
    'value',
    'note' => null,
    'tone' => 'default',
    'monospaceNote' => false,
])

@php
    $valueTones = [
        'default' => 'text-ink',
        'primary' => 'text-primary',
        'privacy' => 'text-privacy',
        'danger' => 'text-danger-ink',
    ];

    $valueClass = $valueTones[$tone] ?? $valueTones['default'];
@endphp

<div {{ $attributes->merge(['class' => 'bg-white border border-surface-border rounded-card p-6 flex flex-col justify-between gap-3']) }}>
    <div class="flex items-start justify-between gap-3">
        <span class="text-xs font-medium uppercase tracking-[0.6px] leading-4 text-ink-muted">
            {{ $label }}
        </span>
        @if (isset($icon))
            <span class="shrink-0">{{ $icon }}</span>
        @endif
    </div>

    <div class="text-2xl sm:text-[28px] font-bold tracking-tight leading-tight {{ $valueClass }}">
        {{ $value }}
    </div>

    @if ($note)
        <p class="{{ $monospaceNote ? 'font-mono text-xs text-privacy' : 'text-xs font-medium text-ink-muted' }} leading-4">
            {{ $note }}
        </p>
    @endif
</div>
