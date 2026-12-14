# LAKU - Arsitektur Final (Layanan Antrian Kuliner UMKM)

Dokumen ini adalah satu-satunya acuan struktur proyek. Simpan di `docs/ARCHITECTURE.md`.
Tujuannya: skema database, rute, dan lapisan kode ditetapkan sekarang, sehingga Tugas 2
(realtime, dapur, pemilik warung, admin) hanya mengisi kode, tidak mengubah struktur.

## 0. Prinsip

1. Monolit Laravel: Blade + Tailwind + Alpine. Tanpa Livewire, Inertia, atau SPA.
2. Platform banyak warung (multi-UMKM) sejak awal. Setiap data operasional punya `umkm_id`.
3. Semua perubahan status pesanan lewat satu pintu: kelas **Action**. Controller tipis, Blade tanpa logika bisnis.
4. Satu bentuk data status pesanan (`OrderStatusPayload`) dipakai oleh polling (UTS) dan broadcast (Tugas 2).
5. Kode (nama kelas, kolom, rute internal) berbahasa Inggris. Teks yang dilihat pengguna dan URL publik berbahasa Indonesia.
6. Uang disimpan sebagai integer rupiah. Zona waktu `Asia/Jakarta`.
7. Tidak ada dependensi baru di luar daftar di bagian 12.
8. Setiap fitur punya kontrak tertulis di `docs/features/`. Kemajuan dilacak lewat checklist di `docs/PROGRESS.md`.

## 1. Keputusan arsitektur


| Hal                 | Keputusan                                                                     | Alasan                                                        |
| ------------------- | ----------------------------------------------------------------------------- | ------------------------------------------------------------- |
| Identitas pelanggan | Tamu tanpa login. Cookie `laku_guest` (UUID) disimpan di `orders.guest_token` | Memungkinkan beberapa tiket aktif dan riwayat tanpa akun      |
| URL pesanan         | `/pesanan/{ulid}` (tidak bisa ditebak). Kode `P-4821` hanya untuk kasir       | Kode pendek mudah ditebak, tidak boleh jadi kunci akses       |
| Login staf          | Login buatan sendiri (Auth bawaan Laravel, satu halaman)                      | Tanpa paket tambahan, tanpa risiko kompatibilitas versi       |
| Peran               | `admin`, `owner`, `kasir`, `dapur` (kolom `users.role` + `users.umkm_id`)     | Cukup untuk semua layar desain                                |
| Isolasi warung      | Scope eksplisit `forUmkm($id)` + Policy. Tanpa global scope otomatis          | Mudah dibaca dan di-debug oleh tim pemula                     |
| Nomor antrean       | Tabel `queue_counters` dengan lock baris, per warung per hari                 | Atomik, tidak dobel                                           |
| Realtime            | Event domain sekarang, Reverb nanti. Klien lewat satu modul JS `realtime.js`  | Mengganti polling ke WebSocket tanpa mengubah view            |
| Foto                | Disk `public`, kolom `photo_path` nullable, ada gambar cadangan               | Tidak memblokir demo                                          |
| Basis data          | MySQL (lokal dan produksi). Tes otomatis Pest memakai SQLite di memori hanya sebagai konfigurasi tes.                         | Tes cepat. Tes konkurensi nomor antrean ditandai khusus MySQL |


## 2. Peran dan cakupan fase


| Peran            | Akses                                                                | Fase        |
| ---------------- | -------------------------------------------------------------------- | ----------- |
| Pelanggan (tamu) | Beranda, menu warung, pesan, tiket, riwayat                          | 1 (UTS)     |
| `kasir`          | Konfirmasi bayar tunai, batalkan, selesaikan                         | 1           |
| `dapur`          | Papan antrean, tandai siap                                           | 2 (Tugas 2) |
| `owner`          | Kelola menu, tandai habis, jam buka, pengaturan, akun staf warungnya | 2           |
| `admin`          | Kelola daftar warung dan akun pemilik                                | 3 (UAS)     |


Fase 1 diimplementasikan penuh. Fase 2 dan 3: migrasi, model, route bernama, controller, dan Policy
sudah ada sebagai kerangka (isi `abort(501)` dengan komentar `TODO(fase-2)`), plus tes bertanda `->todo()`.

