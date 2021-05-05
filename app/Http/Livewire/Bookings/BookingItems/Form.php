<?php

namespace App\Http\Livewire\Bookings\BookingItems;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Item;
use App\Models\Size;
use App\Models\TruckingItem;
use Livewire\Component;
use AttributeAccessor;

class Form extends Component
{
    public $bookingId;

    public $truckingId;

    public $bookingItemId;

    public $selectedItem;

    public $price = 0;

    public $priceWithTax = 0;

    public $discountRate = 0;

    public $discountedPrice = 0;

    public $quantityByPiece = 0;

    public $totalQuantity = 0;

    public $sizes = [];

    public $selectedSizes = [];

    public $allowedTotalQuantity = 0;

    public $errorMessage = null;

    protected function getItems()
    {
        $booking = Booking::find($this->bookingId);

        $bookingItems = $booking->bookingItems->pluck('item_id');

        if($this->truckingId) {
            $items = TruckingItem::whereNotIn('trucking_items.item_id', $bookingItems)
                ->where('trucking_id', $this->truckingId)
                ->join('items', 'items.id', '=' , 'trucking_items.item_id')
                ->orderBy('items.name')->select('trucking_items.*', 'items.name')->get();
        } else {
            $items = Item::whereNotIn('id', $bookingItems)->whereHas('inventories')->orderBy('name')->get();
        }

        return $items;
    }

    protected function getTruckingItem()
    {
        $truckingItem = null;

        if($this->truckingId) {
            $truckingItem = TruckingItem::where('trucking_id', $this->truckingId)
                ->where('item_id', $this->selectedItem)->first();
        }

        return $truckingItem;
    }

    protected function getAllowedTotalQuantity()
    {
        $item = Item::where('id', $this->selectedItem)->first();

        if($this->truckingId) {
            $item = TruckingItem::where('trucking_id', $this->truckingId)
                ->where('item_id', $item->id)->first();

            $totalAttachedQuantity = $item->bookingItems->where('pivot.booking_item_id', '!=', 
                $this->bookingItemId)->sum('pivot.quantity');

            $allowedTotalQuantity = object_get($item, 'quantity', 0) - $totalAttachedQuantity;
        } else {
            $allowedTotalQuantity = $item->inventories->sum('quantity');
        }

        return $allowedTotalQuantity;
    }

