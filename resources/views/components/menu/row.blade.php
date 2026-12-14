@props(['menu', 'disabled' => false])

<div {{ $attributes->class('flex gap-3 border-b border-dashed border-line py-3') }}>
    <x-ui.photo :path="$menu->photo_path" :alt="$menu->name" @class(['size-20 shrink-0', 'opacity-40 grayscale' => ! $menu->is_available]) />
    <div class="min-w-0 flex-1">
        <div @class(['opacity-50' => ! $menu->is_available])>
            <p class="text-[15px] font-bold">{{ $menu->name }}</p>
            @if ($menu->description)
                <p class="line-clamp-2 text-xs text-muted">{{ $menu->description }}</p>
            @endif
        </div>
        <div class="mt-1 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <x-ui.price :amount="$menu->price" class="text-sm" />
                @unless ($menu->is_available)
                    <x-ui.badge tone="muted">Habis</x-ui.badge>
                @endunless
            </div>
            <x-menu.stepper :menu="$menu" :disabled="$disabled" />
        </div>
    </div>
</div>
