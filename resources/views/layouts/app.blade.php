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
        @vite(['resources/css/app.scss', 'resources/js/app.tsx'])
    </head>
    <body class="app-body">
        <div class="app-shell">
            <header class="site-header">
                <div class="container site-header__inner">
                    <div class="site-header__brand">
                        <span class="brand-badge">
                            {{ str(config('app.name', 'Laravel'))->substr(0, 2)->upper() }}
                        </span>
                        <div>
                            <h1 class="site-title">{{ config('app.name', 'Laravel') }}</h1>
                            <p class="site-subtitle">Blade + Alpine on the outside, React where you need it.</p>
                        </div>
                    </div>
                </div>
            </header>

            <main class="site-main">
                <div class="container">
                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>
