<?php

namespace App\Http\Controllers\Staff;

use App\Actions\Orders\MarkOrderReady;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DapurController extends Controller
{
    public function index(): View
    {
        // TODO(fitur-dapur): UTS memakai data tiruan di view; data nyata di Fase 2.
        return view('staff.dapur.index');
    }

    /**
     * Dipanggil juga oleh tombol "Siap" di halaman kasir.
     */
    public function ready(Request $request, Order $order, MarkOrderReady $markOrderReady): RedirectResponse
    {
        $this->authorize('manage', $order);

        $markOrderReady->handle($order, $request->user());

        return back()->with('status', "Pesanan {$order->queueCode} siap diambil.");
    }
}
