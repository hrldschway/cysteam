<?php

namespace App\Http\Livewire\Merchandisers\PurchaseOrders;

use App\Models\Merchandiser;
use App\Models\MerchandiserPurchaseOrder;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $merchandiser;
    public $merchandiserPurchaseOrder;
    public $customerName;

    protected function rules()
    {
        return [
            'merchandiserPurchaseOrder.customer_id' => ['bail', 'required', 'exists:customers,id'],
            'merchandiserPurchaseOrder.reference' => ['bail', 'nullable'],
            'merchandiserPurchaseOrder.approved_by' => ['bail', 'nullable'],
            'merchandiserPurchaseOrder.remarks' => ['bail', 'nullable']
        ];
    }

    public function mount($merchandiserId, $merchandiserPurchaseOrderId = null)
    {
        $this->merchandiser = Merchandiser::find($merchandiserId);
        $this->merchandiserPurchaseOrder = MerchandiserPurchaseOrder::findOrNew($merchandiserPurchaseOrderId);

        if ($this->merchandiserPurchaseOrder->id) {
            $this->customerName = $this->merchandiserPurchaseOrder->customer->name;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->merchandiserPurchaseOrder->id ?
        'The merchandiser puchase order was successfully updated.' :
        'The merchandiser puchase order was successfully created.';

        $this->merchandiserPurchaseOrder->merchandiser_id = $this->merchandiser->id;
        $this->merchandiserPurchaseOrder->customer_id = $this->merchandiserPurchaseOrder->customer_id;
        $this->merchandiserPurchaseOrder->reference = $this->merchandiserPurchaseOrder->reference;
        $this->merchandiserPurchaseOrder->approved_by = $this->merchandiserPurchaseOrder->approved_by;
        $this->merchandiserPurchaseOrder->remarks = $this->merchandiserPurchaseOrder->remarks;
        $this->merchandiserPurchaseOrder->save();
        
        $this->closeModal();
        $this->emitTo('merchandisers.purchase-orders.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.merchandisers.purchase-orders.form');
    }
}
