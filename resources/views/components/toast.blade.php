@props([
    'id' => 'ziswaf-toast',
    'message' => null,
    'show' => false,
    'duration' => 4500,
])

@php
    $resolvedMessage = $message ?? session('success');
    $shouldAutoShow = $show || filled(session('success'));
@endphp

<div
    id="{{ $id }}"
    role="status"
    aria-live="polite"
    data-toast
    data-toast-auto="{{ $shouldAutoShow ? 'true' : 'false' }}"
    data-toast-duration="{{ $duration }}"
    {{ $attributes->merge([
        'class' => ($shouldAutoShow ? '' : 'hidden opacity-0 translate-y-1 pointer-events-none ') . 'fixed top-20 right-4 sm:right-8 z-50 max-w-sm bg-success-soft border border-success-border text-success-ink rounded-card px-4 py-3 shadow-sm flex items-center gap-2.5 transition-all duration-200',
    ]) }}
>
    <img src="{{ asset('assets/icons/toast-check.svg') }}" width="16" height="16" alt="" class="shrink-0">
    <p data-toast-message class="text-xs font-medium leading-4 tracking-[0.02px]">
        {{ $resolvedMessage ?: $slot }}
    </p>
    <button
        type="button"
        data-toast-close
        aria-label="Tutup notifikasi"
        class="ml-auto inline-flex items-center justify-center min-h-7 min-w-7 rounded-btn text-success-ink hover:bg-success-border/15 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-success-ink"
    >
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
            <path d="M6 6l12 12M18 6L6 18" />
        </svg>
    </button>
</div>
