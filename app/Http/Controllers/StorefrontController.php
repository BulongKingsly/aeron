<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(Request $request): View
    {
        $selectedSlug = $request->query('category');
        $search = trim((string) $request->query('q', ''));

        $categories = Category::withCount('products')
            ->with(['products' => fn ($q) => $q->orderBy('flavor')])
            ->orderBy('name')
            ->get();

        $showcaseMeta = [
            'black-teo-transparent' => [
                'word' => 'Teo',
                'eyebrow' => '50K Puffs • Dual Mesh • Type-C',
                'image' => asset('images/hero/black-teo.png'),
                'glow' => 'rgba(234, 179, 8, 0.22)',
                'bg_from' => '#1c1810',
                'bg_to' => '#050507',
                'specs' => '50,000 Puffs · 650mAh · 20mL · Dual Mesh',
                'tagline' => 'Longer puffs, bolder flavor. Crystal transparent 50K prefilled pod with Type-C charging.',
            ],
            'black-elite-pro' => [
                'word' => 'ELITE',
                'eyebrow' => '50K Puffs • 20mL • 30mg',
                'image' => asset('images/hero/black-elite-pro.png'),
                'glow' => 'rgba(212, 212, 216, 0.20)',
                'bg_from' => '#18181d',
                'bg_to' => '#050507',
                'specs' => '50,000 Puffs · 20mL · 30mg Nicotine',
                'tagline' => 'Refined frosted finish delivering 50,000 smooth puffs across fruit and dessert blends.',
            ],
            'xblack-clear-v2' => [
                'word' => 'XBLACK',
                'eyebrow' => 'Clear Refillable • Magnetic Fit',
                'image' => asset('images/hero/xblack-clear-v2.png'),
                'glow' => 'rgba(217, 119, 6, 0.24)',
                'bg_from' => '#1b130c',
                'bg_to' => '#050507',
                'specs' => '20mL Capacity · Mesh Coil · Leak-Resistant',
                'tagline' => 'Smoked clear refillable v2 pod built with strong magnetic lock and smooth mesh delivery.',
            ],
        ];

        $categoriesBySlug = $categories->keyBy('slug');
        $heroSlides = [];

        foreach ($showcaseMeta as $slug => $meta) {
            $category = $categoriesBySlug->get($slug);
            if (! $category) {
                continue;
            }

            $leadProduct = $category->products->first();
            $heroSlides[] = array_merge($meta, [
                'category' => $category,
                'product' => $leadProduct,
                'flavors' => $category->products->pluck('flavor')->filter()->values(),
                'total_stock' => $category->products->sum('stock'),
                'price' => $leadProduct ? $leadProduct->formatted_price : '₱325.00',
            ]);
        }

        $featuredProducts = Product::with(['category', 'supplier'])
            ->when($selectedSlug, fn ($query) => $query->whereHas('category', fn ($c) => $c->where('slug', $selectedSlug)))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('flavor', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $stats = [
            'products' => Product::count(),
            'categories' => $categories->count(),
            'suppliers' => Supplier::count(),
            'in_stock' => Product::where('stock', '>', 0)->count(),
        ];

        return view('storefront.home', [
            'heroSlides' => $heroSlides,
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'selectedSlug' => $selectedSlug,
            'search' => $search,
            'stats' => $stats,
        ]);
    }
}
