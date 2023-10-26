<?php

namespace App\Http\Livewire\PurchaseQuotations\PurchaseQuotationItems;

use App\Models\Item;
use App\Models\PurchaseQuotation;
use App\Models\PurchaseQuotationItem;
use App\Models\Size;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $purchaseQuotation;
    public $purchaseQuotationItem;
    public $supplierItemRoute;
    public $itemName;
    public $sizeRoute;
    public $sizeName;

    protected function rules()
    {
        $purchaseQuotationItemAlreadyExist = PurchaseQuotationItem::where('purchase_quotation_id', $this->purchaseQuotation->id)
            ->where('item_id', $this->purchaseQuotationItem->item_id)->where('size_id', $this->purchaseQuotationItem->size_id)
            ->where('id', '!=', $this->purchaseQuotationItem->id)->exists();
        return [
            'purchaseQuotationItem.item_id' => ['required', 'exists:items,id', function ($attr, $value, $fail) use ($purchaseQuotationItemAlreadyExist) {
                if ($purchaseQuotationItemAlreadyExist) {
                    $fail('The purchase quotation item with selected unit already exist. Select another.');
                }
            }],
            'purchaseQuotationItem.size_id' => ['nullable', function ($attr, $value, $fail) use ($purchaseQuotationItemAlreadyExist) {
                if ($value && Size::where('id', $value)->doesntExist()) {
                    $fail('The selected size doesn\'t exist.');
                }

                if ($purchaseQuotationItemAlreadyExist) {
                    $fail('The purchase quotation item with selected unit already exist. Select another.');
                }
            }],
            'purchaseQuotationItem.quantity' => ['nullable', 'numeric', 'gte:0'],
            'purchaseQuotationItem.unit_price' => ['nullable', 'numeric', 'gte:0'],
            'purchaseQuotationItem.amount' => ['nullable', 'numeric', 'gte:0'],
        ];
    }

    public function mount($purchaseQuotationId, $purchaseQuotationItemId = null)
    {
        $this->purchaseQuotation = PurchaseQuotation::find($purchaseQuotationId);
        $this->purchaseQuotationItem = PurchaseQuotationItem::findOrNew($purchaseQuotationItemId);

        if ($this->purchaseQuotationItem->id) {
            $this->itemName = $this->purchaseQuotationItem->item->name;

            if ($this->purchaseQuotationItem->size) {
                $this->sizeName = $this->purchaseQuotationItem->size->name;
            }
        }

        $this->supplierItemRoute = route('purchaseQuotations.supplierItems', [$purchaseQuotationId, $this->purchaseQuotation->supplier_id]);
    }

    public function updatedPurchaseQuotationItemItemId($value)
    {
        $this->sizeRoute = route('purchaseQuotations.sizes', $value);
        $this->dispatchBrowserEvent('render-item-size-select');
    }

    public function updatedPurchaseQuotationItemUnitPrice($value)
    {
        $this->purchaseQuotationItem->amount = floatval($this->purchaseQuotationItem->quantity) * floatval($value);
    }

    public function save()
    {
        $this->validate();
        
        $this->purchaseQuotationItem->purchase_quotation_id = $this->purchaseQuotation->id;
        $this->purchaseQuotationItem->save();

        $this->closeModal();
        $this->emitTo('purchase-quotations.purchase-quotation-items.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The purchase quotation item was successfully created.',
        ]);
    }

    public function render()
    {
        return view('livewire.purchase-quotations.purchase-quotation-items.form');
    }
}
