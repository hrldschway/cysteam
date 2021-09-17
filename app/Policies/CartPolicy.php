<?php

namespace App\Policies;

use App\Enums\CartPaymentType;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CartPolicy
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
        // return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin() || $user->isCashier();
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier']);
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Cart  $cart
     * @return mixed
     */
    public function view(User $user, Cart $cart)
    {
        // return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin() || $user->isCashier();
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier']);
    }

    public function viewReceipts(User $user)
    {
        // return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin() || $user->isCashier() || $user->isAccountant();
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier', 'Accountant']);
    }

    public function viewReports(User $user)
    {
        // return $user->isSuperAdmin() || $user->isManager();
        return $user->hasAnyRole(['Super Admin', 'Manager']);
    }

    public function viewReport(User $user, Cart $cart)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isCashier() || $user->id === $cart->user_id;
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier']);
    }

    public function viewExpense(User $user)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin() || $user->isCashier() || $user->isAccountant();
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Cart  $cart
     * @return mixed
     */
    public function viewTrucking(User $user, Cart $cart)
    {
        return $user->isSuperAdmin() && $cart->payment_type == CartPaymentType::NA()
            || $user->isManager() && $cart->payment_type == CartPaymentType::NA()
            || $user->isAdmin() && $cart->payment_type == CartPaymentType::NA()
            || $user->isCashier() && $cart->payment_type == CartPaymentType::NA();
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin() || $user->isCashier();
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Cart  $cart
     * @return mixed
     */
    public function update(User $user, Cart $cart)
    {
        return $user->isSuperAdmin() && $cart->payment_type == CartPaymentType::NA()
            || $user->isManager() && $cart->payment_type == CartPaymentType::NA()
            || $user->isAdmin() && $cart->payment_type == CartPaymentType::NA()
            || $user->isCashier() && $cart->payment_type == CartPaymentType::NA();
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Cart  $cart
     * @return mixed
     */
    public function delete(User $user, Cart $cart)
    {
        return $user->isSuperAdmin() && $cart->payment_type == CartPaymentType::NA()
            || $user->isManager() && $cart->payment_type == CartPaymentType::NA()
            || $user->isAdmin() && $cart->payment_type == CartPaymentType::NA()
            || $user->isCashier() && $cart->payment_type == CartPaymentType::NA();
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Cart  $cart
     * @return mixed
     */
    public function restore(User $user, Cart $cart)
    {
        return $user->isSuperAdmin() && $cart->payment_type == CartPaymentType::NA()
            || $user->isManager() && $cart->payment_type == CartPaymentType::NA()
            || $user->isAdmin() && $cart->payment_type == CartPaymentType::NA()
            || $user->isCashier() && $cart->payment_type == CartPaymentType::NA();
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Cart  $cart
     * @return mixed
     */
    public function forceDelete(User $user, Cart $cart)
    {
        return $user->isSuperAdmin() && $cart->payment_type == CartPaymentType::NA()
            || $user->isManager() && $cart->payment_type == CartPaymentType::NA()
            || $user->isAdmin() && $cart->payment_type == CartPaymentType::NA()
            || $user->isCashier() && $cart->payment_type == CartPaymentType::NA();
    }

    public function export( User $user )
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAccountant();
    }
}
