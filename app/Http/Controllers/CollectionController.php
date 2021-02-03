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
        $collections = Collection::whereDate('created_at', Carbon::today())->orderByDesc('created_at')->paginate(5, ['*'], 'collections_page');

        $customers = Customer::whereHas('carts', function(Builder $query){
            return $query->whereIn('payment_type', [CartPaymentType::CREDIT()])
                ->where('is_paid', 0);
        })->searchCustomers($request->get('searchCustomer'))->paginate(15, ['*'], 'customers_page');

        $totalBalance = 0;
        foreach($customers as $customer) {
            $balance = $customer->total_receivable - $customer->total_collection;
            $totalBalance += $balance;
        }
        
        $customers->appends(['searchCustomer' => $request->searchCustomer]);

        return view('collection.index', compact('customers', 'totalBalance', 'collections'));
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

    public function receipt(Customer $customer, Collection $collection)
    {
        return view('collection.receipt', compact('customer', 'collection'));
    }

    public function details()
    {
        return view('collection.collectionDetails');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function create(Customer $customer)
    {
        return view('collection.create', compact('customer'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CollectionRequest $request, Customer $customer)
    {
        $carts = $customer->carts->whereIn('payment_type', [CartPaymentType::CREDIT()])->where('is_paid', 0);
        
        $amount = floatval($request->amount);

        $balance = $customer->balance - $amount;
        if ($balance <= 0) {
            $cart = $carts->first();
            $collection = new Collection($request->validated());
            $collection->customer_id = $customer->id;
            $collection->user_id = Auth::user()->id;
            $collection->cart_id = $cart->id;
            $collection->is_full = 1;
            $collection->amount  = $customer->balance;

            $collection->save();

            $cart->is_paid = 1;
            $cart->save();
        
            return redirect()->route('collections.receipt', [$customer->id, $collection->id])->withStatus("Yey! " . $collection->customer->company . " is paid!");
        }

        foreach ($carts as $cart) {
            if ($amount === 0) {
                continue;
            }

            if ($amount >= $cart->total_sales) {
                $cart->is_paid = 1;
                $cart->save();

                $collection = new Collection($request->validated());
                $collection->customer_id = $customer->id;
                $collection->user_id = Auth::user()->id;
                $collection->cart_id = $cart->id;
                
                $amount = $amount - $cart->total_sales;
                $collection->amount  = $cart->total_sales;
                $collection->save();
            }else{
                $collection = new Collection($request->validated());
                $collection->customer_id = $customer->id;
                $collection->user_id = Auth::user()->id;
                $collection->amount  = $amount;
                $collection->save();

                $amount = 0;
            }
        }

        return redirect()->route('collections.receipt', [$customer->id, $collection->id]);
    }
}
