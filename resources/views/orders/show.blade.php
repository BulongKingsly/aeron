<x-layout :title="'Order ' . $order->order_number">
    <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-4 space-y-6">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <a href="{{ route('orders.index') }}" class="text-sm font-medium text-zinc-400 hover:text-white">
                &larr; Back to Orders
            </a>

            @can('manage-order', $order)
                <div class="flex items-center gap-2">
                    <a href="{{ route('orders.edit', $order) }}" class="rounded-full border border-zinc-700 bg-zinc-900 px-4 py-2 text-xs font-semibold text-zinc-200 hover:border-white hover:text-white">
                        Edit Order
                    </a>
                    <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Delete this order?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-full border border-rose-500/40 bg-rose-500/15 px-4 py-2 text-xs font-semibold text-rose-300 hover:bg-rose-500/25 cursor-pointer">
                            Delete
                        </button>
                    </form>
                </div>
            @endcan
        </div>

        {{-- Order Header --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <p class="font-mono text-xs font-semibold uppercase text-zinc-400">{{ $order->order_number }}</p>
                    <h1 class="mt-1 text-2xl font-extrabold text-white" style="font-family: 'Syne', sans-serif;">{{ $order->customer_name }}</h1>
                    <p class="mt-1 text-sm text-zinc-400">
                        Status: <span class="font-semibold capitalize text-white">{{ $order->status }}</span>
                        &bull; Logged by <span class="font-medium text-zinc-200">{{ $order->user->name }}</span>
                        &bull; {{ $order->created_at->format('M d, Y') }}
                    </p>
                    @if ($order->notes)
                        <p class="mt-3 text-sm text-zinc-400">{{ $order->notes }}</p>
                    @endif
                </div>
                <div class="rounded-2xl border border-zinc-800 bg-black px-5 py-4 sm:text-right">
                    <p class="font-mono text-xs uppercase tracking-wider text-zinc-500">Order Total</p>
                    <p class="mt-1 text-2xl font-extrabold text-white">{{ $order->formatted_total }}</p>
                    <p class="text-xs text-zinc-500">{{ $order->products->count() }} {{ Str::plural('item', $order->products->count()) }}</p>
                </div>
            </div>
        </div>

        {{-- Pivot Table Line Items --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
            <h2 class="text-lg font-bold text-white">Order Line Items (Many-to-Many Pivot)</h2>
            <p class="text-sm text-zinc-400">Each attached pod flavor stores its own <span class="font-mono text-zinc-300">quantity</span> and <span class="font-mono text-zinc-300">unit_price</span> in <span class="font-mono text-zinc-300">order_product</span>.</p>

            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-800 text-sm">
                    <thead class="text-left text-xs font-semibold uppercase text-zinc-500">
                        <tr>
                            <th class="py-2 pr-4">Product</th>
                            <th class="py-2 pr-4">Quantity (Pivot)</th>
                            <th class="py-2 pr-4">Unit Price (Pivot)</th>
                            <th class="py-2 pr-4">Line Subtotal</th>
                            @can('manage-order', $order)
                                <th class="py-2 text-right">Actions</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-900">
                        @forelse ($order->products as $product)
                            @php
                                $subtotal = $product->pivot->quantity * (float) $product->pivot->unit_price;
                            @endphp
                            <tr>
                                <td class="py-3 pr-4">
                                    <a href="{{ route('products.show', $product) }}" class="font-semibold text-white hover:underline">{{ $product->name }}</a>
                                    <p class="text-xs text-zinc-500 font-mono">{{ $product->sku }} &bull; {{ $product->category->name }}</p>
                                </td>

                                @can('manage-order', $order)
                                    <td class="py-3 pr-4" colspan="2">
                                        <form method="POST" action="{{ route('orders.items.update', [$order, $product]) }}" class="flex flex-wrap items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <label class="sr-only" for="qty-{{ $product->id }}">Quantity</label>
                                            <input id="qty-{{ $product->id }}" type="number" name="quantity" min="1" value="{{ $product->pivot->quantity }}" required class="w-20 rounded-lg border border-zinc-800 bg-black px-2.5 py-1 text-sm text-white">
                                            <span class="text-xs text-zinc-500">&times; ₱</span>
                                            <label class="sr-only" for="price-{{ $product->id }}">Unit Price</label>
                                            <input id="price-{{ $product->id }}" type="number" step="0.01" min="0" name="unit_price" value="{{ number_format((float) $product->pivot->unit_price, 2, '.', '') }}" required class="w-28 rounded-lg border border-zinc-800 bg-black px-2.5 py-1 text-sm text-white">
                                            <button type="submit" class="rounded-full bg-white px-3 py-1 text-xs font-bold text-black hover:bg-zinc-200 cursor-pointer">
                                                Update Pivot
                                            </button>
                                        </form>
                                    </td>
                                    <td class="py-3 pr-4 font-semibold text-white whitespace-nowrap">
                                        ₱{{ number_format($subtotal, 2) }}
                                    </td>
                                    <td class="py-3 text-right">
                                        <form method="POST" action="{{ route('orders.items.detach', [$order, $product]) }}" onsubmit="return confirm('Remove this item from the order?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-full border border-rose-500/40 px-2.5 py-1 text-xs font-semibold text-rose-300 hover:bg-rose-500/15 cursor-pointer">
                                                Detach
                                            </button>
                                        </form>
                                    </td>
                                @else
                                    <td class="py-3 pr-4 text-zinc-300">{{ $product->pivot->quantity }}</td>
                                    <td class="py-3 pr-4 text-zinc-300">₱{{ number_format((float) $product->pivot->unit_price, 2) }}</td>
                                    <td class="py-3 pr-4 font-semibold text-white">₱{{ number_format($subtotal, 2) }}</td>
                                @endcan
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-zinc-500">No products attached to this order yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pivot Attach & Bulk Sync --}}
        @can('manage-order', $order)
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
                    <h3 class="text-base font-bold text-white">Attach a Flavor</h3>
                    <p class="text-xs text-zinc-500">Uses <span class="font-mono">$order->products()->attach(...)</span> with pivot columns.</p>

                    @if ($availableProducts->isEmpty())
                        <p class="mt-4 text-sm text-zinc-500">All catalog products are already attached to this order.</p>
                    @else
                        <form method="POST" action="{{ route('orders.items.attach', $order) }}" class="mt-4 space-y-4">
                            @csrf
                            <div>
                                <label for="product_id" class="block text-sm font-medium text-zinc-300">Product / Flavor</label>
                                <select id="product_id" name="product_id" required class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3 py-2 text-sm text-white">
                                    <option value="">Choose a product...</option>
                                    @foreach ($availableProducts as $prod)
                                        <option value="{{ $prod->id }}" @selected((int) old('product_id') === $prod->id)>
                                            {{ $prod->name }} ({{ $prod->formatted_price }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('product_id')
                                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="attach_quantity" class="block text-sm font-medium text-zinc-300">Quantity</label>
                                    <input id="attach_quantity" type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" required class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3 py-2 text-sm text-white">
                                    @error('quantity')
                                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="attach_unit_price" class="block text-sm font-medium text-zinc-300">Unit Price (₱)</label>
                                    <input id="attach_unit_price" type="number" step="0.01" min="0" name="unit_price" value="{{ old('unit_price', '325.00') }}" required class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3 py-2 text-sm text-white">
                                    @error('unit_price')
                                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <button type="submit" class="rounded-full bg-white px-5 py-2 text-sm font-bold text-black hover:bg-zinc-200 cursor-pointer">
                                Attach to Order
                            </button>
                        </form>
                    @endif
                </div>

                <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
                    <h3 class="text-base font-bold text-white">Bulk Sync Order Items</h3>
                    <p class="text-xs text-zinc-500">Uses <span class="font-mono">$order->products()->sync(...)</span> to match checked flavors exactly.</p>

                    <form method="POST" action="{{ route('orders.items.sync', $order) }}" class="mt-4 space-y-3">
                        @csrf
                        @method('PUT')
                        @php
                            $attachedMap = $order->products->keyBy('id');
                        @endphp
                        <div class="max-h-64 overflow-y-auto divide-y divide-zinc-900 rounded-xl border border-zinc-800 bg-black px-3">
                            @foreach ($allProducts as $prod)
                                @php
                                    $attached = $attachedMap->get($prod->id);
                                @endphp
                                <div class="py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <label class="inline-flex items-center gap-2 font-medium text-zinc-200">
                                        <input type="checkbox" name="selected[]" value="{{ $prod->id }}" @checked((bool) $attached) class="rounded border-zinc-700 bg-zinc-900 text-white">
                                        <span>{{ $prod->name }}</span>
                                    </label>
                                    <div class="flex items-center gap-1.5">
                                        <input type="number" min="1" name="quantities[{{ $prod->id }}]" value="{{ $attached ? $attached->pivot->quantity : 1 }}" aria-label="Quantity for {{ $prod->name }}" class="w-16 rounded-lg border border-zinc-800 bg-zinc-950 px-2 py-1 text-white">
                                        <input type="number" step="0.01" min="0" name="unit_prices[{{ $prod->id }}]" value="{{ number_format((float) ($attached ? $attached->pivot->unit_price : $prod->price), 2, '.', '') }}" aria-label="Unit price for {{ $prod->name }}" class="w-24 rounded-lg border border-zinc-800 bg-zinc-950 px-2 py-1 text-white">
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="submit" class="rounded-full bg-white px-5 py-2 text-sm font-bold text-black hover:bg-zinc-200 cursor-pointer">
                            Sync Selected Items
                        </button>
                    </form>
                </div>
            </div>
        @endcan
    </section>
</x-layout>
