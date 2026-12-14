@extends('layouts.customer')

@section('title', 'Beranda')

@section('top')
    <x-ui.top-bar title="LAKU" class="lg:hidden" />
@endsection

@section('content')
    @if ($quietest->isNotEmpty())
        <section class="px-4 pt-4">
            <h2 class="text-[15px] font-bold">Antrean tersepi</h2>
            <div class="mt-2 flex gap-3 overflow-x-auto pb-1 lg:grid lg:grid-cols-4 lg:overflow-visible">
                @foreach ($quietest as $card)
                    <x-umkm.strip-card :umkm="$card['umkm']" :queue="$card['queue']" :wait="$card['wait']" />
                @endforeach
            </div>
        </section>
    @endif

    <section class="px-4 pt-4">
        <h2 class="text-[15px] font-bold">Kategori</h2>
        <div class="mt-2 grid grid-cols-3 gap-2 lg:grid-cols-6">
            @foreach ($categories as $label)
                <x-umkm.category-tile :label="$label" />
            @endforeach
        </div>
    </section>

    <section class="px-4 pt-4 pb-4">
        <h2 class="text-[15px] font-bold">Semua warung</h2>
        <div class="lg:grid lg:grid-cols-2 lg:gap-x-6 xl:grid-cols-3">
            @forelse ($cards as $card)
                <x-umkm.row-card :umkm="$card['umkm']" :queue="$card['queue']" :distance="$card['distance']" />
            @empty
                <x-ui.empty-state title="Belum ada warung" class="lg:col-span-full" />
            @endforelse
        </div>
    </section>
@endsection

@section('bottom')
    <div class="sticky bottom-0 z-10 lg:mx-auto lg:w-full lg:max-w-6xl lg:px-4 lg:pb-4">
        <x-order.status-bar class="lg:rounded-xl" />
        <x-ui.bottom-nav active="home" />
    </div>
@endsection
