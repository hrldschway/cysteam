<?php

namespace App\Http\Livewire\SalesReturns\SalesReturnItem;

use App\Models\Item;
use App\Models\SalesReturn;
use App\Models\SalesReturnItem;
use App\Models\Size;
use App\Models\SupplierItem;
use AttributeAccessor;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $salesReturnId;
    public $salesReturnItemId;
    public $selectedSupplier = null;
    public $selectedCategory = null;
    public $selectedItem = null;
    public $price = 0;
    public $cost = 0;
    public $priceWithTax = 0;
    public $discount = 0;
    public $isPercentage;
    public $discountedPrice = 0;
    public $quantityByPiece = 0;
    public $totalQuantity = 0;
    public $sizes = [];
    public $selectedSizes = [];
    public $errorMessage = null;
    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'price' => ['required'],
            'cost' => ['numeric', 'required']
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

    protected function getDiscount($salesReturnItemId = null)
    {
        $salesReturn = SalesReturn::find($this->salesReturnId);

        $salesReturnItem = SalesReturnItem::find($salesReturnItemId);

        $selectedItem = $salesReturnItem ? $salesReturnItem->item_id : $this->selectedItem;

        if($salesReturn->customer->pricing) {
            $pricing = $salesReturn->customer->pricing;
            $pricingItem = $pricing->pricingItems()
                ->where('item_id', $selectedItem)->first();

            $this->discount = object_get($pricing, 'discount_rate', 0);

            if($pricingItem) {
                $this->isPercentage = false;
                $pricingItem->is_percentage && $this->isPercentage = true;
                $this->discount = object_get($pricingItem, 'discount', 0);
            }

            $this->calculateDiscountedPrice();
        }
    }

    protected function calculateDiscountedPrice()
    {
        $price = $this->priceWithTax;

        $this->discountedPrice = $price - $this->discount;

        if($this->isPercentage) {
            $this->discountedPrice = ($price
            * (100 - $this->discount) / 100);
        }
    }

    protected function checkTotalQuantity()
    {
        $this->reset('errorMessage');
    }

    public function updated($value)
    {
        $this->validateOnly($value);
    }

    public function updatedSelectedItem($value)
    {
        $item = Item::find($value);
        $salesReturn = SalesReturn::find($this->salesReturnId);
        $supplierItem = SupplierItem::where('item_id', $value)->first();

        if($item) {
            $this->price = $item->price;
            $this->cost = $supplierItem->discounted_price;
            $this->priceWithTax = $item->price_with_tax;
            $this->getDiscount();
            $this->reset('selectedSizes');

            foreach($item->sizes as $size) {
                $this->selectedSizes[$size->id] = [
                    'id' => $size->id,
                    'total' => 0,
                ];
            }

        } else {
            $this->reset(['price', 'priceWithTax', 'discountRate', 'discountedPrice',
                'sizes', 'totalQuantity', 'cost']);
        }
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
            if($totalValue > 0 && $this->totalQuantity > 0) {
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

    public function saveSalesReturnItem()
    {
        if($this->errorMessage) {
            return;
        }

        $salesReturnItem = SalesReturnItem::find($this->salesReturnItemId);
        !$salesReturnItem && $salesReturnItem = new SalesReturnItem();
        $salesReturnItem->sales_return_id = $this->salesReturnId;
        $this->selectedItem && $salesReturnItem->item_id = $this->selectedItem;
        $salesReturnItem->quantity = $this->totalQuantity;
        $salesReturnItem->price = $this->price;
        $salesReturnItem->amount = $this->price * $this->totalQuantity;
        $salesReturnItem->cost = $this->cost;
        $salesReturnItem->save();

        $salesReturn = $salesReturnItem->salesReturn;
        $salesReturn->amount = $salesReturn->salesReturnItems->sum('amount');
        $salesReturn->save();

        foreach($this->selectedSizes as $selectedSize) {
            $currentSize = Size::find($selectedSize['id']);
            $attachedSize = $salesReturnItem->sizes()->where('sizes.id', $currentSize->id)->first();
            if($selectedSize['total'] > 0) {
                if($attachedSize) {
                    $attachedSize->pivot->total = $selectedSize['total'];
                    $attachedSize->pivot->save();
                } else {
                    $salesReturnItem->sizes()->attach($currentSize, ['total' => $selectedSize['total']]);
                }
            } elseif($selectedSize['total'] === 0) {
                $salesReturnItem->sizes()->detach($currentSize);
            }
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->isButtonEnabled) {
            $this->saveSalesReturnItem();
            $this->isButtonEnabled = false;
        }

        $this->closeModal();
        $this->emitTo('sales-returns.sales-return-item.sales-return-items', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The bad order item was successfully created.',
        ]);

        if($this->salesReturnItemId) {
            $this->closeModal();
            $this->emitTo('sales-returns.sales-return-item.sales-return-items', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The bad order item was successfully updated.',
            ]);
        }
    }

    public function mount($salesReturnId, $salesReturnItemId = null)
    {
        $this->salesReturnId = $salesReturnId;
        $this->salesReturnItemId = $salesReturnItemId;
        $this->isPercentage = true;

        $salesReturn = SalesReturn::find($this->salesReturnId);

        if($this->salesReturnItemId) {
            $salesReturnItem = SalesReturnItem::find($this->salesReturnItemId);
            $this->selectedItem = $salesReturnItem->item_id;
            $this->price = $salesReturnItem->price;
            $this->priceWithTax = $salesReturnItem->price_with_tax;
            $this->getDiscount($salesReturnItem->id);
            $this->quantityByPiece = $salesReturnItem->quantity_by_piece;
            $this->totalQuantity = $salesReturnItem->quantity;
            $this->cost = $salesReturnItem->cost;

            foreach($salesReturnItem->item->sizes as $size) {
                $currentSize = $salesReturnItem->sizes()->where('sizes.id', $size->id)->first();
                $this->selectedSizes[$size->id] = [
                    'id' => $size->id,
                    'total' => round($currentSize ? object_get($currentSize->pivot, 'total', 0) : 0, 3),
                ];
            }
        }
    }

    public static function modalMaxWidth(): string
    {
        return '5xl';
    }

    public function render()
    {
        $salesReturn = SalesReturn::find($this->salesReturnId);

        $salesReturnItem = SalesReturnItem::find($this->salesReturnItemId);

        !$salesReturnItem && $salesReturnItem = new SalesReturnItem();

        return view('livewire.sales-returns.sales-return-item.form', 
            compact('salesReturn', 'salesReturnItem'));
    }
}
