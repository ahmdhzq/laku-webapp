@props(['order', 'payload', 'heading'])

{{-- Dipakai di dalam x-order.live: angka yang berubah dibaca dari variabel `order`. --}}
<section {{ $attributes->class('rounded-2xl bg-primary p-5 text-center text-white') }}>
    <p class="text-xs font-semibold">{{ $heading }}</p>
    <p class="text-5xl font-bold tabular-nums">{{ $order->queueCode }}</p>
    <p class="text-xs">{{ $order->umkm->name }}</p>
    {{ $slot }}
</section>
