<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Status pesanan berubah.
 */
class OrderStatusChanged implements ShouldDispatchAfterCommit
{
    use Dispatchable, SerializesModels;

    // TODO(fase-2): implements ShouldBroadcast. broadcastOn(): kanal `order.{ulid}` dan
    // `private-umkm.{umkmId}.orders`; broadcastWith(): OrderStatusPayloadBuilder::build().

    public function __construct(public Order $order) {}
}
