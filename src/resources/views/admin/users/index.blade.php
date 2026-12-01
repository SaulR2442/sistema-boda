{{--
    Panel de usuarios (solo administrador).

    Lista todas las cuentas con su rol y la boda asignada, y permite buscarlas
    por nombre o correo, filtrarlas por rol y entrar a editarlas. El acceso a
    esta pantalla esta protegido por el Gate manage-users en la ruta; el menu
    solo muestra el enlace a quien puede usarlo.

    El boton de eliminar se oculta en la fila del propio administrador para
    evitar auto-borrados accidentales. El borrado de una cuenta arrastra su
    boda por la llave foranea en cascada.
--}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Usuarios') }}
            </h2>

            <a href="{{ route('admin.users.create') }}"
               class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                + Nuevo usuario
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <!-- Busqueda por nombre/correo y filtro por rol. -->
            <form method="GET" action="{{ route('admin.users.index') }}"
                  class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Buscar nombre o correo..."
                       class="w-full sm:w-72 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                <select name="role"
                        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Todos los roles</option>
                    @foreach ($roles as $rol)
                        <option value="{{ $rol }}" @selected($role === $rol)>
                            {{ ucfirst($rol) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-900">
                    Aplicar
                </button>

                @if ($q !== '' || $role !== '')
                    <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600 underline">
                        Limpiar
                    </a>
                @endif
            </form>

            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Nombre</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Correo</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Rol</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Boda</th>
                            <th class="px-4 py-3 text-right font-semibold text-gray-600">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $user->name }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $user->email }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2 py-1 text-xs font-semibold
                                        {{ $user->isAdmin() ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-700">
                                    {{ $user->boda?->nombre_pareja ?? 'Sin boda' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex flex-wrap items-center justify-end gap-3">
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="text-amber-600 hover:text-amber-800">
                                            Editar
                                        </a>

                                        {{-- El admin no puede eliminar su propia cuenta. --}}
                                        @if (auth()->id() !== $user->id)
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                  onsubmit="return confirm('¿Eliminar este usuario y su boda?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800">
                                                    Eliminar
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                    No hay usuarios que coincidan con el filtro.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
