<?php

namespace App\Http\Livewire\SubscriptionPayments;

use LivewireUI\Modal\ModalComponent;

class PaymentMethod extends ModalComponent
{
    public $paymentMethod;

    public function mount($paymentMethod)
    {
        $this->paymentMethod = $paymentMethod;
    }

    public function render()
    {
        return view('livewire.subscription-payments.payment-method');
    }
}
