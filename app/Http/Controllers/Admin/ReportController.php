<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Muestra reportes de ventas por día, semana o mes.
     */
    public function index(Request $request): View
    {
        $period = $request->get('period', 'day');

        $data = $this->buildReportData($period, true);

        return view('admin.reports.index', $data);
    }

    /**
     * Descarga el reporte en formato PDF.
     */
    public function downloadPdf(string $period)
    {
        $data = $this->buildReportData($period, false);

        $pdf = Pdf::loadView('admin.reports.pdf', $data)
            ->setPaper('letter', 'portrait');

        $fileName = 'reporte-' . $data['period'] . '-' . now()->format('Y-m-d-H-i') . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Construye los datos del reporte.
     *
     * $paginate = true  -> se usa para la vista web normal.
     * $paginate = false -> se usa para el PDF y trae todas las ventas del periodo.
     */
    private function buildReportData(string $period, bool $paginate): array
    {
        $now = now();

        if ($period === 'week') {
            $startDate = $now->copy()->startOfWeek();
            $endDate = $now->copy()->endOfWeek();
            $title = 'Reporte semanal';
        } elseif ($period === 'month') {
            $startDate = $now->copy()->startOfMonth();
            $endDate = $now->copy()->endOfMonth();
            $title = 'Reporte mensual';
        } else {
            $period = 'day';
            $startDate = $now->copy()->startOfDay();
            $endDate = $now->copy()->endOfDay();
            $title = 'Reporte diario';
        }

        $salesQuery = Sale::with(['user', 'items'])
            ->where('status', 'completed')
            ->whereBetween('sold_at', [$startDate, $endDate])
            ->latest('sold_at');

        if ($paginate) {
            $sales = $salesQuery->paginate(10)->withQueryString();
        } else {
            $sales = $salesQuery->get();
        }

        $totalSales = Sale::where('status', 'completed')
            ->whereBetween('sold_at', [$startDate, $endDate])
            ->sum('total');

        $salesCount = Sale::where('status', 'completed')
            ->whereBetween('sold_at', [$startDate, $endDate])
            ->count();

        $totalProductsSold = SaleItem::whereHas('sale', function ($query) use ($startDate, $endDate) {
                $query->where('status', 'completed')
                    ->whereBetween('sold_at', [$startDate, $endDate]);
            })
            ->sum('quantity');

        $averageTicket = $salesCount > 0 ? $totalSales / $salesCount : 0;

        $topProducts = SaleItem::selectRaw('
                product_name,
                product_sku,
                SUM(quantity) as total_quantity,
                SUM(subtotal) as total_sold
            ')
            ->whereHas('sale', function ($query) use ($startDate, $endDate) {
                $query->where('status', 'completed')
                    ->whereBetween('sold_at', [$startDate, $endDate]);
            })
            ->groupBy('product_name', 'product_sku')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        return compact(
            'period',
            'title',
            'startDate',
            'endDate',
            'sales',
            'totalSales',
            'salesCount',
            'totalProductsSold',
            'averageTicket',
            'topProducts'
        );
    }
}