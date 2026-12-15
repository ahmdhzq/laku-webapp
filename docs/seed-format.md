# Format data seed (`database/seeders/data/umkms.json`)

`UmkmSeeder` dan `MenuSeeder` membaca berkas ini bila ada. Semua data harus jelas rekaan:
jangan memakai nama bisnis, alamat, atau nomor telepon nyata.

```json
[
  {
    "name": "Warung Bu Sari",
    "slug": "warung-bu-sari",
    "category": "nasi",
    "description": "Masakan rumahan.",
    "address": "Jl. Contoh No. 12, Surabaya Kota",
    "latitude": -7.6053,
    "longitude": 111.9036,
    "phone": "0000-000-0000",
    "queue_prefix": "A",
    "avg_minutes_per_order": 5,
    "cover": "bu-sari-cover.jpg",
    "hours": {
      "default": { "opens_at": "08:00", "closes_at": "21:00" },
      "closed_days": [0]
    },
    "menus": [
      {
        "name": "Nasi Goreng Spesial",
        "description": "Nasi goreng telur mata sapi, ayam suwir, dan kerupuk.",
        "price": 18000,
        "category": "makanan",
        "photo": "nasi-goreng.jpg",
        "is_available": true,
        "is_best_seller": true
      }
    ]
  }
]
```

Aturan:
- `category` warung: `nasi`, `mie_bakso`, `minuman`, `sate`, `camilan`, `lainnya`.
- `category` menu: `makanan`, `minuman`, `camilan`.
- `closed_days`: angka hari (0 = Minggu … 6 = Sabtu). `queue_prefix` satu huruf, unik antar warung.
- `price` integer rupiah tanpa titik.
- Foto disimpan di `database/seeders/images/` dan disalin ke disk `public` saat seed. Gunakan foto bebas hak cipta atau foto sendiri. Format JPG, PNG, WebP, dan SVG semuanya bisa; disarankan JPG di bawah 300 KB per foto (cover warung rasio sekitar 16:9, foto menu persegi).
- Isi 5 warung, tiap warung 4–7 menu. Sertakan minimal satu menu `is_available: false` dan minimal dua `is_best_seller: true`.
- Latitude dan longitude contoh di sekitar pusat kota, tidak harus lokasi nyata.

## Memasang foto sendiri

1. Taruh berkas foto di `database/seeders/images/`.
2. Di `umkms.json`, isi `cover` (warung) atau `photo` (menu) dengan nama berkas **persis sama**, termasuk huruf besar-kecil dan ekstensi, misalnya `"photo": "baso-urat.jpg"`. Windows dan Mac sering menyembunyikan ekstensi: pastikan namanya bukan `baso-urat.jpg.jpg`.
3. Jalankan `php artisan migrate:fresh --seed` (menghapus isi basis data di laptopmu), lalu muat ulang halaman. Foto hanya disalin saat seed, jadi menaruh berkas saja belum cukup.

Nama yang tidak cocok tidak menimbulkan pesan error: aplikasi diam-diam memakai gambar cadangan (ikon abu-abu).
