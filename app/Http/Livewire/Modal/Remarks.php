<?php

namespace App\Http\Livewire\Modal;

use App\Models\CollectionTransaction;
use App\Models\PayableTransaction;
use LivewireUI\Modal\ModalComponent;

class Remarks extends ModalComponent
{
    public $payableTransactionId;

    public $collectionTransactionId;

    public $remarks;

    protected $rules = [
        'remarks' => 'required'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function addRemarks()
    {
        $this->validate();

        $model = $this->getModel();
        
        $model->update([
            'remarks' => $this->validate()['remarks']
        ]);

        $this->closeModal();
        $this->emit('updateRemarks');
    }

    public function closeRemarksModal()
    {
        $this->closeModal();
    }

    public function getModel()
    {
        $model = collect();

        if ($this->payableTransactionId) {
            $model = PayableTransaction::find($this->payableTransactionId);
        }

        if ($this->collectionTransactionId) {
            $model = CollectionTransaction::find($this->collectionTransactionId);
        }

        return $model;
    }

    public function mount($payableTransactionId = null)
    {
        $this->payableTransactionId = $payableTransactionId;

        $model = $this->getModel();
        $this->remarks = $model->remarks;
    }

    public function render()
    {
        return view('livewire.modal.remarks');
    }
}
