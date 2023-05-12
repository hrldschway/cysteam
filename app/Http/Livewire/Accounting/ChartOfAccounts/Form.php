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

    protected function rules()
    {
        return [
            'account_type' => ['bail', 'required'],
            'name' => ['bail', 'required'],
        ];
    }

    public function save()
    {
        $this->validate();

        $parentCoa = ChartOfAccount::find($this->account_type);

        $chartOfAccount = new ChartOfAccount();
        $chartOfAccount->parent_id = $parentCoa->id;
        $chartOfAccount->account_type = $parentCoa->account_type;
        $chartOfAccount->name = $this->name;
        $chartOfAccount->code = $parentCoa->code . '-' . str_pad(1, 2, '0', STR_PAD_LEFT);
        
        if ($parentCoa->childrens->isNotEmpty()) {
            $previousChartOfAccount = $parentCoa->childrens()->latest()->first();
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

    public function render()
    {
        $assetParentAccountTypes = ChartOfAccount::where('parent_id', 1)
            ->where('account_type', AccountType::ASSETS)->get();
        $liabilityParentAccountTypes = ChartOfAccount::where('parent_id', 2)
            ->where('account_type', AccountType::LIABILITIES)->get();
        $equityParentAccountTypes = ChartOfAccount::where('parent_id', 3)
            ->where('account_type', AccountType::EQUITY)->get();

        return view('livewire.accounting.chart-of-accounts.form', 
            compact(
                'assetParentAccountTypes',
                'liabilityParentAccountTypes',
                'equityParentAccountTypes'
            ));
    }
}
