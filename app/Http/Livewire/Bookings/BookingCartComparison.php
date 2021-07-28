<?php

namespace App\Http\Livewire\Bookings;

use App\Models\Booking;
use App\Models\BookingItem;
use Livewire\Component;

class BookingCartComparison extends Component
{
    public Booking $booking;

    public function getBookingItems()
    {
        return $this->booking->bookingItems()->paginate();
    }

    public function mount($bookingId)
    {
        $this->booking = Booking::find($bookingId);
    }

    public function render()
    {
        // dd(BookingItem::where('booking_id', $this->booking->id)->count());
        $bookingItems = BookingItem::select('booking_items.*')
            ->leftJoin('cart_items', 'cart_items.booking_item_id', '=', 'booking_items.id')
            ->where('booking_items.booking_id', $this->booking->id)->get();
        
        dd($bookingItems);

        return view('livewire.bookings.booking-cart-comparison', compact('bookingItems'));
    }
}
