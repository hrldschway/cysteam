<?php

namespace App\Observers;

use App\Models\Cart;

class CartObserver
{
    /**
     * Handle the cart "saving" event.
     *
     * @param  \App\Models\Cart  $cart
     * @return void
     */
    public function saving(Cart $cart)
    {
        if($cart->customer_id->isEmpty()) {
            $cart->customer_id = 1;
        }
    }
}
