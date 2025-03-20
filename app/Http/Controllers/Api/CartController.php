<?php

namespace App\Http\Controllers\Api;

use App\Enums\CartState;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Services\NewPos\CartWithItemService;
use App\Traits\Cart\CartVoidable;
use App\Traits\CheckoutTrait;
use App\Traits\Customer\Pointable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    use CartVoidable, CheckoutTrait, Pointable;

    public function store(Request $request)
    {
        $cart = is_array($request->data) ? $request->data : json_decode($request->data, true);
        try {
            DB::beginTransaction();
            $result = $this->processCart($cart);
            if ($result && $customer = Customer::find($cart['customer']['id'])) {
                $this->calculateRewardPoints($customer);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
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
                $this->setCartToVoid($cart);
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

    public function createCartWithItem(Request $request, CartWithItemService $cartWithItemService)
    {
        $data = $cartWithItemService->processAndStore($request->all());

        return response()->json([
            'message' => 'Cart and cart items created successfully',
            'data' => $data
        ], 201);
    }
}
