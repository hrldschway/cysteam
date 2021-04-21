<?php

namespace App\Http\Livewire\Booking;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Inventory;
use Livewire\Component;

class BookingComparison extends Component
{
    public $bookingId;

    public function mount($bookingId)
    {
        $this->bookingId = $bookingId;
    }

    public function render()
    {

        $booking = Booking::find($this->bookingId);
        
        return view('livewire.booking.booking-comparison', compact('booking'));
    }
}
