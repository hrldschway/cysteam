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
    public function store(PaymentRequest $request, Collection $collection, CollectionTransaction $collectionTransaction)
    {
        $customer = $collection->customer;
        
        $payment = new Payment($request->validated());

        if ($request->amount > $collectionTransaction->balance) {
            $payment->amount = $collectionTransaction->balance;
        }

        if ($request->amount >= $collectionTransaction->balance) {
            $payment->is_full = 1;
        }

        $payment->date = Carbon::createFromFormat('m/d/Y', $request->date);
        $payment->customer_id = $customer->id;
        $payment->user_id = auth()->user()->id;
        $payment->save();

        if (request()->redirectTo == 'soa') {
            return redirect()->route('reports.receiptDetail', $collectionTransaction->source->id)->withStatus("Payment was added!");
        } else {
            return redirect()->route('payments.receipt', [$customer->id, $payment->id])->withStatus("Payment was added!");
        }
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
