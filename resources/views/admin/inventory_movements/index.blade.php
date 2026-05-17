<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Movimientos de inventario
            </h2>
            <p class="text-sm text-slate-500">
                Historial de entradas, salidas y ajustes de existencias.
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

            <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-2xl font-black text-slate-950">
                                Historial de movimientos
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                Aquí se registran los cambios de existencias realizados en inventario.
                            </p>
                        </div>

                        <a href="{{ route('admin.inventory-movements.create') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#005BAC] px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-[#005BAC]/20 transition hover:bg-[#003B73] focus:outline-none focus:ring-2 focus:ring-[#005BAC] focus:ring-offset-2">
                            Nuevo movimiento
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a.75.75 0 0 1 .75.75v5.5h5.5a.75.75 0 0 1 0 1.5h-5.5v5.5a.75.75 0 0 1-1.5 0v-5.5h-5.5a.75.75 0 0 1 0-1.5h5.5v-5.5A.75.75 0 0 1 10 3Z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="p-6 lg:p-8">
                    @if ($movements->count() > 0)
                        <div class="hidden overflow-hidden rounded-2xl border border-[#D9E1EA] xl:block">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-[#D9E1EA]">
                                    <thead class="bg-[#F8FBFF]">
                                        <tr>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Fecha
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Producto
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Tipo
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Cantidad
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Existencias anteriores
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Existencias nuevas
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Usuario
                                            </th>
                                            <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-wide text-slate-500">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8EEF6] bg-white">
                                        @forelse ($movements as $movement)
                                            <tr class="transition hover:bg-[#F8FBFF]">
                                                <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                    {{ $formatDateTime($movement->created_at) }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                    {{ $movement->product?->name ?? 'Producto eliminado' }}
                                                </td>

                                                <td class="px-5 py-4 text-sm">
                                                    @if ($movement->type === 'entry')
                                                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-black text-green-700 ring-1 ring-green-200">
                                                            Entrada
                                                        </span>
                                                    @elseif ($movement->type === 'exit')
                                                        <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 ring-1 ring-red-200">
                                                            Salida
                                                        </span>
                                                    @elseif ($movement->type === 'adjustment')
                                                        <span class="inline-flex rounded-full bg-yellow-50 px-3 py-1 text-xs font-black text-yellow-700 ring-1 ring-yellow-200">
                                                            Ajuste
                                                        </span>
                                                    @elseif ($movement->type === 'sale')
                                                        <span class="inline-flex rounded-full bg-[#EAF3FF] px-3 py-1 text-xs font-black text-[#005BAC] ring-1 ring-[#C9D8EA]">
                                                            Venta
                                                        </span>
                                                    @elseif ($movement->type === 'cancellation')
                                                        <span class="inline-flex rounded-full bg-purple-50 px-3 py-1 text-xs font-black text-purple-700 ring-1 ring-purple-200">
                                                            Cancelación
                                                        </span>
                                                    @else
                                                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-700 ring-1 ring-slate-200">
                                                            Movimiento
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                    {{ $movement->quantity }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                    {{ $movement->previous_stock }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                    {{ $movement->new_stock }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                    {{ $movement->user?->name ?? 'Sistema' }}
                                                </td>

                                                <td class="px-5 py-4 text-right text-sm">
                                                    <a href="{{ route('admin.inventory-movements.show', $movement) }}"
                                                       class="inline-flex items-center justify-center rounded-xl border border-[#C9D8EA] bg-white px-3 py-2 text-xs font-black text-[#005BAC] transition hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                                                        Ver
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="px-4 py-8 text-center text-slate-500">
                                                    Todavía no hay movimientos de inventario registrados.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 xl:hidden">
                            @foreach ($movements as $movement)
                                <article class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 shadow-sm">
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                        <div>
                                            <h4 class="text-lg font-black text-slate-950">
                                                {{ $movement->product?->name ?? 'Producto eliminado' }}
                                            </h4>

                                            <p class="mt-1 text-sm font-semibold text-slate-600">
                                                {{ $formatDateTime($movement->created_at) }}
                                            </p>

                                            <p class="mt-1 text-xs font-bold text-slate-500">
                                                Usuario: {{ $movement->user?->name ?? 'Sistema' }}
                                            </p>
                                        </div>

                                        <div>
                                            @if ($movement->type === 'entry')
                                                <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-black text-green-700 ring-1 ring-green-200">
                                                    Entrada
                                                </span>
                                            @elseif ($movement->type === 'exit')
                                                <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 ring-1 ring-red-200">
                                                    Salida
                                                </span>
                                            @elseif ($movement->type === 'adjustment')
                                                <span class="inline-flex rounded-full bg-yellow-50 px-3 py-1 text-xs font-black text-yellow-700 ring-1 ring-yellow-200">
                                                    Ajuste
                                                </span>
                                            @elseif ($movement->type === 'sale')
                                                <span class="inline-flex rounded-full bg-[#EAF3FF] px-3 py-1 text-xs font-black text-[#005BAC] ring-1 ring-[#C9D8EA]">
                                                    Venta
                                                </span>
                                            @elseif ($movement->type === 'cancellation')
                                                <span class="inline-flex rounded-full bg-purple-50 px-3 py-1 text-xs font-black text-purple-700 ring-1 ring-purple-200">
                                                    Cancelación
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-700 ring-1 ring-slate-200">
                                                    Movimiento
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Cantidad
                                            </p>
                                            <p class="mt-1 text-lg font-black text-slate-900">
                                                {{ $movement->quantity }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Existencias anteriores
                                            </p>
                                            <p class="mt-1 text-lg font-black text-slate-900">
                                                {{ $movement->previous_stock }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Existencias nuevas
                                            </p>
                                            <p class="mt-1 text-lg font-black text-slate-900">
                                                {{ $movement->new_stock }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-5">
                                        <a href="{{ route('admin.inventory-movements.show', $movement) }}"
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
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6M9 11h6M9 15h3M7 3h10a2 2 0 0 1 2 2v14l-3-2-3 2-3-2-3 2V5a2 2 0 0 1 2-2Z" />
                                </svg>
                            </div>

                            <h4 class="mt-5 text-2xl font-black text-slate-950">
                                Todavía no hay movimientos de inventario registrados.
                            </h4>

                            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-600">
                                Aquí aparecerán las entradas, salidas y ajustes de existencias que se realicen.
                            </p>
                        </div>
                    @endif

                    <div class="mt-6">
                        {{ $movements->links() }}
                    </div>
                </div>
            </section>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('admin.inventory.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-black text-[#005BAC] transition hover:text-[#003B73]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
                    </svg>
                    Volver a inventario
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