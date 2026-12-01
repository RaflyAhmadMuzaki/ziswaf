@props([
    'align' => 'left',
])

<td {{ $attributes->merge([
    'class' => 'px-6 py-4 text-sm leading-[22px] text-ink align-middle ' . ($align === 'right' ? 'text-right' : 'text-left'),
]) }}>
    {{ $slot }}
</td>
