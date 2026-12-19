<div class="space-y-4">
    <div class="rounded-2xl border border-line bg-white px-6 py-7 text-center">
        <span class="inline-block rounded-full bg-canvas px-4 py-1 text-xs font-semibold text-muted">
            Selesai
        </span>
        <h2 class="mt-3 text-xl font-bold text-ink">Pesanan selesai</h2>
        @if ($order->queue_code)
            <p class="mt-2 text-3xl font-bold text-primary">{{ $order->queue_code }}</p>
        @endif
        <p class="mt-2 text-sm text-muted">Terima kasih sudah memesan di {{ $order->umkm->name }}.</p>
    </div>

    <x-order.summary :order="$order" title="Ringkasan pesanan" />

    <a
        href="{{ route('home') }}"
        class="inline-flex w-full items-center justify-center rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:opacity-95"
    >
        Pesan lagi
    </a>
</div>