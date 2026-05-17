<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Inventario
            </h2>
            <p class="text-sm text-slate-500">
                Consulta las existencias actuales, productos sin existencias y productos con pocas existencias.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F3F7FC] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Resumen --}}
            <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('admin.inventory.index') }}"
                   class="rounded-[1.5rem] border border-[#C9D8EA] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Total de productos
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-950">
                                {{ $totalProducts }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.inventory.index', ['status' => 'active']) }}"
                   class="rounded-[1.5rem] border border-green-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Productos activos
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-950">
                                {{ $activeProducts }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-green-50 text-green-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
                            </svg>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.inventory.index', ['status' => 'low_stock']) }}"
                   class="rounded-[1.5rem] border border-yellow-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Pocas existencias
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-950">
                                {{ $lowStockProducts }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-yellow-50 text-yellow-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                            </svg>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.inventory.index', ['status' => 'out_of_stock']) }}"
                   class="rounded-[1.5rem] border border-red-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Sin existencias
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-950">
                                {{ $outOfStockProducts }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-red-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Filtros --}}
            <section class="mb-6 overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="px-6 py-5 lg:px-8">
                    <h3 class="text-2xl font-black text-slate-950">
                        Filtros de inventario
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Selecciona una opción para revisar productos por estado.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <a href="{{ route('admin.inventory.index') }}"
                           class="inline-flex items-center justify-center rounded-2xl px-4 py-2.5 text-xs font-black uppercase tracking-wide transition
                                  {{ $status === null ? 'bg-[#005BAC] text-white shadow-lg shadow-[#005BAC]/20' : 'bg-[#F3F7FC] text-slate-700 hover:bg-[#EAF3FF] hover:text-[#005BAC]' }}">
                            Todos
                        </a>

                        <a href="{{ route('admin.inventory.index', ['status' => 'active']) }}"
                           class="inline-flex items-center justify-center rounded-2xl px-4 py-2.5 text-xs font-black uppercase tracking-wide transition
                                  {{ $status === 'active' ? 'bg-green-600 text-white shadow-lg shadow-green-600/20' : 'bg-[#F3F7FC] text-slate-700 hover:bg-green-50 hover:text-green-700' }}">
                            Activos
                        </a>

                        <a href="{{ route('admin.inventory.index', ['status' => 'inactive']) }}"
                           class="inline-flex items-center justify-center rounded-2xl px-4 py-2.5 text-xs font-black uppercase tracking-wide transition
                                  {{ $status === 'inactive' ? 'bg-red-600 text-white shadow-lg shadow-red-600/20' : 'bg-[#F3F7FC] text-slate-700 hover:bg-red-50 hover:text-red-700' }}">
                            Inactivos
                        </a>

                        <a href="{{ route('admin.inventory.index', ['status' => 'low_stock']) }}"
                           class="inline-flex items-center justify-center rounded-2xl px-4 py-2.5 text-xs font-black uppercase tracking-wide transition
                                  {{ $status === 'low_stock' ? 'bg-yellow-500 text-white shadow-lg shadow-yellow-500/20' : 'bg-[#F3F7FC] text-slate-700 hover:bg-yellow-50 hover:text-yellow-700' }}">
                            Pocas existencias
                        </a>

                        <a href="{{ route('admin.inventory.index', ['status' => 'out_of_stock']) }}"
                           class="inline-flex items-center justify-center rounded-2xl px-4 py-2.5 text-xs font-black uppercase tracking-wide transition
                                  {{ $status === 'out_of_stock' ? 'bg-red-600 text-white shadow-lg shadow-red-600/20' : 'bg-[#F3F7FC] text-slate-700 hover:bg-red-50 hover:text-red-700' }}">
                            Sin existencias
                        </a>
                    </div>
                </div>
            </section>

            {{-- Tabla --}}
            <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                        <div>
                            <h3 class="text-2xl font-black text-slate-950">
                                Productos en inventario
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                Revisa las existencias actuales y el mínimo recomendado de cada producto.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 xl:flex xl:flex-row">
                            <a href="{{ route('admin.inventory-movements.index') }}"
                               class="inline-flex items-center justify-center rounded-2xl border border-slate-300 bg-white px-4 py-3 text-xs font-black uppercase tracking-wide text-slate-700 shadow-sm transition hover:bg-slate-50">
                                Historial de movimientos
                            </a>

                            <a href="{{ route('admin.inventory-movements.create') }}"
                               class="inline-flex items-center justify-center rounded-2xl bg-green-600 px-4 py-3 text-xs font-black uppercase tracking-wide text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700">
                                Nuevo movimiento
                            </a>

                            <a href="{{ route('admin.products.create') }}"
                               class="inline-flex items-center justify-center rounded-2xl bg-[#005BAC] px-4 py-3 text-xs font-black uppercase tracking-wide text-white shadow-lg shadow-[#005BAC]/20 transition hover:bg-[#003B73]">
                                Nuevo producto
                            </a>
                        </div>
                    </div>
                </div>

                <div class="p-6 lg:p-8">
                    @if ($products->count() > 0)
                        {{-- Tabla escritorio --}}
                        <div class="hidden overflow-hidden rounded-2xl border border-[#D9E1EA] xl:block">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-[#D9E1EA]">
                                    <thead class="bg-[#F8FBFF]">
                                        <tr>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Producto
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Categoría
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                ID
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Existencias actuales
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Mínimo recomendado
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Estado de existencias
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Estado producto
                                            </th>
                                            <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-wide text-slate-500">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8EEF6] bg-white">
                                        @forelse ($products as $product)
                                            <tr class="transition hover:bg-[#F8FBFF]">
                                                <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                    {{ $product->name }}
                                                </td>

                                                <td class="px-5 py-4 text-sm text-slate-600">
                                                    {{ $product->category?->name ?? 'Sin categoría' }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                    {{ $product->sku }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                    {{ $product->stock }}
                                                </td>

                                                <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                    {{ $product->minimum_stock }}
                                                </td>

                                                <td class="px-5 py-4 text-sm">
                                                    @if ($product->isOutOfStock())
                                                        <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 ring-1 ring-red-200">
                                                            Sin existencias
                                                        </span>
                                                    @elseif ($product->hasLowStock())
                                                        <span class="inline-flex rounded-full bg-yellow-50 px-3 py-1 text-xs font-black text-yellow-700 ring-1 ring-yellow-200">
                                                            Pocas existencias
                                                        </span>
                                                    @else
                                                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-black text-green-700 ring-1 ring-green-200">
                                                            Disponible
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
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="px-4 py-8 text-center text-slate-500">
                                                    Todavía no hay productos registrados en el inventario.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tarjetas móvil/tablet --}}
                        <div class="grid grid-cols-1 gap-4 xl:hidden">
                            @foreach ($products as $product)
                                <article class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 shadow-sm">
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                        <div>
                                            <h4 class="text-lg font-black text-slate-950">
                                                {{ $product->name }}
                                            </h4>

                                            <p class="mt-1 text-sm font-semibold text-slate-600">
                                                {{ $product->category?->name ?? 'Sin categoría' }}
                                            </p>

                                            <p class="mt-1 text-xs font-bold text-slate-500">
                                                ID: {{ $product->sku }}
                                            </p>
                                        </div>

                                        <div class="flex flex-wrap gap-2">
                                            @if ($product->isOutOfStock())
                                                <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 ring-1 ring-red-200">
                                                    Sin existencias
                                                </span>
                                            @elseif ($product->hasLowStock())
                                                <span class="inline-flex rounded-full bg-yellow-50 px-3 py-1 text-xs font-black text-yellow-700 ring-1 ring-yellow-200">
                                                    Pocas existencias
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-black text-green-700 ring-1 ring-green-200">
                                                    Disponible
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
                                    </div>

                                    <div class="mt-4 grid grid-cols-2 gap-3">
                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Existencias actuales
                                            </p>
                                            <p class="mt-1 text-lg font-black text-slate-900">
                                                {{ $product->stock }}
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA]">
                                            <p class="text-xs font-bold text-slate-500">
                                                Mínimo recomendado
                                            </p>
                                            <p class="mt-1 text-lg font-black text-slate-900">
                                                {{ $product->minimum_stock }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-5 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                        <a href="{{ route('admin.products.show', $product) }}"
                                           class="inline-flex items-center justify-center rounded-2xl border border-[#C9D8EA] bg-white px-4 py-3 text-sm font-black text-[#005BAC] transition hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                                            Ver
                                        </a>

                                        <a href="{{ route('admin.products.edit', $product) }}"
                                           class="inline-flex items-center justify-center rounded-2xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm font-black text-yellow-700 transition hover:bg-yellow-100">
                                            Editar
                                        </a>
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
                                Todavía no hay productos registrados en el inventario.
                            </h4>

                            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-600">
                                Cuando registres productos, aparecerán aquí con sus existencias actuales y mínimo recomendado.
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