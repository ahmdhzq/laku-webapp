# LAKU - Definisi Proyek

**LAKU (Layanan Antrian Kuliner UMKM)** - "Nikmati kuliner bebas antrean."  
Proyek kelompok 07, kelas IF703, mata kuliah PPPTIK, Universitas Siber Asia.

> Selaraskan bagian ini dengan proposal Tugas 1 (bagian masalah, sasaran, MVP, dan indikator). Jika ada beda, proposal yang menang, lalu perbarui dokumen ini.

## 1. Masalah

Warung dan UMKM kuliner sering punya antrean fisik yang panjang. Pelanggan tidak tahu berapa lama harus menunggu,
pesanan dicatat manual di kasir, dan urutan pesanan mudah tertukar. Pelanggan yang tidak sabar pergi, penjual kehilangan penjualan.

## 2. Pengguna

| Pengguna | Kebutuhan |
|---|---|
| Pelanggan | Melihat warung dan menu, memesan dari HP tanpa antre, tahu perkiraan waktu tunggu dan kapan pesanan siap |
| Kasir warung | Melihat pesanan masuk, mengonfirmasi pembayaran tunai, memberi nomor antrean |
| Dapur | Melihat urutan pesanan yang harus dimasak dan menandainya siap (Tugas 2) |
| Pemilik warung | Mengelola menu, jam buka, dan akun staf (Tugas 2) |
| Admin platform | Mengelola daftar warung (opsional) |

## 3. Solusi

Aplikasi web (bukan aplikasi native) yang dipakai banyak warung sekaligus, seperti layanan pesan-antar tetapi untuk pesan-ambil di tempat.
Pelanggan membuka tautan atau memindai QR di warung dengan kamera HP, memilih menu, lalu mengirim pesanan.
Pembayaran **tunai di kasir** (tanpa pembayaran online).

## 4. Alur utama

1. Pelanggan membuka daftar warung (Beranda) atau QR warung, lalu memilih menu dan mengirim pesanan.
2. Sistem membuat pesanan berstatus **menunggu konfirmasi** dan memberi **kode bayar** (contoh `P-4821`).
3. Pelanggan menunjukkan kode ke kasir dan membayar tunai.
4. Kasir mengonfirmasi pembayaran. Sistem memberi **nomor antrean** (contoh `A-012`), status berubah ke **dimasak**, dan estimasi waktu tampil.
5. Dapur menyelesaikan pesanan, status berubah ke **siap diambil**. Pelanggan menunjukkan layar tiket di konter.
6. Pesanan selesai.

Estimasi waktu = (jumlah pesanan dimasak di depanmu + 1) × rata-rata menit per pesanan warung tersebut.

## 5. Ruang lingkup

**UTS (sampai 20 Desember 2026)**: Beranda, halaman menu, keranjang, kirim pesanan, tiket pelanggan dengan pembaruan otomatis (polling),
login staf, halaman kasir (konfirmasi, batal, siap, selesai), pembatalan pesanan tidak dibayar secara otomatis, tampilan dapur statis.

**Tugas 2 (minggu 9–12)**: papan dapur nyata dengan Laravel Reverb, kelola menu dan jam buka oleh pemilik, pencarian dan filter,
tiket saya (riwayat), pengujian end-to-end dengan Playwright.

**Di luar cakupan**: pembayaran online, aplikasi native, pengantaran, rating, ulasan, promo, dan diskon.

## 6. Indikator keberhasilan

- Pelanggan dapat memesan sampai mendapat tiket tanpa mengantre secara fisik.
- Kasir dapat mengonfirmasi pesanan dengan sekali ketuk dan nomor antrean tidak pernah dobel.
- Estimasi waktu tunggu tampil dan berubah mengikuti jumlah pesanan di depan.
- Kasir satu warung tidak dapat melihat atau mengubah pesanan warung lain.
- Seluruh pengujian otomatis lulus dan hasil yang belum berhasil dicatat di `docs/TESTING.md`.

## 7. Teknologi

Laravel 13, MySQL, Blade + Tailwind + Alpine, Laravel Reverb (Tugas 2), Pest, Playwright (Tugas 2), GitHub Actions. Basis data aplikasi adalah MySQL; tes otomatis Pest memakai SQLite di memori hanya sebagai konfigurasi tes.
Detail ada di `docs/ARCHITECTURE.md`.

## 8. Glosarium

| Istilah | Arti |
|---|---|
| UMKM / warung | Satu penjual makanan atau minuman di platform |
| Pesanan | Satu transaksi dari seorang pelanggan ke satu warung |
| Kode bayar | Kode pendek (`P-4821`) untuk ditunjukkan ke kasir. Bukan kunci akses pesanan |
| Nomor antrean | Nomor urut per warung per hari (`A-012`), diberikan saat kasir mengonfirmasi |
| Tiket | Halaman pelanggan yang menampilkan nomor antrean, status, dan estimasi |
| Antrean | Jumlah pesanan berstatus dimasak di sebuah warung |
| Tamu | Pelanggan tanpa akun, dikenali lewat cookie |
