<?php

namespace App\Policies;

use App\Models\EmployeeShift;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EmployeeShiftPolicy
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
        if ($user->can('employee_shifts_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeShift  $employeeShift
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, EmployeeShift $employeeShift)
    {
        if ($user->can('employee_shifts_show')) {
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
        if ($user->can('employee_shifts_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeShift  $employeeShift
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, EmployeeShift $employeeShift)
    {
        if ($user->can('employee_shifts_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeShift  $employeeShift
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, EmployeeShift $employeeShift)
    {
        if ($user->can('employee_shifts_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeShift  $employeeShift
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, EmployeeShift $employeeShift)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeShift  $employeeShift
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, EmployeeShift $employeeShift)
    {
        return $user->hasRole('Super Admin');
    }
}
