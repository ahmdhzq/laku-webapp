<div class="space-y-4">
    <div class="rounded-2xl border border-red-200 bg-red-50 px-6 py-7 text-center">
        <span class="inline-block rounded-full bg-red-100 px-4 py-1 text-xs font-semibold text-danger">
            Dibatalkan
        </span>
        <h2 class="mt-3 text-xl font-bold text-ink">Pesanan dibatalkan</h2>
        <p class="mt-2 text-sm text-muted">
            {{ $order->cancel_reason ?? 'Pesanan ini telah dibatalkan.' }}
        </p>
    </div>

    <x-order.summary :order="$order" title="Ringkasan pesanan" />

    <a
        href="{{ route('home') }}"
        class="inline-flex w-full items-center justify-center rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:opacity-95"
    >
        Cari warung lain
    </a>
</div>