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
    <div class="app-shell" x-data="{cart: []}">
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
                <ul class="site-header__nav" x-data="{active: location.pathname}">
                    <li>
                        <a href="{{ route('home') }}" class="site-header__nav__link"
                            :class="{ 'active': active === '/' }">Home</a>
                    </li>
                    <li>
                        <a href="{{ route('products') }}" class="site-header__nav__link"
                            :class="{ 'active': active === '/products' }">
                            Products
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="site-header__nav__link"
                            :class="{ 'active': active === '/contact' }">Contact</a>
                    </li>
                </ul>
            </div>
        </header>

        <main class="site-main">
            @yield('content')
        </main>
    </div>
</body>

</html>
