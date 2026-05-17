<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Reportes
            </h2>
            <p class="text-sm text-slate-500">
                Consulta ventas diarias, semanales y mensuales.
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

            {{-- Encabezado principal balanceado --}}
            <section class="mb-6 overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 16v-5m4 5V8m4 8v-7" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.22em] text-[#005BAC]">
                                    Reportes de ventas
                                </p>

                                <h1 class="mt-2 text-3xl font-black text-slate-950">
                                    {{ $title }}
                                </h1>

                                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">
                                    Periodo consultado: del
                                    <span class="font-black text-slate-800">
                                        {{ $formatDateTime($startDate) }}
                                    </span>
                                    al
                                    <span class="font-black text-slate-800">
                                        {{ $formatDateTime($endDate) }}
                                    </span>.
                                </p>
                            </div>
                        </div>

                        <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] px-6 py-5">
                            <p class="text-sm font-bold text-slate-500">
                                Total vendido
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-950">
                                ${{ number_format($totalSales, 2) }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Filtros y descarga --}}
                <div class="px-6 py-5 lg:px-8">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <h3 class="text-xl font-black text-slate-950">
                                Filtrar reporte
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                Selecciona el periodo que deseas consultar o descarga el reporte en PDF.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('admin.reports.index', ['period' => 'day']) }}"
                               class="inline-flex items-center justify-center rounded-2xl px-4 py-2.5 text-xs font-black uppercase tracking-wide transition
                                      {{ $period === 'day' ? 'bg-[#005BAC] text-white shadow-lg shadow-[#005BAC]/20' : 'bg-[#F3F7FC] text-slate-700 hover:bg-[#EAF3FF] hover:text-[#005BAC]' }}">
                                Diario
                            </a>

                            <a href="{{ route('admin.reports.index', ['period' => 'week']) }}"
                               class="inline-flex items-center justify-center rounded-2xl px-4 py-2.5 text-xs font-black uppercase tracking-wide transition
                                      {{ $period === 'week' ? 'bg-[#005BAC] text-white shadow-lg shadow-[#005BAC]/20' : 'bg-[#F3F7FC] text-slate-700 hover:bg-[#EAF3FF] hover:text-[#005BAC]' }}">
                                Semanal
                            </a>

                            <a href="{{ route('admin.reports.index', ['period' => 'month']) }}"
                               class="inline-flex items-center justify-center rounded-2xl px-4 py-2.5 text-xs font-black uppercase tracking-wide transition
                                      {{ $period === 'month' ? 'bg-[#005BAC] text-white shadow-lg shadow-[#005BAC]/20' : 'bg-[#F3F7FC] text-slate-700 hover:bg-[#EAF3FF] hover:text-[#005BAC]' }}">
                                Mensual
                            </a>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-3 md:grid-cols-3">
                        <a href="{{ route('admin.reports.pdf', ['period' => 'day']) }}"
                           class="inline-flex items-center justify-center gap-2 rounded-2xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-black uppercase tracking-wide text-red-700 transition hover:bg-red-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.75 2.75a.75.75 0 0 0-1.5 0v8.69L6.03 8.22a.75.75 0 0 0-1.06 1.06l4.5 4.5a.75.75 0 0 0 1.06 0l4.5-4.5a.75.75 0 1 0-1.06-1.06l-3.22 3.22V2.75Z" />
                                <path d="M3.5 13.75a.75.75 0 0 0-1.5 0v2A2.25 2.25 0 0 0 4.25 18h11.5A2.25 2.25 0 0 0 18 15.75v-2a.75.75 0 0 0-1.5 0v2a.75.75 0 0 1-.75.75H4.25a.75.75 0 0 1-.75-.75v-2Z" />
                            </svg>
                            Descargar diario PDF
                        </a>

                        <a href="{{ route('admin.reports.pdf', ['period' => 'week']) }}"
                           class="inline-flex items-center justify-center gap-2 rounded-2xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-black uppercase tracking-wide text-red-700 transition hover:bg-red-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.75 2.75a.75.75 0 0 0-1.5 0v8.69L6.03 8.22a.75.75 0 0 0-1.06 1.06l4.5 4.5a.75.75 0 0 0 1.06 0l4.5-4.5a.75.75 0 1 0-1.06-1.06l-3.22 3.22V2.75Z" />
                                <path d="M3.5 13.75a.75.75 0 0 0-1.5 0v2A2.25 2.25 0 0 0 4.25 18h11.5A2.25 2.25 0 0 0 18 15.75v-2a.75.75 0 0 0-1.5 0v2a.75.75 0 0 1-.75.75H4.25a.75.75 0 0 1-.75-.75v-2Z" />
                            </svg>
                            Descargar semanal PDF
                        </a>

                        <a href="{{ route('admin.reports.pdf', ['period' => 'month']) }}"
                           class="inline-flex items-center justify-center gap-2 rounded-2xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-black uppercase tracking-wide text-red-700 transition hover:bg-red-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.75 2.75a.75.75 0 0 0-1.5 0v8.69L6.03 8.22a.75.75 0 0 0-1.06 1.06l4.5 4.5a.75.75 0 0 0 1.06 0l4.5-4.5a.75.75 0 1 0-1.06-1.06l-3.22 3.22V2.75Z" />
                                <path d="M3.5 13.75a.75.75 0 0 0-1.5 0v2A2.25 2.25 0 0 0 4.25 18h11.5A2.25 2.25 0 0 0 18 15.75v-2a.75.75 0 0 0-1.5 0v2a.75.75 0 0 1-.75.75H4.25a.75.75 0 0 1-.75-.75v-2Z" />
                            </svg>
                            Descargar mensual PDF
                        </a>
                    </div>
                </div>
            </section>

            {{-- Resumen --}}
            <section class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-[1.5rem] border border-[#C9D8EA] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Total vendido
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-950">
                                ${{ number_format($totalSales, 2) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-green-50 text-green-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m4-8a4 4 0 0 0-4-2H9.5a2.5 2.5 0 0 0 0 5H14a2.5 2.5 0 0 1 0 5h-2a4 4 0 0 1-4-2" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-[1.5rem] border border-[#C9D8EA] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Número de ventas
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-950">
                                {{ $salesCount }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 4h10a2 2 0 0 1 2 2v14l-3-2-3 2-3-2-3 2V6a2 2 0 0 1 2-2Z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-[1.5rem] border border-[#C9D8EA] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Productos vendidos
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-950">
                                {{ $totalProductsSold }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-purple-50 text-purple-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-[1.5rem] border border-[#C9D8EA] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Ticket promedio
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-950">
                                ${{ number_format($averageTicket, 2) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-yellow-50 text-yellow-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 16v-5m4 5V8m4 8v-7" />
                            </svg>
                        </div>
                    </div>
                </div>
            </section>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                {{-- Ventas del periodo --}}
                <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                    <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                        <h3 class="text-2xl font-black text-slate-950">
                            Ventas del periodo
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Ventas completadas dentro del periodo seleccionado.
                        </p>
                    </div>

                    <div class="p-6 lg:p-8">
                        <div class="overflow-hidden rounded-2xl border border-[#D9E1EA]">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-[#D9E1EA]">
                                    <thead class="bg-[#F8FBFF]">
                                        <tr>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Folio
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Fecha
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Total
                                            </th>
                                            <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-wide text-slate-500">
                                                Acción
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8EEF6] bg-white">
                                        @forelse ($sales as $sale)
                                            <tr class="transition hover:bg-[#F8FBFF]">
                                                <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                    {{ $sale->folio }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                    {{ $formatDateTime($sale->sold_at) }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                    ${{ number_format($sale->total, 2) }}
                                                </td>

                                                <td class="px-5 py-4 text-right text-sm">
                                                    <a href="{{ route('admin.sales.show', $sale) }}"
                                                       class="inline-flex items-center justify-center rounded-xl border border-[#C9D8EA] bg-white px-3 py-2 text-xs font-black text-[#005BAC] transition hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                                                        Ver
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                                                    No hay ventas registradas en este periodo.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-6">
                            {{ $sales->links() }}
                        </div>
                    </div>
                </section>

                {{-- Productos más vendidos --}}
                <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                    <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                        <h3 class="text-2xl font-black text-slate-950">
                            Productos más vendidos
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Productos con mayor salida dentro del periodo.
                        </p>
                    </div>

                    <div class="p-6 lg:p-8">
                        <div class="overflow-hidden rounded-2xl border border-[#D9E1EA]">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-[#D9E1EA]">
                                    <thead class="bg-[#F8FBFF]">
                                        <tr>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Producto
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Cantidad
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Total
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8EEF6] bg-white">
                                        @forelse ($topProducts as $product)
                                            <tr class="transition hover:bg-[#F8FBFF]">
                                                <td class="px-5 py-4 text-sm">
                                                    <p class="font-black text-slate-950">
                                                        {{ $product->product_name }}
                                                    </p>
                                                    <p class="mt-1 text-xs font-bold text-slate-500">
                                                        ID: {{ $product->product_sku ?? 'Sin ID' }}
                                                    </p>
                                                </td>

                                                <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                    {{ $product->total_quantity }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                    ${{ number_format($product->total_sold, 2) }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="px-4 py-8 text-center text-slate-500">
                                                    No hay productos vendidos en este periodo.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('admin.sales.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-black text-[#005BAC] transition hover:text-[#003B73]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
                    </svg>
                    Ver historial de ventas
                </a>

                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center gap-2 text-sm font-black text-[#005BAC] transition hover:text-[#003B73]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
                    </svg>
                    Volver al panel de administrador
                </a>
            </div>

        </div>
    </div>
</x-app-layout>