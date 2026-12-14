# Fitur: Dapur

## Definisi
Papan antrean untuk dapur yang menampilkan pesanan yang harus dimasak dan tombol "Siap".
Untuk UTS: **tampilan statis dengan data tiruan**. Versi nyata dan realtime dikerjakan di Tugas 2.

## Pemilik
Bintang (branch `feature/dapur-statis`). Fase 2: logika oleh Haziq dengan Reverb.

## Layar desain
08 Papan dapur.

Acuan tampilan adalah gambar desain yang dibagikan Haziq; AI tidak bisa membuka tautannya, jadi tempelkan tangkapan layarnya ke AI bila perlu mencocokkan tampilan. Warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9.

## Rute
| Rute | Nama | Controller |
|---|---|---|
| `GET /dapur` | `dapur.index` | `Staff\DapurController@index` |

## Data yang tersedia
Untuk UTS tidak ada data nyata. Gunakan array tiruan di dalam view dengan komentar `{{-- DATA TIRUAN: ganti di Fase 2 --}}`.
Bentuk data yang akan dipakai Fase 2: daftar pesanan `dimasak` warung itu dengan `queue_code`, `items`, `placed_at`.
Komponen: layout `staff`, `x-ui.badge`, `x-ui.button`.

## File milik fitur ini
- `resources/views/staff/dapur/*`
- `tests/Feature/DapurPageTest.php`

## Kriteria selesai
- [ ] Papan menampilkan kolom "Dimasak" dan "Siap diambil" dengan kartu pesanan tiruan
- [ ] Kartu memuat nomor antrean, daftar item, dan waktu tunggu
- [ ] Tombol "Siap" tampil (belum berfungsi di UTS) dan jelas bertanda data tiruan di kode
- [ ] Tampilan sama dengan desain 08 (gambar desain berukuran 1280 px); rapi di 390px dan 1440px

## Tes wajib
- [ ] `Feature/DapurPageTest`: halaman `/dapur` hanya bisa dibuka peran `dapur` dan `owner`

## Di luar cakupan
Pembaruan realtime, data nyata, perubahan status dari dapur (Tugas 2).
