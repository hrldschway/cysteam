<?php

namespace App\Policies;

use App\Models\BadOrder;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BadOrderPolicy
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
        if ($user->can('bad_orders_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BadOrder  $badOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, BadOrder $badOrder)
    {
        if ($user->can('bad_orders_show')) {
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
        if ($user->can('bad_orders_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BadOrder  $badOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, BadOrder $badOrder)
    {
        if ($user->can('bad_orders_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BadOrder  $badOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, BadOrder $badOrder)
    {
        if ($user->can('bad_orders_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BadOrder  $badOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, BadOrder $badOrder)
    {
        
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier', 'Purchaser']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BadOrder  $badOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, BadOrder $badOrder)
    {
        return $user->hasRole('Super Admin');
    }
}
