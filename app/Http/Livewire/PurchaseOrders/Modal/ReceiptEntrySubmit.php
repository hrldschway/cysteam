<?php

namespace App\Http\Livewire\PurchaseOrders\Modal;

use App\Models\PurchaseOrder;
use LivewireUI\Modal\ModalComponent;

class ReceiptEntrySubmit extends ModalComponent
{
    public $purchaseOrder;

    public $totalAmount;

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

    public function update()
    {
        $validated = $this->validate();

        $this->purchaseOrder->total_amount = $validated['totalAmount'];
        $this->purchaseOrder->save();
    }

    public function mount(PurchaseOrder $purchaseOrder)
    {
        $this->purchaseOrder = $purchaseOrder;
        $this->totalAmount = $purchaseOrder->total_amount;
    }

    public function render()
    {
        return view('livewire.purchase-orders.modal.receipt-entry-submit');
    }
}
