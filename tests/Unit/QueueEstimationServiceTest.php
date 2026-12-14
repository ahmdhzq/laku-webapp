<?php

use App\Models\Order;
use App\Models\Umkm;
use App\Services\QueueEstimationService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->umkm = Umkm::factory()->create(['avg_minutes_per_order' => 5]);
    $this->service = app(QueueEstimationService::class);
});

it('menghitung pesanan di depan dan estimasinya', function (int $ahead) {
    foreach (range(1, $ahead) as $number) {
        if ($ahead > 0) {
            Order::factory()->for($this->umkm)->cooking($number)->create();
        }
    }
    $order = Order::factory()->for($this->umkm)->cooking($ahead + 1)->create();
    Order::factory()->for($this->umkm)->cooking($ahead + 2)->create(); // di belakang

    expect($this->service->aheadCount($order))->toBe($ahead)
        ->and($this->service->estimateMinutes($order))->toBe(($ahead + 1) * 5);
})->with([1, 3]);

it('menghasilkan nol pesanan di depan untuk antrean pertama', function () {
    $order = Order::factory()->for($this->umkm)->cooking(1)->create();

    expect($this->service->aheadCount($order))->toBe(0)
        ->and($this->service->estimateMinutes($order))->toBe(5);
});

it('hanya menghitung pesanan dimasak pada warung dan hari yang sama', function () {
    Order::factory()->for($this->umkm)->create();
    Order::factory()->for($this->umkm)->ready(1)->create();
    Order::factory()->for($this->umkm)->completed(2)->create();
    Order::factory()->for($this->umkm)->cancelled()->create();
    Order::factory()->for($this->umkm)->cooking(3)->create(['business_date' => today()->subDay()]);
    Order::factory()->cooking(4)->create(); // warung lain
    $order = Order::factory()->for($this->umkm)->cooking(9)->create();

    expect($this->service->aheadCount($order))->toBe(0);
});

it('menghitung antrean dan waktu tunggu warung', function () {
    Order::factory()->for($this->umkm)->cooking(1)->create();
    Order::factory()->for($this->umkm)->cooking(2)->create();
    Order::factory()->for($this->umkm)->create(); // belum dibayar
    Order::factory()->cooking(3)->create(); // warung lain

    expect($this->service->currentQueue($this->umkm))->toBe(2)
        ->and($this->service->waitMinutes($this->umkm))->toBe(10);
});
