<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Events\OrderPlaced;
use App\Events\OrderStatusChanged;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Umkm;
use App\Services\PaymentCodeGenerator;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PlaceOrder
{
    public function __construct(private PaymentCodeGenerator $paymentCodes) {}

    /**
     * Harga dan nama selalu diambil dari database; nilai dari klien diabaikan.
     *
     * @param  list<array{menu_id: int|string, qty: int|string, note?: ?string}>  $items
     */
    public function handle(
        Umkm $umkm,
        array $items,
        string $guestToken,
        ?string $customerName = null,
        ?string $note = null,
    ): Order {
        // Dua pesanan bersamaan bisa mendapat kode yang sama; indeks unik menolak, lalu diulang.
        return retry(
            3,
            fn () => DB::transaction(function () use ($umkm, $items, $guestToken, $customerName, $note) {
                $umkm = Umkm::query()->with('openingHours')->findOrFail($umkm->getKey());

                $this->ensureAcceptingOrders($umkm);

                $lines = $this->buildLines($umkm, $items);

                $order = Order::create([
                    'umkm_id' => $umkm->id,
                    'guest_token' => $guestToken,
                    'customer_name' => $customerName,
                    'business_date' => today(),
                    'payment_code' => $this->paymentCodes->generate($umkm->id, today()),
                    'status' => OrderStatus::AwaitingConfirmation,
                    'total' => array_sum(array_column($lines, 'subtotal')),
                    'note' => $note,
                    'placed_at' => now(),
                ]);

                $order->items()->createMany($lines);

                $order->statusLogs()->create([
                    'from_status' => null,
                    'to_status' => OrderStatus::AwaitingConfirmation,
                ]);

                OrderPlaced::dispatch($order);
                OrderStatusChanged::dispatch($order);

                return $order;
            }, attempts: 3),
            when: fn (\Throwable $e) => $e instanceof UniqueConstraintViolationException,
        );
    }

    private function ensureAcceptingOrders(Umkm $umkm): void
    {
        if (! $umkm->is_active || ! $umkm->accepts_orders) {
            $this->fail('umkm', 'Warung ini sedang tidak menerima pesanan.');
        }

        if (! $umkm->isOpenNow()) {
            $this->fail('umkm', 'Warung sedang tutup.');
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function buildLines(Umkm $umkm, array $items): array
    {
        if ($items === []) {
            $this->fail('items', 'Keranjang masih kosong.');
        }

        $menus = Menu::query()
            ->forUmkm($umkm->id)
            ->whereKey(array_column($items, 'menu_id'))
            ->get()
            ->keyBy('id');

        return array_map(function (array $item) use ($menus) {
            $menu = $menus->get((int) $item['menu_id']);

            if ($menu === null) {
                $this->fail('items', 'Ada menu yang tidak tersedia di warung ini.');
            }

            if (! $menu->is_available) {
                $this->fail('items', "{$menu->name} sedang habis.");
            }

            $qty = (int) $item['qty'];

            if ($qty < 1) {
                $this->fail('items', 'Jumlah pesanan minimal 1.');
            }

            return [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'unit_price' => $menu->price,
                'qty' => $qty,
                'subtotal' => $menu->price * $qty,
                'note' => $item['note'] ?? null,
            ];
        }, array_values($items));
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
