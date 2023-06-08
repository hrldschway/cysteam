<?php

namespace App\Http\Livewire\Accounting\ChartOfAccounts;

use App\Enums\AccountType;
use App\Models\ChartOfAccount;
use LivewireUI\Modal\ModalComponent;

class ViewChildren extends ModalComponent
{
    public $chartOfAccountId;
    public $chartOfAccount;
    public $accountTypeTab;

    public function mount($accountTypeTab, $chartOfAccountId)
    {
        $this->accountTypeTab = $accountTypeTab;
        $this->chartOfAccountId = $chartOfAccountId;
        $this->chartOfAccount =  ChartOfAccount::find($chartOfAccountId);
        $this->initializeAccountTypeTab();
    }

    public static function modalMaxWidth(): string
    {
        return '5xl';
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

    public function treeView()
    {
        $chartOfAccounts = $this->chartOfAccount->children()
            ->where('is_archived', 0)->get();
        $tree ='<ul id="browser" class="filetree">';

        $accountTypeTab = urldecode($this->accountTypeTab);

        foreach ($chartOfAccounts as $chartOfAccount) {
            $tree .="<li class='tree-view'>
                                    <a href='/chart-of-accounts/overview?accountTypeTab=$accountTypeTab&parentId=$chartOfAccount->id' class='tree-name ml-2'>
										$chartOfAccount->code - $chartOfAccount->name
									</a>";
            if (count($chartOfAccount->children)) {
                $tree .=$this->childView($chartOfAccount);
            }
        }

        return $tree .='<ul>';
    }

    public function childView($chartOfAccount)
    {
        $html ='<ul class="margin-left-5">';
        foreach ($chartOfAccount->children as $arr) {
            if (count($arr->children)) {
                $html .= "<li class='tree-view'>
								<a href='/chart-of-accounts/overview?accountTypeTab=$this->accountTypeTab&parentId=$arr->id' class='tree-name'> 
									$arr->code - $arr->name
								</a>
							</li>";
                $html .= $this->childView($arr);
            } else {
                $html .= "<li class='tree-view'>
								<a href='/chart-of-accounts/overview?accountTypeTab=$this->accountTypeTab&parentId=$arr->id' class='tree-name'>
                                    $arr->code - $arr->name
								</a>
							</li>";
            }
        }
        $html .= "</ul>";

        return $html;
    }

    public function render()
    {
        $treeView = $this->treeView($this->chartOfAccountId);

        return view('livewire.accounting.chart-of-accounts.view-children', 
            compact('treeView'));
    }
}
