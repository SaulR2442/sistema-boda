{{--
    Pantalla de perfil del usuario autenticado.

    Reutiliza dos parciales de Breeze: uno para nombre/correo y otro para el
    cambio de contrasena. Se retiro a proposito la seccion de eliminacion de
    cuenta: en este sistema las cuentas las administra el administrador, y
    borrar un usuario podria dejar una boda huerfana.

    Cada parcial tiene su propio formulario y sus propios mensajes de error,
    de modo que un fallo al cambiar la contrasena no afecta la actualizacion
    del correo. La ruta esta protegida por el middleware auth.
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mi perfil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
