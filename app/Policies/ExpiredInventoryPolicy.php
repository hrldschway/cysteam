<?php

namespace App\Policies;

use App\Models\ExpiredInventory;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExpiredInventoryPolicy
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
        if ($user->can('expired_inventories_access')) {
            return true;
        };
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ExpiredInventory  $expiredInventory
     * @return mixed
     */
    public function view(User $user, ExpiredInventory $expiredInventory)
    {
        if ($user->can('expired_inventories_show')) {
            return true;
        };
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        if ($user->can('expired_inventories_create')) {
            return true;
        };
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ExpiredInventory  $expiredInventory
     * @return mixed
     */
    public function update(User $user, ExpiredInventory $expiredInventory)
    {
        if ($user->can('expired_inventories_edit')) {
            return true;
        };
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ExpiredInventory  $expiredInventory
     * @return mixed
     */
    public function delete(User $user, ExpiredInventory $expiredInventory)
    {
        if ($user->can('expired_inventories_delete')) {
            return true;
        };
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ExpiredInventory  $expiredInventory
     * @return mixed
     */
    public function restore(User $user, ExpiredInventory $expiredInventory)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier', 'Purchaser']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ExpiredInventory  $expiredInventory
     * @return mixed
     */
    public function forceDelete(User $user, ExpiredInventory $expiredInventory)
    {
        return $user->hasRole('Super Admin');
    }
}
