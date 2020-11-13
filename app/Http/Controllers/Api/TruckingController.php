<?php

namespace App\Http\Controllers\Api;

use App\Enums\CartPaymentType;
use App\Models\Cart;
use App\Http\Resources\TruckingResourceCollection;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TruckingController extends Controller
{
    /**
     * Display a listing of the truckings.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response()->json(new TruckingResourceCollection(Cart::with('user', 'customer', 'cartItems')->where('payment_type', CartPaymentType::TRUCKING())->orderByDesc('created_at')->get()));
    }
}
