@extends('layouts.customer')

@section('content')
@php
    $tab = $tab ?? request('tab', 'aktif');
    $list = $tab === 'riwayat'
        ? ($historyOrders ?? $history ?? collect())
        : ($activeOrders ?? $active ?? collect());
@endphp

<div class="mx-auto max-w-6xl px-4 pb-24 pt-5 lg:px-6">
    <h1 class="text-2xl font-bold text-ink">Tiket saya</h1>

    {{-- Tab Aktif & Riwayat --}}
    <div class="mt-4 grid grid-cols-2 rounded-full border border-line bg-white p-1 lg:max-w-md">
        <a
            href="{{ route('tickets.index', ['tab' => 'aktif']) }}"
            class="rounded-full py-2.5 text-center text-sm font-semibold transition {{ $tab === 'aktif' ? 'bg-primary text-white' : 'text-muted hover:text-ink' }}"
        >
            Aktif
        </a>
        <a
            href="{{ route('tickets.index', ['tab' => 'riwayat']) }}"
            class="rounded-full py-2.5 text-center text-sm font-semibold transition {{ $tab === 'riwayat' ? 'bg-primary text-white' : 'text-muted hover:text-ink' }}"
        >
            Riwayat
        </a>
    </div>

    {{-- Daftar Pesanan / Kondisi Kosong --}}
    @if ($list->isEmpty())
        <div class="mt-6 rounded-2xl border border-line bg-white px-6 py-12 text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-canvas text-muted">
                <svg class="h-9 w-9" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h2 class="mt-4 text-lg font-bold text-ink">
                {{ $tab === 'aktif' ? 'Belum ada pesanan aktif' : 'Belum ada riwayat' }}
            </h2>
            <p class="mt-1 text-sm text-muted">
                {{ $tab === 'aktif' ? 'Pesanan yang sedang berjalan akan muncul di sini.' : 'Pesanan yang selesai atau dibatalkan muncul di sini.' }}
            </p>
            <a
                href="{{ route('home') }}"
                class="mt-6 inline-flex w-full items-center justify-center rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:opacity-95 lg:w-auto lg:px-8"
            >
                Cari warung
            </a>
        </div>
    @else
        <div class="mt-5 grid gap-3 lg:grid-cols-2">
            @foreach ($list as $order)
                @php
                    $statusValue = $order->status->value;
                    $badgeClass = match ($statusValue) {
                        'menunggu_konfirmasi' => 'bg-warm-bg text-warm-ink',
                        'dimasak' => 'bg-primary-soft text-primary',
                        'siap_diambil' => 'bg-primary text-white',
                        'dibatalkan' => 'bg-red-100 text-danger',
                        default => 'bg-canvas text-muted',
                    };
                @endphp

                <a
                    href="{{ route('order.show', $order) }}"
                    class="block rounded-2xl border border-line bg-white p-4 transition hover:border-primary"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="truncate text-[15px] font-bold text-ink">
                                {{ $order->umkm->name }}
                            </h2>
                            <p class="mt-1.5 text-sm text-muted">
                                @if ($statusValue === 'menunggu_konfirmasi')
                                    Kode bayar: <span class="font-semibold text-ink">{{ $order->payment_code }}</span>
                                @elseif ($order->queue_code)
                                    Nomor antrean: <span class="font-semibold text-ink">{{ $order->queue_code }}</span>
                                @endif
                            </p>
                            <p class="mt-0.5 text-xs text-muted">
                                @if ($statusValue === 'menunggu_konfirmasi')
                                    Tunjukkan ke kasir
                                @elseif ($statusValue === 'dimasak')
                                    Estimasi: {{ $order->estimate_minutes ?? 0 }} menit
                                @elseif ($statusValue === 'siap_diambil')
                                    Ambil di konter
                                @elseif ($statusValue === 'dibatalkan')
                                    {{ $order->cancel_reason ?? 'Pesanan dibatalkan' }}
                                @else
                                    Pesanan selesai
                                @endif
                            </p>
                        </div>

                        <div class="flex shrink-0 flex-col items-end gap-2">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badgeClass }}">
                                {{ $order->status->label() }}
                            </span>
                            <span class="text-sm font-bold text-ink">
                                {{ \App\Support\Money::format($order->total) }}
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection