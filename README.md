<h1 align="center">LAKU</h1>
<p align="center"><b>Layanan Antrian Kuliner UMKM</b><br>Nikmati kuliner bebas antrean.</p>

<p align="center">
  <a href="https://github.com/ahmdhzq/laku-webapp/actions/workflows/ci.yml"><img src="https://github.com/ahmdhzq/laku-webapp/actions/workflows/ci.yml/badge.svg" alt="Status CI"></a>
  <img src="https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white" alt="PHP 8.4">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white" alt="MySQL 8">
</p>

LAKU adalah platform web antrean dan pemesanan untuk banyak warung UMKM sekaligus. Pelanggan membuka daftar warung dari
HP, memilih menu, mengirim pesanan, lalu membayar tunai di kasir. Sistem memberi **tiket antrean elektronik** dengan
nomor urut dan perkiraan waktu tunggu yang diperbarui otomatis. Tidak perlu memasang aplikasi dan tidak perlu membuat akun.

## Fitur

- **Banyak warung dalam satu platform.** Beranda menampilkan jam buka, jarak, dan jumlah antrean tiap warung; halaman
  warung menampilkan menu per kategori, menu terlaris, dan penanda menu habis.
- **Pesan tanpa akun.** Pelanggan dikenali lewat cookie. Keranjang tersimpan di perangkat, dan harga selalu dihitung ulang
  di server sehingga tidak bisa dimanipulasi dari browser.
- **Tiket antrean elektronik.** Nomor antrean per warung per hari (contoh `A-012`), perkiraan waktu tunggu, dan linimasa
  status. Halaman berubah otomatis tanpa muat ulang saat kasir mengubah status pesanan.
- **Pembayaran tunai di kasir.** Pesanan baru mendapat kode bayar unik (contoh `P-4821`) yang ditunjukkan ke kasir.
- **Perkiraan waktu tunggu yang transparan.** `(jumlah pesanan yang sedang dimasak di depan + 1) × rata-rata menit per pesanan warung`.
- **Pembatalan otomatis.** Pesanan yang tidak dibayar dalam 30 menit dibatalkan oleh penjadwal.
- **Data antarwarung terpisah.** Staf (pemilik, kasir, dapur) hanya dapat melihat dan mengubah pesanan warungnya sendiri,
  ditegakkan oleh kebijakan otorisasi dan diuji otomatis.

## Cara kerja

1. Pelanggan memilih warung dan menu, lalu mengirim pesanan. Status: **menunggu konfirmasi**, dengan kode bayar.
2. Pelanggan menunjukkan kode ke kasir dan membayar tunai.
3. Kasir mengonfirmasi. Sistem memberi **nomor antrean** dan status berubah menjadi **dimasak**.
4. Dapur selesai memasak, status menjadi **siap diambil**.
5. Pelanggan mengambil pesanan di konter, lalu pesanan **selesai**.

## Teknologi

| Lapisan | Pilihan |
|---|---|
| Backend | PHP 8.4, Laravel 13 |
| Basis data | MySQL 8 |
| Tampilan | Blade, Tailwind CSS 4, Alpine.js 3, Vite |
| Tes dan mutu | Pest, Laravel Pint, GitHub Actions |

## Arsitektur singkat

- Controller tipis dan Blade tanpa logika bisnis.
- Setiap perubahan status pesanan hanya lewat kelas di `app/Actions/Orders`: `PlaceOrder`, `ConfirmPayment`,
  `MarkOrderReady`, `CompleteOrder`, `CancelOrder`. Tiap transisi dicatat di log status dan dikunci di tingkat basis data.
- `app/Services` berisi penghitung estimasi, pembuat nomor antrean yang aman terhadap konkurensi, pembuat kode bayar, dan
  pembentuk data status yang sama untuk polling sekarang dan siaran realtime nanti.
- Uang disimpan sebagai bilangan bulat rupiah, zona waktu `Asia/Jakarta`.
- Detail lengkap: [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md).

## Status dan rencana

| Selesai | Sedang dikerjakan | Direncanakan |
|---|---|---|
| Jelajah warung dan menu | Halaman kasir | Papan dapur langsung (Laravel Reverb) |
| Keranjang dan pemesanan | Data contoh dengan foto | Kelola menu, jam buka, dan staf oleh pemilik |
| Tiket antrean dengan pembaruan otomatis | Papan dapur (tampilan statis sudah ada) | Pencarian dan filter, QR warung |
| Login staf berbasis peran | | Uji end-to-end (Playwright) |
| Pembatalan otomatis pesanan | | |

## Mulai cepat

