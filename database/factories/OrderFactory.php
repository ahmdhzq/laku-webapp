<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Umkm;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Factory hanya untuk data tes. Aplikasi membuat dan mengubah pesanan lewat app/Actions/Orders.
 *
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    private static int $queueNumber = 0;

    public function definition(): array
    {
        return [
            'umkm_id' => Umkm::factory(),
            'guest_token' => (string) Str::uuid(),
            'customer_name' => null,
            'business_date' => today(),
            'payment_code' => 'P-'.fake()->unique()->numerify('####'),
            'status' => OrderStatus::AwaitingConfirmation,
            'queue_number' => null,
            'total' => 15000,
            'note' => null,
            'placed_at' => now(),
        ];
    }

    public function cooking(?int $queueNumber = null): static
    {
        return $this->state(fn () => [
            'status' => OrderStatus::Cooking,
            'queue_number' => $queueNumber ?? ++self::$queueNumber,
            'confirmed_at' => now(),
        ]);
    }

    public function ready(?int $queueNumber = null): static
    {
        return $this->cooking($queueNumber)->state(fn () => [
            'status' => OrderStatus::ReadyForPickup,
            'ready_at' => now(),
        ]);
    }

    public function completed(?int $queueNumber = null): static
    {
        return $this->ready($queueNumber)->state(fn () => [
            'status' => OrderStatus::Completed,
            'completed_at' => now(),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status' => OrderStatus::Cancelled,
            'cancelled_at' => now(),
            'cancelled_by' => 'system',
            'cancel_reason' => 'Tidak dibayar di kasir',
        ]);
    }
}
