<x-layout title="Pod Lines">
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest text-zinc-500">Aeron Collections</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white" style="font-family: 'Syne', sans-serif;">Pod Lines</h1>
                <p class="text-sm text-zinc-400">Select any pod line to explore available flavors, live stock, and official flavor guides.</p>
            </div>
            @can('admin')
                <a href="{{ route('categories.create') }}" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-2.5 text-sm font-bold text-black hover:bg-zinc-200 transition">
                    + Add Pod Line
                </a>
            @endcan
        </div>

        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($categories as $category)
                @php
                    $cutout = match ($category->slug) {
                        'black-teo-transparent' => asset('images/hero/black-teo.png'),
                        'black-elite-pro' => asset('images/hero/black-elite-pro.png'),
                        'xblack-clear-v2' => asset('images/hero/xblack-clear-v2.png'),
                        default => asset('images/hero/black-teo.png'),
                    };
                @endphp
                <div class="flex flex-col justify-between overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-950 transition hover:border-zinc-600">
                    <div>
                        <a href="{{ route('categories.show', $category) }}" class="flex h-48 items-center justify-center bg-[radial-gradient(circle_at_50%_45%,rgba(255,255,255,0.09),rgba(9,9,11,0.98))] p-6">
                            <img src="{{ $cutout }}" alt="{{ $category->name }}" class="h-40 w-auto object-contain drop-shadow-[0_20px_28px_rgba(0,0,0,0.85)]">
                        </a>

                        <div class="p-6 border-t border-zinc-900">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="text-lg font-bold text-white">
                                    <a href="{{ route('categories.show', $category) }}" class="hover:text-zinc-300">{{ $category->name }}</a>
                                </h2>
                                <span class="rounded-full border border-zinc-800 bg-black px-2.5 py-0.5 text-xs font-semibold text-zinc-300">
                                    {{ $category->products_count }} {{ Str::plural('flavor', $category->products_count) }}
                                </span>
                            </div>
                            <p class="mt-1 font-mono text-xs text-zinc-500">/{{ $category->slug }}</p>
                            <p class="mt-3 text-sm text-zinc-400 leading-relaxed">{{ $category->description ?: 'Signature pod line stocked by Aeron.' }}</p>
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-zinc-900 flex items-center justify-between gap-2 text-xs font-semibold">
                        <a href="{{ route('categories.show', $category) }}" class="text-white hover:underline">
                            View flavors &amp; guide &rarr;
                        </a>
                        @can('admin')
                            <div class="flex items-center gap-3">
                                <a href="{{ route('categories.edit', $category) }}" class="text-zinc-400 hover:text-white">Edit</a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Delete this pod line?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:underline cursor-pointer">Delete</button>
                                </form>
                            </div>
                        @endcan
                    </div>
                </div>
            @empty
                <div class="sm:col-span-2 lg:col-span-3 rounded-2xl border border-dashed border-zinc-800 bg-zinc-950 p-10 text-center text-zinc-500">
                    No pod lines created yet.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $categories->links() }}
        </div>
    </section>
</x-layout>
