<?php

namespace App\Http\Livewire\Collection;

use App\Models\CollectionTransaction;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class DueDateForm extends ModalComponent
{
    use LivewireAlert;

    public $collectionTransactionId;

    public $due_date_at;

    protected $rules = [
        'due_date_at' => ['bail', 'required', 'date']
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
            'due_date_at' => $this->validate()['due_date_at']
        ]);

        $this->closeModal();
        $this->emit('updateDueDate');
    }

    public function closeRemarksModal()
    {
        $this->closeModal();
    }

    public function getModel()
    {
        $model = collect();

        $model = CollectionTransaction::find($this->collectionTransactionId);

        return $model;
    }

    public function updatedDueDateAt()
    {
        $this->dispatchBrowserEvent('render-datepicker');
    }

    public function mount($collectionTransactionId = null)
    {
        $this->collectionTransactionId = $collectionTransactionId;

        $model = $this->getModel();
        $this->due_date_at = $model->due_date_at ? 
            Carbon::parse($model->due_date_at)->format('m/d/Y') : null;
    }

    public function render()
    {
        return view('livewire.collection.due-date-form');
    }
}
