<?php

namespace App\Http\Controllers;

use App\Enums\TypeOfExpense;
use App\Http\Requests\ExpenseRequest;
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

        $expenseTypes = TypeOfExpense::getValues();
        $vendors = Vendor::all();

        return view('expense.create', compact('users', 'expenseTypes', 'vendors'));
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

        $expense->save();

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
        $users = User::whereHas('roles', function($query) {
            $query->where('name', '!=', 'Super Admin');
        })->orWhereDoesntHave('roles')
        ->get();

        $expenseTypes = TypeOfExpense::getValues();

        $vendors = Vendor::all();

        return view('expense.edit', compact('expense', 'users', 'expenseTypes', 'vendors'));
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
