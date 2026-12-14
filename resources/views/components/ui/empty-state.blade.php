@props(['title', 'message' => null])

<div {{ $attributes->class('px-6 py-12 text-center') }}>
    <p class="text-[15px] font-bold">{{ $title }}</p>
    @if ($message)
        <p class="mt-1 text-xs text-muted">{{ $message }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-4 flex justify-center gap-2">{{ $slot }}</div>
    @endif
</div>
