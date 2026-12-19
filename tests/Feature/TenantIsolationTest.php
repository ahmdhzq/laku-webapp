<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->travelTo(today()->setTime(12, 0));
    $this->umkmA = Umkm::factory()->create(['queue_prefix' => 'A']);
    $this->umkmB = Umkm::factory()->create(['queue_prefix' => 'B']);
    $this->kasirA = User::factory()->kasir($this->umkmA)->create();
});

it('tidak menampilkan pesanan warung lain di halaman kasir', function () {
    Order::factory()->create(['umkm_id' => $this->umkmA->id, 'payment_code' => 'P-1111']);
    Order::factory()->create(['umkm_id' => $this->umkmB->id, 'payment_code' => 'P-2222']);

    $this->actingAs($this->kasirA)->get(route('kasir.index'))
        ->assertOk()
        ->assertSee('P-1111')
        ->assertDontSee('P-2222');
});

it('memberi 403 saat kasir warung A mengubah pesanan warung B', function () {
    $awaiting = Order::factory()->create(['umkm_id' => $this->umkmB->id]);
    $cooking = Order::factory()->cooking(1)->create(['umkm_id' => $this->umkmB->id]);
    $ready = Order::factory()->ready(2)->create(['umkm_id' => $this->umkmB->id]);

    $this->actingAs($this->kasirA)
        ->post(route('kasir.confirm', $awaiting))
        ->assertForbidden();

    $this->actingAs($this->kasirA)
        ->post(route('kasir.cancel', $awaiting), ['cancel_reason' => 'Coba'])
        ->assertForbidden();

    $this->actingAs($this->kasirA)
        ->post(route('kasir.cancel', $cooking), ['cancel_reason' => 'Coba'])
        ->assertForbidden();

    $this->actingAs($this->kasirA)
        ->post(route('dapur.ready', $cooking))
        ->assertForbidden();

    $this->actingAs($this->kasirA)
        ->post(route('kasir.complete', $ready))
        ->assertForbidden();

    expect($awaiting->refresh()->status)->toBe(OrderStatus::AwaitingConfirmation)
        ->and($cooking->refresh()->status)->toBe(OrderStatus::Cooking)
        ->and($ready->refresh()->status)->toBe(OrderStatus::ReadyForPickup);
});