## 3. Peta layar desain → rute → kode

Nama rute (`->name()`) wajib persis seperti ini.

### Pelanggan (layout `customer`)

430 px adalah batas kolom di bawah 1024 px. Mulai 1024 px dipakai navbar atas dan lebar maksimum max-w-6xl.


| Layar desain                   | Rute                                      | Nama            | Controller@method               | Fase |
| ------------------------------ | ----------------------------------------- | --------------- | ------------------------------- | ---- |
| 01 Landing                     | `GET /welcome`                           | `landing`       | `LandingController@__invoke`    | 1    |
| 02 Beranda                     | `GET /`                                   | `home`          | `HomeController@__invoke`       | 1    |
| 01b Scan QR                    | `GET /scan`                               | `scan`          | `ScanController@__invoke`       | 3    |
| 11 / hasil cari                | `GET /cari?q=`                            | `search`        | `SearchController@__invoke`     | 2    |
| 03 Menu warung, 03d info       | `GET /w/{umkm:slug}`                      | `umkm.show`     | `UmkmController@show`           | 1    |
| 03c Ringkasan (bottom sheet)   | tanpa rute, komponen Alpine di halaman 03 | –               | –                               | 1    |
| Kirim pesanan                  | `POST /w/{umkm:slug}/pesan`               | `order.store`   | `OrderController@store`         | 1    |
| 04, 04b, 05, 06, 09            | `GET /pesanan/{order:ulid}`               | `order.show`    | `OrderController@show`          | 1    |
| Polling status                 | `GET /pesanan/{order:ulid}/status`        | `order.status`  | `OrderController@status` (JSON) | 1    |
| Batalkan (hanya saat menunggu) | `POST /pesanan/{order:ulid}/batal`        | `order.cancel`  | `OrderController@cancel`        | 1    |
| 05b / 05c / 10 Tiket saya      | `GET /tiket?tab=aktif\|riwayat`            | `tickets.index` | `TicketController@index`        | 1    |


Layar 04, 04b, 05, 06, dan 09 adalah SATU halaman `order.show` dengan partial per status:
`menunggu_konfirmasi` → 04 (kalau `confirm_overdue` → 04b), `dimasak` → 05, `siap_diambil` → 06,
`dibatalkan` → 09, `selesai` → 06 versi selesai.

### Staf (layout `staff`, desktop; diuji di 1440 px)


| Layar             | Rute                                        | Nama                             | Peran               | Fase                             |
| ----------------- | ------------------------------------------- | -------------------------------- | ------------------- | -------------------------------- |
| 06 Login          | `GET /masuk`, `POST /masuk`, `POST /keluar` | `login`, `login.store`, `logout` | –                   | 1                                |
| 07 Kasir          | `GET /kasir`                                | `kasir.index`                    | kasir, owner        | 1                                |
| Konfirmasi        | `POST /kasir/pesanan/{order}/konfirmasi`    | `kasir.confirm`                  | kasir, owner        | 1                                |
| Batalkan          | `POST /kasir/pesanan/{order}/batal`         | `kasir.cancel`                   | kasir, owner        | 1                                |
| Selesai (diambil) | `POST /kasir/pesanan/{order}/selesai`       | `kasir.complete`                 | kasir, owner        | 1                                |
| 08 Papan dapur    | `GET /dapur`                                | `dapur.index`                    | dapur, owner        | 2                                |
| Tandai siap       | `POST /dapur/pesanan/{order}/siap`          | `dapur.ready`                    | dapur, kasir, owner | 1 (dipanggil dari halaman kasir) |


Pada Fase 1 tombol "Siap" juga tersedia di halaman kasir supaya alur bisa didemokan tanpa layar dapur.

Catatan: boilerplate menyediakan `KasirController` sebagai kerangka (`// TODO(fitur-kasir)`). Isinya dikerjakan sesuai `docs/features/kasir.md`. `ConfirmPayment`, `MarkOrderReady`, `CompleteOrder`, dan `CancelOrder` sudah jadi dan tidak diubah oleh pemilik fitur.

