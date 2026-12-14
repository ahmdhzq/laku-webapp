<?php

use App\Models\Order;
use App\Models\Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

it('menampilkan warung aktif dan menyembunyikan warung tidak aktif', function () {
    Umkm::factory()->open()->create(['name' => 'Warung Tampil']);
    Umkm::factory()->inactive()->create(['name' => 'Warung Tersembunyi']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Antrean tersepi')
        ->assertSee('Warung Tampil')
        ->assertDontSee('Warung Tersembunyi')
        ->assertCookie(config('laku.guest_cookie'));
});

it('menampilkan bar pesanan aktif hanya untuk tamu pemiliknya', function () {
    $token = (string) Str::uuid();
    $order = Order::factory()->create(['guest_token' => $token]);

    $this->get(route('home'))->assertDontSee('Lihat tiket');
    $this->withCookie('laku_guest', $token)->get(route('home'))
        ->assertSee('Lihat tiket')
        ->assertSee($order->payment_code);
});

it('menampilkan landing dengan tombol ke beranda', function () {
    $this->get('/welcome')->assertOk()->assertSee('Cari warung')->assertSee(route('home'));
});
