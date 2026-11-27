<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@hasSection('title')@yield('title') — Laundry Ulan@else Laundry Ulan @endif</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-pink-50/30 text-slate-900">
        <div class="min-h-screen flex flex-col">
            <div class="print:hidden">
                @include('layouts.navigation')
            </div>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white border-b border-slate-200/80 print:hidden">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @elseif(View::hasSection('page-title'))
                <header class="bg-white border-b border-slate-200/80 print:hidden">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h1 class="font-bold text-xl text-slate-900 leading-tight">
                                @yield('page-title')
                            </h1>
                            @hasSection('page-subtitle')
                                <p class="text-sm text-slate-500 mt-0.5">@yield('page-subtitle')</p>
                            @endif
                        </div>
                        @hasSection('page-actions')
                            <div class="flex flex-wrap items-center gap-2.5">
                                @yield('page-actions')
                            </div>
                        @endif
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1">
                @isset($slot)
                    {{ $slot }}
                @else
                    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                        @yield('content')
                    </div>
                @endisset
            </main>
        </div>
    </body>
</html>
