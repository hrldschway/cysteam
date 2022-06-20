<?php

namespace App\Models\Presenters;

trait CashAdvanceTransactionPresenter
{
    public function getPaidAmountAttribute()
    {
        return $this->payslips()->select('payslip_id')
            ->whereHas('payroll', function ($query) {
                $query->where('is_submitted', true);
            })->get()->sum('pivot.amount');
    }

    public function getBalanceAmountAttribute()
    {
        return $this->amount - $this->paid_amount;
    }
}
