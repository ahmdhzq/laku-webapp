{{-- Layar 09 (dibatalkan). --}}
<section class="rounded-2xl border border-danger p-5 text-center">
    <p class="text-xl font-bold text-danger">Pesanan dibatalkan</p>
    <p class="mt-2 text-sm">{{ $order->cancel_reason ?? 'Dibatalkan oleh warung.' }}</p>
    <p class="mt-1 text-xs text-muted">{{ $order->umkm->name }} · {{ $order->payment_code }}</p>
</section>

<x-order.summary :order="$order" />

<div class="grid grid-cols-2 gap-2">
    <x-ui.button :href="route('umkm.show', $order->umkm)">Pesan ulang</x-ui.button>
    <x-ui.button :href="route('home')" variant="secondary">Cari warung lain</x-ui.button>
</div>
