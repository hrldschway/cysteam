<?php

namespace App\Traits;

use App\Enums\PosState;
use App\Enums\CartState;
use App\Models\Cart;

trait CompletePosCart
{
    use Receiptable;

    public function completeCart(Cart $cart)
    {
        $this->generateReceipt($cart, true);
        $cart->pos_state = PosState::COMPLETED;
        $cart->state = CartState::COMPLETED;
        $cart->reward_synced = false;
        $cart->save();
    }
}
