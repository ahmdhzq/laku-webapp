{{-- Layar 06 (siap diambil). --}}
<x-order.ticket :order="$order" :payload="$payload" heading="Siap diambil">
    <p class="mt-3 text-sm font-bold">Tunjukkan layar ini di konter.</p>
</x-order.ticket>

<x-order.timeline :entries="$payload['timeline']" />
<x-order.summary :order="$order" />
