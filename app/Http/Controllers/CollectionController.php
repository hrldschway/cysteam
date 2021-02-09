<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Collection;
use App\Models\Customer;
use App\Http\Requests\CollectionRequest;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\CartPaymentType;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class CollectionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $customers = Customer::whereHas('collections')->get();
        
        return view('collection.index', compact('customers'));
    }

    /**
     * Get the transactions of customer.
     *
     * @param Customer $customer
     * @return \Illuminate\Http\Response
     */
    public function transaction(Customer $customer)
    {
        return view('collection.transaction', compact('customer'));
    }
}
