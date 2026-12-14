<?php

namespace Database\Factories;

use App\Models\Menu;
use App\Models\Umkm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'umkm_id' => Umkm::factory(),
            'name' => 'Menu Contoh '.fake()->unique()->numberBetween(1, 99999),
            'description' => 'Menu contoh untuk pengujian.',
            'price' => fake()->numberBetween(3, 30) * 1000,
            'category' => 'makanan',
            'photo_path' => null,
            'is_available' => true,
            'is_best_seller' => false,
            'sort_order' => 0,
        ];
    }

    public function soldOut(): static
    {
        return $this->state(['is_available' => false]);
    }

    public function bestSeller(): static
    {
        return $this->state(['is_best_seller' => true]);
    }
}
