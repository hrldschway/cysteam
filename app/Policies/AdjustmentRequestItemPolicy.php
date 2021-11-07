<?php

namespace App\Policies;

use App\Models\AdjustmentRequestItem;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AdjustmentRequestItemPolicy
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
        if ($user->can('adjustment_request_items_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AdjustmentRequestItem  $adjustmentRequestItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, AdjustmentRequestItem $adjustmentRequestItem)
    {
        if ($user->can('adjustment_request_items_show')) {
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
        if ($user->can('adjustment_request_items_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AdjustmentRequestItem  $adjustmentRequestItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, AdjustmentRequestItem $adjustmentRequestItem)
    {
        if ($user->can('adjustment_request_items_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AdjustmentRequestItem  $adjustmentRequestItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, AdjustmentRequestItem $adjustmentRequestItem)
    {
        if ($user->can('adjustment_request_items_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AdjustmentRequestItem  $adjustmentRequestItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, AdjustmentRequestItem $adjustmentRequestItem)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AdjustmentRequestItem  $adjustmentRequestItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, AdjustmentRequestItem $adjustmentRequestItem)
    {
        return $user->hasRole('Super Admin');
    }
}
