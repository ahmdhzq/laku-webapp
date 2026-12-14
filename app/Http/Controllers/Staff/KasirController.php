<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

/**
 * Kerangka. Isi sesuai docs/features/kasir.md: ambil data dengan Order::forUmkm(...), ubah status
 * hanya lewat ConfirmPayment, CompleteOrder, dan CancelOrder di app/Actions/Orders.
 */
class KasirController extends Controller
{
    public function index(): View
    {
        // TODO(fitur-kasir): daftar menunggu konfirmasi, dimasak, dan siap diambil milik warung kasir.
        return view('staff.kasir.index');
    }

    public function confirm(Order $order): never
    {
        $this->authorize('manage', $order);

        // TODO(fitur-kasir): panggil ConfirmPayment::handle($order, auth()->user()).
        abort(501);
    }

    public function cancel(Order $order): never
    {
        $this->authorize('manage', $order);

        // TODO(fitur-kasir): validasi cancel_reason lalu panggil CancelOrder::handle(...).
        abort(501);
    }

    public function complete(Order $order): never
    {
        $this->authorize('manage', $order);

        // TODO(fitur-kasir): panggil CompleteOrder::handle($order, auth()->user()).
        abort(501);
    }
}
