<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Nueva venta
            </h2>
            <p class="text-sm text-slate-500">
                Registra una venta, calcula el total y descuenta existencias automáticamente.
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

            {{-- Encabezado visual --}}
            <section class="mb-6 overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="relative overflow-hidden bg-gradient-to-br from-[#005BAC] to-[#003B73] px-6 py-6 text-white lg:px-8">
                    <div class="absolute inset-0 opacity-20"
                         style="background-image: linear-gradient(rgba(255,255,255,0.18) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.18) 1px, transparent 1px); background-size: 38px 38px;">
                    </div>

                    <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/25">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13 5.4 5M7 13l-2 7h14" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.22em] text-blue-100">
                                    Punto de venta
                                </p>

                                <h1 class="mt-2 text-3xl font-black">
                                    Registrar nueva venta
                                </h1>

                                <p class="mt-3 max-w-2xl text-sm leading-7 text-blue-100">
                                    Busca productos, agrega cantidades y registra el pago recibido para calcular el cambio.
                                </p>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-white/15 px-5 py-4 ring-1 ring-white/20">
                            <p class="text-sm font-semibold text-blue-100">
                                Caja abierta por
                            </p>
                            <p class="mt-1 text-lg font-black text-white">
                                {{ $openCashRegister->openedBy?->name ?? 'Usuario no disponible' }}
                            </p>
                            <p class="mt-2 text-sm font-semibold text-blue-100">
                                Monto esperado actual:
                                <span class="font-black text-white">
                                    ${{ number_format($openCashRegister->expected_amount, 2) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <form action="{{ route('admin.sales.store') }}" method="POST" id="saleForm">
                @csrf

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                    {{-- Productos --}}
                    <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5 lg:col-span-2">
                        <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                            <h3 class="text-2xl font-black text-slate-950">
                                Productos disponibles
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                Busca un producto, agrégalo con el botón o escribe la cantidad manualmente.
                            </p>
                        </div>

                        <div class="p-6 lg:p-8">
                            @error('products')
                                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-800">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="mb-5">
                                <label for="productSearch" class="mb-2 block text-sm font-black text-slate-700">
                                    Buscar producto
                                </label>

                                <input type="text"
                                       id="productSearch"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       placeholder="Buscar por nombre, ID, marca, modelo o categoría...">

                                <p class="mt-2 text-xs font-medium text-slate-500">
                                    Ejemplo: filtro, aceite, FIL-ACE, amortiguadores, Bosch, Tsuru.
                                </p>
                            </div>

                            @if ($products->count() > 0)
                                <div class="overflow-hidden rounded-2xl border border-[#D9E1EA]">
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
                                                        Existencias
                                                    </th>
                                                    <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                        Precio
                                                    </th>
                                                    <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                        Cantidad
                                                    </th>
                                                    <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-wide text-slate-500">
                                                        Acción
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody class="divide-y divide-[#E8EEF6] bg-white" id="productsTableBody">
                                                @forelse ($products as $product)
                                                    <tr class="product-row transition hover:bg-[#F8FBFF]"
                                                        data-search="{{ strtolower($product->name . ' ' . $product->sku . ' ' . ($product->brand ?? '') . ' ' . ($product->compatible_model ?? '') . ' ' . ($product->category?->name ?? '')) }}"
                                                        data-product-name="{{ $product->name }}"
                                                        data-product-id="{{ $product->sku }}"
                                                        data-product-price="{{ $product->sale_price }}">
                                                        <td class="px-5 py-4">
                                                            <p class="text-sm font-black text-slate-950">
                                                                {{ $product->name }}
                                                            </p>

                                                            <p class="mt-1 text-xs font-semibold text-slate-500">
                                                                {{ $product->category?->name ?? 'Sin categoría' }}

                                                                @if (! empty($product->brand))
                                                                    · {{ $product->brand }}
                                                                @endif

                                                                @if (! empty($product->compatible_model))
                                                                    · {{ $product->compatible_model }}
                                                                @endif
                                                            </p>

                                                            <input type="hidden"
                                                                   name="products[{{ $loop->index }}][id]"
                                                                   value="{{ $product->id }}">
                                                        </td>

                                                        <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                            {{ $product->sku }}
                                                        </td>

                                                        <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                            {{ $product->stock }}
                                                        </td>

                                                        <td class="px-5 py-4 text-sm font-black text-slate-950">
                                                            ${{ number_format($product->sale_price, 2) }}
                                                        </td>

                                                        <td class="px-5 py-4 text-sm">
                                                            <div class="flex items-center gap-2">
                                                                <button type="button"
                                                                        class="decrease-quantity inline-flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-lg font-black text-slate-700 transition hover:bg-slate-200">
                                                                    -
                                                                </button>

                                                                <input type="number"
                                                                       name="products[{{ $loop->index }}][quantity]"
                                                                       value="{{ old('products.' . $loop->index . '.quantity', 0) }}"
                                                                       min="0"
                                                                       max="{{ $product->stock }}"
                                                                       data-price="{{ $product->sale_price }}"
                                                                       data-stock="{{ $product->stock }}"
                                                                       class="sale-quantity block w-20 rounded-xl border-slate-300 text-center text-sm shadow-sm focus:border-[#005BAC] focus:ring-[#005BAC]">

                                                                <button type="button"
                                                                        class="increase-quantity inline-flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-lg font-black text-slate-700 transition hover:bg-slate-200">
                                                                    +
                                                                </button>
                                                            </div>
                                                        </td>

                                                        <td class="px-5 py-4 text-right text-sm">
                                                            <button type="button"
                                                                    class="add-product inline-flex items-center justify-center rounded-xl bg-green-600 px-4 py-2 text-xs font-black uppercase tracking-wide text-white shadow-sm transition hover:bg-green-700">
                                                                Agregar
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                                            No hay productos activos con existencias disponibles.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div id="noResultsMessage" class="mt-5 hidden rounded-2xl border border-yellow-200 bg-yellow-50 px-5 py-4 text-sm font-bold text-yellow-800">
                                    No se encontraron productos con esa búsqueda.
                                </div>
                            @else
                                <div class="rounded-[2rem] border border-dashed border-[#C9D8EA] bg-[#F8FBFF] px-6 py-14 text-center">
                                    <h4 class="text-2xl font-black text-slate-950">
                                        No hay productos activos con existencias disponibles.
                                    </h4>

                                    <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-600">
                                        Para registrar una venta primero necesitas productos activos con existencias.
                                    </p>

                                    <div class="mt-6">
                                        <a href="{{ route('admin.products.create') }}"
                                           class="inline-flex items-center justify-center rounded-2xl bg-[#005BAC] px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-[#005BAC]/20 transition hover:bg-[#003B73]">
                                            Crear producto
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </section>

                    {{-- Resumen --}}
                    <aside class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                        <div class="border-b border-[#D9E1EA] px-6 py-5">
                            <h3 class="text-2xl font-black text-slate-950">
                                Resumen de venta
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                Revisa el total, pago recibido y cambio a entregar.
                            </p>
                        </div>

                        <div class="p-6">
                            <div class="mb-6 rounded-3xl bg-[#F8FBFF] p-5 ring-1 ring-[#D9E1EA]">
                                <p class="text-sm font-bold text-slate-500">
                                    Total a pagar
                                </p>
                                <p class="mt-2 text-4xl font-black text-slate-950" id="totalText">
                                    $0.00
                                </p>
                            </div>

                            <div class="mb-5">
                                <label for="paid_amount" class="mb-2 block text-sm font-black text-slate-700">
                                    Pago recibido
                                </label>

                                <input type="number"
                                       name="paid_amount"
                                       id="paid_amount"
                                       value="{{ old('paid_amount', 0) }}"
                                       step="0.01"
                                       min="0"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       required>

                                @error('paid_amount')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="mb-5">
                                <p class="text-sm font-bold text-slate-500">
                                    Cambio a entregar
                                </p>
                                <p class="mt-1 text-3xl font-black text-green-700" id="changeText">
                                    $0.00
                                </p>
                            </div>

                            <div class="mb-5">
                                <p class="mb-2 text-sm font-black text-slate-700">
                                    Productos seleccionados
                                </p>

                                <div id="selectedProductsList" class="rounded-2xl border border-[#D9E1EA] bg-[#F8FBFF] p-4 text-sm text-slate-600">
                                    No hay productos seleccionados.
                                </div>
                            </div>

                            <div class="mb-6">
                                <label for="notes" class="mb-2 block text-sm font-black text-slate-700">
                                    Notas
                                </label>

                                <textarea name="notes"
                                          id="notes"
                                          rows="4"
                                          class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                          placeholder="Notas opcionales de la venta">{{ old('notes') }}</textarea>

                                @error('notes')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 gap-3">
                                <button type="submit"
                                        class="inline-flex w-full items-center justify-center rounded-2xl bg-green-600 px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                                    Finalizar venta
                                </button>

                                <a href="{{ route('admin.sales.index') }}"
                                   class="inline-flex w-full items-center justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-black uppercase tracking-wide text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                                    Cancelar
                                </a>
                            </div>
                        </div>
                    </aside>
                </div>
            </form>

            <div class="mt-6">
                <a href="{{ route('admin.sales.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-black text-[#005BAC] transition hover:text-[#003B73]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
                    </svg>
                    Volver a ventas
                </a>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const saleForm = document.getElementById('saleForm');
            const quantityInputs = document.querySelectorAll('.sale-quantity');
            const paidInput = document.getElementById('paid_amount');
            const totalText = document.getElementById('totalText');
            const changeText = document.getElementById('changeText');
            const productSearch = document.getElementById('productSearch');
            const productRows = document.querySelectorAll('.product-row');
            const noResultsMessage = document.getElementById('noResultsMessage');
            const selectedProductsList = document.getElementById('selectedProductsList');

            function money(value) {
                return '$' + Number(value || 0).toFixed(2);
            }

            function normalizeText(value) {
                return String(value || '')
                    .toLowerCase()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '');
            }

            function calculateTotals() {
                let total = 0;
                let selectedHtml = '';
                let selectedCount = 0;

                quantityInputs.forEach(function (input) {
                    const price = Number(input.dataset.price || 0);
                    const maxStock = Number(input.dataset.stock || 0);
                    let quantity = Number(input.value || 0);

                    if (quantity > maxStock) {
                        quantity = maxStock;
                    }

                    if (quantity < 0) {
                        quantity = 0;
                    }

                    input.value = quantity;

                    const subtotal = price * quantity;
                    total += subtotal;

                    if (quantity > 0) {
                        const row = input.closest('.product-row');
                        const productName = row.dataset.productName || 'Producto';
                        const productId = row.dataset.productId || '';
                        selectedCount++;

                        selectedHtml += `
                            <div class="mb-3 rounded-2xl bg-white p-3 ring-1 ring-[#D9E1EA] last:mb-0">
                                <p class="font-black text-slate-950">${productName}</p>
                                <p class="mt-1 text-xs font-bold text-slate-500">ID: ${productId}</p>
                                <p class="mt-1 text-sm text-slate-600">${quantity} x ${money(price)}</p>
                                <p class="mt-1 text-sm font-black text-[#005BAC]">Subtotal: ${money(subtotal)}</p>
                            </div>
                        `;
                    }
                });

                const paid = Number(paidInput.value || 0);
                const change = paid - total;

                totalText.textContent = money(total);
                changeText.textContent = money(change > 0 ? change : 0);

                selectedProductsList.innerHTML = selectedCount > 0
                    ? selectedHtml
                    : 'No hay productos seleccionados.';

                return {
                    total: total,
                    selectedCount: selectedCount,
                    paid: paid
                };
            }

            function filterProducts() {
                const searchValue = normalizeText(productSearch.value);
                let visibleCount = 0;

                productRows.forEach(function (row) {
                    const rowText = normalizeText(row.dataset.search);
                    const matches = rowText.includes(searchValue);

                    row.classList.toggle('hidden', !matches);

                    if (matches) {
                        visibleCount++;
                    }
                });

                noResultsMessage.classList.toggle('hidden', visibleCount > 0);
            }

            quantityInputs.forEach(function (input) {
                input.addEventListener('input', calculateTotals);
            });

            document.querySelectorAll('.increase-quantity').forEach(function (button) {
                button.addEventListener('click', function () {
                    const row = button.closest('.product-row');
                    const input = row.querySelector('.sale-quantity');
                    const maxStock = Number(input.dataset.stock || 0);
                    const currentQuantity = Number(input.value || 0);

                    if (currentQuantity < maxStock) {
                        input.value = currentQuantity + 1;
                    }

                    calculateTotals();
                });
            });

            document.querySelectorAll('.decrease-quantity').forEach(function (button) {
                button.addEventListener('click', function () {
                    const row = button.closest('.product-row');
                    const input = row.querySelector('.sale-quantity');
                    const currentQuantity = Number(input.value || 0);

                    if (currentQuantity > 0) {
                        input.value = currentQuantity - 1;
                    }

                    calculateTotals();
                });
            });

            document.querySelectorAll('.add-product').forEach(function (button) {
                button.addEventListener('click', function () {
                    const row = button.closest('.product-row');
                    const input = row.querySelector('.sale-quantity');
                    const maxStock = Number(input.dataset.stock || 0);
                    const currentQuantity = Number(input.value || 0);

                    if (currentQuantity === 0 && maxStock > 0) {
                        input.value = 1;
                    } else if (currentQuantity < maxStock) {
                        input.value = currentQuantity + 1;
                    }

                    calculateTotals();
                });
            });

            paidInput.addEventListener('input', calculateTotals);

            if (productSearch) {
                productSearch.addEventListener('input', filterProducts);
            }

            saleForm.addEventListener('submit', function (event) {
                const result = calculateTotals();

                if (result.selectedCount <= 0) {
                    event.preventDefault();
                    alert('Debes seleccionar al menos un producto con cantidad mayor a 0.');
                    return;
                }

                if (result.paid < result.total) {
                    event.preventDefault();
                    alert('El pago recibido no puede ser menor al total de la venta.');
                    return;
                }

                quantityInputs.forEach(function (input) {
                    const quantity = Number(input.value || 0);

                    if (quantity <= 0) {
                        const row = input.closest('.product-row');

                        row.querySelectorAll('input').forEach(function (field) {
                            field.disabled = true;
                        });
                    }
                });
            });

            calculateTotals();
        });
    </script>
</x-app-layout>