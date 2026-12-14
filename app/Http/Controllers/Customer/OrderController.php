<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Umkm;

class OrderController extends Controller
{
    public function store(Umkm $umkm): never
    {
        abort(501);
    }

    public function show(Order $order): never
    {
        abort(501);
    }

    public function status(Order $order): never
    {
        abort(501);
    }

    public function cancel(Order $order): never
    {
        abort(501);
    }
}
