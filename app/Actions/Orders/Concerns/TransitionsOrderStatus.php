<?php

namespace App\Actions\Orders\Concerns;

use App\Enums\OrderStatus;
use App\Events\OrderStatusChanged;
use App\Models\Order;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

trait TransitionsOrderStatus
{
    /**
     * Satu pintu perubahan status: kunci baris pesanan, periksa transisi, simpan, catat log,
     * lalu OrderStatusChanged dikirim setelah commit.
     *
     * @param  Closure(Order): array<string, mixed>  $attributes  dipanggil dengan baris yang sudah terkunci
     */
    private function transition(Order $order, OrderStatus $to, ?User $actor, Closure $attributes, array $meta = []): Order
    {
        $updated = DB::transaction(function () use ($order, $to, $actor, $attributes, $meta) {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            $from = $locked->status;

            if (! $from->canTransitionTo($to)) {
                throw ValidationException::withMessages([
                    'status' => "Pesanan berstatus \"{$from->label()}\" tidak bisa diubah menjadi \"{$to->label()}\".",
                ]);
            }

            $locked->fill(['status' => $to, ...$attributes($locked)])->save();

            $locked->statusLogs()->create([
                'from_status' => $from,
                'to_status' => $to,
                'user_id' => $actor?->id,
                'meta' => $meta ?: null,
            ]);

            OrderStatusChanged::dispatch($locked);

            return $locked;
        }, attempts: 3);

        // Objek milik pemanggil ikut memuat nilai terbaru.
        return $order->setRawAttributes($updated->getAttributes(), true);
    }
}
