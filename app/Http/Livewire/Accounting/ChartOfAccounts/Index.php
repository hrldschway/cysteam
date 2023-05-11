<?php

namespace App\Http\Livewire\Accounting\ChartOfAccounts;

use App\Enums\AccountType;
use App\Models\ChartOfAccount;
use App\Traits\CustomWithPagination;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'accountTypeTab' => ['except' => 'All Accounts']
    ];

    public $search;
    public $accountTypeTab = 'All Accounts';

    public function changeTabDisplay($value)
    {
        $this->accountTypeTab = $value;
    }

    public function fetchData()
    {
        $chartOfAccounts = ChartOfAccount::whereNotNull('parent_id')
            ->searchChartOfAccounts($this->search);
        if ($this->accountTypeTab != 'All Accounts') {
            $chartOfAccounts->where('account_type', $this->accountTypeTab);
        }

        $results = $chartOfAccounts->paginate();

        return $results;
    }

    public function render()
    {
        $accountTypes = AccountType::getValues();
        $chartOfAccounts = $this->fetchData();

        return view('livewire.accounting.chart-of-accounts.index', 
            compact('accountTypes', 'chartOfAccounts'));
    }
}
