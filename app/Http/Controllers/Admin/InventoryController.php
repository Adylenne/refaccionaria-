<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    /**
     * Muestra la consulta general de inventario.
     */
    public function index(Request $request): View
    {
        $status = $request->get('status');

        $products = Product::with('category')
            ->when($status === 'low_stock', function ($query) {
                $query->whereColumn('stock', '<=', 'minimum_stock')
                    ->where('stock', '>', 0);
            })
            ->when($status === 'out_of_stock', function ($query) {
                $query->where('stock', '<=', 0);
            })
            ->when($status === 'active', function ($query) {
                $query->where('active', true);
            })
            ->when($status === 'inactive', function ($query) {
                $query->where('active', false);
            })
            ->orderBy('stock')
            ->paginate(10)
            ->withQueryString();

        $totalProducts = Product::count();
        $activeProducts = Product::where('active', true)->count();
        $lowStockProducts = Product::whereColumn('stock', '<=', 'minimum_stock')
            ->where('stock', '>', 0)
            ->count();
        $outOfStockProducts = Product::where('stock', '<=', 0)->count();

        return view('admin.inventory.index', compact(
            'products',
            'status',
            'totalProducts',
            'activeProducts',
            'lowStockProducts',
            'outOfStockProducts'
        ));
    }
}