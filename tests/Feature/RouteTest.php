<?php

use App\Models\Order;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Broadcast;

uses(RefreshDatabase::class);

it('mendaftarkan semua rute dengan nama dan alamat sesuai arsitektur', function () {
    $expected = [
        'landing' => 'GET welcome',
        'home' => 'GET /',
        'scan' => 'GET scan',
        'search' => 'GET cari',
        'umkm.show' => 'GET w/{umkm}',
        'order.store' => 'POST w/{umkm}/pesan',
        'order.show' => 'GET pesanan/{order}',
        'order.status' => 'GET pesanan/{order}/status',
        'order.cancel' => 'POST pesanan/{order}/batal',
        'tickets.index' => 'GET tiket',
        'login' => 'GET masuk',
        'login.store' => 'POST masuk',
        'logout' => 'POST keluar',
        'kasir.index' => 'GET kasir',
        'kasir.confirm' => 'POST kasir/pesanan/{order}/konfirmasi',
        'kasir.cancel' => 'POST kasir/pesanan/{order}/batal',
        'kasir.complete' => 'POST kasir/pesanan/{order}/selesai',
        'dapur.index' => 'GET dapur',
        'dapur.ready' => 'POST dapur/pesanan/{order}/siap',
        'owner.menu.index' => 'GET owner/menu',
        'owner.menu.create' => 'GET owner/menu/create',
        'owner.menu.store' => 'POST owner/menu',
        'owner.menu.edit' => 'GET owner/menu/{menu}/edit',
        'owner.menu.update' => 'PUT owner/menu/{menu}',
        'owner.menu.destroy' => 'DELETE owner/menu/{menu}',
        'owner.menu.toggle' => 'POST owner/menu/{menu}/toggle',
        'owner.hours.edit' => 'GET owner/jam-buka',
        'owner.hours.update' => 'PUT owner/jam-buka',
        'owner.settings.edit' => 'GET owner/pengaturan',
        'owner.settings.update' => 'PUT owner/pengaturan',
        'owner.staff.index' => 'GET owner/staf',
        'owner.staff.store' => 'POST owner/staf',
        'owner.staff.destroy' => 'DELETE owner/staf/{user}',
        'admin.umkm.index' => 'GET admin/warung',
        'admin.umkm.store' => 'POST admin/warung',
    ];

    foreach ($expected as $name => $signature) {
        $route = app('router')->getRoutes()->getByName($name);

        expect($route)->not->toBeNull("rute {$name} belum ada");
        expect($route->methods()[0].' '.$route->uri())->toBe($signature, $name);
    }
});

it('memberi 403 pada dapur.ready untuk staf warung lain', function () {
    $order = Order::factory()->cooking()->create();
    $kasir = User::factory()->kasir(Umkm::factory()->create())->create();

    $this->actingAs($kasir)->post(route('dapur.ready', $order))->assertForbidden();
});

it('menandai siap lewat dapur.ready untuk staf warung itu', function () {
    $order = Order::factory()->cooking()->create();
    $kasir = User::factory()->kasir($order->umkm)->create();

    $this->actingAs($kasir)->from('/kasir')->post(route('dapur.ready', $order))->assertRedirect('/kasir');

    expect($order->refresh()->status->value)->toBe('siap_diambil');
});

it('mengembalikan 501 pada kerangka fase berikutnya', function () {
    $owner = User::factory()->owner()->create();

    $this->actingAs($owner)->get(route('owner.menu.index'))->assertStatus(501)->assertSee('Fitur ini belum tersedia.');
    $this->get('/cari')->assertStatus(501);
    $this->get('/scan')->assertStatus(501);
});

it('hanya mengizinkan anggota warung di kanal pesanan warung', function () {
    $umkm = Umkm::factory()->create();
    $channel = Broadcast::getChannels()->get('umkm.{umkmId}.orders');

    expect($channel(User::factory()->kasir($umkm)->create(), $umkm->id))->toBeTrue()
        ->and($channel(User::factory()->kasir()->create(), $umkm->id))->toBeFalse();
});
