<?php

namespace App\Http\Livewire\Bookings;

use App\Enums\CheckoutStateType;
use App\Models\Booking;
use Livewire\Component;

class RedDotNotification extends Component
{
    public function getForReviewBookingsCount()
    {
        $query = Booking::where('checkout_status', CheckoutStateType::UNDER_REVIEW)
            ->where('is_done', false)
            ->count();

        return $query;
    }

    public function refresh()
    {
        $this->getForReviewBookingsCount();
    }

    public function render()
    {
        $forReviewBookingsCount = $this->getForReviewBookingsCount();

        return view('livewire.bookings.red-dot-notification', 
            compact('forReviewBookingsCount'));
    }
}
