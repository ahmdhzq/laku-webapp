@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h1 class="text-xl font-bold text-primary">LAKU</h1>
    <p class="mt-1 text-xs text-muted">Masuk sebagai staf warung</p>

    <form method="POST" action="{{ route('login.store') }}" class="mt-5 space-y-4">
        @csrf

        @error('email')
            <p role="alert" class="rounded-lg bg-warm-bg px-3 py-2 text-xs text-warm-ink">{{ $message }}</p>
        @enderror

        <div>
            <label for="email" class="block text-xs font-semibold">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="mt-1 min-h-11 w-full rounded-lg border border-line px-3 text-sm">
        </div>
        <div>
            <label for="password" class="block text-xs font-semibold">Kata sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="mt-1 min-h-11 w-full rounded-lg border border-line px-3 text-sm">
            @error('password')
                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <x-ui.button type="submit" class="w-full">Masuk</x-ui.button>
    </form>
@endsection
