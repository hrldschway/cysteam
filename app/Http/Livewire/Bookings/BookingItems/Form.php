<?php

namespace App\Http\Livewire\Bookings\BookingItems;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Category;
use App\Models\Item;
use App\Models\Size;
use App\Models\Supplier;
use App\Models\Trucking;
use App\Models\TruckingItem;
use Livewire\Component;
use AttributeAccessor;

class Form extends Component
{
    public $bookingId;

    public $truckingId;

    public $bookingItemId;

    public $selectedSupplier = null;

    public $selectedCategory = null;

    public $selectedItem = null;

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
    
    protected function resetCollections()
    {
        $categories = [];
        $suppliers  = [];
        $items      = [];
    }

    protected function getSuppliers()
    {
        $booking = Booking::find($this->bookingId);
        $bookingItems = $booking->bookingItems->pluck('item_id');
        $trucking = Trucking::find($this->truckingId);
        
        $suppliers = Supplier::all('id', 'name');
        if($trucking) {
            $itemIds = $trucking->truckingItems->pluck('item_id')
                ->diff($bookingItems);
            $items = Item::whereIn('id', $itemIds)->get();
            $supplierIds = collect();
            foreach($items as $item) {
                $supplierItems = $item->supplierItems->pluck('supplier_id');
                foreach($supplierItems as $supplierItem) {
                    $supplierIds->push($supplierItem);
                }
            }

            $suppliers = Supplier::select('id', 'name')
                ->whereIn('id', $supplierIds->unique())
                ->orderBy('name')->get();
        }

        return $suppliers->pluck('name', 'id')->toArray();
    }

    protected function getCategories()
    {
        $supplier = Supplier::find($this->selectedSupplier);
        $trucking = Trucking::find($this->truckingId);
        
        if($trucking) {
            $categoryIds = collect();
            $truckingItems = $trucking->truckingItems()->pluck('item_id');
            if($supplier) {
                foreach($supplier->supplierItems as $supplierItem) {
                    if($truckingItems->contains($supplierItem->item_id)) {
                        $categoryIds->push($supplierItem->item->category_id);
                    }
                }
            } else {
                foreach($truckingItems as $truckingItem) {
                    $currentItem = Item::find($truckingItem);
                    $categoryIds->push($currentItem->category_id);
                }
            }
            $categories = Category::select('id', 'name')
                ->whereIn('id', $categoryIds->unique())
                ->orderBy('name')->get();
        } else {
            if($supplier) {
                $categoryIds = collect();
                foreach($supplier->supplierItems as $supplierItem) {
                    $categoryIds->push($supplierItem->item->category_id);
                }
                $categories = Category::select('id', 'name')
                    ->whereIn('id', $categoryIds->unique())
                    ->orderBy('name')->get();
            } else {
                $categories = Category::select('id', 'name')
                    ->orderBy('name')->get();
            }
        }

        return $categories->pluck('name', 'id')->toArray();
    }

    protected function getItems()
    {
        $booking = Booking::find($this->bookingId);
        $bookingItems = $booking->bookingItems->pluck('item_id');
        $trucking = Trucking::find($this->truckingId);
        $supplier = Supplier::find($this->selectedSupplier);
        $category = Category::find($this->selectedCategory);

        if($trucking) {
            $itemIds = $trucking->truckingItems->pluck('item_id')
                ->diff($bookingItems);
            if($supplier && !$category) {
                $items = Item::whereIn('id', $itemIds)
                    ->whereHas('supplierItems', function($query) use($supplier) {
                        $query->where('supplier_id', $supplier->id);
                    })->orderBy('name')->get();
            } elseif($category && !$supplier) {
                $items = Item::whereIn('id', $itemIds)
                    ->where('category_id', $category->id)->get();
            } elseif($category && $supplier) {
                $items = Item::whereIn('id', $itemIds)
                    ->where('category_id', $category->id)
                    ->whereHas('supplierItems', function($query) 
                        use($supplier) { $query->where('supplier_id', 
                        $supplier->id); })->orderBy('name')->get();
            } else {
                $items = Item::whereIn('id', $itemIds)->orderBy('name')->get();
            }
        } else {
            if($supplier && !$category) {
                $supplierItems = $supplier->supplierItems()->pluck('item_id');
                $items = Item::whereIn('id', $supplierItems)->orderBy('name')->get();
            } elseif($category && !$supplier) {
                $items = $category->items()->orderBy('name')->get();
                if(!$items->contains('name', $this->selectedItem)) {
                    $this->selectedItem = null;
                }
            } elseif($supplier && $category) {
                $supplierItemIds = $supplier->supplierItems()->whereHas('item', function($query) 
                    use($category) { $query->where('category_id', $category->id); })->pluck('item_id');
                $items = Item::whereIn('id', $supplierItemIds)->orderBy('name')->get();
            } else {
                $items = Item::whereNotIn('id', $bookingItems)->whereHas('inventories')->orderBy('name')->get();
            }
        }

        return $items->pluck('name', 'id')->toArray();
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
        $this->resetCollections();

        $booking = Booking::find($this->bookingId);
        
        $bookingItem = null;
        
        $this->bookingItemId && $bookingItem = BookingItem::find($this->bookingItemId);
        
        $suppliers = $this->getSuppliers();
        
        $categories = $this->getCategories();
        
        $items = $this->getItems();

        return view('livewire.bookings.booking-items.form', compact('booking', 'bookingItem', 'categories', 'suppliers', 'items'));
    }
}
