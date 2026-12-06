<x-layout :title="$product->name">
    <section class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-4 space-y-6">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <a href="{{ route('products.index') }}" class="text-sm font-medium text-zinc-400 hover:text-white">
                &larr; Back to Products
            </a>

            <div class="flex items-center gap-2 flex-wrap">
                @auth
                    <a href="{{ route('products.create', ['category_id' => $product->category_id]) }}" class="rounded-full border border-zinc-700 bg-zinc-900 px-4 py-2 text-xs font-semibold text-zinc-200 hover:border-white hover:text-white">
                        + Add Another Flavor
                    </a>
                @endauth
                @can('manage-product', $product)
                    <a href="{{ route('products.edit', $product) }}" class="rounded-full bg-white px-4 py-2 text-xs font-bold text-black hover:bg-zinc-200">
                        Edit Product
                    </a>
                    <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this product and its stock logs?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-full border border-rose-500/40 bg-rose-500/15 px-4 py-2 text-xs font-semibold text-rose-300 hover:bg-rose-500/25 cursor-pointer">
                            Delete
                        </button>
                    </form>
                @endcan
            </div>
        </div>

        {{-- Product Hero Detail Card --}}
        <div class="overflow-hidden rounded-3xl border border-zinc-800 bg-zinc-950">
            <div class="grid md:grid-cols-12">
                <div class="md:col-span-5 bg-[radial-gradient(circle_at_50%_45%,rgba(255,255,255,0.1),rgba(5,5,7,1))] p-8 flex items-center justify-center border-b md:border-b-0 md:border-r border-zinc-900">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-64 w-auto object-contain drop-shadow-[0_24px_32px_rgba(0,0,0,0.85)]">
                </div>

                <div class="md:col-span-7 p-6 sm:p-8 flex flex-col justify-between space-y-6">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded-md border border-zinc-800 bg-black px-2.5 py-1 font-mono text-xs text-zinc-400">{{ $product->sku }}</span>
                            <x-stock-badge :product="$product" />
                        </div>

                        <h1 class="mt-4 text-2xl sm:text-3xl font-extrabold tracking-tight text-white" style="font-family: 'Syne', sans-serif;">
                            {{ $product->name }}
                        </h1>

                        <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-zinc-400">
                            @if ($product->flavor)
                                <span class="rounded-full border border-white/20 bg-white/10 px-3 py-0.5 font-semibold text-white">Flavor: {{ $product->flavor }}</span>
                            @endif
                            <span>Line: <a href="{{ route('categories.show', $product->category) }}" class="text-white hover:underline">{{ $product->category->name }}</a></span>
                            <span>&bull;</span>
                            <span>Supplier: <a href="{{ route('suppliers.show', $product->supplier) }}" class="text-white hover:underline">{{ $product->supplier->name }}</a></span>
                        </div>

                        <p class="mt-4 text-sm text-zinc-300 leading-relaxed">
                            {{ $product->description ?: 'Authentic pod verified and stocked by Aeron.' }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-zinc-900 flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <p class="font-mono text-xs uppercase text-zinc-500">Price</p>
                            <p class="text-3xl font-extrabold text-white">{{ $product->formatted_price }}</p>
                        </div>
                        <p class="text-xs text-zinc-500">
                            Listed by <span class="text-zinc-300">{{ $product->user->name }}</span>
                            &bull; In {{ $product->orders_count }} {{ Str::plural('order', $product->orders_count) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Other Flavors in the Same Pod Line --}}
        @if ($siblingFlavors->isNotEmpty())
            <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-5">
                <h2 class="text-xs font-bold uppercase tracking-widest text-zinc-400">Other Flavors in {{ $product->category->name }}</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($siblingFlavors as $sibling)
                        <a href="{{ route('products.show', $sibling) }}" class="inline-flex items-center gap-2 rounded-full border border-zinc-800 bg-black px-3.5 py-1.5 text-xs font-medium text-zinc-200 hover:border-white hover:text-white transition">
                            <span>{{ $sibling->flavor ?: $sibling->name }}</span>
                            <span class="text-[10px] {{ $sibling->stock > 0 ? 'text-emerald-400' : 'text-rose-400' }}">({{ $sibling->stock }})</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Owner/Admin Stock Adjustment Panel --}}
        @can('manage-product', $product)
            <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
                <h2 class="text-lg font-bold text-white">Adjust Stock</h2>
                <p class="text-sm text-zinc-400">Enter a positive number to restock (e.g. +10) or a negative number to deduct (e.g. -2).</p>

                <form method="POST" action="{{ route('products.adjust', $product) }}" class="mt-4 grid gap-4 sm:grid-cols-12 items-start">
                    @csrf
                    <div class="sm:col-span-3">
                        <label for="delta" class="block text-xs font-semibold uppercase text-zinc-400">Quantity Change</label>
                        <input id="delta" type="number" name="delta" value="{{ old('delta') }}" placeholder="+10 or -1" required class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3 py-2 text-sm text-white focus:border-white focus:outline-none">
                        @error('delta')
                            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-6">
                        <label for="reason" class="block text-xs font-semibold uppercase text-zinc-400">Reason (optional)</label>
                        <input id="reason" type="text" name="reason" value="{{ old('reason') }}" placeholder="e.g. Restock delivery or IG DM sale" class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3 py-2 text-sm text-white focus:border-white focus:outline-none">
                        @error('reason')
                            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3 sm:pt-5">
                        <button type="submit" class="w-full rounded-xl bg-white px-4 py-2 text-sm font-bold text-black hover:bg-zinc-200 cursor-pointer">
                            Update Stock
                        </button>
                    </div>
                </form>
            </div>
        @endcan

        {{-- Stock History --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
            <h2 class="text-lg font-bold text-white">Stock Movement History</h2>
            <p class="text-sm text-zinc-400">Latest 15 stock changes logged for this flavor SKU.</p>

            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-800 text-sm">
                    <thead class="text-left text-xs font-semibold uppercase text-zinc-500">
                        <tr>
                            <th class="py-2 pr-4">Date</th>
                            <th class="py-2 pr-4">Change</th>
                            <th class="py-2 pr-4">Stock After</th>
                            <th class="py-2 pr-4">Reason</th>
                            <th class="py-2">Recorded By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-900">
                        @forelse ($product->stockLogs as $log)
                            <tr>
                                <td class="py-2.5 pr-4 text-zinc-400 whitespace-nowrap">{{ $log->created_at->format('M d, Y H:i') }}</td>
                                <td class="py-2.5 pr-4 font-mono font-bold {{ $log->change > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                    {{ $log->change > 0 ? '+' : '' }}{{ $log->change }}
                                </td>
                                <td class="py-2.5 pr-4 font-semibold text-white">{{ $log->stock_after }}</td>
                                <td class="py-2.5 pr-4 text-zinc-300">{{ $log->reason ?: 'Manual adjustment' }}</td>
                                <td class="py-2.5 text-zinc-500">{{ $log->user?->name ?? 'System' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-zinc-500">No stock changes recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-layout>
