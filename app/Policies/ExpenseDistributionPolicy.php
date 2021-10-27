<?php

namespace App\Policies;

use App\Models\ExpenseDistribution;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExpenseDistributionPolicy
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
        if ($user->can('expense_distributions_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ExpenseDistribution  $expenseDistribution
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, ExpenseDistribution $expenseDistribution)
    {
        if ($user->can('expense_distributions_show')) {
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
        if ($user->can('expense_distributions_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ExpenseDistribution  $expenseDistribution
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, ExpenseDistribution $expenseDistribution)
    {
        if ($user->can('expense_distributions_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ExpenseDistribution  $expenseDistribution
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ExpenseDistribution $expenseDistribution)
    {
        if ($user->can('expense_distributions_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ExpenseDistribution  $expenseDistribution
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, ExpenseDistribution $expenseDistribution)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ExpenseDistribution  $expenseDistribution
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, ExpenseDistribution $expenseDistribution)
    {
        return $user->hasRole('Super Admin');
    }
}
