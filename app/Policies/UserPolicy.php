<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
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
        return true; //$user->isSuperAdmin() || $user->isManager();
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return mixed
     */
    public function view(User $user, User $model)
    {
        return true; //$user->isSuperAdmin() || $user->isManager() || $user->id === $model->id;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return true; //$user->isSuperAdmin() || $user->isManager();
    }

    /**
     * Determine whether the user can view edit form.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return mixed
     */
    public function edit(User $user, User $model)
    {
        return true; //$user->isSuperAdmin() || ($user->isManager()) || $user->id === $model->id;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return mixed
     */
    public function update(User $user, User $model)
    {
        return true; //$user->isSuperAdmin() || ($user->isManager() && $user->id === $model->id);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return mixed
     */
    public function delete(User $user, User $model)
    {
        return true; //$user->isSuperAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return mixed
     */
    public function restore(User $user, User $model)
    {
        return true; //$user->isSuperAdmin() || $user->id === $model->id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return mixed
     */
    public function forceDelete(User $user, User $model)
    {
        return true; //$user->isSuperAdmin() || $user->id === $model->id;
    }

    /**
     * Determine whether the user can attach any role to a user.
     *
     * @param \App\Models\User $user
     * @param \App\Models\User $model
     * @return mixed
     */
    public function attachRole(User $user, User $model)
    {
        return true; //$user->isSuperAdmin() || $user->isManager() || $user->id === $model->id;
    }

    /**
     * Determine whether the user can attach any role to a user.
     *
     * @param \App\Models\User $user
     * @param \App\Models\User $model
     * @return mixed
     */
    public function attachAnyRole(User $user, User $model)
    {
        return true; //$user->isSuperAdmin() || $user->isManager() || $user->id === $model->id;
    }
}
