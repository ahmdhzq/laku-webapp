<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'menu_id' => null,
            'name' => 'Menu Contoh',
            'unit_price' => 15000,
            'qty' => 1,
            'subtotal' => 15000,
            'note' => null,
        ];
    }
}
