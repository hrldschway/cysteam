<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class SmallPosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('small_pos.index');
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
