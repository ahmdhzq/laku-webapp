<?php

namespace App\Support;

class Money
{
    public static function format(int $rupiah): string
    {
        return 'Rp'.number_format($rupiah, 0, ',', '.');
    }
}
