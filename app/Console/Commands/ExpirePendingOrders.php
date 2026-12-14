<?php

namespace App\Console\Commands;

use App\Actions\Orders\CancelOrder;
use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;

class ExpirePendingOrders extends Command
{
    private const REASON = 'Tidak dibayar di kasir';

    protected $signature = 'orders:expire-pending';

    protected $description = 'Batalkan pesanan yang menunggu konfirmasi melebihi batas waktu';

    public function handle(CancelOrder $cancelOrder): int
    {
        $limit = now()->subMinutes((int) config('laku.pending_expiry_minutes'));
        $cancelled = 0;

        Order::query()
            ->where('status', OrderStatus::AwaitingConfirmation)
            ->where('placed_at', '<', $limit)
            ->chunkById(100, function ($orders) use ($cancelOrder, &$cancelled) {
                foreach ($orders as $order) {
                    try {
                        $cancelOrder->handle($order, reason: self::REASON, cancelledBy: 'system');
                        $cancelled++;
                    } catch (ValidationException) {
                        // Statusnya berubah (mis. baru saja dikonfirmasi kasir): biarkan.
                    }
                }
            });

        $this->info("{$cancelled} pesanan kedaluwarsa dibatalkan.");

        return self::SUCCESS;
    }
}
