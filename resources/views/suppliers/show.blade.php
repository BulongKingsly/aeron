<x-layout :title="$supplier->name . ' — Stock Movements'">
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4 space-y-6">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <a href="{{ route('suppliers.index') }}" class="text-sm font-medium text-zinc-400 hover:text-white">&larr; Back to Suppliers</a>
            @can('admin')
                <div class="flex items-center gap-2">
                    <a href="{{ route('suppliers.edit', $supplier) }}" class="rounded-full border border-zinc-700 bg-zinc-900 px-4 py-2 text-xs font-semibold text-zinc-200 hover:border-white hover:text-white">Edit Supplier</a>
                    <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" onsubmit="return confirm('Delete this supplier?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-full border border-rose-500/40 bg-rose-500/15 px-4 py-2 text-xs font-semibold text-rose-300 hover:bg-rose-500/25 cursor-pointer">Delete</button>
                    </form>
                </div>
            @endcan
        </div>

        <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
            <span class="inline-flex rounded-full border border-white/15 bg-white/10 px-3 py-0.5 text-xs font-semibold text-zinc-200">
                Has-Many-Through: Supplier &rarr; Products &rarr; Stock Logs
            </span>
            <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold text-white" style="font-family: 'Syne', sans-serif;">{{ $supplier->name }}</h1>
            <p class="mt-1 text-sm text-zinc-400">
                Email: <span class="text-zinc-200">{{ $supplier->contact_email ?: 'Not provided' }}</span>
                &bull; Phone: <span class="text-zinc-200">{{ $supplier->phone ?: 'Not provided' }}</span>
            </p>
        </div>

        {{-- Supplied Flavors --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
            <h2 class="text-lg font-bold text-white">Supplied Flavors ({{ $supplier->products->count() }})</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-800 text-sm">
                    <thead class="text-left text-xs font-semibold uppercase text-zinc-500">
                        <tr>
                            <th class="py-2 pr-4">SKU</th>
                            <th class="py-2 pr-4">Product</th>
                            <th class="py-2 pr-4">Pod Line</th>
                            <th class="py-2 pr-4">Price</th>
                            <th class="py-2">Stock</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-900">
                        @forelse ($supplier->products as $product)
                            <tr>
                                <td class="py-2.5 pr-4 font-mono text-xs text-zinc-400">{{ $product->sku }}</td>
                                <td class="py-2.5 pr-4 font-semibold text-white">
                                    <a href="{{ route('products.show', $product) }}" class="hover:underline">{{ $product->name }}</a>
                                </td>
                                <td class="py-2.5 pr-4 text-zinc-400">{{ $product->category->name }}</td>
                                <td class="py-2.5 pr-4 font-semibold text-white">{{ $product->formatted_price }}</td>
                                <td class="py-2.5"><x-stock-badge :product="$product" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-zinc-500">No products linked to this supplier yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Has-Many-Through Stock Movements --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
            <h2 class="text-lg font-bold text-white">Stock Movements Across All Supplied Products</h2>
            <p class="text-sm text-zinc-400">
                Retrieved via <span class="font-mono text-zinc-300">$supplier->stockLogs()</span> (<span class="font-mono text-zinc-300">hasManyThrough(StockLog::class, Product::class)</span>).
            </p>

            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-800 text-sm">
                    <thead class="text-left text-xs font-semibold uppercase text-zinc-500">
                        <tr>
                            <th class="py-2 pr-4">Date</th>
                            <th class="py-2 pr-4">Product</th>
                            <th class="py-2 pr-4">Change</th>
                            <th class="py-2 pr-4">Stock After</th>
                            <th class="py-2 pr-4">Reason</th>
                            <th class="py-2">Recorded By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-900">
                        @forelse ($stockLogs as $log)
                            <tr>
                                <td class="py-2.5 pr-4 text-zinc-400 whitespace-nowrap">{{ $log->created_at->format('M d, Y H:i') }}</td>
                                <td class="py-2.5 pr-4 font-semibold text-white">
                                    <a href="{{ route('products.show', $log->product) }}" class="hover:underline">{{ $log->product->name }}</a>
                                </td>
                                <td class="py-2.5 pr-4 font-mono font-bold {{ $log->change > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                    {{ $log->change > 0 ? '+' : '' }}{{ $log->change }}
                                </td>
                                <td class="py-2.5 pr-4 font-semibold text-white">{{ $log->stock_after }}</td>
                                <td class="py-2.5 pr-4 text-zinc-300">{{ $log->reason ?: 'Manual adjustment' }}</td>
                                <td class="py-2.5 text-zinc-500">{{ $log->user?->name ?? 'System' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-zinc-500">No stock movements recorded for this supplier yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $stockLogs->links() }}
            </div>
        </div>
    </section>
</x-layout>
