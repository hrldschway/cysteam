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
        $cart = is_array($request->data) ? $request->data : json_decode($request->data, true);
        $result = $this->processCart($cart);
		
        return response()->json([
            "status" => "success",
			"items" => $result['items'],
			"cartId" => $result['cartId']
        ]);
    }

    public function test()
    {
        return "test";
    }
}
