{{--
    Detalle de una boda.

    Presenta toda la informacion registrada y el nombre del usuario duenio.
    Los botones de editar y eliminar se condicionan con @can para que la
    interfaz sea coherente con los permisos: un usuario normal no vera el
    boton de borrar en ninguna boda, ni siquiera en la suya.

    La hora se guarda como cadena en formato HH:MM:SS; se recortan los
    primeros cinco caracteres para mostrarla como HH:MM. Las notas se
    escapan y se respetan los saltos de linea con nl2br.
--}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $boda->nombre_pareja }}
            </h2>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('bodas.index') }}" class="text-sm text-gray-600 underline">
                    Volver al listado
                </a>

                @can('update', $boda)
                    <a href="{{ route('bodas.edit', $boda) }}"
                       class="rounded-md bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">
                        Editar
                    </a>
                @endcan

                @can('delete', $boda)
                    <form method="POST" action="{{ route('bodas.destroy', $boda) }}"
                          onsubmit="return confirm('¿Eliminar esta boda?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                            Eliminar
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <dl class="divide-y divide-gray-100">
                    <div class="grid grid-cols-1 gap-1 px-6 py-4 sm:grid-cols-3">
                        <dt class="font-semibold text-gray-600">Pareja</dt>
                        <dd class="sm:col-span-2 text-gray-900">{{ $boda->nombre_pareja }}</dd>
                    </div>

                    <div class="grid grid-cols-1 gap-1 px-6 py-4 sm:grid-cols-3">
                        <dt class="font-semibold text-gray-600">Fecha</dt>
                        <dd class="sm:col-span-2 text-gray-900">{{ $boda->fecha->format('d/m/Y') }}</dd>
                    </div>

                    <div class="grid grid-cols-1 gap-1 px-6 py-4 sm:grid-cols-3">
                        <dt class="font-semibold text-gray-600">Hora</dt>
                        <dd class="sm:col-span-2 text-gray-900">
                            {{ $boda->hora ? substr($boda->hora, 0, 5) : 'Por definir' }}
                        </dd>
                    </div>

                    <div class="grid grid-cols-1 gap-1 px-6 py-4 sm:grid-cols-3">
                        <dt class="font-semibold text-gray-600">Ceremonia</dt>
                        <dd class="sm:col-span-2 text-gray-900">{{ $boda->lugar_ceremonia }}</dd>
                    </div>

                    <div class="grid grid-cols-1 gap-1 px-6 py-4 sm:grid-cols-3">
                        <dt class="font-semibold text-gray-600">Recepcion</dt>
                        <dd class="sm:col-span-2 text-gray-900">
                            {{ $boda->lugar_recepcion ?: 'Por definir' }}
                        </dd>
                    </div>

                    <div class="grid grid-cols-1 gap-1 px-6 py-4 sm:grid-cols-3">
                        <dt class="font-semibold text-gray-600">Invitados</dt>
                        <dd class="sm:col-span-2 text-gray-900">
                            {{ $boda->num_invitados ?? 'Sin definir' }}
                        </dd>
                    </div>

                    <div class="grid grid-cols-1 gap-1 px-6 py-4 sm:grid-cols-3">
                        <dt class="font-semibold text-gray-600">Duenio</dt>
                        <dd class="sm:col-span-2 text-gray-900">
                            {{ $boda->user->name }}
                            <span class="text-sm text-gray-500">({{ $boda->user->email }})</span>
                        </dd>
                    </div>

                    <div class="grid grid-cols-1 gap-1 px-6 py-4 sm:grid-cols-3">
                        <dt class="font-semibold text-gray-600">Notas</dt>
                        <dd class="sm:col-span-2 text-gray-900">
                            {!! $boda->notas ? nl2br(e($boda->notas)) : 'Sin notas.' !!}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
