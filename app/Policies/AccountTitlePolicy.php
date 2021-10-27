<?php

namespace App\Policies;

use App\Models\AccountTitle;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AccountTitlePolicy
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
        if ($user->can('account_titles_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AccountTitle  $accountTitle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, AccountTitle $accountTitle)
    {
        if ($user->can('account_titles_show')) {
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
        if ($user->can('account_titles_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AccountTitle  $accountTitle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, AccountTitle $accountTitle)
    {
        if ($user->can('account_titles_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AccountTitle  $accountTitle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, AccountTitle $accountTitle)
    {
        if ($user->can('account_titles_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AccountTitle  $accountTitle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, AccountTitle $accountTitle)
    {
        return $user->hasAnyRole(['Super Admin', 'Admin', 'Manager', 'Accountant']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AccountTitle  $accountTitle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, AccountTitle $accountTitle)
    {
        return $user->hasRole('Super Admin');
    }
}
