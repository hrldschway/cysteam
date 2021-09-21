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
        if ($user->can('carts_access')) {
            return true;
        };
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
        if ($user->can('carts_show')) {
            return true;
        };
    }

    public function viewReceipts(User $user)
    {
        if ($user->can('receipts_access')) {
            return true;
        };
    }

    public function viewReports(User $user)
    {
        if ($user->can('reports_access')) {
            return true;
        };
    }

    public function viewReport(User $user, Cart $cart)
    {
        if ($user->can('reports_show')) {
            return true;
        };
    }

    public function viewExpensesReport(User $user)
    {
        if ($user->can('expenses_report_acccess')) {
            return true;
        };
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Cart  $cart
     * @return mixed
     */
    public function viewTruckingsReport(User $user, Cart $cart)
    {
        if ($user->can('truckings_report_access')) {
            return true;
        };
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        if ($user->can('carts_create')) {
            return true;
        };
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
        if ($user->can('carts_edit')) {
            return true;
        };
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
        if ($user->can('carts_delete')) {
            return true;
        };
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
        if ($user->can('carts_restore')) {
            return true;
        };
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
        if ($user->can('carts_delete')) {
            return true;
        };
    }

    public function export(User $user)
    {
        if ($user->can('carts_export')) {
            return true;
        };
    }
}
