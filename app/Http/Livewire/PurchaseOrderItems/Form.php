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

    public function rules()
    {
        return [
            'price' => ['required', 'numeric', 'min:0'],
            'discountRate' => ['required', 'numeric', 'between:0,100'],
            'discount' => ['required', 'numeric'],
            'discountedPrice' => ['required', 'numeric'],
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

    public function update()
    {
        $this->validate();

        $purchaseOrderItem = PurchaseOrderItem::findOrFail($this->purchaseOrderItemId);
        $purchaseOrderItem->price = $this->price;
        $purchaseOrderItem->discount_rate = $this->discountRate;
        $purchaseOrderItem->discount = $this->discount;
        $purchaseOrderItem->discounted_price = $this->discountedPrice;
        $purchaseOrderItem->save();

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
    }

    public function render()
    {
        $purchaseOrder = PurchaseOrder::findOrFail($this->purchaseOrderId);

        $purchaseOrderItem = PurchaseOrderItem::findOrFail($this->purchaseOrderItemId);

        return view('livewire.purchase-order-items.form', compact('purchaseOrder', 'purchaseOrderItem'));
    }
}
