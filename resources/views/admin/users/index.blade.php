<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-black text-xl text-slate-900 leading-tight">
                Empleados y usuarios
            </h2>
            <p class="text-sm text-slate-500">
                Administra los usuarios que pueden acceder al sistema.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F3F7FC] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-green-800 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
                            </svg>
                        </div>

                        <div>
                            <p class="font-black">
                                Operación realizada correctamente
                            </p>
                            <p class="mt-1 text-sm">
                                {{ session('success') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-800 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                            </svg>
                        </div>

                        <div>
                            <p class="font-black">
                                No se pudo realizar la operación
                            </p>
                            <p class="mt-1 text-sm">
                                {{ session('error') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <section class="overflow-hidden rounded-[2rem] border border-[#C9D8EA] bg-white shadow-xl shadow-slate-900/5">
                <div class="border-b border-[#D9E1EA] px-6 py-5 lg:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-2xl font-black text-slate-950">
                                Lista de usuarios
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                Aquí aparecerán los administradores y empleados registrados.
                            </p>
                        </div>

                        <a href="{{ route('admin.users.create') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#005BAC] px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-[#005BAC]/20 transition hover:bg-[#003B73] focus:outline-none focus:ring-2 focus:ring-[#005BAC] focus:ring-offset-2">
                            Nuevo usuario
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM3.465 14.493a1.23 1.23 0 0 0 .41 1.412A9.957 9.957 0 0 0 10 18c2.31 0 4.438-.784 6.131-2.1.43-.333.604-.903.408-1.411A7.002 7.002 0 0 0 3.465 14.493Z" />
                                <path d="M18.75 8.25a.75.75 0 0 0-1.5 0v1.5h-1.5a.75.75 0 0 0 0 1.5h1.5v1.5a.75.75 0 0 0 1.5 0v-1.5h1.5a.75.75 0 0 0 0-1.5h-1.5v-1.5Z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="p-6 lg:p-8">
                    @if ($users->count() > 0)
                        {{-- Tabla escritorio --}}
                        <div class="hidden overflow-hidden rounded-2xl border border-[#D9E1EA] lg:block">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-[#D9E1EA]">
                                    <thead class="bg-[#F8FBFF]">
                                        <tr>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Nombre
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Correo
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Rol
                                            </th>
                                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-wide text-slate-500">
                                                Estado
                                            </th>
                                            <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-wide text-slate-500">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-[#E8EEF6] bg-white">
                                        @forelse ($users as $user)
                                            <tr class="transition hover:bg-[#F8FBFF]">
                                                <td class="px-5 py-4">
                                                    <div class="flex items-center gap-4">
                                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-[#D9E1EA] bg-[#EAF3FF] text-[#005BAC]">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                                            </svg>
                                                        </div>

                                                        <p class="font-black text-slate-950">
                                                            {{ $user->name }}
                                                        </p>
                                                    </div>
                                                </td>

                                                <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                    {{ $user->email }}
                                                </td>

                                                <td class="px-5 py-4 text-sm">
                                                    <span class="inline-flex rounded-full bg-[#EAF3FF] px-3 py-1 text-xs font-black text-[#005BAC] ring-1 ring-[#C9D8EA]">
                                                        {{ $user->role?->name ?? 'Sin rol' }}
                                                    </span>
                                                </td>

                                                <td class="px-5 py-4 text-sm">
                                                    @if ($user->active)
                                                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-black text-green-700 ring-1 ring-green-200">
                                                            Activo
                                                        </span>
                                                    @else
                                                        <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 ring-1 ring-red-200">
                                                            Inactivo
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="px-5 py-4 text-right text-sm">
                                                    <div class="flex items-center justify-end gap-2">
                                                        <a href="{{ route('admin.users.show', $user) }}"
                                                           class="inline-flex items-center justify-center rounded-xl border border-[#C9D8EA] bg-white px-3 py-2 text-xs font-black text-[#005BAC] transition hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                                                            Ver
                                                        </a>

                                                        <a href="{{ route('admin.users.edit', $user) }}"
                                                           class="inline-flex items-center justify-center rounded-xl border border-yellow-200 bg-yellow-50 px-3 py-2 text-xs font-black text-yellow-700 transition hover:bg-yellow-100">
                                                            Editar
                                                        </a>

                                                        <form action="{{ route('admin.users.destroy', $user) }}"
                                                              method="POST"
                                                              class="delete-form"
                                                              data-title="Eliminar usuario"
                                                              data-message="¿Seguro que deseas eliminar este usuario? Esta acción no se puede deshacer."
                                                              data-confirm-text="Sí, eliminar"
                                                              data-cancel-text="Cancelar">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="inline-flex items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-black text-red-700 transition hover:bg-red-100">
                                                                Eliminar
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                                    Todavía no hay usuarios registrados.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tarjetas móvil/tablet --}}
                        <div class="grid grid-cols-1 gap-4 lg:hidden">
                            @foreach ($users as $user)
                                <article class="rounded-3xl border border-[#D9E1EA] bg-[#F8FBFF] p-5 shadow-sm">
                                    <div class="flex items-start gap-4">
                                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-[#D9E1EA] bg-[#EAF3FF] text-[#005BAC]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h4 class="truncate text-lg font-black text-slate-950">
                                                {{ $user->name }}
                                            </h4>

                                            <p class="mt-1 break-words text-sm font-semibold text-slate-600">
                                                {{ $user->email }}
                                            </p>

                                            <div class="mt-3 flex flex-wrap gap-2">
                                                <span class="inline-flex rounded-full bg-[#EAF3FF] px-3 py-1 text-xs font-black text-[#005BAC] ring-1 ring-[#C9D8EA]">
                                                    {{ $user->role?->name ?? 'Sin rol' }}
                                                </span>

                                                @if ($user->active)
                                                    <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-black text-green-700 ring-1 ring-green-200">
                                                        Activo
                                                    </span>
                                                @else
                                                    <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 ring-1 ring-red-200">
                                                        Inactivo
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-5 grid grid-cols-1 gap-2 sm:grid-cols-3">
                                        <a href="{{ route('admin.users.show', $user) }}"
                                           class="inline-flex items-center justify-center rounded-2xl border border-[#C9D8EA] bg-white px-4 py-3 text-sm font-black text-[#005BAC] transition hover:border-[#005BAC] hover:bg-[#EAF3FF]">
                                            Ver
                                        </a>

                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="inline-flex items-center justify-center rounded-2xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm font-black text-yellow-700 transition hover:bg-yellow-100">
                                            Editar
                                        </a>

                                        <form action="{{ route('admin.users.destroy', $user) }}"
                                              method="POST"
                                              class="delete-form"
                                              data-title="Eliminar usuario"
                                              data-message="¿Seguro que deseas eliminar este usuario? Esta acción no se puede deshacer."
                                              data-confirm-text="Sí, eliminar"
                                              data-cancel-text="Cancelar">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="inline-flex w-full items-center justify-center rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-black text-red-700 transition hover:bg-red-100">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-[2rem] border border-dashed border-[#C9D8EA] bg-[#F8FBFF] px-6 py-14 text-center">
                            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-[1.5rem] bg-[#EAF3FF] text-[#005BAC]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                </svg>
                            </div>

                            <h4 class="mt-5 text-2xl font-black text-slate-950">
                                Todavía no hay usuarios registrados.
                            </h4>

                            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-600">
                                Aquí aparecerán los administradores y empleados registrados.
                            </p>
                        </div>
                    @endif

                    <div class="mt-6">
                        {{ $users->links() }}
                    </div>
                </div>
            </section>

            <div class="mt-6">
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center gap-2 text-sm font-black text-[#005BAC] transition hover:text-[#003B73]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
                    </svg>
                    Volver al panel de administrador
                </a>
            </div>

        </div>
    </div>
</x-app-layout>