<?php

namespace App\Policies;

use App\Models\ItemIngredient;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ItemIngredientPolicy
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
        if ($user->can('item_ingredients_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, ItemIngredient $itemIngredient)
    {
        if ($user->can('item_ingredients_show')) {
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
        if ($user->can('item_ingredients_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, ItemIngredient $itemIngredient)
    {
        if ($user->can('item_ingredients_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ItemIngredient $itemIngredient)
    {
        if ($user->can('item_ingredients_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, ItemIngredient $itemIngredient)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Purchaser']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, ItemIngredient $itemIngredient)
    {
        return $user->hasRole('Super Admin');
    }
}
