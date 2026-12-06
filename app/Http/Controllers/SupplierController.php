<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View
    {
        $suppliers = Supplier::withCount(['products', 'stockLogs'])
            ->orderBy('name')
            ->paginate(10);

        return view('suppliers.index', compact('suppliers'));
    }

    public function show(Supplier $supplier): View
    {
        $supplier->load([
            'products' => fn ($query) => $query->with('category')->orderBy('name'),
        ]);

        // Has-Many-Through: Supplier -> Products -> StockLogs
        $stockLogs = $supplier->stockLogs()
            ->with(['product', 'user'])
            ->latest('stock_logs.created_at')
            ->paginate(10);

        return view('suppliers.show', compact('supplier', 'stockLogs'));
    }

    public function create(): View
    {
        return view('suppliers.create');
    }

    public function store(StoreSupplierRequest $request): RedirectResponse
    {
        $supplier = Supplier::create($request->validated());

        return redirect()
            ->route('suppliers.index')
            ->with('success', "Supplier \"{$supplier->name}\" created.");
    }

    public function edit(Supplier $supplier): View
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($request->validated());

        return redirect()
            ->route('suppliers.index')
            ->with('success', "Supplier \"{$supplier->name}\" updated.");
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        try {
            $name = $supplier->name;
            $supplier->delete();

            return redirect()
                ->route('suppliers.index')
                ->with('success', "Supplier \"{$name}\" deleted.");
        } catch (QueryException) {
            return back()->with('error', "Cannot delete \"{$supplier->name}\" while products still reference it (protected by restrictOnDelete).");
        }
    }
}
