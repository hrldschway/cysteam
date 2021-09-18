<?php

namespace App\Policies;

use App\Models\Trucking;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TruckingPolicy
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
        if ($user->can('truckings_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Trucking  $trucking
     * @return mixed
     */
    public function view(User $user, Trucking $trucking)
    {
        if ($user->can('truckings_show')) {
            return true;
        }
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        if ($user->can('truckings_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Trucking  $trucking
     * @return mixed
     */
    public function update(User $user, Trucking $trucking)
    {
        if ($user->can('truckings_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Trucking  $trucking
     * @return mixed
     */
    public function delete(User $user, Trucking $trucking)
    {
        return $user->hasRole('Super Admin');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Trucking  $trucking
     * @return mixed
     */
    public function restore(User $user, Trucking $trucking)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Trucking  $trucking
     * @return mixed
     */
    public function forceDelete(User $user, Trucking $trucking)
    {
        return $user->hasRole('Super Admin');
    }
}
