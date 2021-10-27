<?php

namespace App\Policies;

use App\Models\EmployeeRate;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EmployeeRatePolicy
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
        if ($user->can('employee_rates_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeRate  $employeeRate
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, EmployeeRate $employeeRate)
    {
        if ($user->can('employee_rates_show')) {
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
        if ($user->can('employee_rates_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeRate  $employeeRate
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, EmployeeRate $employeeRate)
    {
        if ($user->can('employee_rates_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeRate  $employeeRate
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, EmployeeRate $employeeRate)
    {
        if ($user->can('employee_rates_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeRate  $employeeRate
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, EmployeeRate $employeeRate)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeRate  $employeeRate
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, EmployeeRate $employeeRate)
    {
        return $user->hasRole('Super Admin');
    }
}