    public function rules()
    {
        return [
            'price' => ['required'],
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

        $this->checkTotalQuantity();
    }

    protected function checkTotalQuantity()
    {
        $this->errorMessage = null;

        if($this->totalQuantity > $this->allowedTotalQuantity) {
            $this->errorMessage = 'The total quantity exceeds the allowed quantity.';
        }
    }

    public function updated($value)
    {
        $this->validateOnly($value);
    }

    public function updatedSelectedItem($value)
    {
        $item = Item::find($value);
        $booking = Booking::find($this->bookingId);
        $this->price = $item->price;
        $this->priceWithTax = $item->vatable_price;
        if($booking->customer->pricing) {
            $pricing = $booking->customer->pricing;
            $pricingItem = $pricing->pricingItems()
                ->where('item_id', $value)->first();

            $this->discountRate = object_get($pricing, 'discount_rate', 0);
            $pricingItem && $this->discountRate = object_get($pricingItem, 'discount_rate', 0);
        }
        $this->discountedPrice = ($item->vatable_price 
            * (100 - $this->discountRate) / 100);

        $this->reset('selectedSizes');

        foreach($item->sizes as $size)
        {
            $this->selectedSizes[$size->id] = [
                'id' => $size->id,
                'total' => 0,
            ];
        }

        $this->allowedTotalQuantity = $this->getAllowedTotalQuantity();
    }

    public function updatedQuantityByPiece()
    {
        $this->calculateTotalQuantity();
    }

    public function decreaseSelectedSize($size)
    {
        if($size == 'piece') {
            if($this->quantityByPiece > 0 && $this->totalQuantity > 0) {
                $this->quantityByPiece--;
            }
        } else {
            if($this->selectedSizes[$size]['total'] > 0) {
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
                $this->selectedSizes[$size]['total'] = 0;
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
        $bookingItem = BookingItem::find($this->bookingItemId);
        !$bookingItem && $bookingItem = new BookingItem();
        $bookingItem->booking_id = $this->bookingId;
        $this->selectedItem && $bookingItem->item_id = $this->selectedItem;
        $bookingItem->price = $this->price;
        $bookingItem->quantity = $this->totalQuantity;
        $bookingItem->served_quantity = $this->totalQuantity;
        $bookingItem->save();

        foreach($this->selectedSizes as $selectedSize) {
            $currentSize = Size::find($selectedSize['id']);
            $attachedSize = $bookingItem->sizes()->where('sizes.id', $currentSize->id)->first();
            if($selectedSize['total'] > 0) {
                if($attachedSize) {
                    $attachedSize->pivot->total = $selectedSize['total'];
                    $attachedSize->pivot->save();
                } else {
                    $bookingItem->sizes()->attach($currentSize, ['total' => $selectedSize['total']]);
                }
            } elseif($selectedSize['total'] === 0) {
                $bookingItem->sizes()->detach($currentSize);
            }
        }

        $currentAttachedTruckingItem = $bookingItem->truckingItems()
            ->where('trucking_items.id', 1)->first();

        if($currentAttachedTruckingItem) {
            $currentAttachedTruckingItem->pivot->quantity = $bookingItem->quantity;
            $currentAttachedTruckingItem->pivot->save();
        } else {
            $bookingItem->truckingItems()->attach($this->getTruckingItem(), 
                ['quantity' => $bookingItem->quantity]);
        }

        request()->session()->flash('status','The booking item was created.');

        if($this->bookingItemId) {
            request()->session()->flash('status', 'The booking item was updated.');
        }

        return redirect()->route('bookings.show', $this->bookingId);
    }

    public function mount($bookingId, $bookingItemId = null)
    {
        $this->bookingId = $bookingId;
        $this->bookingItemId = $bookingItemId;

        $booking = Booking::find($this->bookingId);

        $this->truckingId = $booking->trucking_id;

        if($this->bookingItemId) {
            $bookingItem = BookingItem::find($this->bookingItemId);
            $this->selectedItem = $bookingItem->item_id;
            $this->price = $bookingItem->price;
            $this->priceWithTax = $bookingItem->price_with_tax;
            if($booking->customer->pricing) {
                $pricing = $booking->customer->pricing;
                $pricingItem = $pricing->pricingItems()
                    ->where('item_id', $bookingItem->item_id)->first();

                $this->discountRate = object_get($pricing, 'discount_rate', 0);
                $pricingItem && $this->discountRate = object_get($pricingItem, 'discount_rate', 0);
            }
            $this->discountedPrice = ($bookingItem->price_with_tax 
                * (100 - $this->discountRate) / 100);
            $this->quantityByPiece = $bookingItem->quantity_by_piece;
            $this->totalQuantity = $bookingItem->quantity;

            foreach($bookingItem->item->sizes as $size) {
                $currentSize = $bookingItem->sizes()->where('sizes.id', $size->id)->first();
                $this->selectedSizes[$size->id] = [
                    'id' => $size->id,
                    'total' => $currentSize ? object_get($currentSize->pivot, 'total', 0) : 0,
                ];
            }

            $this->allowedTotalQuantity = $this->getAllowedTotalQuantity();
        }
    }

    public function render()
    {
        $booking = Booking::find($this->bookingId);
        
        $bookingItem = null;
        
        $this->bookingItemId && $bookingItem = BookingItem::find($this->bookingItemId);
        
        $items = $this->getItems();

        return view('livewire.bookings.booking-items.form', compact('booking', 'bookingItem', 'items'));
    }
}
