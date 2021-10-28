<?php

namespace App\Policies;

use App\Models\Municipality;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class MunicipalityPolicy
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
        if ($user->can('municipalities_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Municipality  $municipality
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Municipality $municipality)
    {
        if ($user->can('municipalities_show')) {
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
        if ($user->can('municipalities_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Municipality  $municipality
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Municipality $municipality)
    {
        if ($user->can('municipalities_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Municipality  $municipality
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Municipality $municipality)
    {
        return $user->hasRole('Super Admin');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Municipality  $municipality
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Municipality $municipality)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Municipality  $municipality
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Municipality $municipality)
    {
        return $user->hasRole('Super Admin');
    }
}
