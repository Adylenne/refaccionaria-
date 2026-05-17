<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\CashRegister;
use App\Models\Sale;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Muestra el panel principal del empleado.
     */
    public function index(): View
    {
        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();

        $openCashRegister = CashRegister::where('status', 'open')
            ->where('opened_by', auth()->id())
            ->first();

        $todaySalesCount = Sale::where('status', 'completed')
            ->where('user_id', auth()->id())
            ->whereBetween('sold_at', [$todayStart, $todayEnd])
            ->count();

        $todaySalesTotal = Sale::where('status', 'completed')
            ->where('user_id', auth()->id())
            ->whereBetween('sold_at', [$todayStart, $todayEnd])
            ->sum('total');

        return view('employee.dashboard', compact(
            'openCashRegister',
            'todaySalesCount',
            'todaySalesTotal'
        ));
    }
}