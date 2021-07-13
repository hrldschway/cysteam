<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseDistributionRequest;
use App\Models\ChartOfAccount;
use App\Models\Expense;
use App\Models\ExpenseDistribution;
use Illuminate\Http\Request;

class ExpenseDistributionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Expense $expense)
    {
        $expenseCategories = ChartOfAccount::all();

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

        return redirect()->route('expenses.show', $expense)->withStatus('Expense distribution was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ExpenseDistribution  $expenseDistribution
     * @return \Illuminate\Http\Response
     */
    public function show(ExpenseDistribution $expenseDistribution)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ExpenseDistribution  $expenseDistribution
     * @return \Illuminate\Http\Response
     */
    public function edit(ExpenseDistribution $expenseDistribution)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ExpenseDistribution  $expenseDistribution
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ExpenseDistribution $expenseDistribution)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ExpenseDistribution  $expenseDistribution
     * @return \Illuminate\Http\Response
     */
    public function destroy(ExpenseDistribution $expenseDistribution)
    {
        //
    }
}
