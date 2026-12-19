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

    {{-- Layar 04b: muncul bila pesanan belum dikonfirmasi lewat batas waktu. --}}
    <div x-data="{ overdue: {{ $order->confirm_overdue ? 'true' : 'false' }} }"
        x-init="overdue || setTimeout(() => overdue = true, {{ max(0, (int) now()->diffInMilliseconds($order->confirmOverdueAt(), false)) }})"
        x-show="overdue" x-cloak class="rounded-2xl border border-line bg-white p-4">
        <p class="text-[15px] font-bold text-ink">Belum dikonfirmasi?</p>
        <p class="mt-1 text-xs text-muted">
            Segera datangi kasir. Pesanan yang belum dibayar dalam {{ config('laku.pending_expiry_minutes') }} menit dibatalkan otomatis.
        </p>
    </div>

    <x-order.summary :order="$order" />

    @if ($canCancel)
        <form
            method="POST"
            action="{{ route('order.cancel', $order->ulid) }}"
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
    @endif
</div>
