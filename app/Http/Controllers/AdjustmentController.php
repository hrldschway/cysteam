<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdjustmentRequest;
use App\Models\Adjustment;
use App\Models\Cart;
use App\Models\Customer;
use Illuminate\Http\Request;

class AdjustmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $adjustments = Adjustment::orderByDesc('created_at')->paginate();

        return view('adjustment.index', compact('adjustments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Customer $customer, Cart $cart)
    {
        return view('adjustment.create', compact('customer', 'cart'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AdjustmentRequest $request, Customer $customer)
    {
        $adjustment = new Adjustment();
        $adjustment->transaction_id = $request->transaction_id;
        $adjustment->partner_id = $request->partner_id;

        if ($request->transaction_type == 'Cart') {
            $adjustment->transaction_type = 'App\Models\Cart';
        } elseif ($request->transaction_type == 'Purchase Order') {
            $adjustment->transaction_type = 'App\Models\PurchaseOrder';
        }

        if ($request->partner_type == 'Customer') {
            $adjustment->partner_type = 'App\Models\Customer';
        } elseif ($request->partner_type == 'Supplier') {
            $adjustment->partner_type = 'App\Models\Supplier';
        }

        $adjustment->save();
        
        return redirect()->route('adjustments.index')->withStatus('Adjustment was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Adjustment  $adjustment
     * @return \Illuminate\Http\Response
     */
    public function show(Adjustment $adjustment)
    {
        $adjustmentRequests = $adjustment->adjustmentRequests()
            ->orderByDesc('created_at')->paginate();
            
        return view('adjustment.show', compact('adjustment', 'adjustmentRequests'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Adjustment  $adjustment
     * @return \Illuminate\Http\Response
     */
    public function edit(Adjustment $adjustment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Adjustment  $adjustment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Adjustment $adjustment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Adjustment  $adjustment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Adjustment $adjustment)
    {
        //
    }
}
