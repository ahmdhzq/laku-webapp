<?php

use App\Actions\Orders\CompleteOrder;
use App\Actions\Orders\ConfirmPayment;
use App\Actions\Orders\MarkOrderReady;
use App\Actions\Orders\PlaceOrder;
use App\Enums\OrderStatus;
use App\Events\OrderPlaced;
use App\Events\OrderStatusChanged;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Umkm;
use App\Models\User;
use App\Services\OrderStatusPayloadBuilder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->travelTo(today()->setTime(12, 0));
    $this->umkm = Umkm::factory()->open()->create(['queue_prefix' => 'A', 'avg_minutes_per_order' => 5]);
    $this->menu = Menu::factory()->for($this->umkm)->create(['price' => 18000]);
    $this->kasir = User::factory()->kasir($this->umkm)->create();
});

it('menjalankan alur pesan, konfirmasi, siap, sampai selesai', function () {
    Event::fake([OrderPlaced::class, OrderStatusChanged::class]);

    $order = app(PlaceOrder::class)->handle($this->umkm, [['menu_id' => $this->menu->id, 'qty' => 2]], (string) Str::uuid());

    expect($order->status)->toBe(OrderStatus::AwaitingConfirmation)
        ->and($order->total)->toBe(36000)
        ->and($order->payment_code)->toMatch('/^P-\d{4}$/')
        ->and($order->queueCode)->toBeNull()
        ->and($order->items->sole()->only(['name', 'unit_price', 'qty', 'subtotal']))
        ->toBe(['name' => $this->menu->name, 'unit_price' => 18000, 'qty' => 2, 'subtotal' => 36000]);

    app(ConfirmPayment::class)->handle($order, $this->kasir);

    expect($order->status)->toBe(OrderStatus::Cooking)
        ->and($order->queueCode)->toBe('A-001')
        ->and($order->confirmed_by)->toBe($this->kasir->id)
        ->and($order->confirmed_at)->not->toBeNull();

    $payload = app(OrderStatusPayloadBuilder::class)->build($order->refresh());

    expect($payload)->toMatchArray([
        'status' => 'dimasak',
        'status_label' => 'Dimasak',
        'queue_code' => 'A-001',
        'ahead_count' => 0,
        'estimate_minutes' => 5,
        'total' => 36000,
    ])->and(array_column($payload['timeline'], 'label'))->toBe(['Dipesan', 'Dikonfirmasi'])
        ->and($payload['updated_at'])->toEndWith('+07:00');

    app(MarkOrderReady::class)->handle($order, $this->kasir);
    expect($order->status)->toBe(OrderStatus::ReadyForPickup)->and($order->ready_at)->not->toBeNull();

    app(CompleteOrder::class)->handle($order, $this->kasir);
    expect($order->status)->toBe(OrderStatus::Completed)->and($order->completed_at)->not->toBeNull()
        ->and($order->statusLogs()->count())->toBe(4);

    Event::assertDispatchedTimes(OrderPlaced::class, 1);
    Event::assertDispatchedTimes(OrderStatusChanged::class, 4);
});

it('memberi nomor antrean berurutan per warung per hari', function () {
    $place = fn () => app(PlaceOrder::class)->handle($this->umkm, [['menu_id' => $this->menu->id, 'qty' => 1]], (string) Str::uuid());
    $confirm = app(ConfirmPayment::class);

    expect($confirm->handle($place(), $this->kasir)->queueCode)->toBe('A-001')
        ->and($confirm->handle($place(), $this->kasir)->queueCode)->toBe('A-002');

    $this->travelTo(today()->addDay()->setTime(12, 0));

    expect($confirm->handle($place(), $this->kasir)->queueCode)->toBe('A-001');
});

it('menolak konfirmasi kedua tanpa memakai nomor antrean baru', function () {
    $order = app(PlaceOrder::class)->handle($this->umkm, [['menu_id' => $this->menu->id, 'qty' => 1]], (string) Str::uuid());
    app(ConfirmPayment::class)->handle($order, $this->kasir);

    expect(fn () => app(ConfirmPayment::class)->handle($order, $this->kasir))->toThrow(ValidationException::class)
        ->and($this->umkm->queueCounters()->sole()->last_number)->toBe(1);
});

it('berjalan lewat HTTP: pesan, lihat tiket, status berubah, siap', function () {
    $response = $this->post(route('order.store', $this->umkm), ['items' => [['menu_id' => $this->menu->id, 'qty' => 2]]]);

    $order = Order::sole();
    $response->assertRedirect(route('order.show', $order->ulid))->assertSessionHas('clear_cart', $this->umkm->slug);
    expect($order->guest_token)->toBe($response->getCookie('laku_guest')->getValue());

    $this->get(route('order.show', $order->ulid))->assertOk()->assertSee($order->payment_code);

    app(ConfirmPayment::class)->handle($order, $this->kasir);
    $this->getJson(route('order.status', $order->ulid))->assertJson(['status' => 'dimasak', 'queue_code' => 'A-001']);

    $this->actingAs($this->kasir)->post(route('dapur.ready', $order))->assertRedirect();
    $this->getJson(route('order.status', $order->ulid))->assertJson(['status' => 'siap_diambil']);
});
