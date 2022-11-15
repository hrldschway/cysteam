<?php

namespace App\Http\Livewire\PurchaseQuotationItems;

use App\Models\Item;
use App\Models\PurchaseQuotation;
use App\Models\PurchaseQuotationItem;
use App\Models\Size;
use Livewire\Component;

class PurchaseQuotationItemForm extends Component
{
    public $purchaseQuotationId, $purchaseQuotationItemId;

    public $selectedItem, $selectedItemText, $supplierItemRoute, $selectedSize;

    public $quantity, $unitPrice, $amount;

    protected function getPurchaseQuotation(): PurchaseQuotation
    {
        return PurchaseQuotation::find($this->purchaseQuotationId);
    }

    protected function getPurchaseQuotationItem(): ?PurchaseQuotationItem
    {
        return PurchaseQuotationItem::find($this->purchaseQuotationItemId);
    }

    public function rules()
    {
        $purchaseQuotationItemAlreadyExist = PurchaseQuotationItem::where('purchase_quotation_id', $this->purchaseQuotationId)
            ->where('item_id', $this->selectedItem)->where('size_id', $this->selectedSize)
            ->where('id', '!=', $this->purchaseQuotationItemId)->exists();
        return [
            'selectedItem' => ['required', 'exists:items,id', function ($attr, $value, $fail) use ($purchaseQuotationItemAlreadyExist) {
                if ($purchaseQuotationItemAlreadyExist) {
                    $fail('The purchase quotation item with selected unit already exist. Select another.');
                }
            }],
            'selectedSize' => ['required', function ($attr, $value, $fail) use ($purchaseQuotationItemAlreadyExist) {
                if ($value && Size::where('id', $value)->doesntExist()) {
                    $fail('The selected size doesn\'t exist.');
                }

                if ($purchaseQuotationItemAlreadyExist) {
                    $fail('The purchase quotation item with selected unit already exist. Select another.');
                }
            }],
            'quantity' => ['nullable', 'numeric', 'gte:0'],
            'unitPrice' => ['nullable', 'numeric', 'gte:0'],
            'amount' => ['nullable', 'numeric', 'gte:0'],
        ];
    }

    public function renderItemSizeSelect()
    {
        $itemSizeRoute = route('purchaseQuotations.sizes', $this->selectedItem);
        $this->dispatchBrowserEvent('render-item-size-select', compact('itemSizeRoute'));
        $this->selectedSize = 0;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedUnitPrice($value)
    {
        $this->amount = floatval($this->quantity) * floatval($value);
    }

    public function updatedQuantity($value)
    {
        $this->amount = floatval($this->unitPrice) * floatval($value);
    }

    public function save()
    {
        $this->validate();

        if ($purchaseQuotationItem = $this->getPurchaseQuotationItem()) {
            $purchaseQuotationItem->fill([
                'purchase_quotation_id' => $this->purchaseQuotationId,
                'item_id' => $this->selectedItem,
                'size_id' => $this->selectedSize ? $this->selectedSize : null,
                'quantity' => $this->quantity ? floatval($this->quantity) : null,
                'unit_price' => $this->unitPrice ? floatval($this->unitPrice) : null,
                'amount' => $this->amount ? floatval($this->amount) : null
            ]);
            $sessionMessage = 'The purchase quotation item has been updated.';
        } else {
            $purchaseQuotationItem = new PurchaseQuotationItem([
                'purchase_quotation_id' => $this->purchaseQuotationId,
                'item_id' => $this->selectedItem,
                'size_id' => $this->selectedSize ? $this->selectedSize : null,
                'quantity' => $this->quantity ? floatval($this->quantity) : null,
                'unit_price' => $this->unitPrice ? floatval($this->unitPrice) : null,
                'amount' => $this->amount ? floatval($this->amount) : null
            ]);
            $sessionMessage = 'The purchase quotation item has been added.';
        }

        $purchaseQuotationItem->save();

        session()->flash('status', $sessionMessage);
        return redirect()->route('purchaseQuotations.show', $this->purchaseQuotationId);
    }

    public function mount($purchaseQuotationId, $purchaseQuotationItemId = null)
    {
        $this->purchaseQuotationId = $purchaseQuotationId;
        $purchaseQuotation = $this->getPurchaseQuotation();
        $this->supplierItemRoute = route('purchaseQuotations.supplierItems', [$purchaseQuotationId, $purchaseQuotation->supplier_id]);
        $this->purchaseQuotationItemId = $purchaseQuotationItemId;
        if ($this->purchaseQuotationItemId) {
            $this->selectedItem = object_get($this->getPurchaseQuotationItem(), 'item_id');
            $this->selectedItemText = Item::select('name')->where('id', $this->selectedItem)->pluck('name')->first();
        }
    }

    public function render()
    {
        $purchaseQuotation = $this->getPurchaseQuotation();
        return view('livewire.purchase-quotation-items.purchase-quotation-item-form', compact('purchaseQuotation'));
    }
}
