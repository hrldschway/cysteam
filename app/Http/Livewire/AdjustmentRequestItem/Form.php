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

    public function updatedSelectedItem($itemId)
    {
        if (!is_null($itemId)) {
            $item = Item::find($itemId);
            if (!is_null($item)) {
                $this->price = $item->vatable_price;
            } else {
                $this->price = 0;
            }
        }

        $adjustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);

        if ($adjustmentRequest->document_type == DocumentType::CREDIT) {
            $adjustment = Adjustment::find($this->adjustmentId);

            if ($adjustment->transaction_type == 'App\Models\Cart') {
                $cart = Cart::find($adjustment->transaction_id);
                $this->cartItemQuantity = $cart->cartItems()->where('item_id', $itemId)->sum('quantity');
            }
        }

        if ($adjustmentRequest->document_type == DocumentType::DEBIT) {
            $adjustment = Adjustment::find($this->adjustmentId);
            $adjustmentRequests = $adjustment->adjustmentRequests()->where('document_type', DocumentType::CREDIT)->get();

            $itemQuantity = 0;
            foreach ($adjustmentRequests as $request) {
                $adjustmentRequestItems = $request->adjustmentRequestItems()->where('item_id', $itemId)->get();
                foreach ($adjustmentRequestItems as $adjustmentRequestItem) {
                    $itemQuantity += $adjustmentRequestItem->quantity;
                }
            }

            if ($adjustment->transaction_type == 'App\Models\Cart') {
                $cart = Cart::find($adjustment->transaction_id);
                $cartItemQuantity = $cart->cartItems()->where('item_id', $itemId)->sum('quantity');
            }
            $this->quantity = abs($cartItemQuantity - $itemQuantity);
            $this->totalAmount = $this->quantity * $this->price;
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

        return view('livewire.adjustment-request-item.form', compact('adjustment', 'adjustmentRequest', 'items'));
    }
}
