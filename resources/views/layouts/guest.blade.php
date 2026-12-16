<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>SIPeIP - Iniciar sesion</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        @php
            $hayImagen = file_exists(public_path('imagenes/fondo-login.jpg'));
        @endphp

        <div class="relative min-h-screen flex flex-col justify-center items-center px-4 bg-gradient-to-br from-blue-900 via-blue-800 to-blue-600 bg-cover bg-center"
             @if($hayImagen) style="background-image: url('{{ asset('imagenes/fondo-login.jpg') }}');" @endif>

            <!-- Capa oscura encima de la imagen para que se lea bien el formulario -->
            @if($hayImagen)
                <div class="absolute inset-0 bg-blue-900/60"></div>
            @endif

            <div class="relative w-full sm:max-w-md">
                <!-- Logo del sistema (reemplaza al logo de Laravel) -->
                <div class="flex flex-col items-center mb-6 text-white">
                    <div class="flex items-center gap-3">
                        <span class="bg-white text-blue-900 px-3 py-1.5 rounded-lg text-lg font-bold shadow">SNP</span>
                        <span class="text-3xl font-bold">SIPeIP</span>
                    </div>
                    <p class="mt-2 text-sm text-blue-100 text-center">Sistema Integrado de Planificacion e Inversion Publica</p>
                </div>

                <!-- Recuadro del formulario (usuario y contrasena) -->
                <div class="w-full px-6 py-6 bg-white dark:bg-gray-800 shadow-xl rounded-lg">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-center text-xs text-blue-100">© {{ date('Y') }} Secretaria Nacional de Planificacion</p>
            </div>
        </div>
    </body>
</html>