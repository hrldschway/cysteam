<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BookingPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isAdmin() || $user->isCashier() || $user->isPurchaser();
    }

  /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Booking  $booking
     * @return mixed
     */
    public function checkout(User $user, Booking $booking)
    {
        return $user->isSuperAdmin() || $user->isManager() || $user->isCashier();
    }
}
