<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class=" overflow-hidden font-sans text-gray-900 font-bold antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#132d46]">

            <div class="w-full sm:max-w-md z-10 mt-6 px-6 py-4 bg-[#ffffff2d] shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
            <div class="w-[600px] h-[600px] flex absolute blur-3xl rounded-full bg-gradient-to-b from-[#ff1111] via-[#0037ffa8] to-[#00bf79]">
        </div>
    </body>
</html>
