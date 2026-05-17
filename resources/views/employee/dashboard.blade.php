<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Panel del empleado
            </h2>
            <p class="text-sm text-slate-500">
                Accesos principales para venta y atención al cliente.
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

            {{-- Bienvenida --}}
            <div class="mb-6 overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="p-6 sm:p-8">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <div class="mb-3 inline-flex items-center rounded-full border border-[#C9D8EA] bg-[#EAF3FF] px-4 py-1.5 text-xs font-black uppercase tracking-wide text-[#005BAC]">
                                Panel del empleado
                            </div>

                            <h1 class="text-2xl font-black text-slate-900 sm:text-3xl">
                                Bienvenido, {{ auth()->user()->name }}
                            </h1>

                            <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-600">
                                Desde este panel puedes entrar al punto de venta, revisar tus ventas y consultar el estado de caja.
                            </p>
                        </div>

                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-3xl bg-[#005BAC] text-white shadow-lg shadow-[#005BAC]/20">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 6h6m-7 4h8m-9 4h10M7 3h10a2 2 0 0 1 2 2v14l-3-2-3 2-3-2-3 2V5a2 2 0 0 1 2-2Z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Resumen rápido --}}
            <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="overflow-hidden rounded-3xl border border-[#C9D8EA] bg-white p-5 shadow-xl shadow-slate-900/5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Mis ventas de hoy
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-900">
                                {{ $todaySalesCount }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 14h6m-6-4h6m-7 8h8m-9 3h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-3xl border border-[#C9D8EA] bg-white p-5 shadow-xl shadow-slate-900/5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Total vendido por mí hoy
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-900">
                                ${{ number_format($todaySalesTotal, 2) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 6v12m4-9.5A4 4 0 0 0 12 6c-2.2 0-4 1.1-4 2.5S9.8 11 12 11s4 1.1 4 2.5S14.2 16 12 16a4 4 0 0 1-4-2.5" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-3xl border border-[#C9D8EA] bg-white p-5 shadow-xl shadow-slate-900/5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Estado de caja
                            </p>

                            @if ($openCashRegister)
                                <p class="mt-2 text-3xl font-black text-green-700">
                                    Abierta
                                </p>

                                <p class="mt-1 text-xs font-semibold text-slate-500">
                                    Desde {{ $formatDateTime($openCashRegister->opened_at) }}
                                </p>
                            @else
                                <p class="mt-2 text-3xl font-black text-red-700">
                                    Cerrada
                                </p>

                                <p class="mt-1 text-xs font-semibold text-slate-500">
                                    No hay caja abierta.
                                </p>
                            @endif
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3 7h18v10H3V7Zm3 3h.01M18 14h.01M12 10a2 2 0 1 1 0 4 2 2 0 0 1 0-4Z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Accesos rápidos --}}
            <div class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="p-6 sm:p-8">
                    <div class="mb-5">
                        <h3 class="text-lg font-black text-slate-900">
                            Accesos rápidos
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                        <a href="{{ route('employee.sales.create') }}"
                           class="group block rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-0.5 hover:border-[#005BAC] hover:bg-[#EAF3FF] hover:shadow-lg hover:shadow-slate-900/5">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h4 class="font-black text-slate-900">
                                        Punto de venta
                                    </h4>
                                    <p class="mt-1 text-sm leading-5 text-slate-500">
                                        Registrar una nueva venta.
                                    </p>
                                </div>

                                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-[#005BAC] shadow-sm transition group-hover:scale-105">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M3 3h2l2.2 10.5A2 2 0 0 0 9.2 15h6.9a2 2 0 0 0 2-1.5L20 7H6m3 13a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm8 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" />
                                    </svg>
                                </span>
                            </div>
                        </a>

                        <a href="{{ route('employee.sales.index') }}"
                           class="group block rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-0.5 hover:border-[#005BAC] hover:bg-[#EAF3FF] hover:shadow-lg hover:shadow-slate-900/5">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h4 class="font-black text-slate-900">
                                        Historial de ventas
                                    </h4>
                                    <p class="mt-1 text-sm leading-5 text-slate-500">
                                        Consultar mis ventas registradas.
                                    </p>
                                </div>

                                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-[#005BAC] shadow-sm transition group-hover:scale-105">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 14h6m-6-4h6m-7 8h8m-9 3h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z" />
                                    </svg>
                                </span>
                            </div>
                        </a>

                        <a href="{{ route('employee.cash-registers.index') }}"
                           class="group block rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-0.5 hover:border-[#005BAC] hover:bg-[#EAF3FF] hover:shadow-lg hover:shadow-slate-900/5">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h4 class="font-black text-slate-900">
                                        Caja
                                    </h4>
                                    <p class="mt-1 text-sm leading-5 text-slate-500">
                                        Consultar mi caja abierta o cerrada.
                                    </p>
                                </div>

                                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-[#005BAC] shadow-sm transition group-hover:scale-105">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M3 7h18v10H3V7Zm3 3h.01M18 14h.01M12 10a2 2 0 1 1 0 4 2 2 0 0 1 0-4Z" />
                                    </svg>
                                </span>
                            </div>
                        </a>

                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>