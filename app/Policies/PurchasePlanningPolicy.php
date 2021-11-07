<?php

namespace App\Policies;

use App\Models\PurchasePlanning;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PurchasePlanningPolicy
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
        if ($user->can('purchase_plannings_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchasePlanning  $purchasePlanning
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, PurchasePlanning $purchasePlanning)
    {
        if ($user->can('purchase_plannings_show')) {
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
        if ($user->can('purchase_plannings_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchasePlanning  $purchasePlanning
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, PurchasePlanning $purchasePlanning)
    {
        if ($user->can('purchase_plannings_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchasePlanning  $purchasePlanning
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, PurchasePlanning $purchasePlanning)
    {
        if ($user->can('purchase_plannings_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchasePlanning  $purchasePlanning
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, PurchasePlanning $purchasePlanning)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchasePlanning  $purchasePlanning
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, PurchasePlanning $purchasePlanning)
    {
        return $user->hasRole('Super Admin');
    }
}
