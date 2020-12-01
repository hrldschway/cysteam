<?php

namespace App\Http\Controllers;

use App\Enums\CartPaymentType;
use App\Models\Cart;
use Illuminate\Http\Request;

class TruckingController extends Controller
{
    /**
     * Display a listing of the truckings.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Cart::class);

        $truckings = Cart::wherePaymentType(CartPaymentType::getValue('TRUCKING'))->paginate(15);

        $truckings->appends(['searchTrucking' => $request->searchTrucking]);

        return view('truckings.index', compact('truckings'));
    }

    /**
     * Display the specified trucking.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cart  $cart
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Cart $cart)
    {
        $this->authorize('viewTrucking', $cart);

        $cartItems = $cart->cartItems($request->searchCartItem)->paginate(15);

        $cartItems->appends(['searchCartItem' => $request->searchCartItem]);

        return view('truckings.show', compact('cart', 'cartItems'));
    }

}
