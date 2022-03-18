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
        $customers = Customer::whereHas('debts')->get();

        $totalDebts = 0;

        foreach($customers as $customer) {
            $amount = $customer->debts->sum('amount_due');
            $totalDebts += $amount;
        }

        return view('debt.index', compact('totalDebts', 'customers'));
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
        $outstandingBalance = $customer->collection ? $customer->collection->balance + floatval($request->amount_due) + floatval($request->amount_due) : floatval($request->amount_due);

        if ( $outstandingBalance > floatval($customer->credit_limit)) {
            return redirect()->back()->withInput($request->input())->withError("Customer exceeds credit limit of " . number_format($customer->credit_limit));
        }

        $debt->user_id = auth()->user()->id;
        $debt->save();

        return redirect()->route('collections.transactions', $customer->id)->withStatus("Debt was added!");
    }

    public function customers(Request $request)
    {
        $customers = Customer::query();

        $customers->select('id')
        ->selectRaw("CONCAT(company, ' ', extension_name) as text");

        if ($request->search) {
            $customers->where('company', 'LIKE', '%' . $request->search . '%')
                ->orWhere('extension_name', '%' . $request->search . '%');
        }
        
        $customers = $customers->paginate(5);

        return response()->json([
            'results' => $customers->items(),
            'hasMorePages' => $customers->hasMorePages()
        ]);
    }
}
