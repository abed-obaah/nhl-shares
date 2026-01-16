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
    <body class="font-sans text-gray-900 antialiased bg-[#000000]">
        <div class="min-h-screen bg-gradient-to-br from-gray-900 to-black">
            <div class="flex min-h-screen items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
                <div class="w-full max-w-md lg:max-w-2xl">
                    <!-- Logo -->
                    <div class="text-center mb-8">
                        <a href="/">
                            <img src="{{ asset('images/NHLIceSharesIcon.png') }}" alt="NHL IceShares" class="w-20 h-20 mx-auto">
                        </a>
                    </div>

                    <!-- Content Slot -->
                    <div class="bg-white/10 backdrop-blur-md border border-[#e59400] rounded-2xl shadow-2xl p-6 sm:p-8">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>