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
    <div class="relative mx-auto flex min-h-dvh max-w-[430px] flex-col bg-white">
        @yield('top')

        @if (session('status'))
            <p role="status" class="bg-primary-soft px-4 py-2 text-xs text-primary">{{ session('status') }}</p>
        @endif

        <main class="flex-1">
            @yield('content')
        </main>

        @yield('bottom')
    </div>
</body>
</html>
