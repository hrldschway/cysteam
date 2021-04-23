<?php

namespace App\Http\Livewire\Bookings;

use App\Models\Booking;
use Livewire\Component;

class Checkout extends Component
{
    public $bookingId;

    public function mount($booking)
    {
        $this->bookingId = $booking;
    }

    public function render()
    {
        $booking = Booking::find($this->bookingId);

        return view('livewire.bookings.checkout', compact('booking'));
    }
}
