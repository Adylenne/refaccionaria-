<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Detalle de mi venta
            </h2>
            <p class="text-sm text-slate-500">
                Información completa de la venta registrada.
            </p>
        </div>
    </x-slot>

    @php
        $formatDateTime = function ($date) {
            if (! $date) {
                return 'Sin fecha';
            }

            return $date->timezone(config('app.timezone'))->format('d/m/Y H:i');
        };
    @endphp

    <div class="min-h-screen bg-[#F3F7FC] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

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
                                          d="M9 14h6m-6-4h6m-7 8h8m-9 3h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.25em] text-blue-100">
                                    Folio
                                </p>

                                <h3 class="mt-2 text-2xl font-black text-white sm:text-3xl">
                                    {{ $sale->folio }}
                                </h3>

                                <p class="mt-3 text-sm font-medium text-blue-50">
                                    Venta registrada el {{ $formatDateTime($sale->sold_at) }}.
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-col items-start gap-3 sm:items-end">
                            @if ($sale->status === 'completed')
                                <span class="inline-flex rounded-full border border-green-200 bg-green-50 px-4 py-2 text-xs font-black text-green-700">
                                    Completada
                                </span>
                            @else
                                <span class="inline-flex rounded-full border border-red-200 bg-red-50 px-4 py-2 text-xs font-black text-red-700">
                                    Cancelada
                                </span>
                            @endif

                            <div class="rounded-2xl border border-white/20 bg-white/10 px-5 py-3 text-white">
                                <p class="text-sm font-black">
                                    Total: ${{ number_format($sale->total, 2) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- Información de venta --}}
                <div class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5 lg:col-span-1">
                    <div class="border-b border-[#D9E1EA] p-6 sm:p-8">
                        <h3 class="text-xl font-black text-slate-900">
                            Información general
                        </h3>
                        <p class="mt-2 text-sm font-medium text-slate-500">
                            Datos principales de la venta.
                        </p>
                    </div>

                    <div class="space-y-4 p-6 sm:p-8">
                        <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                Folio
                            </p>
                            <p class="mt-2 text-sm font-black text-slate-900">
                                {{ $sale->folio }}
                            </p>
                        </div>

                        <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                Fecha y hora
                            </p>
                            <p class="mt-2 text-sm font-black text-slate-900">
                                {{ $formatDateTime($sale->sold_at) }}
                            </p>
                        </div>

                        <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                Vendió
                            </p>
                            <p class="mt-2 text-sm font-black text-slate-900">
                                {{ $sale->user?->name ?? 'Usuario no disponible' }}
                            </p>
                        </div>

                        <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                Método de pago
                            </p>
                            <p class="mt-2 text-sm font-black text-slate-900">
                                {{ $sale->paymentMethodLabel() }}
                            </p>
                        </div>

                        <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                Estado
                            </p>

                            <div class="mt-2">
                                @if ($sale->status === 'completed')
                                    <span class="inline-flex rounded-full border border-green-200 bg-green-50 px-3 py-1 text-xs font-black text-green-700">
                                        Completada
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full border border-red-200 bg-red-50 px-3 py-1 text-xs font-black text-red-700">
                                        Cancelada
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                Notas
                            </p>
                            <p class="mt-2 text-sm font-semibold text-slate-900">
                                {{ $sale->notes ?? 'Sin notas' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Productos vendidos --}}
                <div class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5 lg:col-span-2">
                    <div class="border-b border-[#D9E1EA] p-6 sm:p-8">
                        <h3 class="text-xl font-black text-slate-900">
                            Productos vendidos
                        </h3>
                        <p class="mt-2 text-sm font-medium text-slate-500">
                            Detalle de productos incluidos en esta venta.
                        </p>
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="overflow-hidden rounded-3xl border border-[#C9D8EA]">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-[#D9E1EA]">
                                    <thead class="bg-[#F8FBFF]">
                                        <tr>
                                            <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Producto
                                            </th>
                                            <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                ID
                                            </th>
                                            <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Cantidad
                                            </th>
                                            <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Precio unitario
                                            </th>
                                            <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Subtotal
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#D9E1EA] bg-white">
                                        @foreach ($sale->items as $item)
                                            <tr class="transition hover:bg-[#F8FBFF]">
                                                <td class="px-4 py-4 text-sm font-black text-slate-900">
                                                    {{ $item->product_name }}
                                                </td>

                                                <td class="px-4 py-4 text-sm font-semibold text-slate-600">
                                                    {{ $item->product_sku ?? 'Sin ID' }}
                                                </td>

                                                <td class="px-4 py-4 text-sm font-semibold text-slate-600">
                                                    {{ $item->quantity }}
                                                </td>

                                                <td class="px-4 py-4 text-sm font-semibold text-slate-600">
                                                    ${{ number_format($item->unit_price, 2) }}
                                                </td>

                                                <td class="px-4 py-4 text-sm font-black text-slate-900">
                                                    ${{ number_format($item->subtotal, 2) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Totales --}}
                        <div class="mt-7 flex justify-end">
                            <div class="w-full max-w-md rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-6">
                                <div class="mb-4 flex items-center justify-between">
                                    <span class="text-sm font-bold text-slate-500">
                                        Subtotal
                                    </span>
                                    <span class="text-sm font-black text-slate-900">
                                        ${{ number_format($sale->subtotal, 2) }}
                                    </span>
                                </div>

                                <div class="mb-4 flex items-center justify-between">
                                    <span class="text-sm font-bold text-slate-500">
                                        Descuento
                                    </span>
                                    <span class="text-sm font-black text-slate-900">
                                        ${{ number_format($sale->discount, 2) }}
                                    </span>
                                </div>

                                <div class="mb-4 border-t border-[#D9E1EA] pt-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-black text-slate-700">
                                            Total
                                        </span>
                                        <span class="text-2xl font-black text-slate-900">
                                            ${{ number_format($sale->total, 2) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="mb-4 flex items-center justify-between">
                                    <span class="text-sm font-bold text-slate-500">
                                        Pago recibido
                                    </span>
                                    <span class="text-sm font-black text-slate-900">
                                        ${{ number_format($sale->paid_amount, 2) }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-slate-500">
                                        Cambio entregado
                                    </span>
                                    <span class="text-xl font-black text-green-700">
                                        ${{ number_format($sale->change_amount, 2) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('employee.sales.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-black text-[#005BAC] transition hover:text-[#003B73]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Volver a mis ventas
                </a>

                <a href="{{ route('employee.sales.create') }}"
                   class="inline-flex items-center gap-2 text-sm font-black text-[#005BAC] transition hover:text-[#003B73]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 5v14m-7-7h14" />
                    </svg>
                    Nueva venta
                </a>

                <a href="{{ route('employee.dashboard') }}"
                   class="inline-flex items-center gap-2 text-sm font-black text-[#005BAC] transition hover:text-[#003B73]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 12h18M3 12l7.5-7.5M3 12l7.5 7.5" />
                    </svg>
                    Volver al panel del empleado
                </a>
            </div>

        </div>
    </div>
</x-app-layout>