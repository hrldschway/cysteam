<?php

namespace App\Policies;

use App\Models\CompanyDetail;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompanyDetailPolicy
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
        if ($user->can('company_details_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\CompanyDetail  $companyDetail
     * @return mixed
     */
    public function view(User $user, CompanyDetail $companyDetail)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager']);
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        if ($user->can('company_details_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\CompanyDetail  $companyDetail
     * @return mixed
     */
    public function update(User $user, CompanyDetail $companyDetail)
    {
        if ($user->can('company_details_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\CompanyDetail  $companyDetail
     * @return mixed
     */
    public function delete(User $user, CompanyDetail $companyDetail)
    {
        if ($user->can('company_details_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\CompanyDetail  $companyDetail
     * @return mixed
     */
    public function restore(User $user, CompanyDetail $companyDetail)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\CompanyDetail  $companyDetail
     * @return mixed
     */
    public function forceDelete(User $user, CompanyDetail $companyDetail)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager']);
    }
}
