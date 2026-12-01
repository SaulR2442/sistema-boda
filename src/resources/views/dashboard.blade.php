{{--
    Panel inicial de Breeze.

    Esta vista era el destino por defecto despues del login. En este proyecto
    se conserva como respaldo visual, pero la ruta /dashboard se redirigira al
    listado de bodas para que el usuario llegue directo al modulo principal.

    Usa el layout autenticado y el componente de encabezado para mantener la
    misma apariencia que el resto de pantallas.
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("Has iniciado sesion correctamente.") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
