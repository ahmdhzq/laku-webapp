<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Antrean Dapur — Kedai Es Segar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink antialiased">
@php
    $cookingOrders = collect($cookingOrders ?? $cooking ?? [
        [
            'queue_number' => 'B-001',
            'payment_code' => 'P-3701',
            'business_date' => '2026-12-18',
            'items' => [
                ['quantity' => 1, 'menu_name' => 'Es Teh Manis Jumbo'],
                ['quantity' => 1, 'menu_name' => 'Es Jeruk Segar'],
            ],
        ],
    ]);

    $readyOrders = collect($readyOrders ?? $ready ?? []);
@endphp

<div class="mx-auto max-w-6xl px-4 pb-24 pt-5 lg:px-6">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-ink">Antrean Dapur</h1>
            <p class="mt-0.5 text-sm text-muted">Kedai Es Segar · Pantauan antrean dapur statis.</p>
        </div>
        <div class="flex items-center gap-2 text-xs">
            <span class="rounded-full bg-primary-soft px-3 py-1 font-semibold text-primary">
                Dimasak: {{ $cookingOrders->count() }}
            </span>
            <span class="rounded-full bg-canvas px-3 py-1 font-semibold text-muted border border-line">
                Siap: {{ $readyOrders->count() }}
            </span>
        </div>
    </div>

    @if ($cookingOrders->isEmpty() && $readyOrders->isEmpty())
        <div class="mt-6 rounded-2xl border border-line bg-white px-6 py-12 text-center">
            <h2 class="text-lg font-bold text-ink">Belum ada antrean dapur</h2>
            <p class="mt-1 text-sm text-muted">Pesanan yang sedang dimasak atau siap diambil akan tampil di sini.</p>
        </div>
    @else
        {{-- Sedang dimasak --}}
        <section class="mt-6">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-lg font-bold text-ink">Sedang dimasak</h2>
                <span class="rounded-full bg-primary-soft px-3 py-1 text-xs font-semibold text-primary">
                    {{ $cookingOrders->count() }} pesanan
                </span>
            </div>

            @if ($cookingOrders->isEmpty())
                <div class="rounded-2xl border border-line bg-white p-5 text-sm text-muted">
                    Tidak ada pesanan yang sedang dimasak.
                </div>
            @else
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($cookingOrders as $order)
                        @php
                            $queueNumber = data_get($order, 'queue_number') ?? data_get($order, 'queue_code') ?? '-';
                            $paymentCode = data_get($order, 'payment_code');
                            $items = collect(data_get($order, 'items', []));
                        @endphp
                        <article class="rounded-2xl border border-line bg-white p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-xs text-muted">Nomor antrean</p>
                                    <p class="text-2xl font-bold text-ink">{{ $queueNumber }}</p>
                                </div>
                                <span class="rounded-full bg-primary-soft px-3 py-1 text-xs font-semibold text-primary">
                                    Sedang dimasak
                                </span>
                            </div>

                            @if ($paymentCode)
                                <p class="mt-2 text-xs text-muted">Kode bayar: {{ $paymentCode }}</p>
                            @endif

                            @if ($items->isNotEmpty())
                                <ul class="mt-3 space-y-1.5 border-t border-dashed border-line pt-3 text-sm text-ink">
                                    @foreach ($items as $item)
                                        @php
                                            $qty = data_get($item, 'quantity', 1);
                                            $menuName = data_get($item, 'menu_name') ?? data_get($item, 'name') ?? 'Item';
                                        @endphp
                                        <li class="flex items-center justify-between gap-2">
                                            <span>{{ $qty }}x {{ $menuName }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Siap diambil --}}
        <section class="mt-8">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-lg font-bold text-ink">Siap diambil</h2>
                <span class="rounded-full bg-primary px-3 py-1 text-xs font-semibold text-white">
                    {{ $readyOrders->count() }} pesanan
                </span>
            </div>

            @if ($readyOrders->isEmpty())
                <div class="rounded-2xl border border-line bg-white p-5 text-sm text-muted">
                    Belum ada pesanan yang siap diambil.
                </div>
            @else
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($readyOrders as $order)
                        @php
                            $queueNumber = data_get($order, 'queue_number') ?? data_get($order, 'queue_code') ?? '-';
                            $items = collect(data_get($order, 'items', []));
                        @endphp
                        <article class="rounded-2xl border border-line bg-white p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-xs text-muted">Nomor antrean</p>
                                    <p class="text-2xl font-bold text-primary">{{ $queueNumber }}</p>
                                </div>
                                <span class="rounded-full bg-primary px-3 py-1 text-xs font-semibold text-white">
                                    Siap diambil
                                </span>
                            </div>

                            @if ($items->isNotEmpty())
                                <ul class="mt-3 space-y-1.5 border-t border-dashed border-line pt-3 text-sm text-ink">
                                    @foreach ($items as $item)
                                        @php
                                            $qty = data_get($item, 'quantity', 1);
                                            $menuName = data_get($item, 'menu_name') ?? data_get($item, 'name') ?? 'Item';
                                        @endphp
                                        <li class="flex items-center justify-between gap-2">
                                            <span>{{ $qty }}x {{ $menuName }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
</div>
</body>
</html>