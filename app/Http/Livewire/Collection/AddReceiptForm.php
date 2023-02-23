<?php

namespace App\Http\Livewire\Collection;

use App\Enums\PaymentReceiptType;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class AddReceiptForm extends ModalComponent
{
    use LivewireAlert;

    public $payment;

    public $collectionTransaction;

    public $receipt_type, $receipt_number;

    protected function rules()
    {
        return [
            'receipt_type' => ['bail', 'required'],
            'receipt_number' => ['bail', 'required']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function closeReceiptModal()
    {
        $this->closeModal();
    }

    public function saveReceipt()
    {
        $this->validate();
        
        $statusMessage = 'Receipt type and number has been added.';

        $this->payment->receipt_type = $this->receipt_type;
        $this->payment->receipt_number = $this->receipt_number;
        $this->payment->save();   

        if ($this->collectionTransaction->transaction_code) {
            $paymentIds = CollectionTransaction::select('source_id')
                ->where('transaction_code', $this->collectionTransaction->transaction_code)
                    ->pluck('source_id');
            $payments = Payment::whereIn('id', $paymentIds)->get();
    
            foreach ($payments as $payment) {
                $payment->receipt_type = $this->receipt_type;
                $payment->receipt_number = $this->receipt_number;
                $payment->save();
            }
        }

        $this->closeReceiptModal();
        $this->emit('addReceipt');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function mount($collectionTransactionId)
    {
        $this->collectionTransaction = CollectionTransaction::find($collectionTransactionId);
        $this->payment = Payment::find($this->collectionTransaction->source_id);
    }

    public function render()
    {
        $paymentReceiptTypes = PaymentReceiptType::getValues();
        
        return view('livewire.collection.add-receipt-form', compact('paymentReceiptTypes'));
    }
}
