<?php

namespace App\Http\Livewire\Bookings;

use App\Enums\CheckoutStateType;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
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
            'approveBooking',
            'rejectBooking'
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

    public function reject(Booking $booking)
	{
        $this->alert('info', 'Rejection Reason', [
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'position' => 'center',
            'toast' => false,
            'confirmButtonText' => 'Save',
            'onConfirmed' => 'rejectBooking',
            'reverseButtons' => true,
            'input' => 'text',
            'inputPlaceholder' => 'Enter reason of rejection',
            'allowOutsideClick' => false,
            'timer' => null,
            'inputValidator' => '(value) => new Promise((resolve) => { resolve(value ? undefined : "This field is required."); })',
            'data' => ['booking' => $booking->id]
        ]);
	}

    public function rejectBooking($data)
    {
        if ($booking = Booking::find(Arr::get($data, 'data.booking'))) {
            $booking->checkout_status = CheckoutStateType::REJECTED;
            $booking->rejection_reason = Arr::get($data, 'value');
            $booking->rejected_by = auth()->user()->id;
            $booking->save();
            
            $this->emitTo('bookings.show', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The booking was sucessfully rejected.',
            ]);
        }
    }

    public function approve(Booking $booking)
    {
        $this->alert('info', 'Approve Booking', [
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'position' => 'center',
            'text' => 'Are you sure you want to do this?',
            'toast' => false,
            'confirmButtonText' => 'Save',
            'onConfirmed' => 'approveBooking',
            'reverseButtons' => true,
            'input' => 'text',
            'inputPlaceholder' => 'Enter remarks (OPTIONAL)',
            'allowOutsideClick' => false,
            'timer' => null,
            'inputValidator' => '(value) => new Promise((resolve) => { resolve(); })', // Always resolve
            'data' => ['booking' => $booking->id]
        ]);
    }

    public function approveBooking($data)
    {
        $booking = Booking::find(Arr::get($data, 'data.booking'));
        $booking->checkout_status = CheckoutStateType::APPROVED;
        $booking->approved_by = auth()->user()->id;
        $booking->remarks = Arr::get($data, 'value');
        $booking->rejected_by = null;
        $booking->rejection_reason = null;
        $booking->save();

        $this->emitTo('bookings.show', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The booking was sucessfully approved.',
        ]);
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
