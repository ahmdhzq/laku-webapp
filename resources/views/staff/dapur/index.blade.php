@extends('layouts.staff')

@section('title', 'Papan dapur')

@section('content')
{{-- DATA TIRUAN: ganti di Fase 2 dengan pesanan nyata (status dimasak dan siap_diambil milik warung ini). --}}
@php
    $cooking = [
        ['code' => 'A-012', 'waiting' => '12 menit', 'items' => ['2× Nasi Goreng Spesial', '1× Es Teh Manis']],
        ['code' => 'A-013', 'waiting' => '8 menit', 'items' => ['1× Nasi Campur', '1× Es Jeruk']],
        ['code' => 'A-014', 'waiting' => '3 menit', 'items' => ['3× Nasi Ayam Geprek']],
    ];
    $ready = [
        ['code' => 'A-011', 'waiting' => '17 menit', 'items' => ['1× Nasi Goreng Spesial', '1× Es Teh Manis']],
    ];
@endphp

<div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-xl font-bold">Papan dapur</h1>
        <p class="mt-0.5 text-sm text-muted">Data contoh. Papan nyata tersedia di Tugas 2.</p>
    </div>
    <div class="flex items-center gap-2 text-xs">
        <span class="rounded-full bg-primary-soft px-3 py-1 font-semibold text-primary">Dimasak: {{ count($cooking) }}</span>
        <span class="rounded-full border border-line px-3 py-1 font-semibold text-muted">Siap: {{ count($ready) }}</span>
    </div>
</div>

<div class="mt-5 grid gap-6 lg:grid-cols-2">
    <section aria-labelledby="kolom-dimasak">
        <h2 id="kolom-dimasak" class="mb-3 text-lg font-bold">Dimasak</h2>
        <div class="space-y-3">
            @forelse ($cooking as $order)
                <article class="rounded-2xl border border-line bg-white p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-xs text-muted">Nomor antrean</p>
                            <p class="text-2xl font-bold tabular-nums">{{ $order['code'] }}</p>
                        </div>
                        <span class="rounded-full bg-primary-soft px-3 py-1 text-xs font-semibold text-primary">Menunggu {{ $order['waiting'] }}</span>
                    </div>
                    <ul class="mt-3 space-y-1 border-t border-dashed border-line pt-3 text-sm">
                        @foreach ($order['items'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                    {{-- DATA TIRUAN: tombol belum berfungsi di UTS. Fase 2: form POST ke route('dapur.ready', $order). --}}
                    <button type="button" disabled class="mt-3 w-full cursor-not-allowed rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white opacity-60" title="Belum berfungsi di UTS">
                        Siap
                    </button>
                </article>
            @empty
                <p class="rounded-2xl border border-line bg-white p-5 text-sm text-muted">Tidak ada pesanan yang sedang dimasak.</p>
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
                            <p class="text-2xl font-bold tabular-nums text-primary">{{ $order['code'] }}</p>
                        </div>
                        <span class="rounded-full bg-primary px-3 py-1 text-xs font-semibold text-white">Siap diambil</span>
                    </div>
                    <p class="mt-1 text-xs text-muted">Menunggu diambil {{ $order['waiting'] }}</p>
                    <ul class="mt-3 space-y-1 border-t border-dashed border-line pt-3 text-sm">
                        @foreach ($order['items'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </article>
            @empty
                <p class="rounded-2xl border border-line bg-white p-5 text-sm text-muted">Belum ada pesanan yang siap diambil.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
