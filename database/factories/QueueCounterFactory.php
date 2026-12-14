<?php

namespace Database\Factories;

use App\Models\QueueCounter;
use App\Models\Umkm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QueueCounter>
 */
class QueueCounterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'umkm_id' => Umkm::factory(),
            'business_date' => today(),
            'last_number' => 0,
        ];
    }
}
