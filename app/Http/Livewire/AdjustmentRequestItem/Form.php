<?php

namespace App\Http\Livewire\AdjustmentRequestItem;

use App\Enums\AdjustmentStateEnum;
use App\Enums\DocumentType;
use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Item;
use Livewire\Component;

class Form extends Component
{
    public $adjustmentId;
    public $adjustmentRequestId;
    public $adjustmentStates = [];
    public $selectedItem = null;
    public $price;
    public $quantity;
    public $cartItemQuantity;
    public $vatablePrice;
    public $selectedAdjustmentState;
    public $itemId;
    public $cartId;
    public $isReturned = false;

    private function getAdjustmentStates(AdjustmentRequest $adjustmentRequest)
    {
        if($adjustmentRequest->document_type == DocumentType::DEBIT) {
            $adjustmentStates = [AdjustmentStateEnum::getValue('ADJUSTMENT_PRICE')];
        } else {
            $adjustmentStates = AdjustmentStateEnum::getValues();
        }

        return $adjustmentStates;
    }

    public function rules()
    {
        return [
            'selectedItem' => ['required', 'exists:items,id'],
            'price' => [
                'required',
                'numeric',
                'between:0,999999.99'
            ],
            'quantity' => [
                'required',
                'numeric',
                'min:1',
                'between:0,999999.99'
            ],
            'description' => ['required'], 
            'selectedAdjustmentState' => ['required'],
            'isReturned' => ['boolean', 'nullable']
        ];
    }

    public function updatedSelectedAdjustmentState($value)
    {
        if ($value != null) {
            return;
        }

        if ($this->itemId != null) {
            return;
        }

        if (!$this->cartId) {
            return;
        }

        $adjustment = Adjustment::find($this->adjustmentId);

        $completedAdjustmentRequests = $adjustment->adjustmentRequests()->where('is_done', 1)
                                ->whereHas('adjustmentRequestItems', function ($query) {
                                    $query->where('item_id', $this->itemId)->where('adjustment_state', 'Adjustment Price');

                                })->get();

        $latestItem = null;
        foreach ($completedAdjustmentRequests as $completedAdjustmentRequest) {
            $latestItem = $completedAdjustmentRequest->adjustmentRequestItems()->where('item_id', $this->itemId)->where('adjustment_state', 'Adjustment Price')->latest()->first();
        }

        $cart = Cart::find($this->cartId);
        $cartItem = $cart->cartItems()->where('item_id', $this->itemId)->first();

        if (!is_null($latestItem)) {
            $this->price = $latestItem->price;
        } else {
            $this->price = round($cartItem->unit_price_with_discount, 2);
        }
    }

    public function updatedSelectedItem($value)
    {
        if ($value != null) {
            $item = Item::find($value);
            
            $this->vatablePrice = $item->price_with_tax;

            $adjustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);

            $adjustment = Adjustment::find($this->adjustmentId);
            $adjustmentRequests = $adjustment->adjustmentRequests()->where('document_type', DocumentType::CREDIT)->get();

            $completedAdjustmentRequests = $adjustment->adjustmentRequests()->where('is_done', true)
                ->whereHas('adjustmentRequestItems', function ($query) use ($item) {
                    $query->where('item_id', $item->id)
                        ->where('adjustment_state', 'Adjustment Price');
                })->get();

            $latestItem = null;
            foreach ($completedAdjustmentRequests as $completedAdjustmentRequest) {
                $latestItem = $completedAdjustmentRequest->adjustmentRequestItems()
                    ->where('item_id', $item->id)
                    ->where('adjustment_state', AdjustmentStateEnum::ADJUSTMENT_PRICE)
                    ->latest()
                    ->first();
            }
            
            $itemQuantity = 0;
            foreach ($adjustmentRequests as $request) {
                $adjustmentRequestItems = $request->adjustmentRequestItems()
                    ->where('item_id', $value)
                    ->where('adjustment_state', AdjustmentStateEnum::BAD_ORDER)
                    ->get();

                foreach ($adjustmentRequestItems as $adjustmentRequestItem) {
                    $itemQuantity += $adjustmentRequestItem->quantity;
                }
            }

            $cart = Cart::find($adjustment->transaction_id);
            $cartItem = $cart->cartItems()->where('item_id', $value)->first();

            if (!is_null($latestItem)) {
                $this->price = $latestItem->price;
            } else {
                $this->price = round($cartItem->unit_price_with_discount, 2);
            }

            $this->cartId = $cart->id;

            if ($adjustmentRequest->document_type == DocumentType::CREDIT) {
                if ($adjustment->transaction_type == 'App\Models\Cart') {
                    $quantity = $cart->cartItems()->where('item_id', $value)->sum('quantity');
                    $this->cartItemQuantity = abs($quantity - $itemQuantity);
                }
                if ($this->selectedAdjustmentState == 'Adjustment Price') {
                    $this->quantity = abs($quantity - $itemQuantity);
                } else {
                    $this->quantity = null;
                }
            }

            if ($adjustmentRequest->document_type == DocumentType::DEBIT) {
                if ($adjustment->transaction_type == 'App\Models\Cart') {
                    $cartItemQuantity = $cart->cartItems()->where('item_id', $value)->sum('quantity');
                }
                $this->quantity = abs($cartItemQuantity - $itemQuantity);
                $this->cartItemQuantity = $this->quantity;
            }
        } else {
            $this->quantity = null;
            $this->price = null;
        }
    }

    public function mount($adjustmentId, $adjustmentRequestId)
    {
        $this->adjustmentId = $adjustmentId;
        $this->adjustmentRequestId = $adjustmentRequestId;
        $adjustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);
        $this->adjustmentStates = $this->getAdjustmentStates($adjustmentRequest);
        $this->selectedAdjustmentState = $this->adjustmentStates[0];
    }

    public function render()
    {
        $adjustment = Adjustment::findOrFail($this->adjustmentId);
        $adjustmentRequest = AdjustmentRequest::findOrFail($this->adjustmentRequestId);
        return view('livewire.adjustment-request-item.form', compact('adjustment', 'adjustmentRequest'));
    }
}
