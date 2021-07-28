<?php

namespace App\Http\Livewire\Bookings;

use App\Models\Booking;
use App\Models\BookingItem;
use Livewire\Component;
use Livewire\WithPagination;

class BookingCartComparison extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $bookingId;

    public $search;

    public function getBooking()
    {
        return Booking::find($this->bookingId);
    }

    public function getBookingItems(Booking $booking)
    {
        return BookingItem::with('item', 'sizes', 'cartItem', 'cartItem.sizes')
            ->select('booking_items.*', 'items.name')
            ->join('items', 'items.id', '=', 'booking_items.item_id')
            ->where('booking_items.booking_id', $booking->id)
            ->when(trim($this->search), function($query) {
                $query->where('items.name', 'LIKE', '%' . trim($this->search) . '%');
            })->orderBy('items.name')->paginate();
    }

    public function updatedSearch($value)
    {
        $this->reset('page');
    }

    public function mount($bookingId)
    {
        $this->bookingId = $bookingId;
    }

    public function render()
    {
        $booking = $this->getBooking();

        $bookingItems = $this->getBookingItems($booking);

        return view('livewire.bookings.booking-cart-comparison', compact('booking', 'bookingItems'));
    }
}
