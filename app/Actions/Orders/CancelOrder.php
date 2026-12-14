<?php

namespace App\Actions\Orders;

use App\Actions\Orders\Concerns\TransitionsOrderStatus;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class CancelOrder
{
    use TransitionsOrderStatus;

    /**
     * @param  'customer'|'staff'|'system'|null  $cancelledBy  default: 'staff' bila ada $actor, selain itu 'system'
     */
    public function handle(Order $order, ?User $actor = null, ?string $reason = null, ?string $cancelledBy = null): Order
    {
        $cancelledBy ??= $actor ? 'staff' : 'system';
        $reason = filled($reason) ? trim($reason) : null;

        return $this->transition($order, OrderStatus::Cancelled, $actor, function (Order $locked) use ($reason, $cancelledBy) {
            // Pesanan yang sudah dimasak hanya boleh dibatalkan staf, dengan alasan.
            if ($locked->status === OrderStatus::Cooking) {
                if ($cancelledBy !== 'staff') {
                    throw ValidationException::withMessages([
                        'status' => 'Pesanan sudah dimasak dan tidak bisa dibatalkan.',
                    ]);
                }

                if ($reason === null) {
                    throw ValidationException::withMessages([
                        'cancel_reason' => 'Alasan pembatalan wajib diisi untuk pesanan yang sudah dimasak.',
                    ]);
                }
            }

            return [
                'cancelled_at' => now(),
                'cancelled_by' => $cancelledBy,
                'cancel_reason' => $reason,
            ];
        }, array_filter(['reason' => $reason, 'cancelled_by' => $cancelledBy]));
    }
}
