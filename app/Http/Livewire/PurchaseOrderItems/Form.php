<?php

namespace App\Http\Livewire\PurchaseOrderItems;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Size;
use Livewire\Component;

class Form extends Component
{
    public $purchaseOrderId;

    public $purchaseOrderItemId;

    public $price = 0;

    public $discountRate = 0;
    
    public $discount = 0;
    
    public $discountedPrice = 0;

    public $sizes = [];

    public $selectedSizes = [];

    public $quantityByPiece = 0;

    public $totalQuantity = 0;

    public function rules()
    {
        return [
            'price' => ['required', 'numeric', 'min:0'],
            'discountRate' => ['required', 'numeric', 'between:0,100'],
            'discount' => ['required', 'numeric'],
            'discountedPrice' => ['required', 'numeric'],
            'selectedSizes.*.total' => ['nullable', 'numeric', 'min:0'],
            'quantityByPiece' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    protected function getDiscountRate()
    {
        $purchaseRequestItem = PurchaseRequestItem::find($this->purchaseRequestItemId);

        if($purchaseRequestItem && ($purchaseRequestItem->item_id == $this->selectedItem) 
            && ($purchaseRequestItem->supplier_id == $this->selectedSupplier)) {
            $this->discountRate = $purchaseRequestItem->discount_rate;
        } else {
            $discountRate = object_get(SupplierItem::where('item_id', $this->selectedItem)
                ->where('supplier_id', $this->selectedSupplier)->first(), 'discount_rate', 0);
                
            $this->discountRate = $discountRate;
        }
    }

    protected function calculateDiscount()
    {
        $this->discount = (floatval($this->discountRate) / 100) * floatval($this->price);
        
        $this->discountedPrice = $this->price - $this->discount;
    }
    
    protected function calculateTotalQuantity()
    {
        $totalQuantity = 0;

        foreach($this->selectedSizes as $selectedSize) {
            $size = Size::find($selectedSize['id']);
            $totalQuantity += $size->quantity * $selectedSize['total'];
        }

        $totalQuantity += floatval($this->quantityByPiece);

        $this->totalQuantity = $totalQuantity;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedPrice($value)
    {
        $this->calculateDiscount();
    }

    public function updatedDiscountRate($value)
    {
        $this->calculateDiscount();
    }

    public function updatedDiscount($value)
    {
        $this->discountedPrice = $this->supplierItemPrice - $value;

        $this->discountRate = (($this->supplierItemPrice - $this->discountedPrice) / $this->supplierItemPrice) * 100;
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
            if($this->quantityByPiece > 0) {
                $this->quantityByPiece--;
            }
        } else {
            if($this->selectedSizes[$size]['total'] > 1) {
                $this->selectedSizes[$size]['total'] -= 1;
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
            $this->quantityByPiece = $totalValue;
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

    public function update()
    {
        $this->validate();

        $purchaseOrderItem = PurchaseOrderItem::findOrFail($this->purchaseOrderItemId);
        $purchaseOrderItem->price = $this->price;
        $purchaseOrderItem->discount_rate = $this->discountRate;
        $purchaseOrderItem->discount = $this->discount;
        $purchaseOrderItem->discounted_price = $this->discountedPrice;
        $purchaseOrderItem->quantity = $this->totalQuantity;
        $purchaseOrderItem->save();
        
        foreach($this->selectedSizes as $selectedSize) {
            $currentSize = Size::find($selectedSize['id']);
            
            $attachedSize = $purchaseOrderItem->sizes()->where('sizes.id', $currentSize->id)->first();

            if($attachedSize) {
                $attachedSize->pivot->total = $selectedSize['total'];
                $attachedSize->pivot->save();
            } else {
                $purchaseOrderItem->sizes()->attach($currentSize, ['total' => $selectedSize['total']]);
            }
        }

        $detachedSizes = $purchaseOrderItem->sizes()
            ->whereNotIn('sizes.id', array_keys($this->selectedSizes))->get();

        foreach($detachedSizes as $detachSize) {
            $purchaseOrderItem->sizes()->detach($detachSize);
        }

        return redirect()->route('purchaseOrders.show', $this->purchaseOrderId);
    }

    public function mount($purchaseOrderId, $purchaseOrderItemId)
    {
        $this->purchaseOrderId = $purchaseOrderId;

        $this->purchaseOrderItemId = $purchaseOrderItemId;

        $purchaseOrderItem = PurchaseOrderItem::findOrFail($this->purchaseOrderItemId);

        $this->price = $purchaseOrderItem->price;
        
        $this->discountRate = $purchaseOrderItem->discount_rate;

        $this->discount = $purchaseOrderItem->discount;

        $this->discountedPrice = $purchaseOrderItem->discounted_price;

        $totalSizeQuantity = 0;

        foreach($purchaseOrderItem->sizes as $size) {
            $this->selectedSizes[$size->id] = [
                'id' => $size->id,
                'total' => object_get($size->pivot, 'total', 1),
            ];

            $totalSizeQuantity += ($size->quantity * object_get($size->pivot, 'total', 1));
        }

        $this->quantityByPiece = $purchaseOrderItem->quantity - $totalSizeQuantity;

        $this->totalQuantity = $this->quantityByPiece + $totalSizeQuantity;

        $this->sizes = $purchaseOrderItem->item->sizes;
    }

    public function render()
    {
        $purchaseOrder = PurchaseOrder::findOrFail($this->purchaseOrderId);

        $purchaseOrderItem = PurchaseOrderItem::findOrFail($this->purchaseOrderItemId);

        return view('livewire.purchase-order-items.form', compact('purchaseOrder', 'purchaseOrderItem'));
    }
}
