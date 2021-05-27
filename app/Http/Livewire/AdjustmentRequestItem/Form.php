<?php

namespace App\Http\Livewire\AdjustmentRequestItem;

use App\Enums\DocumentType;
use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use App\Models\Cart;
use App\Models\Item;
use Livewire\Component;

class Form extends Component
{
    public $adjustmentId;
    public $adjustmentRequestId;
    public $selectedItem = null;
    public $price;
    public $quantity;
    public $cartItemQuantity;
    public $vatablePrice;
    public $selectedAdjustmentState;
    public $itemId;
    public $cartId;

    public function updatedSelectedAdjustmentState($value)
    {
        if ($value != null) {
            if ($this->itemId != null) {
                if ($this->cartId) {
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
            }
        }
    }

    public function updatedSelectedItem($itemId)
    {
        $this->itemId = $itemId;
        
        if ($itemId != null) {
            $item = Item::find($itemId);
            
            $this->vatablePrice = $item->vatable_price;

            $adjustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);

            $adjustment = Adjustment::find($this->adjustmentId);
            $adjustmentRequests = $adjustment->adjustmentRequests()->where('document_type', DocumentType::CREDIT)->get();

            $completedAdjustmentRequests = $adjustment->adjustmentRequests()->where('is_done', 1)
                                            ->whereHas('adjustmentRequestItems', function ($query) use ($item) {
                                                $query->where('item_id', $item->id)->where('adjustment_state', 'Adjustment Price');
                                            })->get();

            $latestItem = null;
            foreach ($completedAdjustmentRequests as $completedAdjustmentRequest) {
                $latestItem = $completedAdjustmentRequest->adjustmentRequestItems()->where('item_id', $item->id)->where('adjustment_state', 'Adjustment Price')->latest()->first();
            }
            
            $itemQuantity = 0;
            foreach ($adjustmentRequests as $request) {
                $adjustmentRequestItems = $request->adjustmentRequestItems()->where('item_id', $itemId)->where('adjustment_state', 'Bad Order')->get();

                foreach ($adjustmentRequestItems as $adjustmentRequestItem) {
                    $itemQuantity += $adjustmentRequestItem->quantity;
                }
            }

            $cart = Cart::find($adjustment->transaction_id);
            $cartItem = $cart->cartItems()->where('item_id', $this->itemId)->first();

            if (!is_null($latestItem)) {
                $this->price = $latestItem->price;
            } else {
                $this->price = round($cartItem->unit_price_with_discount, 2);
            }

            $this->cartId = $cart->id;

            if ($adjustmentRequest->document_type == DocumentType::CREDIT) {
                if ($adjustment->transaction_type == 'App\Models\Cart') {
                    $quantity = $cart->cartItems()->where('item_id', $itemId)->sum('quantity');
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
                    $cartItemQuantity = $cart->cartItems()->where('item_id', $itemId)->sum('quantity');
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
    }

    public function render()
    {
        $adjustment = Adjustment::find($this->adjustmentId);
        $adjustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);
        
        if ($adjustment->transaction_type == 'App\Models\Cart') {
            $cart = Cart::find($adjustment->transaction_id);
            $items = $cart->cartItems;
        }

        if ($adjustmentRequest->document_type == 'Debit') {
            $adjustmentStates = collect(['Adjustment Price']);
        } else {
            $adjustmentStates = collect(['Adjustment Price', 'Bad Order']);
        }

        return view('livewire.adjustment-request-item.form', compact('adjustment', 'adjustmentRequest', 'items', 'adjustmentStates'));
    }
}
