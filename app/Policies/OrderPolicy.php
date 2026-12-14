<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function before(User $user): ?bool
    {
        return $user->hasRole(Role::Admin) ? true : null;
    }

    public function manage(User $user, Order $order): bool
    {
        return $user->umkm_id !== null && $user->umkm_id === $order->umkm_id;
    }
}
