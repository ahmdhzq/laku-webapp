@extends('layouts.customer')

@section('title', $umkm->name)

@section('body-class', 'lg:mx-auto lg:w-full lg:max-w-6xl lg:flex-row lg:items-start')

@section('top')
    <x-ui.top-bar :title="$umkm->name" :back="route('home')" class="lg:hidden" />
@endsection

@section('content')
    <div class="lg:px-4 lg:pt-4">
        <x-ui.photo :path="$umkm->cover_path" :alt="$umkm->name" class="h-44 w-full rounded-none! lg:h-64 lg:rounded-photo!" />
    </div>

    <div class="px-4 py-4">
        <h2 class="text-[15px] font-bold">{{ $umkm->name }}</h2>
        <p class="text-xs text-muted">{{ $umkm->category_label }} · {{ $umkm->address }}</p>
        @if ($umkm->description)
            <p class="mt-1 text-xs text-muted">{{ $umkm->description }}</p>
        @endif

        <x-umkm.info-card :queue="$queue" :wait="$wait" :open="$open" class="mt-3" />

        @if ($errors->any())
            <p role="alert" class="mt-3 rounded-lg bg-warm-bg px-3 py-2 text-xs text-warm-ink">{{ $errors->first() }}</p>
        @endif
    </div>

    @if ($bestSellers->isNotEmpty())
        <section class="px-4">
            <h2 class="text-[15px] font-bold">Terlaris</h2>
            <div class="mt-2 flex gap-3 overflow-x-auto pb-2">
                @foreach ($bestSellers as $menu)
                    <x-menu.best-seller-card :menu="$menu" :disabled="! $open" />
                @endforeach
            </div>
        </section>
    @endif

    @forelse ($sections as $section)
        <section class="px-4 pt-3">
            <h2 class="text-[15px] font-bold">{{ $section['label'] }}</h2>
            @foreach ($section['menus'] as $menu)
                <x-menu.row :menu="$menu" :disabled="! $open" />
            @endforeach
        </section>
    @empty
        <x-ui.empty-state title="Belum ada menu" />
    @endforelse
@endsection

@section('bottom')
    <x-order.cart-sheet :umkm="$umkm" :menus="$umkm->menus" :disabled="! $open" />
@endsection
