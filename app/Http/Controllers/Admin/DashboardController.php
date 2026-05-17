<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Muestra el panel principal del administrador con datos reales.
     */
    public function index(): View
    {
        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $todaySalesCount = Sale::where('status', 'completed')
            ->whereBetween('sold_at', [$todayStart, $todayEnd])
            ->count();

        $todaySalesTotal = Sale::where('status', 'completed')
            ->whereBetween('sold_at', [$todayStart, $todayEnd])
            ->sum('total');

        $lowStockProducts = Product::whereColumn('stock', '<=', 'minimum_stock')
            ->where('stock', '>', 0)
            ->count();

        $monthSalesTotal = Sale::where('status', 'completed')
            ->whereBetween('sold_at', [$monthStart, $monthEnd])
            ->sum('total');

        return view('admin.dashboard', compact(
            'todaySalesCount',
            'todaySalesTotal',
            'lowStockProducts',
            'monthSalesTotal'
        ));
    }
}