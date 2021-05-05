<?php

namespace App\Policies\policies;

use App\Models\BatchDelivery;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BacthDeliveryPolicy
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

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BatchDelivery  $batchDelivery
     * @return mixed
     */
    public function view(User $user, BatchDelivery $batchDelivery)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin() || $user->isCashier() || $user->isPurchaser();
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin() || $user->isCashier() || $user->isPurchaser();
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BatchDelivery  $batchDelivery
     * @return mixed
     */
    public function update(User $user, BatchDelivery $batchDelivery)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin() || $user->isCashier() || $user->isPurchaser();
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BatchDelivery  $batchDelivery
     * @return mixed
     */
    public function delete(User $user, BatchDelivery $batchDelivery)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin() || $user->isCashier() || $user->isPurchaser();
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BatchDelivery  $batchDelivery
     * @return mixed
     */
    public function restore(User $user, BatchDelivery $batchDelivery)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin() || $user->isCashier() || $user->isPurchaser();
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BatchDelivery  $batchDelivery
     * @return mixed
     */
    public function forceDelete(User $user, BatchDelivery $batchDelivery)
    {
        return $user->isSuperAdmin();
    }
}

