@props(['amount'])

<span {{ $attributes->class('font-bold tabular-nums') }}>{{ \App\Support\Money::format($amount) }}</span>
