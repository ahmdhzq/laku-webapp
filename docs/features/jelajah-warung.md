# Fitur: Jelajah warung

## Definisi
Pelanggan melihat daftar warung (dengan antrean dan jam buka), membuka satu warung, dan melihat menunya.
Meliputi landing, Beranda, dan halaman menu warung.

## Pemilik
Logika: Haziq. Tampilan: Jendriadi (branch `feature/jelajah-warung`).

## Layar desain
01 Landing, 02 Beranda, 03 Menu warung.

Acuan tampilan adalah gambar desain yang dibagikan Haziq; AI tidak bisa membuka tautannya, jadi tempelkan tangkapan layarnya ke AI bila perlu mencocokkan tampilan. Warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9.

## Rute
| Rute                 | Nama        | Controller                     |
| -------------------- | ----------- | ------------------------------ |
| `GET /welcome`       | `landing`   | `Customer\LandingController`   |
| `GET /`              | `home`      | `Customer\HomeController`      |
| `GET /w/{umkm:slug}` | `umkm.show` | `Customer\UmkmController@show` |

## Data yang tersedia
- `Umkm::query()->active()->get()`; `Umkm::isOpenNow()`; `QueueEstimationService::currentQueue($umkm)` dan `waitMinutes($umkm)`.
- `Geo::distanceMeters(...)` dengan titik asal dari `config('laku.default_origin')`.
- Menu: `$umkm->menus` dikelompokkan per `category`, `is_best_seller` untuk strip "Terlaris", `is_available=false` untuk "Habis".
- Jam buka hari ini dan semua hari: `$umkm->openingHours`.
- Komponen Blade: `x-ui.top-bar`, `x-ui.bottom-nav`, `x-ui.chip`, `x-ui.badge`, `x-umkm.row-card`, `x-umkm.strip-card`, `x-menu.row`, `x-menu.best-seller-card`, `x-order.status-bar`.
- Keranjang: store Alpine `cart` (lihat fitur Pesan dan keranjang).

## File milik fitur ini
- `app/Http/Controllers/Customer/{LandingController,HomeController,UmkmController}.php`
- `resources/views/customer/landing/*`, `resources/views/customer/home/*`, `resources/views/customer/umkm/*`
- `resources/views/components/umkm/*`, `resources/views/components/menu/*`

## Kriteria selesai
- [ ] Landing menampilkan tombol "Cari warung" ke `home`
- [ ] Beranda menampilkan strip "Antrean tersepi", kategori, dan daftar semua warung (foto, nama, kategori, jam, jarak, antrean)
- [ ] Bar pesanan aktif muncul di Beranda bila ada pesanan aktif milik tamu itu
- [ ] Halaman warung menampilkan cover, nama, kartu info (antrean dan estimasi), "Terlaris", dan menu berbentuk baris per kategori
- [ ] Menu habis tampil redup dengan label "Habis" dan tombol tambah nonaktif
- [ ] Tampilan sama dengan gambar desain pada lebar 390 px, tanpa teks terpotong
- [ ] Tidak ada query di file Blade
- [ ] Tampil rapi di 390px dan 1440px

## Tes wajib
- [ ] `Feature/HomePageTest`: Beranda menampilkan warung aktif dan menyembunyikan warung tidak aktif
- [ ] `Feature/UmkmShowTest`: halaman warung menampilkan menu dan menandai menu habis

## Di luar cakupan
Pencarian, filter, pemilih lokasi, info warung (Fase 2), perubahan model atau skema.
