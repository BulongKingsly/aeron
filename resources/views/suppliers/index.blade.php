<x-layout title="Suppliers">
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest text-zinc-500">Supply Chain</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white" style="font-family: 'Syne', sans-serif;">Suppliers</h1>
                <p class="text-sm text-zinc-400">Select a supplier to inspect its supplied flavors and stock movements via <span class="font-mono text-zinc-300">hasManyThrough</span>.</p>
            </div>
            @can('admin')
                <a href="{{ route('suppliers.create') }}" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-2.5 text-sm font-bold text-black hover:bg-zinc-200 transition">
                    + Add Supplier
                </a>
            @endcan
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-950">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-800 text-sm">
                    <thead class="bg-black text-left text-xs font-semibold uppercase text-zinc-500">
                        <tr>
                            <th class="px-5 py-3">Supplier</th>
                            <th class="px-5 py-3">Contact Email</th>
                            <th class="px-5 py-3">Phone</th>
                            <th class="px-5 py-3">Flavors</th>
                            <th class="px-5 py-3">Stock Movements</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-900">
                        @forelse ($suppliers as $supplier)
                            <tr class="hover:bg-zinc-900/50">
                                <td class="px-5 py-3.5 font-bold text-white">
                                    <a href="{{ route('suppliers.show', $supplier) }}" class="hover:underline">{{ $supplier->name }}</a>
                                </td>
                                <td class="px-5 py-3.5 text-zinc-400">{{ $supplier->contact_email ?: '—' }}</td>
                                <td class="px-5 py-3.5 text-zinc-400">{{ $supplier->phone ?: '—' }}</td>
                                <td class="px-5 py-3.5 font-semibold text-zinc-200">{{ $supplier->products_count }}</td>
                                <td class="px-5 py-3.5 font-semibold text-zinc-200">{{ $supplier->stock_logs_count }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('suppliers.show', $supplier) }}" class="font-semibold text-white hover:underline">Movements</a>
                                    @can('admin')
                                        <a href="{{ route('suppliers.edit', $supplier) }}" class="ml-3 font-semibold text-zinc-400 hover:text-white">Edit</a>
                                        <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="inline ml-3" onsubmit="return confirm('Delete this supplier?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-semibold text-rose-400 hover:underline cursor-pointer">Delete</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-zinc-500">No suppliers added yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $suppliers->links() }}
        </div>
    </section>
</x-layout>
