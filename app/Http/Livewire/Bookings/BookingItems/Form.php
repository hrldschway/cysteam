<?php

namespace App\Http\Livewire\Bookings\BookingItems;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Item;
use Livewire\Component;

class Form extends Component
{
    public Booking $booking;

    public BookingItem $bookingItem;

    public function rules()
    {
        return [
            'bookingItem.item_id' => ['required', 'exists:items,id'],
            'bookingItem.price' => ['required'],
            'bookingItem.quantity' => ['required'],
        ];
    }

    public function updated($value)
    {
        $this->validateOnly($value);
    }

    public function save()
    {
        $this->validate();
        
        $isUpdate = $this->bookingItem->id ? true : false;
        
        $this->bookingItem->booking_id = $this->booking->id;

        $this->bookingItem->save();

        request()->session()->flash('status','The booking item was created.');

        if($isUpdate) {
            request()->session()->flash('status', 'The booking item was updated.');
        }

        return redirect()->route('bookings.show', $this->booking->id);
    }

    public function mount($bookingId, $bookingItemId = null)
    {
        $this->booking = Booking::find($bookingId);

        if(BookingItem::whereId($bookingItemId)->exists()) {
            $this->bookingItem = BookingItem::find($bookingItemId);
        } else {
            $this->bookingItem = new BookingItem();
        }
    }

    public function render()
    {
        if(Item::whereId($this->bookingItem->item_id)->exists()) {
            $this->bookingItem->price = Item::find($this->bookingItem->item_id)->price;
        }
        
        $items = Item::all('id', 'name');

        return view('livewire.bookings.booking-items.form', compact('items'));
    }
}
