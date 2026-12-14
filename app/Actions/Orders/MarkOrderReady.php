<?php

namespace App\Actions\Orders;

use App\Actions\Orders\Concerns\TransitionsOrderStatus;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;

class MarkOrderReady
{
    use TransitionsOrderStatus;

    public function handle(Order $order, User $actor): Order
    {
        return $this->transition($order, OrderStatus::ReadyForPickup, $actor, fn () => ['ready_at' => now()]);
    }
}
