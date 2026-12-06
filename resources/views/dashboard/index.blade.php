<x-layout title="Stock Manager">
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest text-zinc-500">Aeron Operations</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white" style="font-family: 'Syne', sans-serif;">Stock Manager Dashboard</h1>
                <p class="text-sm text-zinc-400">
                    Welcome back, <span class="text-white font-medium">{{ auth()->user()->name }}</span>.
                    @can('admin')
                        Full admin access across all flavors, orders, pod lines, and suppliers.
                    @else
                        Add flavors/orders and manage records you created.
                    @endcan
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('products.create') }}" class="rounded-full bg-white px-4 py-2 text-sm font-bold text-black hover:bg-zinc-200 transition">
                    + Add Flavor / Product
                </a>
                <a href="{{ route('orders.create') }}" class="rounded-full border border-zinc-700 bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:border-white transition">
                    + New Order
                </a>
                @can('admin')
                    <a href="{{ route('categories.create') }}" class="rounded-full border border-zinc-800 bg-zinc-950 px-4 py-2 text-sm font-medium text-zinc-300 hover:border-zinc-500 hover:text-white transition">
                        + Pod Line
                    </a>
                    <a href="{{ route('suppliers.create') }}" class="rounded-full border border-zinc-800 bg-zinc-950 px-4 py-2 text-sm font-medium text-zinc-300 hover:border-zinc-500 hover:text-white transition">
                        + Supplier
                    </a>
                @endcan
            </div>
        </div>

        {{-- KPI Cards --}}
        <div class="grid gap-4 grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-5">
                <p class="font-mono text-xs uppercase text-zinc-500">Total Flavor SKUs</p>
                <p class="mt-2 text-3xl font-extrabold text-white">{{ $metrics['total_products'] }}</p>
            </div>
            <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-5">
                <p class="font-mono text-xs uppercase text-amber-300">Low Stock (&lt; 5)</p>
                <p class="mt-2 text-3xl font-extrabold text-amber-200">{{ $metrics['low_stock'] }}</p>
            </div>
            <div class="rounded-2xl border border-rose-500/30 bg-rose-500/10 p-5">
                <p class="font-mono text-xs uppercase text-rose-300">Out of Stock</p>
                <p class="mt-2 text-3xl font-extrabold text-rose-200">{{ $metrics['out_of_stock'] }}</p>
            </div>
            <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-5">
                <p class="font-mono text-xs uppercase text-zinc-500">Orders Logged</p>
                <p class="mt-2 text-3xl font-extrabold text-white">{{ $metrics['total_orders'] }}</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Restock Watchlist --}}
            <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-white">Restock Watchlist</h2>
                    <a href="{{ route('products.index', ['stock' => 'low']) }}" class="text-xs font-semibold text-zinc-400 hover:text-white">Filter low stock &rarr;</a>
                </div>
                <div class="mt-4 divide-y divide-zinc-900">
                    @forelse ($lowStockProducts as $product)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <a href="{{ route('products.show', $product) }}" class="font-semibold text-white hover:text-zinc-300">{{ $product->name }}</a>
                                <p class="text-xs text-zinc-500">{{ $product->sku }} &bull; {{ $product->supplier->name }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-stock-badge :product="$product" />
                                <a href="{{ route('products.show', $product) }}" class="rounded-full border border-zinc-700 px-3 py-1 text-xs font-semibold text-zinc-200 hover:border-white hover:text-white">
                                    Adjust
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-sm text-zinc-500">All flavors are comfortably stocked.</p>
                    @endforelse
                </div>
            </div>

            {{-- Recent Stock Movements --}}
            <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-white">Recent Stock Movements</h2>
                    <a href="{{ route('suppliers.index') }}" class="text-xs font-semibold text-zinc-400 hover:text-white">By supplier &rarr;</a>
                </div>
                <div class="mt-4 divide-y divide-zinc-900">
                    @forelse ($recentLogs as $log)
                        <div class="py-3 flex items-center justify-between gap-3 text-sm">
                            <div>
                                <a href="{{ route('products.show', $log->product) }}" class="font-semibold text-white hover:text-zinc-300">{{ $log->product->name }}</a>
                                <p class="text-xs text-zinc-500">
                                    {{ $log->reason ?: 'Adjustment' }} &bull; {{ $log->user?->name ?? 'System' }} &bull; {{ $log->created_at->format('M d, H:i') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="font-mono font-bold {{ $log->change > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                    {{ $log->change > 0 ? '+' : '' }}{{ $log->change }}
                                </span>
                                <p class="text-xs text-zinc-500">now {{ $log->stock_after }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-sm text-zinc-500">No stock movements recorded yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-white">Recent Orders</h2>
                <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-zinc-400 hover:text-white">View all orders &rarr;</a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-800 text-sm">
                    <thead class="text-left text-xs font-semibold uppercase text-zinc-500">
                        <tr>
                            <th class="py-2 pr-4">Order #</th>
                            <th class="py-2 pr-4">Customer</th>
                            <th class="py-2 pr-4">Items</th>
                            <th class="py-2 pr-4">Total</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2">Logged By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-900">
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="py-3 pr-4 font-mono font-semibold">
                                    <a href="{{ route('orders.show', $order) }}" class="text-white hover:underline">{{ $order->order_number }}</a>
                                </td>
                                <td class="py-3 pr-4 text-zinc-300">{{ $order->customer_name }}</td>
                                <td class="py-3 pr-4 text-zinc-400">{{ $order->products_count }}</td>
                                <td class="py-3 pr-4 font-semibold text-white">{{ $order->formatted_total }}</td>
                                <td class="py-3 pr-4">
                                    <span class="rounded-full border border-zinc-700 bg-zinc-900 px-2.5 py-0.5 text-xs font-semibold capitalize text-zinc-300">{{ $order->status }}</span>
                                </td>
                                <td class="py-3 text-zinc-500">{{ $order->user->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-center text-zinc-500">No orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-layout>
