<?php

namespace App\Policies;

use App\Models\SupplierItem;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SupplierItemPolicy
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
        if ($user->can('supplier_items_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, SupplierItem $supplierItem)
    {
        if ($user->can('supplier_items_show')) {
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
        if ($user->can('supplier_items_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, SupplierItem $supplierItem)
    {
        if ($user->can('supplier_items_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, SupplierItem $supplierItem)
    {
        return $user->hasRole('Super Admin');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, SupplierItem $supplierItem)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Purchaser']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, SupplierItem $supplierItem)
    {
        return $user->hasRole('Super Admin');
    }
}