### Pemilik dan admin (layout `staff`)


| Rute                                                                 | Nama                         | Fase |
| -------------------------------------------------------------------- | ---------------------------- | ---- |
| `resource /owner/menu` (index, create, store, edit, update, destroy) | `owner.menu.*`               | 2    |
| `POST /owner/menu/{menu}/toggle` (tandai habis)                      | `owner.menu.toggle`          | 2    |
| `GET/PUT /owner/jam-buka`                                            | `owner.hours.edit/update`    | 2    |
| `GET/PUT /owner/pengaturan` (rata-rata menit, tutup sementara)       | `owner.settings.edit/update` | 2    |
| `resource /owner/staf` (index, store, destroy)                       | `owner.staff.*`              | 2    |
| `resource /admin/warung`                                             | `admin.umkm.*`               | 3    |


## 4. Skema database final

Semua tabel dibuat sekarang dalam migrasi bernomor berurutan. Tidak ada migrasi susulan untuk Fase 2 dan 3.

**umkms**: `id`, `name`, `slug` unik, `category` (string: nasi, mie_bakso, minuman, sate, camilan, lainnya),
`description` nullable, `address`, `latitude` decimal(10,7) nullable, `longitude` decimal(10,7) nullable,
`phone`, `cover_path` nullable, `queue_prefix` char(1) (A, B, C…), `avg_minutes_per_order` unsignedSmallInteger default 5,
`accepts_orders` bool default true (tutup sementara oleh pemilik), `is_active` bool default true (dikendalikan admin), timestamps.

**umkm_opening_hours**: `id`, `umkm_id` FK cascade, `day_of_week` tinyint (0=Minggu…6=Sabtu), `opens_at` time nullable,
`closes_at` time nullable, `is_closed` bool default false. Unik (`umkm_id`, `day_of_week`).

**menus**: `id`, `umkm_id` FK cascade, `name`, `description` nullable, `price` unsignedInteger,
`category` string (makanan, minuman, camilan), `photo_path` nullable, `is_available` bool default true,
`is_best_seller` bool default false, `sort_order` int default 0, `deleted_at` (soft delete), timestamps.

**orders**: `id`, `ulid` char(26) unik, `umkm_id` FK, `guest_token` char(36) index, `customer_name` nullable,
`business_date` date (tanggal pesan di Asia/Jakarta), `payment_code` string(8) (mis. `P-4821`),
`status` string(24), `queue_number` unsignedInteger nullable, `total` unsignedInteger, `note` nullable,
`placed_at`, `confirmed_at` nullable, `ready_at` nullable, `completed_at` nullable, `cancelled_at` nullable,
`cancel_reason` nullable, `cancelled_by` nullable (`customer`, `staff`, `system`),
`confirmed_by` FK users nullable, timestamps.
Unik: (`umkm_id`, `business_date`, `payment_code`) dan (`umkm_id`, `business_date`, `queue_number`).
Indeks: (`umkm_id`, `status`, `business_date`) dan (`guest_token`, `status`).

**order_items**: `id`, `order_id` FK cascade, `menu_id` FK nullable (`nullOnDelete`), `name`, `unit_price`, `qty`,
`subtotal`, `note` nullable. Nama dan harga disalin saat pesan.

**order_status_logs**: `id`, `order_id` FK cascade, `from_status` nullable, `to_status`, `user_id` FK nullable,
`meta` json nullable, `created_at`. Sumber data timeline "Dipesan 12.18 / Dikonfirmasi 12.20 / …".

**queue_counters**: `id`, `umkm_id` FK, `business_date` date, `last_number` unsignedInteger default 0. Unik (`umkm_id`, `business_date`).

**users** (tambahan pada tabel bawaan): `role` string default `kasir`, `umkm_id` FK nullable (null untuk admin).

Tabel bawaan Laravel (sessions, cache, jobs, failed_jobs, password_reset_tokens) dibiarkan.

## 5. Status pesanan dan transisi

Backed enum `App\Enums\OrderStatus` dengan `label()` (teks Indonesia) dan `allowedNext()`.

