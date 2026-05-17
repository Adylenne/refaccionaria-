<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Detalle de caja
            </h2>
            <p class="text-sm text-slate-500">
                Consulta la información de la caja seleccionada.
            </p>
        </div>
    </x-slot>

    @php
        $formatDateTime = function ($date) {
            if (! $date) {
                return 'Pendiente';
            }

            return $date->timezone(config('app.timezone'))->format('d/m/Y H:i');
        };
    @endphp

    <div class="min-h-screen bg-[#F3F7FC] py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-semibold text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-6 overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/10">
                <div class="bg-[#004F97] px-6 py-7 sm:px-8"
                     style="background-image: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px); background-size: 38px 38px;">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-white">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M3 7h18v10H3V7Zm3 3h.01M18 14h.01M12 10a2 2 0 1 1 0 4 2 2 0 0 1 0-4Z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.25em] text-blue-100">
                                    Estado de caja
                                </p>

                                <h3 class="mt-2 text-2xl font-black text-white">
                                    Detalle de caja
                                </h3>

                                <p class="mt-3 text-sm font-medium text-blue-50">
                                    Consulta la información de la caja seleccionada.
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-col items-start gap-3 sm:items-end">
                            @if ($cashRegister->isOpen())
                                <span class="inline-flex rounded-full border border-green-200 bg-green-50 px-4 py-2 text-xs font-black text-green-700">
                                    Abierta
                                </span>
                            @else
                                <span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-black text-slate-700">
                                    Cerrada
                                </span>
                            @endif

                            <div class="flex flex-col gap-2 sm:flex-row">
                                <a href="{{ route('employee.cash-registers.index') }}"
                                   class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-xs font-black uppercase tracking-widest text-[#005BAC] shadow-lg shadow-slate-900/20 transition hover:bg-[#EAF3FF]">
                                    Volver
                                </a>

                                @if ($cashRegister->isOpen())
                                    <a href="{{ route('employee.cash-registers.close', $cashRegister) }}"
                                       class="inline-flex items-center justify-center rounded-2xl bg-red-600 px-5 py-3 text-xs font-black uppercase tracking-widest text-white shadow-lg shadow-slate-900/20 transition hover:bg-red-700">
                                        Cerrar turno
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-6 overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="border-b border-[#D9E1EA] p-6 sm:p-8">
                    <h3 class="text-xl font-black text-slate-900">
                        Información general
                    </h3>
                    <p class="mt-2 text-sm font-medium text-slate-500">
                        Datos principales de la caja.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2 sm:p-8">
                    <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                        <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                            Abierta por
                        </p>
                        <p class="mt-2 text-sm font-black text-slate-900">
                            {{ $cashRegister->openedBy?->name ?? 'No disponible' }}
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                        <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                            Cerrada por
                        </p>
                        <p class="mt-2 text-sm font-black text-slate-900">
                            {{ $cashRegister->closedBy?->name ?? 'Pendiente' }}
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                        <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                            Fecha y hora de apertura
                        </p>
                        <p class="mt-2 text-sm font-black text-slate-900">
                            {{ $formatDateTime($cashRegister->opened_at) }}
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                        <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                            Fecha y hora de cierre
                        </p>
                        <p class="mt-2 text-sm font-black text-slate-900">
                            {{ $formatDateTime($cashRegister->closed_at) }}
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                        <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                            Monto inicial
                        </p>
                        <p class="mt-2 text-sm font-black text-slate-900">
                            ${{ number_format($cashRegister->initial_amount, 2) }}
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                        <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                            Monto esperado
                        </p>
                        <p class="mt-2 text-sm font-black text-slate-900">
                            ${{ number_format($cashRegister->expected_amount, 2) }}
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                        <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                            Dinero contado físicamente
                        </p>
                        <p class="mt-2 text-sm font-black text-slate-900">
                            @if ($cashRegister->final_amount !== null)
                                ${{ number_format($cashRegister->final_amount, 2) }}
                            @else
                                Pendiente
                            @endif
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                        <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                            Diferencia
                        </p>

                        @if ($cashRegister->difference === null)
                            <p class="mt-2 text-sm font-black text-slate-500">
                                Pendiente
                            </p>
                        @elseif ($cashRegister->difference > 0)
                            <p class="mt-2 text-sm font-black text-green-700">
                                +${{ number_format($cashRegister->difference, 2) }}
                            </p>
                        @elseif ($cashRegister->difference < 0)
                            <p class="mt-2 text-sm font-black text-red-700">
                                -${{ number_format(abs($cashRegister->difference), 2) }}
                            </p>
                        @else
                            <p class="mt-2 text-sm font-black text-slate-900">
                                $0.00
                            </p>
                        @endif
                    </div>

                    <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5 sm:col-span-2">
                        <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                            Notas de apertura
                        </p>
                        <p class="mt-2 text-sm font-semibold text-slate-900">
                            {{ $cashRegister->opening_notes ?? 'Sin notas de apertura' }}
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5 sm:col-span-2">
                        <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                            Notas de cierre
                        </p>
                        <p class="mt-2 text-sm font-semibold text-slate-900">
                            {{ $cashRegister->closing_notes ?? 'Sin notas de cierre' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Ventas relacionadas --}}
            <div class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="border-b border-[#D9E1EA] p-6 sm:p-8">
                    <h3 class="text-xl font-black text-slate-900">
                        Ventas relacionadas con esta caja
                    </h3>
                    <p class="mt-2 text-sm font-medium text-slate-500">
                        Consulta las ventas registradas mientras esta caja estuvo abierta.
                    </p>
                </div>

                <div class="p-6 sm:p-8">
                    <div class="overflow-hidden rounded-3xl border border-[#C9D8EA]">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-[#D9E1EA]">
                                <thead class="bg-[#F8FBFF]">
                                    <tr>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Folio
                                        </th>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Fecha
                                        </th>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Vendió
                                        </th>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Total
                                        </th>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Estado
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-[#D9E1EA] bg-white">
                                    @forelse ($cashRegister->sales as $sale)
                                        <tr class="transition hover:bg-[#F8FBFF]">
                                            <td class="px-4 py-4 text-sm font-black text-slate-900">
                                                {{ $sale->folio }}
                                            </td>

                                            <td class="px-4 py-4 text-sm font-semibold text-slate-600">
                                                {{ $formatDateTime($sale->sold_at) }}
                                            </td>

                                            <td class="px-4 py-4 text-sm font-semibold text-slate-600">
                                                {{ $sale->user?->name ?? 'Usuario no disponible' }}
                                            </td>

                                            <td class="px-4 py-4 text-sm font-black text-slate-900">
                                                ${{ number_format($sale->total, 2) }}
                                            </td>

                                            <td class="px-4 py-4 text-sm">
                                                @if ($sale->status === 'completed')
                                                    <span class="inline-flex rounded-full border border-green-200 bg-green-50 px-3 py-1 text-xs font-black text-green-700">
                                                        Completada
                                                    </span>
                                                @else
                                                    <span class="inline-flex rounded-full border border-red-200 bg-red-50 px-3 py-1 text-xs font-black text-red-700">
                                                        Cancelada
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-10 text-center text-sm font-semibold text-slate-500">
                                                No hay ventas relacionadas con esta caja.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('employee.dashboard') }}"
                   class="inline-flex items-center gap-2 text-sm font-black text-[#005BAC] transition hover:text-[#003B73]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Volver al panel del empleado
                </a>
            </div>

        </div>
    </div>
</x-app-layout>