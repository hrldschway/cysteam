<?php

namespace App\Traits;

use App\Enums\CartModule;
use App\Enums\PosState;
use App\Models\Cart;

trait ValidatePosCart {
    use CheckoutTrait;
    use ItemAdjustmentTrait;

    private function checkCart(Cart $cart) {
        if($cart->module == CartModule::POS_APP && $cart->pos_state == PosState::VALIDATION) {
            return true;
        }

        if(app()->runningInConsole()) {
            $this->error('The cart is not a pos cart or not for validation.');
            return false;
        } else {
            return [
                'type' => 'error',
                'message' => 'The cart is not a pos cart or not for validation.',
            ];
        }
    }

    public function validateCart(Cart $cart) {
        $isValidCart = $this->checkCart($cart);

        if($isValidCart) {
            foreach($cart->cartItems as $cartItem) {
                $this->checkInventory($cartItem);
                $this->recalculateSales($cart);
                $cart->pos_state = PosState::READY;
                $cart->save();
            }
        }
    }
}