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
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin();
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Municipality  $municipality
     * @return mixed
     */
    public function view(User $user, Municipality $municipality)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin();
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Municipality  $municipality
     * @return mixed
     */
    public function update(User $user, Municipality $municipality)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Municipality  $municipality
     * @return mixed
     */
    public function delete(User $user, Municipality $municipality)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Municipality  $municipality
     * @return mixed
     */
    public function restore(User $user, Municipality $municipality)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Municipality  $municipality
     * @return mixed
     */
    public function forceDelete(User $user, Municipality $municipality)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin();
    }
}
