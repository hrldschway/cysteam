<?php

namespace App\Http\Livewire\BadOrders\BadOrderItems;

use App\Models\BadOrder;
use App\Models\BadOrderItem;
use App\Models\Item;
use App\Models\Size;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;
use AttributeAccessor;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $badOrderId;
    public $badOrderItemId;
    public $selectedSupplier = null;
    public $selectedCategory = null;
    public $selectedItem = null;
    public $price = 0;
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

    protected function getDiscount($badOrderItemId = null)
    {
        $badOrder = BadOrder::find($this->badOrderId);

        $badOrderItem = BadOrderItem::find($badOrderItemId);

        $selectedItem = $badOrderItem ? $badOrderItem->item_id : $this->selectedItem;

        if($badOrder->customer->pricing) {
            $pricing = $badOrder->customer->pricing;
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
        $badOrder = BadOrder::find($this->badOrderId);

        if($item) {
            $this->price = $item->price;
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
                'sizes', 'totalQuantity']);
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

    public function saveBadOrderItem()
    {
        if($this->errorMessage) {
            return;
        }

        $badOrderItem = BadOrderItem::find($this->badOrderItemId);
        !$badOrderItem && $badOrderItem = new BadOrderItem();
        $badOrderItem->bad_order_id = $this->badOrderId;
        $this->selectedItem && $badOrderItem->item_id = $this->selectedItem;
        $badOrderItem->quantity = $this->totalQuantity;
        $badOrderItem->price = $this->price;
        $badOrderItem->amount = $this->price * $this->totalQuantity;
        $badOrderItem->save();

        $badOrder = $badOrderItem->badOrder;
        $badOrder->amount = $badOrder->badOrderItems->sum('amount');
        $badOrder->save();

        foreach($this->selectedSizes as $selectedSize) {
            $currentSize = Size::find($selectedSize['id']);
            $attachedSize = $badOrderItem->sizes()->where('sizes.id', $currentSize->id)->first();
            if($selectedSize['total'] > 0) {
                if($attachedSize) {
                    $attachedSize->pivot->total = $selectedSize['total'];
                    $attachedSize->pivot->save();
                } else {
                    $badOrderItem->sizes()->attach($currentSize, ['total' => $selectedSize['total']]);
                }
            } elseif($selectedSize['total'] === 0) {
                $badOrderItem->sizes()->detach($currentSize);
            }
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->isButtonEnabled) {
            $this->saveBadOrderItem();
            $this->isButtonEnabled = false;
        }
        
        $this->closeModal();
        $this->emitTo('bad-orders.bad-order-items.bad-order-items', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The bad order item was successfully created.',
        ]);

        if($this->badOrderItemId) {
            $this->closeModal();
            $this->emitTo('bad-orders.bad-order-items.bad-order-items', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The bad order item was successfully updated.',
            ]);
        }
    }

    public function mount($badOrderId, $badOrderItemId = null)
    {
        $this->badOrderId = $badOrderId;
        $this->badOrderItemId = $badOrderItemId;
        $this->isPercentage = true;

        $badOrder = BadOrder::find($this->badOrderId);

        if($this->badOrderItemId) {
            $badOrderItem = BadOrderItem::find($this->badOrderItemId);
            $this->selectedItem = $badOrderItem->item_id;
            $this->price = $badOrderItem->price;
            $this->priceWithTax = $badOrderItem->price_with_tax;
            $this->getDiscount($badOrderItem->id);
            $this->quantityByPiece = $badOrderItem->quantity_by_piece;
            $this->totalQuantity = $badOrderItem->quantity;

            foreach($badOrderItem->item->sizes as $size) {
                $currentSize = $badOrderItem->sizes()->where('sizes.id', $size->id)->first();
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
        $badOrder = BadOrder::find($this->badOrderId);

        $badOrderItem = BadOrderItem::find($this->badOrderItemId);

        !$badOrderItem && $badOrderItem = new BadOrderItem();

        return view('livewire.bad-orders.bad-order-items.form', compact('badOrder', 'badOrderItem'));
    }
}
