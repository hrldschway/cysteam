<?php

namespace App\Http\Livewire\ChartOfAccounts;

use App\Enums\ChartOfAccountModule;
use App\Models\ChartOfAccount;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    
    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    public $isModal = false;

    public $chartOfAccountId;

    public $name, $account_type, $financial_statement_classification, $notes_classification, $account_number, $module;

    protected function rules()
    {

        return [
            'name' => ['bail', 'required'],
            'account_type' => ['bail', 'required'],
            'financial_statement_classification' => ['bail', 'required'],
            'notes_classification' => ['bail', 'required'],
            'account_number' => ['bail', 'required'],
            'module' => ['bail', 'nullable']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->name = '';
        $this->account_type = '';
        $this->financial_statement_classification = '';
        $this->notes_classification = '';
        $this->account_number = '';
        $this->module = '';
    }

    public function store()
    {
        $this->validate();

        $chartOfAccounts = ChartOfAccount::all();

        if ($chartOfAccounts->contains('module', ChartOfAccountModule::PURCHASE_ORDER)
        && $this->validate()['module'] == ChartOfAccountModule::PURCHASE_ORDER) {
            $this->addError('module', 'The chart of account for purchase order already exists!');
            return;
        }

        ChartOfAccount::updateOrCreate(['id' => $this->chartOfAccountId], [
            'name' => $this->name,
            'account_type' => $this->account_type,
            'financial_statement_classification' => $this->financial_statement_classification,
            'notes_classification' => $this->notes_classification,
            'account_number' => $this->account_number,
            'module' => $this->module,
        ]);

        session()->flash('message', $this->chartOfAccountId ? 'Chart of account was updated.' : 'Chart of account was created.');
        
        $this->closeCreateModal();

    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->module) {
            $this->dispatchBrowserEvent('reset-selected-module');
        }

        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($chartOfAccountId)
    {
        $chartOfAccount = ChartOfAccount::find($chartOfAccountId);
        $this->chartOfAccountId = $chartOfAccountId;

        $this->name = $chartOfAccount->name;
        $this->account_type = $chartOfAccount->account_type;
        $this->financial_statement_classification = $chartOfAccount->financial_statement_classification;
        $this->notes_classification = $chartOfAccount->notes_classification;
        $this->account_number = $chartOfAccount->account_number;
        $this->module = $chartOfAccount->module;

        $this->isModal = true;
    }

    public function confirmDelete($chartOfAccountId)
    {
        session()->flash('message', 'Chart of account was deleted!');

        ChartOfAccount::find($chartOfAccountId)->delete();
    }

    public function confirm($chartOfAccountId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['chartOfAccountId' => $chartOfAccountId]);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }
    public function render()
    {
        $modules = ChartOfAccountModule::getValues();

        $chartOfAccounts = ChartOfAccount::SearchChartOfAccounts($this->search)->latest()->paginate();

        return view('livewire.chart-of-accounts.index', compact('chartOfAccounts', 'modules'));
    }
}
