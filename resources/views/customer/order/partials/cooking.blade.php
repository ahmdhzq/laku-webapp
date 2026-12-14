{{-- Layar 05 (tiket). --}}
<x-order.ticket :order="$order" :payload="$payload" heading="Nomor antrean">
    <p class="mt-3 text-sm font-bold">
        Perkiraan ±<span x-text="order.estimate_minutes">{{ $payload['estimate_minutes'] }}</span> menit
    </p>
    <p class="text-xs">
        <span x-text="order.ahead_count">{{ $payload['ahead_count'] }}</span> pesanan di depanmu
    </p>
</x-order.ticket>

<x-order.timeline :entries="$payload['timeline']" />

<a href="{{ route('umkm.show', $order->umkm) }}" class="block rounded-xl border border-line px-4 py-3">
    <span class="block text-[15px] font-bold">{{ $order->umkm->name }}</span>
    <span class="block text-xs text-muted">{{ $order->umkm->address }}</span>
</a>

<x-order.summary :order="$order" />
