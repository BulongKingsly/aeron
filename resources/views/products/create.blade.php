<x-layout title="Add Flavor / Product">
    <section class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-4">
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-zinc-400 hover:text-white">&larr; Back to Products</a>

        <div class="mt-4 rounded-2xl border border-zinc-800 bg-zinc-950 p-6 sm:p-8">
            <h1 class="text-2xl font-extrabold text-white" style="font-family: 'Syne', sans-serif;">Add New Flavor / Product</h1>
            <p class="mt-1 text-sm text-zinc-400">Default price is pre-filled at ₱325.00. Pick any existing pod line and type a new flavor.</p>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-rose-500/30 bg-rose-500/10 p-3 text-sm text-rose-300">
                    Please fix the highlighted fields below.
                </div>
            @endif

            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                @csrf
                @include('products._form')

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-800">
                    <a href="{{ route('products.index') }}" class="rounded-full border border-zinc-700 px-4 py-2 text-sm font-semibold text-zinc-300 hover:border-white hover:text-white">
                        Cancel
                    </a>
                    <button type="submit" class="rounded-full bg-white px-5 py-2 text-sm font-bold text-black hover:bg-zinc-200 cursor-pointer">
                        Save Product
                    </button>
                </div>
            </form>
        </div>
    </section>
</x-layout>
