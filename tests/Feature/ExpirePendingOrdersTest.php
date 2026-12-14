<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('membatalkan hanya pesanan menunggu yang melewati batas', function () {
    $old = Order::factory()->create(['placed_at' => now()->subMinutes(31)]);
    $fresh = Order::factory()->create(['placed_at' => now()->subMinutes(29)]);
    $cooking = Order::factory()->cooking()->create(['placed_at' => now()->subHours(2)]);
    $ready = Order::factory()->ready()->create(['placed_at' => now()->subHours(2)]);

    $this->artisan('orders:expire-pending')->assertSuccessful();

    expect($old->refresh()->status)->toBe(OrderStatus::Cancelled)
        ->and($old->cancelled_by)->toBe('system')
        ->and($old->cancel_reason)->toBe('Tidak dibayar di kasir')
        ->and($old->cancelled_at)->not->toBeNull()
        ->and($fresh->refresh()->status)->toBe(OrderStatus::AwaitingConfirmation)
        ->and($cooking->refresh()->status)->toBe(OrderStatus::Cooking)
        ->and($ready->refresh()->status)->toBe(OrderStatus::ReadyForPickup);

    $log = $old->statusLogs()->sole();

    expect($log->to_status)->toBe(OrderStatus::Cancelled)
        ->and($log->user_id)->toBeNull()
        ->and($log->meta)->toMatchArray(['cancelled_by' => 'system']);
});

it('terjadwal tiap 5 menit', function () {
    $event = collect(app(Schedule::class)->events())
        ->first(fn ($event) => str_contains((string) $event->command, 'orders:expire-pending'));

    expect($event?->expression)->toBe('*/5 * * * *');
});
