<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderStatusLog;

/**
 * Satu bentuk data status untuk polling (Fase 1) dan broadcast (Fase 2). Lihat arsitektur bagian 7.
 */
class OrderStatusPayloadBuilder
{
    private const TIMELINE_LABELS = [
        'menunggu_konfirmasi' => 'Dipesan',
        'dimasak' => 'Dikonfirmasi',
        'siap_diambil' => 'Siap diambil',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public function __construct(private QueueEstimationService $estimation) {}

    /**
     * @return array<string, mixed>
     */
    public function build(Order $order): array
    {
        $order->loadMissing('umkm');

        $inQueue = in_array($order->status, [OrderStatus::AwaitingConfirmation, OrderStatus::Cooking], true);
        $ahead = $inQueue ? $this->estimation->aheadCount($order) : 0;

        return [
            'ulid' => $order->ulid,
            'status' => $order->status->value,
            'status_label' => $order->status->label(),
            'payment_code' => $order->payment_code,
            'queue_code' => $order->queueCode,
            'ahead_count' => $ahead,
            'estimate_minutes' => $inQueue ? ($ahead + 1) * $order->umkm->avg_minutes_per_order : 0,
            'total' => $order->total,
            'timeline' => $order->statusLogs()->get()->map(fn (OrderStatusLog $log) => [
                'status' => $log->to_status->value,
                'label' => self::TIMELINE_LABELS[$log->to_status->value],
                'at' => $log->created_at->toIso8601String(),
            ])->all(),
            'updated_at' => $order->updated_at->toIso8601String(),
        ];
    }
}
