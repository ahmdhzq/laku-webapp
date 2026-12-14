@props(['tone' => 'primary'])

<span {{ $attributes->class([
    'inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold',
    'bg-primary-soft text-primary' => $tone === 'primary',
    'bg-warm-bg text-warm-ink' => $tone === 'warm',
    'bg-danger text-white' => $tone === 'danger',
    'bg-canvas text-muted' => $tone === 'muted',
]) }}>{{ $slot }}</span>
