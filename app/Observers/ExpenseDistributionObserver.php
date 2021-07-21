<?php

namespace App\Observers;

use App\Models\ExpenseDistribution;

class ExpenseDistributionObserver
{
    public function created(ExpenseDistribution $expenseDistribution)
    {
        $expense = $expenseDistribution->expense;
        $expense->amount = $expense->expenseDistributions->sum('amount');
        $expense->save();
    }
}
