<?php

namespace App\Traits;

use App\Enums\PosState;
use App\Models\Cart;

trait CompletePosCart {
    use Receiptable;
    
    public function completeCart(Cart $cart)
    {
        $this->generateReceipt($cart, true);
        $cart->pos_state = PosState::COMPLETED;
        $cart->save();
    }
}