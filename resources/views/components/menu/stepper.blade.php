@props(['menu', 'disabled' => false])

@php($item = \Illuminate\Support\Js::from(['id' => $menu->id, 'name' => $menu->name, 'price' => $menu->price]))

<div {{ $attributes->class('flex items-center justify-end gap-2') }} x-data>
    @if ($disabled || ! $menu->is_available)
        <button type="button" disabled aria-label="{{ $menu->name }} tidak bisa ditambahkan"
            class="flex size-10 cursor-not-allowed items-center justify-center rounded-full bg-disabled text-lg font-bold text-white">+</button>
    @else
        <button type="button" x-show="$store.cart.qty({{ $menu->id }}) > 0" x-cloak
            x-on:click="$store.cart.remove({{ $menu->id }})" aria-label="Kurangi {{ $menu->name }}"
            class="flex size-10 items-center justify-center rounded-full border border-primary text-lg font-bold text-primary">−</button>
        <span x-show="$store.cart.qty({{ $menu->id }}) > 0" x-cloak x-text="$store.cart.qty({{ $menu->id }})"
            class="min-w-5 text-center text-sm font-bold" aria-live="polite"></span>
        <button type="button" x-on:click="$store.cart.add({{ $item }})" aria-label="Tambah {{ $menu->name }}"
            class="flex size-10 items-center justify-center rounded-full bg-primary text-lg font-bold text-white">+</button>
    @endif
</div>
