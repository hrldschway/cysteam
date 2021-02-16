<?php

namespace App\Http\Controllers;

use App\Enums\CartPaymentType;
use App\Http\Requests\CollectionRequest;
use App\Http\Requests\PaymentRequest;
use App\Models\Cart;
use App\Models\Collection;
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
        // Todo: mark collection paid if amount is enough to mark as paid one or more collection (debts and cart credit)
        $payment = new Payment($request->validated());
        $payment->date = Carbon::createFromFormat('m/d/Y', $request->date);
        $payment->customer_id = $customer->id;

        $collection = new Collection();
        $collection->customer_id = $payment->customer_id;
        $collection->collect_type = get_class($payment);
        

        if ($payment->amount > $customer->outstanding_balance) {
            $change = $payment->amount -  $customer->outstanding_balance;
            $payment->change = $change;
            $payment->is_full = 1;
            $collection->is_paid = 1;
        }

        if ($payment->amount == $customer->outstanding_balance) {
            $payment->is_full = 1;
            $collection->is_paid = 1;
        }

        $payment->user_id = auth()->user()->id;
        $payment->save();
        
        $collection->collect_id = $payment->id;
        $collection->save();

        foreach ($customer->collections as $due) {
            if ($payment->amount > $customer->outstanding_balance || $payment->amount == $customer->outstanding_balance) {
                $due->is_paid = 1;
                $due->save();
            }
        }

        return redirect()->route('collections.transaction', $customer->id)->withStatus("Payment was added!");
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
