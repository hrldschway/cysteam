<?php

namespace App\Http\Livewire\Bookings\BookingItems;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Item;
use App\Models\Size;
use Livewire\Component;
use AttributeAccessor;

class Form extends Component
{
    public Booking $booking;

    public BookingItem $bookingItem;

    public $quantityByPiece = 1;

    public $totalQuantity = 1;

    public $selectedSizes = [];

    public function rules()
    {
        return [
            'bookingItem.item_id' => ['required', 'exists:items,id'],
            'bookingItem.price' => ['required'],
        ];
    }
        
    protected function calculateTotalQuantity()
    {
        $totalQuantity = 0;

        foreach($this->selectedSizes as $selectedSize) {
            $size = Size::find($selectedSize['id']);
            $totalQuantity += $size->quantity * $selectedSize['total'];
        }

        $totalQuantity += floatval($this->quantityByPiece);

        $this->totalQuantity = AttributeAccessor::format_quantity($totalQuantity);
    }

    public function updated($value)
    {
        $this->validateOnly($value);
    }

    public function updatedBookingItemItemId()
    {
        $item = Item::find($this->bookingItem->item_id);
    }
    public function updatedQuantityByPiece()
    {
        $this->calculateTotalQuantity();
    }

    public function addSelectedSize($size)
    {
        $doesExists = array_key_exists($size, $this->selectedSizes);
        
        if($doesExists) {
            $this->selectedSizes[$size]['total'] += 1;
        } else {
            $this->selectedSizes[$size] = [
                'id' => $size,
                'total' => 1,
            ];
        }

        $this->calculateTotalQuantity();
    }

    public function decreaseSelectedSize($size)
    {
        if($size == 'piece') {
            if($this->quantityByPiece > 0 && $this->totalQuantity > 1) {
                $this->quantityByPiece--;
            }
        } else {
            if($this->selectedSizes[$size]['total'] > 1) {
                $this->selectedSizes[$size]['total']--;
            }
        }

        $this->calculateTotalQuantity();
    }

    public function increaseSelectedSize($size)
    {
        if($size == 'piece') {
            $this->quantityByPiece++;
        } else {
            $this->selectedSizes[$size]['total'] += 1;
        }

        $this->calculateTotalQuantity();
    }

    public function manualSelectedSize($totalValue, $size)
    {
        if($size == 'piece') {
            if($totalValue > 1 && $this->totalQuantity > 1) {
                $this->quantityByPiece = $totalValue;
            } else {
                $this->quantityByPiece = 1;
            }
        } else {
            $totalValue = floatval($totalValue);

            $this->selectedSizes[$size]['total'] = $totalValue;
    
            if($totalValue <= 0) {
                $this->selectedSizes[$size]['total'] = 1;
            }
        }

        $this->calculateTotalQuantity();
    }

    public function detachSize($size)
    {
        unset($this->selectedSizes[$size]);

        $this->calculateTotalQuantity();
    }


    public function save()
    {
        $this->validate();
        
        $isUpdate = $this->bookingItem->id ? true : false;
        
        $this->bookingItem->booking_id = $this->booking->id;
        $this->bookingItem->quantity = $this->totalQuantity;
        $this->bookingItem->save();

        foreach($this->selectedSizes as $selectedSize) {
            $currentSize = Size::find($selectedSize['id']);
            $attachedSize = $this->bookingItem->sizes()->where('sizes.id', $currentSize->id)->first();
            if($attachedSize) {
                $attachedSize->pivot->total = $selectedSize['total'];
                $attachedSize->pivot->save();
            } else {
                $this->bookingItem->sizes()->attach($currentSize, ['total' => $selectedSize['total']]);
            }
        }

        $detachedSizes = $this->bookingItem->sizes()
            ->whereNotIn('sizes.id', array_keys($this->selectedSizes))->get();

        foreach($detachedSizes as $detachSize) {
            $this->bookingItem->sizes()->detach($detachSize);
        }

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
            $bookingItem = BookingItem::find($bookingItemId);
            $this->bookingItem = $bookingItem;
            $this->totalQuantity = AttributeAccessor::format_quantity($this->bookingItem->quantity);
            $this->quantityByPiece = $this->bookingItem->quantity_by_piece;
            foreach($this->bookingItem->sizes as $size) {
                $this->selectedSizes[$size->id] = [
                    'id' => $size->id,
                    'total' => $size->pivot->total,
                ];
            }
        } else {
            $this->bookingItem = new BookingItem();
        }
    }

    public function render()
    {
        $item = Item::find($this->bookingItem->item_id);

        if($item) {
            $pricing = $this->bookingItem->booking->customer->pricing;

            $pricing && $pricingItem = $pricing->pricingItems()
                ->where('item_id', $this->bookingItem->item_id)->first();

            if(isset($pricingItem) && $pricingItem) {
                $bookingItemDiscount = (object_get($pricingItem, 'discount_rate', 0) / 100) 
                    * round($item->vatable_price, 2);
            } else {
                $bookingItemDiscount = (object_get($pricing, 'discount_rate', 0) / 100) 
                    * round($item->vatable_price, 2);
            }

            $this->bookingItem->price = $item->vatable_price - $bookingItemDiscount;
            
            $sizes = $item->sizes()->orderBy('name')->get();
        } else {
            $sizes = [];
        }

        $bookingItems = $this->booking->bookingItems->pluck('item_id');
        
        $items = Item::whereNotIn('id', $bookingItems)->whereHas('inventories')->orderBy('name')->get();

        return view('livewire.bookings.booking-items.form', compact('items', 'sizes'));
    }
}
