<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Traits\CheckoutTrait;

class CartController extends Controller
{
    use CheckoutTrait;

    public function store(Request $request)
    {
        $cart = $request->data;

        $this->processCart($cart);
		
        return response()->json([
            "status" =>"success"
        ]);
    }

    public function test()
    {
        return "test";
    }
}
