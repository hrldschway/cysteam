<?php

namespace App\Http\Livewire\AdjustmentRequestItem;

use App\Enums\AdjustmentStateEnum;
use App\Enums\DocumentType;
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
        $this->quantity = $itemQuantity['quantity'];
        $this->transactionItemQuantity = $itemQuantity['transactionItemQuantity'];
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
            'quantity' => ['required', 'numeric', 'min:1',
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

        $isAvailable = $this->checkTransactionItemAvailability($adjustment, $adjustmentRequest, $value, $this->selectedItem);
        !$isAvailable 
            ? $this->reset(['selectedItem', 'price', 'transactionItemPrice', 'quantity', 'transactionItemQuantity'])
            : null;

        $this->getItemPrice($adjustment, $this->selectedItem);
        $this->setItemQuantity();
        $this->resetValidation();
    }

    public function updatedSelectedItem($value)
    {
        $adjustment = Adjustment::find($this->adjustmentId);
        $this->price = $this->getItemPrice($adjustment, $value);
        $this->transactionItemPrice = $this->getItemPrice($adjustment, $value);
        $this->sizes = $this->getAdjustmentTransactionItemSizes($adjustment, $value);
        $this->selectedSizes = $this->setDefaultSelectedSizes();
        $this->setItemQuantity();
        $this->resetValidation();
    }

    public function setDefaultSelectedSizes()
    {
        $selectedSizes = [];
        foreach($this->sizes as $size) {
            $selectedSizes[$size['id']] = [
                'id' => $size['id'],
                'name' => $size['name'],
                'unit_of_measurement' => $size['unit_of_measurement'],
                'quantity' => $size['quantity'],
                'total' => 0,
                'total_quantity' => 0,
            ];
        }
        return $selectedSizes;
    }

    public function setSelectedSize($size, $total)
    {
        $selectedSize = [
            'id' => $size['id'],
            'name' => $size['name'],
            'unit_of_measurement' => $size['unit_of_measurement'],
            'quantity' => $size['quantity'],
            'total' => $total,
            'total_quantity' => $total,
        ];

        $this->selectedSizes[$size['id']] = $selectedSize;
    }

    public function calculateSelectedSizesQuantity()
    {
        $totalQuantity = 0;

        foreach($this->selectedSizes as $selectedSize) {
            $totalQuantity += $selectedSize['total_quantity'];
        }

        return $totalQuantity;
    }

    public function decreaseSelectedSize($sizeId)
    {
        $selectedSize = $this->selectedSizes[$sizeId];
        $selectedTotal = --$selectedSize['total_quantity'];
        $total = $selectedTotal > 0 ? $selectedTotal : 0;
        $this->setSelectedSize($selectedSize, $total);
        $this->quantity = $this->calculateSelectedSizesQuantity();
    }

    public function manualSelectedSize($selectedTotal, $sizeId)
    {
        $selectedTotal = $selectedTotal == '-0' ? 0 : $selectedTotal; 
        $selectedTotal = (float) $selectedTotal;
        $size = $this->sizes[$sizeId];
        $remainingQuantity = $size['total_quantity'];
        $selectedSize = $this->selectedSizes[$sizeId];

        $total = 0;
        if($selectedTotal >= 0 && $selectedTotal < $remainingQuantity) {
            $total = $selectedTotal;
        } elseif($selectedTotal > 0 && $selectedTotal >= $remainingQuantity) {
            $total = $remainingQuantity;
        } elseif($selectedTotal == '-0') {
            $total = 0;
        }

        $this->setSelectedSize($selectedSize, $total);
        $this->quantity = $this->calculateSelectedSizesQuantity();
    }

    public function increaseSelectedSize($sizeId)
    {
        $size = $this->sizes[$sizeId];
        $remainingQuantity = $size['total_quantity'];
        $selectedSize = $this->selectedSizes[$sizeId];
        $selectedTotal = ++$selectedSize['total'];
        $total = $selectedTotal > $remainingQuantity ? $remainingQuantity : $selectedTotal;
        $this->setSelectedSize($selectedSize, $total);
        $this->quantity = $this->calculateSelectedSizesQuantity();
    }

    public function compileAdjustmentRequestItemAttributes()
    {
        return [
            'adjustment_state' => $this->selectedAdjustmentState,
            'description'      => $this->description,
            'is_returned'      => $this->isReturned,
            'item_id'          => $this->selectedItem,
            'price'            => $this->price,
            'quantity'         => $this->quantity,
        ];
    }

    public function save()
    {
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
