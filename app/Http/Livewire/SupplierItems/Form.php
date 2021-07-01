<?php

namespace App\Http\Livewire\SupplierItems;

use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\SupplierItem;
use App\Traits\DiscountTrait;
use App\Traits\HistoryTrait;
use Livewire\Component;
use AttributeAccessor;

class Form extends Component
{
    use DiscountTrait, HistoryTrait;

    public $supplierId;

    public $supplierItemId;

    public $selectedItem;

    public $price = 0;

    public $discountRate = 0;

    public $discount = 0;

    public $discountedPrice = 0;

    public $isDiscountRate = true;

    public $remarks;

    public $from;

    public $purchaseOrderId;

    public function rules()
    {
        return [
            'selectedItem' => ['required', 'exists:items,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'discountRate' => ['required', 'integer', 'min:0', 'max:100'],
            'discount' => ['required', 'numeric', 'min:0'],
            'isDiscountRate' => ['nullable'],
        ];
    }

    public function updated($propertyName)
    {
        return $this->validateOnly($propertyName);
    }

    public function updatedPrice($value)
    {
        $this->price = floatval($value);
    }

    public function updatedDiscountRate($value)
    {
        $this->discountRate = floatval($value);

        if($this->discountRate < 0) {
            $this->discountRate = 0;
        } elseif($this->discountRate > 100) {
            $this->discountRate = 100;
        }
    }

    public function updatedDiscount($value)
    {
        $this->discount = floatval($value);
    }

    public function submit()
    {
        $this->validate();
        
        $supplierItem = SupplierItem::find($this->supplierItemId);
        !$supplierItem && $supplierItem = new SupplierItem();
        $supplierItem->supplier_id      = $this->supplierId;
        $supplierItem->item_id          = $this->selectedItem;
        $supplierItem->price            = $this->price;
        $supplierItem->discount_rate    = $this->discountRate;
        $supplierItem->discount         = $this->discount;
        $supplierItem->remarks          = $this->remarks;
        $supplierItem->is_discount_rate = $this->isDiscountRate;
        $supplierItem->save();

        $this->generateSupplierItemHistory($supplierItem);

        session()->flash('status', 'The supplier item was ' 
            . ($this->supplierItemId ? 'updated' : 'create'));

        if ($this->from) {
            $purchaseOrder = PurchaseOrder::find($this->purchaseOrderId);
            $this->calculatePurchaseDiscounts($purchaseOrder, $this->from);

            return redirect()->route('receiptEntries.receiptEntry', $purchaseOrder->id);
        } else {
            return redirect()->route('suppliers.show', $this->supplierId);
        }
    }

    public function mount($from = null, $purchaseOrderId = null, $supplier, $supplierItem = null)
    {
        $this->from = $from;

        $this->purchaseOrderId = $purchaseOrderId;

        $this->supplierId = $supplier;

        $this->supplierItemId = $supplierItem;

        $supplierItem = SupplierItem::find($this->supplierItemId);

        if($supplierItem) {
            $this->selectedItem = $supplierItem->item_id;
            $this->price = AttributeAccessor::format_quantity($supplierItem->price);
            $this->discountRate = $supplierItem->discount_rate;
            $this->discount = AttributeAccessor::format_quantity($supplierItem->discount);
            $this->remarks = $supplierItem->remarks;
            $this->isDiscountRate = $supplierItem->is_discount_rate;
        }
    }

    public function render()
    {
        $supplier = Supplier::findOrFail($this->supplierId);

        $supplierItem = null;

        $this->supplierItemId && $supplierItem = SupplierItem::findOrFail($this->supplierItemId);

        $excludedItems = $supplier->supplierItems->pluck('item_id');

        $items = Item::select('id', 'name')->whereNotIn('id', $excludedItems)
            ->orderBy('name')->get();

        return view('livewire.supplier-items.form', compact('supplier', 'supplierItem', 'items'));
    }
}
