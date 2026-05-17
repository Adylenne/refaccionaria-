<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Abrir caja
            </h2>
            <p class="text-sm text-slate-500">
                Registra el dinero inicial con el que empieza el turno.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F3F7FC] py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="relative overflow-hidden bg-gradient-to-br from-[#005BAC] to-[#003B73] px-6 py-6 text-white lg:px-8">
                    <div class="absolute inset-0 opacity-20"
                         style="background-image: linear-gradient(rgba(255,255,255,0.18) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.18) 1px, transparent 1px); background-size: 38px 38px;">
                    </div>

                    <div class="relative flex items-start gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/25">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16v10H4V7Zm3 3h.01M17 14h.01M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.22em] text-blue-100">
                                Inicio de turno
                            </p>

                            <h3 class="mt-2 text-3xl font-black">
                                Abrir caja
                            </h3>

                            <p class="mt-3 max-w-2xl text-sm leading-7 text-blue-100">
                                Ingresa el dinero inicial disponible para dar cambio durante el turno.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 lg:p-8">
                    <form action="{{ route('admin.cash-registers.store') }}" method="POST">
                        @csrf

                        <div class="space-y-6">
                            <div>
                                <label for="initial_amount" class="mb-2 block text-sm font-black text-slate-700">
                                    Monto inicial
                                </label>

                                <input type="number"
                                       name="initial_amount"
                                       id="initial_amount"
                                       value="{{ old('initial_amount', 0) }}"
                                       step="0.01"
                                       min="0"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       placeholder="Ejemplo: 500.00"
                                       required>

                                @error('initial_amount')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <div class="mt-3 rounded-2xl border border-[#C9D8EA] bg-[#EAF3FF] px-5 py-4 text-[#003B73]">
                                    <div class="flex items-start gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-[#005BAC] ring-1 ring-[#C9D8EA]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m4-8a4 4 0 0 0-4-2H9.5a2.5 2.5 0 0 0 0 5H14a2.5 2.5 0 0 1 0 5h-2a4 4 0 0 1-4-2" />
                                            </svg>
                                        </div>

                                        <div>
                                            <p class="text-sm font-black">
                                                Dinero para iniciar
                                            </p>
                                            <p class="mt-1 text-sm leading-6">
                                                Este es el dinero con el que inicia la caja para dar cambio.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="opening_notes" class="mb-2 block text-sm font-black text-slate-700">
                                    Notas de apertura
                                </label>

                                <textarea name="opening_notes"
                                          id="opening_notes"
                                          rows="4"
                                          class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                          placeholder="Ejemplo: Caja abierta para turno de la mañana">{{ old('opening_notes') }}</textarea>

                                @error('opening_notes')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                            <a href="{{ route('admin.cash-registers.index') }}"
                               class="inline-flex items-center justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-black uppercase tracking-wide text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-2xl bg-green-600 px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                                Abrir caja

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 3a.75.75 0 0 1 .75.75v5.5h5.5a.75.75 0 0 1 0 1.5h-5.5v5.5a.75.75 0 0 1-1.5 0v-5.5h-5.5a.75.75 0 0 1 0-1.5h5.5v-5.5A.75.75 0 0 1 10 3Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>