<?php

namespace App\Policies;

use App\Models\BatchDelivery;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BatchDeliveryPolicy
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
        if ($user->can('batch_deliveries_access')) {
            return true;
        }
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
        if ($user->can('batch_deliveries_show')) {
            return true;
        }
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        if ($user->can('batch_deliveries_create')) {
            return true;
        }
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
        if ($user->can('batch_deliveries_edit')) {
            return true;
        }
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
        if ($user->can('batch_deliveries_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BatchDelivery  $receiptEntry
     * @return mixed
     */
    public function restore(User $user, BatchDelivery $receiptEntry)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier', 'Purchaser']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ReceiptEntry  $receiptEntry
     * @return mixed
     */
    public function forceDelete(User $user, BatchDelivery $receiptEntry)
    {
        return $user->hasRole('Super Admin');
    }
}

