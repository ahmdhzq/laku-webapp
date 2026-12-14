# Fitur LAKU - aturan kerja dan status

Setiap fitur punya satu dokumen di folder ini: definisi, layar desain, rute, data yang tersedia, file milik fitur,
kriteria selesai (checklist), tes wajib, dan di luar cakupan.

## Aturan kerja

1. Baca `CLAUDE.md`, `docs/ARCHITECTURE.md`, dan dokumen fitur milikmu.
   Acuan tampilan adalah gambar desain yang dibagikan Haziq; AI tidak bisa membuka tautannya, jadi tempelkan tangkapan layarnya ke AI bila perlu mencocokkan tampilan. Warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9.
2. Hanya ubah file di bagian **File milik fitur ini**. Butuh perubahan lain (migrasi, model, Action, Service, fitur lain)?
   Berhenti, tulis permintaannya di PR atau pesan ke Haziq.
3. Satu branch dan satu PR per fitur. Nama branch ada di tabel di bawah.
4. `composer lint` dan `composer test` harus hijau sebelum PR dibuka.
5. Centang kriteria yang sudah selesai di dokumen fitur dan `docs/PROGRESS.md` dalam PR yang sama.
6. Haziq mereview dan melakukan merge. Tidak ada push langsung ke `main`.

## Peran di tiap fitur

- **Logika**: controller, query, pemanggilan Action, JavaScript.
- **Tampilan**: markup Blade dan kelas Tailwind agar sama dengan gambar desain. Tidak menulis query atau logika bisnis.

## Status fitur

| Fitur | Logika | Tampilan | Branch tampilan / fitur | Status |
|---|---|---|---|---|
| [Jelajah warung](jelajah-warung.md) | Haziq | Jendriadi | `feature/jelajah-warung` | - [ ] |
| [Pesan dan keranjang](pesan-dan-keranjang.md) | Haziq | Jendriadi | `feature/pesan-dan-keranjang` | - [ ] |
| [Tiket pelanggan](tiket-pelanggan.md) | Haziq | Bintang | `feature/tiket-pelanggan` | - [ ] |
| [Autentikasi staf](autentikasi-staf.md) | Haziq | Haziq | `main` (boilerplate) | - [ ] |
| [Kasir](kasir.md) | Irsyad | Irsyad | `feature/kasir` | - [ ] |
| [Kedaluwarsa pesanan](kedaluwarsa-pesanan.md) | Haziq | – | `main` (boilerplate) | - [ ] |
| [Dapur](dapur.md) | Bintang | Bintang | `feature/dapur-statis` | - [ ] |

Alur kerja untuk fitur dengan dua peran: Haziq menyediakan versi yang berfungsi dengan gaya dasar di `main`.
Pemilik tampilan lalu membuat branch dari `main` dan hanya mengubah markup dan kelas CSS.

## Prompt awal untuk Claude Code (ganti bagian dalam kurung)

```
Baca CLAUDE.md, docs/ARCHITECTURE.md, docs/features/README.md, dan docs/features/[nama-fitur].md.
Kerjakan hanya fitur itu, di file yang tercantum pada "File milik fitur ini".
Jangan mengubah migrasi, model, Action, Service, atau file fitur lain; kalau butuh, berhenti dan tulis permintaannya untuk Haziq.
Tulis tes yang diwajibkan, jalankan composer lint dan composer test, lalu commit kecil bergaya Conventional Commits.
Centang kriteria yang selesai di dokumen fitur. Setelah selesai, jelaskan apa yang kamu ubah dan kenapa
supaya saya bisa menjelaskannya di video.
```

## Templat dokumen fitur

Fitur baru memakai bagian yang sama: Definisi, Pemilik, Layar desain, Rute, Data yang tersedia,
File milik fitur ini, Kriteria selesai, Tes wajib, Di luar cakupan.
