<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Customer;
use App\Models\Payment;
use App\Http\Requests\CollectionRequest;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\CartPaymentType;
use App\Http\Requests\PaymentRequest;
use App\Models\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;


class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Customer $customer)
    {
        return view('payment.create', compact('customer'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PaymentRequest $request, Customer $customer)
    {
        // $collection = new Collection();
        // $collection->create([
        //     'customer_id' => $payment->customer_id,
        //     'collect_id' => $payment->id,
        //     'collect_type' => get_class($payment)
        // ]);

        // return redirect()->route('payments.index')->withStatus("Payment was added!");

        $carts = $customer->carts->whereIn('payment_type', [CartPaymentType::CREDIT()])->where('is_paid', 0);
        
        $amount = floatval($request->amount);

        $balance = $customer->balance - $amount;
        
        if ($balance <= 0) {
            $payment = new Payment($request->validated());
            $payment->customer_id = $customer->id;
            $payment->user_id = Auth::user()->id;
            $payment->is_full = 1;
            $payment->amount = $customer->balance;
            
            $payment->save();

            $cart = $carts->first();
            $collection = new Collection();
            $collection->create([
                'customer_id' => $payment->customer_id,
                'collect_id' => $payment->id,
                'collect_type' => get_class($payment)
            ]);

            $collection->save();

            $cart->is_paid = 1;
            $cart->save();
        
            return redirect()->route('payments.receipt', [$customer->id, $payment->id])->withStatus("Yey! " . $payment->customer->company . " is paid!");
        }

        foreach ($carts as $cart) {
            if ($amount === 0) {
                continue;
            }

            if ($amount >= $cart->total_sales) {
                $cart->is_paid = 1;
                $cart->save();

                $payment = new Payment($request->validated());
                $payment->customer_id = $customer->id;
                $payment->user_id = Auth::user()->id;
                
                $amount = $amount - $cart->total_sales;
                $payment->amount  = $cart->total_sales;
                $payment->save();
            } else {
                $payment = new Payment($request->validated());
                $payment->customer_id = $customer->id;
                $payment->user_id = Auth::user()->id;
                $payment->amount = $amount;
                $payment->save();

                $amount = 0;
            }
        }

        return redirect()->route('payments.receipt', [$customer->id, $payment->id]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function show(Payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function edit(Payment $payment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Payment $payment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Payment $payment)
    {
        //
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
