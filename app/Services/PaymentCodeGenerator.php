<?php

namespace App\Services;

use App\Models\Order;
use Carbon\CarbonInterface;
use RuntimeException;

class PaymentCodeGenerator
{
    private const MAX_ATTEMPTS = 200;

    /**
     * Kode bayar acak, unik per warung per hari (mis. "P-4821").
     */
    public function generate(int $umkmId, CarbonInterface $businessDate): string
    {
        $digits = (int) config('laku.payment_code_digits');

        for ($attempt = 0; $attempt < self::MAX_ATTEMPTS; $attempt++) {
            $code = 'P-'.str_pad((string) random_int(0, 10 ** $digits - 1), $digits, '0', STR_PAD_LEFT);

            $taken = Order::query()
                ->forUmkm($umkmId)
                ->where('business_date', $businessDate->copy()->startOfDay())
                ->where('payment_code', $code)
                ->exists();

            if (! $taken) {
                return $code;
            }
        }

        throw new RuntimeException('Tidak bisa membuat kode bayar yang unik.');
    }
}
