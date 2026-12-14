<?php

namespace Database\Factories;

use App\Models\Umkm;
use App\Models\UmkmOpeningHour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UmkmOpeningHour>
 */
class UmkmOpeningHourFactory extends Factory
{
    public function definition(): array
    {
        return [
            'umkm_id' => Umkm::factory(),
            'day_of_week' => fake()->numberBetween(0, 6),
            'opens_at' => '08:00',
            'closes_at' => '21:00',
            'is_closed' => false,
        ];
    }
}
