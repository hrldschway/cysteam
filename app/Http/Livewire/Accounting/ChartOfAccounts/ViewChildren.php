<?php

namespace App\Http\Livewire\Accounting\ChartOfAccounts;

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
    }

    public static function modalMaxWidth(): string
    {
        return '5xl';
    }

    public function treeView()
    {
        $chartOfAccounts = $this->chartOfAccount->children()
            ->where('is_archived', 0)->get();
        $tree ='<ul id="browser" class="filetree">';

        foreach ($chartOfAccounts as $chartOfAccount) {
            $tree .="<li class='tree-view'>
                                    <a href='/chart-of-accounts/overview?accountTypeTab=$this->accountTypeTab&parentId=$chartOfAccount->id' class='tree-name ml-2'>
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
