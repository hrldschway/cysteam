<?php

namespace App\Http\Livewire\LoanFunds\Transactions;

use App\Models\LoanFund;
use App\Models\LoanFundTransaction;
use Livewire\Component;

class Index extends Component
{
    public $loanFund;

    public function mount($loanFundId)
    {
        $this->loanFund = LoanFund::find($loanFundId);
    }

    public function render()
    {
        $transactions = LoanFundTransaction::where('loan_fund_id', $this->loanFund->id)
            ->orderByDesc('id')
            ->paginate();

        return view('livewire.loan-funds.transactions.index', 
            compact('transactions'));
    }
}
