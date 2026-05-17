<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TuzoRefas') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased text-slate-900">
        <div class="relative min-h-screen overflow-hidden bg-[#F3F7FC]">

            {{-- Fondo decorativo estilo TuzoRefas --}}
            <div class="fixed inset-0 pointer-events-none">
                <div class="absolute -top-40 -left-40 h-96 w-96 rounded-full bg-[#005BAC]/20 blur-3xl"></div>
                <div class="absolute top-20 -right-32 h-96 w-96 rounded-full bg-[#003B73]/20 blur-3xl"></div>
                <div class="absolute bottom-0 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-white blur-3xl"></div>

                <div class="absolute inset-0 opacity-[0.35]"
                     style="background-image: linear-gradient(rgba(0,91,172,0.08) 1px, transparent 1px), linear-gradient(90deg, rgba(0,91,172,0.08) 1px, transparent 1px); background-size: 42px 42px;">
                </div>
            </div>

            <div class="relative z-10 flex min-h-screen flex-col">

                {{-- Barra superior --}}
                <header class="w-full">
                    <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-6 lg:px-8">
                        <a href="/" class="flex items-center gap-4">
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
                        </a>

                        <a href="/"
                           class="inline-flex items-center justify-center rounded-full border border-[#C9D8EA] bg-white px-5 py-2.5 text-sm font-bold text-[#003B73] shadow-sm transition hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                            Volver al inicio
                        </a>
                    </div>
                </header>

                {{-- Formulario centrado --}}
                <main class="flex flex-1 items-center justify-center px-5 py-10 sm:px-6 lg:px-8">
                    <section class="w-full max-w-md">

                        {{-- Logo superior --}}
                        <div class="mb-6 text-center">
                            <div class="mx-auto mb-4 flex h-32 w-32 items-center justify-center overflow-hidden rounded-[2rem] bg-white shadow-lg shadow-slate-900/10 ring-1 ring-[#C9D8EA]">
                                <img src="{{ asset('img/logoo.png') }}"
                                     alt="TuzoRefas"
                                     class="h-28 w-28 object-contain">
                            </div>

                            <h1 class="text-3xl font-black text-slate-950">
                                TuzoRefas
                            </h1>

                            <p class="mt-2 text-sm font-semibold text-slate-500">
                                Sistema de ventas, caja e inventario
                            </p>
                        </div>

                        {{-- Tarjeta --}}
                        <div class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-2xl shadow-slate-900/10">
                            <div class="bg-gradient-to-br from-[#005BAC] to-[#003B73] px-6 py-6 text-white">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/25">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H3" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black uppercase tracking-[0.22em] text-blue-100">
                                            Acceso seguro
                                        </p>
                                        <h2 class="text-2xl font-black">
                                            Entra al sistema
                                        </h2>
                                    </div>
                                </div>
                            </div>

                            <div class="px-6 py-6">
                                {{ $slot }}
                            </div>
                        </div>

                        <p class="mt-5 text-center text-xs font-medium text-slate-500">
                            Usa tu correo y contraseña para continuar.
                        </p>
                    </section>
                </main>
            </div>
        </div>
    </body>
</html>