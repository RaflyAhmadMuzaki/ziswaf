<div {{ $attributes->merge(['class' => 'bg-white border border-surface-border rounded-card overflow-hidden']) }}>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            @if (isset($head))
                <thead class="bg-surface-muted border-b border-surface-border">
                    <tr>
                        {{ $head }}
                    </tr>
                </thead>
            @endif

            <tbody class="divide-y divide-surface-border">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
