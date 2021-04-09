<?php

namespace App\Http\Livewire\PurchaseRequestItems;

use App\Models\Item;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\SupplierItem;
use Livewire\Component;

class Form extends Component
{
    public $purchaseRequestId;

    public $purchaseRequestItemId;

    public $selectedItem;

    public $selectedSupplier;

    public $discountRate = 0;

    public $discount = 0;

    public $discountedPrice = 0;

    public $supplierItems = [];

    public $selectedSizes = [];

    public function rules()
    {
        return [
            'discountRate' => ['required', 'numeric', 'between:0,100'],
            'discount' => ['required', 'numeric'],
            'discountedPrice' => ['required', 'numeric'],
        ];
    }

    public function getDiscountRate()
    {
        $purchaseRequestItem = PurchaseRequestItem::find($this->purchaseRequestItemId);

        if($purchaseRequestItem && ($purchaseRequestItem->item_id == $this->selectedItem) 
            && ($purchaseRequestItem->supplier_id == $this->selectedSupplier)) {
            $this->discountRate = $purchaseRequestItem->discount_rate;
        } else {
            $this->discountRate = SupplierItem::where('item_id', $this->selectedItem)
                ->where('supplier_id', $this->selectedSupplier)->first()->discount_rate;
        }
    }

    protected function calculateDiscount()
    {
        $price = object_get(SupplierItem::find($this->selectedSupplier), 'price', 0);

        $this->discount = number_format($price * ($this->discountRate / 100), 2);

        $this->discountedPrice = number_format($price - $this->discount, 2);
    }

    public function updatedSelectedItem($value) 
    {
        $selectedSupplier = SupplierItem::whereItemId($value)
            ->orderBy('price')->first();

        $this->selectedSupplier = object_get($selectedSupplier, 'id', null);

        $this->supplierItems = SupplierItem::whereItemId($value)
            ->orderBy('price')->get();

        $this->getDiscountRate();

        $this->calculateDiscount();
    }

    public function updatedSelectedSupplier($value)
    {
        dump('Current selected supplier: ' . $value);
    }

    public function updatedDiscountRate($value)
    {
        $this->calculateDiscount();
    }

    public function store()
    {

    }

    public function mount($purchaseRequestId, $purchaseRequestItemId = null)
    {
        $this->purchaseRequestId = $purchaseRequestId;
        $this->purchaseRequestItemId = $purchaseRequestItemId;
    }

    public function render()
    {
        $purchaseRequest = PurchaseRequest::find($this->purchaseRequestId);

        $purchaseRequestItem = null;

        if($this->purchaseRequestItemId) {
            $purchaseRequestItem = PurchaseRequestItem::find($this->purchaseRequestItemId);
            $this->supplierItems = SupplierItem::whereItemId(object_get($purchaseRequestItem->item, 'id', null))
                ->orderBy('price')->get();
        }

        $items = Item::select('id', 'name')->whereHas('supplierItems')
            ->orderBy('name')->get();
                        
        return view('livewire.purchase-request-items.form', 
            compact('purchaseRequest', 'purchaseRequestItem', 'items'));
    }
}
