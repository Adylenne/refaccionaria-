<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Ventas
            </h2>
            <p class="text-sm text-slate-500">
                Consulta el historial de ventas registradas en el sistema.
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
                <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-green-800 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
                            </svg>
                        </div>

                        <div>
                            <p class="font-black">
                                Operación realizada correctamente
                            </p>
                            <p class="mt-1 text-sm">
                                {{ session('success') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-800 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                            </svg>
                        </div>

                        <div>
                            <p class="font-black">
                                No se pudo realizar la operación
                            </p>
                            <p class="mt-1 text-sm">
                                {{ session('error') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="relative overflow-hidden bg-gradient-to-br from-[#005BAC] to-[#003B73] px-6 py-6 text-white lg:px-8">
                    <div class="absolute inset-0 opacity-20"
                         style="background-image: linear-gradient(rgba(255,255,255,0.18) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.18) 1px, transparent 1px); background-size: 38px 38px;">
                    </div>

                    <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/25">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 4h10a2 2 0 0 1 2 2v14l-3-2-3 2-3-2-3 2V6a2 2 0 0 1 2-2Z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.22em] text-blue-100">
                                    Historial de ventas
                                </p>

                                <h3 class="mt-2 text-3xl font-black">
                                    Ventas registradas
                                </h3>

                                <p class="mt-3 max-w-2xl text-sm leading-7 text-blue-100">
                                    Aquí aparecerán las ventas realizadas desde el punto de venta.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('admin.sales.create') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-2xl bg-green-600 px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-green-900/20 transition hover:-translate-y-0.5 hover:bg-green-700">
                            Nueva venta

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a.75.75 0 0 1 .75.75v5.5h5.5a.75.75 0 0 1 0 1.5h-5.5v5.5a.75.75 0 0 1-1.5 0v-5.5h-5.5a.75.75 0 0 1 0-1.5h5.5v-5.5A.75.75 0 0 1 10 3Z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="p-6 lg:p-8">
                    @if ($sales->count() > 0)
                        {{-- Tabla escritorio --}}
                        <div class="hidden overflow-hidden rounded-2xl border border-[#D9E1EA] xl:block">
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
                                                Usuario
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Total
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Pago
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Cambio
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Estado
                                            </th>
                                            <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-wide text-slate-500">
                                                Acciones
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

                                                <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                    {{ $sale->user?->name ?? 'Usuario no disponible' }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                    ${{ number_format($sale->total, 2) }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                    ${{ number_format($sale->paid_amount, 2) }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                    ${{ number_format($sale->change_amount, 2) }}
                                                </td>

                                                <td class="px-5 py-4 text-sm">
                                                    @if ($sale->status === 'completed')
                                                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-black text-green-700 ring-1 ring-green-200">
                                                            Completada
                                                        </span>
                                                    @else
                                                        <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 ring-1 ring-red-200">
                                                            Cancelada
                                                        </span>
                                                    @endif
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
                                                <td colspan="8" class="px-4 py-8 text-center text-slate-500">
                                                    Todavía no hay ventas registradas.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tarjetas móvil/tablet --}}
                        <div class="grid grid-cols-1 gap-4 xl:hidden">
                            @foreach ($sales as $sale)
                                <article class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 shadow-sm">
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                        <div>
                                            <h4 class="text-lg font-black text-slate-950">
                                                Folio: {{ $sale->folio }}
                                            </h4>

                                            <p class="mt-1 text-sm font-semibold text-slate-600">
                                                {{ $formatDateTime($sale->sold_at) }}
                                            </p>

                                            <p class="mt-1 text-xs font-bold text-slate-500">
                                                Usuario: {{ $sale->user?->name ?? 'Usuario no disponible' }}
                                            </p>
                                        </div>

                                        <div>
                                            @if ($sale->status === 'completed')
                                                <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-black text-green-700 ring-1 ring-green-200">
                                                    Completada
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 ring-1 ring-red-200">
                                                    Cancelada
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Total
                                            </p>
                                            <p class="mt-1 text-lg font-black text-slate-900">
                                                ${{ number_format($sale->total, 2) }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Pago
                                            </p>
                                            <p class="mt-1 text-lg font-black text-slate-900">
                                                ${{ number_format($sale->paid_amount, 2) }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Cambio
                                            </p>
                                            <p class="mt-1 text-lg font-black text-slate-900">
                                                ${{ number_format($sale->change_amount, 2) }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-5">
                                        <a href="{{ route('admin.sales.show', $sale) }}"
                                           class="inline-flex w-full items-center justify-center rounded-2xl border border-[#C9D8EA] bg-white px-4 py-3 text-sm font-black text-[#005BAC] transition hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                                            Ver
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-[2rem] border border-dashed border-[#C9D8EA] bg-[#F8FBFF] px-6 py-14 text-center">
                            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-[1.5rem] bg-[#EAF3FF] text-[#005BAC]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 4h10a2 2 0 0 1 2 2v14l-3-2-3 2-3-2-3 2V6a2 2 0 0 1 2-2Z" />
                                </svg>
                            </div>

                            <h4 class="mt-5 text-2xl font-black text-slate-950">
                                Todavía no hay ventas registradas.
                            </h4>

                            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-600">
                                Cuando registres una venta desde el punto de venta, aparecerá aquí.
                            </p>

                            <div class="mt-6">
                                <a href="{{ route('admin.sales.create') }}"
                                   class="inline-flex items-center justify-center rounded-2xl bg-green-600 px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700">
                                    Nueva venta
                                </a>
                            </div>
                        </div>
                    @endif

                    <div class="mt-6">
                        {{ $sales->links() }}
                    </div>
                </div>
            </section>

            <div class="mt-6">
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