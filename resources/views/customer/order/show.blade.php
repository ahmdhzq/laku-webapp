@extends('layouts.customer')

@section('title', 'Pesanan '.$order->payment_code)

@section('content')
<div class="mx-auto max-w-6xl px-4 pb-20 pt-5 lg:px-6">
    <a href="{{ route('tickets.index') }}" class="mb-4 inline-block text-sm font-semibold text-primary hover:underline">← Tiket saya</a>

    <x-order.live :payload="$payload">
        @error('status')
            <p role="alert" class="mb-4 rounded-lg bg-warm-bg px-3 py-2 text-xs text-warm-ink">{{ $message }}</p>
        @enderror

        <div class="mx-auto max-w-lg lg:max-w-2xl">
            @include('customer.order.partials.'.$partial)
        </div>
    </x-order.live>
</div>
@endsection

@section('bottom')
    <x-ui.bottom-nav active="tickets" />
@endsection
