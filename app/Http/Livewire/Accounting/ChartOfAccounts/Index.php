<?php

namespace App\Http\Livewire\Accounting\ChartOfAccounts;

use App\Enums\AccountType;
use App\Models\ChartOfAccount;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'accountTypeTab' => ['except' => 'All Accounts'],
        'parentId' => ['except' => null]
    ];

    public $page = 1;
    public $search;
    public $parentId = null;
    public $accountTypeTab = 'All Accounts';

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'confirmLock',
            'confirmArchive',
            'confirmUnarchive'
        ];
    }

    public function changeTabDisplay($accountType, $parentId = null)
    {
        $this->page = 1;
        $this->parentId = $parentId;
        $this->accountTypeTab = $accountType;
    }

    public function fetchData()
    {
        $accountType = $this->accountTypeTab;
        if ($this->accountTypeTab == AccountType::INCOME || $this->accountTypeTab == AccountType::EXPENSES) {
            $accountType = AccountType::EQUITY;
        }

        switch ($this->accountTypeTab) {
            case 'All Accounts':
                $chartOfAccounts = ChartOfAccount::whereNotNull('parent_id')
                    ->searchChartOfAccounts($this->search)
                        ->where('is_archived', 0);
                break;

            case 'Archive':
                $chartOfAccounts = ChartOfAccount::whereNotNull('parent_id')
                    ->searchChartOfAccounts($this->search)
                        ->where('is_archived', true);
                break;
            
            default:
                $chartOfAccounts = ChartOfAccount::where('parent_id', $this->parentId)
                    ->searchChartOfAccounts($this->search)->where('account_type', $accountType)
                        ->where('is_archived', 0);
                break;
        }

        $results = $chartOfAccounts->paginate();

        return $results;
    }

    public function archive(ChartOfAccount $chartOfAccount)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'toast' => false,
            'title' => 'Archive this Chart of Account?',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'confirmArchive',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Archive',
            'reverseButtons' => true,
            'data' => ['chartOfAccount' => $chartOfAccount->id]
        ]);
    }

    public function confirmArchive($data)
    {
        if ($chartOfAccount = ChartOfAccount::find(Arr::get($data, 'data.chartOfAccount'))) {
            $chartOfAccount->is_archived = true;
            $chartOfAccount->save();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Chart of account is archived.',
            ]);
        }
    }

    public function unarchive(ChartOfAccount $chartOfAccount)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'toast' => false,
            'title' => 'Unarchive this Chart of Account?',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'confirmUnarchive',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Unarchive',
            'reverseButtons' => true,
            'data' => ['chartOfAccount' => $chartOfAccount->id]
        ]);
    }

    public function confirmUnarchive($data)
    {
        if ($chartOfAccount = ChartOfAccount::find(Arr::get($data, 'data.chartOfAccount'))) {
            $chartOfAccount->is_archived = false;
            $chartOfAccount->save();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Chart of account is unarchived.',
            ]);
        }
    }

    public function viewCoa($parentId)
    {
        $this->page = 1;
        $selectedCoa = ChartOfAccount::find($parentId);

        switch ($selectedCoa->account_type) {
            case AccountType::ASSETS:
                    $this->accountTypeTab = AccountType::ASSETS;
                break;
            case AccountType::LIABILITIES:
                    $this->accountTypeTab = AccountType::LIABILITIES;
                break;
            case AccountType::EQUITY:
                    $parents = $this->fetchParentsData($parentId); 
                    $equityAccountType = $parents->contains('parent_id', 8);
                    $incomeAccountType = $parents->contains('parent_id', 9);
                    $expenseAccountType = $parents->contains('parent_id', 10);

                    if ($equityAccountType || $selectedCoa->id == 8) {
                        $this->accountTypeTab = AccountType::EQUITY;
                    }

                    if ($incomeAccountType || $selectedCoa->id == 9) {
                        $this->accountTypeTab = AccountType::INCOME;
                    }

                    if ($expenseAccountType || $selectedCoa->id == 10) {
                        $this->accountTypeTab = AccountType::EXPENSES;
                    }
                break;
        }

        $this->parentId = $parentId;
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

    public function render()
    {
        $chartOfAccounts = $this->fetchData();
        $parents = $this->fetchParentsData($this->parentId);

        return view('livewire.accounting.chart-of-accounts.index', 
            compact('chartOfAccounts', 'parents'));
    }
}
