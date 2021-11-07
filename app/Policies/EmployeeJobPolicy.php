<?php

namespace App\Policies;

use App\Models\EmployeeJob;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EmployeeJobPolicy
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
        if ($user->can('employee_jobs_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeJob  $employeeJob
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, EmployeeJob $employeeJob)
    {
        if ($user->can('employee_jobs_show')) {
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
        if ($user->can('employee_jobs_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeJob  $employeeJob
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, EmployeeJob $employeeJob)
    {
        if ($user->can('employee_jobs_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeJob  $employeeJob
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, EmployeeJob $employeeJob)
    {
        if ($user->can('employee_jobs_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeJob  $employeeJob
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, EmployeeJob $employeeJob)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeJob  $employeeJob
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, EmployeeJob $employeeJob)
    {
        return $user->hasRole('Super Admin');
    }
}
