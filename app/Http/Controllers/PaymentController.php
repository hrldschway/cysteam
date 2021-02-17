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
    public function create(Collection $collection)
    {
        return view('payment.create', compact('collection'));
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

        // dump($collection->collect->amount_due - $collection->payments->sum('amount'));
        // dd($payment->amount);

        $debt = new Collection();
        $debt->customer_id = $payment->customer_id;
        $debt->collect_type = get_class($payment);
        
        if ($collection->collect_type == "App\Models\Cart") {
            
            $balance = $collection->collect->total_sales - $collection->payments->sum('amount');

            if ($payment->amount > $balance) {
                $change = $payment->amount -  $balance;
                $payment->change = $change;
                $payment->is_full = 1;
                $debt->is_paid = 1;

                $collection->is_paid = 1;
                $collection->save();
                dump('a');
            }

            if ($payment->amount == $balance) {
                $payment->is_full = 1;
                $debt->is_paid = 1;

                $collection->is_paid = 1;
                $collection->save();
                dump('b');
            }

        } elseif ($collection->collect_type == "App\Models\Debt") {
            
            $balance = $collection->collect->amount_due - $collection->payments->sum('amount');

            if ($payment->amount > $balance) {
                $change = $payment->amount - $balance;
                $payment->change = $change;
                $payment->is_full = 1;
                $debt->is_paid = 1;

                $collection->is_paid = 1;
                $collection->save();
                dump('c');
            }

            if ($payment->amount == $balance) {
                $payment->is_full = 1;
                $debt->is_paid = 1;

                $collection->is_paid = 1;
                $collection->save();
                dump('d');
            }

        }

        $payment->user_id = auth()->user()->id;
        $payment->save();
        
        $debt->collect_id = $payment->id;
        $debt->save();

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
