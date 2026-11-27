<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Laundry Ulan</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8 bg-gradient-to-br from-pink-50 via-white to-rose-50">
            <div class="flex flex-col items-center text-center">
                <a href="/" class="flex items-center gap-3">
                    <x-application-logo class="w-12 h-12 shadow-md rounded-2xl" />
                    <div class="text-left">
                        <span class="block text-xl font-bold tracking-tight text-slate-900">Laundry Ulan</span>
                        <span class="block text-xs font-medium text-pink-600">Sistem Kasir &amp; Manajemen Cucian</span>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white border border-slate-200/80 shadow-lg shadow-slate-200/50 overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
