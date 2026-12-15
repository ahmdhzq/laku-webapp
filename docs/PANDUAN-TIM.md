# Panduan Tim LAKU

LAKU adalah web antrean dan pemesanan untuk warung UMKM: pelanggan memesan dari HP, membayar tunai di kasir, lalu
mendapat tiket antrean. Penjelasan lengkap: [PROJECT.md](PROJECT.md).

**Tenggat UTS 20 Desember 2026.** Jadwal pengerjaan diatur bersama tim.

## 1. Pembagian tugas

| Siapa | Tugas | Branch |
|---|---|---|
| Haziq | Boilerplate (selesai), review PR, dan finishing | – |
| Irsyad | [Kasir](features/kasir.md) | `feature/kasir` |
| Jendriadi | Tampilan [jelajah warung](features/jelajah-warung.md), lalu [pesan dan keranjang](features/pesan-dan-keranjang.md) | `feature/jelajah-warung`, lalu `feature/pesan-dan-keranjang` |
| Bintang | Tampilan [tiket pelanggan](features/tiket-pelanggan.md), lalu [dapur statis](features/dapur.md) | `feature/tiket-pelanggan`, lalu `feature/dapur-statis` |
| Lovita | Data seed `database/seeders/data/umkms.json` ([format](seed-format.md)), [pengujian manual](TESTING.md), dokumentasi | `feature/data-seed`, `feature/pengujian-manual` |

## 2. Persiapan laptop (sekali saja)

