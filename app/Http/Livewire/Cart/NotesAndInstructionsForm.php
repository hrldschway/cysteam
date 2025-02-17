<?php

namespace App\Http\Livewire\Cart;

use App\Models\Cart;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class NotesAndInstructionsForm extends ModalComponent
{
    use LivewireAlert;

    public $cart;

    protected function rules()
    {
        return [
            'cart.notes_and_instructions' => ['bail', 'nullable']
        ];
    }

    public function mount($cartId)
    {
        $this->cart = Cart::find($cartId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->cart->notes_and_instructions ? 
            'The notes and instructions was successfully updated.' :
            'The notes and instructions was successfully added.';

        $this->cart->save();

        $this->closeModal();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

        return redirect()->route('reports.receiptDetail', $this->cart->id);
    }

    public function render()
    {
        return view('livewire.cart.notes-and-instructions-form');
    }
}
