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
    public $totalAmount;
    public $cartItemQuantity;
    public $vatablePrice;
    public $selectedAdjustmentState;
    public $isDisabled = 0;

    public function updatedSelectedAdjustmentState($value)
    {
        $this->isDisabled = 1;
    }

    public function updatedSelectedItem($itemId)
    {
        if (!is_null($itemId)) {
            $item = Item::find($itemId);
            if (!is_null($item)) {
                $this->price = $item->vatable_price;
                $this->quantity = null;
                $this->totalAmount = null;
                $this->vatablePrice = $item->vatable_price;
            } else {
                $this->price = 0;
            }
        }

        $adjustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);

        $adjustment = Adjustment::find($this->adjustmentId);
        $adjustmentRequests = $adjustment->adjustmentRequests()->where('document_type', DocumentType::CREDIT)->get();

        $itemQuantity = 0;
        foreach ($adjustmentRequests as $request) {
            $adjustmentRequestItems = $request->adjustmentRequestItems()->where('item_id', $itemId)->get();
            foreach ($adjustmentRequestItems as $adjustmentRequestItem) {
                $itemQuantity += $adjustmentRequestItem->quantity;
            }
        }

        if ($adjustmentRequest->document_type == DocumentType::CREDIT) {
            if ($adjustment->transaction_type == 'App\Models\Cart') {
                $cart = Cart::find($adjustment->transaction_id);
                $quantity = $cart->cartItems()->where('item_id', $itemId)->sum('quantity');
                $this->cartItemQuantity = abs($quantity - $itemQuantity);
            }
        }

        if ($adjustmentRequest->document_type == DocumentType::DEBIT) {
            if ($adjustment->transaction_type == 'App\Models\Cart') {
                $cart = Cart::find($adjustment->transaction_id);
                $cartItemQuantity = $cart->cartItems()->where('item_id', $itemId)->sum('quantity');
            }
            $this->quantity = abs($cartItemQuantity - $itemQuantity);
            $this->totalAmount = round($this->quantity * $this->price, 2);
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

        $adjustmentStates = collect(['Refund', 'Bad Order']);

        return view('livewire.adjustment-request-item.form', compact('adjustment', 'adjustmentRequest', 'items', 'adjustmentStates'));
    }
}
