<?php

namespace App\Http\Controllers;

use App\Enums\PaymentType;
use App\Enums\WalletTransactionType;
use App\Http\Requests\PaymentRequest;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Payment;
use App\Traits\WalletTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    use WalletTrait;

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
        $amount = $request->amount;

        if ($request->wallet_amount && $customer->wallet && $customer->wallet->balance > $request->amount) {
            Validator::make($request->all(), [
                'wallet_amount' => ['nullable', 'numeric', 'min:0', 'lte:' . $customer->wallet->balance],
            ])->validate();

            $amount = $request->amount + $request->wallet_amount;
        }
        
        $payment = new Payment($request->validated());
        $payment->amount = $amount;

        if ($amount > $collectionTransaction->balance) {
            $payment->amount = $collectionTransaction->balance;
        }

        if ($amount >= $collectionTransaction->balance) {
            $payment->is_full = 1;
        }

        $payment->date = Carbon::createFromFormat('m/d/Y', $request->date);
        $payment->customer_id = $customer->id;
        $payment->user_id = auth()->user()->id;
        $payment->save();

        if ($request->wallet_amount) {
            $this->transaction($payment, $customer, WalletTransactionType::LESS(), $request->wallet_amount);
        }

        if (request()->redirectTo == 'soa') {
            return redirect()->route('collections.transactions', $collection->customer->id)->withStatus("Payment was added!");
        } else {
            return redirect()->route('payments.receipt', [$customer->id, $payment->id])->withStatus("Payment was added!");
        }
    }

    public function receipt(Customer $customer, Payment $payment)
    {
        return view('payment.receipt', compact('customer', 'payment'));
    }

    public function transactions(Customer $customer)
    {
        return view('payment.transaction', compact('customer'));
    }

    public function repayment(Collection $collection, CollectionTransaction $collectionTransaction)
    {
        $paymentTypes = PaymentType::getValues();

        return view('payment.repayment', compact('collection', 'collectionTransaction', 'paymentTypes'));
    }

    public function penaltyPayment(Collection $collection, CollectionTransaction $collectionTransaction)
    {
        return view('payment.penalty_form', compact('collection', 'collectionTransaction'));
    }
}
