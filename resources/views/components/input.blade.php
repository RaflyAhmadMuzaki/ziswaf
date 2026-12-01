@props([
    'name' => null,
    'id' => null,
    'label' => null,
    'type' => 'text',
    'value' => null,
    'helper' => null,
    'error' => null,
    'monospace' => false,
    'required' => false,
])

@php
    $inputId = $id ?? $name ?? 'input-' . \Illuminate\Support\Str::random(6);
    $resolvedError = $error;
    if (! $resolvedError && $name && isset($errors) && $errors->has($name)) {
        $resolvedError = $errors->first($name);
    }
    $hasError = filled($resolvedError);
    $resolvedValue = $name ? old($name, $value) : $value;
    $describedBy = collect([
        $helper ? "{$inputId}-helper" : null,
        $hasError ? "{$inputId}-error" : null,
    ])->filter()->implode(' ');
@endphp

<div class="w-full space-y-2">
    @if ($label)
        <label for="{{ $inputId }}" class="block text-xs font-medium leading-4 tracking-[0.02px] text-ink-muted">
            {{ $label }}
            @if ($required)
                <span class="text-danger-ink" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <input
        id="{{ $inputId }}"
        type="{{ $type }}"
        @if ($name) name="{{ $name }}" @endif
        @if (! is_null($resolvedValue)) value="{{ $resolvedValue }}" @endif
        @if ($required) required @endif
        @if ($hasError) aria-invalid="true" @endif
        @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->merge([
            'class' => implode(' ', array_filter([
                'w-full rounded-btn bg-white border px-4 py-3 text-sm text-ink placeholder:text-ink-muted/75 transition-colors focus:outline-none focus:ring-2',
                $monospace ? 'font-mono' : 'font-sans',
                $hasError
                    ? 'border-danger focus:border-danger focus:ring-danger/25'
                    : 'border-surface-border focus:border-primary focus:ring-primary/20',
            ])),
        ]) }}
    >

    @if ($helper)
        <p id="{{ $inputId }}-helper" class="text-xs leading-4 text-ink-muted">
            {{ $helper }}
        </p>
    @endif

    @if ($hasError)
        <p id="{{ $inputId }}-error" role="alert" class="text-xs font-medium leading-4 text-danger-ink">
            {{ $resolvedError }}
        </p>
    @endif
</div>
