<?php

namespace App\Http\Controllers\Api;

use App\Enums\CartState;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Customer;
use App\Traits\CheckoutTrait;
use App\Traits\Customer\Pointable;
use Illuminate\Http\Request;

class CartController extends Controller
{
    use CheckoutTrait, Pointable;

    public function store(Request $request)
    {
        $cart = is_array($request->data) ? $request->data : json_decode($request->data, true);
        $result = $this->processCart($cart);

        if ($result) {
            $customer = Customer::find($cart['customer']['id']);
            $this->calculateRewardPoints($customer);
        }

        return response()->json([
            "status" => "success",
            "items" => $result['items'],
            "cartId" => $result['cartId']
        ]);
    }

    public function void(Request $request)
    {
        $cartObject = is_array($request->data) ? $request->data : json_decode($request->data, true);

        $cart = Cart::where('document_id', $cartObject['documentId'])->first();

        if ($cart) {
            if ($cart->state != CartState::VOID) {
                $cart->state = CartState::VOID;
                $cart->save();

                foreach ($cart->receipts as $receipt) {
                    $receipt->state = CartState::VOID;
                    $receipt->save();
                }

                return response()->json([
                    'status' => 'success',
                    'message' => 'The cart is now voided.'
                ]);
            } else {
                return response()->json([
                    'status' => 'success',
                    'message' => 'The cart is already voided.'
                ]);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Check if the cart is valid.'
            ]);
        }
    }

    public function test()
    {
        return "test test";
    }
}
