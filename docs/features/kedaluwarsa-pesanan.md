# Fitur: Kedaluwarsa pesanan

## Definisi
Pesanan yang tidak dibayar di kasir dalam batas waktu dibatalkan otomatis supaya daftar kasir tidak menumpuk.

## Pemilik
Haziq (boilerplate, branch `main`).

## Rute
Tidak ada. Berjalan sebagai command terjadwal.

## Data yang tersedia
- `config('laku.pending_expiry_minutes')` (default 30).
- Action `CancelOrder` dengan `cancelled_by = 'system'` dan alasan "Tidak dibayar di kasir".

## File milik fitur ini
- `app/Console/Commands/ExpirePendingOrders.php` (jadwal tiap 5 menit di `routes/console.php`)
- `tests/Feature/ExpirePendingOrdersTest.php`

## Kriteria selesai
- [ ] Pesanan `menunggu_konfirmasi` lebih tua dari batas dibatalkan lewat `CancelOrder`
- [ ] Pesanan yang sudah dimasak atau lebih lanjut tidak tersentuh
- [ ] Log status mencatat pembatalan sistem
- [ ] Command terdaftar di jadwal

## Tes wajib
- [ ] `Feature/ExpirePendingOrdersTest`: pesanan lama dibatalkan, pesanan baru dan pesanan dimasak tidak

## Di luar cakupan
Notifikasi ke pelanggan, pengaturan batas per warung.
