<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Orders\CancelOrder;
use App\Actions\Orders\PlaceOrder;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Middleware\GuestToken;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderStatusResource;
use App\Models\Order;
use App\Models\Umkm;
use App\Services\OrderStatusPayloadBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, Umkm $umkm, PlaceOrder $placeOrder): RedirectResponse
    {
        $order = $placeOrder->handle(
            $umkm,
            $request->validated('items'),
            GuestToken::from($request),
            note: $request->validated('note'),
        );

        return redirect()->route('order.show', $order->ulid)->with('clear_cart', $umkm->slug);
    }

    public function show(Request $request, Order $order, OrderStatusPayloadBuilder $payload): View
    {
        $order->load(['umkm', 'items']);

        return view('customer.order.show', [
            'order' => $order,
            'payload' => $payload->build($order),
            'partial' => match ($order->status) {
                OrderStatus::AwaitingConfirmation => 'waiting',
                OrderStatus::Cooking => 'cooking',
                OrderStatus::ReadyForPickup => 'ready',
                OrderStatus::Completed => 'done',
                OrderStatus::Cancelled => 'cancelled',
            },
            'canCancel' => $order->status === OrderStatus::AwaitingConfirmation && $this->owns($request, $order),
        ]);
    }

    public function status(Order $order): OrderStatusResource
    {
        return OrderStatusResource::make($order);
    }

    public function cancel(Request $request, Order $order, CancelOrder $cancelOrder): RedirectResponse
    {
        abort_unless($this->owns($request, $order), 403);

        // CancelOrder menolak bila pesanan sudah tidak menunggu konfirmasi.
        $cancelOrder->handle($order, reason: 'Dibatalkan pelanggan', cancelledBy: 'customer');

        return redirect()->route('order.show', $order->ulid)->with('status', 'Pesanan dibatalkan.');
    }

    private function owns(Request $request, Order $order): bool
    {
        return hash_equals($order->guest_token, (string) GuestToken::from($request));
    }
}
