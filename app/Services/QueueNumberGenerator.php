<?php

namespace App\Services;

use App\Models\QueueCounter;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use LogicException;

class QueueNumberGenerator
{
    /**
     * Nomor antrean berikutnya untuk satu warung pada satu hari. Harus dipanggil di dalam transaksi:
     * baris penghitung terkunci sampai commit, sehingga nomor tidak pernah dobel.
     */
    public function next(int $umkmId, CarbonInterface $businessDate): int
    {
        if (DB::transactionLevel() === 0) {
            throw new LogicException('QueueNumberGenerator::next() harus dipanggil di dalam transaksi.');
        }

        $date = $businessDate->copy()->startOfDay();

        // Upsert atomik: membuat baris pertama hari itu atau menaikkannya, sekaligus mengambil
        // lock eksklusif. Pola "select lalu insert" bisa deadlock di MySQL.
        QueueCounter::query()->upsert(
            [['umkm_id' => $umkmId, 'business_date' => $date, 'last_number' => 1]],
            ['umkm_id', 'business_date'],
            ['last_number' => DB::raw('queue_counters.last_number + 1')],
        );

        return (int) QueueCounter::query()
            ->where('umkm_id', $umkmId)
            ->where('business_date', $date)
            ->lockForUpdate()
            ->value('last_number');
    }
}
