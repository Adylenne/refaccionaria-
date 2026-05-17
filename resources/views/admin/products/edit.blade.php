<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Editar producto
            </h2>
            <p class="text-sm text-slate-500">
                Modifica la información del producto seleccionado.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F3F7FC] py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-2xl font-black text-slate-950">
                                Editar producto
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                Modifica la información del producto seleccionado.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 lg:p-8">
                    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label for="name" class="mb-2 block text-sm font-black text-slate-700">
                                    Nombre del producto
                                </label>

                                <input type="text"
                                       name="name"
                                       id="name"
                                       value="{{ old('name', $product->name) }}"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       placeholder="Ejemplo: Filtro de aceite"
                                       required>

                                @error('name')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="category_id" class="mb-2 block text-sm font-black text-slate-700">
                                    Categoría
                                </label>

                                <select name="category_id"
                                        id="category_id"
                                        class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]">
                                    <option value="">Sin categoría</option>

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('category_id')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="sku" class="mb-2 block text-sm font-black text-slate-700">
                                    ID
                                </label>

                                <input type="text"
                                       name="sku"
                                       id="sku"
                                       value="{{ old('sku', $product->sku) }}"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       placeholder="Ejemplo: FIL-ACE-001"
                                       required>

                                @error('sku')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="barcode" class="mb-2 block text-sm font-black text-slate-700">
                                    Código de barras
                                </label>

                                <input type="text"
                                       name="barcode"
                                       id="barcode"
                                       value="{{ old('barcode', $product->barcode) }}"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       placeholder="Opcional">

                                @error('barcode')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="brand" class="mb-2 block text-sm font-black text-slate-700">
                                    Marca
                                </label>

                                <input type="text"
                                       name="brand"
                                       id="brand"
                                       value="{{ old('brand', $product->brand) }}"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       placeholder="Ejemplo: Bosch">

                                @error('brand')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="compatible_model" class="mb-2 block text-sm font-black text-slate-700">
                                    Modelo compatible
                                </label>

                                <input type="text"
                                       name="compatible_model"
                                       id="compatible_model"
                                       value="{{ old('compatible_model', $product->compatible_model) }}"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       placeholder="Ejemplo: Tsuru, Chevy, Aveo">

                                @error('compatible_model')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="purchase_price" class="mb-2 block text-sm font-black text-slate-700">
                                    Precio de compra
                                </label>

                                <input type="number"
                                       name="purchase_price"
                                       id="purchase_price"
                                       value="{{ old('purchase_price', $product->purchase_price) }}"
                                       step="0.01"
                                       min="0"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       required>

                                @error('purchase_price')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="sale_price" class="mb-2 block text-sm font-black text-slate-700">
                                    Precio de venta
                                </label>

                                <input type="number"
                                       name="sale_price"
                                       id="sale_price"
                                       value="{{ old('sale_price', $product->sale_price) }}"
                                       step="0.01"
                                       min="0"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       required>

                                @error('sale_price')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="stock" class="mb-2 block text-sm font-black text-slate-700">
                                    Existencias actuales
                                </label>

                                <input type="number"
                                       name="stock"
                                       id="stock"
                                       value="{{ old('stock', $product->stock) }}"
                                       min="0"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       required>

                                @error('stock')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="minimum_stock" class="mb-2 block text-sm font-black text-slate-700">
                                    Mínimo recomendado
                                </label>

                                <input type="number"
                                       name="minimum_stock"
                                       id="minimum_stock"
                                       value="{{ old('minimum_stock', $product->minimum_stock) }}"
                                       min="0"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       required>

                                @error('minimum_stock')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="image" class="mb-2 block text-sm font-black text-slate-700">
                                    Imagen del producto
                                </label>

                                @if ($product->image)
                                    <div class="mb-4 rounded-2xl border border-[#D9E1EA] bg-[#F8FBFF] p-4">
                                        <p class="mb-3 text-sm font-bold text-slate-500">
                                            Imagen actual:
                                        </p>

                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="h-28 w-28 rounded-2xl border border-[#D9E1EA] object-cover">
                                    </div>
                                @endif

                                <div class="rounded-2xl border border-dashed border-[#C9D8EA] bg-[#F8FBFF] p-4">
                                    <input type="file"
                                           name="image"
                                           id="image"
                                           accept="image/*"
                                           class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-sm text-slate-700 shadow-sm file:mr-4 file:rounded-xl file:border-0 file:bg-[#005BAC] file:px-4 file:py-2 file:text-sm file:font-black file:text-white hover:file:bg-[#003B73] focus:outline-none focus:ring-2 focus:ring-[#005BAC]">
                                </div>

                                <p class="mt-2 text-xs font-medium text-slate-500">
                                    Si subes una nueva imagen, reemplazará la imagen actual.
                                </p>

                                @error('image')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="description" class="mb-2 block text-sm font-black text-slate-700">
                                    Descripción
                                </label>

                                <textarea name="description"
                                          id="description"
                                          rows="4"
                                          class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                          placeholder="Descripción opcional del producto">{{ old('description', $product->description) }}</textarea>

                                @error('description')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="inline-flex items-center rounded-2xl border border-[#D9E1EA] bg-[#F8FBFF] px-4 py-3">
                                    <input type="checkbox"
                                           name="active"
                                           value="1"
                                           class="rounded border-slate-300 text-[#005BAC] shadow-sm focus:ring-[#005BAC]"
                                           {{ old('active', $product->active) ? 'checked' : '' }}>

                                    <span class="ml-2 text-sm font-bold text-slate-700">
                                        Producto activo
                                    </span>
                                </label>

                                @error('active')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                        </div>

                        <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                            <a href="{{ route('admin.products.index') }}"
                               class="inline-flex items-center justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-black uppercase tracking-wide text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#005BAC] px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-[#005BAC]/20 transition hover:bg-[#003B73] focus:outline-none focus:ring-2 focus:ring-[#005BAC] focus:ring-offset-2">
                                Guardar cambios

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.051l-7.5 9.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.904 3.904 6.969-8.827a.75.75 0 0 1 1.051-.143Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>