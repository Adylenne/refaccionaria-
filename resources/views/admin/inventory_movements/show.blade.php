<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Detalle del movimiento
            </h2>
            <p class="text-sm text-slate-500">
                Información completa del movimiento de inventario seleccionado.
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
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6M9 11h6M9 15h3M7 3h10a2 2 0 0 1 2 2v14l-3-2-3 2-3-2-3 2V5a2 2 0 0 1 2-2Z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#005BAC]">
                                    Producto
                                </p>

                                <h1 class="mt-2 text-3xl font-black text-slate-950">
                                    {{ $inventoryMovement->product?->name ?? 'Producto eliminado' }}
                                </h1>
                            </div>
                        </div>

                        <div>
                            @if ($inventoryMovement->type === 'entry')
                                <span class="inline-flex rounded-full bg-green-50 px-4 py-2 text-xs font-black text-green-700 ring-1 ring-green-200">
                                    Entrada
                                </span>
                            @elseif ($inventoryMovement->type === 'exit')
                                <span class="inline-flex rounded-full bg-red-50 px-4 py-2 text-xs font-black text-red-700 ring-1 ring-red-200">
                                    Salida
                                </span>
                            @elseif ($inventoryMovement->type === 'adjustment')
                                <span class="inline-flex rounded-full bg-yellow-50 px-4 py-2 text-xs font-black text-yellow-700 ring-1 ring-yellow-200">
                                    Ajuste
                                </span>
                            @elseif ($inventoryMovement->type === 'sale')
                                <span class="inline-flex rounded-full bg-[#EAF3FF] px-4 py-2 text-xs font-black text-[#005BAC] ring-1 ring-[#C9D8EA]">
                                    Venta
                                </span>
                            @elseif ($inventoryMovement->type === 'cancellation')
                                <span class="inline-flex rounded-full bg-purple-50 px-4 py-2 text-xs font-black text-purple-700 ring-1 ring-purple-200">
                                    Cancelación
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-slate-100 px-4 py-2 text-xs font-black text-slate-700 ring-1 ring-slate-200">
                                    Movimiento
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="p-6 lg:p-8">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                Tipo de movimiento
                            </p>

                            <div class="mt-2">
                                @if ($inventoryMovement->type === 'entry')
                                    <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-black text-green-700 ring-1 ring-green-200">
                                        Entrada
                                    </span>
                                @elseif ($inventoryMovement->type === 'exit')
                                    <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 ring-1 ring-red-200">
                                        Salida
                                    </span>
                                @elseif ($inventoryMovement->type === 'adjustment')
                                    <span class="inline-flex rounded-full bg-yellow-50 px-3 py-1 text-xs font-black text-yellow-700 ring-1 ring-yellow-200">
                                        Ajuste
                                    </span>
                                @elseif ($inventoryMovement->type === 'sale')
                                    <span class="inline-flex rounded-full bg-[#EAF3FF] px-3 py-1 text-xs font-black text-[#005BAC] ring-1 ring-[#C9D8EA]">
                                        Venta
                                    </span>
                                @elseif ($inventoryMovement->type === 'cancellation')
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

                        <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                Usuario que registró
                            </p>
                            <p class="mt-2 text-sm font-black text-slate-950">
                                {{ $inventoryMovement->user?->name ?? 'Sistema' }}
                            </p>
                        </div>

                        <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                Cantidad
                            </p>
                            <p class="mt-2 text-lg font-black text-slate-950">
                                {{ $inventoryMovement->quantity }}
                            </p>
                        </div>

                        <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                Fecha y hora
                            </p>
                            <p class="mt-2 text-sm font-black text-slate-950">
                                {{ $formatDateTime($inventoryMovement->created_at) }}
                            </p>
                        </div>

                        <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                Existencias anteriores
                            </p>
                            <p class="mt-2 text-lg font-black text-slate-950">
                                {{ $inventoryMovement->previous_stock }}
                            </p>
                        </div>

                        <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                Existencias nuevas
                            </p>
                            <p class="mt-2 text-lg font-black text-slate-950">
                                {{ $inventoryMovement->new_stock }}
                            </p>
                        </div>

                        <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 md:col-span-2">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                Descripción
                            </p>
                            <p class="mt-2 text-sm leading-7 text-slate-900">
                                {{ $inventoryMovement->description ?? 'Sin descripción' }}
                            </p>
                        </div>

                    </div>

                    <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ route('admin.inventory-movements.index') }}"
                           class="inline-flex items-center justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-black uppercase tracking-wide text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                            Volver
                        </a>

                        @if ($inventoryMovement->product)
                            <a href="{{ route('admin.products.show', $inventoryMovement->product) }}"
                               class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#005BAC] px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-[#005BAC]/20 transition hover:bg-[#003B73] focus:outline-none focus:ring-2 focus:ring-[#005BAC] focus:ring-offset-2">
                                Ver producto

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>