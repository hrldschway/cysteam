<?php

namespace App\Http\Livewire\Cart;

use App\Models\Cart;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class PoNumberForm extends ModalComponent
{
    use LivewireAlert;

    public $cart;

    protected function rules()
    {
        return [
            'cart.po_number' => ['bail', 'required']
        ];
    }

    public function mount($cartId)
    {
        $this->cart = Cart::find($cartId);
    }

    public function attach()
    {
        $this->validate();

        $statusMessage = $this->cart->po_number ?
        'The customer P.O number was successfully updated.' :
        'The customer P.O number was successfully attached.';

        $this->cart->save();

        $this->closeModal();
        $this->emitTo('collection.transaction', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.cart.po-number-form');
    }
}
