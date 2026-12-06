@php
    $defaultCategoryId = (int) old('category_id', $product->category_id ?? ($presetCategory->id ?? 0));
    $defaultName = old('name', $product->name ?? ($presetCategory ? $presetCategory->name . ' — ' : ''));
    $defaultPrice = old('price', $product->price ?? '325.00');
@endphp

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="sku" class="block text-sm font-medium text-zinc-300">SKU Code</label>
        <input
            id="sku"
            type="text"
            name="sku"
            value="{{ old('sku', $product->sku ?? '') }}"
            placeholder="BTEO-COL-006"
            required
            class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 font-mono text-sm uppercase text-white placeholder-zinc-600 focus:border-white focus:outline-none"
        >
        <p class="mt-1 text-xs text-zinc-500">Format: hyphen-separated code (e.g. BTEO-COL-006, BELT-BAN-006).</p>
        @error('sku')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category_id" class="block text-sm font-medium text-zinc-300">Pod Line (Category)</label>
        <select
            id="category_id"
            name="category_id"
            required
            class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none"
        >
            <option value="">Select a pod line...</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($defaultCategoryId === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="flavor" class="block text-sm font-medium text-zinc-300">Flavor</label>
        <input
            id="flavor"
            type="text"
            name="flavor"
            list="aeron-flavors"
            value="{{ old('flavor', $product->flavor ?? '') }}"
            placeholder="e.g. Lemon Cola, Blueberry, Bubblegum, Matcha"
            class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white placeholder-zinc-600 focus:border-white focus:outline-none"
        >
        <datalist id="aeron-flavors">
            <option value="Yakult (Bacteria Monster)">
            <option value="Watermelon (Red Pulp)">
            <option value="Strawberry (Very Baguio)">
            <option value="Blueberry (Blue Freeze)">
            <option value="Grapes (Trouble Purple)">
            <option value="Mango (Yellow Summer)">
            <option value="Lemon Cola (Sparkle Squeeze)">
            <option value="Mix Berries (Very More)">
            <option value="Banana (Ice Monkey)">
            <option value="BBGum (Red Cannon)">
            <option value="Lychee (Very Chill)">
            <option value="B Currant (Black Wave)">
            <option value="Cheesecake">
            <option value="Matcha">
            <option value="Bubblegum">
            <option value="Blackcurrant">
        </datalist>
        <p class="mt-1 text-xs text-zinc-500">Pick from suggestions or type any new flavor name.</p>
        @error('flavor')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="name" class="block text-sm font-medium text-zinc-300">Product Title</label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ $defaultName }}"
            placeholder="Black Teo Transparent — Lemon Cola"
            required
            class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white placeholder-zinc-600 focus:border-white focus:outline-none"
        >
        @error('name')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="brand" class="block text-sm font-medium text-zinc-300">Brand</label>
        <input
            id="brand"
            type="text"
            name="brand"
            value="{{ old('brand', $product->brand ?? ($presetCategory->name ?? '')) }}"
            placeholder="Black Teo / Black Elite / XBLACK"
            class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white placeholder-zinc-600 focus:border-white focus:outline-none"
        >
        @error('brand')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="supplier_id" class="block text-sm font-medium text-zinc-300">Supplier</label>
        <select
            id="supplier_id"
            name="supplier_id"
            required
            class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none"
        >
            <option value="">Select a supplier...</option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected((int) old('supplier_id', $product->supplier_id ?? 0) === $supplier->id)>
                    {{ $supplier->name }}
                </option>
            @endforeach
        </select>
        @error('supplier_id')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label for="price" class="block text-sm font-medium text-zinc-300">Price (₱)</label>
            <input
                id="price"
                type="number"
                step="0.01"
                min="0"
                name="price"
                value="{{ $defaultPrice }}"
                required
                class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none"
            >
            @error('price')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="stock" class="block text-sm font-medium text-zinc-300">Stock</label>
            <input
                id="stock"
                type="number"
                min="0"
                name="stock"
                value="{{ old('stock', $product->stock ?? 10) }}"
                required
                class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none"
            >
            @error('stock')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-zinc-300">Product Photo (optional)</label>
        <input
            id="image"
            type="file"
            name="image"
            accept="image/png,image/jpeg,image/webp"
            class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3 py-2 text-xs text-zinc-400 file:mr-3 file:rounded-full file:border-0 file:bg-white file:px-3 file:py-1 file:text-xs file:font-bold file:text-black hover:file:bg-zinc-200"
        >
        <p class="mt-1 text-xs text-zinc-500">Leave blank to automatically use the pod line's default 3D cutout.</p>
        @error('image')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block text-sm font-medium text-zinc-300">Description</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white placeholder-zinc-600 focus:border-white focus:outline-none"
        >{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>
</div>
