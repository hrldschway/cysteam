<?php

namespace App\Policies;

use App\Models\Label;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class LabelPolicy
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
        if ($user->can('labels_access')) {
            return true;
        };
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Label  $label
     * @return mixed
     */
    public function view(User $user, Label $label)
    {
        if ($user->can('labels_show')) {
            return true;
        };
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        if ($user->can('labels_create')) {
            return true;
        };
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Label  $label
     * @return mixed
     */
    public function update(User $user, Label $label)
    {
        if ($user->can('labels_edit')) {
            return true;
        };
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Label  $label
     * @return mixed
     */
    public function delete(User $user, Label $label)
    {
        return $user->hasRole('Super Admin');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Label  $label
     * @return mixed
     */
    public function restore(User $user, Label $label)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Label  $label
     * @return mixed
     */
    public function forceDelete(User $user, Label $label)
    {
        return $user->hasRole('Super Admin');
    }
}
