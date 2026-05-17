<nav x-data="{ open: false }" class="sticky top-0 z-50 border-b border-[#C9D8EA] bg-white/90 backdrop-blur-xl">
    {{-- Barra principal --}}
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-32 items-center justify-between">

            {{-- Lado izquierdo: logo + navegación --}}
            <div class="flex items-center gap-8">
                {{-- Logo --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-4">
                    <div class="flex h-28 w-28 items-center justify-center overflow-hidden rounded-3xl bg-white shadow-lg shadow-slate-900/10 ring-1 ring-[#C9D8EA]">
                        <img src="{{ asset('img/logoo.png') }}"
                             alt="TuzoRefas"
                             class="h-24 w-24 object-contain">
                    </div>

                    <div class="hidden sm:block">
                        <p class="text-2xl font-black leading-tight text-slate-950">
                            TuzoRefas
                        </p>
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#005BAC]">
                            Ventas · Caja · Inventario
                        </p>
                    </div>
                </a>

                {{-- Enlace escritorio --}}
                <div class="hidden items-center gap-2 md:flex">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-sm font-black transition
                              {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('employee.dashboard')
                                    ? 'bg-[#EAF3FF] text-[#005BAC]'
                                    : 'text-slate-600 hover:bg-[#F3F7FC] hover:text-[#005BAC]' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5 10v10h14V10M9 20v-6h6v6" />
                        </svg>
                        Inicio
                    </a>

                    @if (auth()->user()?->isAdmin())
                        <a href="{{ route('admin.sales.create') }}"
                           class="inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-sm font-black text-slate-600 transition hover:bg-[#F3F7FC] hover:text-[#005BAC]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13 5.4 5M7 13l-2 7h14M10 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm7 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" />
                            </svg>
                            Nueva venta
                        </a>
                    @endif

                    @if (auth()->user()?->isEmployee())
                        <a href="{{ route('employee.sales.create') }}"
                           class="inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-sm font-black text-slate-600 transition hover:bg-[#F3F7FC] hover:text-[#005BAC]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13 5.4 5M7 13l-2 7h14M10 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm7 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" />
                            </svg>
                            Punto de venta
                        </a>
                    @endif
                </div>
            </div>

            {{-- Lado derecho: usuario --}}
            <div class="hidden items-center gap-3 sm:flex">
                <div class="hidden text-right lg:block">
                    <p class="text-sm font-black text-slate-900">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-xs font-semibold text-slate-500">
                        @if (auth()->user()?->isAdmin())
                            Administrador
                        @elseif (auth()->user()?->isEmployee())
                            Empleado
                        @else
                            Usuario
                        @endif
                    </p>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-3 rounded-2xl border border-[#C9D8EA] bg-white px-3 py-2 text-sm font-bold text-slate-700 shadow-sm transition hover:border-[#005BAC] hover:bg-[#F3F7FC] focus:outline-none focus:ring-2 focus:ring-[#005BAC] focus:ring-offset-2">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EAF3FF] text-[#005BAC]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                </svg>
                            </span>

                            <span class="hidden max-w-32 truncate md:inline">
                                Mi cuenta
                            </span>

                            <svg class="h-4 w-4 text-slate-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="border-b border-slate-100 px-4 py-3">
                            <p class="text-sm font-black text-slate-900">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="mt-1 truncate text-xs font-medium text-slate-500">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            Perfil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                            >
                                Cerrar sesión
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Botón móvil --}}
            <div class="flex items-center sm:hidden">
                <button
                    @click="open = ! open"
                    class="inline-flex items-center justify-center rounded-2xl border border-[#C9D8EA] bg-white p-2 text-[#005BAC] shadow-sm transition hover:bg-[#EAF3FF] focus:outline-none focus:ring-2 focus:ring-[#005BAC] focus:ring-offset-2"
                >
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Menú móvil --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-[#C9D8EA] bg-white sm:hidden">
        <div class="space-y-2 px-4 py-4">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-black
                      {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('employee.dashboard')
                            ? 'bg-[#EAF3FF] text-[#005BAC]'
                            : 'text-slate-600 hover:bg-[#F3F7FC] hover:text-[#005BAC]' }}">
                Inicio
            </a>

            @if (auth()->user()?->isAdmin())
                <a href="{{ route('admin.sales.create') }}"
                   class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-black text-slate-600 hover:bg-[#F3F7FC] hover:text-[#005BAC]">
                    Nueva venta
                </a>
            @endif

            @if (auth()->user()?->isEmployee())
                <a href="{{ route('employee.sales.create') }}"
                   class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-black text-slate-600 hover:bg-[#F3F7FC] hover:text-[#005BAC]">
                    Punto de venta
                </a>
            @endif
        </div>

        {{-- Usuario móvil --}}
        <div class="border-t border-[#C9D8EA] px-4 py-4">
            <div class="rounded-2xl bg-[#F3F7FC] p-4">
                <p class="font-black text-slate-900">
                    {{ Auth::user()->name }}
                </p>
                <p class="mt-1 text-sm font-medium text-slate-500">
                    {{ Auth::user()->email }}
                </p>
            </div>

            <div class="mt-3 space-y-2">
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-black text-slate-600 hover:bg-[#F3F7FC] hover:text-[#005BAC]">
                    Perfil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); this.closest('form').submit();"
                       class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-black text-red-600 hover:bg-red-50">
                        Cerrar sesión
                    </a>
                </form>
            </div>
        </div>
    </div>
</nav>