<?php

use App\Models\Order;
use App\Models\Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('mengembalikan JSON sesuai kontrak', function () {
    $umkm = Umkm::factory()->create(['queue_prefix' => 'A', 'avg_minutes_per_order' => 5]);
    Order::factory()->for($umkm)->cooking(11)->create();
    $order = Order::factory()->for($umkm)->cooking(12)->create(['payment_code' => 'P-4821', 'total' => 41000]);
    $order->statusLogs()->create(['to_status' => 'menunggu_konfirmasi']);
    $order->statusLogs()->create(['from_status' => 'menunggu_konfirmasi', 'to_status' => 'dimasak']);

    $response = $this->getJson(route('order.status', $order->ulid))->assertOk();

    expect(array_keys($response->json()))->toBe([
        'ulid', 'status', 'status_label', 'payment_code', 'queue_code', 'ahead_count',
        'estimate_minutes', 'total', 'timeline', 'updated_at',
    ])->and($response->json())->toMatchArray([
        'ulid' => $order->ulid,
        'status' => 'dimasak',
        'status_label' => 'Dimasak',
        'payment_code' => 'P-4821',
        'queue_code' => 'A-012',
        'ahead_count' => 1,
        'estimate_minutes' => 10,
        'total' => 41000,
    ])->and(array_column($response->json('timeline'), 'label'))->toBe(['Dipesan', 'Dikonfirmasi'])
        ->and($response->json('timeline.0.at'))->toEndWith('+07:00');
});
