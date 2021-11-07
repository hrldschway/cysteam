<?php

namespace App\Policies;

use App\Models\Barangay;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BarangayPolicy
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
        if ($user->can('barangays_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Barangay  $barangay
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Barangay $barangay)
    {
        if ($user->can('barangays_show')) {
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
        if ($user->can('barangays_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Barangay  $barangay
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Barangay $barangay)
    {
        if ($user->can('barangays_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Barangay  $barangay
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Barangay $barangay)
    {
        return $user->hasRole('Super Admin');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Barangay  $barangay
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Barangay $barangay)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Barangay  $barangay
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Barangay $barangay)
    {
        return $user->hasRole('Super Admin');
    }
}
