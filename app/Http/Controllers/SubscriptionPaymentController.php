<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPayment;

class SubscriptionPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('subscription_payments.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SubscriptionPayment  $subscriptionPayment
     * @return \Illuminate\Http\Response
     */
    public function show(SubscriptionPayment $subscriptionPayment)
    {
        return view('subscription_payments.show', compact('subscriptionPayment'));
    }
}
