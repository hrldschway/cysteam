<?php

namespace App\Http\Livewire\Modal;

use App\Models\PayableTransaction;
use LivewireUI\Modal\ModalComponent;

class DueDate extends ModalComponent
{
    public $payableTransactionId;

    public $dueDate;

    protected $rules = [
        'dueDate' => 'required|date'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function setDueDate()
    {
        $this->validate();

        $model = $this->getModel();

        $model->update([
            'due_date_at' => $this->validate()['dueDate']
        ]);
        
        
        $this->closeModal();
        $this->emit('updateDueDate');
    }

    public function closeDueDateModal()
    {
        $this->closeModal();
    }

    public function getModel()
    {
        $model = collect();

        if ($this->payableTransactionId) {
            $model = PayableTransaction::find($this->payableTransactionId);
        }

        return $model;
    }

    public function mount($payableTransactionId = null)
    {
        $this->payableTransactionId = $payableTransactionId;

        $model = $this->getModel();
        $this->dueDate = $model->due_date_at;
    }

    public function render()
    {
        return view('livewire.modal.due-date');
    }
}
