@props(['product'])

<article class="group flex flex-col overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-950 transition hover:border-zinc-600">
    <div class="relative bg-[radial-gradient(circle_at_50%_45%,rgba(255,255,255,0.08),rgba(9,9,11,0.95))] p-5">
        <div class="flex items-center justify-between gap-2">
            <span class="rounded-md border border-white/10 bg-black/50 px-2 py-0.5 font-mono text-[11px] text-zinc-400">{{ $product->sku }}</span>
            <x-stock-badge :product="$product" />
        </div>

        <a href="{{ route('products.show', $product) }}" class="mt-4 flex h-44 items-center justify-center">
            <img
                src="{{ $product->image_url }}"
                alt="{{ $product->name }}"
                class="h-40 w-auto object-contain drop-shadow-[0_18px_24px_rgba(0,0,0,0.8)] transition duration-300 group-hover:scale-105"
            >
        </a>
    </div>

    <div class="flex flex-1 flex-col justify-between p-5 border-t border-zinc-900">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">
                    {{ $product->category?->name ?? 'Pod' }}
                </span>
                @if ($product->flavor)
                    <span class="rounded-full border border-zinc-700 bg-zinc-900 px-2.5 py-0.5 text-[11px] font-semibold text-zinc-200">
                        {{ $product->flavor }}
                    </span>
                @endif
            </div>

            <h3 class="mt-2 text-base font-bold leading-snug text-white group-hover:text-zinc-300 transition">
                <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
            </h3>

            <p class="mt-1.5 text-xs text-zinc-400 line-clamp-2 leading-relaxed">
                {{ $product->description ?: 'Authentic pod stocked and verified by Aeron.' }}
            </p>
        </div>

        <div class="mt-5 pt-4 border-t border-zinc-900 flex items-center justify-between gap-3">
            <div>
                <p class="text-xl font-extrabold text-white">{{ $product->formatted_price }}</p>
                @if ($product->supplier)
                    <p class="text-[11px] text-zinc-500">{{ $product->supplier->name }}</p>
                @endif
            </div>

            <div class="flex items-center gap-2">
                @can('manage-product', $product)
                    <a href="{{ route('products.edit', $product) }}" class="rounded-full border border-zinc-700 px-3 py-1.5 text-xs font-semibold text-zinc-300 hover:border-white hover:text-white transition">
                        Edit
                    </a>
                @endcan
                <a href="{{ route('products.show', $product) }}" class="rounded-full bg-white px-3.5 py-1.5 text-xs font-bold text-black hover:bg-zinc-200 transition">
                    Details
                </a>
            </div>
        </div>
    </div>
</article>
