<?php

use App\Console\Commands\ExpirePendingOrders;
use Illuminate\Support\Facades\Schedule;

Schedule::command(ExpirePendingOrders::class)->everyFiveMinutes()->withoutOverlapping();
