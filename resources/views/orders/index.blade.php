<x-layout title="Orders">
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest text-zinc-500">Order Ledger</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white" style="font-family: 'Syne', sans-serif;">Orders</h1>
                <p class="text-sm text-zinc-400">Customer orders linked to pod flavors via the <span class="font-mono text-zinc-300">order_product</span> pivot table.</p>
            </div>
            @auth
                <a href="{{ route('orders.create') }}" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-2.5 text-sm font-bold text-black hover:bg-zinc-200 transition">
                    + New Order
                </a>
            @endauth
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-950">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-800 text-sm">
                    <thead class="bg-black text-left text-xs font-semibold uppercase text-zinc-500">
                        <tr>
                            <th class="px-5 py-3">Order #</th>
                            <th class="px-5 py-3">Customer</th>
                            <th class="px-5 py-3">Items</th>
                            <th class="px-5 py-3">Order Total</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Created By</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-900">
                        @forelse ($orders as $order)
                            <tr class="hover:bg-zinc-900/50">
                                <td class="px-5 py-3.5 font-mono font-bold text-white">
                                    <a href="{{ route('orders.show', $order) }}" class="hover:underline">{{ $order->order_number }}</a>
                                </td>
                                <td class="px-5 py-3.5 text-zinc-200">{{ $order->customer_name }}</td>
                                <td class="px-5 py-3.5 text-zinc-400">{{ $order->products_count }}</td>
                                <td class="px-5 py-3.5 font-semibold text-white">{{ $order->formatted_total }}</td>
                                <td class="px-5 py-3.5">
                                    @php
                                        $statusStyle = match ($order->status) {
                                            'completed' => 'bg-emerald-500/15 text-emerald-300 ring-emerald-500/30',
                                            'cancelled' => 'bg-rose-500/15 text-rose-300 ring-rose-500/30',
                                            default => 'bg-amber-500/15 text-amber-300 ring-amber-500/30',
                                        };
                                    @endphp
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize ring-1 ring-inset {{ $statusStyle }}">{{ $order->status }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-zinc-500">{{ $order->user->name }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('orders.show', $order) }}" class="font-semibold text-white hover:underline">View</a>
                                    @can('manage-order', $order)
                                        <a href="{{ route('orders.edit', $order) }}" class="ml-3 font-semibold text-zinc-400 hover:text-white">Edit</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-zinc-500">No orders recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </section>
</x-layout>
