<x-guest-layout>
    <div class="mb-6">
        <h3 class="text-2xl font-black text-slate-950">
            Crear cuenta
        </h3>
        <p class="mt-2 text-sm leading-6 text-slate-600">
            Registra un nuevo usuario para acceder al sistema TuzoRefas.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Nombre --}}
        <div>
            <x-input-label for="name" value="Nombre completo" />

            <x-text-input
                id="name"
                class="mt-2 block w-full rounded-xl border-slate-300 focus:border-[#005BAC] focus:ring-[#005BAC]"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="Ejemplo: Juan Pérez"
            />

            <p class="mt-1 text-xs text-slate-500">
                Escribe el nombre de la persona que usará el sistema.
            </p>

            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Correo electrónico --}}
        <div class="mt-5">
            <x-input-label for="email" value="Correo electrónico" />

            <x-text-input
                id="email"
                class="mt-2 block w-full rounded-xl border-slate-300 focus:border-[#005BAC] focus:ring-[#005BAC]"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
                placeholder="Ejemplo: usuario@correo.com"
            />

            <p class="mt-1 text-xs text-slate-500">
                Este correo se usará para iniciar sesión.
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
                autocomplete="new-password"
                placeholder="Crea una contraseña segura"
            />

            <p class="mt-1 text-xs text-slate-500">
                Usa una contraseña fácil de recordar para el usuario, pero segura.
            </p>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Confirmar contraseña --}}
        <div class="mt-5">
            <x-input-label for="password_confirmation" value="Confirmar contraseña" />

            <x-text-input
                id="password_confirmation"
                class="mt-2 block w-full rounded-xl border-slate-300 focus:border-[#005BAC] focus:ring-[#005BAC]"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Escribe otra vez la contraseña"
            />

            <p class="mt-1 text-xs text-slate-500">
                Debe ser igual a la contraseña anterior.
            </p>

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- Acciones --}}
        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <a
                class="text-sm font-bold text-[#005BAC] underline underline-offset-4 transition hover:text-[#003B73]"
                href="{{ route('login') }}"
            >
                ¿Ya tienes cuenta?
            </a>

            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#005BAC] px-6 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-[#005BAC]/20 transition hover:bg-[#003B73] focus:outline-none focus:ring-2 focus:ring-[#005BAC] focus:ring-offset-2"
            >
                Registrarme

                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a.75.75 0 0 1 .75.75v5.5h5.5a.75.75 0 0 1 0 1.5h-5.5v5.5a.75.75 0 0 1-1.5 0v-5.5h-5.5a.75.75 0 0 1 0-1.5h5.5v-5.5A.75.75 0 0 1 10 3Z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>
    </form>
</x-guest-layout>