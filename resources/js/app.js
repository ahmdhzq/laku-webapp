import Alpine from 'alpinejs';

import registerCart, { forgetCart } from './cart';
import registerOrderLive from './order-live';
import { subscribeOrder, subscribeUmkmOrders } from './realtime';

// Setelah pesanan terkirim, server meminta keranjang warung itu dikosongkan.
const submittedCart = document.querySelector('meta[name="clear-cart"]')?.content;

if (submittedCart) {
    forgetCart(submittedCart);
}

registerCart(Alpine);
registerOrderLive(Alpine);

window.Alpine = Alpine;
window.laku = { subscribeOrder, subscribeUmkmOrders };

Alpine.start();
