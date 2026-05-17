<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Nueva venta
            </h2>
            <p class="text-sm text-slate-500">
                Registra una venta desde el panel del empleado.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F3F7FC] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-6 overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/10">
                <div class="bg-[#004F97] px-6 py-7 sm:px-8"
                     style="background-image: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px); background-size: 38px 38px;">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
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
                                    Caja abierta
                                </p>

                                <h3 class="mt-2 text-2xl font-black text-white">
                                    Nueva venta
                                </h3>

                                <p class="mt-3 text-sm font-medium text-blue-50">
                                    Caja abierta por:
                                    <span class="font-black">
                                        {{ $openCashRegister->openedBy?->name ?? 'Usuario no disponible' }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-white/20 bg-white/10 px-5 py-4 text-white">
                            <p class="text-xs font-black uppercase tracking-widest text-blue-100">
                                Monto esperado actual
                            </p>
                            <p class="mt-1 text-2xl font-black">
                                ${{ number_format($openCashRegister->expected_amount, 2) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('employee.sales.store') }}" method="POST" id="saleForm">
                @csrf

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                    {{-- Productos --}}
                    <div class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5 lg:col-span-2">
                        <div class="p-6 sm:p-8">

                            <div class="mb-6">
                                <div class="mb-3 inline-flex items-center rounded-full border border-[#C9D8EA] bg-[#EAF3FF] px-4 py-1.5 text-xs font-black uppercase tracking-wide text-[#005BAC]">
                                    Productos
                                </div>

                                <h3 class="text-lg font-black text-slate-900">
                                    Productos disponibles
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Busca un producto, agrégalo con el botón o escribe la cantidad manualmente.
                                </p>
                            </div>

                            @error('products')
                                <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-800">
                                    {{ $message }}
                                </div>
                            @enderror

                            {{-- Buscador --}}
                            <div class="mb-5">
                                <label for="productSearch" class="mb-1 block text-sm font-black text-slate-700">
                                    Buscar producto
                                </label>

                                <input type="text"
                                       id="productSearch"
                                       class="block w-full rounded-2xl border-[#C9D8EA] bg-[#F8FBFF] shadow-sm focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       placeholder="Buscar por nombre, ID, marca o modelo compatible...">

                                <p class="mt-1 text-xs font-semibold text-slate-500">
                                    Ejemplo: filtro, aceite, FIL-ACE-001, Tsuru, Chevy.
                                </p>
                            </div>

                            <div class="overflow-hidden rounded-3xl border border-[#C9D8EA]">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-[#D9E1EA]">
                                        <thead class="bg-[#F8FBFF]">
                                            <tr>
                                                <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                    Producto
                                                </th>
                                                <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                    ID
                                                </th>
                                                <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                    Existencias
                                                </th>
                                                <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                    Precio
                                                </th>
                                                <th class="px-4 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                    Cantidad
                                                </th>
                                                <th class="px-4 py-4 text-right text-xs font-black uppercase tracking-wide text-slate-500">
                                                    Acción
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody class="divide-y divide-[#D9E1EA] bg-white" id="productsTableBody">
                                            @forelse ($products as $product)
                                                <tr class="product-row transition hover:bg-[#F8FBFF]"
                                                    data-search="{{ strtolower($product->name . ' ' . $product->sku . ' ' . $product->brand . ' ' . $product->compatible_model . ' ' . ($product->category?->name ?? '')) }}">
                                                    <td class="px-4 py-4 text-sm">
                                                        <p class="font-black text-slate-900">
                                                            {{ $product->name }}
                                                        </p>

                                                        <p class="mt-1 text-xs font-semibold text-slate-500">
                                                            {{ $product->category?->name ?? 'Sin categoría' }}
                                                            @if ($product->brand)
                                                                · {{ $product->brand }}
                                                            @endif
                                                            @if ($product->compatible_model)
                                                                · {{ $product->compatible_model }}
                                                            @endif
                                                        </p>

                                                        <input type="hidden"
                                                               name="products[{{ $loop->index }}][id]"
                                                               value="{{ $product->id }}">
                                                    </td>

                                                    <td class="px-4 py-4 text-sm font-semibold text-slate-600">
                                                        {{ $product->sku }}
                                                    </td>

                                                    <td class="px-4 py-4 text-sm font-semibold text-slate-600">
                                                        {{ $product->stock }}
                                                    </td>

                                                    <td class="px-4 py-4 text-sm font-black text-slate-900">
                                                        ${{ number_format($product->sale_price, 2) }}
                                                    </td>

                                                    <td class="px-4 py-4 text-sm">
                                                        <div class="flex items-center gap-2">
                                                            <button type="button"
                                                                    class="decrease-quantity inline-flex h-9 w-9 items-center justify-center rounded-xl border border-[#C9D8EA] bg-white font-black text-slate-700 transition hover:bg-[#EAF3FF] hover:text-[#005BAC]">
                                                                -
                                                            </button>

                                                            <input type="number"
                                                                   name="products[{{ $loop->index }}][quantity]"
                                                                   value="0"
                                                                   min="0"
                                                                   max="{{ $product->stock }}"
                                                                   data-price="{{ $product->sale_price }}"
                                                                   data-stock="{{ $product->stock }}"
                                                                   class="sale-quantity block w-20 rounded-xl border-[#C9D8EA] bg-[#F8FBFF] text-center font-bold shadow-sm focus:border-[#005BAC] focus:ring-[#005BAC]">

                                                            <button type="button"
                                                                    class="increase-quantity inline-flex h-9 w-9 items-center justify-center rounded-xl border border-[#C9D8EA] bg-white font-black text-slate-700 transition hover:bg-[#EAF3FF] hover:text-[#005BAC]">
                                                                +
                                                            </button>
                                                        </div>
                                                    </td>

                                                    <td class="px-4 py-4 text-right text-sm">
                                                        <button type="button"
                                                                class="add-product inline-flex items-center justify-center rounded-2xl bg-[#22C55E] px-4 py-2 text-xs font-black uppercase tracking-wide text-white transition hover:bg-[#16A34A]">
                                                            Agregar
                                                        </button>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="px-4 py-10 text-center text-sm font-semibold text-slate-500">
                                                        No hay productos activos con existencias disponibles.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div id="noResultsMessage" class="mt-4 hidden rounded-2xl border border-yellow-200 bg-yellow-50 px-5 py-4 text-sm font-semibold text-yellow-800">
                                No se encontraron productos con esa búsqueda.
                            </div>

                        </div>
                    </div>

                    {{-- Resumen --}}
                    <div class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                        <div class="p-6 sm:p-8">

                            <div class="mb-5">
                                <div class="mb-3 inline-flex items-center rounded-full border border-[#C9D8EA] bg-[#EAF3FF] px-4 py-1.5 text-xs font-black uppercase tracking-wide text-[#005BAC]">
                                    Resumen
                                </div>

                                <h3 class="text-lg font-black text-slate-900">
                                    Resumen de venta
                                </h3>
                            </div>

                            <div class="mb-5 rounded-3xl border border-[#C9D8EA] bg-[#F8FBFF] p-5">
                                <p class="text-sm font-bold text-slate-500">
                                    Total a pagar
                                </p>
                                <p class="mt-1 text-3xl font-black text-slate-900" id="totalText">
                                    $0.00
                                </p>
                            </div>

                            <div class="mb-5">
                                <label for="paid_amount" class="mb-1 block text-sm font-black text-slate-700">
                                    Pago recibido
                                </label>

                                <input type="number"
                                       name="paid_amount"
                                       id="paid_amount"
                                       value="{{ old('paid_amount', 0) }}"
                                       step="0.01"
                                       min="0"
                                       class="block w-full rounded-2xl border-[#C9D8EA] bg-[#F8FBFF] shadow-sm focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       required>

                                @error('paid_amount')
                                    <p class="mt-1 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="mb-5 rounded-3xl border border-green-200 bg-green-50 p-5">
                                <p class="text-sm font-bold text-green-700">
                                    Cambio a entregar
                                </p>
                                <p class="mt-1 text-2xl font-black text-green-700" id="changeText">
                                    $0.00
                                </p>
                            </div>

                            {{-- Productos seleccionados --}}
                            <div class="mb-5">
                                <h4 class="mb-2 text-sm font-black text-slate-900">
                                    Productos seleccionados
                                </h4>

                                <div id="selectedProductsList" class="rounded-2xl border border-[#C9D8EA] bg-[#F8FBFF] p-4 text-sm font-semibold text-slate-600">
                                    No hay productos seleccionados.
                                </div>
                            </div>

                            <div class="mb-6">
                                <label for="notes" class="mb-1 block text-sm font-black text-slate-700">
                                    Notas
                                </label>

                                <textarea name="notes"
                                          id="notes"
                                          rows="3"
                                          class="block w-full rounded-2xl border-[#C9D8EA] bg-[#F8FBFF] shadow-sm focus:border-[#005BAC] focus:ring-[#005BAC]"
                                          placeholder="Notas opcionales de la venta">{{ old('notes') }}</textarea>

                                @error('notes')
                                    <p class="mt-1 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-3">
                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#22C55E] px-4 py-3 text-xs font-black uppercase tracking-widest text-white shadow-lg shadow-slate-900/10 transition hover:bg-[#16A34A]">
                                    Finalizar venta
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                </button>

                                <a href="{{ route('employee.sales.index') }}"
                                   class="inline-flex items-center justify-center rounded-2xl border border-[#C9D8EA] bg-white px-4 py-3 text-xs font-black uppercase tracking-widest text-slate-600 transition hover:bg-[#F8FBFF] hover:text-slate-900">
                                    Cancelar
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </form>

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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const quantityInputs = document.querySelectorAll('.sale-quantity');
            const paidInput = document.getElementById('paid_amount');
            const totalText = document.getElementById('totalText');
            const changeText = document.getElementById('changeText');
            const saleForm = document.getElementById('saleForm');
            const productSearch = document.getElementById('productSearch');
            const productRows = document.querySelectorAll('.product-row');
            const noResultsMessage = document.getElementById('noResultsMessage');
            const selectedProductsList = document.getElementById('selectedProductsList');

            function money(value) {
                return '$' + Number(value).toFixed(2);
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
                    const stock = Number(input.dataset.stock || 0);

                    if (Number(input.value || 0) > stock) {
                        input.value = stock;
                    }

                    if (Number(input.value || 0) < 0) {
                        input.value = 0;
                    }

                    const quantity = Number(input.value || 0);
                    const subtotal = price * quantity;

                    total += subtotal;

                    if (quantity > 0) {
                        const row = input.closest('.product-row');
                        const productName = row.querySelector('td p.font-black').textContent.trim();

                        selectedCount++;

                        selectedHtml += `
                            <div class="flex items-center justify-between border-b border-[#D9E1EA] py-2 last:border-b-0">
                                <span>
                                    ${productName}
                                    <span class="text-slate-500">x${quantity}</span>
                                </span>
                                <span class="font-black text-slate-900">${money(subtotal)}</span>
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
            }

            function filterProducts() {
                const searchValue = normalizeText(productSearch.value);
                let visibleCount = 0;

                productRows.forEach(function (row) {
                    const rowText = normalizeText(row.dataset.search);

                    if (rowText.includes(searchValue)) {
                        row.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        row.classList.add('hidden');
                    }
                });

                if (visibleCount === 0) {
                    noResultsMessage.classList.remove('hidden');
                } else {
                    noResultsMessage.classList.add('hidden');
                }
            }

            quantityInputs.forEach(function (input) {
                input.addEventListener('input', calculateTotals);
            });

            document.querySelectorAll('.increase-quantity').forEach(function (button) {
                button.addEventListener('click', function () {
                    const row = button.closest('.product-row');
                    const input = row.querySelector('.sale-quantity');
                    const stock = Number(input.dataset.stock || 0);
                    const currentQuantity = Number(input.value || 0);

                    if (currentQuantity < stock) {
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
                    const stock = Number(input.dataset.stock || 0);
                    const currentQuantity = Number(input.value || 0);

                    if (currentQuantity < stock) {
                        input.value = currentQuantity + 1;
                    }

                    calculateTotals();
                });
            });

            paidInput.addEventListener('input', calculateTotals);
            productSearch.addEventListener('input', filterProducts);

            saleForm.addEventListener('submit', function (event) {
                let totalQuantity = 0;
                let total = 0;

                quantityInputs.forEach(function (input) {
                    const price = Number(input.dataset.price || 0);
                    const quantity = Number(input.value || 0);

                    totalQuantity += quantity;
                    total += price * quantity;
                });

                const paid = Number(paidInput.value || 0);

                if (totalQuantity <= 0) {
                    event.preventDefault();
                    alert('Debes seleccionar al menos un producto con cantidad mayor a 0.');
                    return;
                }

                if (paid < total) {
                    event.preventDefault();
                    alert('El pago recibido no puede ser menor al total de la venta.');
                    return;
                }
            });

            calculateTotals();
        });
    </script>
</x-app-layout>