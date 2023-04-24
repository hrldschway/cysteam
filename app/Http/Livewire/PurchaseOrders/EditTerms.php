<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Models\PurchaseOrder;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class EditTerms extends ModalComponent
{
    use LivewireAlert;

    public $purchaseOrder;

    protected function rules()
    {
        return [
            'purchaseOrder.terms' => ['required']
        ];
    }

    protected function getPurchaseOrder(): PurchaseOrder
    {
        return PurchaseOrder::find($this->purchaseOrderId);
    }

    public function save()
    {
        $this->purchaseOrder->save();
        redirect()->route('purchaseOrders.show', $this->purchaseOrder->id);
        $this->closeModal();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 1500,
            'toast' => false,
            'text' => 'Terms has been updated.',
        ]);
    }

    public function mount(int $purchaseOrderId)
    {
        $this->purchaseOrder = PurchaseOrder::find($purchaseOrderId);
    }

    public function render()
    {
        return view('livewire.purchase-orders.edit-terms');
    }
}