1. Terima undangan repo dari Haziq (lewat email atau notifikasi GitHub).
2. Penuhi [Syarat](../README.md#syarat) di README (boleh pakai alat apa saja; **MySQL wajib untuk semua anggota**),
   lalu ikuti [Menjalankan pertama kali](../README.md#menjalankan-pertama-kali).
3. Di terminal, di folder proyek, jalankan `composer test`. Hasilnya harus lulus sebelum kamu mulai.
4. Ambil gambar desain fiturmu: **dikirim Haziq lewat grup WhatsApp**. Simpan di folder di luar proyek. Belum ada?
   Minta ke Haziq.
5. Siapkan akun AI chat di web: ChatGPT, Claude, atau Gemini.

Ada yang gagal? Lihat [Pemecahan masalah](#8-pemecahan-masalah).

## 3. Alur kerja harian

Git dikerjakan di **GitHub Desktop**. Terminal hanya untuk menjalankan aplikasi dan pemeriksaan.

### Mulai fitur baru

1. Di GitHub Desktop, pada **Current branch** pilih **main**.
2. Tekan **Fetch origin**, lalu **Pull origin** bila tombolnya muncul.
3. Menu **Branch > New branch**, isi nama branch-mu (tabel di bagian 1), tekan **Create branch**.
4. Di terminal, satu per satu:

```bash
composer install
npm install
php artisan migrate
```

Melanjutkan di hari lain: pilih branch-mu di **Current branch**. Jangan membuat branch baru.

### Setelah ada hasil

1. Di terminal, satu per satu:

```bash
composer lint
composer test
```

   `composer lint` gagal? Jalankan `php vendor/bin/pint`, lalu `composer lint` lagi. `composer test` gagal? Salin
   seluruh pesannya ke AI.

2. Di GitHub Desktop, tab **Changes**: centang **hanya** berkas milik fiturmu (daftar di bawah).
3. Di kotak **Summary** tulis pesan seperti `feat: tampilkan daftar pesanan kasir`. Awalannya `feat:`, `fix:`,
   `test:`, `docs:`, atau `chore:`. Jangan menambah co-author.
4. Tekan **Commit to** (nama branch-mu). Pastikan bukan `main`.
5. Tekan **Publish branch** (pertama kali) atau **Push origin** (berikutnya).
6. Tekan **Create Pull Request**. Browser terbuka: isi template, lalu **Create pull request**.
7. Tunggu tanda CI hijau dan review Haziq. Diminta memperbaiki? Ubah, commit, dan push lagi di branch yang sama;
   PR ikut berubah.

### Berkas yang boleh di-commit

Daftar di GitHub Desktop harus berasal dari sini saja. Lebih suka terminal? Pakai perintah `git add` untuk orangmu
(hanya berkas yang benar-benar ada), lalu lanjut ke commit.

**Irsyad (kasir)**

```bash
git add app/Http/Controllers/Staff/KasirController.php resources/views/staff/kasir tests/Feature/KasirFlowTest.php tests/Feature/TenantIsolationTest.php docs/features/kasir.md docs/PROGRESS.md
```

**Jendriadi (jelajah-warung)**

```bash
git add resources/views/customer/landing resources/views/customer/home resources/views/customer/umkm resources/views/components/umkm resources/views/components/menu docs/features/jelajah-warung.md docs/PROGRESS.md
```

**Jendriadi (pesan-dan-keranjang)**

```bash
git add resources/views/components/order/cart-sheet.blade.php resources/views/components/ui/sheet.blade.php docs/features/pesan-dan-keranjang.md docs/PROGRESS.md
```

**Bintang (tiket-pelanggan)**

```bash
git add resources/views/customer/order resources/views/customer/tickets resources/views/components/order/ticket.blade.php resources/views/components/order/timeline.blade.php resources/views/components/order/summary.blade.php docs/features/tiket-pelanggan.md docs/PROGRESS.md
```

**Bintang (dapur)**

```bash
git add resources/views/staff/dapur tests/Feature/DapurPageTest.php docs/features/dapur.md docs/PROGRESS.md
```

**Lovita (data seed, lalu pengujian)**

```bash
git add database/seeders/data/umkms.json
```

```bash
git add docs/TESTING.md docs/PROGRESS.md
```

### Mengambil perubahan `main` terbaru

1. Commit dulu pekerjaanmu.
2. Pilih **main** di **Current branch**, tekan **Fetch origin**, lalu **Pull origin**.
3. Pilih kembali branch-mu, lalu menu **Branch > Update from main**.
4. Di terminal jalankan `composer install`, `npm install`, dan `php artisan migrate`, satu per satu.

Muncul tulisan konflik (*conflict*)? Jangan menebak. Tekan **Abort merge**, lalu kabari Haziq.

## 4. Aturan (ringkasan [CLAUDE.md](../CLAUDE.md))

- **Jangan push ke `main`.** Ini aturan tim: GitHub tidak bisa menguncinya untuk repo privat di paket gratis, jadi
  kita sendiri yang menjaganya. Semua perubahan lewat branch dan PR.
- Hanya ubah berkas di **File milik fitur ini**, ditambah centang di dokumen fitur dan [PROGRESS.md](PROGRESS.md).
  Butuh yang lain (migrasi, model, Action, Service, fitur orang lain)? Berhenti dan minta ke Haziq.
- Satu branch dan satu PR per fitur.
- Status pesanan hanya diubah lewat `app/Actions/Orders`. Blade tanpa query dan tanpa logika bisnis.
- Tanpa dependensi baru. Kode berbahasa Inggris, teks untuk pengguna berbahasa Indonesia.
- Tanpa kata sandi, token, atau data pribadi di kode, data contoh, tangkapan layar, **dan pesan ke AI**.
- Tampilan dicek pada lebar 390 px dan 1440 px.
- `composer lint` dan `composer test` hijau sebelum commit.

## 5. Bekerja dengan AI chat (ChatGPT, Claude, atau Gemini)

AI chat **tidak bisa** membuka laptop atau repo-mu dan tidak bisa menjalankan perintah. Ia hanya tahu apa yang kamu
kirim.

1. Buka percakapan baru (satu percakapan per fitur).
2. Lampirkan berkas pada daftar "Kirim ke AI" di bawah, beserta gambar desain fiturmu. Buka folder proyek lewat
   GitHub Desktop, **Repository > Show in Finder** atau **Show in Explorer**.
3. Lampiran ditolak atau dibatasi? Buka berkasnya di VS Code, salin semua (Command/Ctrl + A lalu C), dan tempel
   sebagai teks, satu berkas per pesan. Awali tiap pesan dengan nama berkasnya, dan tulis "masih ada berkas lain,
   tunggu" sampai berkas terakhir.
4. Tempel prompt-mu.
5. AI membalas dengan isi berkas. Di VS Code buka berkas yang sama, pilih semua, tempel, lalu simpan
   (Command/Ctrl + S). Berkas baru: buat dengan nama dan folder persis seperti yang disebut.
6. Jalankan `composer lint` dan `composer test`. Ada yang merah? Salin seluruh pesannya ke AI.
7. Cek di browser: buka halaman, tekan F12 (Windows) atau Command + Option + I (Mac), nyalakan tampilan perangkat
   (ikon HP dan tablet), lalu coba lebar **390** dan **1440**.
8. Sesuai dan hijau? Centang kriteria di dokumen fiturmu (ubah `- [ ]` menjadi `- [x]`), lalu commit (bagian 3).

Sebelum merekam video, minta AI menjelaskan perubahanmu dengan bahasa sederhana.

### Irsyad: kasir

**Kirim ke AI**

```text
CLAUDE.md
docs/ARCHITECTURE.md
docs/features/README.md
docs/features/kasir.md
app/Http/Controllers/Staff/KasirController.php
app/Http/Controllers/Staff/DapurController.php
routes/staff.php
resources/views/staff/kasir/index.blade.php
resources/views/layouts/staff.blade.php
resources/views/components/ui/button.blade.php
app/Actions/Orders/ConfirmPayment.php
app/Actions/Orders/MarkOrderReady.php
app/Actions/Orders/CompleteOrder.php
app/Actions/Orders/CancelOrder.php
app/Actions/Orders/Concerns/TransitionsOrderStatus.php
app/Models/Order.php
app/Policies/OrderPolicy.php
database/factories/OrderFactory.php
database/factories/UserFactory.php
database/factories/UmkmFactory.php
tests/Pest.php
tests/Feature/StaffAuthTest.php
```

**Prompt**

```text
Kamu membantu saya mengerjakan fitur Kasir di proyek Laravel. Kamu tidak bisa membuka repo atau menjalankan
perintah; yang kamu tahu hanya berkas yang saya kirim. Baca semuanya. Kalau butuh berkas lain, minta dulu.
Ikuti CLAUDE.md, docs/ARCHITECTURE.md, dan docs/features/kasir.md.
Hanya ubah atau buat berkas pada "File milik fitur ini". Jangan mengubah migrasi, model, Action, atau Service.
Status pesanan hanya diubah dengan memanggil Action yang sudah ada.
Butuh perubahan di luar itu: berhenti dan tulis permintaannya untuk Haziq.
Tulis juga tes wajib. Tampilan harus rapi di lebar 390 px dan 1440 px.
Balas dengan isi LENGKAP tiap berkas yang berubah atau baru, masing-masing diawali lokasi berkasnya.
Setelah itu jelaskan dengan bahasa awam dan langkah bernomor cara saya mencobanya.
```

### Jendriadi: tampilan jelajah warung

**Kirim ke AI** (beserta gambar 01 Landing, 02 Beranda, 03 Menu warung)

```text
CLAUDE.md
docs/ARCHITECTURE.md
docs/features/README.md
docs/features/jelajah-warung.md
resources/views/customer/landing/index.blade.php
resources/views/customer/home/index.blade.php
resources/views/customer/umkm/show.blade.php
resources/views/components/umkm/category-tile.blade.php
resources/views/components/umkm/hours-list.blade.php
resources/views/components/umkm/info-card.blade.php
resources/views/components/umkm/row-card.blade.php
resources/views/components/umkm/strip-card.blade.php
resources/views/components/menu/best-seller-card.blade.php
resources/views/components/menu/row.blade.php
resources/views/components/menu/stepper.blade.php
resources/views/layouts/customer.blade.php
```

**Prompt**

```text
Saya pemilik TAMPILAN fitur jelajah warung di proyek Laravel. Kamu tidak bisa membuka repo atau menjalankan
perintah; yang kamu tahu hanya berkas dan gambar yang saya kirim. Kalau butuh berkas atau gambar lain, minta dulu.
Cocokkan tampilan ponsel dengan gambar desain; warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9.
Hanya ubah markup dan kelas Tailwind di resources/views/customer/{landing,home,umkm} dan
resources/views/components/{umkm,menu}. layouts/customer.blade.php hanya untuk dibaca.
Jangan hapus kelas berawalan lg: atau xl: (itu tampilan desktop). Pertahankan atribut x-* dan aria-label.
Jangan mengubah controller, migrasi, model, Action, Service, JavaScript, atau tes.
Butuh perubahan di luar itu: berhenti dan tulis permintaannya untuk Haziq.
Hasilnya harus rapi di lebar 390 px dan 1440 px.
Balas dengan isi LENGKAP tiap berkas yang berubah, masing-masing diawali lokasi berkasnya, lalu jelaskan
dengan bahasa awam apa yang berubah.
```

### Jendriadi: tampilan pesan dan keranjang

**Kirim ke AI** (beserta gambar 03c Ringkasan dan bar pesan di 03 Menu warung)

```text
CLAUDE.md
docs/ARCHITECTURE.md
docs/features/README.md
docs/features/pesan-dan-keranjang.md
resources/views/components/order/cart-sheet.blade.php
resources/views/components/ui/sheet.blade.php
resources/views/components/ui/button.blade.php
resources/js/cart.js
```

**Prompt**

```text
Saya pemilik TAMPILAN keranjang di proyek Laravel. Kamu tidak bisa membuka repo atau menjalankan perintah;
yang kamu tahu hanya berkas dan gambar yang saya kirim. Kalau butuh berkas lain, minta dulu.
Cocokkan tampilan ponsel dengan gambar desain; warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9.
Hanya ubah markup dan kelas Tailwind di cart-sheet.blade.php dan sheet.blade.php.
Di sheet.blade.php jangan mengubah props, slot, atau atribut Alpine.
Jangan hapus kelas berawalan lg: atau xl: (di layar lebar keranjang menjadi panel kanan).
Pertahankan form, atribut name, dan atribut x-*. cart.js dan button.blade.php hanya untuk dibaca.
Butuh perubahan di luar itu: berhenti dan tulis permintaannya untuk Haziq.
Hasilnya harus rapi di lebar 390 px dan 1440 px.
Balas dengan isi LENGKAP tiap berkas yang berubah, masing-masing diawali lokasi berkasnya, lalu jelaskan
dengan bahasa awam apa yang berubah.
```

### Bintang: tampilan tiket pelanggan

**Kirim ke AI** (beserta gambar 04, 04b, 05, 06, 09, 05b, 05c)

```text
CLAUDE.md
docs/ARCHITECTURE.md
docs/features/README.md
docs/features/tiket-pelanggan.md
resources/views/customer/order/show.blade.php
resources/views/customer/order/partials/waiting.blade.php
resources/views/customer/order/partials/cooking.blade.php
resources/views/customer/order/partials/ready.blade.php
resources/views/customer/order/partials/done.blade.php
resources/views/customer/order/partials/cancelled.blade.php
resources/views/customer/tickets/index.blade.php
resources/views/components/order/ticket.blade.php
resources/views/components/order/timeline.blade.php
resources/views/components/order/summary.blade.php
resources/views/components/order/live.blade.php
app/Http/Controllers/Customer/OrderController.php
app/Http/Controllers/Customer/TicketController.php
```

**Prompt**

```text
Saya pemilik TAMPILAN tiket pelanggan di proyek Laravel. Kamu tidak bisa membuka repo atau menjalankan perintah;
yang kamu tahu hanya berkas dan gambar yang saya kirim. Kalau butuh berkas lain, minta dulu.
Cocokkan tampilan ponsel dengan gambar desain; warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9.
Hanya ubah markup dan kelas Tailwind pada "File milik fitur ini". Controller dan live.blade.php hanya untuk dibaca.
Jangan hapus kelas berawalan lg: atau xl: (itu tampilan desktop).
Pertahankan atribut x-text yang membaca variabel order.
Jangan mengubah controller, JavaScript, migrasi, model, Action, Service, atau tes.
Butuh perubahan di luar itu: berhenti dan tulis permintaannya untuk Haziq.
Hasilnya harus rapi di lebar 390 px dan 1440 px.
Balas dengan isi LENGKAP tiap berkas yang berubah, masing-masing diawali lokasi berkasnya, lalu jelaskan
dengan bahasa awam apa yang berubah.
```

### Bintang: dapur statis (setelah PR tiket dibuat)

**Kirim ke AI** (beserta gambar 08 Papan dapur)

```text
CLAUDE.md
docs/ARCHITECTURE.md
docs/features/README.md
docs/features/dapur.md
resources/views/staff/dapur/index.blade.php
resources/views/layouts/staff.blade.php
resources/views/components/ui/button.blade.php
app/Http/Controllers/Staff/DapurController.php
routes/staff.php
database/factories/UserFactory.php
tests/Feature/StaffAuthTest.php
```

**Prompt**

```text
Saya mengerjakan papan dapur statis di proyek Laravel. Kamu tidak bisa membuka repo atau menjalankan perintah;
yang kamu tahu hanya berkas dan gambar yang saya kirim. Kalau butuh berkas lain, minta dulu.
Ikuti docs/features/dapur.md; hanya ubah atau buat berkas pada "File milik fitur ini".
Pakai data tiruan di view dengan komentar {{-- DATA TIRUAN: ganti di Fase 2 --}}; tombol "Siap" belum berfungsi.
Jangan mengubah controller, migrasi, model, Action, atau Service.
Butuh perubahan di luar itu: berhenti dan tulis permintaannya untuk Haziq.
Tulis tes wajib DapurPageTest. Hasilnya harus rapi di lebar 390 px dan 1440 px.
Balas dengan isi LENGKAP tiap berkas yang berubah atau baru, masing-masing diawali lokasi berkasnya, lalu
jelaskan dengan bahasa awam cara saya mencobanya.
```

### Lovita (a): data warung `umkms.json`

**Kirim ke AI**

```text
CLAUDE.md
docs/seed-format.md
database/seeders/SeedData.php
```

**Prompt**

```text
Buatkan isi berkas database/seeders/data/umkms.json sesuai docs/seed-format.md. Saya tidak bisa coding.
Isi tepat 5 warung dengan slug ini: warung-bu-sari, kedai-es-segar, mie-bakso-contoh-jaya, sate-arang-contoh,
pojok-camilan-contoh. Tiap warung 4 sampai 7 menu, minimal satu menu is_available false dan dua is_best_seller true.
queue_prefix berbeda tiap warung (A sampai E).
Jam buka wajib sama dengan data di SeedData.php, dan closed_days kosong.
Semua nama, alamat, dan telepon harus rekaan. Harga berupa angka tanpa titik.
Untuk cover dan photo, pakai nama berkas foto yang saya sebut di bawah (tulis persis, termasuk ekstensi). Kalau
saya tidak menyebut apa pun, pakai nama berkas .svg yang muncul di SeedData.php.
Nama berkas foto saya: (tulis di sini, misalnya baso-urat.jpg, atau kosongkan)
Balas dengan isi berkas lengkap saja (JSON yang valid, tanpa komentar), lalu daftar singkat isinya.
```

Lalu: di VS Code buat folder `data` di dalam `database/seeders`, buat berkas `umkms.json`, tempel, simpan. Cek
dengan `php artisan migrate:fresh --seed` (menghapus isi basis data di laptopmu) lalu `composer test`. Error?
Salin pesannya ke AI.

Pakai foto sendiri? Taruh berkasnya di `database/seeders/images/`, samakan namanya persis dengan isi `umkms.json`, lalu
jalankan `php artisan migrate:fresh --seed` lagi. Rinciannya ada di [seed-format.md](seed-format.md#memasang-foto-sendiri).

### Lovita (b): uji manual MT-01 sampai MT-15

**Kirim ke AI:** `docs/TESTING.md`, ditambah salinan teks bagian 7 panduan ini.

**Prompt**

```text
Pandu saya menjalankan uji manual MT-01 sampai MT-15 di docs/TESTING.md. Saya tidak bisa coding.
Beri satu skenario per giliran, dengan langkah bernomor yang sederhana, lalu tunggu laporan saya.
Untuk MT-07, MT-08, MT-11, MT-12, MT-13, dan MT-15 ikuti cara di bagian 7 panduan yang saya kirim.
Catat hasil persis seperti yang saya laporkan. Jangan mengisi hasil yang belum saya coba.
Yang gagal ditulis gagal, dicentang tidak, dan dimasukkan ke bagian "Hasil yang belum berhasil".
Yang belum bisa diuji karena layarnya belum jadi ditulis "belum bisa diuji" beserta alasannya.
Di akhir, berikan isi lengkap docs/TESTING.md yang sudah diperbarui.
```

## 6. Mencoba status tiket sebelum layar kasir jadi

Buat pesanan dari browser, lalu jalankan `php artisan tinker` (hanya di laptop sendiri) dan tempel baris yang perlu:

```php
$o = App\Models\Order::latest('id')->first();
$k = App\Models\User::where('umkm_id', $o->umkm_id)->where('role', 'kasir')->first();

$o->update(['placed_at' => now()->subMinutes(20)]);              // 04b (muat ulang halaman)
app(App\Actions\Orders\ConfirmPayment::class)->handle($o, $k);   // 05 Tiket
app(App\Actions\Orders\MarkOrderReady::class)->handle($o, $k);   // 06 Siap diambil
app(App\Actions\Orders\CompleteOrder::class)->handle($o, $k);    // Selesai
```

Untuk layar 09, batalkan pesanan baru dengan tombol "Batalkan pesanan" di halaman tiket.

## 7. Catatan untuk Lovita

**Data seed**

- Begitu `database/seeders/data/umkms.json` ada, ia **menggantikan seluruh** data bawaan: isi kelima warung.
  Pertahankan `slug` supaya alamat akun contoh tidak berubah.
- Pertahankan jam buka, supaya jam aman merekam demo di [TESTING.md](TESTING.md) tetap berlaku.
- Semua nama, alamat, dan telepon harus rekaan. Foto di `database/seeders/images/` harus bebas hak cipta.

**Pengujian manual**

Catat apa adanya di [TESTING.md](TESTING.md). MT-05 sampai MT-09 dan MT-15 membutuhkan layar kasir: jalankan setelah PR Irsyad
masuk `main`. Aplikasi harus berjalan (README, langkah 7).

- **MT-07 dan MT-08:** buat beberapa pesanan dari halaman warung, lalu proses dengan akun kasir warung itu. Untuk
  MT-08 masuk juga dengan akun kasir warung lain dan pastikan pesanan tadi tidak terlihat.
- **MT-15 (estimasi 3 pesanan):** ikuti **Rincian MT-15** di [TESTING.md](TESTING.md#rincian-mt-15). Ringkasnya:
  dengan antrean Warung Bu Sari kosong, tiga pesanan uji dikonfirmasi saat 0, 2, dan 4 pesanan sedang dimasak (diselingi
  dua pesanan pengisi). Perkiraan yang benar: **±6, ±18, ±30 menit**. Perkiraan dihitung dari jumlah pesanan di depan,
  bukan jumlah porsi.
- **MT-11 (kedaluwarsa):** buat satu pesanan dan biarkan belum dikonfirmasi. Tidak perlu mengubah pengaturan apa pun.
  Jalankan `php artisan tinker`, tempel baris pertama, ketik `exit`, lalu jalankan perintah kedua:

```php
App\Models\Order::latest('id')->first()->update(['placed_at' => now()->subMinutes(31)]);
```

```bash
php artisan orders:expire-pending
```

- **MT-12 (warung tutup):** di `php artisan tinker` tempel baris ini, lalu muat ulang halaman Warung Bu Sari:

```php
App\Models\Umkm::where('slug', 'warung-bu-sari')->first()->openingHours()->update(['opens_at' => '00:00', 'closes_at' => '00:01']);
```

  Kembalikan dengan `php artisan db:seed --class=UmkmSeeder`.

- **MT-13 (harga dimanipulasi):** tambah menu di halaman warung, buka DevTools tab **Console** (bila diminta, ketik
  `allow pasting`), tempel baris ini, lalu tekan "Kirim ke kasir". Total di tiket harus tetap harga asli:

```js
document.querySelector('form[action$="/pesan"]').insertAdjacentHTML('beforeend', '<input type="hidden" name="items[0][price]" value="1">')
```

## 8. Pemecahan masalah

**PHP lebih lama dari 8.4.** `composer install` atau `php artisan` menolak dengan pesan tentang versi PHP
(`requires php ^8.4` atau `require a PHP version >= 8.4.1`). Cek `php -v`. Di Herd, pilih PHP 8.4, tutup terminal,
buka lagi, lalu ulangi `composer install`. Di Laragon, pilih versinya di menu **PHP > Version**.

**MySQL belum menyala.** Muncul `SQLSTATE[HY000] [2002] Connection refused`. Nyalakan MySQL (DBngin: **Start**;
Laragon: **Start All**). `Unknown database 'laku'` berarti basis datanya belum dibuat;
`Access denied` berarti `DB_USERNAME` atau `DB_PASSWORD` di `.env` salah.

**Perintah tidak dikenal** (`command not found` atau `is not recognized`). Tutup semua terminal lalu buka lagi.
Untuk Laragon, pastikan **Tools > Path > Add Laragon to Path** sudah dijalankan.

**`npm` ditolak di PowerShell** (*running scripts is disabled*). Ketik `npm.cmd` sebagai ganti `npm`, misalnya
`npm.cmd run dev`.

**Foto warung atau menu tidak muncul (hanya ikon abu-abu).** Cek tiga hal: berkas ada di `database/seeders/images/`,
namanya di `umkms.json` sama persis dengan nama berkas (termasuk `.jpg`), dan `php artisan migrate:fresh --seed` sudah
dijalankan setelah berkas ditaruh. Foto yang rusak (bukan ikon abu-abu) berarti tautan `public/storage` belum ada:
jalankan `php artisan storage:link`.

**Halaman tampil tanpa gaya atau muncul `Vite manifest not found`.** `npm run dev` belum berjalan di terminal pertama.

**`SEED_STAFF_PASSWORD` kosong, jadi tidak bisa login staf.** Isi di `.env`, lalu jalankan
`php artisan db:seed --class=StaffSeeder`. Perintah ini hanya mengganti kata sandi akun contoh; pesanan tidak hilang.

**Pemesanan nonaktif.** Warung contoh hanya buka antara 07.00 dan 23.00 (berbeda tiap warung). Untuk mencoba di luar
jam itu, di laptop sendiri jalankan `php artisan tinker` lalu:

```php
App\Models\UmkmOpeningHour::query()->update(['opens_at' => '00:00:00', 'closes_at' => '23:59:59']);
```

Kembalikan jam semula dengan `php artisan db:seed --class=UmkmSeeder`.

**Port 8000 terpakai.** `php artisan serve` biasanya pindah sendiri ke 8001: buka alamat yang tertulis di terminal.
Bisa juga dipilih: `php artisan serve --port=8001`.

**`composer test` gagal di CI tetapi lulus di laptop.** Buka PR, tab **Checks**, dan baca langkah yang merah.
Penyebab yang sering:

- Ada berkas baru yang belum di-commit (cek `git status`).
- Huruf besar-kecil nama berkas tidak cocok. Linux di CI membedakannya, macOS dan Windows biasanya tidak.
- Tes bergantung pada isi `.env`, data di basis datamu, atau jam sekarang. CI memakai `.env.example` dan basis data
  kosong. Buat data lewat factory dan kunci waktu dengan `$this->travelTo(...)`.
- Yang merah langkah **Lint (Pint)**: jalankan `vendor/bin/pint`, lalu commit hasilnya.
- Yang merah langkah **Build assets**: jalankan `npm run build` di laptop.

Masih merah? Kirim tautan PR ke Haziq. Jangan menghapus atau melewati tes supaya hijau.

