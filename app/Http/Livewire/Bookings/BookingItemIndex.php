<?php

namespace App\Http\Livewire\Bookings;

use App\Models\Booking;
use App\Models\BookingItem;
use Livewire\Component;

class BookingItemIndex extends Component
{
    public $bookingId, $search;

    protected function getBooking(): Booking
    {
        return Booking::find($this->bookingId);
    }

    protected function getBookingItems()
    {
        return BookingItem::select('booking_items.*', 'items.name as item')
            ->join('items', 'items.id', 'booking_items.item_id')
            ->where('booking_id', $this->bookingId)
            ->when($this->search, function ($query) {
                $query->where('item', 'LIKE', '%' . $this->search . '%');
            })->paginate();
    }

    public function mount($bookingId)
    {
        $this->bookingId = $bookingId;
    }

    public function render()
    {
        $booking = $this->getBooking();
        $bookingItems = $this->getBookingItems();
        return view('livewire.bookings.booking-item-index', compact('booking', 'bookingItems'));
    }
}
