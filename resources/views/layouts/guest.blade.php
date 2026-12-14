<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') - @endif{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas font-sans text-ink antialiased">
    <main class="flex min-h-dvh items-center justify-center p-4">
        <div class="w-full max-w-sm rounded-2xl border border-line bg-white p-6">
            @yield('content')
        </div>
    </main>
</body>
</html>
