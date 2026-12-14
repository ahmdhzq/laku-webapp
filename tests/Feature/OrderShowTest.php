<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

it('menampilkan partial yang benar untuk tiap status', function (string $state, string $partial, string $text) {
    $factory = Order::factory();
    $order = ($state === 'waiting' ? $factory : $factory->{$state}())->create();

    $this->get(route('order.show', $order->ulid))
        ->assertOk()
        ->assertViewIs('customer.order.show')
        ->assertViewHas('partial', $partial)
        ->assertSee($text);
})->with([
    ['waiting', 'waiting', 'Menutup halaman tidak membatalkan pesanan.'],
    ['cooking', 'cooking', 'pesanan di depanmu'],
    ['ready', 'ready', 'Tunjukkan layar ini di konter.'],
    ['completed', 'done', 'Pesanan selesai'],
    ['cancelled', 'cancelled', 'Tidak dibayar di kasir'],
]);

it('tidak membuka pesanan lewat id atau kode bayar', function () {
    $order = Order::factory()->create();

    $this->get("/pesanan/{$order->id}")->assertNotFound();
    $this->get("/pesanan/{$order->payment_code}")->assertNotFound();
});

it('membolehkan pemilik pesanan membatalkan saat menunggu', function () {
    $token = (string) Str::uuid();
    $order = Order::factory()->create(['guest_token' => $token]);

    $this->withCookie('laku_guest', $token)
        ->post(route('order.cancel', $order->ulid))
        ->assertRedirect(route('order.show', $order->ulid));

    expect($order->refresh()->status)->toBe(OrderStatus::Cancelled)->and($order->cancelled_by)->toBe('customer');
});

it('menolak pembatalan oleh tamu lain', function () {
    $order = Order::factory()->create();

    $this->withCookie('laku_guest', (string) Str::uuid())
        ->post(route('order.cancel', $order->ulid))
        ->assertForbidden();

    expect($order->refresh()->status)->toBe(OrderStatus::AwaitingConfirmation);
});

it('menolak pembatalan pesanan yang sudah dimasak', function () {
    $token = (string) Str::uuid();
    $order = Order::factory()->cooking()->create(['guest_token' => $token]);

    $this->withCookie('laku_guest', $token)
        ->from(route('order.show', $order->ulid))
        ->post(route('order.cancel', $order->ulid))
        ->assertSessionHasErrors('status');

    expect($order->refresh()->status)->toBe(OrderStatus::Cooking);
});

it('memisahkan tiket aktif dan riwayat milik tamu', function () {
    $token = (string) Str::uuid();
    $active = Order::factory()->create(['guest_token' => $token]);
    $done = Order::factory()->completed()->create(['guest_token' => $token]);
    Order::factory()->create(); // milik tamu lain

    $this->withCookie('laku_guest', $token)->get(route('tickets.index'))
        ->assertOk()
        ->assertViewHas('active', fn ($orders) => $orders->modelKeys() === [$active->id])
        ->assertViewHas('history', fn ($orders) => $orders->modelKeys() === [$done->id]);

    $this->withCookie('laku_guest', $token)->get(route('tickets.index', ['tab' => 'riwayat']))->assertSee($done->umkm->name);
});
