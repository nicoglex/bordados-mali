<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100 text-gray-800">
    <div class="min-h-screen flex flex-col items-center justify-center px-6 text-center">
        <x-application-logo class="h-32 w-32" />

        <h1 class="mt-6 text-4xl font-bold tracking-wide">BORDADOS MALI</h1>
        <p class="mt-3 max-w-md text-gray-600">
            Registra tus pedidos de bordado con sus prendas y logos, y recibe un aviso cuando estén listos.
        </p>

        <div class="mt-8 flex flex-wrap justify-center gap-4">
            @auth
                <a href="{{ auth()->user()->esAdmin() ? route('admin.pedidos.index') : route('pedidos.index') }}"
                    class="px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    {{ auth()->user()->esAdmin() ? 'Ir al panel de pedidos' : 'Ir a mis pedidos' }}
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Iniciar sesión
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                        class="px-6 py-3 border border-blue-600 text-blue-600 rounded-md hover:bg-blue-50">
                        Registrarse
                    </a>
                @endif
            @endauth
        </div>
    </div>
</body>
</html>