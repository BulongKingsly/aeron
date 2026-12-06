<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockLog;
use App\Models\Supplier;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $metrics = [
            'total_products' => Product::count(),
            'low_stock' => Product::where('stock', '>', 0)->where('stock', '<', 5)->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
            'total_orders' => Order::count(),
            'total_categories' => Category::count(),
            'total_suppliers' => Supplier::count(),
        ];

        $lowStockProducts = Product::with(['category', 'supplier', 'user'])
            ->where('stock', '<', 5)
            ->orderBy('stock')
            ->take(6)
            ->get();

        $recentLogs = StockLog::with(['product', 'user'])
            ->latest()
            ->take(8)
            ->get();

        $recentOrders = Order::with(['user', 'products'])
            ->withCount('products')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'metrics',
            'lowStockProducts',
            'recentLogs',
            'recentOrders'
        ));
    }
}
