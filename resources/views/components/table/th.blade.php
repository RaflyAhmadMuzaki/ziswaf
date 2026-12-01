@props([
    'align' => 'left',
])

<th {{ $attributes->merge([
    'scope' => 'col',
    'class' => 'px-6 py-4 text-xs font-medium uppercase tracking-[0.6px] leading-4 text-ink whitespace-nowrap ' . ($align === 'right' ? 'text-right' : 'text-left'),
]) }}>
    {{ $slot }}
</th>
