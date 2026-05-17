<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Caja
            </h2>
            <p class="text-sm text-slate-500">
                Consulta el estado actual de tu caja e inicia o finaliza tu turno.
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

            {{-- Estado actual de caja --}}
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
                                    Estado actual
                                </p>

                                <h3 class="mt-2 text-2xl font-black text-white">
                                    Estado actual de mi caja
                                </h3>

                                @if ($openCashRegister)
                                    <p class="mt-3 text-sm font-medium text-blue-50">
                                        Tu caja está abierta desde:
                                        <span class="font-black">
                                            {{ $formatDateTime($openCashRegister->opened_at) }}
                                        </span>
                                    </p>

                                    <p class="mt-1 text-sm font-medium text-blue-50">
                                        Abierta por:
                                        <span class="font-black">
                                            {{ $openCashRegister->openedBy?->name ?? 'Usuario no disponible' }}
                                        </span>
                                    </p>
                                @else
                                    <p class="mt-3 text-sm font-medium text-blue-50">
                                        No tienes una caja abierta. Para vender, primero debes iniciar tu turno.
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 sm:items-end">
                            @if ($openCashRegister)
                                <div class="rounded-2xl border border-white/20 bg-white/10 px-5 py-4 text-white">
                                    <p class="text-xs font-black uppercase tracking-widest text-blue-100">
                                        Monto esperado
                                    </p>
                                    <p class="mt-1 text-2xl font-black">
                                        ${{ number_format($openCashRegister->expected_amount, 2) }}
                                    </p>
                                </div>

                                <div class="flex flex-col gap-2 sm:flex-row">
                                    <a href="{{ route('employee.cash-registers.show', $openCashRegister) }}"
                                       class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-xs font-black uppercase tracking-widest text-[#005BAC] shadow-lg shadow-slate-900/20 transition hover:bg-[#EAF3FF]">
                                        Ver caja abierta
                                    </a>

                                    <a href="{{ route('employee.cash-registers.close', $openCashRegister) }}"
                                       class="inline-flex items-center justify-center rounded-2xl bg-red-600 px-5 py-3 text-xs font-black uppercase tracking-widest text-white shadow-lg shadow-slate-900/20 transition hover:bg-red-700">
                                        Cerrar turno
                                    </a>
                                </div>
                            @else
                                <a href="{{ route('employee.cash-registers.create') }}"
                                   class="inline-flex items-center justify-center rounded-2xl bg-[#22C55E] px-5 py-3 text-xs font-black uppercase tracking-widest text-white shadow-lg shadow-slate-900/20 transition hover:bg-[#16A34A]">
                                    Abrir caja e iniciar turno
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Historial de cajas --}}
            <div class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/10">
                <div class="p-6 sm:p-8">

                    <div class="mb-6">
                        <div class="mb-3 inline-flex items-center rounded-full border border-[#C9D8EA] bg-[#EAF3FF] px-4 py-1.5 text-xs font-black uppercase tracking-wide text-[#005BAC]">
                            Historial
                        </div>

                        <h3 class="text-lg font-black text-slate-900">
                            Historial de mis cajas
                        </h3>
                        <p class="mt-1 text-sm font-medium text-slate-500">
                            Aquí se muestran únicamente las cajas abiertas por tu usuario.
                        </p>
                    </div>

                    <div class="overflow-hidden rounded-3xl border border-[#C9D8EA]">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-[#D9E1EA]">
                                <thead class="bg-[#F8FBFF]">
                                    <tr>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Estado
                                        </th>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Monto inicial
                                        </th>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Esperado
                                        </th>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Final contado
                                        </th>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Apertura
                                        </th>
                                        <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                            Cierre
                                        </th>
                                        <th class="px-4 py-4 text-right text-xs font-black uppercase tracking-wide text-slate-500">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-[#D9E1EA] bg-white">
                                    @forelse ($cashRegisters as $cashRegister)
                                        <tr class="transition hover:bg-[#F8FBFF]">
                                            <td class="px-4 py-4 text-sm">
                                                @if ($cashRegister->status === 'open')
                                                    <span class="inline-flex rounded-full border border-green-200 bg-green-50 px-3 py-1 text-xs font-black text-green-700">
                                                        Abierta
                                                    </span>
                                                @else
                                                    <span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-black text-slate-700">
                                                        Cerrada
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-4 py-4 text-sm font-black text-slate-900">
                                                ${{ number_format($cashRegister->initial_amount, 2) }}
                                            </td>

                                            <td class="px-4 py-4 text-sm font-black text-slate-900">
                                                ${{ number_format($cashRegister->expected_amount, 2) }}
                                            </td>

                                            <td class="px-4 py-4 text-sm font-semibold text-slate-600">
                                                @if ($cashRegister->final_amount !== null)
                                                    ${{ number_format($cashRegister->final_amount, 2) }}
                                                @else
                                                    Pendiente
                                                @endif
                                            </td>

                                            <td class="px-4 py-4 text-sm font-semibold text-slate-600">
                                                {{ $formatDateTime($cashRegister->opened_at) }}
                                            </td>

                                            <td class="px-4 py-4 text-sm font-semibold text-slate-600">
                                                @if ($cashRegister->closed_at)
                                                    {{ $formatDateTime($cashRegister->closed_at) }}
                                                @else
                                                    Pendiente
                                                @endif
                                            </td>

                                            <td class="px-4 py-4 text-right text-sm">
                                                <div class="flex items-center justify-end gap-2">
                                                    <a href="{{ route('employee.cash-registers.show', $cashRegister) }}"
                                                       class="inline-flex items-center justify-center rounded-2xl border border-[#C9D8EA] bg-white px-4 py-2 text-xs font-black text-[#005BAC] transition hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                                                        Ver
                                                    </a>

                                                    @if ($cashRegister->isOpen())
                                                        <a href="{{ route('employee.cash-registers.close', $cashRegister) }}"
                                                           class="inline-flex items-center justify-center rounded-2xl border border-red-200 bg-red-50 px-4 py-2 text-xs font-black text-red-700 transition hover:bg-red-100">
                                                            Cerrar
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-4 py-10 text-center text-sm font-semibold text-slate-500">
                                                Todavía no tienes cajas registradas.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-6">
                        {{ $cashRegisters->links() }}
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