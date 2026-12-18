@extends('layouts.customer')

@section('content')
<div class="mx-auto max-w-6xl px-4 pb-20 pt-5 lg:px-6">
    <div class="mb-4 flex items-center gap-2 text-sm text-muted">
        <a href="{{ route('tickets.index') }}" class="font-semibold text-primary hover:underline">Tiket saya</a>
        <span>/</span>
        <span class="text-ink">{{ $order->status->label() }}</span>
    </div>

    <x-order.live :order="$order" :payload="$payload">
        <div class="mx-auto max-w-lg lg:max-w-2xl">
            @include('customer.order.partials.' . $partial, ['order' => $order])
        </div>
    </x-order.live>
</div>
@endsection