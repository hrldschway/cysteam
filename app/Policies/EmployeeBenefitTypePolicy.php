<?php

namespace App\Policies;

use App\Models\EmployeeBenefitType;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EmployeeBenefitTypePolicy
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
        if ($user->can('employee_benefit_types_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeBenefitType  $employeeBenefitType
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, EmployeeBenefitType $employeeBenefitType)
    {
        if ($user->can('employee_benefit_types_show')) {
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
        if ($user->can('employee_benefit_types_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeBenefitType  $employeeBenefitType
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, EmployeeBenefitType $employeeBenefitType)
    {
        if ($user->can('employee_benefit_types_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeBenefitType  $employeeBenefitType
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, EmployeeBenefitType $employeeBenefitType)
    {
        if ($user->can('employee_benefit_types_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeBenefitType  $employeeBenefitType
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, EmployeeBenefitType $employeeBenefitType)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EmployeeBenefitType  $employeeBenefitType
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, EmployeeBenefitType $employeeBenefitType)
    {
        return $user->hasRole('Super Admin');
    }
}
