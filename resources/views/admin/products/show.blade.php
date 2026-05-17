<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Detalle del producto
            </h2>
            <p class="text-sm text-slate-500">
                Información completa del producto seleccionado.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F3F7FC] py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#005BAC]">
                                    Nombre
                                </p>

                                <h1 class="mt-2 text-3xl font-black text-slate-950">
                                    {{ $product->name }}
                                </h1>
                            </div>
                        </div>

                        <div>
                            @if ($product->active)
                                <span class="inline-flex rounded-full bg-green-50 px-4 py-2 text-xs font-black text-green-700 ring-1 ring-green-200">
                                    Activo
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-red-50 px-4 py-2 text-xs font-black text-red-700 ring-1 ring-red-200">
                                    Inactivo
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="p-6 lg:p-8">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                        {{-- Imagen --}}
                        <div class="lg:col-span-1">
                            @if ($product->image)
                                <div class="overflow-hidden rounded-[1.5rem] border border-[#D9E1EA] bg-[#F8FBFF] p-3">
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="h-72 w-full rounded-2xl object-cover">
                                </div>
                            @else
                                <div class="flex h-72 w-full items-center justify-center rounded-[1.5rem] border border-dashed border-[#C9D8EA] bg-[#F8FBFF] text-[#005BAC]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        {{-- Información --}}
                        <div class="lg:col-span-2">
                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                                <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                        ID
                                    </p>
                                    <p class="mt-2 break-words text-sm font-black text-slate-950">
                                        {{ $product->sku }}
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                        Código de barras
                                    </p>
                                    <p class="mt-2 break-words text-sm font-black text-slate-950">
                                        {{ $product->barcode ?? 'Sin código de barras' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                        Categoría
                                    </p>
                                    <p class="mt-2 text-sm font-black text-slate-950">
                                        {{ $product->category?->name ?? 'Sin categoría' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                        Marca
                                    </p>
                                    <p class="mt-2 text-sm font-black text-slate-950">
                                        {{ $product->brand ?? 'Sin marca' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                        Modelo compatible
                                    </p>
                                    <p class="mt-2 text-sm font-black text-slate-950">
                                        {{ $product->compatible_model ?? 'No especificado' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                        Estado
                                    </p>

                                    <div class="mt-2">
                                        @if ($product->active)
                                            <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-black text-green-700 ring-1 ring-green-200">
                                                Activo
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 ring-1 ring-red-200">
                                                Inactivo
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                        Precio de compra
                                    </p>
                                    <p class="mt-2 text-lg font-black text-slate-950">
                                        ${{ number_format($product->purchase_price, 2) }}
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                        Precio de venta
                                    </p>
                                    <p class="mt-2 text-lg font-black text-slate-950">
                                        ${{ number_format($product->sale_price, 2) }}
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                        Existencias actuales
                                    </p>
                                    <p class="mt-2 text-lg font-black text-slate-950">
                                        {{ $product->stock }}
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                        Mínimo recomendado
                                    </p>
                                    <p class="mt-2 text-lg font-black text-slate-950">
                                        {{ $product->minimum_stock }}
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 md:col-span-2">
                                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                        Descripción
                                    </p>
                                    <p class="mt-2 text-sm leading-7 text-slate-900">
                                        {{ $product->description ?? 'Sin descripción' }}
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                        Fecha de creación
                                    </p>
                                    <p class="mt-2 text-sm font-black text-slate-950">
                                        {{ $product->created_at?->format('d/m/Y H:i') }}
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5">
                                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                                        Última actualización
                                    </p>
                                    <p class="mt-2 text-sm font-black text-slate-950">
                                        {{ $product->updated_at?->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ route('admin.products.index') }}"
                           class="inline-flex items-center justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-black uppercase tracking-wide text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                            Volver
                        </a>

                        <a href="{{ route('admin.products.edit', $product) }}"
                           class="inline-flex items-center justify-center gap-2 rounded-2xl bg-yellow-500 px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-yellow-500/20 transition hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">
                            Editar

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="m13.586 3.586 2.828 2.828-8.486 8.486H5.1v-2.828l8.486-8.486Z" />
                                <path d="M4 17a1 1 0 0 1 1-1h10a1 1 0 1 1 0 2H5a1 1 0 0 1-1-1Z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>