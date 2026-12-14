# LAKU - Progres

Cara memakai: ubah `- [ ]` menjadi `- [x]` pada item yang sudah selesai, di dalam PR yang menyelesaikannya.
GitHub menampilkan daftar ini sebagai kotak centang. Detail tiap fitur ada di `docs/features/`.

Tenggat UTS: **20 Desember 2026** (periksa jam pastinya di LMS). Bekukan kode **17 Desember malam**.

## A. Fondasi (Haziq)

- [ ] Repo GitHub, branch `main` dilindungi (wajib PR dan CI hijau)
- [x] Skeleton Laravel + MySQL + Pest + Tailwind + Alpine
- [ ] CI GitHub Actions hijau (lint, tes, build)
- [x] Semua migrasi (skema bagian 4 arsitektur)
- [x] Enum, model, relasi, factories
- [x] Seeder (5 warung, menu, jam buka, akun staf dari `.env`)
- [x] Actions pesanan (`PlaceOrder`, `ConfirmPayment`, `MarkOrderReady`, `CompleteOrder`, `CancelOrder`)
- [x] Services (nomor antrean, kode bayar, estimasi, payload status)
- [x] Semua rute terdaftar dengan nama persis, kerangka Fase 2/3 berisi `abort(501)`
- [x] Layout, token Tailwind, komponen Blade dasar
- [ ] `CLAUDE.md` dan `docs/` masuk repo, dokumen desain di `docs/design/`
- [x] Tes inti lulus (estimasi, transisi status, kode bayar, alur pesanan)

## B. Fitur Fase 1 (UTS)

| Fitur | Dokumen | Logika | Tampilan | Status |
|---|---|---|---|---|
| Jelajah warung | `features/jelajah-warung.md` | Haziq | Jendriadi | - [ ] |
| Pesan dan keranjang | `features/pesan-dan-keranjang.md` | Haziq | Jendriadi | - [ ] |
| Tiket pelanggan | `features/tiket-pelanggan.md` | Haziq | Bintang | - [ ] |
| Autentikasi staf | `features/autentikasi-staf.md` | Haziq | Haziq | - [ ] |
| Kasir | `features/kasir.md` | Irsyad | Irsyad | - [ ] |
| Kedaluwarsa pesanan | `features/kedaluwarsa-pesanan.md` | Haziq | – | - [ ] |
| Dapur (statis) | `features/dapur.md` | Bintang | Bintang | - [ ] |

Tandai kolom Status `- [x]` bila semua kriteria selesai di dokumen fitur sudah dicentang.

## C. Pengujian dan bukti UTS

- [ ] Alur penuh berjalan dari awal sampai akhir (pesan → konfirmasi → tiket → siap → selesai)
- [ ] Minimal dua pengujian awal didokumentasikan di `docs/TESTING.md`
- [ ] Hasil yang belum berhasil dicatat jujur di `docs/TESTING.md`
- [ ] Pengujian manual MT-01 sampai MT-14 dijalankan dan diisi
- [ ] Tangkapan layar tiap tahap alur disimpan di `docs/uts/screenshots/`

## D. Berkas UTS

Lihat `docs/uts/CHECKLIST.md`.

## E. Tugas 2 (minggu 9–12)

- [ ] Laravel Reverb: broadcast `OrderStatusChanged`, `realtime.js` diganti ke Echo
- [ ] Papan dapur nyata (08) dengan pembaruan langsung
- [ ] Pemilik: CRUD menu, tandai habis, jam buka, pengaturan, akun staf
- [ ] Pencarian (`search`) dan filter Beranda (buka sekarang, antrean sedikit, terdekat)
- [ ] Geolokasi untuk jarak
- [ ] Tiket saya: riwayat
- [ ] Halaman scan QR dan pembuat QR untuk pemilik (opsional, Fase 3)
- [ ] Admin: kelola warung
- [ ] Pengujian end-to-end Playwright
- [ ] Revisi diagram alur (alur kasir dan status "dimasak")
- [ ] Foto menu asli menggantikan foto contoh
