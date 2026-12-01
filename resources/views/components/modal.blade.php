@props([
    'id' => 'ziswaf-modal',
    'title' => null,
    'subtitle' => null,
    'variant' => 'default',
    'open' => false,
    'maxWidth' => 'max-w-xl',
])

@php
    $isDanger = $variant === 'danger';
@endphp

<div
    id="{{ $id }}"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
    aria-hidden="{{ $open ? 'false' : 'true' }}"
    data-modal
    class="{{ $open ? 'flex' : 'hidden' }} fixed inset-0 z-50 items-center justify-center p-4 bg-ink/45 backdrop-blur-sm"
>
    <div {{ $attributes->merge([
        'class' => "w-full $maxWidth bg-white/95 backdrop-blur-xl rounded-modal p-6 sm:p-8 shadow-xl border-2 " . ($isDanger ? 'border-danger' : 'border-surface-border'),
    ]) }}>
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-4">
                @if ($isDanger)
                    <div class="size-12 rounded-btn bg-danger border border-danger flex items-center justify-center shrink-0">
                        <img src="{{ asset('assets/icons/modal-alert.svg') }}" width="24" height="24" alt="" class="shrink-0">
                    </div>
                @endif
                <div>
                    @if ($title)
                        <h2 id="{{ $id }}-title" class="text-xl font-semibold leading-7 tracking-[-0.01px] text-ink">
                            {{ $title }}
                        </h2>
                    @endif
                    @if ($subtitle)
                        <p class="mt-1 text-sm leading-[22px] text-ink-muted">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>
            </div>

            <button
                type="button"
                data-modal-close
                data-modal-focus
                aria-label="Tutup dialog"
                class="inline-flex items-center justify-center min-h-9 min-w-9 rounded-btn text-ink-muted hover:bg-surface-muted hover:text-ink transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            >
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        <div class="mt-6 text-sm leading-[22px] text-ink-muted">
            {{ $slot }}
        </div>

        @if (isset($footer))
            <div class="mt-6 flex flex-wrap items-center justify-end gap-4">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
