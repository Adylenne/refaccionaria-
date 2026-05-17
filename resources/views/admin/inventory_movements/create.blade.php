<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Nuevo movimiento de inventario
            </h2>
            <p class="text-sm text-slate-500">
                Registra una entrada, salida o ajuste de existencias.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F3F7FC] py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6M9 11h6M9 15h3M7 3h10a2 2 0 0 1 2 2v14l-3-2-3 2-3-2-3 2V5a2 2 0 0 1 2-2Z" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-2xl font-black text-slate-950">
                                Nuevo movimiento de inventario
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                Registra una entrada, salida o ajuste de existencias.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 lg:p-8">
                    <form action="{{ route('admin.inventory-movements.store') }}" method="POST">
                        @csrf

                        <div class="space-y-6">

                            <div>
                                <label for="product_id" class="mb-2 block text-sm font-black text-slate-700">
                                    Producto
                                </label>

                                <select name="product_id"
                                        id="product_id"
                                        class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                        required>
                                    <option value="">Selecciona un producto</option>

                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }} | ID: {{ $product->sku }} | Existencias actuales: {{ $product->stock }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('product_id')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="type" class="mb-2 block text-sm font-black text-slate-700">
                                    Tipo de movimiento
                                </label>

                                <select name="type"
                                        id="type"
                                        class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                        required>
                                    <option value="">Selecciona el tipo de movimiento</option>
                                    <option value="entry" {{ old('type') === 'entry' ? 'selected' : '' }}>
                                        Entrada de mercancía
                                    </option>
                                    <option value="exit" {{ old('type') === 'exit' ? 'selected' : '' }}>
                                        Salida manual
                                    </option>
                                    <option value="adjustment" {{ old('type') === 'adjustment' ? 'selected' : '' }}>
                                        Ajuste de existencias
                                    </option>
                                </select>

                                @error('type')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <div class="mt-3 rounded-2xl border border-[#C9D8EA] bg-[#EAF3FF] px-5 py-4 text-[#003B73]">
                                    <div class="flex items-start gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-[#005BAC] ring-1 ring-[#C9D8EA]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                        </div>

                                        <div>
                                            <p class="text-sm font-black">
                                                Cómo funciona cada movimiento
                                            </p>
                                            <p class="mt-1 text-sm leading-6">
                                                <strong>Entrada:</strong> suma a las existencias actuales.
                                                <br>
                                                <strong>Salida:</strong> resta de las existencias actuales.
                                                <br>
                                                <strong>Ajuste:</strong> cambia las existencias al número que escribas.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="quantity" class="mb-2 block text-sm font-black text-slate-700">
                                    Cantidad
                                </label>

                                <input type="number"
                                       name="quantity"
                                       id="quantity"
                                       value="{{ old('quantity', 1) }}"
                                       min="1"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       required>

                                @error('quantity')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="description" class="mb-2 block text-sm font-black text-slate-700">
                                    Descripción
                                </label>

                                <textarea name="description"
                                          id="description"
                                          rows="4"
                                          class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                          placeholder="Ejemplo: Entrada de mercancía por compra a proveedor">{{ old('description') }}</textarea>

                                @error('description')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                        </div>

                        <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                            <a href="{{ route('admin.inventory-movements.index') }}"
                               class="inline-flex items-center justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-black uppercase tracking-wide text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#005BAC] px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-[#005BAC]/20 transition hover:bg-[#003B73] focus:outline-none focus:ring-2 focus:ring-[#005BAC] focus:ring-offset-2">
                                Guardar movimiento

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