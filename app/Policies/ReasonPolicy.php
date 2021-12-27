<?php

namespace App\Policies;

use App\Models\Reason;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReasonPolicy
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
        if ($user->can('reasons_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Reason  $reason
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Reason $reason)
    {
        if ($user->can('reasons_show')) {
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
        if ($user->can('reasons_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Reason  $reason
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Reason $reason)
    {
        if ($user->can('reasons_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Reason  $reason
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Reason $reason)
    {
        if ($user->can('reasons_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Reason  $reason
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Reason $reason)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Reason  $reason
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Reason $reason)
    {
        return $user->hasRole('Super Admin');
    }
}
