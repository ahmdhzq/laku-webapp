<?php

namespace Database\Seeders;

use App\Models\Umkm;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SeedData::umkms() as $data) {
            $umkm = Umkm::where('slug', $data['slug'])->firstOrFail();

            foreach ($data['menus'] as $position => $menu) {
                $umkm->menus()->updateOrCreate(['name' => $menu['name']], [
                    'description' => $menu['description'] ?? null,
                    'price' => $menu['price'],
                    'category' => $menu['category'],
                    'photo_path' => SeedData::publishImage($menu['photo'] ?? null),
                    'is_available' => $menu['is_available'] ?? true,
                    'is_best_seller' => $menu['is_best_seller'] ?? false,
                    'sort_order' => $position,
                ]);
            }
        }
    }
}
