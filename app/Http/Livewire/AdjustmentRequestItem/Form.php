<?php

namespace App\Http\Livewire\AdjustmentRequestItem;

use App\Enums\AdjustmentStateEnum;
use App\Enums\DocumentType;
use App\Helpers\AttributeAccessorHelper as AttributeAccessor;
use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use App\Traits\AdjustmentRequestItemable;
use Livewire\Component;

class Form extends Component
{
    use AdjustmentRequestItemable;

    public $adjustmentId;
    public $adjustmentRequestId;
    public $adjustmentStates = [];
    public $selectedItem = null;
    public $price;
    public $transactionItemPrice;
    public $quantity;
    public $transactionItemQuantity;
    public $selectedAdjustmentState;
    public $itemId;
    public $cartId;
    public $isReturned = false;
    public $description;
    public $sizes = [];
    public $selectedSizes = [];

    private function getAdjustmentStates(AdjustmentRequest $adjustmentRequest)
    {
        if($adjustmentRequest->document_type == DocumentType::DEBIT) {
            $adjustmentStates = [AdjustmentStateEnum::getValue('ADJUSTMENT_PRICE')];
        } else {
            $adjustmentStates = AdjustmentStateEnum::getValues();
        }

        return $adjustmentStates;
    }

    private function setItemQuantity()
    {
        $adjustment = Adjustment::with('transaction')->find($this->adjustmentId);
        $adjustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);
        $itemQuantity = $this->getItemQuantity($adjustment, $adjustmentRequest, $this->selectedItem, $this->selectedAdjustmentState);
        $this->quantity = AttributeAccessor::format_quantity($itemQuantity['quantity']);
        $this->transactionItemQuantity = AttributeAccessor::format_quantity($itemQuantity['transactionItemQuantity']);
    }

    public function rules()
    {
        $adjustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);
        
        return [
            'selectedItem' => ['required', 'exists:items,id'],
            'price' => ['required', 'numeric', 'min:0',
                function ($attribute, $value, $fail) use($adjustmentRequest) {
                    if($adjustmentRequest->document_type == DocumentType::CREDIT) {
                        $value > $this->transactionItemPrice
                            ? $fail('The ' . $attribute . ' must be less than or equal to ₱' . $this->transactionItemPrice)
                            : null;
                    } elseif($adjustmentRequest->document_type == DocumentType::DEBIT) {
                        $value < $this->transactionItemPrice
                            ? $fail('The ' . $attribute . ' must be greater than or equal to ₱' . $this->transactionItemPrice)
                            : null;
                    } else {
                        $fail('Invalid adjustment request supplied.');
                    }
                },
            ],
            'quantity' => ['required', 'numeric', 'min:0.1',
                'lte:' . $this->transactionItemQuantity,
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
        $value == AdjustmentStateEnum::BAD_ORDER && $this->price = $this->transactionItemPrice;
        $value == AdjustmentStateEnum::ADJUSTMENT_PRICE && $this->isReturned = false;
        $adjustment = Adjustment::find($this->adjustmentId);
        $adjustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);

        $isAvailable = $this->checkTransactionItemAvailability($adjustment, $adjustmentRequest, $this->selectedItem);
        !$isAvailable 
            ? $this->reset(['selectedItem', 'price', 'transactionItemPrice', 'quantity', 'transactionItemQuantity'])
            : null;

        $this->price = $this->getItemPrice($adjustment, $this->selectedItem, $value);
        $this->transactionItemPrice = $this->getItemPrice($adjustment, $this->selectedItem, $value);
        $this->setItemQuantity();
        $this->resetValidation();
    }

    public function updatedSelectedItem($value)
    {
        $adjustment = Adjustment::find($this->adjustmentId);
        $transactionItem = $this->getAdjustmentTransactionItem($adjustment, $value);
        $this->price = $this->getItemPrice($adjustment, $value, $this->selectedAdjustmentState);
        $this->transactionItemPrice = $this->getItemPrice($adjustment, $value, $this->selectedAdjustmentState);
        $this->sizes = $this->getTransactionItemSizes($transactionItem);
        $this->selectedSizes = $this->getTransactionItemSizes($transactionItem, true);
        $this->setItemQuantity();
        $this->resetValidation();
    }

    public function setSelectedSize($size, $acquiredQuantity)
    {
        $total = AttributeAccessor::divnum($acquiredQuantity, $size['quantity']);
        $totalQuantity = round($size['quantity'] * $total, 3);
        $selectedSize = [
            'id' => $size['id'],
            'name' => $size['name'],
            'unit_of_measurement' => $size['unit_of_measurement'],
            'quantity' => round($size['quantity'], 3),
            'total' => $total,
            'total_quantity' => $totalQuantity,
            'acquired_quantity' => $acquiredQuantity,
        ];

        $this->selectedSizes[$size['id']] = $selectedSize;
        $this->quantity = $this->calculateSelectedSizesQuantity();
    }

    public function calculateSelectedSizesQuantity()
    {
        $acquiredTotalQuantity = 0;
        foreach($this->selectedSizes as $selectedSize) {
            $acquiredTotalQuantity += $selectedSize['acquired_quantity'];
        }
        return $acquiredTotalQuantity;
    }

    public function decreaseSelectedSize($sizeId)
    {
        $selectedSize = $this->selectedSizes[$sizeId];
        $acquiredQuantity = --$selectedSize['acquired_quantity'];
        $acquiredQuantity = $acquiredQuantity > 0 ? $acquiredQuantity : 0;
        $this->setSelectedSize($selectedSize, AttributeAccessor::format_quantity($acquiredQuantity));
    }

    public function manualSelectedSize($selectedTotal, $sizeId)
    {
        $selectedTotal = $selectedTotal == '-0' ? 0 : $selectedTotal; 
        $selectedTotal = (float) $selectedTotal;
        $size = $this->sizes[$sizeId];
        $remainingQuantity = $size['total_quantity'];
        $selectedSize = $this->selectedSizes[$sizeId];

        $acquiredQuantity = 0;
        if($selectedTotal >= 0 && $selectedTotal < $remainingQuantity) {
            $acquiredQuantity = $selectedTotal;
        } elseif($selectedTotal > 0 && $selectedTotal >= $remainingQuantity) {
            $acquiredQuantity = $remainingQuantity;
        } elseif($selectedTotal == '-0') {
            $acquiredQuantity = 0;
        }

        $this->setSelectedSize($selectedSize, AttributeAccessor::format_quantity($acquiredQuantity));
    }

    public function increaseSelectedSize($sizeId)
    {
        $size = $this->sizes[$sizeId];
        $remainingQuantity = $size['total_quantity'];
        $selectedSize = $this->selectedSizes[$sizeId];
        $selectedTotal = ++$selectedSize['acquired_quantity'];
        $acquiredQuantity = $selectedTotal > $remainingQuantity ? $remainingQuantity : $selectedTotal;
        $this->setSelectedSize($selectedSize, AttributeAccessor::format_quantity($acquiredQuantity));
    }

    public function compileAdjustmentRequestItemAttributes()
    {
        return [
            'adjustment_state' => $this->selectedAdjustmentState,
            'description'      => $this->description,
            'is_returned'      => $this->isReturned,
            'item_id'          => $this->selectedItem,
            'price'            => $this->price,
            'quantity'         => AttributeAccessor::format_quantity($this->quantity),
            'selected_sizes'   => $this->selectedSizes,
        ];
    }

    public function save()
    {
        $this->validate();
        request()->merge($this->compileAdjustmentRequestItemAttributes());
        $adjustment = Adjustment::find($this->adjustmentId);
        $adjustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);
        $transactionItem = $this->getAdjustmentTransactionItem($adjustment, $this->selectedItem);
        $this->generateAdjustmentRequestItem(request(), $adjustmentRequest, $transactionItem);
        session()->flash('status', 'The adjustment request item was created.');

        return redirect()->route('adjustmentRequests.show', [$adjustment->id, $adjustmentRequest->id]);
    }

    public function mount($adjustmentId, $adjustmentRequestId)
    {
        $this->adjustmentId = $adjustmentId;
        $this->adjustmentRequestId = $adjustmentRequestId;
        $adjustment = Adjustment::find($this->adjustmentId);
        $adjustmentRequest = AdjustmentRequest::find($this->adjustmentRequestId);
        $this->cartId = $adjustment->transaction_id;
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
