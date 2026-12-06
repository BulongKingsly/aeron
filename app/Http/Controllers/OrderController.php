<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderItemRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\SyncOrderItemsRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['user', 'products'])
            ->withCount('products')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load([
            'user',
            'products' => fn ($query) => $query->with('category')->orderBy('name'),
        ]);

        $allProducts = Product::with('category')->orderBy('name')->get();
        $attachedIds = $order->products->pluck('id')->all();
        $availableProducts = $allProducts->reject(fn (Product $p) => in_array($p->id, $attachedIds, true));

        return view('orders.show', compact('order', 'allProducts', 'availableProducts'));
    }

    public function create(): View
    {
        return view('orders.create');
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $order = $request->user()->orders()->create($request->validated());

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order {$order->order_number} created. You can now attach products below.");
    }

    public function edit(Order $order): View
    {
        Gate::authorize('manage-order', $order);

        return view('orders.edit', compact('order'));
    }

    public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
        Gate::authorize('manage-order', $order);

        $order->update($request->validated());

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order {$order->order_number} updated.");
    }

    public function destroy(Order $order): RedirectResponse
    {
        Gate::authorize('manage-order', $order);

        $number = $order->order_number;
        $order->delete();

        return redirect()
            ->route('orders.index')
            ->with('success', "Order {$number} deleted.");
    }

    public function attachItem(OrderItemRequest $request, Order $order): RedirectResponse
    {
        Gate::authorize('manage-order', $order);

        $data = $request->validated();
        $productId = (int) $data['product_id'];

        if ($order->products()->where('product_id', $productId)->exists()) {
            return back()
                ->withErrors(['product_id' => 'That product is already attached to this order. Update its quantity in the table instead.'])
                ->withInput();
        }

        $order->products()->attach($productId, [
            'quantity' => (int) $data['quantity'],
            'unit_price' => $data['unit_price'],
        ]);

        return back()->with('success', 'Product attached to order.');
    }

    public function updateItem(OrderItemRequest $request, Order $order, Product $product): RedirectResponse
    {
        Gate::authorize('manage-order', $order);

        $data = $request->validated();

        $order->products()->updateExistingPivot($product->id, [
            'quantity' => (int) $data['quantity'],
            'unit_price' => $data['unit_price'],
        ]);

        return back()->with('success', "Updated line item for \"{$product->name}\".");
    }

    public function detachItem(Order $order, Product $product): RedirectResponse
    {
        Gate::authorize('manage-order', $order);

        $order->products()->detach($product->id);

        return back()->with('success', "Removed \"{$product->name}\" from order.");
    }

    public function syncItems(SyncOrderItemsRequest $request, Order $order): RedirectResponse
    {
        Gate::authorize('manage-order', $order);

        $validated = $request->validated();
        $selectedIds = $validated['selected'] ?? [];
        $quantities = $validated['quantities'] ?? [];
        $unitPrices = $validated['unit_prices'] ?? [];

        $products = Product::whereIn('id', $selectedIds)->get()->keyBy('id');

        $payload = [];
        foreach ($selectedIds as $productId) {
            $product = $products->get($productId);
            if (! $product) {
                continue;
            }

            $payload[$productId] = [
                'quantity' => max(1, (int) ($quantities[$productId] ?? 1)),
                'unit_price' => isset($unitPrices[$productId]) && $unitPrices[$productId] !== ''
                    ? $unitPrices[$productId]
                    : $product->price,
            ];
        }

        $order->products()->sync($payload);

        return back()->with('success', 'Order items synced successfully.');
    }
}
