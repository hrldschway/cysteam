<?php

namespace App\Http\Controllers;

use App\Http\Requests\DebtRequest;
use App\Models\Customer;
use App\Models\Debt;
use App\Models\Collection;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DebtController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $debts = Debt::whereHas('customer')->orderBy('created_at')->paginate(15);

        $customers = Customer::whereHas('debts')->get();

        $totalDebts = 0;
        foreach($customers as $customer) {
            $amount = $customer->debts->sum('amount_due');
            $totalDebts += $amount;
        }

        return view('debt.index', compact('debts', 'totalDebts', 'customers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $customers = Customer::all();

        return view('debt.create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(DebtRequest $request)
    {
        $debt = new Debt($request->validated());
        $debt->due_date_at = Carbon::createFromFormat('m/d/Y', $request->validated()['due_date_at']);

        // Todo: move to rule?
        $customer = Customer::find($debt->customer_id);
        $outstandingBalance = $customer->outstanding_balance + floatval($request->amount_due);
        if ( $outstandingBalance > floatval($customer->credit_limit)) {
            return redirect()->back()->withInput($request->input())->withError("Customer exceeds credit limit of " . number_format($customer->credit_limit));
        }

        $debt->user_id = auth()->user()->id;
        $debt->save();

        $collection = new Collection;
        $collection->customer_id = $debt->customer_id;
        $collection->collect_id = $debt->id;
        $collection->collect_type = get_class($debt);
        $collection->due_date_at = $debt->due_date_at;
        $collection->save();
        
        // Todo: redirect to collection receipt
        return redirect()->route('collections.transaction', $customer->id)->withStatus("Debt was added!");
    }
}
