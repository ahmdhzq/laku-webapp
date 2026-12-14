<?php

namespace App\Http\Controllers\Customer;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Middleware\GuestToken;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    private const HISTORY_LIMIT = 50;

    public function index(Request $request): View
    {
        $mine = fn () => Order::query()
            ->where('guest_token', GuestToken::from($request))
            ->with('umkm')
            ->latest('placed_at')
            ->latest('id');

        return view('customer.tickets.index', [
            'tab' => $request->query('tab') === 'riwayat' ? 'riwayat' : 'aktif',
            'active' => $mine()->active()->get(),
            'history' => $mine()->whereIn('status', OrderStatus::finished())->limit(self::HISTORY_LIMIT)->get(),
        ]);
    }
}
