<?php

namespace App\Http\Livewire\Bank;

use App\Enums\AccountType;
use App\Models\Bank;
use App\Models\BankTransaction;
use App\Models\ChartOfAccount;
use Livewire\Component;

class Details extends Component
{
    public $bank;
    public $displayPinNumber = false;
    public $accountTypeTab;
    public $chartOfAccount;

    public function mount($bankId)
    {
        $this->bank = Bank::find($bankId);
    }

    public function viewCoa($chartOfAccountId)
    {
        $this->chartOfAccount = ChartOfAccount::find($chartOfAccountId);
        $this->initializeAccountTypeTab();
    }

    public function initializeAccountTypeTab()
    {
        switch ($this->chartOfAccount->account_type) {
            case AccountType::ASSETS:
                    $this->accountTypeTab = AccountType::ASSETS;
                break;
            case AccountType::LIABILITIES:
                    $this->accountTypeTab = AccountType::LIABILITIES;
                break;
            case AccountType::EQUITY:
                    $parents = $this->fetchParentsData($this->chartOfAccount->id); 
                    $equityAccountType = $parents->contains('parent_id', 8);
                    $incomeAccountType = $parents->contains('parent_id', 9);
                    $expenseAccountType = $parents->contains('parent_id', 10);

                    if ($equityAccountType || $this->chartOfAccount->id == 8) {
                        $this->accountTypeTab = AccountType::EQUITY;
                    }

                    if ($incomeAccountType || $this->chartOfAccount->id == 9) {
                        $this->accountTypeTab = AccountType::INCOME;
                    }

                    if ($expenseAccountType || $this->chartOfAccount->id == 10) {
                        $this->accountTypeTab = AccountType::EXPENSES;
                    }
                break;
        }

        return redirect('/chart-of-accounts/overview?accountTypeTab=' . $this->accountTypeTab . '&parentId=' . $this->chartOfAccount->id);
        
    }

    public function fetchParentsData($parentId)
    {
        $parentIds = $this->getParentIds($parentId);
        $parents = ChartOfAccount::whereIn('id', $parentIds)
            ->whereNotNull('parent_id')->get();

        $selectedCoa = ChartOfAccount::find($parentId);

        if ($selectedCoa && !is_null($selectedCoa->parent_id)) {
            return $parents->push($selectedCoa);
        }

        return $parents;

    }

    public function getParentIds($accountId, $parentIds = [])
    {
        $account = ChartOfAccount::find($accountId);
        if ($account) {
            $parentIds[] = $account->parent_id;
            if ($account->parent_id !== null) {
                return $this->getParentIds($account->parent_id, $parentIds);
            }
        }
        return collect($parentIds)->reverse();
    }

    public function getListeners()
    {
        return [
            'refreshBankTransaction' => '$refresh', 
            'deleteTransaction' => '$refresh'
        ];
    }

    public function showPinNumber()
    {
        $this->displayPinNumber = !$this->displayPinNumber;
    }

    public function render()
    {
		$bankTransactions = $this->bank->bankTransactions()->get();
		$creditTransactions = collect($bankTransactions)->where('type', 'credit');
        $debitTransactions = collect($bankTransactions)->where('type', 'debit');
        $creditTotal = $creditTransactions->sum('amount');
        $debitTotal = $debitTransactions->sum('amount');
        $balance = $creditTotal - $debitTotal;

        return view('livewire.bank.details', compact('balance'));
    }
}
