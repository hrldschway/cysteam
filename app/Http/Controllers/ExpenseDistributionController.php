<?php

namespace App\Http\Controllers;

use App\Enums\ChartOfAccountModule;
use App\Http\Requests\ExpenseDistributionRequest;
use App\Models\ChartOfAccount;
use App\Models\Expense;
use App\Models\ExpenseDistribution;
use Illuminate\Http\Request;

class ExpenseDistributionController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Expense $expense)
    {
        $expenseCategories = ChartOfAccount::where('module', '!=', ChartOfAccountModule::PURCHASE_ORDER)->orWhereNull('module')->get();

        return view('expense_distribution.create', compact('expense', 'expenseCategories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ExpenseDistributionRequest $request, Expense $expense)
    {
        $expenseDistribution = new ExpenseDistribution($request->validated());
        $expenseDistribution->save();

        return redirect()->route('expenses.show', $expense->id)->withStatus('Expense distribution was created!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ExpenseDistribution  $expenseDistribution
     * @return \Illuminate\Http\Response
     */
    public function destroy(Expense $expense, ExpenseDistribution $expenseDistribution)
    {
        $expenseDistribution->delete();

        return redirect()->route('expenses.show', $expense->id)->withStatus('Expense distribution was deleted!');
    }
}
