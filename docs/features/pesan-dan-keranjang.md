# Fitur: Pesan dan keranjang

## Definisi
Pelanggan menambah menu ke keranjang, melihat ringkasan pesanan, lalu mengirim pesanan ke kasir dan mendapat kode bayar.

## Pemilik
Logika dan JavaScript: Haziq. Gaya bottom sheet dan bar pesan: Jendriadi (di branch `feature/pesan-dan-keranjang`).

## Layar desain
03c Ringkasan pesanan (bottom sheet) dan bar pesan hitam/hijau di layar 03 Menu warung.

Acuan tampilan adalah gambar desain yang dibagikan Haziq; AI tidak bisa membuka tautannya, jadi tempelkan tangkapan layarnya ke AI bila perlu mencocokkan tampilan. Warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9.

## Rute
| Rute | Nama | Controller |
|---|---|---|
| `POST /w/{umkm:slug}/pesan` | `order.store` | `Customer\OrderController@store` |

## Data yang tersedia
- Store Alpine `cart` (`resources/js/cart.js`): `items`, `add(menu)`, `remove(id)`, `qty(id)`, `total`, `count`, tersimpan di `localStorage` kunci `laku.cart.{slug}`.
- Komponen `x-order.cart-sheet`: bottom sheet ringkasan lengkap dengan form yang mengirim `items[]` ke `order.store`.
- `StoreOrderRequest` memvalidasi `items.*.menu_id`, `items.*.qty`, `note`. `PlaceOrder` menghitung ulang harga dari database.
- Setelah sukses: redirect ke `order.show` dengan ULID pesanan baru.

## File milik fitur ini
- `resources/js/cart.js`
- `resources/views/components/order/cart-sheet.blade.php`
- `resources/views/components/ui/sheet.blade.php` (pemilik tampilan: hanya markup dan kelas Tailwind; props, slot, dan atribut Alpine tidak boleh berubah)
- `app/Http/Controllers/Customer/OrderController.php` (method `store`)
- `app/Http/Requests/StoreOrderRequest.php`

## Kriteria selesai
- [ ] Tombol + menambah menu, stepper mengubah jumlah, jumlah 0 menghapus item
- [ ] Bar pesan menampilkan jumlah dan total yang benar
- [ ] Bottom sheet menampilkan rincian, catatan opsional, total bayar tunai, dan tombol "Kirim ke kasir"
- [ ] Keranjang bertahan saat halaman dimuat ulang dan dikosongkan setelah pesanan terkirim
- [ ] Pesanan tersimpan berstatus `menunggu_konfirmasi` dengan kode bayar unik, pelanggan diarahkan ke tiket
- [ ] Menu habis, warung tutup, atau menu milik warung lain ditolak dengan pesan yang jelas
- [ ] Harga dari klien tidak dipercaya (total dihitung server)
- [ ] Tampil rapi di 390px dan 1440px

## Tes wajib
- [ ] `Feature/PlaceOrderValidationTest`: menu habis, warung tutup, menu warung lain, harga dimanipulasi
- [ ] `Feature/OrderFlowTest`: bagian pemesanan

## Di luar cakupan
Pembayaran online, diskon, ongkir, pengantaran, perubahan skema.
