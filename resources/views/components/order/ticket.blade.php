@props(['order', 'payload'])

{{-- Dipakai di dalam x-order.live: angka yang berubah dibaca dari variabel `order`. --}}
<section {{ $attributes->class('rounded-2xl bg-primary p-5 text-white') }}>
    <div class="flex items-center justify-between text-xs">
        <span class="inline-flex items-center gap-1.5 font-medium">
            <span class="h-2 w-2 rounded-full bg-primary-soft" aria-hidden="true"></span>
            Status: <span x-text="order.status_label">{{ $payload['status_label'] }}</span>
        </span>
        <span class="opacity-80">#{{ \Illuminate\Support\Str::limit($order->ulid, 6, '...') }}</span>
    </div>

    <p class="mt-3 text-5xl font-bold tabular-nums tracking-wide" x-text="order.queue_code">{{ $payload['queue_code'] }}</p>

    <div class="mt-5 grid grid-cols-2 gap-4 border-t border-white/20 pt-3">
        <div>
            <p class="text-xs opacity-80">Perkiraan tunggu</p>
            <p class="text-base font-bold">±<span x-text="order.estimate_minutes">{{ $payload['estimate_minutes'] }}</span> menit</p>
        </div>
        <div>
            <p class="text-xs opacity-80">Antrean</p>
            <p class="text-base font-bold"><span x-text="order.ahead_count">{{ $payload['ahead_count'] }}</span> pesanan di depanmu</p>
        </div>
    </div>

    <p class="mt-4 text-xs opacity-90">{{ $order->umkm->name }}</p>
</section>
