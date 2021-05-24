<?php

namespace App\Http\Controllers;

use App\Enums\CartPaymentType;
use App\Enums\PaymentType;
use App\Http\Requests\CollectionRequest;
use App\Http\Requests\PaymentRequest;
use App\Models\Cart;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class PaymentController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Collection $collection, CollectionTransaction $collectionTransaction)
    {
        $paymentTypes = PaymentType::getValues();

        return view('payment.create', compact('collection', 'collectionTransaction', 'paymentTypes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PaymentRequest $request, Collection $collection)
    {
        $customer = $collection->customer;
        
        $payment = new Payment($request->validated());
        $payment->date = Carbon::createFromFormat('m/d/Y', $request->date);
        $payment->customer_id = $customer->id;
        $payment->collection_id = $collection->id;

        $debt = new Collection();
        $debt->customer_id = $payment->customer_id;
        $debt->collect_type = get_class($payment);
        
        // if ($collection->collect_type == "App\Models\Cart") {
        //     $cart = Cart::find($collection->collect_id);
        //     $balance = $collection->collect->total_sales - $collection->payments->sum('amount');

        //     if ($payment->amount > $balance) {
        //         $change = $payment->amount -  $balance;
        //         $payment->change = $change;
        //         $payment->is_full = 1;
        //         $debt->is_paid = 1;

        //         $collection->is_paid = 1;
        //         $collection->save();

        //         $cart->is_paid = 1;
        //         $cart->save();
        //     }

        //     if ($payment->amount == $balance) {
        //         $payment->is_full = 1;
        //         $debt->is_paid = 1;

        //         $collection->is_paid = 1;
        //         $collection->save();
                
        //         $cart->is_paid = 1;
        //         $cart->save();
        //     }

        // } elseif ($collection->collect_type == "App\Models\Debt") {
            
        //     $balance = $collection->collect->amount_due - $collection->payments->sum('amount');

        //     if ($payment->amount > $balance) {
        //         $change = $payment->amount - $balance;
        //         $payment->change = $change;
        //         $payment->is_full = 1;
        //         $debt->is_paid = 1;

        //         $collection->is_paid = 1;
        //         $collection->save();
        //     }

        //     if ($payment->amount == $balance) {
        //         $payment->is_full = 1;
        //         $debt->is_paid = 1;

        //         $collection->is_paid = 1;
        //         $collection->save();
        //     }

        // }

        $payment->user_id = auth()->user()->id;
        $payment->save();
        
        $debt->collect_id = $payment->id;
        $debt->save();

        return redirect()->route('payments.receipt', [$customer->id, $payment->id])->withStatus("Payment was added!");
    }

    public function receipt(Customer $customer, Payment $payment)
    {
        return view('payment.receipt', compact('customer', 'payment'));
    }

    public function transaction(Customer $customer)
    {
        return view('payment.transaction', compact('customer'));
    }
}
