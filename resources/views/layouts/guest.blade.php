<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AgriConnect') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="min-h-screen bg-white dark:bg-white">
            <div class="mx-auto grid min-h-screen w-full max-w-[1500px] gap-0 lg:grid-cols-[440px_1fr]">
                <aside class="hidden bg-gradient-to-b from-emerald-700 via-green-700 to-emerald-800 p-8 text-white shadow-2xl shadow-emerald-950/20 lg:flex lg:flex-col lg:justify-between">
                    <a href="/" class="flex items-center gap-3">
                        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-white/15 p-3 shadow-lg shadow-emerald-950/20">
                            <x-application-logo class="h-full w-full" />
                        </span>
                        <span>
                            <span class="block text-2xl font-bold">AgriConnect</span>
                            <span class="block text-sm font-semibold text-emerald-50">Marketplace pertanian</span>
                        </span>
                    </a>

                    <div>
                        <p class="text-sm font-semibold uppercase text-emerald-100">Satu akun untuk ekosistem tani</p>
                        <h1 class="mt-4 text-4xl font-bold leading-tight">Kelola hasil panen dan belanja produk segar dengan mudah.</h1>
                        <p class="mt-4 text-sm leading-6 text-emerald-50">
                            Masuk sebagai petani untuk mengelola produk, atau sebagai customer untuk menemukan hasil panen terbaik dari wilayah sekitar.
                        </p>
                    </div>

                    <div class="grid gap-3 text-sm font-semibold text-emerald-50">
                        <div class="rounded-2xl bg-white/12 p-4">Panel petani bernuansa emerald</div>
                        <div class="rounded-2xl bg-white/12 p-4">Marketplace customer yang bersih dan segar</div>
                    </div>
                </aside>

                <main class="flex min-h-screen flex-col bg-gradient-to-b from-emerald-50 via-white to-white px-4 py-6 dark:from-emerald-50 dark:via-white dark:to-white sm:px-6 lg:px-10">
                    <div class="mb-8 flex items-center justify-between lg:hidden">
                        <a href="/" class="flex items-center gap-3">
                            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-700 p-2 shadow-lg shadow-emerald-900/20">
                                <x-application-logo class="h-full w-full" />
                            </span>
                            <span>
                                <span class="block text-lg font-bold text-slate-950">AgriConnect</span>
                                <span class="block text-xs font-semibold text-emerald-700">Marketplace pertanian</span>
                            </span>
                        </a>
                    </div>

                    <div class="flex flex-1 items-center justify-center">
                        <div class="w-full max-w-3xl overflow-hidden rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white sm:p-8">
                            {{ $slot }}
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
