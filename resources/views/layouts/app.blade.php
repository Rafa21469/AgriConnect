<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AgriConnect') }}</title>

        <!-- Tema: terapkan sebelum render untuk mencegah flash -->
        <script>
            (function () {
                try {
                    var stored = localStorage.getItem('theme') || 'system';
                    var sysDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    var isDark = stored === 'dark' || (stored === 'system' && sysDark);
                    document.documentElement.classList.toggle('dark', isDark);
                } catch (e) {}
            })();
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        @php
            $hideNavigation = auth()->check() && (auth()->user()->isPetani() || auth()->user()->isCustomer());
        @endphp

        <div class="min-h-screen bg-[#f6f4ee] dark:bg-zinc-950">
            @unless ($hideNavigation)
                @include('layouts.navigation')
            @endunless

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-gradient-to-r from-green-900 to-emerald-700 rounded-b-3xl">
                    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Dialog konfirmasi global (pengganti window.confirm bawaan browser) -->
        <x-confirm-dialog />

        <!-- Tutup dropdown <details> saat klik di luar atau tekan Escape -->
        <script>
            document.addEventListener('click', function (e) {
                document.querySelectorAll('details[open]').forEach(function (d) {
                    if (!d.contains(e.target)) {
                        d.removeAttribute('open');
                    }
                });
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('details[open]').forEach(function (d) {
                        d.removeAttribute('open');
                    });
                }
            });
        </script>
    </body>
</html>
