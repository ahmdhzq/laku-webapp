@props(['title', 'back' => null])

<header {{ $attributes->class('sticky top-0 z-10 flex h-14 items-center gap-3 border-b border-line bg-white px-4') }}>
    @if ($back)
        <a href="{{ $back }}" class="-ml-2 flex size-10 items-center justify-center" aria-label="Kembali">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-5" aria-hidden="true">
                <path d="m15 18-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </a>
    @endif
    <h1 class="min-w-0 flex-1 truncate text-[15px] font-bold">{{ $title }}</h1>
    {{ $slot }}
</header>
