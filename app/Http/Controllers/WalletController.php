<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        // $totalCustomers = Customer::whereHas('collections')->count();

        // $collections = Collection::all();

        return view('wallet.index');
    }

    // public function transactions(Customer $customer, Request $request)
    // {
    //     $collection = $customer->collection;

    //     return view('collection.transactions', compact('collection'));
    // }
}
