<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseDistributionRequest;
use App\Models\ChartOfAccount;
use App\Models\Expense;
use App\Models\ExpenseDistribution;
use App\Models\Payable;
use App\Traits\PayableTransactionTrait;
use Illuminate\Http\Request;

class ExpenseDistributionController extends Controller
{
    use PayableTransactionTrait;
    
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

        if (!$expense->supplier->payable) {
            $payable = new Payable();
            $payable->partner_type = get_class($expense->supplier);
            $payable->partner_id = $expense->supplier->id;
            $payable->balance = 0;
            $payable->last_payment = 0;
            $payable->last_payment_at = null;
            $payable->save();
        }

        $this->createPayableTransaction($expenseDistribution, $expenseDistribution->expense->supplier->payable->id, $expenseDistribution->amount, 'add');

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
