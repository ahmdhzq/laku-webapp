<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

class LandingController extends Controller
{
    public function __invoke(): never
    {
        abort(501);
    }
}
