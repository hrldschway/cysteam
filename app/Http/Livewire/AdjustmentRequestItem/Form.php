<?php

namespace App\Http\Livewire\AdjustmentRequestItem;

use App\Enums\AdjustmentStateEnum;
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
    public $adjustmentStates = [];
    public $selectedItem = null;
    public $price;
    public $quantity;
    public $cartItemQuantity;
    public $selectedAdjustmentState;
    public $itemId;
    public $cartId;
    public $isReturned = false;
    public $description;

    private function getAdjustmentStates(AdjustmentRequest $adjustmentRequest)
    {
        if($adjustmentRequest->document_type == DocumentType::DEBIT) {
            $adjustmentStates = [AdjustmentStateEnum::getValue('ADJUSTMENT_PRICE')];
        } else {
            $adjustmentStates = AdjustmentStateEnum::getValues();
        }

        return $adjustmentStates;
    }

    private function setItemPrice()
    {
        $adjustment = Adjustment::find($this->adjustmentId);

        $latestAdjustmentRequest = $adjustment->adjustmentRequests()
            ->where('is_done', true)
            ->whereHas('adjustmentRequestItems', function($query) {
                $query->where('item_id', $this->selectedItem)
                    ->where('adjustment_state', 'Adjustment Price');
            })->latest()->first();

        $latestAdjustmentRequestItem = $latestAdjustmentRequest 
            ? $latestAdjustmentRequest->adjustmentRequestItems()
                ->where('item_id', $this->selectedItem)
                ->where('adjustment_state', 'Adjustment Price')
                ->latest()->first()
            : null;
        
        $cart = $adjustment->transaction;
        $cartItem = $cart->cartItems()->where('item_id', $this->selectedItem)->first();

        $this->price = $latestAdjustmentRequestItem 
            ? object_get($latestAdjustmentRequestItem, 'price', 0)
            : object_get($cartItem, 'unit_price_with_discount', 0);
    }

    private function getAdjustmentRequestItemQuantity()
    {
        $adjustment = Adjustment::find($this->adjustmentId);

        return $adjustment->adjustmentRequestItems()
            ->where('adjustment_requests.document_type', DocumentType::CREDIT)
            ->where('adjustment_request_items.item_id', $this->selectedItem)
            ->where('adjustment_request_items.adjustment_state', AdjustmentStateEnum::BAD_ORDER)
            ->sum('quantity');
    }

    private function setItemQuantity()
    {
        $itemQuantity = $this->getAdjustmentRequestItemQuantity();
        $adjustment = Adjustment::with('transaction')->find($this->adjustmentId);
        $adjustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);
        $cart = $adjustment->transaction;
        $cartItem = $cart->cartItems()->where('item_id', $this->selectedItem)->first();

        switch ($adjustmentRequest->document_type) {
            case DocumentType::CREDIT:
                $this->quantity = null;
                $adjustment->transaction_type == Cart::class 
                    ? $this->cartItemQuantity = abs(object_get($cartItem, 'quantity', 0) - $itemQuantity)
                    : null;

                $this->selectedAdjustmentState == AdjustmentStateEnum::ADJUSTMENT_PRICE
                    ? $this->quantity = abs(object_get($cartItem, 'quantity', 0) - $itemQuantity)
                    : null;
                break;

            case DocumentType::DEBIT:
                $adjustment->transaction_type == Cart::class 
                    ? $cartItemQuantity = object_get($cartItem, 'quantity', 0)
                    : $cartItemQuantity = 0;

                $this->quantity = abs($cartItemQuantity - $itemQuantity);
                $this->cartItemQuantity = $this->quantity;
                break;
        }
    }

    private function getAdjustmentTransaction(Adjustment $adjustment)
    {
        $transaction = $adjustment->transaction;
        $transactionItem = $transaction->cartItems()->where('item_id', $this->selectedItem)->first();
        $item = Item::find($this->selectedItem);

        return $item;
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

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSelectedAdjustmentState($value)
    {
        $this->setItemPrice();
        $this->setItemQuantity();
    }

    public function updatedSelectedItem($value)
    {
        $this->quantity = null;
        $this->price = null;

        $item = Item::where('id', $value)->exists();

        if($item) {
            $adjustment = Adjustment::find($this->adjustmentId);
            $this->cartId = $adjustment->transaction_id;
            $this->setItemPrice();
            $this->setItemQuantity();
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
