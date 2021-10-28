<?php

namespace App\Policies;

use App\Models\PettyCashDisbursement;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PettyCashDisbursementPolicy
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
        if ($user->can('petty_cash_disbursements_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PettyCashDisbursement  $pettyCashDisbursement
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, PettyCashDisbursement $pettyCashDisbursement)
    {
        if ($user->can('petty_cash_disbursements_show')) {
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
        if ($user->can('petty_cash_disbursements_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PettyCashDisbursement  $pettyCashDisbursement
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, PettyCashDisbursement $pettyCashDisbursement)
    {
        if ($user->can('petty_cash_disbursements_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PettyCashDisbursement  $pettyCashDisbursement
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, PettyCashDisbursement $pettyCashDisbursement)
    {
        if ($user->can('petty_cash_disbursements_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PettyCashDisbursement  $pettyCashDisbursement
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, PettyCashDisbursement $pettyCashDisbursement)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PettyCashDisbursement  $pettyCashDisbursement
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, PettyCashDisbursement $pettyCashDisbursement)
    {
        return $user->hasRole('Super Admin');
    }
}
