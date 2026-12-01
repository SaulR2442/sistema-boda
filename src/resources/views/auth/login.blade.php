{{--
    Vista de inicio de sesion.

    Es la unica puerta de entrada publica al sistema, porque el registro de
    cuentas quedo deshabilitado: el administrador crea a los usuarios desde su
    panel. Por eso aqui solo se piden correo y contrasena.

    Se conservan los componentes de Breeze (input-label, text-input,
    input-error) para mantener el mismo estilo Tailwind del resto del
    proyecto. Los mensajes visibles estan en espanol y el formulario usa POST
    con @csrf para protegerse de peticiones falsificadas.
--}}
<x-guest-layout>
    <!-- Estado de la sesion (por ejemplo, enlace de recuperacion enviado). -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Correo electronico -->
        <div>
            <x-input-label for="email" :value="__('Correo electronico')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Contrasena -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Contrasena')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Recordar sesion -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Recordarme') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Olvidaste tu contrasena?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Iniciar sesion') }}
            </x-primary-button>
        </div>
    </form>

    {{-- Aviso util para la revision academica: las cuentas demo se crean con
         los seeders y no desde un formulario publico. --}}
    <p class="mt-6 text-xs text-gray-500">
        Las cuentas son creadas por el administrador. Revisa el README para las
        credenciales de demostracion.
    </p>
</x-guest-layout>
