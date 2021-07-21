<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdjustmentRequest;
use App\Models\Adjustment;
use App\Models\Cart;
use App\Models\Customer;
use App\Traits\ItemAdjustmentTrait;
use Illuminate\Http\Request;

class AdjustmentController extends Controller
{
    use ItemAdjustmentTrait;
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $adjustments = Adjustment::searchAdjustments($request->get('search'))->orderByDesc('created_at')->paginate();
        
        $adjustments->appends(['search' => $request->get('search')]);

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
            $adjustment->transaction_type = Cart::class;
        } elseif ($request->transaction_type == 'Purchase Order') {
            $adjustment->transaction_type = PurchaseOrder::class;
        }

        if ($request->partner_type == 'Customer') {
            $adjustment->partner_type = Customer::class;
        } elseif ($request->partner_type == 'Supplier') {
            $adjustment->partner_type = Supplier::class;
        }

        $adjustment->save();

        $transaction = $adjustment->transaction;

        if($transaction && get_class($transaction) == Cart::class && $transaction->receipts()->doesntExist()) {
            $this->recalculateSales($transaction);
            $this->generateReceipt($transaction, true);
        }
        
        return redirect()->route('adjustments.show', $adjustment->id)->withStatus('Adjustment was added!');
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
            ->orderBy('created_at')->paginate();
            
        $inProgress = $adjustment->adjustmentRequests()->where('is_done', 0)->get();

        $originalAmount = $adjustment->oldest_receipt->total_sales;

        $latestAmount = $adjustment->latest_receipt->total_sales;

        return view('adjustment.show', compact('adjustment', 'adjustmentRequests', 'inProgress', 'originalAmount', 'latestAmount'));
    }
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Adjustment  $adjustment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Adjustment $adjustment)
    {
        $adjustment->delete();

        return redirect()->route('adjustments.index')->withStatus('Adjustment was deleted!');
    }
}
