<?php

namespace App\Http\Livewire\SavingsAccounts;

use App\Models\SavingsAccounts;
use Livewire\Component;

class SavingsAccountDetails extends Component
{
    public $accountId;
    public $account;
    public $recentTransactions = [];

    protected $listeners = [
        'refreshAccount' => 'loadAccountData'
    ];

    public function mount($accountId)
    {
        $this->accountId = $accountId;
        $this->loadAccountData();
    }

    public function loadAccountData()
    {
        $this->account = SavingsAccounts::with('accountType', 'borrower')->findOrFail($this->accountId);
        
        $this->recentTransactions = $this->account->transactions()
            ->with('user')
            ->orderBy('transaction_date', 'desc')
            ->take(10)
            ->get();
    }

    public function render()
    {
        return view('livewire.savings-accounts.savings-account-details');
    }
}
