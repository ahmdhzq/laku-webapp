@props(['umkm', 'queue', 'wait'])

<a href="{{ route('umkm.show', $umkm) }}" {{ $attributes->class('w-36 shrink-0 lg:w-auto lg:min-w-0') }}>
    <x-ui.photo :path="$umkm->cover_path" :alt="$umkm->name" class="h-24 w-36 lg:h-36 lg:w-full" />
    <p class="mt-1 truncate text-[15px] font-bold">{{ $umkm->name }}</p>
    <p class="text-xs text-muted">Antrean {{ $queue }} · ±{{ $wait }} menit</p>
</a>
