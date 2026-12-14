<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Umkm;

class QueueEstimationService
{
    /**
     * Pesanan dimasak di depan pesanan ini. Pesanan yang belum bernomor berada di belakang semuanya.
     */
    public function aheadCount(Order $order): int
    {
        return Order::query()
            ->forUmkm($order->umkm_id)
            ->where('business_date', $order->business_date)
            ->where('status', OrderStatus::Cooking)
            ->whereKeyNot($order->getKey())
            ->when($order->queue_number !== null, fn ($query) => $query->where('queue_number', '<', $order->queue_number))
            ->count();
    }

    public function estimateMinutes(Order $order): int
    {
        return ($this->aheadCount($order) + 1) * $order->umkm->avg_minutes_per_order;
    }

    /**
     * Angka "Antrean N" di halaman warung.
     */
    public function currentQueue(Umkm $umkm): int
    {
        return Order::query()
            ->forUmkm($umkm->id)
            ->where('business_date', today())
            ->where('status', OrderStatus::Cooking)
            ->count();
    }

    public function waitMinutes(Umkm $umkm): int
    {
        return $this->currentQueue($umkm) * $umkm->avg_minutes_per_order;
    }
}
