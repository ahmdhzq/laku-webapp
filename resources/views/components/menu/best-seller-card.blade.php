@props(['menu', 'disabled' => false])

<div {{ $attributes->class('w-36 shrink-0') }}>
    <x-ui.photo :path="$menu->photo_path" :alt="$menu->name" @class(['h-28 w-36', 'opacity-40 grayscale' => ! $menu->is_available]) />
    <p class="mt-1 truncate text-[15px] font-bold">{{ $menu->name }}</p>
    <p class="text-xs">
        <x-ui.price :amount="$menu->price" />
        @unless ($menu->is_available)
            <x-ui.badge tone="muted">Habis</x-ui.badge>
        @endunless
    </p>
    <x-menu.stepper :menu="$menu" :disabled="$disabled" class="mt-1" />
</div>
