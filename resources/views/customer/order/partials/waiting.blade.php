{{-- Layar 04 (menunggu konfirmasi) dan 04b (terlalu lama menunggu). --}}
<section class="rounded-2xl bg-warm-bg p-5 text-center text-warm-ink">
    <p class="text-xs font-semibold">Kode bayar</p>
    <p class="text-5xl font-bold tabular-nums">{{ $order->payment_code }}</p>
    <p class="mt-2 text-sm font-bold">Tunjukkan kode ini ke kasir dan bayar tunai.</p>
    <p class="mt-1 text-xs">Menutup halaman tidak membatalkan pesanan.</p>
</section>

<div x-data="{ overdue: {{ $order->confirm_overdue ? 'true' : 'false' }} }"
    x-init="overdue || setTimeout(() => overdue = true, {{ max(0, (int) now()->diffInMilliseconds($order->confirmOverdueAt(), false)) }})"
    x-show="overdue" x-cloak class="rounded-xl border border-line p-4">
    <p class="text-[15px] font-bold">Belum dikonfirmasi?</p>
    <p class="mt-1 text-xs text-muted">
        Segera datangi kasir. Pesanan yang belum dibayar dalam {{ config('laku.pending_expiry_minutes') }} menit dibatalkan otomatis.
    </p>
</div>

<x-order.summary :order="$order" />

@if ($canCancel)
    <form method="POST" action="{{ route('order.cancel', $order->ulid) }}"
        x-data x-on:submit="confirm('Batalkan pesanan ini?') || $event.preventDefault()">
        @csrf
        <x-ui.button type="submit" variant="danger" class="w-full">Batalkan pesanan</x-ui.button>
    </form>
@endif
