<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\CartResource;
use App\Enums\CartState;
use App\Models\Medicine;
use App\Models\Cart;
use App\Models\CartItem;

class CartController extends Controller
{
    public function addToCart(Request $request, Medicine $medicine)
    {
        $cart = Cart::where('user_id', $request->user()->id)->where('state', CartState::DRAFT)->first();
        if (!$cart) {
            $cart = new Cart;
            $cart->user()->associate($request->user())->save();
        }
        
        $cartItem = CartItem::where('cart_id', $cart->id)->where('medicine_id', $medicine->id)->first();
        if (!$cartItem) {
            $cartItem = new CartItem;
            $cartItem->cart()->associate($cart)->medicine()->associate($medicine);
        }

        $cartItem->quantity = $cartItem->quantity + 1;
        $cartItem->save();
        
        return $cartItem;
    }

    public function basket(Request $request)
    {
        $cart = Cart::with(['cartItems.medicine'])->where('user_id', $request->user()->id)->where('state', CartState::DRAFT)->first();

        return $cart;
    }
}
