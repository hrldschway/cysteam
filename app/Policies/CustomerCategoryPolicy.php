<?php

namespace App\Policies;

use App\Models\CustomerCategory;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CustomerCategoryPolicy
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
        if ($user->can('customer_categories_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\CustomerCategory  $customerCategory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, CustomerCategory $customerCategory)
    {
        if ($user->can('customer_categories_show')) {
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
        if ($user->can('customer_categories_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\CustomerCategory  $customerCategory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, CustomerCategory $customerCategory)
    {
        if ($user->can('customer_categories_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\CustomerCategory  $customerCategory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, CustomerCategory $customerCategory)
    {
        return $user->hasRole('Super Admin');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\CustomerCategory  $customerCategory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, CustomerCategory $customerCategory)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\CustomerCategory  $customerCategory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, CustomerCategory $customerCategory)
    {
        return $user->hasRole('Super Admin');
    }
}
