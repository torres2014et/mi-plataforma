<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Mi Plataforma') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300..800&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    @include('partials.fondo-ambiente')

    <div class="min-h-screen">
        @include('layouts.navigation')

        @isset($header)
            {{-- Encabezado de página: parte del contenido (no una barra pegada), como en Linear. --}}
            <header class="page-header">
                <div class="max-w-7xl mx-auto pt-8 pb-2 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="page-enter">
            {{ $slot }}
        </main>
    </div>
    @include('partials.fcm-web')
    @include('partials.chatbot-widget')
    @stack('scripts')
</body>
</html>
