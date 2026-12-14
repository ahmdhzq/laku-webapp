# LAKU - Layanan Antrian Kuliner UMKM

Platform web antrean dan pemesanan untuk banyak warung UMKM. Pelanggan memesan dari HP, membayar tunai di kasir,
dan mendapat tiket antrean elektronik.

Baca dulu: [`CLAUDE.md`](CLAUDE.md), [`docs/PROJECT.md`](docs/PROJECT.md),
[`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md), dan [`docs/features/`](docs/features/README.md).

Anggota tim: mulai dari [`docs/PANDUAN-TIM.md`](docs/PANDUAN-TIM.md).

## Prasyarat

- PHP 8.4 atau lebih baru karena Pest 5 (dengan `pdo_mysql` dan `pdo_sqlite`). Cek: `php -v`
- Composer 2
- Node.js 22.12 atau lebih baru (CI memakai 24) dan npm
- MySQL yang sedang berjalan
- Git

Cara mudah: [Laravel Herd](https://herd.laravel.com) untuk PHP, Composer, dan Node; [DBngin](https://dbngin.com) untuk MySQL.

## Menjalankan pertama kali

1. Ambil kode (repo privat: undangannya harus sudah diterima):

   ```bash
   git clone https://github.com/ahmdhzq/laku-webapp.git
   cd laku-webapp
   ```

2. Pasang dependensi dan buat `.env`:

   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   ```

3. Buka `.env`, lalu isi:
   - `SEED_STAFF_PASSWORD`: kata sandi pilihanmu untuk semua akun staf contoh. **Isi sebelum langkah 5.**
     Bila kosong, seeder membuat kata sandi acak yang hanya ditampilkan sekali di konsol.
   - `DB_USERNAME` dan `DB_PASSWORD`: sesuai MySQL di laptopmu (Herd dan DBngin biasanya `root` tanpa kata sandi).

4. Buat basis data kosong bernama `laku`, lewat terminal atau aplikasi seperti TablePlus:

   ```bash
   mysql -u root -e "CREATE DATABASE laku"   # tambahkan -p bila root memakai kata sandi
   ```

5. Buat tabel dan isi data contoh. Perintah ini **menghapus seluruh isi** basis data `laku` lalu mengisinya ulang:

   ```bash
   php artisan migrate:fresh --seed
   ```

6. Jalankan di dua terminal, biarkan keduanya tetap terbuka:

   ```bash
   npm run dev          # terminal 1
   php artisan serve    # terminal 2
   ```

Buka <http://localhost:8000>. Halaman staf ada di `/masuk`.

Akun contoh berbentuk `{owner|kasir|dapur}.{slug-warung}@example.test`, misalnya `kasir.warung-bu-sari@example.test`.

**Jam buka:** warung pada data contoh buka antara 07.00 dan 23.00 (berbeda tiap warung). Di luar jam buka,
pemesanan nonaktif.

Pembatalan otomatis pesanan yang tidak dibayar berjalan lewat penjadwal: `php artisan schedule:work`.

## Pengujian

```bash
composer test   # Pest, SQLite memori
composer lint   # Laravel Pint (periksa saja; perbaiki dengan vendor/bin/pint)
```

Tes konkurensi nomor antrean butuh MySQL dan basis data khusus tes. Tes ini menghapus isi basis data tersebut. Perintah di bawah untuk macOS dan Linux, dan
tidak wajib sebelum membuat PR.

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
