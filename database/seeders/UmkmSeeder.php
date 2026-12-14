<?php

namespace Database\Seeders;

use App\Models\Umkm;
use Illuminate\Database\Seeder;

class UmkmSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SeedData::umkms() as $data) {
            $umkm = Umkm::updateOrCreate(['slug' => $data['slug']], [
                'name' => $data['name'],
                'category' => $data['category'],
                'description' => $data['description'] ?? null,
                'address' => $data['address'],
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'phone' => $data['phone'],
                'cover_path' => SeedData::publishImage($data['cover'] ?? null),
                'queue_prefix' => $data['queue_prefix'],
                'avg_minutes_per_order' => $data['avg_minutes_per_order'] ?? config('laku.default_avg_minutes'),
            ]);

            $hours = $data['hours'];
            $closedDays = $hours['closed_days'] ?? [];

            foreach (range(0, 6) as $day) {
                $isClosed = in_array($day, $closedDays, true);

                $umkm->openingHours()->updateOrCreate(['day_of_week' => $day], [
                    'opens_at' => $isClosed ? null : $hours['default']['opens_at'],
                    'closes_at' => $isClosed ? null : $hours['default']['closes_at'],
                    'is_closed' => $isClosed,
                ]);
            }
        }
    }
}
