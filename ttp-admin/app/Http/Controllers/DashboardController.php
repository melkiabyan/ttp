<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Discount;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'Pending')->count();
        $totalRevenue = (float) Order::where('status', '!=', 'Cancelled')->sum('total_price');
        $activeDiscounts = Discount::whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->count();

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

        $recentOrders = Order::with('items.product')
            ->latest()
            ->take(6)
            ->get();

        $monthlyRaw = Order::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as ym"),
            DB::raw('COUNT(*) as order_count'),
            DB::raw("SUM(CASE WHEN status != 'Cancelled' THEN total_price ELSE 0 END) as revenue")
        )
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('ym')
            ->orderBy('ym')
            ->get()
            ->keyBy('ym');

        $chartLabels = [];
        $chartRevenues = [];
        $chartOrders = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $ym = $month->format('Y-m');
            $chartLabels[] = $month->translatedFormat('M Y');
            $chartRevenues[] = isset($monthlyRaw[$ym]) ? (float) $monthlyRaw[$ym]->revenue : 0;
            $chartOrders[] = isset($monthlyRaw[$ym]) ? (int) $monthlyRaw[$ym]->order_count : 0;
        }

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'activeDiscounts',
            'lowStockProducts',
            'recentOrders',
            'chartLabels',
            'chartRevenues',
            'chartOrders'
        ));
    }
}
