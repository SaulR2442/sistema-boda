{{--
    Listado general de bodas.

    Es la pantalla de inicio despues del login. Cualquier usuario autenticado
    ve todas las bodas, pero los botones de accion se dibujan con @can: el
    administrador ve "Nueva boda" y "Eliminar"; el usuario normal solo ve
    "Ver" y, en su propia fila, "Editar".

    El buscador filtra por pareja o lugar y conserva el texto al cambiar de
    pagina gracias a withQueryString() del controlador. La tabla usa la
    relacion user ya precargada para mostrar el duenio sin consultas extra.
--}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Bodas') }}
            </h2>

            @can('create', App\Models\Boda::class)
                <a href="{{ route('bodas.create') }}"
                   class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    + Nueva boda
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <!-- Busqueda simple por pareja o lugar. -->
            <form method="GET" action="{{ route('bodas.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ $q }}"
                       placeholder="Buscar por pareja o lugar..."
                       class="w-full sm:w-80 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit"
                        class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-900">
                    Buscar
                </button>
                @if ($q !== '')
                    <a href="{{ route('bodas.index') }}" class="text-sm text-gray-600 underline">
                        Limpiar
                    </a>
                @endif
            </form>

            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Pareja</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Fecha</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Ceremonia</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Duenio</th>
                            <th class="px-4 py-3 text-right font-semibold text-gray-600">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($bodas as $boda)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $boda->nombre_pareja }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $boda->fecha->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $boda->lugar_ceremonia }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $boda->user->name }}</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex flex-wrap items-center justify-end gap-3">
                                        <a href="{{ route('bodas.show', $boda) }}"
                                           class="text-indigo-600 hover:text-indigo-800">Ver</a>

                                        {{-- Solo el duenio o el admin pueden editar. --}}
                                        @can('update', $boda)
                                            <a href="{{ route('bodas.edit', $boda) }}"
                                               class="text-amber-600 hover:text-amber-800">Editar</a>
                                        @endcan

                                        {{-- Solo el admin puede eliminar. --}}
                                        @can('delete', $boda)
                                            <form method="POST" action="{{ route('bodas.destroy', $boda) }}"
                                                  onsubmit="return confirm('¿Eliminar esta boda?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800">
                                                    Eliminar
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                    No hay bodas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $bodas->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
