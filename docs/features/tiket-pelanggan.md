# Fitur: Tiket pelanggan

## Definisi
Setelah memesan, pelanggan melihat satu halaman yang berubah mengikuti status: menunggu konfirmasi kasir, dimasak (tiket dengan nomor antrean dan estimasi),
siap diambil, atau dibatalkan. Halaman "Tiket saya" mendaftar pesanan aktif dan riwayat milik tamu itu.

## Pemilik
Logika: Haziq. Tampilan: Bintang (branch `feature/tiket-pelanggan`).

## Layar desain
04 Menunggu konfirmasi, 04b Belum dikonfirmasi, 05 Tiket, 06 Siap diambil, 09 Dibatalkan, 05b dan 05c Tiket saya.

Acuan tampilan adalah gambar desain yang dibagikan Haziq; AI tidak bisa membuka tautannya, jadi tempelkan tangkapan layarnya ke AI bila perlu mencocokkan tampilan. Warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9.

## Rute
| Rute | Nama | Controller |
|---|---|---|
| `GET /pesanan/{order:ulid}` | `order.show` | `Customer\OrderController@show` |
| `GET /pesanan/{order:ulid}/status` | `order.status` | `Customer\OrderController@status` (JSON) |
| `POST /pesanan/{order:ulid}/batal` | `order.cancel` | `Customer\OrderController@cancel` |
| `GET /tiket?tab=aktif\|riwayat` | `tickets.index` | `Customer\TicketController@index` |

## Data yang tersedia
- Komponen pembungkus `x-order.live`: menyimpan payload status di variabel Alpine `order` dan memperbaruinya otomatis (polling).
- Bentuk `order`: `ulid`, `status`, `status_label`, `payment_code`, `queue_code`, `ahead_count`, `estimate_minutes`, `total`, `timeline[]`, `updated_at`.
- `$order` (model) dengan `items`, `umkm`; `$order->queueCode`; `$order->status->label()`.
- `tickets.index` menerima `$active` dan `$history` (koleksi pesanan milik `guest_token` cookie).
- Partial per status di `resources/views/customer/order/partials/`: `waiting`, `cooking`, `ready`, `cancelled`, `done`.
- Komponen: `x-order.ticket`, `x-order.timeline`, `x-order.summary`, `x-ui.top-bar`, `x-ui.empty-state`.

## File milik fitur ini
- `resources/views/customer/order/show.blade.php` dan `resources/views/customer/order/partials/*`
- `resources/views/customer/tickets/*`
- `resources/views/components/order/{ticket,timeline,summary}.blade.php`

(Controller dan `x-order.live` dimiliki Haziq. Pemilik tampilan tidak mengubahnya.)

## Kriteria selesai
- [ ] 04: kode bayar besar, instruksi "tunjukkan ke kasir", teks "menutup halaman tidak membatalkan pesanan"
- [ ] 05: tiket berwarna dengan nomor antrean, estimasi, timeline berjam, kartu warung, rincian pesanan
- [ ] 06: tiket "Siap diambil" dengan instruksi tunjukkan di konter
- [ ] Layar batal: alasan pembatalan dan tombol pesan ulang atau cari warung lain
- [ ] Halaman berubah otomatis saat status berubah, tanpa muat ulang
- [ ] Tiket saya: tab Aktif dan Riwayat, kosong ditangani dengan `x-ui.empty-state`
- [ ] Tidak ada ruang kosong lebih dari 80 px pada layar 04, 05, 06
- [ ] Tampilan sama dengan gambar desain pada lebar 390 px

## Tes wajib
- [ ] `Feature/OrderStatusPayloadTest`: bentuk JSON `order.status` sesuai kontrak
- [ ] `Feature/OrderShowTest`: halaman menampilkan partial yang benar untuk tiap status

## Di luar cakupan
Realtime WebSocket (Tugas 2), detail tiket dari daftar, perubahan skema.