```
menunggu_konfirmasi → dimasak | dibatalkan
dimasak             → siap_diambil | dibatalkan
siap_diambil        → selesai
selesai, dibatalkan → (akhir)
```


| Transisi                          | Pelaku                          | Action                                    |
| --------------------------------- | ------------------------------- | ----------------------------------------- |
| (baru) → menunggu\_konfirmasi     | pelanggan                       | `PlaceOrder`                              |
| menunggu\_konfirmasi → dimasak    | kasir, owner                    | `ConfirmPayment` (memberi `queue_number`) |
| dimasak → siap\_diambil           | dapur, kasir, owner             | `MarkOrderReady`                          |
| siap\_diambil → selesai           | kasir, owner                    | `CompleteOrder`                           |
| menunggu\_konfirmasi → dibatalkan | pelanggan, kasir, owner, sistem | `CancelOrder`                             |
| dimasak → dibatalkan              | kasir, owner                    | `CancelOrder` (wajib `cancel_reason`)     |


`Role` juga backed enum (`admin`, `owner`, `kasir`, `dapur`).

## 6. Lapisan domain

```
app/Actions/Orders/   PlaceOrder, ConfirmPayment, MarkOrderReady, CompleteOrder, CancelOrder
app/Services/         QueueNumberGenerator, PaymentCodeGenerator, QueueEstimationService, OrderStatusPayloadBuilder
app/Support/          Money (format Rp), Geo (haversine)
app/Events/           OrderPlaced, OrderStatusChanged
app/Console/Commands/ ExpirePendingOrders  (jadwal tiap 5 menit)
```

Aturan setiap Action: satu method `handle()`, berjalan dalam `DB::transaction`, memeriksa transisi lewat `OrderStatus::allowedNext()`,
menulis `order_status_logs`, lalu men-dispatch `OrderStatusChanged` setelah commit. Controller tidak boleh mengubah `orders.status` langsung.

**PlaceOrder**: validasi warung aktif, `accepts_orders`, sedang buka (jam buka hari ini), semua menu milik warung itu dan `is_available`.
Hitung total dari harga di database (jangan percaya harga dari klien). Buat `payment_code` lewat `PaymentCodeGenerator`
(`P-` + 4 digit acak, unik per warung per hari, ulangi sampai unik). Simpan `guest_token` dari cookie.

**ConfirmPayment**: `QueueNumberGenerator` menaikkan `queue_counters.last_number` dengan `lockForUpdate`, memberi `queue_number`,
mengisi `confirmed_at` dan `confirmed_by`, status → `dimasak`. Tampilan nomor: `{queue_prefix}-{nomor 3 digit}` (mis. `A-012`)
lewat accessor `Order::queueCode`.

**QueueEstimationService**:

- `aheadCount(Order $o)`: jumlah pesanan warung yang sama, `business_date` sama, status `dimasak`, `queue_number` lebih kecil.
- `estimateMinutes(Order $o)` = `(aheadCount + 1) × umkm.avg_minutes_per_order`.
- `currentQueue(Umkm $u)`: jumlah pesanan berstatus `dimasak` hari ini (angka "Antrean 4").
- `waitMinutes(Umkm $u)` = `currentQueue × avg_minutes_per_order` (angka "±15 menit" di halaman warung).
Angka pada desain hanyalah contoh. Rumus inilah yang berlaku.

**ExpirePendingOrders**: pesanan `menunggu_konfirmasi` lebih tua dari `config('laku.pending_expiry_minutes')`
dibatalkan sistem (`cancelled_by = system`, alasan "Tidak dibayar di kasir").

**Umkm::isOpenNow()**: `is_active && accepts_orders` dan jam buka hari ini mencakup waktu sekarang. `Umkm::scopeOpenNow()` untuk filter.

**Jarak**: `Geo::distanceMeters(lat1, lng1, lat2, lng2)`. Titik asal pelanggan default dari `config('laku.default_origin')`
(Fase 2: dari geolokasi browser). Layar menampilkan jarak bulat ("300 m", "1,2 km").

## 7. Kontrak realtime

