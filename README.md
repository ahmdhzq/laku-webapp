# LAKU - Layanan Antrian Kuliner UMKM

Platform web antrean dan pemesanan untuk banyak warung UMKM. Pelanggan memesan dari HP, membayar tunai di kasir,
dan mendapat tiket antrean elektronik.

Baca dulu: [`CLAUDE.md`](CLAUDE.md), [`docs/PROJECT.md`](docs/PROJECT.md),
[`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md), dan [`docs/features/`](docs/features/README.md).

Anggota tim: mulai dari [`docs/PANDUAN-TIM.md`](docs/PANDUAN-TIM.md).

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

**Basis data MySQL wajib untuk semua anggota** dan harus menyala saat aplikasi dijalankan. `mysql --version` sering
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

Selain itu pasang [GitHub Desktop](https://desktop.github.com) untuk mengambil kode dan membuat PR, serta
[VS Code](https://code.visualstudio.com) untuk mengedit berkas.

## Sudah punya setup sendiri? Boleh pakai apa saja

Pakai alat apa saja asalkan semua syarat di atas terpenuhi, misalnya Laravel Herd, Laragon, XAMPP atau MAMP (bila
PHP-nya 8.4 atau lebih baru), Homebrew, atau Docker (proyek ini tidak menyertakan Sail; jangan menambahkannya). Yang
penting `php -v` di terminal menunjuk ke PHP 8.4, bukan PHP lama yang juga terpasang, dan MySQL atau MariaDB menyala.
Kalau semua perintah cek sudah sesuai, langsung ke [Menjalankan pertama kali](#menjalankan-pertama-kali).

## Belum punya apa-apa? Cara paling mudah

Ikuti **satu** bagian sesuai laptopmu. Nama tombol di aplikasi bisa sedikit berbeda antar versi.

### Mac

Syarat Laravel Herd: Mac dengan chip Apple (M1 atau lebih baru) dan macOS 14.6 ke atas. Cek di menu  >
**About This Mac**. Mac Intel atau macOS lama: lihat [Mac Intel](#mac-intel-atau-macos-lama).

1. Pasang [GitHub Desktop](https://desktop.github.com), buka, lalu masuk dengan akun GitHub-mu.
2. Pasang [VS Code](https://code.visualstudio.com).
3. Pasang [Laravel Herd](https://herd.laravel.com): unduh, seret ke folder Applications, buka, ikuti sampai selesai
   (akan meminta kata sandi Mac). Herd memasang PHP, Composer, dan Node. Herd versi gratis **tidak** berisi MySQL.
4. Pilih PHP 8.4: di Herd buka **Settings > Runtimes > PHP**, pasang 8.4, lalu pilih 8.4 dari ikon Herd di bilah menu.
5. Pasang [DBngin](https://dbngin.com) (MySQL gratis). Buka, tekan **+**, pilih **MySQL**, tekan **Create**, lalu **Start**.
6. Pasang [TablePlus](https://tableplus.com/download) untuk membuat basis data. Versi gratisnya cukup.
7. Buka **Terminal** (tekan Command + Spasi, ketik `Terminal`, Enter), lalu cek semua [syarat](#syarat).

#### Mac Intel atau macOS lama

Herd tidak mendukungnya. Sebagai ganti langkah 3 dan 4, pasang [Homebrew](https://brew.sh), lalu jalankan:

```bash
brew install php composer node
```

DBngin dan TablePlus tetap dipakai. Kalau gagal, kabari Haziq.

### Windows 10 atau lebih baru

1. Pasang [GitHub Desktop](https://desktop.github.com), buka, lalu masuk dengan akun GitHub-mu.
2. Pasang [VS Code](https://code.visualstudio.com).
3. Pasang [Git for Windows](https://git-scm.com/download/win): tekan **Next** sampai selesai.
4. Pasang [Laravel Herd untuk Windows](https://herd.laravel.com/windows) sebagai administrator, buka, ikuti sampai
   selesai. Herd memasang PHP, Composer, dan Node. Herd versi gratis **tidak** berisi MySQL.
5. Pilih PHP 8.4: buka pengaturan Herd, tab **PHP**, pasang 8.4, lalu pilih 8.4 dari menu ikon Herd di pojok kanan
   bawah layar.
6. Pasang [DBngin](https://dbngin.com) (MySQL gratis). Buka, tekan **+**, pilih **MySQL**, tekan **Create**, lalu **Start**.
7. Pasang [TablePlus](https://tableplus.com/download) untuk membuat basis data. Versi gratisnya cukup.
8. Tutup semua jendela terminal, buka **PowerShell** (tombol Windows, ketik `PowerShell`, Enter), lalu cek semua
   [syarat](#syarat).

#### Windows: pengganti bila Herd gagal

Pakai [Laragon](https://laragon.org/download/) edisi **Full**. Isinya sudah termasuk PHP, MySQL, Composer, Node, dan
Git, jadi Herd dan DBngin tidak diperlukan. Untuk tugas kuliah (non-komersial) boleh tanpa lisensi, hanya muncul
pengingat saat dibuka.

1. Pasang dan buka Laragon, lalu tekan **Start All** (ini menyalakan MySQL).
2. Buka menu Laragon > **Tools > Path > Add Laragon to Path**, lalu tutup dan buka lagi PowerShell.
3. Kalau `php -v` menunjukkan versi di bawah 8.4: tambahkan lewat **Menu > Tools > Quick add**, lalu pilih versi itu
   di menu **PHP > Version**.

Hasil cek belum sesuai?

- `node -v` lebih lama dari v22.12 (di Herd): jalankan `herd node:install 24`, lalu `nvm use 24`.
- `git --version` di Mac menawarkan memasang *command line developer tools*: tekan **Install**.
- Muncul "command not found" atau "is not recognized": tutup terminal, buka lagi. Masih muncul? Alat itu belum
  terpasang.

## Menjalankan pertama kali

Terima dulu undangan repo dari Haziq.

### 1. Ambil kode dengan GitHub Desktop

1. Menu **File > Clone repository**, tab **GitHub.com**.
2. Pilih **laku-webapp**. Tidak ada di daftar? Undangan belum diterima, atau akun yang masuk salah.
3. Di **Local path**, tekan **Choose** dan pilih folder yang mudah dicari, misalnya Documents (hindari folder
   OneDrive atau iCloud).
4. Tekan **Clone**.

### 2. Buka terminal di folder proyek

Cara termudah: di GitHub Desktop pilih menu **Repository > Open in Terminal** (Mac) atau **Open in PowerShell**
(Windows; nama menu mengikuti terminal yang dipilih di **Options > Integrations**).

Cara manual: buka Terminal atau PowerShell, ketik `cd ` (dengan spasi), seret folder `laku-webapp` ke jendela itu,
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
