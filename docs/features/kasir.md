# Fitur: Kasir

## Definisi
Kasir warung melihat pesanan yang menunggu pembayaran, mengonfirmasi pembayaran tunai (memberi nomor antrean),
menandai pesanan siap, menyelesaikan, atau membatalkan. Kasir hanya melihat pesanan warungnya sendiri.

## Pemilik
Irsyad (branch `feature/kasir`). Logika dan tampilan.

## Layar desain
07 Kasir.

Acuan tampilan adalah gambar desain yang dibagikan Haziq; AI tidak bisa membuka tautannya, jadi tempelkan tangkapan layarnya ke AI bila perlu mencocokkan tampilan. Warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9.

## Rute (peran `kasir` atau `owner`)
| Rute | Nama | Method controller |
|---|---|---|
| `GET /kasir` | `kasir.index` | `Staff\KasirController@index` |
| `POST /kasir/pesanan/{order}/konfirmasi` | `kasir.confirm` | `@confirm` |
| `POST /kasir/pesanan/{order}/batal` | `kasir.cancel` | `@cancel` |
| `POST /dapur/pesanan/{order}/siap` | `dapur.ready` | `Staff\DapurController@ready` (tombol "Siap" di halaman kasir memanggil rute ini; dikerjakan di boilerplate) |
| `POST /kasir/pesanan/{order}/selesai` | `kasir.complete` | `@complete` |

## Data yang tersedia
- Pengguna login: `auth()->user()` dengan `role` dan `umkm_id`. Semua query wajib `->forUmkm(auth()->user()->umkm_id)`.
- Query dasar: `Order::forUmkm($id)->where('business_date', today())` dengan `status` `menunggu_konfirmasi` dan `dimasak`, urut `placed_at` atau `queue_number`.
- Action (jangan diubah): `ConfirmPayment`, `MarkOrderReady`, `CompleteOrder`, `CancelOrder`. Masing-masing `handle(Order $order, User $actor, ...)`.
- `OrderPolicy::manage` untuk otorisasi. Gunakan `$this->authorize('manage', $order)`.
- Layout `staff`, komponen `x-ui.button`, `x-ui.badge`.

## File milik fitur ini
- `app/Http/Controllers/Staff/KasirController.php`
- `resources/views/staff/kasir/*`
- `tests/Feature/KasirFlowTest.php`, `tests/Feature/TenantIsolationTest.php`

## Kriteria selesai
- [x] Daftar "Menunggu konfirmasi" menampilkan kode bayar, waktu pesan, item, dan total
- [x] Tombol "Konfirmasi pembayaran" memberi nomor antrean (`A-001`, `A-002`, dst) dan memindahkan pesanan ke daftar "Dimasak"
- [x] Daftar "Dimasak" menampilkan nomor antrean, item, dan tombol "Siap"
- [x] Tombol "Selesai" untuk pesanan siap diambil
- [x] "Batalkan" meminta alasan (wajib untuk pesanan yang sudah dimasak)
- [x] Kasir warung A tidak bisa melihat atau mengubah pesanan warung B (403)
- [ ] Tampilan sama dengan desain 07 (gambar desain berukuran 1280 px); rapi di 390px dan 1440px

## Tes wajib
- [x] `Feature/KasirFlowTest`: konfirmasi memberi nomor antrean, mengubah status, dan mencatat `confirmed_by`
- [x] `Feature/TenantIsolationTest`: kasir warung A mendapat 403 untuk konfirmasi dan batal pesanan warung B

## Di luar cakupan
Login dan logout (boilerplate), migrasi, model, Action, Service, papan dapur, realtime.
