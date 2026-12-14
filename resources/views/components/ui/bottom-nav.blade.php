@props(['active' => 'home'])

{{-- $activeOrders diisi ActiveOrdersComposer. --}}
<nav class="sticky bottom-0 z-10 grid grid-cols-2 border-t border-line bg-white" aria-label="Menu utama">
    <a href="{{ route('home') }}" @class(['flex min-h-14 flex-col items-center justify-center text-xs font-semibold', 'text-primary' => $active === 'home', 'text-muted' => $active !== 'home'])
        @if ($active === 'home') aria-current="page" @endif>
        Beranda
    </a>
    <a href="{{ route('tickets.index') }}" @class(['flex min-h-14 items-center justify-center gap-1 text-xs font-semibold', 'text-primary' => $active === 'tickets', 'text-muted' => $active !== 'tickets'])
        @if ($active === 'tickets') aria-current="page" @endif>
        Tiket saya
        @if ($activeOrders->isNotEmpty())
            <span class="min-w-5 rounded-full bg-primary px-1.5 text-center text-xs text-white">{{ $activeOrders->count() }}</span>
        @endif
    </a>
</nav>
