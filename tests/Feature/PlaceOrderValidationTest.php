<?php

use App\Actions\Orders\CancelOrder;
use App\Actions\Orders\PlaceOrder;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->travelTo(today()->setTime(12, 0));
    $this->umkm = Umkm::factory()->open()->create();
    $this->menu = Menu::factory()->for($this->umkm)->create(['price' => 18000]);
});

function placeOrder(Umkm $umkm, array $items): Order
{
    return app(PlaceOrder::class)->handle($umkm, $items, (string) Str::uuid());
}

function expectRejected(Closure $callback, string $message): void
{
    try {
        $callback();
    } catch (ValidationException $e) {
        expect($e->getMessage())->toContain($message)->and(Order::count())->toBe(0);

        return;
    }

    test()->fail('Pesanan seharusnya ditolak.');
}

it('menolak menu yang habis', function () {
    $soldOut = Menu::factory()->for($this->umkm)->soldOut()->create();

    expectRejected(fn () => placeOrder($this->umkm, [['menu_id' => $soldOut->id, 'qty' => 1]]), 'sedang habis');
});

it('menolak menu milik warung lain', function () {
    $other = Menu::factory()->create();

    expectRejected(fn () => placeOrder($this->umkm, [['menu_id' => $other->id, 'qty' => 1]]), 'tidak tersedia di warung ini');
});

it('menolak menu yang sudah dihapus', function () {
    $this->menu->delete();

    expectRejected(fn () => placeOrder($this->umkm, [['menu_id' => $this->menu->id, 'qty' => 1]]), 'tidak tersedia');
});

it('menolak warung yang libur hari ini', function () {
    $closed = Umkm::factory()->closed()->create();
    $menu = Menu::factory()->for($closed)->create();

    expectRejected(fn () => placeOrder($closed, [['menu_id' => $menu->id, 'qty' => 1]]), 'Warung sedang tutup');
});

it('menolak di luar jam buka', function () {
    $this->umkm->openingHours()->update(['opens_at' => '08:00:00', 'closes_at' => '11:00:00']);

    expectRejected(fn () => placeOrder($this->umkm, [['menu_id' => $this->menu->id, 'qty' => 1]]), 'Warung sedang tutup');
});

it('menolak warung yang tidak menerima pesanan atau tidak aktif', function (string $column) {
    $this->umkm->update([$column => false]);

    expectRejected(fn () => placeOrder($this->umkm, [['menu_id' => $this->menu->id, 'qty' => 1]]), 'tidak menerima pesanan');
})->with(['accepts_orders', 'is_active']);

it('menolak keranjang kosong dan jumlah nol', function () {
    expectRejected(fn () => placeOrder($this->umkm, []), 'Keranjang masih kosong');
    expectRejected(fn () => placeOrder($this->umkm, [['menu_id' => $this->menu->id, 'qty' => 0]]), 'minimal 1');
});

it('mengabaikan harga dan nama dari klien', function () {
    $order = placeOrder($this->umkm, [['menu_id' => $this->menu->id, 'qty' => 3, 'price' => 1, 'unit_price' => 1, 'name' => 'Gratis']]);

    expect($order->total)->toBe(54000)
        ->and($order->items->sole()->unit_price)->toBe(18000)
        ->and($order->items->sole()->name)->toBe($this->menu->name);
});

it('menyamakan scope openNow dengan isOpenNow', function () {
    $closed = Umkm::factory()->closed()->create();

    expect(Umkm::query()->openNow()->pluck('id')->all())->toBe([$this->umkm->id])
        ->and($this->umkm->fresh()->isOpenNow())->toBeTrue()
        ->and($closed->fresh()->isOpenNow())->toBeFalse();
});

it('hanya membolehkan staf membatalkan pesanan yang sudah dimasak, dengan alasan', function () {
    $order = Order::factory()->for($this->umkm)->cooking()->create();
    $kasir = User::factory()->kasir($this->umkm)->create();
    $cancel = app(CancelOrder::class);

    expect(fn () => $cancel->handle($order, cancelledBy: 'customer'))->toThrow(ValidationException::class)
        ->and(fn () => $cancel->handle($order, cancelledBy: 'system'))->toThrow(ValidationException::class)
        ->and(fn () => $cancel->handle($order, $kasir))->toThrow(ValidationException::class);

    $cancel->handle($order, $kasir, 'Bahan habis');

    expect($order->cancelled_by)->toBe('staff')->and($order->cancel_reason)->toBe('Bahan habis');
});

it('mengabaikan harga yang dimanipulasi pada permintaan HTTP', function () {
    $this->post(route('order.store', $this->umkm), [
        'items' => [['menu_id' => $this->menu->id, 'qty' => 1, 'price' => 1, 'unit_price' => 1]],
        'total' => 1,
    ])->assertRedirect();

    expect(Order::sole()->total)->toBe(18000);
});

it('mengembalikan pesan yang jelas lewat HTTP', function () {
    $this->menu->update(['is_available' => false]);

    $this->from(route('umkm.show', $this->umkm))
        ->post(route('order.store', $this->umkm), ['items' => [['menu_id' => $this->menu->id, 'qty' => 1]]])
        ->assertRedirect(route('umkm.show', $this->umkm))
        ->assertSessionHasErrors(['items' => "{$this->menu->name} sedang habis."]);

    $this->post(route('order.store', $this->umkm), [])->assertSessionHasErrors(['items' => 'Pesanan wajib diisi.']);
});

it('membatasi pengiriman pesanan 10 per menit', function () {
    $send = fn () => $this->post(route('order.store', $this->umkm), ['items' => [['menu_id' => $this->menu->id, 'qty' => 1]]]);

    foreach (range(1, 10) as $i) {
        $send();
    }
    $send()->assertSessionHasErrors('items');

    expect(Order::count())->toBe(10);
});
