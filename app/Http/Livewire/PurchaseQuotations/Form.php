<?php

namespace App\Http\Livewire\PurchaseQuotations;

use App\Models\PurchaseQuotation;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $supplierId;

    protected function rules()
    {
        return [
            'supplierId' => ['bail', 'required', 'exists:suppliers,id'],
        ];
    }

    public function create()
    {
        $this->validate();
        
        $purchaseQuotation = new PurchaseQuotation();
        $purchaseQuotation->supplier_id = $this->supplierId;
        $purchaseQuotation->save();

        $this->closeModal();
        $this->emitTo('purchase-quotations.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The purchase quotation was successfully created.',
        ]);
    }

    public function render()
    {
        return view('livewire.purchase-quotations.form');
    }
}
