<x-layout title="Products">
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest text-zinc-500">Aeron Catalog</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white" style="font-family: 'Syne', sans-serif;">Products &amp; Flavors</h1>
                <p class="text-sm text-zinc-400">Browse all flavors across Black Teo Transparent, Black Elite Pro, and XBLACK CLEAR v2.</p>
            </div>

            @auth
                <a href="{{ route('products.create') }}" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-2.5 text-sm font-bold text-black hover:bg-zinc-200 transition">
                    + Add Flavor / Product
                </a>
            @endauth
        </div>

        {{-- Search & Filters --}}
        <form method="GET" action="{{ route('products.index') }}" class="mt-6 rounded-2xl border border-zinc-800 bg-zinc-950 p-4">
            <div class="grid gap-3 sm:grid-cols-12">
                <div class="sm:col-span-4">
                    <label for="q" class="sr-only">Search products</label>
                    <input
                        id="q"
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search model, flavor, or SKU..."
                        class="w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2 text-sm text-white placeholder-zinc-500 focus:border-white focus:outline-none"
                    >
                </div>
                <div class="sm:col-span-3">
                    <label for="category" class="sr-only">Pod Line</label>
                    <select id="category" name="category" class="w-full rounded-xl border border-zinc-800 bg-black px-3 py-2 text-sm text-white focus:border-white focus:outline-none">
                        <option value="">All Pod Lines</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected($selectedCategory === $cat->slug)>
                                {{ $cat->name }} ({{ $cat->products_count }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label for="flavor" class="sr-only">Flavor</label>
                    <select id="flavor" name="flavor" class="w-full rounded-xl border border-zinc-800 bg-black px-3 py-2 text-sm text-white focus:border-white focus:outline-none">
                        <option value="">All Flavors</option>
                        @foreach ($flavors as $flv)
                            <option value="{{ $flv }}" @selected($selectedFlavor === $flv)>{{ $flv }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-1">
                    <label for="stock" class="sr-only">Stock Level</label>
                    <select id="stock" name="stock" class="w-full rounded-xl border border-zinc-800 bg-black px-2.5 py-2 text-sm text-white focus:border-white focus:outline-none">
                        <option value="">Stock</option>
                        <option value="low" @selected($stockFilter === 'low')>Low</option>
                        <option value="out" @selected($stockFilter === 'out')>Out</option>
                    </select>
                </div>
                <div class="sm:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 rounded-xl bg-white px-4 py-2 text-sm font-bold text-black hover:bg-zinc-200 cursor-pointer">
                        Filter
                    </button>
                    @if ($search !== '' || $selectedCategory || $selectedFlavor !== '' || $stockFilter)
                        <a href="{{ route('products.index') }}" class="rounded-xl border border-zinc-700 px-3 py-2 text-sm font-medium text-zinc-300 hover:border-white hover:text-white">
                            Clear
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="sm:col-span-2 lg:col-span-3 rounded-2xl border border-dashed border-zinc-800 bg-zinc-950 p-10 text-center">
                    <p class="font-semibold text-white">No flavors found.</p>
                    <p class="mt-1 text-sm text-zinc-500">Adjust your filters or add a new flavor.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </section>
</x-layout>
