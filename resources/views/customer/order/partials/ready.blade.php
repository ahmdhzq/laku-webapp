<div class="space-y-4">
    <div class="rounded-2xl bg-primary px-6 py-7 text-center text-white">
        <span class="inline-block rounded-full bg-white/20 px-4 py-1 text-xs font-semibold">
            Siap diambil
        </span>
        <div class="mx-auto mt-4 flex h-12 w-12 items-center justify-center rounded-xl border-2 border-white/80">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <p class="mt-3 text-5xl font-bold tracking-wide">{{ $order->queue_code }}</p>
        <p class="mt-1 text-xs opacity-90">{{ $order->umkm->name }}</p>
        <p class="mt-3 text-sm opacity-95">Tunjukkan layar ini di konter.</p>
    </div>

    <x-order.summary :order="$order" title="Ringkasan pesanan" />
</div>