{{--
    Formulario de edicion de una cuenta.

    El administrador puede cambiar nombre, correo y rol. La contrasena es
    opcional: si se deja en blanco se conserva la actual. El envio simula PUT
    con @method('PUT') y viaja junto al token CSRF.

    Si el admin se esta editando a si mismo, el parcial deshabilita el
    selector de rol y envia un campo oculto con "admin" para impedir que se
    quite sus propios permisos por accidente.
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar usuario') }}: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    @include('admin.users._form', ['user' => $user, 'roles' => $roles])

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Actualizar usuario') }}</x-primary-button>
                        <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600 underline">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
