{{--
    Layout principal del sistema autenticado.

    Breeze lo expone mediante el componente <x-app-layout>, que usan todas las
    vistas internas (bodas, usuarios y perfil). Incluye la navegacion, el
    encabezado opcional que cada vista define con <x-slot name="header"> y el
    contenido dentro de $slot.

    Aqui se centralizan los mensajes flash: "ok" para operaciones exitosas y
    "error" para rechazos controlados. Asi las vistas no repiten el mismo
    bloque de alerta y la experiencia es consistente.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sistema Boda') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Mensajes flash compartidos por todas las pantallas. -->
            @if (session('ok'))
                <div class="max-w-7xl mx-auto mt-4 px-4 sm:px-6 lg:px-8">
                    <div class="rounded-md bg-green-50 p-3 text-sm text-green-800">
                        {{ session('ok') }}
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="max-w-7xl mx-auto mt-4 px-4 sm:px-6 lg:px-8">
                    <div class="rounded-md bg-red-50 p-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
