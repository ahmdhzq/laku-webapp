<?php

use App\Models\Order;
use App\Models\Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

it('menampilkan estimasi, antrean di depan, dan rincian item pada tiket dimasak', function () {
    $umkm = Umkm::factory()->create(['avg_minutes_per_order' => 6]);
    Order::factory()->for($umkm)->cooking(1)->create();
    Order::factory()->for($umkm)->cooking(2)->create();
    $order = Order::factory()->for($umkm)->cooking(3)->create();
    $order->items()->create(['name' => 'Nasi Goreng Spesial', 'unit_price' => 18000, 'qty' => 3, 'subtotal' => 54000]);

    $this->get(route('order.show', $order->ulid))
        ->assertOk()
        ->assertSeeHtml('<span x-text="order.estimate_minutes">18</span>')
        ->assertSeeHtml('<span x-text="order.ahead_count">2</span>')
        ->assertSee('3× Nasi Goreng Spesial');
});

it('tidak membocorkan token tamu ke HTML halaman tiket', function () {
    $token = (string) Str::uuid();
    $order = Order::factory()->cooking(1)->create(['guest_token' => $token]);

    $this->withCookie('laku_guest', $token)
        ->get(route('order.show', $order->ulid))
        ->assertOk()
        ->assertDontSee($token);
});

it('hanya menampilkan tombol batal kepada pemilik pesanan', function () {
    $token = (string) Str::uuid();
    $order = Order::factory()->create(['guest_token' => $token]);

    $this->get(route('order.show', $order->ulid))->assertOk()->assertDontSee('Batalkan pesanan');
    $this->withCookie('laku_guest', $token)->get(route('order.show', $order->ulid))->assertSee('Batalkan pesanan');
});

it('menyediakan notifikasi belum dikonfirmasi dan jam pada linimasa', function () {
    $order = Order::factory()->create();

    $this->get(route('order.show', $order->ulid))->assertOk()->assertSee('Belum dikonfirmasi?');
});

it('menampilkan nama warung dan tombol pesan ulang pada pesanan dibatalkan', function () {
    $order = Order::factory()->cancelled()->create();

    $this->get(route('order.show', $order->ulid))
        ->assertOk()
        ->assertSee('Pesan ulang')
        ->assertSee($order->umkm->name);
});

it('menampilkan nomor antrean pada daftar tiket tanpa estimasi palsu', function () {
    $token = (string) Str::uuid();
    $order = Order::factory()->cooking(7)->create(['guest_token' => $token]);

    $this->withCookie('laku_guest', $token)
        ->get(route('tickets.index'))
        ->assertOk()
        ->assertSee($order->queueCode)
        ->assertDontSee('Estimasi: 0 menit');
});
