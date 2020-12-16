<?php

namespace App\Http\Controllers;

use App\Enums\ExpenseCategory;
use App\Http\Requests\ExpenseRequest;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $totalExpenses = Expense::sum('amount');

        $expenses = Expense::where('expense_category', 'LIKE', '%' . $request->searchExpense . '%')
            ->select('expense_category')->selectRaw('SUM(amount) as amount')
            ->groupBy('expense_category')->paginate(15);

        $expenses->appends(['searchExpense' => $request->get('searchExpense')]);

        return view('expense.index', compact('expenses', 'totalExpenses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $users = User::all('id', 'name');

        $expenseCategories = ExpenseCategory::getValues();

        return view('expense.create', compact('users', 'expenseCategories'));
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

        return redirect()->route('expenses.index')->withStatus('Expense was added!');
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

    public function details($expenseCategory)
    {
        $totalExpenses = Expense::where('expense_category', $expenseCategory)->sum('amount');

        $expenses = Expense::where('expense_category', $expenseCategory)->get();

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
        $users = User::all('id', 'name');

        $expenseCategories = ExpenseCategory::getValues();

        return view('expense.edit', compact('expense', 'users', 'expenseCategories'));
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
        $expense->fill($request->validated())->save();

        return redirect()->route('expenses.index')->withStatus('Expense was updated!');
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