Satu bentuk data, dua jalur pengiriman. `OrderStatusPayloadBuilder::build(Order)` menghasilkan:

```json
{
  "ulid": "01J…",
  "status": "dimasak",
  "status_label": "Dimasak",
  "payment_code": "P-4821",
  "queue_code": "A-012",
  "ahead_count": 1,
  "estimate_minutes": 10,
  "total": 41000,
  "timeline": [
    {"status": "menunggu_konfirmasi", "label": "Dipesan", "at": "2026-12-14T12:18:00+07:00"},
    {"status": "dimasak", "label": "Dikonfirmasi", "at": "2026-12-14T12:20:00+07:00"}
  ],
  "updated_at": "2026-12-14T12:20:00+07:00"
}
```

- Fase 1: `GET /pesanan/{ulid}/status` mengembalikan JSON itu. Interval dari `config('laku.poll_interval_seconds')` (5).
- Fase 2: `OrderStatusChanged implements ShouldBroadcast`, `broadcastWith()` memakai builder yang sama. Kanal:
`order.{ulid}` (publik, ULID tidak bisa ditebak) untuk pelanggan, dan `private-umkm.{umkmId}.orders` untuk kasir dan dapur
(diotorisasi di `routes/channels.php`: staf dengan `umkm_id` sama).
- Klien: `resources/js/realtime.js` mengekspor `subscribeOrder(ulid, callback)` dan `subscribeUmkmOrders(umkmId, callback)`.
Fase 1 memakai polling. Fase 2 mengganti isi fungsi dengan Laravel Echo. View tidak berubah.
- Di Fase 1 `BROADCAST_CONNECTION=log`. Event tetap di-dispatch.

## 8. Struktur folder

```
app/
  Actions/Orders/
  Console/Commands/
  Enums/                 OrderStatus.php, Role.php
  Events/
  Http/
    Controllers/{Customer,Staff,Owner,Admin}/ + Auth/LoginController.php
    Middleware/          EnsureRole.php, GuestToken.php
    Requests/            StoreOrderRequest, StoreMenuRequest, UpdateOpeningHoursRequest, …
    Resources/           OrderStatusResource (membungkus builder)
  Models/                Umkm, UmkmOpeningHour, Menu, Order, OrderItem, OrderStatusLog, QueueCounter, User
  Policies/              OrderPolicy, MenuPolicy, UmkmPolicy
  Services/
  Support/
config/laku.php
database/{migrations,factories,seeders}
database/seeders/images/        gambar contoh menu dan warung (disalin ke disk public saat seed)
docs/{PROJECT.md,ARCHITECTURE.md,PROGRESS.md,TESTING.md,PANDUAN-TIM.md,seed-format.md,features/}
CLAUDE.md
.github/pull_request_template.md
resources/
  css/app.css                   token Tailwind
  js/{app.js,realtime.js,cart.js}
  views/
    layouts/{customer,staff,guest}.blade.php
    components/ui/              top-bar, bottom-nav, button, chip, badge, price, empty-state, sheet
    components/umkm/            row-card, strip-card, category-tile, info-card, hours-list
    components/menu/            row, best-seller-card, stepper
    components/order/           ticket, timeline, summary, status-bar (bar pesanan aktif), cart-sheet, live
    customer/{landing,home,search,scan,tickets}/  + customer/umkm/show, customer/order/show + partials/{waiting,cooking,ready,cancelled,done}
    staff/{login,kasir,dapur}/  + staff/owner/{menu,hours,settings,staff}/ + staff/admin/umkm/
routes/{web.php,channels.php}   web.php dibagi: require ke routes/customer.php, routes/staff.php
tests/{Unit,Feature,Architecture}
e2e/                            (Fase 2: Playwright, satu smoke test)
.github/workflows/ci.yml
```

Acuan tampilan adalah gambar desain yang dibagikan Haziq; AI tidak bisa membuka tautannya, jadi tempelkan tangkapan layarnya ke AI bila perlu mencocokkan tampilan. Warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9.

`config/laku.php`: `default_avg_minutes` (5), `poll_interval_seconds` (5), `pending_expiry_minutes` (30),
`payment_code_digits` (4), `default_origin` (lat, lng pusat Nganjuk), `guest_cookie` (`laku_guest`), `guest_cookie_days` (30).

