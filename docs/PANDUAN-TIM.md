# Panduan Tim LAKU

LAKU adalah web antrean dan pemesanan untuk warung UMKM: pelanggan memesan dari HP, membayar tunai di kasir, lalu
mendapat tiket antrean. Penjelasan lengkap: [PROJECT.md](PROJECT.md).

**Tenggat UTS 20 Desember 2026. Kode dibekukan 17 Desember malam.**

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
2. Pasang PHP 8.4+, Composer, Node.js 22.12+, MySQL, dan Git. Paling mudah: [Laravel Herd](https://herd.laravel.com)
   (PHP, Composer, Node) dan [DBngin](https://dbngin.com) (MySQL).
3. Kenalkan dirimu ke Git: `git config --global user.name "Nama Kamu"` dan
   `git config --global user.email "email-akun-GitHub-kamu"`.
4. Ikuti **Menjalankan pertama kali** di [README](../README.md). Jangan lupa mengisi `SEED_STAFF_PASSWORD`.
5. Pastikan `composer test` hijau sebelum mulai.

Ada yang gagal? Lihat [Pemecahan masalah](#8-pemecahan-masalah).

## 3. Alur kerja harian

Mulai fitur baru (ganti `feature/kasir` dengan branch-mu):

```bash
git switch main
git pull
git switch -c feature/kasir
composer install && npm install && php artisan migrate
```

Melanjutkan di hari lain: `git switch feature/kasir`. Setelah ada hasil:

```bash
composer lint        # gagal? jalankan vendor/bin/pint, lalu ulangi
composer test
git status           # periksa: hanya berkas milik fiturmu
git add resources/views/staff/kasir          # sebut berkas atau folder yang memang kamu ubah
git commit -m "feat: tampilkan daftar pesanan kasir"
git push -u origin feature/kasir             # berikutnya cukup: git push
```

Buat PR: buka repo di GitHub, tekan **Compare & pull request**, isi template, tekan **Create pull request**.
Lalu tunggu CI hijau dan review Haziq. Diminta memperbaiki? Commit dan push lagi di branch yang sama; PR ikut berubah.

Mengambil perubahan `main` terbaru ke branch-mu (commit dulu pekerjaanmu):

```bash
git switch main
git pull
git switch feature/kasir
git merge main --no-edit
composer install && npm install && php artisan migrate
```

Muncul `CONFLICT`? Jangan menebak. Jalankan `git merge --abort`, lalu kabari Haziq.

## 4. Aturan (ringkasan [CLAUDE.md](../CLAUDE.md))

- Hanya ubah berkas di **File milik fitur ini**, ditambah centang di dokumen fitur dan [PROGRESS.md](PROGRESS.md).
  Butuh yang lain (migrasi, model, Action, Service, fitur orang lain)? Berhenti dan minta ke Haziq.
- Tidak push langsung ke `main`. Satu branch dan satu PR per fitur.
- Status pesanan hanya diubah lewat `app/Actions/Orders`. Blade tanpa query dan tanpa logika bisnis.
- Tanpa dependensi baru. Kode berbahasa Inggris, teks untuk pengguna berbahasa Indonesia.
- Tanpa kata sandi, token, atau data pribadi di kode, data contoh, dan tangkapan layar.
- `composer lint` dan `composer test` hijau sebelum commit. Pesan commit `feat:`, `fix:`, `test:`, `docs:`, atau
  `chore:`, tanpa baris `Co-Authored-By`.

## 5. Prompt siap tempel untuk AI

Jalankan AI di dalam folder repo. Untuk fitur kedua, pakai percakapan baru.

**AI tanpa akses repo (chat di web)** tidak bisa membaca berkas apa pun di laptopmu. Sebelum menempel prompt, beri
isi [CLAUDE.md](../CLAUDE.md), dokumen fiturmu di `docs/features/`, [aturan fitur](features/README.md), bagian
[arsitektur](ARCHITECTURE.md) yang relevan (minimal bagian 3, 8, dan 9), dan isi berkas yang akan diubah.
AI seperti itu juga tidak bisa menjalankan perintah: salin hasilnya ke berkas, lalu jalankan sendiri
`composer lint`, `composer test`, commit, push, dan buat PR (bagian 3).

**Irsyad**

```text
Baca CLAUDE.md, docs/ARCHITECTURE.md, docs/features/README.md, dan docs/features/kasir.md sampai habis.
Kerjakan hanya fitur Kasir di branch feature/kasir (buat dari main terbaru bila belum ada).
Hanya ubah file pada "File milik fitur ini"; selain itu hanya boleh mencentang dokumen fitur dan docs/PROGRESS.md.
Jangan mengubah migrasi, model, Action, atau Service. Ubah status pesanan hanya dengan memanggil Action yang sudah ada.
Butuh perubahan di luar itu: berhenti dan tulis permintaannya untuk Haziq.
Tulis tes wajib, lalu jalankan composer lint dan composer test sampai hijau.
Commit kecil bergaya Conventional Commits tanpa baris Co-Authored-By. Jangan push ke main.
Centang kriteria yang benar-benar selesai, push branch, lalu buat PR memakai .github/pull_request_template.md
(bila gh tidak tersedia, tuliskan isinya untuk saya tempel).
Terakhir, jelaskan apa yang kamu ubah dan kenapa dengan bahasa sederhana supaya bisa saya jelaskan di video.
```

**Jendriadi, fitur 1**

```text
Baca CLAUDE.md, docs/ARCHITECTURE.md, docs/features/README.md, dan docs/features/jelajah-warung.md sampai habis.
Saya pemilik TAMPILAN. Kerjakan di branch feature/jelajah-warung (buat dari main terbaru bila belum ada).
Acuan tampilan adalah gambar desain yang saya tempelkan (01 Landing, 02 Beranda, 03 Menu warung);
warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9. Bila gambarnya belum saya tempelkan, minta dulu.
Hanya ubah markup dan kelas Tailwind di resources/views/customer/{landing,home,umkm} dan
resources/views/components/{umkm,menu}; selain itu hanya boleh mencentang dokumen fitur dan docs/PROGRESS.md.
Jangan mengubah controller, migrasi, model, Action, Service, atau JavaScript. Pertahankan atribut x-* dan aria-label.
Butuh perubahan di luar itu: berhenti dan tulis permintaannya untuk Haziq.
Tes wajib sudah ada (HomePageTest, UmkmShowTest): jaga tetap hijau tanpa mengubah tesnya.
Jalankan composer lint dan composer test, cek pada lebar 390 px.
Commit kecil tanpa baris Co-Authored-By, centang kriteria yang selesai, push branch, buat PR memakai template,
lalu jelaskan hasilnya dengan bahasa sederhana.
```

**Jendriadi, fitur 2** (setelah PR fitur 1 dibuat)

```text
Baca CLAUDE.md, docs/ARCHITECTURE.md, docs/features/README.md, dan docs/features/pesan-dan-keranjang.md sampai habis.
Saya pemilik TAMPILAN. Buat branch feature/pesan-dan-keranjang dari main terbaru.
Acuan tampilan adalah gambar desain yang saya tempelkan (03c Ringkasan dan bar pesan di 03 Menu warung);
warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9. Bila gambarnya belum saya tempelkan, minta dulu.
Hanya ubah markup dan kelas Tailwind di resources/views/components/order/cart-sheet.blade.php dan
resources/views/components/ui/sheet.blade.php; selain itu hanya boleh mencentang dokumen fitur dan docs/PROGRESS.md.
Di sheet.blade.php jangan mengubah props, slot, atau atribut Alpine.
Jangan mengubah cart.js, controller, request, migrasi, model, Action, atau Service.
Pertahankan form, atribut name, dan atribut x-*.
Butuh perubahan di luar itu: berhenti dan tulis permintaannya untuk Haziq.
Tes wajib sudah ada (PlaceOrderValidationTest, OrderFlowTest): jaga tetap hijau tanpa mengubah tesnya.
Jalankan composer lint dan composer test, cek pada lebar 390 px.
Commit kecil tanpa baris Co-Authored-By, centang kriteria yang selesai, push branch, buat PR memakai template,
lalu jelaskan hasilnya dengan bahasa sederhana.
```

**Bintang, fitur 1**

```text
Baca CLAUDE.md, docs/ARCHITECTURE.md, docs/features/README.md, dan docs/features/tiket-pelanggan.md sampai habis.
Saya pemilik TAMPILAN. Kerjakan di branch feature/tiket-pelanggan (buat dari main terbaru bila belum ada).
Acuan tampilan adalah gambar desain yang saya tempelkan (04, 04b, 05, 06, 09, 05b, 05c);
warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9. Bila gambarnya belum saya tempelkan, minta dulu.
Hanya ubah markup dan kelas Tailwind pada "File milik fitur ini"; selain itu hanya boleh mencentang dokumen fitur
dan docs/PROGRESS.md. Jangan mengubah controller, x-order.live, JavaScript, migrasi, model, Action, atau Service.
Pertahankan atribut x-text yang membaca variabel order.
Butuh perubahan di luar itu: berhenti dan tulis permintaannya untuk Haziq.
Tes wajib sudah ada (OrderShowTest, OrderStatusPayloadTest): jaga tetap hijau tanpa mengubah tesnya.
Jalankan composer lint dan composer test, cek tiap status pada lebar 390 px (cara di docs/PANDUAN-TIM.md bagian 6).
Commit kecil tanpa baris Co-Authored-By, centang kriteria yang selesai, push branch, buat PR memakai template,
lalu jelaskan hasilnya dengan bahasa sederhana.
```

**Bintang, fitur 2** (setelah PR fitur 1 dibuat)

```text
Baca CLAUDE.md, docs/ARCHITECTURE.md, docs/features/README.md, dan docs/features/dapur.md sampai habis.
Buat branch feature/dapur-statis dari main terbaru.
Acuan tampilan adalah gambar desain yang saya tempelkan (08 Papan dapur);
warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9. Bila gambarnya belum saya tempelkan, minta dulu.
Hanya ubah file pada "File milik fitur ini"; selain itu hanya boleh mencentang dokumen fitur dan docs/PROGRESS.md.
Pakai data tiruan di view dengan komentar {{-- DATA TIRUAN: ganti di Fase 2 --}}; tombol "Siap" belum berfungsi.
Jangan mengubah controller, migrasi, model, Action, atau Service.
Butuh perubahan di luar itu: berhenti dan tulis permintaannya untuk Haziq.
Tulis tes wajib DapurPageTest, lalu jalankan composer lint dan composer test, cek pada lebar 1280 px.
Commit kecil tanpa baris Co-Authored-By, centang kriteria yang selesai, push branch, buat PR memakai template,
lalu jelaskan hasilnya dengan bahasa sederhana.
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

- Buat folder `database/seeders/data/` lalu berkas `umkms.json` sesuai [format](seed-format.md).
- Begitu berkas itu ada, ia **menggantikan seluruh** data bawaan: isi kelima warung. Pertahankan `slug` yang sekarang
  (misalnya `warung-bu-sari`) supaya alamat akun contoh tidak berubah.
- Semua nama, alamat, dan telepon harus rekaan. Foto di `database/seeders/images/` harus bebas hak cipta.
- Cek dengan `php artisan migrate:fresh --seed`.
- Pengujian manual dicatat apa adanya di [TESTING.md](TESTING.md). MT-05 sampai MT-09 menunggu layar kasir selesai.

## 8. Pemecahan masalah

**PHP lebih lama dari 8.4.** `composer install` atau `php artisan` menolak dengan pesan tentang versi PHP
(`requires php ^8.4` atau `require a PHP version >= 8.4.1`). Cek `php -v`. Di Herd, pilih PHP 8.4, tutup terminal,
buka lagi, lalu ulangi `composer install`.

**MySQL belum menyala.** Muncul `SQLSTATE[HY000] [2002] Connection refused`. Nyalakan MySQL (di DBngin tekan Start;
Homebrew: `brew services start mysql`). `Unknown database 'laku'` berarti basis datanya belum dibuat;
`Access denied` berarti `DB_USERNAME` atau `DB_PASSWORD` di `.env` salah.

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

