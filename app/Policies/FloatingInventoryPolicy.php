<?php

namespace App\Policies;

use App\Models\FloatingInventory;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FloatingInventoryPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        if ($user->can('floating_inventories_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\FloatingInventory  $floatingInventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, FloatingInventory $floatingInventory)
    {
        if ($user->can('floating_inventories_show')) {
            return true;
        }
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        if ($user->can('floating_inventories_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\FloatingInventory  $floatingInventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, FloatingInventory $floatingInventory)
    {
        if ($user->can('floating_inventories_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\FloatingInventory  $floatingInventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, FloatingInventory $floatingInventory)
    {
        if ($user->can('floating_inventories_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\FloatingInventory  $floatingInventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, FloatingInventory $floatingInventory)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier', 'Purchaser']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\FloatingInventory  $floatingInventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, FloatingInventory $floatingInventory)
    {
        return $user->hasRole('Super Admin');
    }
}
