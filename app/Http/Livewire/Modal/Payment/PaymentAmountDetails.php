<?php

namespace App\Http\Livewire\Modal\Payment;

use App\Models\Payment;
use LivewireUI\Modal\ModalComponent;

class PaymentAmountDetails extends ModalComponent
{
    public $paymentId;

    public function close()
    {
        $this->closeModal();
    }

    public function mount($paymentId)
    {
        $this->paymentId = $paymentId;
    }

    public function render()
    {
        $payment = Payment::find($this->paymentId);

        return view('livewire.modal.payment.payment-amount-details', compact('payment'));
    }
}
