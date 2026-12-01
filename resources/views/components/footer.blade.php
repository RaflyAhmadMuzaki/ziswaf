@props([
    'brandText' => 'AmanahZis — Arsitektur Privacy-First & Etika Islam',
    'badgeText' => 'AES-256-GCM PROTECTED',
])

<footer {{ $attributes->merge(['class' => 'bg-white border-t border-surface-border']) }}>
    <div class="max-w-container mx-auto px-4 sm:px-8 py-6 sm:py-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <img src="{{ asset('assets/icons/footer-shield.svg') }}" width="16" height="16" alt="" class="shrink-0">
            <span class="text-sm text-ink-muted leading-[22px]">{{ $brandText }}</span>
        </div>

        <span class="font-mono text-xs font-medium leading-4 text-privacy">
            {{ $badgeText }}
        </span>
    </div>
</footer>
