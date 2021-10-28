<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Waybill;
use Illuminate\Auth\Access\HandlesAuthorization;

class WaybillPolicy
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
        if ($user->can('waybills_access')) {
            return true;
        };
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Waybill  $waybill
     * @return mixed
     */
    public function view(User $user, Waybill $waybill)
    {
        if ($user->can('waybills_show')) {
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
        if ($user->can('waybills_create')) {
            return true;
        };
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Waybill  $waybill
     * @return mixed
     */
    public function update(User $user, Waybill $waybill)
    {
        if ($user->can('waybills_edit')) {
            return true;
        };
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Waybill  $waybill
     * @return mixed
     */
    public function delete(User $user, Waybill $waybill)
    {
        return $user->hasRole('Super Admin');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Waybill  $waybill
     * @return mixed
     */
    public function restore(User $user, Waybill $waybill)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Purchaser']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Waybill  $waybill
     * @return mixed
     */
    public function forceDelete(User $user, Waybill $waybill)
    {
        return $user->hasRole('Super Admin');
    }
}
