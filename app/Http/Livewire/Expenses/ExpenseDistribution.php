<?php

namespace App\Http\Livewire\Expenses;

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

    public $expense_id, $account_title_id, 
            $particulars, $amount, $quantity, $description,
            $unit_price;
    public $isButtonEnabled = true;

    protected function rules()
    {       
        return [
            'account_title_id' => ['bail', 'required'],
            'particulars' => ['bail', 'required'],
            'description' => ['bail', 'nullable'],
            'quantity' => ['bail', 'numeric', 'required', 'gt:0'],
            'unit_price' => ['bail', 'numeric', 'required', 'gt:0'],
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
    
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedQuantity()
    {
        $this->calculateAmount();
    }

    public function updatedUnitPrice()
    {
        $this->calculateAmount();
    }

    public function calculateAmount()
    {
        $this->amount = $this->quantity * $this->unit_price;

        return $this->amount;
    }

    private function resetForm()
    {
        $this->reset([
            'expense_id',
            'account_title_id',
            'particulars',
            'description',
            'quantity',
            'unit_price',
            'amount',
            'selectedAccountTitle',
            'expenseDistributionId',
            'accountTitles',
            'isButtonEnabled',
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
    }
    
    public function confirmDeleteExpenseDistribution($expenseDistributionId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteExpenseDistribution', ['expenseDistributionId' => $expenseDistributionId]);
    }

    public function confirmDelete($expenseDistributionId)
    {
        session()->flash('message', 'Expense Distribution was deleted!');

        ModelsExpenseDistribution::find($expenseDistributionId)->delete();
    }
    
    public function store()
    {
        $validated = $this->validate();
        
        if (!$this->isButtonEnabled) {
            return;
        }

        ModelsExpenseDistribution::updateOrCreate(['id' => $this->expenseDistributionId], [
            'expense_id' => $this->expenseId,
            'account_title_id' => $validated['account_title_id'],
            'particulars' => $validated['particulars'],
            'description' => $validated['description'],
            'quantity' => $validated['quantity'],
            'unit_price' => $validated['unit_price'],
            'amount' => $this->amount,
        ]);

        session()->flash('message', $this->expenseDistributionId ? 'Expense Distribution was updated.' : 'Expense Distribution was created.');
        
        $this->isButtonEnabled = false;

        $this->closeCreateModal();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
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
