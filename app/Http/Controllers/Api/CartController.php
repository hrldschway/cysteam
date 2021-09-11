<?php

namespace App\Http\Controllers\Api;

use App\Models\Cart;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function store(Request $request)
    {
		Log::info($request->all());
		return response()->json([
			"status" =>"success"
		]); //Cart::create($request->all());
    }

	public function test()
    {
		return "test";
    }
}
