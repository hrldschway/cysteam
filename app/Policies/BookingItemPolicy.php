<?php

namespace App\Policies;

use App\Models\BookingItem;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BookingItemPolicy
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
        if ($user->can('booking_items_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BookingItem  $bookingItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, BookingItem $bookingItem)
    {
        if ($user->can('booking_items_show')) {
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
        if ($user->can('booking_items_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BookingItem  $bookingItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, BookingItem $bookingItem)
    {
        if ($user->can('booking_items_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BookingItem  $bookingItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, BookingItem $bookingItem)
    {
        if ($user->can('booking_items_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BookingItem  $bookingItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, BookingItem $bookingItem)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Cashier']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BookingItem  $bookingItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, BookingItem $bookingItem)
    {
        return $user->hasRole('Super Admin');
    }
}
