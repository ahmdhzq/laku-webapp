@props(['active' => false])

<span {{ $attributes->class([
    'inline-flex min-h-8 shrink-0 items-center rounded-full border px-3 text-xs font-semibold',
    'border-primary bg-primary-soft text-primary' => $active,
    'border-line bg-white text-ink' => ! $active,
]) }}>{{ $slot }}</span>
