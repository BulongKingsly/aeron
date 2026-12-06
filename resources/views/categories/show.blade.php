@php
    $guidePath = "images/guides/{$category->slug}.jpg";
    $hasGuide = file_exists(public_path($guidePath));
@endphp

<x-layout :title="$category->name">
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4 space-y-6">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <a href="{{ route('categories.index') }}" class="text-sm font-medium text-zinc-400 hover:text-white">&larr; Back to Pod Lines</a>

            <div class="flex items-center gap-2 flex-wrap">
                @auth
                    <a href="{{ route('products.create', ['category_id' => $category->id]) }}" class="rounded-full bg-white px-4 py-2 text-xs font-bold text-black hover:bg-zinc-200 transition">
                        + Add Flavor to {{ $category->name }}
                    </a>
                @endauth
                @can('admin')
                    <a href="{{ route('categories.edit', $category) }}" class="rounded-full border border-zinc-700 bg-zinc-900 px-4 py-2 text-xs font-semibold text-zinc-200 hover:border-white hover:text-white">Edit Line</a>
                    <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Delete this pod line?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-full border border-rose-500/40 bg-rose-500/15 px-4 py-2 text-xs font-semibold text-rose-300 hover:bg-rose-500/25 cursor-pointer">Delete</button>
                    </form>
                @endcan
            </div>
        </div>

        <div class="rounded-3xl border border-zinc-800 bg-zinc-950 p-6 sm:p-8">
            <p class="font-mono text-xs text-zinc-500">/{{ $category->slug }}</p>
            <h1 class="mt-1 text-2xl sm:text-4xl font-extrabold text-white" style="font-family: 'Syne', sans-serif;">{{ $category->name }}</h1>
            <p class="mt-2 max-w-3xl text-sm text-zinc-400 leading-relaxed">{{ $category->description ?: 'Flavors grouped under this pod line.' }}</p>

            @if ($hasGuide)
                <details class="mt-5 rounded-2xl border border-zinc-800 bg-black p-4">
                    <summary class="cursor-pointer text-sm font-semibold text-white select-none">
                        View Official {{ $category->name }} Flavor Guide Poster
                    </summary>
                    <div class="mt-4 flex justify-center">
                        <img src="{{ asset($guidePath) }}" alt="{{ $category->name }} official flavor guide" class="max-h-[680px] w-auto rounded-xl border border-zinc-800 object-contain">
                    </div>
                </details>
            @endif
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="sm:col-span-2 lg:col-span-3 rounded-2xl border border-dashed border-zinc-800 bg-zinc-950 p-10 text-center text-zinc-500">
                    No flavors stocked under this pod line yet.
                </div>
            @endforelse
        </div>

        <div>
            {{ $products->links() }}
        </div>
    </section>
</x-layout>
