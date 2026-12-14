<?php

use App\Actions\Orders\ConfirmPayment;
use App\Models\Order;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Concurrency;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

/*
 * Butuh MySQL sungguhan dan basis data khusus tes (nama berakhiran _test):
 *   DB_CONNECTION=mysql DB_DATABASE=laku_test vendor/bin/pest --group=mysql
 */
it('tidak menghasilkan nomor antrean ganda saat konfirmasi bersamaan', function () {
    // Data harus ter-commit agar terlihat proses lain, jadi pakai koneksi di luar transaksi tes.
    config()->set('database.connections.committed', config('database.connections.mysql'));
    DB::setDefaultConnection('committed');

    $umkm = Umkm::factory()->create();
    $kasir = User::factory()->kasir($umkm)->create();
    $orders = Order::factory()->for($umkm)->count(8)->create();

    try {
        $userId = $kasir->id;
        $tasks = $orders->map(fn (Order $order) => confirmTask($order->id, $userId))->all();

        $numbers = Concurrency::driver('process')->run($tasks);

        sort($numbers);
        expect($numbers)->toBe(range(1, 8));
    } finally {
        Order::query()->where('umkm_id', $umkm->id)->delete();
        DB::table('queue_counters')->where('umkm_id', $umkm->id)->delete();
        $kasir->delete();
        $umkm->delete();
        DB::setDefaultConnection('mysql');
    }
})->group('mysql')->skip(
    fn () => DB::getDriverName() !== 'mysql' || ! str_ends_with((string) DB::getDatabaseName(), '_test'),
    'Butuh MySQL dengan basis data berakhiran _test.',
);

function confirmTask(int $orderId, int $userId): Closure
{
    return static fn () => app(ConfirmPayment::class)
        ->handle(Order::findOrFail($orderId), User::findOrFail($userId))
        ->queue_number;
}
