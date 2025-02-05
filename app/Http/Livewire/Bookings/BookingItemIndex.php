<?php

namespace App\Http\Livewire\Bookings;

use App\Enums\CheckoutStateType;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class BookingItemIndex extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $bookingId, $search;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteBookingItem',
            'submitForReview',
            'approve',
            'reject'
        ];
    }

    public function openBookingItemModal()
    {
        return;
    }

    public function openEditBookingItemModal($bookingItemId)
    {
        return $bookingItemId;
    }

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

    public function delete(BookingItem $bookingItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Booking Item',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteBookingItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['bookingItem' => $bookingItem->id]
        ]);
    }

    public function deleteBookingItem($data)
    {
        if ($bookingItem = BookingItem::find(Arr::get($data, 'data.bookingItem'))) {
            $bookingItem->truckingItems()->detach();
            $bookingItem->sizes()->detach();
            $bookingItem->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The booking item has been deleted.',
            ]);
        }
    }

    public function submit(Booking $booking)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Submit For Review',
            'text' => 'You can\'t add an item anymore after you submit. Continue?',
            'showConfirmButton' => true,
            'onConfirmed' => 'submitForReview',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Yes',
            'reverseButtons' => true,
            'data' => ['booking' => $booking->id]
        ]);
    }

    public function submitForReview($data)
    {
        if ($booking = Booking::find(Arr::get($data, 'data.booking'))) {
            $booking->checkout_status = CheckoutStateType::UNDER_REVIEW;
            $booking->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The booking has been sumitted for review.',
            ]);
        }
    }

    public function reject($bookingId)
    {
        $booking = Booking::find($bookingId);
        $booking->checkout_status = CheckoutStateType::REJECTED;
        $booking->save();
        
        $this->emitTo('bookings.show', 'refresh');
    }

    public function approve($bookingId)
    {
        $booking = Booking::find($bookingId);
        $booking->checkout_status = CheckoutStateType::APPROVED;
        $booking->save();

        $this->emitTo('bookings.show', 'refresh');
    }

    public function refresh()
    {
        $this->getBooking();
    }

    public function render()
    {
        $booking = $this->getBooking();
        $bookingItems = $this->getBookingItems();
        return view('livewire.bookings.booking-item-index', 
            compact('booking', 'bookingItems'));
    }
}
