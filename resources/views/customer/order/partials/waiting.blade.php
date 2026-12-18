<div class="space-y-4">
    <div class="rounded-2xl border border-amber-200 bg-warm-bg px-6 py-7 text-center">
        <p class="text-sm font-semibold text-warm-ink">Menunggu Konfirmasi</p>
        <p class="mt-2 text-sm font-medium text-ink">Kode bayar</p>
        <p class="mt-1 text-5xl font-bold tracking-wider text-ink">
            {{ $order->payment_code }}
        </p>
        <p class="mt-4 text-base font-bold text-ink">Tunjukkan ke kasir</p>
        <p class="mt-1 text-xs text-muted">Menutup halaman tidak membatalkan pesanan.</p>
    </div>

    <x-order.summary :order="$order" />

    <form
        method="POST"
        action="{{ route('order.cancel', $order) }}"
        onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')"
    >
        @csrf
        <button
            type="submit"
            class="w-full rounded-xl border border-line bg-white px-4 py-3 text-sm font-bold text-danger transition hover:bg-red-50"
        >
            Batalkan pesanan
        </button>
    </form>
</div>