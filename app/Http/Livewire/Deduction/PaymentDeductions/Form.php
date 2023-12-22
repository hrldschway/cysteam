<?php

namespace App\Http\Livewire\Deduction\PaymentDeductions;

use App\Models\CollectionTransaction;
use App\Models\Deduction;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $deduction;
    public $collectionTransaction;

    protected function rules()
    {
        return [
            'deduction.deduction_type_id' => ['bail', 'required', 'exists:deduction_types,id'],
            'deduction.amount' => ['bail', 'required', 'numeric', 'gt:0'],
            'deduction.description' => ['bail', 'nullable']
        ];
    }

    public function mount($collectionTransactionId, $deductionId = null)
    {
        $this->collectionTransaction = CollectionTransaction::find($collectionTransactionId);
        $this->deduction = Deduction::findOrNew($deductionId);
    }

    public function create()
    {
        $this->validate();

        $statusMessage = $this->deduction->id
            ? 'The deduction was successfully updated.'
            : 'The deduction was successfully created.';

        $this->deduction->customer_id = $this->collectionTransaction->collection->customer_id;
        $this->deduction->collection_transaction_id = $this->collectionTransaction->id;
        $this->deduction->save();

        $this->closeModal();
        $this->emitTo('deduction.payment-deductions.index', 'refresh');
        $this->emitTo('deduction.wallet.index', 'refresh');
        $this->emitTo('payment.form', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.deduction.payment-deductions.form');
    }
}
