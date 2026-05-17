<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashRegister;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CashRegisterController extends Controller
{
    /**
     * Muestra el historial de cajas.
     */
    public function index(): View
    {
        $openCashRegister = CashRegister::where('status', 'open')
            ->where('opened_by', auth()->id())
            ->first();

        $cashRegisters = CashRegister::with(['openedBy', 'closedBy'])
            ->latest()
            ->paginate(10);

        return view('admin.cash_registers.index', compact('cashRegisters', 'openCashRegister'));
    }

    /**
     * Muestra el formulario para abrir caja.
     */
    public function create(): View|RedirectResponse
    {
        $openCashRegister = CashRegister::where('status', 'open')
            ->where('opened_by', auth()->id())
            ->first();

        if ($openCashRegister) {
            return redirect()
                ->route('admin.cash-registers.index')
                ->with('error', 'Ya tienes una caja abierta. Debes cerrar tu turno antes de abrir otro.');
        }

        return view('admin.cash_registers.create');
    }

    /**
     * Guarda la apertura de caja.
     */
    public function store(Request $request): RedirectResponse
    {
        $openCashRegister = CashRegister::where('status', 'open')
            ->where('opened_by', auth()->id())
            ->first();

        if ($openCashRegister) {
            return redirect()
                ->route('admin.cash-registers.index')
                ->with('error', 'Ya tienes una caja abierta. Debes cerrar tu turno antes de abrir otro.');
        }

        $validated = $request->validate([
            'initial_amount' => ['required', 'numeric', 'min:0'],
            'opening_notes' => ['nullable', 'string'],
        ]);

        CashRegister::create([
            'opened_by' => auth()->id(),
            'closed_by' => null,
            'initial_amount' => $validated['initial_amount'],
            'expected_amount' => $validated['initial_amount'],
            'final_amount' => null,
            'difference' => null,
            'status' => 'open',
            'opened_at' => now(),
            'closed_at' => null,
            'opening_notes' => $validated['opening_notes'] ?? null,
            'closing_notes' => null,
        ]);

        return redirect()
            ->route('admin.cash-registers.index')
            ->with('success', 'Caja abierta correctamente. Tu turno ha iniciado.');
    }

    /**
     * Muestra el detalle de una caja.
     */
    public function show(CashRegister $cashRegister): View
    {
        $cashRegister->load(['openedBy', 'closedBy', 'sales.user']);

        return view('admin.cash_registers.show', compact('cashRegister'));
    }

    /**
     * Muestra el formulario para cerrar caja.
     */
    public function close(CashRegister $cashRegister): View|RedirectResponse
    {
        if ($cashRegister->isClosed()) {
            return redirect()
                ->route('admin.cash-registers.show', $cashRegister)
                ->with('error', 'Esta caja ya está cerrada.');
        }

        if ((int) $cashRegister->opened_by !== (int) auth()->id()) {
            return redirect()
                ->route('admin.cash-registers.index')
                ->with('error', 'No puedes cerrar una caja abierta por otro usuario.');
        }

        return view('admin.cash_registers.close', compact('cashRegister'));
    }

    /**
     * Guarda el cierre de caja.
     */
    public function closeStore(Request $request, CashRegister $cashRegister): RedirectResponse
    {
        if ($cashRegister->isClosed()) {
            return redirect()
                ->route('admin.cash-registers.show', $cashRegister)
                ->with('error', 'Esta caja ya está cerrada.');
        }

        if ((int) $cashRegister->opened_by !== (int) auth()->id()) {
            return redirect()
                ->route('admin.cash-registers.index')
                ->with('error', 'No puedes cerrar una caja abierta por otro usuario.');
        }

        $validated = $request->validate([
            'final_amount' => ['required', 'numeric', 'min:0'],
            'closing_notes' => ['nullable', 'string'],
        ]);

        $difference = $validated['final_amount'] - $cashRegister->expected_amount;

        $cashRegister->update([
            'closed_by' => auth()->id(),
            'final_amount' => $validated['final_amount'],
            'difference' => $difference,
            'status' => 'closed',
            'closed_at' => now(),
            'closing_notes' => $validated['closing_notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.cash-registers.show', $cashRegister)
            ->with('success', 'Caja cerrada correctamente. Tu turno ha finalizado.');
    }
}