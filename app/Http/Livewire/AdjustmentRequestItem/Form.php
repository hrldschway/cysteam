<?php

namespace App\Http\Livewire\AdjustmentRequestItem;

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

    public function updatedSelectedItem($itemId)
    {
        if (!is_null($itemId)) {
            $item = Item::find($itemId);
            if (!is_null($item)) {
                $this->price = $item->vatable_price;
            }
        }
    }

    public function mount($adjustmentId)
    {
        $this->adjustmentId = $adjustmentId;
    }

    public function render()
    {
        $adjustment = Adjustment::find($this->adjustmentId);
        $ajdustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);

        if ($adjustment->transaction_type == 'App\Models\Cart') {
            $cart = Cart::find($adjustment->transaction_id);
            $items = $cart->cartItems;
        }

        return view('livewire.adjustment-request-item.form', compact('adjustment', 'ajdustmentRequest', 'items'));
    }
}
