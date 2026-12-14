# LAKU - aturan kerja untuk AI dan Human

LAKU (Layanan Antrian Kuliner UMKM) adalah platform web antrean dan pemesanan untuk banyak warung UMKM.
Pelanggan memesan dari HP, membayar tunai di kasir, dan mendapat tiket antrean elektronik.

Anggota tim: persiapan, alur git, dan pemecahan masalah ada di `docs/PANDUAN-TIM.md`.

Baca dulu: `docs/PROJECT.md` (apa dan kenapa), `docs/ARCHITECTURE.md` (struktur final),
`docs/features/README.md` dan dokumen fitur yang sedang kamu kerjakan.
Acuan tampilan adalah gambar desain yang dibagikan Haziq; AI tidak bisa membuka tautannya, jadi tempelkan tangkapan layarnya ke AI bila perlu mencocokkan tampilan. Warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9.

## Perintah

```
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev          # terminal 1
php artisan serve    # terminal 2
composer test        # Pest
composer lint        # Laravel Pint
```

## Aturan

1. Ikuti `docs/ARCHITECTURE.md`: nama tabel, kolom, rute (nama rute persis), kelas, dan folder. Jangan mengubah skema.
2. Perubahan status pesanan hanya lewat kelas di `app/Actions/Orders`. Controller tipis, Blade tanpa logika bisnis.
3. Hanya ubah file yang tercantum pada "File milik fitur ini" di dokumen fitur. Butuh perubahan di luar itu: berhenti, tulis permintaannya, minta ke Haziq.
4. Tidak ada dependensi baru tanpa persetujuan (daftar di `docs/ARCHITECTURE.md` bagian 12).
5. Kode berbahasa Inggris. Teks yang tampil ke pengguna dan URL publik berbahasa Indonesia.
6. Uang integer rupiah. Zona waktu `Asia/Jakarta`.
7. Jangan menulis kata sandi, token, atau data pribadi di kode, seeder, tes, atau dokumen. Data contoh harus jelas.
8. Setiap perubahan lulus `composer lint` dan `composer test` sebelum commit.
9. Commit kecil bergaya Conventional Commits (`feat:`, `fix:`, `test:`, `docs:`, `chore:`). Tidak ada push langsung ke `main`; satu PR per fitur.
10. Setelah selesai, centang item yang sudah beres di dokumen fitur dan `docs/PROGRESS.md` dalam PR yang sama.
11. Jangan menambahkan baris Co-Authored-By atau 'Generated with Claude Code' di pesan commit atau PR.
12. Halaman harus tampil rapi di 390px dan 1440px. Penyesuaian desktop memakai awalan `lg:` atau `xl:`, sehingga tampilan ponsel (di bawah 1024px) tidak ikut berubah. Lebar uji semua fitur, termasuk staf, adalah 390px dan 1440px; angka 1280 px di `docs/features/kasir.md` dan `dapur.md` adalah ukuran gambar desain, bukan lebar uji.

## Kalau ragu

Dokumen menang atas dugaan. Kalau dokumen bertentangan dengan kode atau dengan permintaan, berhenti dan tanyakan.
Jangan mengubah dokumen arsitektur sendiri.
