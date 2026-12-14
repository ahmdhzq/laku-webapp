@props(['payload'])

{{-- Menyediakan variabel Alpine `order` (bentuk: docs/features/tiket-pelanggan.md) yang diperbarui otomatis. --}}
<div data-order-live x-data="orderLive({{ \Illuminate\Support\Js::from($payload) }})" {{ $attributes }}>
    {{ $slot }}
</div>
