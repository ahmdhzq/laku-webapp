<?php

namespace Database\Factories;

use App\Models\Umkm;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Umkm>
 */
class UmkmFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Warung Contoh '.fake()->unique()->numberBetween(1, 99999);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'category' => fake()->randomElement(array_keys(Umkm::CATEGORIES)),
            'description' => 'Warung contoh untuk pengujian.',
            'address' => 'Jl. Contoh No. '.fake()->numberBetween(1, 200).', Kota Rekaan',
            'latitude' => -7.6051 + fake()->randomFloat(4, -0.01, 0.01),
            'longitude' => 111.9036 + fake()->randomFloat(4, -0.01, 0.01),
            'phone' => '0000-000-'.fake()->numerify('####'),
            'cover_path' => null,
            'queue_prefix' => 'A',
            'avg_minutes_per_order' => 5,
            'accepts_orders' => true,
            'is_active' => true,
        ];
    }

    /**
     * Buka setiap hari, seharian penuh.
     */
    public function open(): static
    {
        return $this->hasHours('00:00', '23:59:59');
    }

    /**
     * Libur setiap hari.
     */
    public function closed(): static
    {
        return $this->hasHours(null, null, true);
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }

    private function hasHours(?string $opensAt, ?string $closesAt, bool $isClosed = false): static
    {
        return $this->afterCreating(function (Umkm $umkm) use ($opensAt, $closesAt, $isClosed) {
            foreach (range(0, 6) as $day) {
                $umkm->openingHours()->create([
                    'day_of_week' => $day,
                    'opens_at' => $opensAt,
                    'closes_at' => $closesAt,
                    'is_closed' => $isClosed,
                ]);
            }
        });
    }
}
