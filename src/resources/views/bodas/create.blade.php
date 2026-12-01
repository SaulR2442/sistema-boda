{{--
    Formulario para que el administrador registre una boda.

    Reutiliza el parcial bodas/_form, que decide si mostrar el selector de
    duenio (alta) o solo el nombre del duenio (edicion). El envio es POST a
    bodas.store y esta protegido por @csrf.

    La ruta exige can:create, por lo que un usuario normal no deberia llegar
    aqui ni escribiendo la URL directamente. Si todos los usuarios ya tienen
    boda, el parcial muestra un aviso y el boton queda deshabilitado.
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nueva boda') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('bodas.store') }}" class="space-y-5">
                    @csrf

                    @include('bodas._form', ['boda' => $boda, 'usuarios' => $usuarios])

                    <div class="flex items-center gap-4">
                        {{-- Si no quedan usuarios sin boda, no tiene sentido enviar. --}}
                        <x-primary-button :disabled="$usuarios->isEmpty()">
                            {{ __('Guardar boda') }}
                        </x-primary-button>
                        <a href="{{ route('bodas.index') }}" class="text-sm text-gray-600 underline">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
