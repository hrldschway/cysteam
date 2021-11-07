<?php

namespace App\Policies;

use App\Models\ItemVariant;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ItemVariantPolicy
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
        if ($user->can('item_variants_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemVariant  $itemVariant
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, ItemVariant $itemVariant)
    {
        if ($user->can('item_variants_show')) {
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
        if ($user->can('item_variants_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemVariant  $itemVariant
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, ItemVariant $itemVariant)
    {
        if ($user->can('item_variants_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemVariant  $itemVariant
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ItemVariant $itemVariant)
    {
        if ($user->can('item_variants_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemVariant  $itemVariant
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, ItemVariant $itemVariant)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Purchaser']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemVariant  $itemVariant
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, ItemVariant $itemVariant)
    {
        return $user->hasRole('Super Admin');
    }
}
