<?php

namespace App\Http\Livewire\Modal\Payment;

use App\Models\Cart;
use App\Models\Payment;
use LivewireUI\Modal\ModalComponent;

class PaymentAmountDetails extends ModalComponent
{
    public $paymentId;
    public $cartId;

    public function getSource()
    {
        if ($this->paymentId) {
            return Payment::find($this->paymentId);
        } elseif ($this->cartId) {
            return Cart::find($this->cartId);
        }
    }

    public function close()
    {
        $this->closeModal();
    }

    public function mount($paymentId = null, $cartId = null)
    {
        $this->paymentId = $paymentId;
        $this->cartId = $cartId;
    }

    public function render()
    {
        $source = $this->getSource();
        $paymentAmountDetails = $source->paymentAmountDetails;

        return view('livewire.modal.payment.payment-amount-details', compact('paymentAmountDetails'));
    }
}
