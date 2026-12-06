<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="order_number" class="block text-sm font-medium text-zinc-300">Order Number</label>
        <input id="order_number" type="text" name="order_number" value="{{ old('order_number', $order->order_number ?? 'ORD-' . date('Y') . '-' . str_pad((string) rand(100, 999), 3, '0', STR_PAD_LEFT)) }}" required class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 font-mono text-sm uppercase text-white focus:border-white focus:outline-none">
        @error('order_number')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-zinc-300">Status</label>
        <select id="status" name="status" required class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none">
            @foreach (['pending' => 'Pending', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $val => $label)
                <option value="{{ $val }}" @selected(old('status', $order->status ?? 'pending') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="customer_name" class="block text-sm font-medium text-zinc-300">Customer Name</label>
        <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', $order->customer_name ?? '') }}" required class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none">
        @error('customer_name')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="notes" class="block text-sm font-medium text-zinc-300">Notes</label>
        <textarea id="notes" name="notes" rows="3" class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none">{{ old('notes', $order->notes ?? '') }}</textarea>
        @error('notes')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>
</div>
