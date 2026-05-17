<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Panel de administrador
            </h2>
            <p class="text-sm text-slate-500">
                Vista general de ventas, caja, inventario y usuarios de TuzoRefas.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F3F7FC] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Encabezado principal --}}
            <section class="relative mb-6 overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-gradient-to-br from-[#005BAC] to-[#003B73] shadow-xl shadow-[#005BAC]/20">
                <div class="absolute inset-0 opacity-20"
                     style="background-image: linear-gradient(rgba(255,255,255,0.18) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.18) 1px, transparent 1px); background-size: 38px 38px;">
                </div>

                <div class="relative grid grid-cols-1 gap-6 p-6 lg:grid-cols-[1.5fr_0.8fr] lg:p-8">
                    <div>
                        <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-2 ring-1 ring-white/20">
                            <span class="h-2.5 w-2.5 rounded-full bg-white"></span>
                            <span class="text-xs font-black uppercase tracking-[0.22em] text-blue-100">
                                Administración
                            </span>
                        </div>

                        <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                            Bienvenido, Administrador
                        </h1>

                        <p class="mt-3 max-w-3xl text-sm leading-7 text-blue-100 sm:text-base">
                            Desde este panel puedes revisar el estado del negocio, administrar productos, controlar inventario,
                            consultar ventas, manejar caja y revisar reportes de forma clara.
                        </p>

                        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                            <a href="{{ route('admin.sales.create') }}"
                               class="inline-flex items-center justify-center gap-2 rounded-2xl bg-white px-5 py-3 text-sm font-black text-[#005BAC] shadow-lg shadow-slate-900/10 transition hover:-translate-y-0.5 hover:bg-[#EAF3FF]">
                                Registrar venta
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                </svg>
                            </a>

                            <a href="{{ route('admin.products.index') }}"
                               class="inline-flex items-center justify-center gap-2 rounded-2xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-black text-white transition hover:-translate-y-0.5 hover:bg-white/15">
                                Ver productos
                            </a>
                        </div>
                    </div>

                    <div class="rounded-[1.5rem] bg-white/15 p-5 ring-1 ring-white/20">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold text-blue-100">
                                    Total vendido hoy
                                </p>
                                <p class="mt-2 text-4xl font-black text-white">
                                    ${{ number_format($todaySalesTotal, 2) }}
                                </p>
                            </div>

                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13 5.4 5M7 13l-2 7h14" />
                                </svg>
                            </div>
                        </div>

                        <div class="mt-5 rounded-2xl bg-white/10 p-4 ring-1 ring-white/10">
                            <p class="text-sm font-semibold text-blue-100">
                                Ventas registradas hoy
                            </p>
                            <p class="mt-2 text-3xl font-black text-white">
                                {{ $todaySalesCount }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Resumen rápido --}}
            <section class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-[1.5rem] border border-[#C9D8EA] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Ventas de hoy
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-950">
                                {{ $todaySalesCount }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 4h10a2 2 0 0 1 2 2v14l-3-2-3 2-3-2-3 2V6a2 2 0 0 1 2-2Z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-[1.5rem] border border-[#C9D8EA] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Total vendido hoy
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-950">
                                ${{ number_format($todaySalesTotal, 2) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m4-8a4 4 0 0 0-4-2H9.5a2.5 2.5 0 0 0 0 5H14a2.5 2.5 0 0 1 0 5h-2a4 4 0 0 1-4-2" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-[1.5rem] border border-[#C9D8EA] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Pocas existencias
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-950">
                                {{ $lowStockProducts }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-[1.5rem] border border-[#C9D8EA] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-500">
                                Ventas del mes
                            </p>
                            <p class="mt-2 text-3xl font-black text-slate-950">
                                ${{ number_format($monthSalesTotal, 2) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 16v-5m4 5V8m4 8v-7" />
                            </svg>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Accesos rápidos --}}
            <section class="rounded-[2rem] border border-[#C9D8EA] bg-white p-6 shadow-xl shadow-slate-900/5 lg:p-8">
                <div class="mb-6 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                    <div>
                        <p class="text-sm font-black uppercase tracking-[0.22em] text-[#005BAC]">
                            Accesos rápidos
                        </p>
                        <h3 class="mt-2 text-2xl font-black text-slate-950">
                            ¿Qué quieres hacer?
                        </h3>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                            Elige una opción para administrar el negocio de forma rápida y clara.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <a href="{{ route('admin.products.index') }}"
                       class="group rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-1 hover:border-[#005BAC] hover:bg-white hover:shadow-lg">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC] transition group-hover:bg-[#005BAC] group-hover:text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </div>

                                <h4 class="text-lg font-black text-slate-950">
                                    Productos
                                </h4>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Agrega, edita y desactiva productos del negocio.
                                </p>
                            </div>

                            <span class="mt-1 text-[#005BAC] transition group-hover:translate-x-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        </div>
                    </a>

                    <a href="{{ route('admin.categories.index') }}"
                       class="group rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-1 hover:border-[#005BAC] hover:bg-white hover:shadow-lg">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC] transition group-hover:bg-[#005BAC] group-hover:text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M3 6a3 3 0 0 1 3-3h4.5a3 3 0 0 1 2.12.88l7.5 7.5a3 3 0 0 1 0 4.24l-4.5 4.5a3 3 0 0 1-4.24 0l-7.5-7.5A3 3 0 0 1 3 10.5V6Z" />
                                    </svg>
                                </div>

                                <h4 class="text-lg font-black text-slate-950">
                                    Categorías
                                </h4>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Organiza productos por tipo para encontrarlos rápido.
                                </p>
                            </div>

                            <span class="mt-1 text-[#005BAC] transition group-hover:translate-x-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        </div>
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                       class="group rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-1 hover:border-[#005BAC] hover:bg-white hover:shadow-lg">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC] transition group-hover:bg-[#005BAC] group-hover:text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11a4 4 0 1 0-8 0m8 0a4 4 0 1 1-8 0m8 0v1a4 4 0 0 1-8 0v-1M4 20a6 6 0 0 1 12 0M17 20a5 5 0 0 0-2-4M20 20a5 5 0 0 0-3-4.58" />
                                    </svg>
                                </div>

                                <h4 class="text-lg font-black text-slate-950">
                                    Empleados
                                </h4>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Administra usuarios y accesos del sistema.
                                </p>
                            </div>

                            <span class="mt-1 text-[#005BAC] transition group-hover:translate-x-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        </div>
                    </a>

                    <a href="{{ route('admin.inventory.index') }}"
                       class="group rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-1 hover:border-[#005BAC] hover:bg-white hover:shadow-lg">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC] transition group-hover:bg-[#005BAC] group-hover:text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6M9 11h6M9 15h3M7 3h10a2 2 0 0 1 2 2v14l-3-2-3 2-3-2-3 2V5a2 2 0 0 1 2-2Z" />
                                    </svg>
                                </div>

                                <h4 class="text-lg font-black text-slate-950">
                                    Inventario
                                </h4>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Revisa existencias, entradas, salidas y movimientos.
                                </p>
                            </div>

                            <span class="mt-1 text-[#005BAC] transition group-hover:translate-x-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        </div>
                    </a>

                    <a href="{{ route('admin.cash-registers.index') }}"
                       class="group rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-1 hover:border-[#005BAC] hover:bg-white hover:shadow-lg">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC] transition group-hover:bg-[#005BAC] group-hover:text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16v10H4V7Zm3 3h.01M17 14h.01M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                    </svg>
                                </div>

                                <h4 class="text-lg font-black text-slate-950">
                                    Caja
                                </h4>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Abre, revisa y cierra cajas del negocio.
                                </p>
                            </div>

                            <span class="mt-1 text-[#005BAC] transition group-hover:translate-x-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        </div>
                    </a>

                    <a href="{{ route('admin.sales.index') }}"
                       class="group rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-1 hover:border-[#005BAC] hover:bg-white hover:shadow-lg">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC] transition group-hover:bg-[#005BAC] group-hover:text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 4h10a2 2 0 0 1 2 2v14l-3-2-3 2-3-2-3 2V6a2 2 0 0 1 2-2Z" />
                                    </svg>
                                </div>

                                <h4 class="text-lg font-black text-slate-950">
                                    Ventas
                                </h4>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Consulta historial, tickets y ventas registradas.
                                </p>
                            </div>

                            <span class="mt-1 text-[#005BAC] transition group-hover:translate-x-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        </div>
                    </a>

                    <a href="{{ route('admin.reports.index') }}"
                       class="group rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-1 hover:border-[#005BAC] hover:bg-white hover:shadow-lg">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC] transition group-hover:bg-[#005BAC] group-hover:text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 16v-5m4 5V8m4 8v-7" />
                                    </svg>
                                </div>

                                <h4 class="text-lg font-black text-slate-950">
                                    Reportes
                                </h4>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Revisa ventas diarias, semanales y mensuales.
                                </p>
                            </div>

                            <span class="mt-1 text-[#005BAC] transition group-hover:translate-x-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        </div>
                    </a>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>