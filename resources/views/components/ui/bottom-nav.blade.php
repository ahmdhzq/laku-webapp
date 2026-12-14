@props(['active' => 'home', 'desktop' => false])

{{-- $activeOrders diisi ActiveOrdersComposer. --}}
@if ($desktop)
{{-- Navbar atas untuk layar lg ke atas. --}}
<nav class="sticky top-0 z-30 hidden border-b border-line bg-white lg:block" aria-label="Menu utama">
    <div class="mx-auto flex h-14 max-w-6xl items-center justify-between px-4">
        <a href="{{ route('home') }}" class="text-base font-bold text-primary">LAKU</a>
        <div class="flex h-full items-center gap-8">
            <a href="{{ route('home') }}" @class(['flex h-full items-center text-sm font-semibold', 'text-primary' => $active === 'home', 'text-muted' => $active !== 'home'])
                @if ($active === 'home') aria-current="page" @endif>
                Beranda
            </a>
            <a href="{{ route('tickets.index') }}" @class(['flex h-full items-center gap-1 text-sm font-semibold', 'text-primary' => $active === 'tickets', 'text-muted' => $active !== 'tickets'])
                @if ($active === 'tickets') aria-current="page" @endif>
                Tiket saya
                @if ($activeOrders->isNotEmpty())
                    <span class="min-w-5 rounded-full bg-primary px-1.5 text-center text-xs text-white">{{ $activeOrders->count() }}</span>
                @endif
            </a>
        </div>
    </div>
</nav>
@else
<nav class="sticky bottom-0 z-10 grid grid-cols-2 border-t border-line bg-white lg:hidden" aria-label="Menu utama">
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
@endif