Butuh PHP 8.4, Composer, Node 22.12+, dan MySQL 8 (detail di [Syarat](#syarat)).

```bash
git clone https://github.com/ahmdhzq/laku-webapp.git
cd laku-webapp
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Isi `SEED_STAFF_PASSWORD` dan sambungan MySQL di `.env`, buat basis data `laku`, lalu:

```bash
php artisan migrate:fresh --seed
npm run dev          # terminal 1
php artisan serve    # terminal 2
```

Buka <http://localhost:8000>. Langkah rinci ada di [Menjalankan pertama kali](#menjalankan-pertama-kali).

## Syarat

| Syarat | Cek | Hasil yang diharapkan |
|---|---|---|
| PHP | `php -v` | `PHP 8.4` atau lebih baru |
| Ekstensi PHP | `php -m` | daftar memuat ekstensi di bawah tabel |
| Composer | `composer -V` | `Composer version 2` ke atas |
| Node.js | `node -v` | `v22.12` atau lebih baru (CI memakai 24) |
| npm | `npm -v` | angka versi (ikut terpasang bersama Node) |
| Git | `git --version` | angka versi |
| MySQL atau MariaDB | `mysql --version` | MySQL 8 ke atas, atau MariaDB 10.11 ke atas |

Ketik tiap perintah satu per satu di Terminal (Mac) atau PowerShell (Windows).

**Basis data MySQL** wajib dan harus menyala saat aplikasi dijalankan. `mysql --version` sering
tidak dikenali (misalnya bila memakai DBngin). Itu tidak apa-apa: cek versinya setelah [langkah 5](#5-buat-basis-data-laku)
dengan perintah ini, yang hasilnya angka 8 atau lebih besar (MariaDB: 10.11 atau lebih besar, diikuti kata
`MariaDB`):

```bash
php artisan tinker --execute="echo DB::scalar('select version()');"
```

**Ekstensi PHP** yang dibutuhkan proyek ini (Laravel 13 dan pustaka pendukungnya): `ctype`, `dom`, `fileinfo`,
`filter`, `hash`, `iconv`, `json`, `libxml`, `mbstring`, `openssl`, `pcre`, `phar`, `session`, `SimpleXML`,
`tokenizer`, `xml`, `xmlwriter`, ditambah `pdo_mysql` (aplikasi) dan `pdo_sqlite` (hanya dipakai tes otomatis
`composer test`). `zip` disarankan untuk Composer. Sebagian besar sudah aktif di PHP. Setelah mengambil kode,
`composer check-platform-reqs` menunjukkan bila ada yang kurang.

Belum punya alatnya? Ikuti [panduan memasang alat](docs/PEMASANGAN-ALAT.md) untuk Mac dan Windows.

Sudah punya setup sendiri? Pakai alat apa saja asalkan semua syarat di atas terpenuhi, misalnya Laravel Herd, Laragon,
XAMPP atau MAMP (bila PHP-nya 8.4 atau lebih baru), Homebrew, atau Docker (proyek ini tidak menyertakan Sail). Yang
penting `php -v` di terminal menunjuk ke PHP 8.4, bukan PHP lama yang juga terpasang, dan MySQL atau MariaDB menyala.

## Menjalankan pertama kali

### 1. Ambil kode

```bash
git clone https://github.com/ahmdhzq/laku-webapp.git
```

Lebih suka aplikasi? Di GitHub Desktop pilih **File > Clone repository**, tab **GitHub.com** atau **URL**. Simpan di
folder yang mudah dicari, misalnya Documents (hindari folder OneDrive atau iCloud).

### 2. Buka terminal di folder proyek

Buka Terminal atau PowerShell atau PowerShell, ketik `cd ` (dengan spasi), seret folder `laku-webapp` ke jendela itu,
lalu tekan Enter. Contoh bila folder ada di Documents:

```bash
cd ~/Documents/laku-webapp
```

Untuk memastikan sudah di tempat yang benar, ketik `ls`: harus terlihat berkas bernama `artisan` dan `composer.json`.
Semua perintah di bawah dijalankan di folder ini.

### 3. Pasang pustaka dan buat `.env`

Jalankan satu per satu, tunggu tiap perintah selesai:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

PowerShell menolak `npm` dengan pesan *running scripts is disabled*? Ketik `npm.cmd` sebagai ganti `npm`.

### 4. Isi `.env`

`.env` berisi pengaturan rahasia untuk laptopmu. Namanya diawali titik, jadi **tersembunyi** di Mac. Buka dengan salah
satu cara:

- VS Code: di GitHub Desktop pilih **Repository > Open in Visual Studio Code**, lalu klik `.env` di daftar kiri.
- Mac, dari terminal: `open -e .env` (TextEdit). Di Finder, tekan Command + Shift + titik untuk menampilkannya.
- Windows, dari terminal: `notepad .env`. Di File Explorer, nyalakan **View > Show > File name extensions** supaya
  berkasnya tidak tersimpan sebagai `.env.txt`.

Isi tiga baris ini, lalu simpan:

- `SEED_STAFF_PASSWORD=` kata sandi pilihanmu untuk semua akun staf contoh. Pakai huruf dan angka saja, tanpa spasi.
  **Harus diisi sebelum mengisi basis data (`db:seed` atau `--seed`, langkah 6).** Kalau kosong, kata sandinya dibuat
  acak dan hanya ditampilkan sekali.
- `DB_USERNAME=root`
- `DB_PASSWORD=` biarkan kosong (bawaan DBngin dan Laragon), kecuali MySQL-mu memakai kata sandi.

Jangan mengirim isi `.env` ke siapa pun, termasuk ke AI.

### 5. Buat basis data `laku`

Pastikan MySQL atau MariaDB menyala (DBngin: **Start**; Laragon: **Start All**).

Dengan TablePlus:

1. Buat koneksi baru, pilih **MySQL**.
2. Isi Host `127.0.0.1`, Port `3306`, User `root`, Password kosong. Tekan **Connect**.
3. Tekan Command + K (Mac) atau Ctrl + K (Windows) untuk membuka daftar basis data.
4. Tekan **New**, beri nama `laku`, lalu **OK**.

Alternatif lewat terminal, bila perintah `mysql` dikenali:

```bash
mysql -u root -e "CREATE DATABASE laku"
```

### 6. Buat tabel dan data contoh

Perintah ini **menghapus seluruh isi** basis data `laku` lalu mengisinya ulang:

```bash
php artisan migrate:fresh --seed
```

### 7. Jalankan aplikasi

Buka **dua** jendela terminal, keduanya di folder proyek (langkah 2). Biarkan terbuka selama memakai aplikasi.

Jendela pertama:

```bash
npm run dev
```

Jendela kedua:

```bash
php artisan serve
```

Buka <http://localhost:8000> di browser. Halaman staf ada di <http://localhost:8000/masuk>. Untuk berhenti, tekan
Ctrl + C di tiap jendela. Di hari lain cukup nyalakan MySQL lalu ulangi langkah 7.

Akun contoh berbentuk `{owner|kasir|dapur}.{slug-warung}@example.test`, misalnya `kasir.warung-bu-sari@example.test`,
dengan kata sandi dari `SEED_STAFF_PASSWORD`.

**Jam buka:** warung pada data contoh buka antara 07.00 dan 23.00 (berbeda tiap warung). Di luar jam buka,
pemesanan nonaktif.

Pembatalan otomatis pesanan yang tidak dibayar berjalan lewat penjadwal: `php artisan schedule:work`.

## Pengujian

```bash
composer test   # Pest, SQLite memori
composer lint   # Laravel Pint (periksa saja; perbaiki dengan php vendor/bin/pint)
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
| `GET /kasir` | `kasir.index` | Kasir |
| `POST /kasir/pesanan/{order}/konfirmasi` | `kasir.confirm` | Kerangka |
| `POST /kasir/pesanan/{order}/batal` | `kasir.cancel` | Kerangka |
| `POST /kasir/pesanan/{order}/selesai` | `kasir.complete` | Kerangka |
| `GET /dapur` | `dapur.index` | Papan dapur (tampilan statis) |
| `POST /dapur/pesanan/{order}/siap` | `dapur.ready` | Tandai siap (berfungsi) |
| `resource /owner/menu`, `POST /owner/menu/{menu}/toggle` | `owner.menu.*` | Fase 2 (501) |
| `GET/PUT /owner/jam-buka` | `owner.hours.edit/update` | Fase 2 (501) |
| `GET/PUT /owner/pengaturan` | `owner.settings.edit/update` | Fase 2 (501) |
| `GET/POST/DELETE /owner/staf` | `owner.staff.*` | Fase 2 (501) |
| `GET /cari?q=` | `search` | Fase 2 (501) |
| `GET /scan` | `scan` | Fase 3 (501) |
| `resource /admin/warung` | `admin.umkm.*` | Fase 3 (501) |

## Kontribusi

Aturan kerja ada di [`CLAUDE.md`](CLAUDE.md) dan [`docs/PANDUAN-TIM.md`](docs/PANDUAN-TIM.md): satu PR per fitur,
pesan commit bergaya Conventional Commits, serta `composer lint` dan `composer test` harus lulus. Definisi produk ada di
[`docs/PROJECT.md`](docs/PROJECT.md), dan acuan tiap fitur di [`docs/features/`](docs/features/README.md).

## Tim

| Nama | Peran |
|---|---|
| Haziq | Arsitektur, backend, dan integrasi |
| Irsyad | Halaman kasir |
| Jendriadi | Tampilan jelajah warung, keranjang, dan pemesanan |
| Bintang | Tampilan tiket pelanggan dan papan dapur |
| Lovita | Data contoh, pengujian manual, dan dokumentasi |
