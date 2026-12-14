<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') - @endif{{ config('app.name') }}</title>
    <meta name="poll-interval" content="{{ config('laku.poll_interval_seconds') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-canvas font-sans text-ink antialiased">
    <header class="flex h-14 items-center justify-between border-b border-line bg-white px-6">
        <div class="flex items-baseline gap-3">
            <span class="text-base font-bold text-primary">LAKU</span>
            <span class="text-[15px] font-bold">{{ $staffUmkm?->name }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-ui.button type="submit" variant="secondary">Keluar</x-ui.button>
        </form>
    </header>

    <main class="mx-auto max-w-[1280px] p-6 lg:max-w-5xl">
        @if (session('status'))
            <p role="status" class="mb-4 rounded-lg bg-primary-soft px-4 py-2 text-sm text-primary">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <p role="alert" class="mb-4 rounded-lg bg-warm-bg px-4 py-2 text-sm text-warm-ink">{{ $errors->first() }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
