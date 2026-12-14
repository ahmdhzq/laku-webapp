<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Owner = 'owner';
    case Kasir = 'kasir';
    case Dapur = 'dapur';
}
