<?php

namespace App\Http\Controllers;

use App\Enums\TypeOfExpense;
use App\Http\Requests\ExpenseRequest;
use App\Models\AccountTitle;
use App\Models\Disbursement;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\ExpenseDistribution;
use App\Models\Supplier;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Traits\PayableTransactionTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExpenseController extends Controller
{
    use PayableTransactionTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $expenses = Expense::all();

        return $expenses->isEmpty() ? view('expense.empty') : view('expense.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($payable = null)
    {
        $payable = Payable::find($payable);

        $employees = Employee::all();

        $expenseTypes = TypeOfExpense::getValues();

        $suppliers = Supplier::all();

        return view('expense.create', compact('payable', 'employees', 'expenseTypes', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\ExpenseRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ExpenseRequest $request)
    {
        $expense = new Expense($request->validated());
        $expense->user_id = auth()->user()->id;

        $expense->expense_at = Carbon::createFromFormat('m/d/Y', $request->expense_at);

        $expense->save();

        return redirect()->route('expenses.show', $expense->id)->withStatus('Expense was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Expense  $expense
     * @return \Illuminate\Http\Response
     */
    public function show(Expense $expense)
    {
        $accountTitles = AccountTitle::all();

        return view('expense.show', compact('expense', 'accountTitles'));
    }

    public function details($expenseCategory, $date = 'today')
    {
        $totalExpenses = Expense::where('expense_category', $expenseCategory)->filterByDate($date)->sum('amount');

        $expenses = Expense::where('expense_category', $expenseCategory)->filterByDate($date)->get();

        return view('expense.expenseDetails', compact('expenses', 'totalExpenses'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Expense  $expense
     * @return \Illuminate\Http\Response
     */
    public function edit(Expense $expense, $payable = null)
    {
        $payable = Payable::find($payable);

        $employees = Employee::all();

        $expenseTypes = TypeOfExpense::getValues();

        $suppliers = Supplier::all();

        return view('expense.edit', compact('expense', 'payable', 'expenseTypes', 'employees', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\ExpenseRequest  $request
     * @param  \App\Models\Expense  $expense
     * @return \Illuminate\Http\Response
     */
    public function update(ExpenseRequest $request, Expense $expense)
    {
        $expense->fill($request->validated());

        $expense->expense_at = Carbon::createFromFormat('m/d/Y', $request->expense_at);

        $expense->save();

        return request()->truckingId
            ? redirect()->route('truckings.show', request()->truckingId)->withStatus('Expense was updated!')
            : redirect()->route('expenses.index')->withStatus('Expense was updated!');
    }

    public function submit(Expense $expense)
    {
        if ($expense->is_submitted) {
            return redirect()->route('expenses.show', $expense->id)->withStatus('This is already submitted.');
        }

        $this->createPayableTransaction($expense, $expense->supplier->payable->id, $expense->amount, 'add');

        if ($expense->is_paid) {
            $payable = Payable::find($expense->supplier->payable->id);
            $payableTransaction = PayableTransaction::where('payable_id', $payable->id)
                                    ->where('source_type', get_class($expense))
                                    ->where('source_id', $expense->id)
                                    ->first();

            if ($payableTransaction) {
                $disbursement = new Disbursement();
                $disbursement->partner_type = $payable->partner_type;
                $disbursement->partner_id = $payable->partner_id;
                $disbursement->user_id = auth()->user()->id;
                $disbursement->payable_transaction_id = $payableTransaction->id;
                $disbursement->amount = $expense->amount;
                $disbursement->save();

                $this->createPayableTransaction($disbursement, $payable->id, $disbursement->amount, 'payment', null, null, $payableTransaction->id);
            }
        }

        $expense->is_submitted = 1;
        $expense->save();

        foreach($expense->expenseDistributions as $expenseDistribution) {
            $expenseDistribution->expense_at = $expense->expense_at;
            $expenseDistribution->save();
        }

        return redirect()->route('expenses.show', $expense->id)->withStatus('Success!');
    }

    public function markAsPaid(Expense $expense)
    {
        if ($expense->is_paid) {
            return redirect()->route('expenses.show', $expense->id)->withStatus('This is already marked as paid.');
        }

        $expense->is_paid = true;
        $expense->save();
        
        return redirect()->route('expenses.show', $expense->id)->withStatus('Marked as paid!');
    }

    public function suppliers(Request $request)
    {
        $suppliers = Supplier::query();

        $suppliers->select('id')
            ->selectRaw('name as text');

        if ($request->search) {
            $suppliers->where('name', 'LIKE', '%' . $request->search . '%');
        }
        
        $suppliers = $suppliers->paginate(5);

        return response()->json([
            'results' => $suppliers->items(),
            'hasMorePages' => $suppliers->hasMorePages()
        ]);
    }

    public function accountTitles(Request $request)
    {
        $accountTitles = AccountTitle::query();

        $accountTitles->select('id')
            ->selectRaw('name as text');

        if ($request->search) {
            $accountTitles->where('name', 'LIKE', '%' . $request->search . '%');
        }
        
        $accountTitles = $accountTitles->paginate(5);

        return response()->json([
            'results' => $accountTitles->items(),
            'hasMorePages' => $accountTitles->hasMorePages()
        ]);
    }

    public function saveExpenseDistribution(Request $request, Expense $expense)
    {
        $rules = [
            'particulars.*' => 'required|string',
            'description.*' => 'required|string',
            'quantity.*' => 'required|numeric',
            'unitPrice.*' => 'required|numeric',
            'account.*' => 'required|string',
            'amount.*' => 'required|numeric',
        ];

        $messages = [
            'particulars.*.required' => 'Item is required.',
            'description.*.required' => 'Description is required.',
            'quantity.*.required' => 'Quantity is required.',
            'quantity.*.numeric' => 'Quantity must be a number.',
            'unitPrice.*.required' => 'Unit Price is required.',
            'unitPrice.*.numeric' => 'Unit Price must be a number.',
            'account.*.required' => 'Account is required.',
            'amount.*.required' => 'Amount is required.',
            'amount.*.numeric' => 'Amount must be a number.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            dd('test');
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        foreach ($data as $item) {
            $expenseDistribution = new ExpenseDistribution();
            $expenseDistribution->expense_id = $expense->id;
            $expenseDistribution->particulars = $item['particulars'];
            $expenseDistribution->description = $item['description'];
            $expenseDistribution->quantity = $item['quantity'];
            $expenseDistribution->unit_price = $item['unitPrice'];
            $expenseDistribution->account_title_id = $item['account'];
            $expenseDistribution->amount = $item['amount'];
            $expenseDistribution->expense_at = $expense->expense_at;
            $expenseDistribution->save();
        } 

        return redirect()->route('expenses.show', compact('expense'));
    }
}
