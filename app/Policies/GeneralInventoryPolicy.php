<?php

namespace App\Policies\policies;

use App\Models\GeneralInventory;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class GeneralInventoryPolicy
{
    use HandlesAuthorization;

        /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin() || $user->isCashier() || $user->isPurchaser();
    }
}
