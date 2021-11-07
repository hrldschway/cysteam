<?php

namespace App\Policies;

use App\Models\Payable;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PayablePolicy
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
        if ($user->can('payables_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Payable  $payable
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Payable $payable)
    {
        if ($user->can('payables_show')) {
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
        if ($user->can('payables_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Payable  $payable
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Payable $payable)
    {
        if ($user->can('payables_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Payable  $payable
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Payable $payable)
    {
        if ($user->can('payables_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Payable  $payable
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Payable $payable)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Payable  $payable
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Payable $payable)
    {
        return $user->hasRole('Super Admin');
    }
}