## 9. Frontend

**Token** (didefinisikan sekali di `resources/css/app.css`; tema Tailwind v4 memakai `@theme`, jika skeleton memakai v3 pakai `tailwind.config.js`):


| Token                  | Nilai                                                                                    |
| ---------------------- | ---------------------------------------------------------------------------------------- |
| `primary`              | `#2E7D5B`                                                                                |
| `primary-soft`         | `#E4F1EA`                                                                                |
| `ink`                  | `#1F2B26`                                                                                |
| `muted`                | `#6B7770`                                                                                |
| `canvas`               | `#F4F6F5`                                                                                |
| `line`                 | `#DDE3E0`                                                                                |
| `warm-bg` / `warm-ink` | `#FFF0C2` / `#7A4F00`                                                                    |
| `danger`               | `#C8483D`                                                                                |
| `disabled`             | `#9AA39E`                                                                                |
| Font                   | Plus Jakarta Sans (paket `@fontsource/plus-jakarta-sans`, tanpa CDN supaya demo offline) |


Ukuran teks: nama 15 px bold, meta 12 px `muted`, teks minimum 12 px, harga bold. Radius foto 12 px.
Top bar 56 px putih, garis bawah `line`. Pemisah baris: garis putus-putus 1 px `line`.
Warna `primary` hanya untuk aksi dan status aktif. Tidak ada gradien.

**Aturan Blade**: komponen anonim di `components/`, tanpa query di view, tanpa logika status (gunakan `$order->status->label()` dan accessor).
Setiap layar desain punya satu view atau partial dengan nama sesuai peta di bagian 3.

**Keranjang**: store Alpine `cart` di `resources/js/cart.js`, disimpan di `localStorage` dengan kunci `laku.cart.{slug}`.
Dikirim sebagai `items[]` (`menu_id`, `qty`, `note`) ke `order.store`. Server menghitung ulang harga.

**Pelacakan tiket**: halaman `order.show` memanggil `subscribeOrder(ulid, render)`. Bar pesanan aktif di Beranda dan lencana tab Tiket
membaca pesanan aktif milik `guest_token` yang sama (query di View Composer, bukan di Blade).

**JavaScript inti (dibuat di boilerplate, dipakai fitur)**:

- `resources/js/cart.js`: store Alpine `cart` (`items`, `add`, `remove`, `qty`, `total`, `count`).
- `x-order.cart-sheet`: bottom sheet ringkasan lengkap dengan form ke `order.store`.
- `resources/js/realtime.js`: `subscribeOrder(ulid, cb)`.
- `x-order.live`: pembungkus yang menyimpan payload status di variabel Alpine `order` dan memperbaruinya otomatis.
Pemilik tampilan hanya menulis markup dan kelas CSS di atas komponen dan variabel ini.

## 10. Auth dan otorisasi

- Staf login dengan email + kata sandi. Setelah login: `kasir` → `/kasir`, `dapur` → `/dapur`, `owner` → `/kasir`, `admin` → `/admin/warung`.
- Middleware `role:kasir,owner` (alias `EnsureRole`). Semua rute staf juga berada di grup `auth`.
- `OrderPolicy::manage(User, Order)`: `user->umkm_id === order->umkm_id`. `MenuPolicy` dan `UmkmPolicy` serupa. Admin boleh semuanya.
- Akses pelanggan ke `order.show/status/cancel`: ULID cukup. `order.cancel` tambahan memeriksa status `menunggu_konfirmasi` dan `guest_token` cocok.
- Rate limit: `order.store` 10/menit per IP, `login.store` 5/menit.
- Kata sandi seed dibaca dari `.env` (`SEED_STAFF_PASSWORD`). Jangan ada kredensial di repo.

## 11. Pengujian dan CI

Pest. Basis data tes: SQLite memori. Pabrik (`factories`) untuk semua model.


