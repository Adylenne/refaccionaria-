<x-guest-layout>
    <div class="mb-6">
        <h3 class="text-2xl font-black text-slate-950">
            Recuperar contraseña
        </h3>

        <p class="mt-2 text-sm leading-6 text-slate-600">
            Escribe tu correo electrónico y te enviaremos un enlace para crear una nueva contraseña.
        </p>
    </div>

    {{-- Estado de sesión --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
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
                placeholder="Ejemplo: usuario@correo.com"
            />

            <p class="mt-1 text-xs text-slate-500">
                Escribe el correo con el que fue creada tu cuenta.
            </p>

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-6 flex items-center justify-end">
            <button
                type="submit"
                class="inline-flex items-center justify-center rounded-2xl bg-[#005BAC] px-6 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-[#005BAC]/20 transition hover:bg-[#003B73] focus:outline-none focus:ring-2 focus:ring-[#005BAC] focus:ring-offset-2"
            >
                Enviar enlace para restablecer contraseña
            </button>
        </div>
    </form>
</x-guest-layout>