<?php

namespace App\Http\Livewire\Modal\PurchaseOrder;

use App\Models\PurchaseOrder;
use LivewireUI\Modal\ModalComponent;

class ReceiptEntrySubmit extends ModalComponent
{
    public $purchaseOrder;

    public $totalAmount;
    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'totalAmount' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function submit(PurchaseOrder $purchaseOrder)
    {
        if (!$this->isButtonEnabled) {
            return;
        }

        $this->isButtonEnabled = false;
        
        return redirect()->route('receiptEntries.completePurchaseOrder', $purchaseOrder->id);
    }

    public function update()
    {
        $validated = $this->validate();

        $this->purchaseOrder->payable_amount = $validated['totalAmount'];
        $this->purchaseOrder->save();
        session()->flash('message', 'Payable amount was updated!');
    }

    public function mount(PurchaseOrder $purchaseOrder)
    {
        $this->purchaseOrder = $purchaseOrder;
        $this->totalAmount = $purchaseOrder->payable_amount ?? $purchaseOrder->total_amount;
    }

    public function render()
    {
        return view('livewire.modal.purchase-order.receipt-entry-submit');
    }
}
