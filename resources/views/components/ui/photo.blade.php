@props(['path' => null, 'alt' => ''])

{{-- Foto dari disk publik; tampil gambar cadangan bila photo_path kosong. --}}
@if ($path)
    <img src="{{ asset('storage/'.$path) }}" alt="{{ $alt }}" loading="lazy"
        {{ $attributes->class('rounded-photo object-cover bg-primary-soft') }}>
@else
    <span role="img" aria-label="{{ $alt }}" {{ $attributes->class('rounded-photo flex items-center justify-center bg-primary-soft text-primary') }}>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="size-6" aria-hidden="true">
            <path d="M3 11h18a9 9 0 0 1-18 0Zm6-7c0 2 2 2 2 4m3-4c0 2 2 2 2 4" stroke-linecap="round" />
        </svg>
    </span>
@endif