| Tes                                | Isi                                                                                                  |
| ---------------------------------- | ---------------------------------------------------------------------------------------------------- |
| `Unit/QueueEstimationServiceTest`  | 0, 1, 3 pesanan di depan; hanya status `dimasak` yang dihitung; warung lain tidak ikut               |
| `Unit/OrderStatusTest`             | transisi sah dan tidak sah                                                                           |
| `Unit/PaymentCodeGeneratorTest`    | unik per warung per hari                                                                             |
| `Feature/OrderFlowTest`            | pesan → kasir konfirmasi → nomor antrean `A-001` → estimasi → siap → selesai                         |
| `Feature/KasirFlowTest`            | konfirmasi memberi nomor antrean, mengubah status, mencatat `confirmed_by`                           |
| `Feature/TenantIsolationTest`      | kasir warung A tidak bisa mengonfirmasi pesanan warung B (403)                                       |
| `Feature/PlaceOrderValidationTest` | menu habis, warung tutup, menu milik warung lain, harga dimanipulasi klien                           |
| `Feature/ExpirePendingOrdersTest`  | pesanan kedaluwarsa dibatalkan sistem                                                                |
| `Feature/QueueConcurrencyTest`     | ditandai `->group('mysql')`, dilewati di SQLite                                                      |
| `Architecture/ArchTest`            | controller tidak memakai `DB::` langsung; `app/Actions` hanya dipanggil dari controller atau command |
| Tes `->todo()`                     | Fase 2 dan 3 (kerangka sudah ada)                                                                    |


CI (`.github/workflows/ci.yml`): `composer install`, `pint --test`, `pest`, `npm ci && npm run build`.
Cabang `main` dilindungi: wajib CI hijau dan satu review.

## 12. Konvensi

- Dependensi tambahan yang diizinkan: `alpinejs`, `@fontsource/plus-jakarta-sans`, dan Playwright (Fase 2, hanya di `e2e/`). Selain itu, minta persetujuan dulu.
- Format kode: Laravel Pint (`composer lint`). Pintasan composer: `composer test`, `composer lint`.
- Commit: Conventional Commits (`feat:`, `fix:`, `test:`, `docs:`, `chore:`). Satu commit per perubahan yang masuk akal.
- Cabang: `feature/<topik>` atau `fix/<topik>`; tidak ada push langsung ke `main`.
- Migrasi dan perubahan skema hanya dilakukan oleh pemegang arsitektur. Kolom baru berarti pembaruan dokumen ini lebih dulu.
- Semua teks antarmuka di `lang/id/` atau ditulis langsung dalam bahasa Indonesia di Blade. Tidak ada teks Inggris yang tampil ke pengguna.
- Jangan menulis kata sandi, token, atau data pribadi di kode, seeder, tes, atau README.
- Data contoh (alamat, telepon, jam) harus jelas rekaan dan tidak memuat nomor telepon atau alamat nyata.

## 13. Cakupan boilerplate

Diimplementasikan penuh di boilerplate:
migrasi semua tabel, enum, model dan relasi, factories, seeder (membaca `database/seeders/data/umkms.json` bila ada),
semua Action dan Service, `OrderStatusPayloadBuilder`, `OrderController` (`store`, `show`, `status`, `cancel`),
`TicketController`, login staf, middleware dan Policy, `ExpirePendingOrders` beserta jadwal,
`cart.js`, `realtime.js`, `x-order.cart-sheet`, `x-order.live`, layout dan komponen dasar, token Tailwind,
view pelanggan yang berfungsi dengan gaya dasar (landing, beranda, menu warung, tiket), tes inti, CI.

Hanya kerangka (isi `abort(501)` atau `// TODO(fitur-<nama>)` dan view stub):
`KasirController` dan view kasir (`docs/features/kasir.md`), `DapurController` (`docs/features/dapur.md`),
seluruh `owner.*`, `admin.*`, `search`, `scan`, kanal broadcast, Playwright.

## 14. Dokumen proyek


