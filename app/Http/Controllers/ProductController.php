<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdjustStockRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $selectedCategory = $request->query('category');
        $selectedFlavor = trim((string) $request->query('flavor', ''));
        $search = trim((string) $request->query('q', ''));
        $stockFilter = $request->query('stock');

        $products = Product::with(['category', 'supplier', 'user'])
            ->withCount('stockLogs')
            ->when($selectedCategory, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $selectedCategory)))
            ->when($selectedFlavor !== '', fn ($q) => $q->where('flavor', $selectedFlavor))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('flavor', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($stockFilter === 'low', fn ($q) => $q->where('stock', '>', 0)->where('stock', '<', 5))
            ->when($stockFilter === 'out', fn ($q) => $q->where('stock', 0))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::withCount('products')->orderBy('name')->get();
        $flavors = Product::whereNotNull('flavor')
            ->select('flavor')
            ->distinct()
            ->orderBy('flavor')
            ->pluck('flavor');

        return view('products.index', compact(
            'products',
            'categories',
            'flavors',
            'selectedCategory',
            'selectedFlavor',
            'search',
            'stockFilter'
        ));
    }

    public function show(Product $product): View
    {
        $product->load([
            'category',
            'supplier',
            'user',
            'stockLogs' => fn ($query) => $query->with('user')->latest()->take(15),
        ])->loadCount('orders');

        $siblingFlavors = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->orderBy('flavor')
            ->get();

        return view('products.show', compact('product', 'siblingFlavors'));
    }

    public function create(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $presetCategoryId = $request->integer('category_id') ?: null;
        $presetCategory = $presetCategoryId ? $categories->firstWhere('id', $presetCategoryId) : null;

        return view('products.create', compact('categories', 'suppliers', 'presetCategory'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUploadedImage($request);
        }

        $product = $request->user()->products()->create($data);

        if ($product->stock > 0) {
            $product->stockLogs()->create([
                'user_id' => $request->user()->id,
                'change' => $product->stock,
                'stock_after' => $product->stock,
                'reason' => 'Initial stock on product creation',
            ]);
        }

        return redirect()
            ->route('products.show', $product)
            ->with('success', "Product \"{$product->name}\" added to catalog.");
    }

    public function edit(Product $product): View
    {
        Gate::authorize('manage-product', $product);

        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('manage-product', $product);

        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUploadedImage($request);
        }

        $previousStock = $product->stock;
        $product->update($data);

        $delta = $product->stock - $previousStock;
        if ($delta !== 0) {
            $product->stockLogs()->create([
                'user_id' => $request->user()->id,
                'change' => $delta,
                'stock_after' => $product->stock,
                'reason' => 'Updated via product edit form',
            ]);
        }

        return redirect()
            ->route('products.show', $product)
            ->with('success', "Product \"{$product->name}\" updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('manage-product', $product);

        $name = $product->name;
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', "Product \"{$name}\" deleted.");
    }

    public function adjust(AdjustStockRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('manage-product', $product);

        $data = $request->validated();

        try {
            $product->adjustStock(
                (int) $data['delta'],
                $data['reason'] ?? 'Manual stock adjustment',
                $request->user()->id
            );
        } catch (\RuntimeException $e) {
            return back()->withErrors(['delta' => $e->getMessage()])->withInput();
        }

        return back()->with('success', "Stock updated. New stock for \"{$product->name}\": {$product->stock}.");
    }

    private function storeUploadedImage(Request $request): string
    {
        $file = $request->file('image');
        $dir = public_path('uploads/products');
        File::ensureDirectoryExists($dir);

        $filename = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/products/'.$filename;
    }
}
