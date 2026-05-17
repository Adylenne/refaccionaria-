<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'TuzoRefas') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased bg-[#F3F7FC] text-slate-900">
        <div class="min-h-screen overflow-hidden bg-[#F3F7FC]">

            {{-- Fondo decorativo estilo Pachuca --}}
            <div class="fixed inset-0 pointer-events-none">
                <div class="absolute -top-40 -left-40 h-96 w-96 rounded-full bg-[#005BAC]/20 blur-3xl"></div>
                <div class="absolute top-20 -right-32 h-96 w-96 rounded-full bg-[#003B73]/20 blur-3xl"></div>
                <div class="absolute bottom-0 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-white blur-3xl"></div>

                <div class="absolute inset-0 opacity-[0.35]"
                     style="background-image: linear-gradient(rgba(0,91,172,0.08) 1px, transparent 1px), linear-gradient(90deg, rgba(0,91,172,0.08) 1px, transparent 1px); background-size: 42px 42px;">
                </div>
            </div>

            {{-- Barra superior --}}
            <header class="relative z-10">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-4">
                        <div class="flex h-28 w-28 items-center justify-center overflow-hidden rounded-3xl bg-white shadow-lg shadow-slate-900/10 ring-1 ring-[#C9D8EA]">
                            <img src="{{ asset('img/logoo.png') }}"
                                 alt="TuzoRefas"
                                 class="h-24 w-24 object-contain">
                        </div>

                        <div>
                            <p class="text-2xl font-black leading-tight text-slate-950">
                                TuzoRefas
                            </p>
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#005BAC]">
                                Ventas · Caja · Inventario
                            </p>
                        </div>
                    </div>

                    <nav class="flex items-center gap-2">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                               class="inline-flex items-center justify-center rounded-full bg-[#005BAC] px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-[#005BAC]/25 transition hover:bg-[#003B73]">
                                Ir al panel
                            </a>
                        @else
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center justify-center rounded-full bg-[#005BAC] px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-[#005BAC]/25 transition hover:bg-[#003B73]">
                                    Iniciar sesión
                                </a>
                            @endif
                        @endauth
                    </nav>
                </div>
            </header>

            {{-- Contenido principal --}}
            <main class="relative z-10">
                <section class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-5 pb-12 pt-6 sm:px-6 lg:grid-cols-2 lg:px-8 lg:pb-20 lg:pt-12">

                    {{-- Texto principal --}}
                    <div>
                        <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-[#C9D8EA] bg-white/80 px-4 py-2 shadow-sm backdrop-blur">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#005BAC]"></span>
                            <span class="text-xs font-black uppercase tracking-[0.22em] text-[#003B73]">
                                Sistema fácil de usar
                            </span>
                        </div>

                        <h1 class="max-w-3xl text-4xl font-black leading-tight tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">
                            Controla tus ventas sin complicarte.
                        </h1>

                        <p class="mt-5 max-w-2xl text-base leading-8 text-slate-600 sm:text-lg">
                            Registra ventas, abre tu turno, controla la caja y revisa tu inventario en un solo lugar. Todo está pensado para que el usuario pueda usarlo de forma clara, rápida y sin enredos.
                        </p>

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                            @auth
                                <a href="{{ url('/dashboard') }}"
                                   class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#005BAC] px-7 py-4 text-base font-black text-white shadow-xl shadow-[#005BAC]/25 transition hover:-translate-y-0.5 hover:bg-[#003B73]">
                                    Entrar al sistema
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            @else
                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#005BAC] px-7 py-4 text-base font-black text-white shadow-xl shadow-[#005BAC]/25 transition hover:-translate-y-0.5 hover:bg-[#003B73]">
                                    Iniciar sesión
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            @endauth

                            <a href="#funciones"
                               class="inline-flex items-center justify-center rounded-2xl border border-[#C9D8EA] bg-white px-7 py-4 text-base font-black text-[#003B73] shadow-sm transition hover:-translate-y-0.5 hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                                Ver cómo funciona
                            </a>
                        </div>

                        <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div class="rounded-2xl border border-[#D9E1EA] bg-white/80 p-4 shadow-sm backdrop-blur">
                                <p class="text-2xl font-black text-[#005BAC]">01</p>
                                <p class="mt-1 text-sm font-bold text-slate-800">Abre tu turno</p>
                            </div>

                            <div class="rounded-2xl border border-[#D9E1EA] bg-white/80 p-4 shadow-sm backdrop-blur">
                                <p class="text-2xl font-black text-[#005BAC]">02</p>
                                <p class="mt-1 text-sm font-bold text-slate-800">Vende rápido</p>
                            </div>

                            <div class="rounded-2xl border border-[#D9E1EA] bg-white/80 p-4 shadow-sm backdrop-blur">
                                <p class="text-2xl font-black text-[#005BAC]">03</p>
                                <p class="mt-1 text-sm font-bold text-slate-800">Cierra caja</p>
                            </div>
                        </div>
                    </div>

                    {{-- Tarjeta visual derecha --}}
                    <div class="relative">
                        <div class="absolute -inset-4 rounded-[2.5rem] bg-gradient-to-br from-[#005BAC]/25 via-white to-[#003B73]/20 blur-2xl"></div>

                        <div class="relative overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-2xl shadow-slate-900/10">
                            <div class="bg-gradient-to-br from-[#005BAC] to-[#003B73] p-6 text-white">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="text-xs font-black uppercase tracking-[0.25em] text-blue-100">
                                            Todo listo para vender
                                        </p>
                                        <h2 class="mt-2 text-2xl font-black">
                                            Tu negocio en orden
                                        </h2>
                                        <p class="mt-2 max-w-sm text-sm leading-6 text-blue-100">
                                            Abre caja, registra ventas y revisa tu inventario sin perder tiempo.
                                        </p>
                                    </div>

                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/25">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 4h10a2 2 0 0 1 2 2v14l-3-2-3 2-3-2-3 2V6a2 2 0 0 1 2-2Z" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="mt-8 grid grid-cols-2 gap-4">
                                    <div class="rounded-2xl bg-white/15 p-4 ring-1 ring-white/20">
                                        <p class="text-sm text-blue-100">Venta rápida</p>
                                        <p class="mt-2 text-3xl font-black">Fácil</p>
                                    </div>

                                    <div class="rounded-2xl bg-white/15 p-4 ring-1 ring-white/20">
                                        <p class="text-sm text-blue-100">Caja / turno</p>
                                        <p class="mt-2 text-3xl font-black">Claro</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-6">
                                <div class="space-y-4">
                                    <div class="flex items-center gap-4 rounded-2xl border border-[#D9E1EA] bg-[#F8FBFF] p-4">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#EAF3FF] text-[#005BAC]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13 5.4 5M7 13l-2 7h14" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-black text-slate-900">Registrar venta</p>
                                            <p class="text-sm text-slate-500">Elige productos, cobra y entrega cambio.</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-4 rounded-2xl border border-[#D9E1EA] bg-[#F8FBFF] p-4">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#EAF3FF] text-[#005BAC]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-black text-slate-900">Abrir o cerrar turno</p>
                                            <p class="text-sm text-slate-500">Controla la hora y el dinero de caja.</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-4 rounded-2xl border border-[#D9E1EA] bg-[#F8FBFF] p-4">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#EAF3FF] text-[#005BAC]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-black text-slate-900">Revisar inventario</p>
                                            <p class="text-sm text-slate-500">Consulta existencias, productos bajos y movimientos.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Funciones --}}
                <section id="funciones" class="relative z-10 mx-auto max-w-7xl px-5 pb-16 sm:px-6 lg:px-8">
                    <div class="rounded-[2rem] border border-[#C9D8EA] bg-white/90 p-6 shadow-xl shadow-slate-900/5 backdrop-blur lg:p-8">
                        <div class="mb-8 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                            <div>
                                <p class="text-sm font-black uppercase tracking-[0.25em] text-[#005BAC]">
                                    Lo que puedes hacer
                                </p>
                                <h2 class="mt-2 text-3xl font-black text-slate-950">
                                    Todo lo importante en un solo lugar.
                                </h2>
                                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">
                                    El sistema está organizado por acciones simples para que cualquier usuario pueda trabajar sin confundirse.
                                </p>
                            </div>

                            @guest
                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center justify-center rounded-2xl bg-[#005BAC] px-6 py-3 text-sm font-black text-white shadow-lg shadow-[#005BAC]/20 transition hover:bg-[#003B73]">
                                    Entrar ahora
                                </a>
                            @endguest
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                            <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-1 hover:border-[#005BAC] hover:shadow-lg">
                                <h3 class="text-lg font-black text-slate-950">Vender</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Agrega productos, calcula el total y muestra el cambio automáticamente.
                                </p>
                            </div>

                            <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-1 hover:border-[#005BAC] hover:shadow-lg">
                                <h3 class="text-lg font-black text-slate-950">Controlar turno</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Abre caja al iniciar y ciérrala al terminar para saber cuánto debe haber.
                                </p>
                            </div>

                            <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-1 hover:border-[#005BAC] hover:shadow-lg">
                                <h3 class="text-lg font-black text-slate-950">Ver inventario</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Revisa existencias, productos agotados y piezas con pocas existencias.
                                </p>
                            </div>

                            <div class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 transition hover:-translate-y-1 hover:border-[#005BAC] hover:shadow-lg">
                                <h3 class="text-lg font-black text-slate-950">Consultar reportes</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Mira ventas del día, semana o mes con información fácil de entender.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>