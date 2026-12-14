{{-- Bar pesanan aktif. $activeOrders diisi ActiveOrdersComposer. --}}
@if ($order = $activeOrders->first())
    <a href="{{ route('order.show', $order->ulid) }}" {{ $attributes->class('flex min-h-14 items-center justify-between gap-3 bg-primary px-4 py-2 text-white') }}>
        <span class="min-w-0">
            <span class="block truncate text-[15px] font-bold">{{ $order->umkm->name }}</span>
            <span class="block text-xs">{{ $order->status->label() }} · {{ $order->queueCode ?? $order->payment_code }}</span>
        </span>
        <span class="shrink-0 text-xs font-bold">Lihat tiket</span>
    </a>
@endif
