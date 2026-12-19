<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->travelTo(today()->setTime(12, 0));
    $this->umkm = Umkm::factory()->create(['queue_prefix' => 'A']);
    $this->kasir = User::factory()->kasir($this->umkm)->create();
});

it('menampilkan pesanan menunggu konfirmasi dengan kode bayar, waktu, item, dan total', function () {
    $order = Order::factory()->create([
        'umkm_id' => $this->umkm->id,
        'payment_code' => 'P-4821',
        'total' => 36000,
        'placed_at' => today()->setTime(12, 18),
    ]);
    OrderItem::factory()->for($order)->create([
        'name' => 'Nasi Goreng Spesial',
        'qty' => 2,
        'unit_price' => 18000,
        'subtotal' => 36000,
    ]);

    $this->actingAs($this->kasir)->get(route('kasir.index'))
        ->assertOk()
        ->assertSee('Menunggu konfirmasi')
        ->assertSee('P-4821')
        ->assertSee('12.18')
        ->assertSee('2× Nasi Goreng Spesial')
        ->assertSee('Rp36.000')
        ->assertSee('Konfirmasi pembayaran')
        ->assertSee(route('kasir.confirm', $order));
});

it('memisahkan daftar dimasak dan siap diambil serta mengabaikan pesanan lain', function () {
    $cooking = Order::factory()->cooking(12)->create(['umkm_id' => $this->umkm->id]);
    OrderItem::factory()->for($cooking)->create(['name' => 'Es Teh Manis']);

    $ready = Order::factory()->ready(11)->create(['umkm_id' => $this->umkm->id]);
    OrderItem::factory()->for($ready)->create(['name' => 'Nasi Campur']);

    Order::factory()->create(['payment_code' => 'P-9999']);
    Order::factory()->create([
        'umkm_id' => $this->umkm->id,
        'business_date' => today()->subDay(),
        'payment_code' => 'P-8888',
    ]);
    Order::factory()->completed(10)->create(['umkm_id' => $this->umkm->id]);

    $this->actingAs($this->kasir)->get(route('kasir.index'))
        ->assertOk()
        ->assertSee('Dimasak')
        ->assertSee('Siap diambil')
        ->assertSee('A-012')
        ->assertSee('A-011')
        ->assertSee('Es Teh Manis')
        ->assertSee('Nasi Campur')
        ->assertSee('Siap')
        ->assertSee('Selesai')
        ->assertSee(route('dapur.ready', $cooking))
        ->assertSee(route('kasir.complete', $ready))
        ->assertDontSee('P-9999')
        ->assertDontSee('P-8888')
        ->assertDontSee('A-010');
});

it('mengonfirmasi pembayaran: memberi nomor antrean, mengubah status, dan mencatat petugas', function () {
    $first = Order::factory()->create(['umkm_id' => $this->umkm->id, 'payment_code' => 'P-1001']);
    $second = Order::factory()->create(['umkm_id' => $this->umkm->id, 'payment_code' => 'P-1002']);

    $this->actingAs($this->kasir)
        ->from(route('kasir.index'))
        ->post(route('kasir.confirm', $first))
        ->assertRedirect(route('kasir.index'))
        ->assertSessionHas('status');

    $first->refresh();
    expect($first->status)->toBe(OrderStatus::Cooking)
        ->and($first->queue_number)->toBe(1)
        ->and($first->queueCode)->toBe('A-001')
        ->and($first->confirmed_by)->toBe($this->kasir->id)
        ->and($first->confirmed_at)->not->toBeNull();

    $this->actingAs($this->kasir)->get(route('kasir.index'))
        ->assertOk()
        ->assertViewHas('cooking', fn ($orders) => $orders->modelKeys() === [$first->id])
        ->assertSee('A-001');

    $this->actingAs($this->kasir)
        ->post(route('kasir.confirm', $second))
        ->assertRedirect();

    expect($second->refresh()->queueCode)->toBe('A-002');
});

it('menandai pesanan siap dari tombol Siap di halaman kasir', function () {
    $order = Order::factory()->cooking(1)->create(['umkm_id' => $this->umkm->id]);

    $this->actingAs($this->kasir)
        ->from(route('kasir.index'))
        ->post(route('dapur.ready', $order))
        ->assertRedirect(route('kasir.index'))
        ->assertSessionHas('status');

    expect($order->refresh()->status)->toBe(OrderStatus::ReadyForPickup)
        ->and($order->ready_at)->not->toBeNull();
});

it('menyelesaikan pesanan yang sudah siap diambil', function () {
    $order = Order::factory()->ready(1)->create(['umkm_id' => $this->umkm->id]);

    $this->actingAs($this->kasir)
        ->from(route('kasir.index'))
        ->post(route('kasir.complete', $order))
        ->assertRedirect(route('kasir.index'))
        ->assertSessionHas('status');

    expect($order->refresh()->status)->toBe(OrderStatus::Completed)
        ->and($order->completed_at)->not->toBeNull();
});

it('membatalkan pesanan yang menunggu konfirmasi tanpa alasan', function () {
    $order = Order::factory()->create(['umkm_id' => $this->umkm->id]);

    $this->actingAs($this->kasir)
        ->from(route('kasir.index'))
        ->post(route('kasir.cancel', $order))
        ->assertRedirect(route('kasir.index'))
        ->assertSessionHas('status');

    $order->refresh();
    expect($order->status)->toBe(OrderStatus::Cancelled)
        ->and($order->cancelled_by)->toBe('staff')
        ->and($order->cancel_reason)->toBeNull()
        ->and($order->cancelled_at)->not->toBeNull();
});

it('mewajibkan alasan saat membatalkan pesanan yang sudah dimasak', function () {
    $order = Order::factory()->cooking(1)->create(['umkm_id' => $this->umkm->id]);

    $this->actingAs($this->kasir)
        ->from(route('kasir.index'))
        ->post(route('kasir.cancel', $order))
        ->assertRedirect(route('kasir.index'))
        ->assertSessionHasErrors('cancel_reason');

    expect($order->refresh()->status)->toBe(OrderStatus::Cooking);

    $this->actingAs($this->kasir)
        ->from(route('kasir.index'))
        ->post(route('kasir.cancel', $order), ['cancel_reason' => 'Bahan habis'])
        ->assertRedirect(route('kasir.index'))
        ->assertSessionHasNoErrors();

    $order->refresh();
    expect($order->status)->toBe(OrderStatus::Cancelled)
        ->and($order->cancel_reason)->toBe('Bahan habis')
        ->and($order->cancelled_by)->toBe('staff');
});
