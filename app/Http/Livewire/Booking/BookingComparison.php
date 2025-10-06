<?php

namespace App\Http\Livewire\Booking;

use App\Models\Booking;
use Livewire\Component;
use Livewire\WithPagination;

class BookingComparison extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $bookingId;

    public function mount($bookingId)
    {
        $this->bookingId = $bookingId;

        $booking = Booking::find($this->bookingId);
        
        foreach($booking->bookingItems as $bookingItem) {
            $servedQuantity = $bookingItem->item->total_inventory;
            if($bookingItem->cartItem) {
                $bookingItem->served_quantity = $bookingItem->cartItem->quantity;
            } else {
                $bookingItem->served_quantity = $servedQuantity;
                if($servedQuantity >= $bookingItem->quantity) {
                    $bookingItem->served_quantity = $bookingItem->quantity;
                }
            }

            $bookingItem->save();
        }
    }

    public function render()
    {
        $booking = Booking::find($this->bookingId);

        $bookingItems = $booking->bookingItems()->whereHas('item', function($query) {
                $query->orderBy('name');
            })->get();
        
        return view('livewire.booking.booking-comparison', compact('booking', 'bookingItems'));
    }
}
