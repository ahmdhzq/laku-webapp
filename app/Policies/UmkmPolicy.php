<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Umkm;
use App\Models\User;

class UmkmPolicy
{
    public function before(User $user): ?bool
    {
        return $user->hasRole(Role::Admin) ? true : null;
    }

    public function manage(User $user, Umkm $umkm): bool
    {
        return $user->umkm_id !== null && $user->umkm_id === $umkm->id;
    }
}
