@props([
    'order',
    'aheadCount' => 0,
])

<div class="rounded-2xl bg-primary p-5 text-white">
    <div class="flex items-center justify-between text-xs">
        <span class="inline-flex items-center gap-1.5 font-medium">
            <span class="h-2 w-2 rounded-full bg-primary-soft"></span>
            Status: {{ $order->status->label() }}
        </span>
        <span class="opacity-80">#{{ \Illuminate\Support\Str::limit($order->ulid, 6, '...') }}</span>
    </div>

    <p class="mt-3 text-5xl font-bold tracking-wide">{{ $order->queue_code }}</p>

    <div class="mt-5 grid grid-cols-2 gap-4 border-t border-white/20 pt-3">
        <div>
            <p class="text-xs opacity-80">Estimasi</p>
            <p class="text-base font-bold">{{ $order->estimate_minutes ?? 0 }} menit</p>
        </div>
        <div>
            <p class="text-xs opacity-80">Antrean</p>
            <p class="text-base font-bold">{{ $aheadCount }} pesanan di depanmu</p>
        </div>
    </div>

    <p class="mt-4 text-xs opacity-90">Pesanan sedang dimasak oleh warung.</p>
</div>