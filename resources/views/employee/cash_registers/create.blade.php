<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Abrir caja
            </h2>
            <p class="text-sm text-slate-500">
                Inicia tu turno registrando el dinero inicial de caja.
            </p>
        </div>
    </x-slot>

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
                                Iniciar turno
                            </p>

                            <h3 class="mt-2 text-2xl font-black text-white">
                                Abrir caja
                            </h3>

                            <p class="mt-3 text-sm font-medium text-blue-50">
                                Para poder vender, primero debes abrir tu caja. Este registro servirá para saber a qué hora inició tu turno.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <form action="{{ route('employee.cash-registers.store') }}" method="POST">
                        @csrf

                        <div class="mb-5">
                            <label for="initial_amount" class="mb-1 block text-sm font-black text-slate-700">
                                Monto inicial en caja
                            </label>

                            <input type="number"
                                   name="initial_amount"
                                   id="initial_amount"
                                   value="{{ old('initial_amount', 0) }}"
                                   step="0.01"
                                   min="0"
                                   class="block w-full rounded-2xl border-[#C9D8EA] bg-[#F8FBFF] shadow-sm focus:border-[#005BAC] focus:ring-[#005BAC]"
                                   placeholder="Ejemplo: 500.00"
                                   required>

                            @error('initial_amount')
                                <p class="mt-1 text-sm font-semibold text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            <p class="mt-1 text-xs font-semibold text-slate-500">
                                Escribe el dinero con el que inicias tu turno.
                            </p>
                        </div>

                        <div class="mb-6">
                            <label for="opening_notes" class="mb-1 block text-sm font-black text-slate-700">
                                Notas de apertura
                            </label>

                            <textarea name="opening_notes"
                                      id="opening_notes"
                                      rows="4"
                                      class="block w-full rounded-2xl border-[#C9D8EA] bg-[#F8FBFF] shadow-sm focus:border-[#005BAC] focus:ring-[#005BAC]"
                                      placeholder="Ejemplo: Inicio de turno de la mañana">{{ old('opening_notes') }}</textarea>

                            @error('opening_notes')
                                <p class="mt-1 text-sm font-semibold text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                            <a href="{{ route('employee.cash-registers.index') }}"
                               class="inline-flex items-center justify-center rounded-2xl border border-[#C9D8EA] bg-white px-5 py-3 text-xs font-black uppercase tracking-widest text-slate-600 transition hover:bg-[#F8FBFF] hover:text-slate-900">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#22C55E] px-5 py-3 text-xs font-black uppercase tracking-widest text-white shadow-lg shadow-slate-900/10 transition hover:bg-[#16A34A]">
                                Abrir caja e iniciar turno
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="m4.5 12.75 6 6 9-13.5" />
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