@props(['umkm', 'menus', 'disabled' => false])

{{-- Ponsel: bar pesan + bottom sheet. lg ke atas: panel ringkasan menempel di kolom kanan.
    Harga dihitung ulang di server saat dikirim. --}}
<div x-data="{ open: {{ $errors->any() ? 'true' : 'false' }}, sending: false }"
    x-init="$store.cart.load({{ \Illuminate\Support\Js::from($umkm->slug) }}, {{ \Illuminate\Support\Js::from($menus->where('is_available', true)->map->only(['id', 'name', 'price'])->values()) }})"
    class="sticky bottom-0 z-10 lg:top-14 lg:bottom-auto lg:w-96 lg:shrink-0 lg:py-4 lg:pr-4">
    @if ($disabled)
        <p class="border-t border-line bg-white px-4 py-3 text-center text-sm font-bold text-muted lg:rounded-xl lg:border">Warung sedang tidak menerima pesanan</p>
    @else
        <div x-show="$store.cart.count > 0" x-cloak class="border-t border-line bg-white p-3 lg:hidden">
            <button type="button" x-on:click="open = true"
                class="flex min-h-12 w-full items-center justify-between rounded-xl bg-primary px-4 text-sm font-bold text-white">
                <span><span x-text="$store.cart.count"></span> item · <span x-text="$store.cart.rupiah($store.cart.total)"></span></span>
                <span>Lihat pesanan</span>
            </button>
        </div>

        <x-ui.sheet model="open" title="Ringkasan pesanan">
            @if ($errors->any())
                <ul role="alert" class="mb-3 rounded-lg bg-warm-bg px-3 py-2 text-xs text-warm-ink">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif

            <p x-show="$store.cart.count === 0" x-cloak class="hidden pb-2 text-xs text-muted lg:block">
                Keranjang masih kosong. Tambah menu dengan tombol +.
            </p>

            <form method="POST" action="{{ route('order.store', $umkm) }}" x-on:submit="sending = true">
                @csrf
                <template x-for="(item, index) in $store.cart.items" :key="item.menu_id">
                    <div class="flex items-center justify-between gap-3 border-b border-dashed border-line py-2">
                        <input type="hidden" :name="`items[${index}][menu_id]`" :value="item.menu_id">
                        <input type="hidden" :name="`items[${index}][qty]`" :value="item.qty">
                        <input type="hidden" :name="`items[${index}][note]`" :value="item.note">
                        <div class="min-w-0">
                            <p class="text-[15px] font-bold" x-text="item.name"></p>
                            <p class="text-xs text-muted" x-text="`${item.qty} × ${$store.cart.rupiah(item.price)}`"></p>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <button type="button" x-on:click="$store.cart.remove(item.menu_id)" :aria-label="`Kurangi ${item.name}`"
                                class="flex size-10 items-center justify-center rounded-full border border-primary text-lg font-bold text-primary">−</button>
                            <span class="min-w-5 text-center text-sm font-bold" x-text="item.qty"></span>
                            <button type="button" x-on:click="$store.cart.add({ id: item.menu_id })" :aria-label="`Tambah ${item.name}`"
                                class="flex size-10 items-center justify-center rounded-full bg-primary text-lg font-bold text-white">+</button>
                        </div>
                    </div>
                </template>

                <label class="mt-3 block text-xs font-semibold" for="note">Catatan (opsional)</label>
                <textarea id="note" name="note" rows="2" maxlength="200"
                    class="mt-1 w-full rounded-lg border border-line p-2 text-sm">{{ old('note') }}</textarea>

                <p class="my-3 flex justify-between text-[15px] font-bold">
                    <span>Total bayar tunai</span>
                    <span x-text="$store.cart.rupiah($store.cart.total)"></span>
                </p>

                <x-ui.button type="submit" class="w-full" x-bind:disabled="sending || $store.cart.count === 0">Kirim ke kasir</x-ui.button>
            </form>
        </x-ui.sheet>
    @endif
</div>
