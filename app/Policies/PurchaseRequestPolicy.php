<?php

namespace App\Policies;

use App\Enums\PurchaseRequestState;
use App\Models\PurchaseRequest;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PurchaseRequestPolicy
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
        if ($user->can('purchase_requests_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return mixed
     */
    public function view(User $user, PurchaseRequest $purchaseRequest)
    {
        if ($user->can('purchase_requests_show')) {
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
        if ($user->can('purchase_requests_create')) {
            return true;
        };
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return mixed
     */
    public function update(User $user, PurchaseRequest $purchaseRequest)
    {
        if ($user->can('purchase_requests_edit')) {
            return true;
        };
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return mixed
     */
    public function delete(User $user, PurchaseRequest $purchaseRequest)
    {
        if ($user->can('purchase_requests_delete')) {
            return true;
        };
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return mixed
     */
    public function restore(User $user, PurchaseRequest $purchaseRequest)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Purchaser']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return mixed
     */
    public function forceDelete(User $user, PurchaseRequest $purchaseRequest)
    {
        return $user->hasRole('Super Admin');
    }

    /**
     * Determine whether the user can review the purchase request.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return mixed
     */
    public function review(User $user, PurchaseRequest $purchaseRequest)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Purchaser']);
    }

    /**
     * Determine whether the user can approve the purchase request.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return mixed
     */
    public function approve(User $user, PurchaseRequest $purchaseRequest)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager']);
    }

    /**
     * Determine whether the user can reject the purchase request.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return mixed
     */
    public function reject(User $user, PurchaseRequest $purchaseRequest)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager']);
    }
}
