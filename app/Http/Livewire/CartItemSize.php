<?php

namespace App\Http\Livewire;

use Livewire\Component;

class CartItemSize extends Component
{
    public $cartItem;

    public function render()
    {
        return view('livewire.cart-item.cart-item-size');
    }
}
