<x-guest-layout>
    {{-- Estado de sesión --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <h3 class="text-2xl font-black text-slate-950">
            Iniciar sesión
        </h3>
        <p class="mt-2 text-sm leading-6 text-slate-600">
            Ingresa tus datos para acceder al sistema TuzoRefas.
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Correo electrónico --}}
        <div>
            <x-input-label for="email" value="Correo electrónico" />

            <x-text-input
                id="email"
                class="mt-2 block w-full rounded-xl border-slate-300 focus:border-[#005BAC] focus:ring-[#005BAC]"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="Ejemplo: usuario@correo.com"
            />

            <p class="mt-1 text-xs text-slate-500">
                Escribe el correo con el que fue creada tu cuenta.
            </p>

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Contraseña --}}
        <div class="mt-5">
            <x-input-label for="password" value="Contraseña" />

            <x-text-input
                id="password"
                class="mt-2 block w-full rounded-xl border-slate-300 focus:border-[#005BAC] focus:ring-[#005BAC]"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Escribe tu contraseña"
            />

            <p class="mt-1 text-xs text-slate-500">
                Usa la contraseña asignada para entrar al sistema.
            </p>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Recordarme --}}
        <div class="mt-5">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-slate-300 text-[#005BAC] shadow-sm focus:ring-[#005BAC]"
                    name="remember"
                >

                <span class="ms-2 text-sm font-medium text-slate-600">
                    Recordarme en este equipo
                </span>
            </label>
        </div>

        {{-- Acciones --}}
        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            @if (Route::has('password.request'))
                <a
                    class="text-sm font-bold text-[#005BAC] underline underline-offset-4 transition hover:text-[#003B73]"
                    href="{{ route('password.request') }}"
                >
                    ¿Olvidaste tu contraseña?
                </a>
            @endif

            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#005BAC] px-6 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-[#005BAC]/20 transition hover:bg-[#003B73] focus:outline-none focus:ring-2 focus:ring-[#005BAC] focus:ring-offset-2"
            >
                Iniciar sesión

                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>
    </form>
</x-guest-layout>