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

        $booking = Booking::find($this->bookingId);
        
        foreach($booking->bookingItems as $bookingItem) {
            $servedQuantity = $bookingItem->item->inventories->sum('quantity');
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
