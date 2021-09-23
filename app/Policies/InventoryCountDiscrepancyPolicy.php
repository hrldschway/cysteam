<?php

namespace App\Policies;

use App\Models\InventoryCountDiscrepancy;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class InventoryCountDiscrepancyPolicy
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
        if ($user->can('inventory_count_discrepancy_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryCountDiscrepancy  $inventoryCountDiscrepancy
     * @return mixed
     */
    public function view(User $user, InventoryCountDiscrepancy $inventoryCountDiscrepancy)
    {
        if ($user->can('inventory_count_discrepancy_show')) {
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
        if ($user->can('inventory_count_discrepancy_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryCountDiscrepancy  $inventoryCountDiscrepancy
     * @return mixed
     */
    public function update(User $user, InventoryCountDiscrepancy $inventoryCountDiscrepancy)
    {
        if ($user->can('inventory_count_discrepancy_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryCountDiscrepancy  $inventoryCountDiscrepancy
     * @return mixed
     */
    public function delete(User $user, InventoryCountDiscrepancy $inventoryCountDiscrepancy)
    {
        if ($user->can('inventory_count_discrepancy_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryCountDiscrepancy  $inventoryCountDiscrepancy
     * @return mixed
     */
    public function restore(User $user, InventoryCountDiscrepancy $inventoryCountDiscrepancy)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier', 'Purchaser']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryCountDiscrepancy  $inventoryCountDiscrepancy
     * @return mixed
     */
    public function forceDelete(User $user, InventoryCountDiscrepancy $inventoryCountDiscrepancy)
    {
        return $user->hasRole('Super Admin');
    }
}
