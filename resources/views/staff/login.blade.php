<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - LAKU</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas font-sans text-ink">
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        @error('email') <p>{{ $message }}</p> @enderror
        <input type="email" name="email" value="{{ old('email') }}" required>
        <input type="password" name="password" required>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>
