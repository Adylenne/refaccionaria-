<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Panel del empleado
            </h2>
            <p class="text-sm text-gray-500">
                Accesos principales para venta y atención al cliente.
            </p>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Bienvenida --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">
                        Bienvenido, {{ auth()->user()->name }}
                    </h1>

                    <p class="text-gray-600">
                        Desde este panel puedes entrar al punto de venta, revisar tus ventas y consultar el estado de caja.
                    </p>
                </div>
            </div>

            {{-- Resumen rápido --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-blue-500">
                    <p class="text-sm text-gray-500">
                        Mis ventas de hoy
                    </p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        {{ $todaySalesCount }}
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-green-500">
                    <p class="text-sm text-gray-500">
                        Total vendido por mí hoy
                    </p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        ${{ number_format($todaySalesTotal, 2) }}
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 {{ $openCashRegister ? 'border-green-500' : 'border-red-500' }}">
                    <p class="text-sm text-gray-500">
                        Estado de caja
                    </p>

                    @if ($openCashRegister)
                        <p class="text-2xl font-bold text-green-700 mt-1">
                            Abierta
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Desde {{ $openCashRegister->opened_at?->format('d/m/Y H:i') }}
                        </p>
                    @else
                        <p class="text-2xl font-bold text-red-700 mt-1">
                            Cerrada
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            No hay caja abierta.
                        </p>
                    @endif
                </div>
            </div>

            {{-- Accesos rápidos --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">
                        Accesos rápidos
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                        <a href="{{ route('employee.sales.create') }}"
                           class="block rounded-lg border border-gray-200 p-5 hover:bg-gray-50 hover:border-green-400 transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-bold text-gray-900">
                                        Punto de venta
                                    </h4>
                                    <p class="text-sm text-gray-500 mt-1">
                                        Registrar una nueva venta.
                                    </p>
                                </div>
                                <span class="text-2xl">🛒</span>
                            </div>
                        </a>

                        <a href="{{ route('employee.sales.index') }}"
                           class="block rounded-lg border border-gray-200 p-5 hover:bg-gray-50 hover:border-blue-400 transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-bold text-gray-900">
                                        Historial de ventas
                                    </h4>
                                    <p class="text-sm text-gray-500 mt-1">
                                        Consultar mis ventas registradas.
                                    </p>
                                </div>
                                <span class="text-2xl">🧾</span>
                            </div>
                        </a>

                        <a href="{{ route('employee.cash-registers.index') }}"
                           class="block rounded-lg border border-gray-200 p-5 hover:bg-gray-50 hover:border-yellow-400 transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-bold text-gray-900">
                                        Caja
                                    </h4>
                                    <p class="text-sm text-gray-500 mt-1">
                                        Ver caja abierta o cerrada.
                                    </p>
                                </div>
                                <span class="text-2xl">💵</span>
                            </div>
                        </a>

                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>