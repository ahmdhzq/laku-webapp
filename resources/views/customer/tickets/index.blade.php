@extends('layouts.customer')

@section('title', 'Tiket saya')

@section('top')
    <x-ui.top-bar title="Tiket saya" class="lg:static lg:mx-auto lg:w-full lg:max-w-2xl" />
@endsection

@section('content')
    <nav class="flex gap-2 px-4 pt-3 lg:mx-auto lg:w-full lg:max-w-2xl" aria-label="Jenis tiket">
        <a href="{{ route('tickets.index', ['tab' => 'aktif']) }}"><x-ui.chip :active="$tab === 'aktif'">Aktif</x-ui.chip></a>
        <a href="{{ route('tickets.index', ['tab' => 'riwayat']) }}"><x-ui.chip :active="$tab === 'riwayat'">Riwayat</x-ui.chip></a>
    </nav>

    <div class="px-4 py-2 lg:mx-auto lg:w-full lg:max-w-2xl">
        @forelse ($tab === 'riwayat' ? $history : $active as $order)
            <a href="{{ route('order.show', $order->ulid) }}" class="flex items-center justify-between gap-3 border-b border-dashed border-line py-3">
                <span class="min-w-0">
                    <span class="block truncate text-[15px] font-bold">{{ $order->umkm->name }}</span>
                    <span class="block text-xs text-muted">
                        {{ $order->queueCode ?? $order->payment_code }} · {{ $order->placed_at->translatedFormat('j M, H.i') }}
                    </span>
                </span>
                <span class="shrink-0 text-right">
                    <x-ui.badge>{{ $order->status->label() }}</x-ui.badge>
                    <x-ui.price :amount="$order->total" class="mt-1 block text-sm" />
                </span>
            </a>
        @empty
            @if ($tab === 'riwayat')
                <x-ui.empty-state title="Belum ada riwayat" message="Pesanan yang selesai atau dibatalkan muncul di sini." />
            @else
                <x-ui.empty-state title="Belum ada tiket aktif" message="Pilih warung lalu pesan dari HP.">
                    <x-ui.button :href="route('home')">Cari warung</x-ui.button>
                </x-ui.empty-state>
            @endif
        @endforelse
    </div>
@endsection

@section('bottom')
    <x-ui.bottom-nav active="tickets" />
@endsection
