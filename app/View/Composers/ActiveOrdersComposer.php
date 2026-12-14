<?php

namespace App\View\Composers;

use App\Http\Middleware\GuestToken;
use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pesanan aktif milik tamu untuk bar pesanan di Beranda dan lencana tab Tiket.
 */
class ActiveOrdersComposer
{
    public function __construct(private Request $request) {}

    public function compose(View $view): void
    {
        $view->with('activeOrders', $this->activeOrders());
    }

    private function activeOrders(): Collection
    {
        // Disimpan di request supaya beberapa komponen hanya memicu satu query.
        if (! $this->request->attributes->has('active_orders')) {
            $token = GuestToken::from($this->request);

            $this->request->attributes->set('active_orders', $token === null
                ? new Collection
                : Order::query()->where('guest_token', $token)->active()->with('umkm')->latest('placed_at')->latest('id')->get());
        }

        return $this->request->attributes->get('active_orders');
    }
}
