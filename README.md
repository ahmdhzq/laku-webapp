# LAKU - Layanan Antrian Kuliner UMKM

Platform web antrean dan pemesanan untuk banyak warung UMKM. Pelanggan memesan dari HP, membayar tunai di kasir,
dan mendapat tiket antrean elektronik.

Baca dulu: [`CLAUDE.md`](CLAUDE.md), [`docs/PROJECT.md`](docs/PROJECT.md),
[`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md), dan [`docs/features/`](docs/features/README.md).

## Prasyarat

- PHP 8.4 atau lebih baru karena Pest 5 (dengan `pdo_mysql` dan `pdo_sqlite`)
- Composer 2
- Node.js 22.12 atau lebih baru (CI memakai 24) dan npm
- MySQL, dengan basis data kosong bernama `laku`

## Menjalankan

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
mysql -u root -e "CREATE DATABASE laku"   # sesuaikan DB_USERNAME dan DB_PASSWORD di .env
php artisan migrate --seed
npm run dev          # terminal 1
php artisan serve    # terminal 2
```

Buka <http://localhost:8000>. Halaman staf ada di `/masuk`.

Akun contoh berbentuk `{owner|kasir|dapur}.{slug-warung}@example.test`, misalnya `kasir.warung-bu-sari@example.test`.

**Kata sandi akun staf:** `SEED_STAFF_PASSWORD` harus diisi di `.env` sebelum `php artisan migrate:fresh --seed`
(perintah itu menghapus seluruh isi basis data lalu mengisinya ulang). Bila kosong, seeder membuat kata sandi acak
yang hanya ditampilkan sekali di konsol.

**Jam buka:** warung pada data contoh buka antara 07.00 dan 23.00 (berbeda tiap warung). Di luar jam buka,
pemesanan nonaktif.

Pembatalan otomatis pesanan yang tidak dibayar berjalan lewat penjadwal: `php artisan schedule:work`.

## Pengujian

```bash
composer test   # Pest, SQLite memori
composer lint   # Laravel Pint (periksa saja; perbaiki dengan vendor/bin/pint)
```

Tes konkurensi nomor antrean butuh MySQL dan basis data khusus tes. Tes ini menghapus isi basis data tersebut.

```bash
mysql -u root -e "CREATE DATABASE laku_test"
DB_CONNECTION=mysql DB_DATABASE=laku_test vendor/bin/pest --group=mysql
```

## Daftar rute

| Metode dan alamat | Nama | Keterangan |
|---|---|---|
| `GET /welcome` | `landing` | Landing |
| `GET /` | `home` | Beranda |
| `GET /w/{umkm:slug}` | `umkm.show` | Menu warung |
| `POST /w/{umkm:slug}/pesan` | `order.store` | Kirim pesanan (10/menit) |
| `GET /pesanan/{order:ulid}` | `order.show` | Tiket pesanan |
| `GET /pesanan/{order:ulid}/status` | `order.status` | Status (JSON) |
| `POST /pesanan/{order:ulid}/batal` | `order.cancel` | Batalkan saat menunggu |
| `GET /tiket?tab=aktif\|riwayat` | `tickets.index` | Tiket saya |
| `GET /masuk`, `POST /masuk`, `POST /keluar` | `login`, `login.store`, `logout` | Autentikasi staf (5/menit) |
| `GET /kasir` | `kasir.index` | Kasir (kerangka) |
| `POST /kasir/pesanan/{order}/konfirmasi` | `kasir.confirm` | Kerangka |
| `POST /kasir/pesanan/{order}/batal` | `kasir.cancel` | Kerangka |
| `POST /kasir/pesanan/{order}/selesai` | `kasir.complete` | Kerangka |
| `GET /dapur` | `dapur.index` | Papan dapur (kerangka) |
| `POST /dapur/pesanan/{order}/siap` | `dapur.ready` | Tandai siap (berfungsi) |
| `resource /owner/menu`, `POST /owner/menu/{menu}/toggle` | `owner.menu.*` | Fase 2 (501) |
| `GET/PUT /owner/jam-buka` | `owner.hours.edit/update` | Fase 2 (501) |
| `GET/PUT /owner/pengaturan` | `owner.settings.edit/update` | Fase 2 (501) |
| `GET/POST/DELETE /owner/staf` | `owner.staff.*` | Fase 2 (501) |
| `GET /cari?q=` | `search` | Fase 2 (501) |
| `GET /scan` | `scan` | Fase 3 (501) |
| `resource /admin/warung` | `admin.umkm.*` | Fase 3 (501) |
