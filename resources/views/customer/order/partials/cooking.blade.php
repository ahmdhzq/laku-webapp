<div class="space-y-4">
    <x-order.ticket :order="$order" :ahead-count="$aheadCount ?? 0" />

    <div class="rounded-2xl border border-line bg-white p-5">
        <h2 class="text-[15px] font-bold text-ink">Linimasa pesanan</h2>
        <div class="mt-4">
            <x-order.timeline :order="$order" />
        </div>
    </div>

    <div class="rounded-2xl border border-line bg-white p-5">
        <p class="text-xs text-muted">Warung</p>
        <h2 class="mt-1 text-[15px] font-bold text-ink">{{ $order->umkm->name }}</h2>
        <p class="mt-0.5 text-xs text-muted">{{ $order->umkm->address }}</p>
    </div>

    <x-order.summary :order="$order" />

    <p class="text-center text-xs text-muted">Halaman ini diperbarui otomatis.</p>
</div>