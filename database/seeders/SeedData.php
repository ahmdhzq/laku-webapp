<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Sumber data seed: database/seeders/data/umkms.json bila ada (docs/seed-format.md),
 * selain itu data bawaan yang seluruhnya rekaan.
 */
class SeedData
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function umkms(): array
    {
        $path = database_path('seeders/data/umkms.json');

        return File::exists($path)
            ? json_decode(File::get($path), true, flags: JSON_THROW_ON_ERROR)
            : self::defaults();
    }

    /**
     * Salin gambar dari database/seeders/images ke disk publik.
     * Mengembalikan null bila berkas tidak ada, sehingga gambar cadangan dipakai.
     */
    public static function publishImage(?string $filename): ?string
    {
        if ($filename === null || $filename === '') {
            return null;
        }

        $source = database_path('seeders/images/'.basename($filename));

        if (! File::exists($source)) {
            return null;
        }

        $target = 'seed/'.basename($filename);
        Storage::disk('public')->put($target, File::get($source));

        return $target;
    }

    private static function menu(
        string $name,
        string $description,
        int $price,
        string $category,
        bool $best = false,
        bool $available = true,
    ): array {
        return [
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'category' => $category,
            'photo' => "menu-{$category}.svg",
            'is_available' => $available,
            'is_best_seller' => $best,
        ];
    }

    private static function defaults(): array
    {
        return [
            [
                'name' => 'Warung Bu Sari',
                'slug' => 'warung-bu-sari',
                'category' => 'nasi',
                'description' => 'Masakan rumahan.',
                'address' => 'Jl. Contoh No. 12, Nganjuk (alamat rekaan)',
                'latitude' => -7.6066,
                'longitude' => 111.905,
                'phone' => '0000-000-0001',
                'queue_prefix' => 'A',
                'avg_minutes_per_order' => 6,
                'cover' => 'cover-nasi.svg',
                'hours' => ['default' => ['opens_at' => '07:00', 'closes_at' => '21:00'], 'closed_days' => []],
                'menus' => [
                    self::menu('Nasi Goreng Spesial', 'Nasi goreng telur mata sapi, ayam suwir, dan kerupuk.', 18000, 'makanan', best: true),
                    self::menu('Nasi Campur', 'Nasi dengan ayam, orek tempe, sayur, dan sambal.', 16000, 'makanan', best: true),
                    self::menu('Nasi Ayam Geprek', 'Ayam goreng tepung geprek dengan sambal bawang.', 17000, 'makanan'),
                    self::menu('Nasi Pecel', 'Sayur rebus, sambal kacang, tempe, dan peyek.', 12000, 'makanan'),
                    self::menu('Rawon Daging', 'Kuah kluwek dengan daging sapi dan telur asin.', 25000, 'makanan', available: false),
                    self::menu('Es Teh Manis', 'Teh melati dingin.', 4000, 'minuman'),
                ],
            ],
            [
                'name' => 'Kedai Es Segar',
                'slug' => 'kedai-es-segar',
                'category' => 'minuman',
                'description' => 'Aneka es dan jus buah.',
                'address' => 'Jl. Contoh No. 22, Nganjuk (alamat rekaan)',
                'latitude' => -7.6037,
                'longitude' => 111.9021,
                'phone' => '0000-000-0002',
                'queue_prefix' => 'B',
                'avg_minutes_per_order' => 3,
                'cover' => 'cover-minuman.svg',
                'hours' => ['default' => ['opens_at' => '09:00', 'closes_at' => '22:00'], 'closed_days' => []],
                'menus' => [
                    self::menu('Es Campur', 'Kolang-kaling, cincau, tape, dan sirup.', 10000, 'minuman', best: true),
                    self::menu('Es Jeruk Peras', 'Jeruk peras segar.', 7000, 'minuman', best: true),
                    self::menu('Jus Alpukat', 'Alpukat dengan susu cokelat.', 12000, 'minuman'),
                    self::menu('Es Dawet', 'Dawet, santan, dan gula aren.', 8000, 'minuman'),
                    self::menu('Jus Mangga', 'Mangga segar tanpa pengawet.', 11000, 'minuman', available: false),
                    self::menu('Pisang Bakar', 'Pisang bakar cokelat keju.', 12000, 'camilan'),
                ],
            ],
            [
                'name' => 'Mie Bakso Contoh Jaya',
                'slug' => 'mie-bakso-contoh-jaya',
                'category' => 'mie_bakso',
                'description' => 'Bakso sapi dan mie ayam.',
                'address' => 'Jl. Contoh No. 32, Nganjuk (alamat rekaan)',
                'latitude' => -7.6024,
                'longitude' => 111.9072,
                'phone' => '0000-000-0003',
                'queue_prefix' => 'C',
                'avg_minutes_per_order' => 5,
                'cover' => 'cover-mie-bakso.svg',
                'hours' => ['default' => ['opens_at' => '09:00', 'closes_at' => '21:00'], 'closed_days' => []],
                'menus' => [
                    self::menu('Bakso Urat', 'Bakso urat dengan mie dan sayur.', 17000, 'makanan', best: true),
                    self::menu('Mie Ayam Biasa', 'Mie ayam kecap dengan sawi.', 12000, 'makanan', best: true),
                    self::menu('Mie Ayam Bakso', 'Mie ayam dengan dua butir bakso.', 16000, 'makanan'),
                    self::menu('Bakso Beranak', 'Satu bakso besar berisi bakso kecil.', 22000, 'makanan', available: false),
                    self::menu('Pangsit Goreng', 'Lima buah pangsit goreng.', 7000, 'camilan'),
                    self::menu('Es Jeruk', 'Jeruk peras dingin.', 6000, 'minuman'),
                ],
            ],
            [
                'name' => 'Sate Arang Contoh',
                'slug' => 'sate-arang-contoh',
                'category' => 'sate',
                'description' => 'Sate dibakar di atas arang.',
                'address' => 'Jl. Contoh No. 42, Nganjuk (alamat rekaan)',
                'latitude' => -7.6102,
                'longitude' => 111.9003,
                'phone' => '0000-000-0004',
                'queue_prefix' => 'D',
                'avg_minutes_per_order' => 8,
                'cover' => 'cover-sate.svg',
                'hours' => ['default' => ['opens_at' => '10:00', 'closes_at' => '23:00'], 'closed_days' => []],
                'menus' => [
                    self::menu('Sate Ayam', 'Sepuluh tusuk dengan bumbu kacang.', 18000, 'makanan', best: true),
                    self::menu('Sate Kambing', 'Sepuluh tusuk dengan kecap dan bawang.', 30000, 'makanan', best: true),
                    self::menu('Gulai Kambing', 'Semangkuk gulai hangat.', 20000, 'makanan', available: false),
                    self::menu('Lontong', 'Dua potong lontong.', 5000, 'makanan'),
                    self::menu('Teh Hangat', 'Teh tubruk hangat.', 4000, 'minuman'),
                ],
            ],
            [
                'name' => 'Pojok Camilan Contoh',
                'slug' => 'pojok-camilan-contoh',
                'category' => 'camilan',
                'description' => 'Gorengan dan jajanan sore.',
                'address' => 'Jl. Contoh No. 52, Nganjuk (alamat rekaan)',
                'latitude' => -7.5988,
                'longitude' => 111.911,
                'phone' => '0000-000-0005',
                'queue_prefix' => 'E',
                'avg_minutes_per_order' => 4,
                'cover' => 'cover-camilan.svg',
                'hours' => ['default' => ['opens_at' => '08:00', 'closes_at' => '22:00'], 'closed_days' => []],
                'menus' => [
                    self::menu('Tahu Crispy', 'Tahu goreng tepung dengan bubuk cabai.', 10000, 'camilan', best: true),
                    self::menu('Cireng Bumbu Rujak', 'Cireng dengan saus rujak.', 10000, 'camilan', best: true),
                    self::menu('Singkong Keju', 'Singkong empuk dengan parutan keju.', 13000, 'camilan'),
                    self::menu('Sosis Bakar', 'Dua sosis bakar saus pedas manis.', 12000, 'camilan', available: false),
                    self::menu('Es Cokelat', 'Cokelat dingin.', 9000, 'minuman'),
                ],
            ],
        ];
    }
}
