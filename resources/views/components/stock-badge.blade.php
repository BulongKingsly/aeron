@props(['product'])

@php
    [$classes, $dot] = match ($product->stock_status) {
        'Out of Stock' => ['bg-rose-500/15 text-rose-300 ring-rose-500/30', 'bg-rose-400'],
        'Low Stock' => ['bg-amber-500/15 text-amber-300 ring-amber-500/30', 'bg-amber-400'],
        default => ['bg-emerald-500/15 text-emerald-300 ring-emerald-500/30', 'bg-emerald-400'],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {$classes}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ $product->stock_status }} ({{ $product->stock }})
</span>
