<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

class ScanController extends Controller
{
    public function __invoke(): never
    {
        // TODO(fase-3): pindai QR warung.
        abort(501);
    }
}
