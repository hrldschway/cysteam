<?php

namespace App\Http\Controllers;

use App\Enums\ExpenseCategory;
use App\Enums\RecurringOption;
use App\Enums\TypeOfExpense;
use App\Http\Requests\ExpenseRequest;
use App\Models\ChartOfAccount;
use App\Models\Expense;
use App\Models\User;
use App\Models\Vendor;
use App\Traits\PayableTransactionTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;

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
        return view('expense.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $users = User::whereHas('roles', function($query) {
            $query->where('name', '!=', 'Super Admin');
        })->orWhereDoesntHave('roles')
        ->get();

        $expenseCategories = ChartOfAccount::all();
        $expenseTypes = TypeOfExpense::getValues();
        $recurringOptions = RecurringOption::getValues();
        $vendors = Vendor::all();

        return view('expense.create', compact('users', 'expenseCategories', 'expenseTypes', 'recurringOptions', 'vendors'));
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

        $expense->date_expense = Carbon::createFromFormat('m/d/Y', $request->date_expense);
        
        if ($request->recurring_end_at) {
            $expense->recurring_end_at = Carbon::createFromFormat('m/d/Y', $request->recurring_end_at);
        }

        if ($request->is_taxable == 1) {
            $expense->tax_amount = $request->amount * env('TAX');
        }

        $expense->save();

        if ($expense->chartOfAccount->is_payable == 1) {
            $this->createPayableTransaction($expense, $expense->vendor->payable->id, $expense->amount);
        }

        return request()->truckingId
            ? redirect()->route('truckings.show', request()->truckingId)->withStatus('Expense was added!')
            : redirect()->route('expenses.index')->withStatus('Expense was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Expense  $expense
     * @return \Illuminate\Http\Response
     */
    public function show(Expense $expense)
    {
        return view('expense.show', compact('expense'));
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
    public function edit(Expense $expense)
    {
        $users = User::select('id', 'name')->orderBy('name')->get();

        $expenseCategories =  ChartOfAccount::all();

        $expenseTypes = TypeOfExpense::getValues();
        
        $recurringOptions = RecurringOption::getValues();

        $vendors = Vendor::all();

        return view('expense.edit', compact('expense', 'users', 'expenseCategories', 'expenseTypes', 'recurringOptions', 'vendors'));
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
        
        $expense->date_expense = Carbon::createFromFormat('m/d/Y', $request->date_expense);
        
        if ($request->recurring_end_at) {
            $expense->recurring_end_at = Carbon::createFromFormat('m/d/Y', $request->recurring_end_at);
        }

        if ($request->is_taxable == 1) {
            $expense->tax_amount = $request->amount * env('TAX');
        } elseif ($request->is_taxable == 0) {
            $expense->tax_amount = 0;
        }
        
        $expense->save();

        return request()->truckingId
            ? redirect()->route('truckings.show', request()->truckingId)->withStatus('Expense was updated!')
            : redirect()->route('expenses.index')->withStatus('Expense was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Expense  $expense
     * @return \Illuminate\Http\Response
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')->withStatus('Expense was deleted!');
    }
}
