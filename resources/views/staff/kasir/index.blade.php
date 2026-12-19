@extends('layouts.staff')

@section('title', 'Kasir')

@section('content')
    <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-xl font-bold">Kasir</h1>
            <p class="mt-0.5 text-sm text-muted">Pesanan hari ini di warungmu.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="rounded-full bg-warm-bg px-3 py-1 font-semibold text-warm-ink">Menunggu: {{ $awaiting->count() }}</span>
            <span class="rounded-full bg-primary-soft px-3 py-1 font-semibold text-primary">Dimasak: {{ $cooking->count() }}</span>
            <span class="rounded-full border border-line px-3 py-1 font-semibold text-muted">Siap: {{ $ready->count() }}</span>
        </div>
    </div>

    <div class="mt-5 grid gap-6 lg:grid-cols-3">
        <section aria-labelledby="kolom-menunggu">
            <h2 id="kolom-menunggu" class="mb-3 text-lg font-bold">Menunggu konfirmasi</h2>
            <div class="space-y-3">
                @forelse ($awaiting as $order)
                    <article class="rounded-2xl border border-line bg-white p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-xs text-muted">Kode bayar</p>
                                <p class="text-2xl font-bold tracking-wide tabular-nums">{{ $order->payment_code }}</p>
                            </div>
                            <x-ui.badge tone="warm">Pesan {{ $order->placed_at->format('H.i') }}</x-ui.badge>
                        </div>
                        <ul class="mt-3 space-y-1 border-t border-dashed border-line pt-3 text-sm">
                            @foreach ($order->items as $item)
                                <li>{{ $item->qty }}× {{ $item->name }}</li>
                            @endforeach
                        </ul>
                        <div class="mt-3 flex items-center justify-between border-t border-dashed border-line pt-3 text-sm">
                            <span class="text-muted">Total</span>
                            <x-ui.price :amount="$order->total" />
                        </div>
                        <form method="POST" action="{{ route('kasir.confirm', $order) }}" class="mt-3">
                            @csrf
                            <x-ui.button type="submit" class="w-full">Konfirmasi pembayaran</x-ui.button>
                        </form>
                        <details class="mt-2">
                            <summary class="flex min-h-11 cursor-pointer list-none select-none items-center justify-center rounded-xl border border-line bg-white px-4 text-sm font-bold text-danger marker:content-none [&::-webkit-details-marker]:hidden">Batalkan</summary>
                            <form method="POST" action="{{ route('kasir.cancel', $order) }}" class="mt-2 space-y-2">
                                @csrf
                                <label for="cancel-reason-{{ $order->id }}" class="block text-xs font-semibold text-muted">Alasan pembatalan (opsional)</label>
                                <input
                                    id="cancel-reason-{{ $order->id }}"
                                    type="text"
                                    name="cancel_reason"
                                    maxlength="255"
                                    placeholder="Contoh: pelanggan berubah pikiran"
                                    class="w-full rounded-xl border border-line px-3 py-2 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none"
                                >
                                <x-ui.button type="submit" variant="danger" class="w-full">Ya, batalkan</x-ui.button>
                            </form>
                        </details>
                    </article>
                @empty
                    <div class="rounded-2xl border border-line bg-white">
                        <x-ui.empty-state
                            title="Belum ada pesanan menunggu konfirmasi"
                            message="Pesanan baru dari pelanggan akan muncul di sini."
                        />
                    </div>
                @endforelse
            </div>
        </section>

        <section aria-labelledby="kolom-dimasak">
            <h2 id="kolom-dimasak" class="mb-3 text-lg font-bold">Dimasak</h2>
            <div class="space-y-3">
                @forelse ($cooking as $order)
                    <article class="rounded-2xl border border-line bg-white p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-xs text-muted">Nomor antrean</p>
                                <p class="text-2xl font-bold tabular-nums text-primary">{{ $order->queueCode }}</p>
                            </div>
                            <x-ui.badge tone="primary">Dimasak</x-ui.badge>
                        </div>
                        <p class="mt-1 text-xs text-muted">Dipesan {{ $order->placed_at->format('H.i') }}</p>
                        <ul class="mt-3 space-y-1 border-t border-dashed border-line pt-3 text-sm">
                            @foreach ($order->items as $item)
                                <li>{{ $item->qty }}× {{ $item->name }}</li>
                            @endforeach
                        </ul>
                        <form method="POST" action="{{ route('dapur.ready', $order) }}" class="mt-3">
                            @csrf
                            <x-ui.button type="submit" class="w-full">Siap</x-ui.button>
                        </form>
                        <details class="mt-2">
                            <summary class="flex min-h-11 cursor-pointer list-none select-none items-center justify-center rounded-xl border border-line bg-white px-4 text-sm font-bold text-danger marker:content-none [&::-webkit-details-marker]:hidden">Batalkan</summary>
                            <form method="POST" action="{{ route('kasir.cancel', $order) }}" class="mt-2 space-y-2">
                                @csrf
                                <label for="cancel-reason-{{ $order->id }}" class="block text-xs font-semibold text-muted">Alasan pembatalan (wajib)</label>
                                <input
                                    id="cancel-reason-{{ $order->id }}"
                                    type="text"
                                    name="cancel_reason"
                                    maxlength="255"
                                    required
                                    placeholder="Contoh: bahan habis"
                                    class="w-full rounded-xl border border-line px-3 py-2 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none"
                                >
                                <x-ui.button type="submit" variant="danger" class="w-full">Ya, batalkan</x-ui.button>
                            </form>
                        </details>
                    </article>
                @empty
                    <div class="rounded-2xl border border-line bg-white">
                        <x-ui.empty-state
                            title="Belum ada pesanan yang dimasak"
                            message="Pesanan yang sudah dikonfirmasi akan muncul di sini."
                        />
                    </div>
                @endforelse
            </div>
        </section>

        <section aria-labelledby="kolom-siap">
            <h2 id="kolom-siap" class="mb-3 text-lg font-bold">Siap diambil</h2>
            <div class="space-y-3">
                @forelse ($ready as $order)
                    <article class="rounded-2xl border border-line bg-white p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-xs text-muted">Nomor antrean</p>
                                <p class="text-2xl font-bold tabular-nums text-primary">{{ $order->queueCode }}</p>
                            </div>
                            <x-ui.badge tone="primary">Siap diambil</x-ui.badge>
                        </div>
                        <p class="mt-1 text-xs text-muted">Siap {{ $order->ready_at?->format('H.i') }}</p>
                        <ul class="mt-3 space-y-1 border-t border-dashed border-line pt-3 text-sm">
                            @foreach ($order->items as $item)
                                <li>{{ $item->qty }}× {{ $item->name }}</li>
                            @endforeach
                        </ul>
                        <form method="POST" action="{{ route('kasir.complete', $order) }}" class="mt-3">
                            @csrf
                            <x-ui.button type="submit" class="w-full">Selesai</x-ui.button>
                        </form>
                    </article>
                @empty
                    <div class="rounded-2xl border border-line bg-white">
                        <x-ui.empty-state
                            title="Belum ada pesanan siap diambil"
                            message="Pesanan yang ditandai siap akan muncul di sini."
                        />
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
