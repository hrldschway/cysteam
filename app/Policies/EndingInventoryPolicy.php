<?php

namespace App\Policies;

use App\Models\EndingInventory;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EndingInventoryPolicy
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
        if ($user->can('ending_inventories_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EndingInventory  $endingInventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, EndingInventory $endingInventory)
    {
        if ($user->can('ending_inventories_show')) {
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
        if ($user->can('ending_inventories_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EndingInventory  $endingInventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, EndingInventory $endingInventory)
    {
        if ($user->can('ending_inventories_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EndingInventory  $endingInventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, EndingInventory $endingInventory)
    {
        return $user->hasRole('Super Admin');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EndingInventory  $endingInventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, EndingInventory $endingInventory)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Purchaser']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EndingInventory  $endingInventory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, EndingInventory $endingInventory)
    {
        return $user->hasRole('Super Admin');
    }
}
