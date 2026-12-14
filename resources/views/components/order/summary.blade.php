@props(['order'])

<section {{ $attributes->class('rounded-xl border border-line px-4 py-2') }}>
    <h2 class="py-1 text-[15px] font-bold">Rincian pesanan</h2>
    <ul>
        @foreach ($order->items as $item)
            <li class="flex justify-between gap-3 border-b border-dashed border-line py-2 text-sm">
                <span>
                    {{ $item->qty }}× {{ $item->name }}
                    @if ($item->note)
                        <span class="block text-xs text-muted">{{ $item->note }}</span>
                    @endif
                </span>
                <x-ui.price :amount="$item->subtotal" />
            </li>
        @endforeach
    </ul>
    @if ($order->note)
        <p class="py-2 text-xs text-muted">Catatan: {{ $order->note }}</p>
    @endif
    <p class="flex justify-between py-2 text-sm font-bold">
        <span>Total (bayar tunai)</span>
        <x-ui.price :amount="$order->total" />
    </p>
</section>
