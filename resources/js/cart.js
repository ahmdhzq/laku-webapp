/**
 * Store Alpine `cart`: keranjang per warung, disimpan di localStorage kunci `laku.cart.{slug}`.
 * Harga di sini hanya untuk tampilan; server menghitung ulang dari database.
 */
const MAX_QTY = 50;

const storageKey = (slug) => `laku.cart.${slug}`;

function read(slug) {
    try {
        const items = JSON.parse(localStorage.getItem(storageKey(slug)) ?? '[]');

        return Array.isArray(items) ? items : [];
    } catch {
        return [];
    }
}

export function forgetCart(slug) {
    try {
        localStorage.removeItem(storageKey(slug));
    } catch {
        // Penyimpanan diblokir browser: tidak ada yang perlu dihapus.
    }
}

export default function registerCart(Alpine) {
    Alpine.store('cart', {
        slug: null,
        items: [],

        /**
         * Muat keranjang satu warung. `menus` = menu yang masih tersedia; item lain dibuang
         * dan nama serta harga diperbarui.
         */
        load(slug, menus = []) {
            const available = new Map(menus.map((menu) => [menu.id, menu]));

            this.slug = slug;
            this.items = read(slug)
                .filter((item) => available.has(item.menu_id) && item.qty > 0)
                .map((item) => ({
                    ...item,
                    name: available.get(item.menu_id).name,
                    price: available.get(item.menu_id).price,
                }));
            this.save();
        },

        add(menu) {
            const item = this.items.find((entry) => entry.menu_id === menu.id);

            if (item) {
                item.qty = Math.min(item.qty + 1, MAX_QTY);
            } else {
                this.items.push({ menu_id: menu.id, name: menu.name, price: menu.price, qty: 1, note: '' });
            }

            this.save();
        },

        /** Kurangi satu; jumlah 0 menghapus item. */
        remove(id) {
            const item = this.items.find((entry) => entry.menu_id === id);

            if (!item) {
                return;
            }

            item.qty -= 1;

            if (item.qty <= 0) {
                this.items = this.items.filter((entry) => entry.menu_id !== id);
            }

            this.save();
        },

        qty(id) {
            return this.items.find((entry) => entry.menu_id === id)?.qty ?? 0;
        },

        get total() {
            return this.items.reduce((sum, item) => sum + item.price * item.qty, 0);
        },

        get count() {
            return this.items.reduce((sum, item) => sum + item.qty, 0);
        },

        rupiah(amount) {
            return `Rp${amount.toLocaleString('id-ID')}`;
        },

        save() {
            if (!this.slug) {
                return;
            }

            try {
                localStorage.setItem(storageKey(this.slug), JSON.stringify(this.items));
            } catch {
                // Penyimpanan penuh atau diblokir: keranjang tetap jalan selama halaman terbuka.
            }
        },
    });
}
