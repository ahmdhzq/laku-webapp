<?php

namespace App\Http\Controllers\Staff;

use App\Actions\Orders\CancelOrder;
use App\Actions\Orders\CompleteOrder;
use App\Actions\Orders\ConfirmPayment;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KasirController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->forUmkm($request->user()->umkm_id)
            ->where('business_date', today())
            ->with(['items', 'umkm']);

        return view('staff.kasir.index', [
            'awaiting' => (clone $orders)
                ->where('status', OrderStatus::AwaitingConfirmation)
                ->orderBy('placed_at')
                ->get(),
            'cooking' => (clone $orders)
                ->where('status', OrderStatus::Cooking)
                ->orderBy('queue_number')
                ->get(),
            'ready' => (clone $orders)
                ->where('status', OrderStatus::ReadyForPickup)
                ->orderBy('queue_number')
                ->get(),
        ]);
    }

    public function confirm(Request $request, Order $order, ConfirmPayment $confirmPayment): RedirectResponse
    {
        $this->authorize('manage', $order);

        $confirmPayment->handle($order, $request->user());

        return back()->with('status', "Pesanan {$order->payment_code} dikonfirmasi dengan nomor antrean {$order->queueCode}.");
    }

    public function cancel(Request $request, Order $order, CancelOrder $cancelOrder): RedirectResponse
    {
        $this->authorize('manage', $order);

        $validated = $request->validate([
            'cancel_reason' => [
                Rule::requiredIf($order->status === OrderStatus::Cooking),
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $cancelOrder->handle($order, $request->user(), $validated['cancel_reason'] ?? null, 'staff');

        return back()->with('status', "Pesanan {$order->payment_code} dibatalkan.");
    }

    public function complete(Request $request, Order $order, CompleteOrder $completeOrder): RedirectResponse
    {
        $this->authorize('manage', $order);

        $completeOrder->handle($order, $request->user());

        return back()->with('status', "Pesanan {$order->queueCode} selesai.");
    }
}
