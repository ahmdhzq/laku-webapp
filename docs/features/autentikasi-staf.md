# Fitur: Autentikasi staf

## Definisi
Staf (kasir, dapur, pemilik, admin) masuk dengan email dan kata sandi. Setiap akun terikat ke satu warung (kecuali admin).

## Pemilik
Haziq (boilerplate, branch `main`).

## Layar desain
06 Login.

Acuan tampilan adalah gambar desain yang dibagikan Haziq; AI tidak bisa membuka tautannya, jadi tempelkan tangkapan layarnya ke AI bila perlu mencocokkan tampilan. Warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9.

## Rute
| Rute | Nama |
|---|---|
| `GET /masuk` | `login` |
| `POST /masuk` | `login.store` |
| `POST /keluar` | `logout` |

## Data yang tersedia
`users.role` (enum `Role`), `users.umkm_id`. Middleware alias `role:kasir,owner`. Pengalihan setelah login: kasir → `/kasir`, dapur → `/dapur`, owner → `/kasir`, admin → `/admin/warung`.

## File milik fitur ini
- `app/Http/Controllers/Auth/LoginController.php`
- `app/Http/Middleware/EnsureRole.php`
- `resources/views/staff/login.blade.php`

## Kriteria selesai
- [ ] Login berhasil mengalihkan sesuai peran
- [ ] Kredensial salah menampilkan pesan yang jelas, tanpa membocorkan apakah email terdaftar
- [ ] Rate limit 5 percobaan per menit
- [ ] Rute staf tanpa login dialihkan ke `/masuk`; peran yang salah mendapat 403
- [ ] Kata sandi akun seed dibaca dari `.env` (`SEED_STAFF_PASSWORD`), tidak ada di kode

## Tes wajib
- [ ] `Feature/StaffAuthTest`: login benar, login salah, pengalihan per peran, akses terlarang

## Di luar cakupan
Lupa kata sandi, pendaftaran mandiri, autentikasi dua langkah.
