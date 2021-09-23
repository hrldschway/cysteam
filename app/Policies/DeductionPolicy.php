<?php

namespace App\Policies;

use App\Models\Deduction;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DeductionPolicy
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
        if ($user->can('deductions_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Deduction  $deduction
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Deduction $deduction)
    {
        if ($user->can('deductions_show')) {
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
        if ($user->can('deductions_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Deduction  $deduction
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Deduction $deduction)
    {
        if ($user->can('deductions_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Deduction  $deduction
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Deduction $deduction)
    {
        if ($user->can('deductions_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Deduction  $deduction
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Deduction $deduction)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Deduction  $deduction
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Deduction $deduction)
    {
        return $user->hasRole('Super Admin');
    }
}
