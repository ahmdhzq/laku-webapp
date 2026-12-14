@extends('layouts.customer')

@section('title', 'Pesanan '.$order->payment_code)

@section('top')
    <x-ui.top-bar title="Pesananmu" :back="route('tickets.index')" class="lg:static lg:mx-auto lg:w-full lg:max-w-2xl" />
@endsection

@section('content')
    <x-order.live :payload="$payload" class="space-y-4 p-4 lg:mx-auto lg:w-full lg:max-w-2xl">
        @error('status')
            <p role="alert" class="rounded-lg bg-warm-bg px-3 py-2 text-xs text-warm-ink">{{ $message }}</p>
        @enderror

        @include('customer.order.partials.'.$partial)
    </x-order.live>
@endsection

@section('bottom')
    <x-ui.bottom-nav active="tickets" />
@endsection
