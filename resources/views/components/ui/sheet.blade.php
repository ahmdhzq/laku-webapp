@props(['model', 'title'])

{{-- Bottom sheet di ponsel; panel biasa yang selalu tampil di lg ke atas.
    `model` = nama variabel boolean Alpine di komponen induk. --}}
<div x-show="{{ $model }}" x-cloak x-on:keydown.escape.window="{{ $model }} = false" class="fixed inset-0 z-20 lg:static lg:z-auto lg:block!">
    <div class="absolute inset-0 bg-ink/50 lg:hidden" x-on:click="{{ $model }} = false"></div>
    <div role="dialog" aria-modal="true" x-bind:aria-modal="! window.matchMedia('(min-width: 1024px)').matches" aria-label="{{ $title }}"
        class="absolute inset-x-0 bottom-0 mx-auto flex max-h-[85dvh] max-w-[430px] flex-col rounded-t-2xl bg-white lg:static lg:max-h-[calc(100dvh-5.5rem)] lg:max-w-none lg:rounded-xl lg:border lg:border-line">
        <div class="flex min-h-14 items-center justify-between border-b border-line px-4">
            <h2 class="text-[15px] font-bold">{{ $title }}</h2>
            <button type="button" x-on:click="{{ $model }} = false" class="min-h-11 px-2 text-xs font-semibold text-muted lg:hidden">Tutup</button>
        </div>
        <div class="overflow-y-auto p-4">{{ $slot }}</div>
    </div>
</div>
