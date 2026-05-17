<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InventoryMovementController extends Controller
{
    /**
     * Muestra el historial de movimientos de inventario.
     */
    public function index(): View
    {
        $movements = InventoryMovement::with(['product', 'user'])
            ->latest()
            ->paginate(10);

        return view('admin.inventory_movements.index', compact('movements'));
    }

    /**
     * Muestra el formulario para crear un movimiento.
     */
    public function create(): View
    {
        $products = Product::orderBy('name')->get();

        return view('admin.inventory_movements.create', compact('products'));
    }

    /**
     * Guarda un nuevo movimiento de inventario y actualiza el stock.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:entry,exit,adjustment'],
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

            $previousStock = $product->stock;
            $quantity = (int) $validated['quantity'];

            if ($validated['type'] === 'entry') {
                $newStock = $previousStock + $quantity;
            } elseif ($validated['type'] === 'exit') {
                if ($quantity > $previousStock) {
                    abort(422, 'No puedes registrar una salida mayor al stock actual.');
                }

                $newStock = $previousStock - $quantity;
            } else {
                $newStock = $quantity;
            }

            $product->update([
                'stock' => $newStock,
            ]);

            InventoryMovement::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => $validated['type'],
                'quantity' => $quantity,
                'previous_stock' => $previousStock,
                'new_stock' => $newStock,
                'description' => $validated['description'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.inventory-movements.index')
            ->with('success', 'Movimiento de inventario registrado correctamente.');
    }

    /**
     * Muestra el detalle de un movimiento.
     */
    public function show(InventoryMovement $inventoryMovement): View
    {
        $inventoryMovement->load(['product', 'user']);

        return view('admin.inventory_movements.show', compact('inventoryMovement'));
    }
}