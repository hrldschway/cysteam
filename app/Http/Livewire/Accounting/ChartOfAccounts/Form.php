<?php

namespace App\Http\Livewire\Accounting\ChartOfAccounts;

use App\Enums\AccountType;
use App\Models\ChartOfAccount;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $account_type;
    public $name;
    public $description;
    public $accountTypeTab;
    public $parentId;
    public $parent;
    public $isChildLess = false;

    protected function rules()
    {
        return [
            'account_type' => ['bail', 'required'],
            'name' => ['bail', 'required'],
            'description' => ['bail', 'nullable'],
        ];
    }

    public function mount($accountTypeTab, $parentId = null)
    {
        $this->accountTypeTab = $accountTypeTab;
        $this->parentId = $parentId;

        $this->initializeChildlessAccount();
    }

    public function initializeChildlessAccount()
	{
		$this->parent = ChartOfAccount::find($this->parentId);
		if ($this->parent && $this->parent->children->count() == 0) {
			$this->isChildLess = true;
			$this->account_type = $this->parent->id;
		}
	}


    public static function modalMaxWidth(): string
    {
        return '5xl';
    }

    public function save()
    {
        $this->validate();

        $parentCoa = ChartOfAccount::find($this->account_type);

        $chartOfAccount = new ChartOfAccount();
        $chartOfAccount->parent_id = $parentCoa->id;
        $chartOfAccount->account_type = $parentCoa->account_type;
        $chartOfAccount->name = $this->name;
        $chartOfAccount->description = $this->description;
        $chartOfAccount->code = $parentCoa->code . '-' . str_pad(1, 2, '0', STR_PAD_LEFT);
        
        if ($parentCoa->children->isNotEmpty()) {
            $previousChartOfAccount = $parentCoa->children()->latest()->first();
            $code = explode('-', $previousChartOfAccount->code);
            
            $chartOfAccount->code = $parentCoa->code . '-' . str_pad(intval(last($code)) + 1, 2, '0', STR_PAD_LEFT);
        }
        
        $chartOfAccount->save();

        $this->closeModal();
        $this->emitTo('accounting.chart-of-accounts.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Chart of account created successfully.',
        ]);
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

    public function fetchData()
    {
        $parentIds = $this->getParentIds($this->account_type);
        $parents = ChartOfAccount::whereIn('id', $parentIds)->get();

        $selectedCoa = ChartOfAccount::find($this->account_type);
        if (!$selectedCoa) {
            $selectedCoa = new ChartOfAccount();
        }

        $parents->push($selectedCoa);

        $parents = $parents->map(function ($parent, $index) {
            $parent->number = $index + 1;
            return $parent;
        });

        return $parents;
    }

    public function render()
    {
        $assetParentAccountTypes = ChartOfAccount::where('parent_id', 1)
            ->where('account_type', AccountType::ASSETS)
                ->where('is_archived', 0)->get();
        $liabilityParentAccountTypes = ChartOfAccount::where('parent_id', 2)
            ->where('account_type', AccountType::LIABILITIES)
                ->where('is_archived', 0)->get();
        $equityParentAccountTypes = ChartOfAccount::where('parent_id', 3)
            ->where('account_type', AccountType::EQUITY)
                ->where('is_archived', 0)->get();
                
        $accountType = $this->accountTypeTab;
        if ($this->accountTypeTab == AccountType::INCOME || $this->accountTypeTab == AccountType::EXPENSES) {
            $accountType = AccountType::EQUITY;
        }

        $childrenAccountTypes = ChartOfAccount::where('parent_id', $this->parentId)
            ->where('account_type', $accountType)
                ->where('is_archived', 0)->get();

        $parents = $this->fetchData();

        return view('livewire.accounting.chart-of-accounts.form', 
            compact(
                'assetParentAccountTypes',
                'liabilityParentAccountTypes',
                'equityParentAccountTypes',
                'childrenAccountTypes',
                'parents'
            ));
    }
}
