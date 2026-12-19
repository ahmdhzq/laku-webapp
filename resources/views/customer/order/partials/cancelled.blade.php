<div class="space-y-4">
    <div class="rounded-2xl border border-red-200 bg-red-50 px-6 py-7 text-center">
        <span class="inline-block rounded-full bg-red-100 px-4 py-1 text-xs font-semibold text-danger">
            Dibatalkan
        </span>
        <h2 class="mt-3 text-xl font-bold text-ink">Pesanan dibatalkan</h2>
        <p class="mt-2 text-sm text-muted">
            {{ $order->cancel_reason ?? 'Dibatalkan oleh warung.' }}
        </p>
        <p class="mt-1 text-xs text-muted">{{ $order->umkm->name }} · {{ $order->payment_code }}</p>
    </div>

    <x-order.summary :order="$order" title="Ringkasan pesanan" />

    <div class="grid grid-cols-2 gap-2">
        <x-ui.button :href="route('umkm.show', $order->umkm)">Pesan ulang</x-ui.button>
        <x-ui.button :href="route('home')" variant="secondary">Cari warung lain</x-ui.button>
    </div>
</div>
