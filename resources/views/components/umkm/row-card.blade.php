@props(['umkm', 'queue', 'distance' => null])

@php($hours = $umkm->hoursFor(now()))

<a href="{{ route('umkm.show', $umkm) }}" {{ $attributes->class('flex gap-3 border-b border-dashed border-line py-3') }}>
    <x-ui.photo :path="$umkm->cover_path" :alt="$umkm->name" class="size-20 shrink-0" />
    <div class="min-w-0 flex-1">
        <p class="truncate text-[15px] font-bold">{{ $umkm->name }}</p>
        <p class="text-xs text-muted">{{ $umkm->category_label }}@if ($distance) · {{ $distance }}@endif</p>
        <p class="text-xs text-muted">
            @if ($hours && ! $hours->is_closed)
                {{ substr($hours->opens_at, 0, 5) }}–{{ substr($hours->closes_at, 0, 5) }}
            @else
                Libur hari ini
            @endif
        </p>
        <p class="mt-1">
            @if ($umkm->isOpenNow())
                <x-ui.badge>Antrean {{ $queue }}</x-ui.badge>
            @else
                <x-ui.badge tone="muted">Tutup</x-ui.badge>
            @endif
        </p>
    </div>
</a>