| Dokumen                | Fungsi                                                           |
| ---------------------- | ---------------------------------------------------------------- |
| `CLAUDE.md`            | Aturan kerja yang dibaca otomatis oleh Claude Code dan manusia   |
| `docs/PROJECT.md`      | Definisi proyek, pengguna, alur, ruang lingkup, glosarium        |
| `docs/ARCHITECTURE.md` | Dokumen ini: struktur teknis final                               |
| `docs/PROGRESS.md`     | Checklist kemajuan seluruh proyek                                |
| `docs/TESTING.md`      | Daftar tes otomatis, pengujian manual, hasil yang belum berhasil |
| `docs/features/*.md`   | Kontrak, file milik, dan checklist per fitur                     |
| `docs/seed-format.md`  | Format data seed `umkms.json`                                    |
| `docs/PANDUAN-TIM.md`  | Panduan kerja anggota tim: persiapan, git, dan prompt AI         |

Acuan tampilan adalah gambar desain yang dibagikan Haziq; AI tidak bisa membuka tautannya, jadi tempelkan tangkapan layarnya ke AI bila perlu mencocokkan tampilan. Warna, font, dan ukuran ada di docs/ARCHITECTURE.md bagian 9.


## 15. Catatan implementasi

Keputusan yang dibuat saat membangun boilerplate dan belum diatur di bagian lain. Bila bertentangan dengan bagian
1 sampai 14, bagian 1 sampai 14 yang berlaku.

**Lingkungan dan dependensi**

- PHP minimal 8.4 karena Pest 5.
- `composer lint` hanya memeriksa (`pint --test`). Perbaikan format: `vendor/bin/pint`.
- `AGENTS.md` bawaan skeleton tidak disalin dan Laravel Boost tidak dipasang. Paket bawaan skeleton Laravel dipertahankan.

**Domain**

- Nomor antrean memakai `upsert` (membuat atau menaikkan penghitung secara atomik) lalu membacanya dengan
  `lockForUpdate`. Pola "select lalu insert" bisa deadlock di MySQL.
- Ambang `confirm_overdue` (layar 04b) adalah separuh `pending_expiry_minutes`, yaitu 15 menit pada nilai bawaan 30.
- `PlaceOrder` men-dispatch `OrderPlaced` dan `OrderStatusChanged`.
- `OrderStatusChanged` belum `ShouldBroadcast` (dikerjakan di Fase 2).
- Pesanan yang belum bernomor menghitung semua pesanan dimasak sebagai antrean di depannya. Setelah siap, selesai,
  atau dibatalkan, `ahead_count` dan `estimate_minutes` bernilai 0.
- Jam buka inklusif, jam tutup eksklusif. Jam yang melewati tengah malam belum didukung.
- Batas pesanan: 30 baris, jumlah 50 per menu, catatan 200 karakter. Riwayat tiket menampilkan 50 pesanan terakhir.
- Rate limit `order.store` dan `login.store` dihitung per alamat IP.

**Tambahan di luar struktur bagian 8**

- `app/View/Composers` (pesanan aktif tamu), `app/Actions/Orders/Concerns` (perubahan status bersama), `lang/id`.
- Komponen `x-ui.photo` (gambar cadangan), `resources/js/order-live.js`, halaman galat 501.
- Kunci config `laku.seed_staff_password`.

**Frontend dan kerangka**

- Saat status berganti, `order.show` mengambil ulang halamannya dan mengganti isi `x-order.live` tanpa muat ulang penuh.
- `subscribeUmkmOrders` masih placeholder: hanya memanggil callback berkala karena belum ada endpoint daftar pesanan.
- `KasirController` kerangka sudah memanggil `authorize('manage', $order)`.
- Seeder tidak membuat akun `admin`.
- `QueueConcurrencyTest` hanya berjalan di MySQL dengan basis data berakhiran `_test`.

## Riwayat perubahan

- 2026-12-14: versi awal. Kerangka fitur dan dokumen proyek ditambahkan.
- 2026-12-14: tambah bagian 15 Catatan implementasi; rujukan PNG desain diganti nomor dan nama layar.
- 2026-12-15: lebar layout pelanggan disesuaikan dengan tampilan desktop; lebar uji disamakan menjadi 390 px dan 1440 px.
- 2026-12-15: MySQL ditegaskan untuk semua anggota; tambah pemetaan uji proposal dan MT-15 di TESTING.md.
