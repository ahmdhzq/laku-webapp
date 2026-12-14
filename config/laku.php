<?php

return [

    // Rata-rata menit per pesanan bila warung belum mengaturnya sendiri.
    'default_avg_minutes' => 5,

    // Interval polling status tiket (detik).
    'poll_interval_seconds' => 5,

    // Pesanan yang belum dibayar lebih lama dari ini dibatalkan sistem.
    'pending_expiry_minutes' => 30,

    // Jumlah digit kode bayar, mis. P-4821.
    'payment_code_digits' => 4,

    // Titik asal pelanggan untuk hitung jarak (pusat Nganjuk).
    'default_origin' => [
        'lat' => -7.6051,
        'lng' => 111.9036,
    ],

    // Cookie pengenal pelanggan tamu.
    'guest_cookie' => 'laku_guest',
    'guest_cookie_days' => 30,

    // Kata sandi akun staf contoh saat seeding. Kosong = dibuat acak.
    'seed_staff_password' => env('SEED_STAFF_PASSWORD'),

];
