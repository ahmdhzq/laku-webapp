<?php

namespace App\Actions\Orders;

use App\Actions\Orders\Concerns\TransitionsOrderStatus;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;

class CompleteOrder
{
    use TransitionsOrderStatus;

    public function handle(Order $order, User $actor): Order
    {
        return $this->transition($order, OrderStatus::Completed, $actor, fn () => ['completed_at' => now()]);
    }
}
