@props([
    'title' => null,
    'subtitle' => null,
    'highlighted' => false,
    'padding' => 'p-6',
])

<div {{ $attributes->merge([
    'class' => 'bg-white rounded-card ' . ($highlighted ? 'border-2 border-primary' : 'border border-surface-border') . ' ' . $padding,
]) }}>
    @if (isset($header) || $title || $subtitle)
        <div class="pb-4 mb-4 border-b border-surface-border">
            @if (isset($header))
                {{ $header }}
            @else
                @if ($title)
                    <h3 class="text-base font-semibold leading-6 text-ink">{{ $title }}</h3>
                @endif
                @if ($subtitle)
                    <p class="mt-1 text-xs font-medium leading-4 text-ink-muted">{{ $subtitle }}</p>
                @endif
            @endif
        </div>
    @endif

    <div>
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="pt-4 mt-5 border-t border-surface-border">
            {{ $footer }}
        </div>
    @endif
</div>
