@props([
    'order',
    'title' => 'Rincian pesanan',
])

<div class="rounded-2xl border border-line bg-white p-5">
    <h2 class="text-[15px] font-bold text-ink">{{ $title }}</h2>
    <p class="mt-0.5 text-xs text-muted">{{ $order->umkm->name }}</p>

    <div class="mt-4 space-y-2.5">
        @foreach ($order->items as $item)
            <div class="flex items-start justify-between gap-3 text-sm">
                <span class="text-ink">
                    {{ $item->quantity }}x {{ $item->menu_name }}
                </span>
                <span class="shrink-0 font-medium text-ink">
                    {{ \App\Support\Money::format($item->subtotal) }}
                </span>
            </div>
        @endforeach
    </div>

    <div class="mt-4 flex items-center justify-between border-t border-dashed border-line pt-3 text-sm font-bold text-ink">
        <span>Total</span>
        <span>{{ \App\Support\Money::format($order->total) }}</span>
    </div>
</div>