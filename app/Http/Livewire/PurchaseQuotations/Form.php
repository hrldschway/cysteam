<?php

namespace App\Http\Livewire\PurchaseQuotations;

use App\Models\PurchaseQuotation;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $purchaseQuotation;
    public $supplierName;

    protected function rules()
    {
        return [
            'purchaseQuotation.supplier_id' => ['bail', 'required', 'exists:suppliers,id'],
            'purchaseQuotation.control_number' => ['bail', 'nullable'],
        ];
    }

    public function mount($purchaseQuotationId = null)
    {
        $this->purchaseQuotation = PurchaseQuotation::findOrNew($purchaseQuotationId);

        if ($this->purchaseQuotation->id) {
            $this->supplierName = $this->purchaseQuotation->supplier->name;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->purchaseQuotation->id ?
        'The purchase quotation was successfully updated' :
        'The purchase quotation was successfully created';
        
        $this->purchaseQuotation->supplier_id = $this->purchaseQuotation->supplier_id;
        $this->purchaseQuotation->control_number = $this->purchaseQuotation->control_number;
        $this->purchaseQuotation->save();

        $this->closeModal();
        $this->emitTo('purchase-quotations.index', 'refresh');
        $this->emitTo('purchase-quotations.purchase-quotation-items.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.purchase-quotations.form');
    }
}
