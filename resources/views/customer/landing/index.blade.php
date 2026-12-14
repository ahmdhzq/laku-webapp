@extends('layouts.customer')

@section('content')
    <div class="flex min-h-dvh flex-col justify-between p-6">
        <div class="flex flex-1 flex-col items-center justify-center text-center">
            <p class="text-4xl font-bold text-primary">LAKU</p>
            <h1 class="mt-3 text-xl font-bold">Nikmati kuliner bebas antrean.</h1>
            <p class="mt-2 text-sm text-muted">Pesan dari HP, bayar tunai di kasir, dan pantau nomor antreanmu.</p>
        </div>
        <x-ui.button :href="route('home')" class="w-full">Cari warung</x-ui.button>
    </div>
@endsection
