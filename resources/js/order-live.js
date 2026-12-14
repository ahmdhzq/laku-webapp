import { subscribeOrder } from './realtime';

/**
 * Data Alpine untuk x-order.live: variabel `order` selalu berisi payload status terbaru.
 * Saat status berganti, isi komponen diambil ulang dari server (partial per status),
 * tanpa memuat ulang halaman.
 */
export default function registerOrderLive(Alpine) {
    Alpine.data('orderLive', (initial) => ({
        order: initial,
        stop: null,
        renderedStatus: initial.status,

        init() {
            if (!['selesai', 'dibatalkan'].includes(this.order.status)) {
                this.stop = subscribeOrder(this.order.ulid, (payload) => this.render(payload));
            }
        },

        destroy() {
            this.stop?.();
        },

        async render(payload) {
            this.order = payload;

            if (payload.status === this.renderedStatus) {
                return;
            }

            const response = await fetch(window.location.href, { cache: 'no-store' });

            if (!response.ok) {
                window.location.reload();

                return;
            }

            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const fresh = page.querySelector('[data-order-live]');

            if (!fresh) {
                window.location.reload();

                return;
            }

            this.$root.innerHTML = fresh.innerHTML;
            this.renderedStatus = payload.status;
        },
    }));
}
