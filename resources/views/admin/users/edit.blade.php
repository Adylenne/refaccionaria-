<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Editar usuario
            </h2>
            <p class="text-sm text-slate-500">
                Modifica la información del usuario seleccionado.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F3F7FC] py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#EAF3FF] text-[#005BAC]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-2xl font-black text-slate-950">
                                Editar usuario
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                Modifica la información del usuario seleccionado.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 lg:p-8">
                    <form action="{{ route('admin.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label for="name" class="mb-2 block text-sm font-black text-slate-700">
                                    Nombre
                                </label>

                                <input type="text"
                                       name="name"
                                       id="name"
                                       value="{{ old('name', $user->name) }}"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       placeholder="Ejemplo: Juan Pérez"
                                       required>

                                @error('name')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="mb-2 block text-sm font-black text-slate-700">
                                    Correo electrónico
                                </label>

                                <input type="email"
                                       name="email"
                                       id="email"
                                       value="{{ old('email', $user->email) }}"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       placeholder="empleado@refaccionaria.test"
                                       required>

                                @error('email')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="role_id" class="mb-2 block text-sm font-black text-slate-700">
                                    Rol
                                </label>

                                <select name="role_id"
                                        id="role_id"
                                        class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                        required>
                                    <option value="">Selecciona un rol</option>

                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}"
                                            {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('role_id')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-black text-slate-700">
                                    Estado
                                </label>

                                <label class="inline-flex items-center rounded-2xl border border-[#D9E1EA] bg-[#F8FBFF] px-4 py-3">
                                    <input type="checkbox"
                                           name="active"
                                           value="1"
                                           class="rounded border-slate-300 text-[#005BAC] shadow-sm focus:ring-[#005BAC]"
                                           {{ old('active', $user->active) ? 'checked' : '' }}>

                                    <span class="ml-2 text-sm font-bold text-slate-700">
                                        Usuario activo
                                    </span>
                                </label>

                                @error('active')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <div class="rounded-2xl border border-yellow-200 bg-yellow-50 px-5 py-4 text-yellow-800">
                                    <div class="flex items-start gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-yellow-100 text-yellow-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                                            </svg>
                                        </div>

                                        <div>
                                            <p class="font-black">
                                                Cambio de contraseña
                                            </p>
                                            <p class="mt-1 text-sm">
                                                Si no quieres cambiar la contraseña, deja estos campos vacíos.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="password" class="mb-2 block text-sm font-black text-slate-700">
                                    Nueva contraseña
                                </label>

                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       placeholder="Mínimo 8 caracteres">

                                @error('password')
                                    <p class="mt-2 text-sm font-semibold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="mb-2 block text-sm font-black text-slate-700">
                                    Confirmar nueva contraseña
                                </label>

                                <input type="password"
                                       name="password_confirmation"
                                       id="password_confirmation"
                                       class="block w-full rounded-2xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-[#005BAC] focus:ring-[#005BAC]"
                                       placeholder="Repite la nueva contraseña">
                            </div>

                        </div>

                        <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                            <a href="{{ route('admin.users.index') }}"
                               class="inline-flex items-center justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-black uppercase tracking-wide text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#005BAC] px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-[#005BAC]/20 transition hover:bg-[#003B73] focus:outline-none focus:ring-2 focus:ring-[#005BAC] focus:ring-offset-2">
                                Guardar cambios

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.051l-7.5 9.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.904 3.904 6.969-8.827a.75.75 0 0 1 1.051-.143Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>