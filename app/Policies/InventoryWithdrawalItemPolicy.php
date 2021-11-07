<?php

namespace App\Policies;

use App\Models\InventoryWithdrawalItem;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class InventoryWithdrawalItemPolicy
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
        if ($user->can('inventory_withdrawal_items_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryWithdrawalItem  $inventoryWithdrawalItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, InventoryWithdrawalItem $inventoryWithdrawalItem)
    {
        if ($user->can('inventory_withdrawal_items_show')) {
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
        if ($user->can('inventory_withdrawal_items_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryWithdrawalItem  $inventoryWithdrawalItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, InventoryWithdrawalItem $inventoryWithdrawalItem)
    {
        if ($user->can('inventory_withdrawal_items_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryWithdrawalItem  $inventoryWithdrawalItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, InventoryWithdrawalItem $inventoryWithdrawalItem)
    {
        if ($user->can('inventory_withdrawal_items_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryWithdrawalItem  $inventoryWithdrawalItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, InventoryWithdrawalItem $inventoryWithdrawalItem)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier', 'Purchaser']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\InventoryWithdrawalItem  $inventoryWithdrawalItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, InventoryWithdrawalItem $inventoryWithdrawalItem)
    {
        return $user->hasRole('Super Admin');
    }
}
