<?php

namespace App\Http\Controllers;

use App\Enums\CartState;
use App\Models\Cart;
use App\Models\Customer;
use Illuminate\Http\Request;

class SmallPosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $customers = Customer::all();

        $cart = $this->basket($request);

        if(session('customerId')) {
            $cart->customer_id = session('customerId');
            $cart->save();
        }

        $draftCarts = Cart::when(!auth()->user()->isCashier(), function($query)  {
                        $query->where('user_id', auth()->user()->id);
                    })->where('state', CartState::DRAFT)
                    ->where('customer_id', '<>', null)
                    ->where('id', '<>', $cart['id'])
                    ->get();

        return view('small_pos.index', compact('customers', 'cart', 'draftCarts'));
    }

    private function basket($request)
    {
        if ($request->cart_id) {
            $cart = Cart::with(['cartItems.item'])
                ->when(!auth()->user()->isCashier(), function($query) {
                    $query->where('user_id', auth()->user()->id);
                })->where('id', $request->cart_id)
                ->where('state', CartState::DRAFT)
                ->first();
        } else {
            $cart = Cart::with(['cartItems.item'])
                ->when(!auth()->user()->isCashier(), function($query) {
                    $query->where('user_id', auth()->user()->id);
                })->where('customer_id', null)
                ->where('state', CartState::DRAFT)
                ->first();
        }

        if (!$cart) {
            $cart = new Cart;
            $cart->user()->associate($request->user())->save();
        }

        return $cart;
    }

    public function kitchen_monitor (Request $request)
    {
        $basketItems = $request->basketItems;

        return view('small_pos.kitchen_monitor', compact('basketItems'));
    }

    public function checkout()
    {
        return view('small_pos.checkout');
    }

    public function receipt()
    {
        return view('small_pos.receipt');
    }

    public function cart()
    {
        return view('small_pos.cart');
    }
}
