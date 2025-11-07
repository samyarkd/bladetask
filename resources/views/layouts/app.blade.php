<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark']) x-data>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/app.tsx'])
    </head>
    <body class="bg-slate-50 font-sans antialiased text-slate-900">
        <div class="min-h-screen">
            <header class="border-b border-slate-200 bg-white/70 backdrop-blur">
                <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 text-lg font-semibold text-white">
                            {{ str(config('app.name', 'Laravel'))->substr(0, 2)->upper() }}
                        </span>
                        <div>
                            <h1 class="text-base font-semibold tracking-tight">{{ config('app.name', 'Laravel') }}</h1>
                            <p class="text-sm text-slate-500">Blade + Alpine on the outside, React where you need it.</p>
                        </div>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-5xl px-6 py-10">
                @yield('content')
            </main>
        </div>
    </body>
</html>
