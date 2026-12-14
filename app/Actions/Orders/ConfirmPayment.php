<?php

namespace App\Actions\Orders;

use App\Actions\Orders\Concerns\TransitionsOrderStatus;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use App\Services\QueueNumberGenerator;

class ConfirmPayment
{
    use TransitionsOrderStatus;

    public function __construct(private QueueNumberGenerator $queueNumbers) {}

    public function handle(Order $order, User $actor): Order
    {
        return $this->transition($order, OrderStatus::Cooking, $actor, fn (Order $locked) => [
            'queue_number' => $this->queueNumbers->next($locked->umkm_id, $locked->business_date),
            'confirmed_at' => now(),
            'confirmed_by' => $actor->id,
        ]);
    }
}
