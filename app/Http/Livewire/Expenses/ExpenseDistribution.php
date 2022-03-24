<?php

namespace App\Http\Livewire\Expenses;

use App\Models\AccountTitle;
use App\Models\Expense;
use App\Models\ExpenseDistribution as ModelsExpenseDistribution;
use Livewire\Component;
use Livewire\WithPagination;

class ExpenseDistribution extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $expenseId;

    public $search;

    public $isModal = false;

    public $expenseDistributionId;

    public $selectedAccountTitle;

    public $accountTitles;

    public $expense_id, $account_title_id, $particulars, $amount;

    protected function rules()
    {       
        return [
            'account_title_id' => ['required'],
            'particulars' => ['nullable'],
            'amount' => ['numeric', 'required', 'gt:0']
        ];
    }

    protected $validationAttributes = [
        'expense_id' => 'expense',
        'account_title_id' => 'expense distribution',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'expense_id',
            'account_title_id',
            'particulars',
            'amount',
            'selectedAccountTitle',
            'expenseDistributionId',
            'accountTitles',
        ]);
    }

    public function getAccountTitles()
    {
        $this->dispatchBrowserEvent('load-account-titles');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getAccountTitles();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->account_title_id) {
            $this->dispatchBrowserEvent('reset-selected-account-title');
        }

        $this->isModal = false;
        $this->resetForm();
    }

    public function openEditModal($expenseDistributionId)
    {
        $expenseDistribution = ModelsExpenseDistribution::find($expenseDistributionId);
        $this->expenseDistributionId = $expenseDistributionId;

        $this->expense_id = $expenseDistribution->expense_id;
        $this->account_title_id = $expenseDistribution->account_title_id;
        $this->particulars = $expenseDistribution->particulars;
        $this->amount = $expenseDistribution->amount;

        $accountTitle = AccountTitle::find($expenseDistribution->accountTitle->id);
        $this->selectedAccountTitle = $accountTitle->name;

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

        ModelsExpenseDistribution::updateOrCreate(['id' => $this->expenseDistributionId], [
            'expense_id' => $this->expenseId,
            'account_title_id' => $validated['account_title_id'],
            'particulars' => $validated['particulars'],
            'amount' => $validated['amount'],
        ]);

        session()->flash('message', $this->expenseDistributionId ? 'Expense Distribution was updated.' : 'Expense Distribution was created.');

        $this->closeCreateModal();
    }

    public function confirmDelete($expenseDistributionId)
    {
        session()->flash('message', 'Expense Distribution was deleted!');

        ModelsExpenseDistribution::find($expenseDistributionId)->delete();
    }

    public function confirmDeleteExpenseDistribution($expenseDistributionId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteExpenseDistribution', ['expenseDistributionId' => $expenseDistributionId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($expenseId)
    {
        $this->expenseId = $expenseId;
    }

    public function render()
    {
        $expense = Expense::find($this->expenseId);

        $expenseDistributions = $expense->expenseDistributions()->searchExpenseDistributions($this->search)->paginate();

        return view('livewire.expenses.expense-distribution', compact('expense', 'expenseDistributions'));
    }
}
