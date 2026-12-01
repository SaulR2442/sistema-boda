{{--
    Formulario de edicion de una boda.

    Lo usan tanto el administrador (cualquier boda) como el usuario duenio
    (solo la suya). El envio es PUT simulado con @method('PUT') y el parcial
    _form precarga los valores actuales.

    El duenio no se puede cambiar en edicion: se muestra como texto informativo
    y no se envia user_id. Asi se evita que un campo manipulado reasigne la
    boda a otra cuenta.
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar boda') }}: {{ $boda->nombre_pareja }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('bodas.update', $boda) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    @include('bodas._form', ['boda' => $boda])

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Actualizar boda') }}</x-primary-button>
                        <a href="{{ route('bodas.index') }}" class="text-sm text-gray-600 underline">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
