{{-- Layar 06 versi selesai. --}}
<x-order.ticket :order="$order" :payload="$payload" heading="Pesanan selesai">
    <p class="mt-3 text-sm font-bold">Terima kasih, selamat menikmati.</p>
</x-order.ticket>

<x-order.timeline :entries="$payload['timeline']" />
<x-order.summary :order="$order" />

<x-ui.button :href="route('umkm.show', $order->umkm)" class="w-full">Pesan lagi</x-ui.button>
