<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Mis ventas
            </h2>
            <p class="text-sm text-slate-500">
                Consulta las ventas que has registrado.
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

            <div class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/10">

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
                                    Historial
                                </p>

                                <h3 class="mt-2 text-2xl font-black text-white">
                                    Historial de mis ventas
                                </h3>

                                <p class="mt-3 text-sm font-medium text-blue-50">
                                    Aquí aparecerán únicamente las ventas realizadas por tu usuario.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('employee.sales.create') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#22C55E] px-5 py-3 text-xs font-black uppercase tracking-widest text-white shadow-lg shadow-slate-900/20 transition hover:bg-[#16A34A]">
                            Nueva venta
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 5v14m-7-7h14" />
                            </svg>
                        </a>
                    </div>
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
                                            Total
                                        </th>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Pago
                                        </th>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Cambio
                                        </th>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Estado
                                        </th>
                                        <th class="px-4 py-4 text-right text-xs font-black uppercase tracking-wide text-slate-500">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-[#D9E1EA] bg-white">
                                    @forelse ($sales as $sale)
                                        <tr class="transition hover:bg-[#F8FBFF]">
                                            <td class="px-4 py-4 text-sm font-black text-slate-900">
                                                {{ $sale->folio }}
                                            </td>

                                            <td class="px-4 py-4 text-sm font-semibold text-slate-600">
                                                {{ $formatDateTime($sale->sold_at) }}
                                            </td>

                                            <td class="px-4 py-4 text-sm font-black text-slate-900">
                                                ${{ number_format($sale->total, 2) }}
                                            </td>

                                            <td class="px-4 py-4 text-sm font-semibold text-slate-600">
                                                ${{ number_format($sale->paid_amount, 2) }}
                                            </td>

                                            <td class="px-4 py-4 text-sm font-semibold text-slate-600">
                                                ${{ number_format($sale->change_amount, 2) }}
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

                                            <td class="px-4 py-4 text-right text-sm">
                                                <a href="{{ route('employee.sales.show', $sale) }}"
                                                   class="inline-flex items-center justify-center rounded-2xl border border-[#C9D8EA] bg-white px-4 py-2 text-xs font-black text-[#005BAC] transition hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                                                    Ver
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-4 py-10 text-center text-sm font-semibold text-slate-500">
                                                Todavía no tienes ventas registradas.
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