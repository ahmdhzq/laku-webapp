<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Owner = 'owner';
    case Kasir = 'kasir';
    case Dapur = 'dapur';

    /**
     * Halaman pertama setelah masuk.
     */
    public function homeRoute(): string
    {
        return match ($this) {
            self::Kasir, self::Owner => 'kasir.index',
            self::Dapur => 'dapur.index',
            self::Admin => 'admin.umkm.index',
        };
    }
}
