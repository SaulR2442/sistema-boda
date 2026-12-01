{{--
    Formulario para crear una cuenta desde el panel del administrador.

    Comparte el parcial admin/users/_form con la edicion. En el alta la
    contrasena es obligatoria y debe confirmarse; el admin decide el rol
    inicial. El envio es POST y usa @csrf.

    El acceso esta limitado por el Gate manage-users, tanto en la ruta como en
    el controlador. Un usuario normal no puede llegar aqui ni por URL directa.
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nuevo usuario') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
                    @csrf

                    @include('admin.users._form', ['user' => $user, 'roles' => $roles])

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Crear usuario') }}</x-primary-button>
                        <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600 underline">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
