<?php

namespace App\Http\Livewire\Cart;

use App\Enums\ReceiptType;
use App\Models\Cart;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class ReceiptNumberForm extends ModalComponent
{
    use LivewireAlert;

    public $cartId;
    public $receiptNumber;
    public $receiptNumberLabel = 'DR Number';

    protected function rules()
    {
        return [
            'receiptNumber' => ['bail', 'required']
        ];
    }

    public function mount($cartId)
    {
        $this->cartId = $cartId;

        $cart = Cart::find($cartId);
        $this->getTheReceiptNumberType($cart);
        $this->receiptNumber = $this->receiptNumberLabel == 'DR Number' ? $cart->dr_number : $cart->si_number;
    }

    public function getTheReceiptNumberType($cart)
    {
        if (!is_null($cart->dr_number)) {
            $this->receiptNumberLabel = 'DR Number';
        } elseif (!is_null($cart->si_number)) {
            $this->receiptNumberLabel = 'SI Number';
        } else {
            $this->receiptNumberLabel = 'Receipt Number';
        }
        // dd($this->receiptNumberLabel, 'receipt number label');
    }

    public function save()
    {
        $cart = Cart::findOrFail($this->cartId);
        $booking = $cart->booking;
        if ($cart->receiptNumberLog->type == ReceiptType::DELIVERY_RECEIPT) {
            $cart->dr_number = $this->receiptNumber;
            $cart->si_number = null;
            $booking->dr_number = $this->receiptNumber;
            $booking->si_number = null;
        } elseif ($cart->receiptNumberLog->type == ReceiptType::SALES_INVOICE) {
            $cart->si_number = $this->receiptNumber;
            $cart->dr_number = null;
            $booking->si_number = $this->receiptNumber;
            $booking->dr_number = null;
        } else {
            $cart->dr_number = null;
            $cart->si_number = null;
            $booking->dr_number = null;
            $booking->si_number = null;
        }

        $statusMessage = $cart->id ?
            'The DR number was successfully updated.' :
            'The DR number was successfully attached.';

        $receiptNumberLog = $cart->receiptNumberLog;
        $receiptNumberLog->receipt_number = $this->receiptNumber;
        $receiptNumberLog->save();
        $booking->save();
        $cart->save();

        $this->closeModal();
        $this->emitTo('cart.receipt-detail', 'refresh');
        $this->emitTo('receipt-number-logs.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        $cart = Cart::find($this->cartId);

        return view('livewire.cart.receipt-number-form', 
            compact('cart'));
    }
}
