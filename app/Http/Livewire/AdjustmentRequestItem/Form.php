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
                    $cart = Cart::find($this->cartId);
                    $cartItem = $cart->cartItems()->where('item_id', $this->itemId)->first();
                    
                    if ($cartItem->discount) {
                        $this->price = round($cartItem->unit_price_with_discount, 2);
                    } else {
                        $this->price = round($this->vatablePrice, 2);
                    }
                }

                if ($this->selectedAdjustmentState == 'Adjustment Price') {
                    $this->quantity = $this->cartItemQuantity;
                } else {
                    $this->quantity = null;
                }

                $adjustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);
                if ($adjustmentRequest->document_type == DocumentType::DEBIT) {
                    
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

            $itemQuantity = 0;
            foreach ($adjustmentRequests as $request) {
                $adjustmentRequestItems = $request->adjustmentRequestItems()->where('item_id', $itemId)->where('adjustment_state', 'Bad Order')->get();
                foreach ($adjustmentRequestItems as $adjustmentRequestItem) {
                    $itemQuantity += $adjustmentRequestItem->quantity;
                }
            }

            $cart = Cart::find($adjustment->transaction_id);
            $cartItem = $cart->cartItems()->where('item_id', $this->itemId)->first();

            if ($cartItem->discount) {
                $this->price = round($cartItem->unit_price_with_discount, 2);
            } else {
                $this->price = round($this->vatablePrice, 2);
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
