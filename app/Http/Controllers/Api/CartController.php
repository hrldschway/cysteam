<?php

namespace App\Http\Controllers\Api;

use App\Enums\CartState;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Traits\CheckoutTrait;

class CartController extends Controller
{
    use CheckoutTrait;

    public function store(Request $request)
    {
        $cart = is_array($request->data) ? $request->data : json_decode($request->data, true);
        $result = $this->processCart($cart);
		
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

        if($cart) {
            if($cart->state != CartState::VOID) {
                $cart->state = CartState::VOID;
                $cart->save();
    
                foreach($cart->receipts as $receipt) {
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
