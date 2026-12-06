<x-layout :title="'Edit ' . $supplier->name">
    <section class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8 py-4">
        <a href="{{ route('suppliers.index') }}" class="text-sm font-medium text-zinc-400 hover:text-white">&larr; Back to Suppliers</a>

        <div class="mt-4 rounded-2xl border border-zinc-800 bg-zinc-950 p-6 sm:p-8">
            <h1 class="text-2xl font-extrabold text-white" style="font-family: 'Syne', sans-serif;">Edit Supplier</h1>
            <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="mt-6 space-y-6">
                @csrf
                @method('PUT')
                @include('suppliers._form')
                <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800">
                    <a href="{{ route('suppliers.index') }}" class="rounded-full border border-zinc-700 px-4 py-2 text-sm font-semibold text-zinc-300 hover:border-white hover:text-white">Cancel</a>
                    <button type="submit" class="rounded-full bg-white px-5 py-2 text-sm font-bold text-black hover:bg-zinc-200 cursor-pointer">Update Supplier</button>
                </div>
            </form>
        </div>
    </section>
</x-layout>
