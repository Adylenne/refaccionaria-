<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\CashRegister;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SaleController extends Controller
{
    /**
     * Muestra el historial de ventas del empleado autenticado.
     */
    public function index(): View
    {
        $sales = Sale::with(['user', 'cashRegister'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('employee.sales.index', compact('sales'));
    }

    /**
     * Muestra el formulario del punto de venta para empleado.
     */
    public function create(): View|RedirectResponse
    {
        $openCashRegister = CashRegister::where('status', 'open')
            ->where('opened_by', auth()->id())
            ->first();

        if (! $openCashRegister) {
            return redirect()
                ->route('employee.cash-registers.create')
                ->with('error', 'Para vender primero debes abrir tu caja e iniciar tu turno.');
        }

        $products = Product::with('category')
            ->where('active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('employee.sales.create', compact('products', 'openCashRegister'));
    }

    /**
     * Guarda una nueva venta realizada por el empleado.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'products' => ['required', 'array', 'min:1'],
            'products.*.id' => ['required', 'exists:products,id'],
            'products.*.quantity' => ['required', 'integer', 'min:0'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $selectedProducts = collect($validated['products'])
            ->filter(function ($item) {
                return (int) $item['quantity'] > 0;
            })
            ->values()
            ->all();

        if (count($selectedProducts) === 0) {
            return back()
                ->withInput()
                ->with('error', 'Debes seleccionar al menos un producto con cantidad mayor a 0.');
        }

        $openCashRegister = CashRegister::where('status', 'open')
            ->where('opened_by', auth()->id())
            ->first();

        if (! $openCashRegister) {
            return redirect()
                ->route('employee.cash-registers.create')
                ->with('error', 'Para vender primero debes abrir tu caja e iniciar tu turno.');
        }

        try {
            $sale = DB::transaction(function () use ($validated, $selectedProducts, $openCashRegister) {
                $items = [];
                $total = 0;

                foreach ($selectedProducts as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['id']);
                    $quantity = (int) $item['quantity'];

                    if (! $product->active) {
                        abort(422, 'El producto "' . $product->name . '" está inactivo y no se puede vender.');
                    }

                    if ($product->stock < $quantity) {
                        abort(422, 'No hay stock suficiente para el producto "' . $product->name . '". Stock disponible: ' . $product->stock);
                    }

                    $subtotal = $product->sale_price * $quantity;
                    $total += $subtotal;

                    $items[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'unit_price' => $product->sale_price,
                        'subtotal' => $subtotal,
                    ];
                }

                $paidAmount = (float) $validated['paid_amount'];

                if ($paidAmount < $total) {
                    abort(422, 'El pago recibido no puede ser menor al total de la venta.');
                }

                $sale = Sale::create([
                    'cash_register_id' => $openCashRegister->id,
                    'user_id' => auth()->id(),
                    'folio' => $this->generateFolio(),
                    'subtotal' => $total,
                    'discount' => 0,
                    'total' => $total,
                    'paid_amount' => $paidAmount,
                    'change_amount' => $paidAmount - $total,
                    'payment_method' => 'cash',
                    'status' => 'completed',
                    'sold_at' => now(),
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($items as $item) {
                    $product = $item['product'];
                    $quantity = $item['quantity'];

                    $previousStock = $product->stock;
                    $newStock = $previousStock - $quantity;

                    $sale->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_sku' => $product->sku,
                        'quantity' => $quantity,
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $product->update([
                        'stock' => $newStock,
                    ]);

                    InventoryMovement::create([
                        'product_id' => $product->id,
                        'user_id' => auth()->id(),
                        'type' => 'sale',
                        'quantity' => $quantity,
                        'previous_stock' => $previousStock,
                        'new_stock' => $newStock,
                        'description' => 'Venta registrada por empleado con folio ' . $sale->folio,
                    ]);
                }

                $openCashRegister->update([
                    'expected_amount' => $openCashRegister->expected_amount + $total,
                ]);

                return $sale;
            });

            return redirect()
                ->route('employee.sales.show', $sale)
                ->with('success', 'Venta registrada correctamente.');
        } catch (\Throwable $exception) {
            return back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }
    }

    /**
     * Muestra el detalle de una venta del empleado autenticado.
     */
    public function show(Sale $sale): View
    {
        if ((int) $sale->user_id !== (int) auth()->id()) {
            abort(403, 'No puedes ver ventas de otro usuario.');
        }

        $sale->load(['items.product', 'user', 'cashRegister']);

        return view('employee.sales.show', compact('sale'));
    }

    /**
     * Genera un folio único para la venta.
     */
    private function generateFolio(): string
    {
        do {
            $folio = 'V-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));
        } while (Sale::where('folio', $folio)->exists());

        return $folio;
    }
}