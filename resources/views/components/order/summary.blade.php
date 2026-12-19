@props(['order', 'title' => 'Rincian pesanan'])

<section {{ $attributes->class('rounded-2xl border border-line bg-white p-5') }}>
    <h2 class="text-[15px] font-bold text-ink">{{ $title }}</h2>
    <p class="mt-0.5 text-xs text-muted">{{ $order->umkm->name }}</p>

    <ul class="mt-4 space-y-2.5">
        @foreach ($order->items as $item)
            <li class="flex items-start justify-between gap-3 text-sm">
                <span class="text-ink">
                    {{ $item->qty }}× {{ $item->name }}
                    @if ($item->note)
                        <span class="block text-xs text-muted">{{ $item->note }}</span>
                    @endif
                </span>
                <x-ui.price :amount="$item->subtotal" class="shrink-0 font-medium text-ink" />
            </li>
        @endforeach
    </ul>

    @if ($order->note)
        <p class="mt-3 text-xs text-muted">Catatan: {{ $order->note }}</p>
    @endif

    <p class="mt-4 flex items-center justify-between border-t border-dashed border-line pt-3 text-sm font-bold text-ink">
        <span>Total (bayar tunai)</span>
        <x-ui.price :amount="$order->total" />
    </p>
</section>
