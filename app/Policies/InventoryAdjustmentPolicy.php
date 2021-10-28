<?php

namespace App\Policies;

use App\Models\InventoryAdjustment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class InventoryAdjustmentPolicy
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
        if ($user->can('inventory_adjustments_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryAdjustment  $inventoryAdjustment
     * @return mixed
     */
    public function view(User $user, InventoryAdjustment $inventoryAdjustment)
    {
        if ($user->can('inventory_adjustments_show')) {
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
        if ($user->can('inventory_adjustments_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryAdjustment  $inventoryAdjustment
     * @return mixed
     */
    public function update(User $user, InventoryAdjustment $inventoryAdjustment)
    {
        if ($user->can('inventory_adjustments_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryAdjustment  $inventoryAdjustment
     * @return mixed
     */
    public function delete(User $user, InventoryAdjustment $inventoryAdjustment)
    {
        if ($user->can('inventory_adjustments_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryAdjustment  $inventoryAdjustment
     * @return mixed
     */
    public function restore(User $user, InventoryAdjustment $inventoryAdjustment)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier', 'Purchaser']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryAdjustment  $inventoryAdjustment
     * @return mixed
     */
    public function forceDelete(User $user, InventoryAdjustment $inventoryAdjustment)
    {
        return $user->hasRole('Super Admin');
    }
}
