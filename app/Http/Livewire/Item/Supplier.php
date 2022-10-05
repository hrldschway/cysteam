<?php

namespace App\Http\Livewire\Item;

use App\Helpers\AttributeAccessorHelper as AttributeAccessor;
use App\Models\Item;
use App\Models\Supplier as ModelsSupplier;
use App\Models\SupplierItem;
use Livewire\Component;

class Supplier extends Component
{
    public $itemId;

    public $supplierItemId;

    public $selectedSupplier;

    public $price = 0;

    public $discountRate = 0;

    public $discount = 0;
    
    public $discountedPrice = 0;

    public $isDiscountRate = true;

    public $remarks;

    public function rules()
    {
        return [
            'selectedSupplier' => ['required', 'exists:suppliers,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'discountRate' => ['required', 'integer', 'min:0', 'max:100'],
            'discount' => ['required', 'numeric', 'min:0', function($attribute, $value, $onFailure) {
                return $value > $this->price 
                    ? $onFailure(ucfirst($attribute) . ' must not be greater than the price.')
                    : null;
            }],
            'remarks' => ['nullable'],
            'isDiscountRate' => ['nullable'],
        ];
    }

    public function messages()
    {
        return [
            'selectedSupplier.required' => 'The supplier is required.',
        ];
    }

    public function updated($propertyName)
    {
        return $this->validateOnly($propertyName);
    }

    public function submit()
    {
        $this->validate();
        
        $supplierItem = SupplierItem::find($this->supplierItemId);
        !$supplierItem && $supplierItem = new SupplierItem();
        $supplierItem->supplier_id      = $this->selectedSupplier;
        $supplierItem->item_id          = $this->itemId;
        $supplierItem->price            = $this->price;
        $supplierItem->discount_rate    = $this->discountRate;
        $supplierItem->discount         = $this->discount;
        $supplierItem->remarks          = $this->remarks;
        $supplierItem->is_discount_rate = $this->isDiscountRate;
        $supplierItem->save();

        session()->flash('status', 'The item supplier was ' 
            . ($this->supplierItemId ? 'updated' : 'created.'));

        return redirect()->route('items.show', $this->itemId);
    }

    public function mount($itemId, $supplierItemId = null)
    {
        $this->itemId = $itemId;

        $this->supplierItemId = $supplierItemId;

        $supplierItem = SupplierItem::find($this->supplierItemId);

        if($supplierItem) {
            $this->selectedSupplier = $supplierItem->item_id;
            $this->price = AttributeAccessor::format_quantity($supplierItem->price);
            $this->discountRate = $supplierItem->discount_rate;
            $this->discount = AttributeAccessor::format_quantity($supplierItem->discount);
            $this->remarks = $supplierItem->remarks;
            $this->isDiscountRate = $supplierItem->is_discount_rate;
        }
    }

    public function render()
    {
        $item = Item::findOrFail($this->itemId);

        $supplierItem = null;

        $this->supplierItemId && $supplierItem = SupplierItem::findOrFail($this->supplierItemId);

        $excludedItems = $item->supplierItems->pluck('supplier_id');

        $suppliers = ModelsSupplier::select('id', 'name')->whereNotIn('id', $excludedItems)->where('is_principal', true)
            ->orderBy('name')->get();

        return view('livewire.item.supplier', compact('suppliers', 'item', 'supplierItem'));
    }
}
