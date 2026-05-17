<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Cerrar caja
            </h2>
            <p class="text-sm text-slate-500">
                Finaliza tu turno registrando el dinero contado físicamente.
            </p>
        </div>
    </x-slot>

    @php
        $formatDateTime = function ($date) {
            if (! $date) {
                return 'No disponible';
            }

            return $date->timezone(config('app.timezone'))->format('d/m/Y H:i');
        };
    @endphp

    <div class="min-h-screen bg-[#F3F7FC] py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/10">
                <div class="bg-[#004F97] px-6 py-7 sm:px-8"
                     style="background-image: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px); background-size: 38px 38px;">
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
                                Finalizar turno
                            </p>

                            <h3 class="mt-2 text-2xl font-black text-white">
                                Cerrar caja
                            </h3>

                            <p class="mt-3 text-sm font-medium text-blue-50">
                                Finaliza tu turno registrando el dinero contado físicamente.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <div class="mb-6 rounded-3xl border border-red-200 bg-red-50 p-5">
                        <div class="flex gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-red-100 text-red-700">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-base font-black text-red-800">
                                    Confirma antes de cerrar la caja
                                </h3>
                                <p class="mt-1 text-sm font-semibold text-red-700">
                                    Al cerrar tu caja se finalizará tu turno. Revisa que el dinero contado sea correcto antes de continuar.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-black text-slate-900">
                            Resumen de tu turno
                        </h3>
                    </div>

                    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2">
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
                                Fecha y hora de apertura
                            </p>
                            <p class="mt-2 text-sm font-black text-slate-900">
                                {{ $formatDateTime($cashRegister->opened_at) }}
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
                    </div>

                    <div class="mb-6 rounded-3xl border border-yellow-200 bg-yellow-50 px-5 py-4 text-sm font-semibold text-yellow-800">
                        El monto esperado se calcula con el dinero inicial más las ventas que registraste durante tu turno.
                    </div>

                    <form action="{{ route('employee.cash-registers.close-store', $cashRegister) }}"
                          method="POST"
                          class="confirm-form"
                          data-title="Cerrar caja"
                          data-message="¿Seguro que deseas cerrar tu caja y finalizar tu turno? Esta acción no se puede deshacer."
                          data-confirm-text="Sí, cerrar caja"
                          data-cancel-text="Cancelar">
                        @csrf
                        @method('PATCH')

                        <div class="mb-5">
                            <label for="final_amount" class="mb-1 block text-sm font-black text-slate-700">
                                Dinero contado físicamente
                            </label>

                            <input type="number"
                                   name="final_amount"
                                   id="final_amount"
                                   value="{{ old('final_amount', $cashRegister->expected_amount) }}"
                                   step="0.01"
                                   min="0"
                                   class="block w-full rounded-2xl border-[#C9D8EA] bg-[#F8FBFF] shadow-sm focus:border-[#005BAC] focus:ring-[#005BAC]"
                                   placeholder="Ejemplo: 500.00"
                                   required>

                            @error('final_amount')
                                <p class="mt-1 text-sm font-semibold text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            <p class="mt-1 text-xs font-semibold text-slate-500">
                                Escribe el dinero real que tienes en caja al cerrar tu turno.
                            </p>
                        </div>

                        <div class="mb-6">
                            <label for="closing_notes" class="mb-1 block text-sm font-black text-slate-700">
                                Notas de cierre
                            </label>

                            <textarea name="closing_notes"
                                      id="closing_notes"
                                      rows="4"
                                      class="block w-full rounded-2xl border-[#C9D8EA] bg-[#F8FBFF] shadow-sm focus:border-[#005BAC] focus:ring-[#005BAC]"
                                      placeholder="Ejemplo: Turno cerrado sin diferencias">{{ old('closing_notes') }}</textarea>

                            @error('closing_notes')
                                <p class="mt-1 text-sm font-semibold text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                            <a href="{{ route('employee.cash-registers.show', $cashRegister) }}"
                               class="inline-flex items-center justify-center rounded-2xl border border-[#C9D8EA] bg-white px-5 py-3 text-xs font-black uppercase tracking-widest text-slate-600 transition hover:bg-[#F8FBFF] hover:text-slate-900">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-2xl bg-red-600 px-5 py-3 text-xs font-black uppercase tracking-widest text-white shadow-lg shadow-slate-900/10 transition hover:bg-red-700">
                                Cerrar caja y finalizar turno
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </form>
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