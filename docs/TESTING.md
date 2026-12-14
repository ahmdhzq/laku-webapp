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

Teks proposal dan definisi beban dapur ada di [PROJECT.md](PROJECT.md#9-acuan-proposal). Di aplikasi saat ini,
konfirmasi dilakukan kasir, dan tombol "Siap" ada di halaman kasir karena layar dapur masih statis. Proposal
menyebut staf dapur untuk uji 3, jadi tulis hal ini apa adanya saat melaporkan hasil.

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
| MT-15 | Estimasi 3 pesanan pada beban dapur berbeda | Ikuti **Rincian MT-15** di bawah tabel: tiga pesanan dikonfirmasi saat 0, 2, dan 4 pesanan sedang dimasak | Nomor berurutan A-001, A-003, A-005 dengan perkiraan ±6, ±18, ±30 menit | | - [ ] |

### Rincian MT-15

**Persiapan.** Antrean Warung Bu Sari harus kosong. `php artisan migrate:fresh --seed` mengosongkannya (menghapus semua
data di laptopmu). Rata-rata menit warung ini 6.

**Langkah.** Tiap pesanan dibuat dari halaman warung, lalu langsung dikonfirmasi di layar kasir, berurutan:

1. **Pesanan A** (dapur kosong).
2. Satu pesanan pengisi.
3. **Pesanan B** (2 pesanan sedang dimasak di depannya).
4. Satu pesanan pengisi lagi.
5. **Pesanan C** (4 pesanan sedang dimasak di depannya).

Buka tiket A, B, dan C di tiga tab.

**Hasil yang diharapkan:** urutan nomor sesuai urutan konfirmasi, dan perkiraan = (dimasak di depan + 1) × 6.

| Pesanan | Dimasak di depan | Nomor | Perkiraan | Setelah A ditandai "Siap" |
|---|---|---|---|---|
| A | 0 | A-001 | ±6 menit | Siap diambil |
| B | 2 | A-003 | ±18 menit | ±12 menit |
| C | 4 | A-005 | ±30 menit | ±24 menit |

**Cara membuktikan** (tangkapan layar, simpan di luar repo, tanpa kata sandi):

1. Tiket A, B, dan C sebelum ada yang siap: terlihat nomor, perkiraan, dan "… pesanan di depanmu".
2. Data pesanan: jalankan `php artisan tinker`, tempel baris di bawah, lalu ambil tangkapan hasilnya.
3. Tandai A "Siap", jangan muat ulang, tunggu sekitar 10 detik, lalu ambil tiket B dan C lagi.

```php
App\Models\Order::whereNotNull('queue_number')->orderBy('queue_number')->get()->map(fn ($o) => $o->queue_number.' '.$o->payment_code.' '.$o->status->value.' '.$o->confirmed_at->format('H:i:s'))->all();
```

Layar kasir belum jadi? Tulis "belum bisa diuji" di kolom Hasil aktual.

## 3. Hasil yang belum berhasil (wajib diisi jujur)

| Tanggal | Skenario / tes | Apa yang terjadi | Penyebab sementara | Rencana |
|---|---|---|---|---|
| | | | | |

Contoh yang boleh dilaporkan: pembaruan tiket masih memakai polling (bukan realtime), papan dapur masih statis, foto menu masih contoh.
