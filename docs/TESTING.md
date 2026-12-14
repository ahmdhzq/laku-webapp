# LAKU - Pengujian

Dua jenis pengujian: **otomatis** (Pest, dijalankan CI) dan **manual** (dicatat di tabel bawah).
Untuk UTS, hasil yang belum berhasil wajib dicatat jujur di bagian akhir.

## 1. Pengujian otomatis

Jalankan: `composer test`. Basis data tes: SQLite memori.

| Tes | Isi | Pemilik | Lulus |
|---|---|---|---|
| `Unit/QueueEstimationServiceTest` | 0, 1, 3 pesanan di depan; hanya status dimasak dihitung; warung lain tidak ikut | Haziq | - [ ] |
| `Unit/OrderStatusTest` | transisi sah dan tidak sah | Haziq | - [ ] |
| `Unit/PaymentCodeGeneratorTest` | kode unik per warung per hari | Haziq | - [ ] |
| `Feature/OrderFlowTest` | pesan → konfirmasi → nomor `A-001` → estimasi → siap → selesai | Haziq | - [ ] |
| `Feature/ExpirePendingOrdersTest` | pesanan kedaluwarsa dibatalkan sistem | Haziq | - [ ] |
| `Feature/KasirFlowTest` | konfirmasi memberi nomor antrean dan mengubah status | Irsyad | - [ ] |
| `Feature/TenantIsolationTest` | kasir warung A mendapat 403 pada pesanan warung B | Irsyad | - [ ] |
| `Feature/PlaceOrderValidationTest` | menu habis, warung tutup, menu warung lain, harga dimanipulasi | Haziq | - [ ] |
| `Architecture/ArchTest` | controller tidak memakai `DB::`, Actions dipanggil dari controller atau command saja | Haziq | - [ ] |
| `Feature/QueueConcurrencyTest` (grup `mysql`) | dua konfirmasi bersamaan tidak menghasilkan nomor ganda | Haziq | - [ ] |

## 2. Pengujian manual

Data: hasil `php artisan migrate:fresh --seed`. Perangkat: HP atau browser. Cek tampilan di lebar 390 px dan 1440 px.
Isi kolom "Hasil aktual" dan "Lulus" setelah menjalankan. Jangan memperlihatkan kata sandi atau token di tangkapan layar.

Semua uji manual dan bukti UTS memakai MySQL.

### Tiga uji dari proposal (Bagian H)

| Uji proposal | Skenario manual |
|---|---|
| (1) Pemesanan | MT-02 (keranjang), MT-04 (kirim pesanan), MT-05 dan MT-06 (diterima dan dikonfirmasi kasir) |
| (2) Estimasi dengan 3 pesanan bersamaan, beban dapur berbeda | MT-15; MT-07 sebagai pendukung |
| (3) Status berubah otomatis tanpa muat ulang | MT-06 (menjadi `A-001`) dan MT-09 (menjadi "Siap diambil") |

"Beban dapur" berarti jumlah pesanan yang sedang dimasak di depan suatu pesanan (0, 1, dan 2). Jumlah porsi tidak
ikut dihitung.

### Skenario


**Merekam demo:** jam aman **10.00 sampai 20.45 WIB**. Kelima warung data contoh buka pada 10.00–21.00 setiap hari;
di luar jam itu sebagian atau semua warung tidak menerima pesanan. Jam ini berubah bila data seed mengubah jam buka.

| ID | Skenario | Langkah | Hasil yang diharapkan | Hasil aktual | Lulus |
|---|---|---|---|---|---|
| MT-01 | Daftar warung | Buka `/` | 5 warung tampil dengan jumlah antrean dan jam buka | | - [ ] |
| MT-02 | Keranjang | Buka warung, tambah 2 menu, ubah jumlah | Total di bar pesan sesuai harga × jumlah | | - [ ] |
| MT-03 | Menu habis | Coba tambah menu bertanda Habis | Tidak bisa ditambahkan | | - [ ] |
| MT-04 | Kirim pesanan | Tekan "Kirim ke kasir" | Muncul halaman dengan kode bayar `P-xxxx` | | - [ ] |
| MT-05 | Login kasir | Masuk dengan akun kasir warung itu | Melihat pesanan yang menunggu | | - [ ] |
| MT-06 | Konfirmasi | Kasir menekan "Konfirmasi pembayaran" | Tiket pelanggan menampilkan `A-001` dalam ≤ 10 detik tanpa muat ulang | | - [ ] |
| MT-07 | Estimasi | Buat 2 pesanan dimasak lalu pesanan ke-3 dikonfirmasi | Estimasi = (jumlah di depan + 1) × rata-rata menit | | - [ ] |
| MT-08 | Isolasi warung | Login kasir warung A | Pesanan warung B tidak terlihat dan tidak bisa diubah | | - [ ] |
| MT-09 | Siap diambil | Kasir menekan "Siap" | Tiket pelanggan berubah ke "Siap diambil" | | - [ ] |
| MT-10 | Batal oleh pelanggan | Batalkan saat menunggu konfirmasi | Status "Dibatalkan" | | - [ ] |
| MT-11 | Kedaluwarsa | Buat pesanan dan biarkan belum dikonfirmasi. Di `php artisan tinker` jalankan `App\Models\Order::latest('id')->first()->update(['placed_at' => now()->subMinutes(31)]);`, ketik `exit`, lalu jalankan `php artisan orders:expire-pending` | Pesanan dibatalkan sistem | | - [ ] |
| MT-12 | Warung tutup | Ubah jam buka warung jadi lewat, buka halaman warung | Tombol pesan nonaktif atau ditolak | | - [ ] |
| MT-13 | Harga dimanipulasi | Ubah harga di DevTools sebelum kirim | Total di server tetap harga database | | - [ ] |
| MT-14 | Layar kecil | Buka semua layar pelanggan di lebar 390 px | Tidak ada teks atau tombol terpotong | | - [ ] |
| MT-15 | Estimasi 3 pesanan bersamaan | Antrean Warung Bu Sari kosong (rata-rata 6 menit). Buat 3 pesanan berisi 1, 3, dan 5 porsi, konfirmasi berurutan, lalu tandai pesanan pertama "Siap" | Perkiraan ±6, ±12, ±18 menit. Setelah yang pertama siap, dua lainnya menjadi ±6 dan ±12 tanpa muat ulang | | - [ ] |

## 3. Hasil yang belum berhasil (wajib diisi jujur)

| Tanggal | Skenario / tes | Apa yang terjadi | Penyebab sementara | Rencana |
|---|---|---|---|---|
| | | | | |

Contoh yang boleh dilaporkan: pembaruan tiket masih memakai polling (bukan realtime), papan dapur masih statis, foto menu masih contoh.
