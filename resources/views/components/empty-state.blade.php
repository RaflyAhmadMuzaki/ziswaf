@props([
    'title' => 'Belum ada data',
    'description' => null,
])

<div {{ $attributes->merge([
    'class' => 'bg-white border border-surface-border rounded-card px-6 py-12 text-center flex flex-col items-center justify-center gap-4',
]) }}>
    <div class="size-14 rounded-full bg-surface-muted border border-surface-border flex items-center justify-center shrink-0">
        @if (isset($icon))
            {{ $icon }}
        @else
            <img src="{{ asset('assets/icons/footer-shield.svg') }}" width="24" height="24" alt="" class="shrink-0">
        @endif
    </div>

    <div class="max-w-md space-y-1.5">
        <h3 class="text-base font-semibold leading-6 text-ink">
            {{ $title }}
        </h3>
        @if ($description)
            <p class="text-sm leading-[22px] text-ink-muted">
                {{ $description }}
            </p>
        @endif
    </div>

    @if (isset($action))
        <div class="pt-1">
            {{ $action }}
        </div>
    @endif
</div>
