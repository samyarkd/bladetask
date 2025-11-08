<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark'])
    x-data>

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
    <div class="app-shell" x-data="{cart: [], sidebarOpen: false}">
        <header class="site-header">
            <div class="site-header__inner">
                <!-- Logo -->
                <div class="site-header__brand">
                    <span class="brand-badge">
                        {{ str(config('app.name', 'Laravel'))->substr(0, 2)->upper() }}
                    </span>
                    <div>
                        <h1 class="site-title">{{ config('app.name', 'Laravel') }}</h1>
                        <p class="site-subtitle">Basic example of a shop and product list.</p>
                    </div>
                </div>

                <!-- Nav -->
                <x-navigation showOnMobile="false" />

                <!-- sidebar toggle -->
                <button class="button button--icon" @click="sidebarOpen = !sidebarOpen">
                    <x-css-menu />
                </button>
            </div>
        </header>

        <div x-show="sidebarOpen" class="sidebar__backdrop" @click="sidebarOpen = false"></div>
        <aside x-show="sidebarOpen" x-transition:enter="sidebar__transition"
            x-transition:enter-start="sidebar__transition--enter-start"
            x-transition:enter-end="sidebar__transition--enter-end" x-transition:leave="sidebar__transition"
            x-transition:leave-start="sidebar__transition--leave-start"
            x-transition:leave-end="sidebar__transition--leave-end" class="sidebar">
            <h2>
                {{ config('app.name', 'Laravel') }}
            </h2>
            <!-- Nav menu -->
            <x-navigation showOnMobile="true" />
        </aside>

        <main class="site-main">
            @yield('content')
        </main>

        <!-- Footer -->

        <x-footer />
    </div>
</body>

</html>
