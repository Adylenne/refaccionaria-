<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Caja
            </h2>
            <p class="text-sm text-slate-500">
                Administra la apertura y cierre de caja del negocio.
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

            {{-- Estado actual de caja --}}
            <section class="mb-6 overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="relative overflow-hidden bg-gradient-to-br from-[#005BAC] to-[#003B73] px-6 py-6 text-white lg:px-8">
                    <div class="absolute inset-0 opacity-20"
                         style="background-image: linear-gradient(rgba(255,255,255,0.18) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.18) 1px, transparent 1px); background-size: 38px 38px;">
                    </div>

                    <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/25">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16v10H4V7Zm3 3h.01M17 14h.01M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.22em] text-blue-100">
                                    Estado actual de caja
                                </p>

                                @if ($openCashRegister)
                                    <h3 class="mt-2 text-3xl font-black">
                                        Caja abierta
                                    </h3>

                                    <p class="mt-3 text-sm leading-6 text-blue-100">
                                        Hay una caja abierta desde:
                                        <span class="font-black text-white">
                                            {{ $formatDateTime($openCashRegister->opened_at) }}
                                        </span>
                                    </p>

                                    <p class="mt-1 text-sm leading-6 text-blue-100">
                                        Abierta por:
                                        <span class="font-black text-white">
                                            {{ $openCashRegister->openedBy?->name ?? 'Usuario no disponible' }}
                                        </span>
                                    </p>
                                @else
                                    <h3 class="mt-2 text-3xl font-black">
                                        No hay caja abierta
                                    </h3>

                                    <p class="mt-3 text-sm leading-6 text-blue-100">
                                        Actualmente no hay una caja abierta para registrar operaciones.
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col gap-2 sm:flex-row">
                            @if ($openCashRegister)
                                <a href="{{ route('admin.cash-registers.show', $openCashRegister) }}"
                                   class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-black uppercase tracking-wide text-[#005BAC] shadow-lg shadow-slate-900/10 transition hover:-translate-y-0.5 hover:bg-[#EAF3FF]">
                                    Ver caja abierta
                                </a>

                                <a href="{{ route('admin.cash-registers.close', $openCashRegister) }}"
                                   class="inline-flex items-center justify-center rounded-2xl bg-red-600 px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-red-900/20 transition hover:-translate-y-0.5 hover:bg-red-700">
                                    Cerrar caja
                                </a>
                            @else
                                <a href="{{ route('admin.cash-registers.create') }}"
                                   class="inline-flex items-center justify-center gap-2 rounded-2xl bg-green-600 px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-green-900/20 transition hover:-translate-y-0.5 hover:bg-green-700">
                                    Abrir caja

                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 3a.75.75 0 0 1 .75.75v5.5h5.5a.75.75 0 0 1 0 1.5h-5.5v5.5a.75.75 0 0 1-1.5 0v-5.5h-5.5a.75.75 0 0 1 0-1.5h5.5v-5.5A.75.75 0 0 1 10 3Z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            {{-- Historial de cajas --}}
            <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                    <h3 class="text-2xl font-black text-slate-950">
                        Historial de cajas
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Consulta las cajas abiertas y cerradas.
                    </p>
                </div>

                <div class="p-6 lg:p-8">
                    @if ($cashRegisters->count() > 0)
                        {{-- Tabla escritorio --}}
                        <div class="hidden overflow-hidden rounded-2xl border border-[#D9E1EA] xl:block">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-[#D9E1EA]">
                                    <thead class="bg-[#F8FBFF]">
                                        <tr>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Estado
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Abierta por
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Monto inicial
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Esperado
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Final contado
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Diferencia
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Apertura
                                            </th>
                                            <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-wide text-slate-500">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8EEF6] bg-white">
                                        @forelse ($cashRegisters as $cashRegister)
                                            <tr class="transition hover:bg-[#F8FBFF]">
                                                <td class="px-5 py-4 text-sm">
                                                    @if ($cashRegister->status === 'open')
                                                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-black text-green-700 ring-1 ring-green-200">
                                                            Abierta
                                                        </span>
                                                    @else
                                                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-700 ring-1 ring-slate-200">
                                                            Cerrada
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                    {{ $cashRegister->openedBy?->name ?? 'No disponible' }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                    ${{ number_format($cashRegister->initial_amount, 2) }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                    ${{ number_format($cashRegister->expected_amount, 2) }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                    @if ($cashRegister->final_amount !== null)
                                                        ${{ number_format($cashRegister->final_amount, 2) }}
                                                    @else
                                                        Pendiente
                                                    @endif
                                                </td>

                                                <td class="px-5 py-4 text-sm">
                                                    @if ($cashRegister->difference === null)
                                                        <span class="font-semibold text-slate-500">
                                                            Pendiente
                                                        </span>
                                                    @elseif ($cashRegister->difference > 0)
                                                        <span class="font-black text-green-700">
                                                            +${{ number_format($cashRegister->difference, 2) }}
                                                        </span>
                                                    @elseif ($cashRegister->difference < 0)
                                                        <span class="font-black text-red-700">
                                                            -${{ number_format(abs($cashRegister->difference), 2) }}
                                                        </span>
                                                    @else
                                                        <span class="font-black text-slate-950">
                                                            $0.00
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                    {{ $formatDateTime($cashRegister->opened_at) }}
                                                </td>

                                                <td class="px-5 py-4 text-right text-sm">
                                                    <div class="flex items-center justify-end gap-2">
                                                        <a href="{{ route('admin.cash-registers.show', $cashRegister) }}"
                                                           class="inline-flex items-center justify-center rounded-xl border border-[#C9D8EA] bg-white px-3 py-2 text-xs font-black text-[#005BAC] transition hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                                                            Ver
                                                        </a>

                                                        @if ($cashRegister->isOpen())
                                                            <a href="{{ route('admin.cash-registers.close', $cashRegister) }}"
                                                               class="inline-flex items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-black text-red-700 transition hover:bg-red-100">
                                                                Cerrar
                                                            </a>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="px-4 py-8 text-center text-slate-500">
                                                    Todavía no hay cajas registradas.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tarjetas móvil/tablet --}}
                        <div class="grid grid-cols-1 gap-4 xl:hidden">
                            @foreach ($cashRegisters as $cashRegister)
                                <article class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 shadow-sm">
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                        <div>
                                            <h4 class="text-lg font-black text-slate-950">
                                                Caja {{ $cashRegister->status === 'open' ? 'abierta' : 'cerrada' }}
                                            </h4>

                                            <p class="mt-1 text-sm font-semibold text-slate-600">
                                                Abierta por: {{ $cashRegister->openedBy?->name ?? 'No disponible' }}
                                            </p>

                                            <p class="mt-1 text-xs font-bold text-slate-500">
                                                Apertura: {{ $formatDateTime($cashRegister->opened_at) }}
                                            </p>
                                        </div>

                                        <div>
                                            @if ($cashRegister->status === 'open')
                                                <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-black text-green-700 ring-1 ring-green-200">
                                                    Abierta
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-700 ring-1 ring-slate-200">
                                                    Cerrada
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Monto inicial
                                            </p>
                                            <p class="mt-1 text-lg font-black text-slate-900">
                                                ${{ number_format($cashRegister->initial_amount, 2) }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Esperado
                                            </p>
                                            <p class="mt-1 text-lg font-black text-slate-900">
                                                ${{ number_format($cashRegister->expected_amount, 2) }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Final contado
                                            </p>
                                            <p class="mt-1 text-lg font-black text-slate-900">
                                                @if ($cashRegister->final_amount !== null)
                                                    ${{ number_format($cashRegister->final_amount, 2) }}
                                                @else
                                                    Pendiente
                                                @endif
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Diferencia
                                            </p>

                                            <p class="mt-1 text-lg font-black">
                                                @if ($cashRegister->difference === null)
                                                    <span class="text-slate-500">
                                                        Pendiente
                                                    </span>
                                                @elseif ($cashRegister->difference > 0)
                                                    <span class="text-green-700">
                                                        +${{ number_format($cashRegister->difference, 2) }}
                                                    </span>
                                                @elseif ($cashRegister->difference < 0)
                                                    <span class="text-red-700">
                                                        -${{ number_format(abs($cashRegister->difference), 2) }}
                                                    </span>
                                                @else
                                                    <span class="text-slate-950">
                                                        $0.00
                                                    </span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-5 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                        <a href="{{ route('admin.cash-registers.show', $cashRegister) }}"
                                           class="inline-flex items-center justify-center rounded-2xl border border-[#C9D8EA] bg-white px-4 py-3 text-sm font-black text-[#005BAC] transition hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                                            Ver
                                        </a>

                                        @if ($cashRegister->isOpen())
                                            <a href="{{ route('admin.cash-registers.close', $cashRegister) }}"
                                               class="inline-flex items-center justify-center rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-black text-red-700 transition hover:bg-red-100">
                                                Cerrar
                                            </a>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-[2rem] border border-dashed border-[#C9D8EA] bg-[#F8FBFF] px-6 py-14 text-center">
                            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-[1.5rem] bg-[#EAF3FF] text-[#005BAC]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16v10H4V7Zm3 3h.01M17 14h.01M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                </svg>
                            </div>

                            <h4 class="mt-5 text-2xl font-black text-slate-950">
                                Todavía no hay cajas registradas.
                            </h4>

                            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-600">
                                Cuando abras una caja, aparecerá aquí su historial.
                            </p>
                        </div>
                    @endif

                    <div class="mt-6">
                        {{ $cashRegisters->links() }}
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