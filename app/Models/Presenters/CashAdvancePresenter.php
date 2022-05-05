<?php

namespace App\Models\Presenters;

trait CashAdvancePresenter
{
    public function getBalanceAmountAttribute()
    {
        return $this->cashAdvanceTransactions()->select('id', 'amount')
            ->get()->sum('balance_amount');
    }
}
