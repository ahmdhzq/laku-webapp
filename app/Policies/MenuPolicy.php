<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Menu;
use App\Models\User;

class MenuPolicy
{
    public function before(User $user): ?bool
    {
        return $user->hasRole(Role::Admin) ? true : null;
    }

    public function manage(User $user, Menu $menu): bool
    {
        return $user->umkm_id !== null && $user->umkm_id === $menu->umkm_id;
    }
}
