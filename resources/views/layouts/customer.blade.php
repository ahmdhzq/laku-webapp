<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') - @endif{{ config('app.name') }}</title>
    <meta name="poll-interval" content="{{ config('laku.poll_interval_seconds') }}">
    @if (session('clear_cart'))
        <meta name="clear-cart" content="{{ session('clear_cart') }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas font-sans text-ink antialiased">
    <div class="relative mx-auto flex min-h-dvh max-w-[430px] flex-col bg-white lg:max-w-none">
        <x-ui.bottom-nav desktop :active="request()->routeIs('landing') ? '' : (request()->routeIs('tickets.index', 'order.show') ? 'tickets' : 'home')" />

        @yield('top')

        @if (session('status'))
            <p role="status" class="bg-primary-soft px-4 py-2 text-xs text-primary lg:mx-auto lg:w-full lg:max-w-6xl">{{ session('status') }}</p>
        @endif

        {{-- `body-class` dipakai halaman warung untuk dua kolom di layar lebar. --}}
        <div class="flex flex-1 flex-col @yield('body-class')">
            <main class="flex-1 lg:mx-auto lg:w-full lg:min-w-0 lg:max-w-6xl">
                @yield('content')
            </main>

            @yield('bottom')
        </div>
    </div>
</body>
</html>
