<?php

namespace App\Http\Livewire\Accounting\ChartOfAccounts;

use App\Enums\AccountType;
use App\Models\ChartOfAccount;
use App\Traits\CustomWithPagination;
use Illuminate\Http\Request;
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
        'accountTypeTab' => ['except' => 'All Accounts']
    ];

    public $page = 1;
    public $search;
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

    public function changeTabDisplay($value)
    {
        $this->page = 1;
        $this->accountTypeTab = $value;
    }

    public function fetchData()
    {
        switch ($this->accountTypeTab) {
            case AccountType::ASSETS:
                $chartOfAccounts = ChartOfAccount::whereNotNull('parent_id')
                    ->searchChartOfAccounts($this->search)
                        ->where('account_type', AccountType::ASSETS)
                            ->where('is_archived', 0);
                break;

            case AccountType::LIABILITIES:
                $chartOfAccounts = ChartOfAccount::whereNotNull('parent_id')
                    ->searchChartOfAccounts($this->search)
                        ->where('account_type', AccountType::LIABILITIES)
                            ->where('is_archived', 0);
                break;

            case AccountType::EQUITY:
                $chartOfAccounts = ChartOfAccount::whereNotNull('parent_id')
                    ->searchChartOfAccounts($this->search)
                        ->where('account_type', AccountType::EQUITY)
                            ->where('is_archived', 0);
                break;

            case AccountType::INCOME:
                $chartOfAccounts = ChartOfAccount::whereNotNull('parent_id')
                    ->searchChartOfAccounts($this->search)
                        ->where('account_type', AccountType::EQUITY)
                            ->where('parent_id', 9)
                                ->where('is_archived', 0);
                break;

            case AccountType::EXPENSES:
                $chartOfAccounts = ChartOfAccount::whereNotNull('parent_id')
                    ->searchChartOfAccounts($this->search)
                        ->where('account_type', AccountType::EQUITY)
                            ->where('parent_id', 10)
                                ->where('is_archived', 0);
                break;

            case 'Archive':
                $chartOfAccounts = ChartOfAccount::whereNotNull('parent_id')
                    ->searchChartOfAccounts($this->search)
                        ->where('is_archived', true);
                break;
            
            default:
                $chartOfAccounts = ChartOfAccount::whereNotNull('parent_id')
                    ->searchChartOfAccounts($this->search)
                        ->where('is_archived', 0);
                break;
        }

        $results = $chartOfAccounts->paginate();

        return $results;
    }

    public function lock(ChartOfAccount $chartOfAccount)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'toast' => false,
            'title' => 'Lock this Chart of Account?',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'confirmLock',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Lock',
            'reverseButtons' => true,
            'data' => ['chartOfAccount' => $chartOfAccount->id]
        ]);
    }

    public function confirmLock($data)
    {
        if ($chartOfAccount = ChartOfAccount::find(Arr::get($data, 'data.chartOfAccount'))) {
            $chartOfAccount->is_locked = true;
            $chartOfAccount->save();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Chart of account is locked.',
            ]);
        }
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
            'confirmButtonText' => 'Lock',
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
            'confirmButtonText' => 'Lock',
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

    public function render()
    {
        $accountTypes = AccountType::getValues();
        $chartOfAccounts = $this->fetchData();

        return view('livewire.accounting.chart-of-accounts.index', 
            compact('accountTypes', 'chartOfAccounts'));
    }
}
