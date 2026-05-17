<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Productos
            </h2>
            <p class="text-sm text-slate-500">
                Administra las piezas, refacciones y accesorios del inventario.
            </p>
        </div>
    </x-slot>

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

            <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-2xl font-black text-slate-950">
                                Lista de productos
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                Aquí aparecerán los productos registrados en el sistema.
                            </p>
                        </div>

                        <a href="{{ route('admin.products.create') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#005BAC] px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-[#005BAC]/20 transition hover:bg-[#003B73] focus:outline-none focus:ring-2 focus:ring-[#005BAC] focus:ring-offset-2">
                            Nuevo producto
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a.75.75 0 0 1 .75.75v5.5h5.5a.75.75 0 0 1 0 1.5h-5.5v5.5a.75.75 0 0 1-1.5 0v-5.5h-5.5a.75.75 0 0 1 0-1.5h5.5v-5.5A.75.75 0 0 1 10 3Z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="p-6 lg:p-8">
                    @if ($products->count() > 0)
                        <div class="hidden overflow-hidden rounded-2xl border border-[#D9E1EA] lg:block">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-[#D9E1EA]">
                                    <thead class="bg-[#F8FBFF]">
                                        <tr>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Producto
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                ID
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Categoría
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Precio venta
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Existencias
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Estado
                                            </th>
                                            <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-wide text-slate-500">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8EEF6] bg-white">
                                        @forelse ($products as $product)
                                            <tr class="transition hover:bg-[#F8FBFF]">
                                                <td class="px-5 py-4">
                                                    <div class="flex items-center gap-4">
                                                        @if ($product->image)
                                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                                 alt="{{ $product->name }}"
                                                                 class="h-14 w-14 rounded-2xl border border-[#D9E1EA] object-cover">
                                                        @else
                                                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-[#D9E1EA] bg-[#EAF3FF] text-[#005BAC]">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                                </svg>
                                                            </div>
                                                        @endif

                                                        <div>
                                                            <p class="font-black text-slate-950">
                                                                {{ $product->name }}
                                                            </p>
                                                            <p class="mt-1 text-xs font-semibold text-slate-500">
                                                                {{ $product->brand ?? 'Sin marca' }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="px-5 py-4 text-sm font-bold text-slate-700">
                                                    {{ $product->sku }}
                                                </td>

                                                <td class="px-5 py-4 text-sm text-slate-600">
                                                    {{ $product->category?->name ?? 'Sin categoría' }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                    ${{ number_format($product->sale_price, 2) }}
                                                </td>

                                                <td class="px-5 py-4 text-sm">
                                                    @if ($product->isOutOfStock())
                                                        <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 ring-1 ring-red-200">
                                                            Sin existencias
                                                        </span>
                                                    @elseif ($product->hasLowStock())
                                                        <span class="inline-flex rounded-full bg-yellow-50 px-3 py-1 text-xs font-black text-yellow-700 ring-1 ring-yellow-200">
                                                            Pocas existencias: {{ $product->stock }}
                                                        </span>
                                                    @else
                                                        <span class="inline-flex rounded-full bg-[#EAF3FF] px-3 py-1 text-xs font-black text-[#005BAC] ring-1 ring-[#C9D8EA]">
                                                            {{ $product->stock }}
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="px-5 py-4 text-sm">
                                                    @if ($product->active)
                                                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-black text-green-700 ring-1 ring-green-200">
                                                            Activo
                                                        </span>
                                                    @else
                                                        <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 ring-1 ring-red-200">
                                                            Inactivo
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="px-5 py-4 text-right text-sm">
                                                    <div class="flex items-center justify-end gap-2">
                                                        <a href="{{ route('admin.products.show', $product) }}"
                                                           class="inline-flex items-center justify-center rounded-xl border border-[#C9D8EA] bg-white px-3 py-2 text-xs font-black text-[#005BAC] transition hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                                                            Ver
                                                        </a>

                                                        <a href="{{ route('admin.products.edit', $product) }}"
                                                           class="inline-flex items-center justify-center rounded-xl border border-yellow-200 bg-yellow-50 px-3 py-2 text-xs font-black text-yellow-700 transition hover:bg-yellow-100">
                                                            Editar
                                                        </a>

                                                        <form action="{{ route('admin.products.destroy', $product) }}"
                                                              method="POST"
                                                              class="delete-form"
                                                              data-title="Eliminar producto"
                                                              data-message="¿Seguro que deseas eliminar este producto? Esta acción no se puede deshacer."
                                                              data-confirm-text="Sí, eliminar"
                                                              data-cancel-text="Cancelar">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="inline-flex items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-black text-red-700 transition hover:bg-red-100">
                                                                Eliminar
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                                                    Todavía no hay productos registrados.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 lg:hidden">
                            @foreach ($products as $product)
                                <article class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 shadow-sm">
                                    <div class="flex items-start gap-4">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                 alt="{{ $product->name }}"
                                                 class="h-16 w-16 rounded-2xl border border-[#D9E1EA] object-cover">
                                        @else
                                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-[#D9E1EA] bg-[#EAF3FF] text-[#005BAC]">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                </svg>
                                            </div>
                                        @endif

                                        <div class="min-w-0 flex-1">
                                            <h4 class="truncate text-lg font-black text-slate-950">
                                                {{ $product->name }}
                                            </h4>
                                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                                {{ $product->brand ?? 'Sin marca' }}
                                            </p>
                                            <p class="mt-1 text-xs font-bold text-slate-500">
                                                ID: {{ $product->sku }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-4 grid grid-cols-2 gap-3">
                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Categoría
                                            </p>
                                            <p class="mt-1 text-sm font-black text-slate-900">
                                                {{ $product->category?->name ?? 'Sin categoría' }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Precio venta
                                            </p>
                                            <p class="mt-1 text-sm font-black text-slate-900">
                                                ${{ number_format($product->sale_price, 2) }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-4 flex flex-wrap gap-2">
                                        @if ($product->isOutOfStock())
                                            <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 ring-1 ring-red-200">
                                                Sin existencias
                                            </span>
                                        @elseif ($product->hasLowStock())
                                            <span class="inline-flex rounded-full bg-yellow-50 px-3 py-1 text-xs font-black text-yellow-700 ring-1 ring-yellow-200">
                                                Pocas existencias: {{ $product->stock }}
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-[#EAF3FF] px-3 py-1 text-xs font-black text-[#005BAC] ring-1 ring-[#C9D8EA]">
                                                Existencias: {{ $product->stock }}
                                            </span>
                                        @endif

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

                                    <div class="mt-5 grid grid-cols-1 gap-2 sm:grid-cols-3">
                                        <a href="{{ route('admin.products.show', $product) }}"
                                           class="inline-flex items-center justify-center rounded-2xl border border-[#C9D8EA] bg-white px-4 py-3 text-sm font-black text-[#005BAC] transition hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                                            Ver
                                        </a>

                                        <a href="{{ route('admin.products.edit', $product) }}"
                                           class="inline-flex items-center justify-center rounded-2xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm font-black text-yellow-700 transition hover:bg-yellow-100">
                                            Editar
                                        </a>

                                        <form action="{{ route('admin.products.destroy', $product) }}"
                                              method="POST"
                                              class="delete-form"
                                              data-title="Eliminar producto"
                                              data-message="¿Seguro que deseas eliminar este producto? Esta acción no se puede deshacer."
                                              data-confirm-text="Sí, eliminar"
                                              data-cancel-text="Cancelar">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="inline-flex w-full items-center justify-center rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-black text-red-700 transition hover:bg-red-100">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-[2rem] border border-dashed border-[#C9D8EA] bg-[#F8FBFF] px-6 py-14 text-center">
                            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-[1.5rem] bg-[#EAF3FF] text-[#005BAC]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>

                            <h4 class="mt-5 text-2xl font-black text-slate-950">
                                Todavía no hay productos registrados.
                            </h4>

                            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-600">
                                Aquí aparecerán los productos registrados en el sistema.
                            </p>
                        </div>
                    @endif

                    <div class="mt-6">
                        {{ $products->links() }}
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