<?php

namespace App\Http\Livewire\Expenses;

use App\Models\Expense;
use Illuminate\Support\Facades\Request;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'sortBy' => ['except' => 'all'],
    ];

    public $search;

    public $sortBy = 'all';

    public $startDateRange;

    public $endDateRange;

    public $isModal = false;

    public $expenseId;

    public $employee_id, $supplier_id, $reference, $particulars, $expense_at, $is_paid = 0;

    protected $validationAttributes = [
        'employee_id' => 'employee',
        'supplier_id' => 'supplier'
    ];

    public function getEmployees()
    {
        $this->dispatchBrowserEvent('load-employees');
    }

    public function getSuppliers()
    {
        $this->dispatchBrowserEvent('load-suppliers');
    }

    protected function rules()
    {
        return [
            'employee_id' => ['nullable', 'exists:employees,id'],
            'supplier_id' => ['bail', Request::capture()->method_exists == 'POST' ? ['required', 'exists:suppliers,id'] : 'nullable'],
            'reference' => ['required'],
            'particulars' => ['required'],
            'expense_at' => ['bail', 'date', 'required'],
            'is_paid' => ['bail', 'nullable', 'boolean']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->employee_id = '';
        $this->supplier_id = '';
        $this->reference = '';
        $this->particulars = '';
        $this->expense_at = '';
        $this->is_paid = '';
        $this->expenseId = '';
    }

    public function store()
    {
        $this->validate();

        Expense::updateOrCreate(['id' => $this->expenseId], [
            'employee_id' => $this->employee_id,
            'supplier_id' => $this->supplier_id,
            'reference'   => $this->reference,
            'particulars' => $this->particulars,
            'expense_at'  => $this->expense_at,
            'is_paid'     => $this->is_paid,
            'user_id'     => auth()->user()->id
        ]);

        session()->flash('message', $this->expenseId ? 'Expense was updated.' : 'Expense was created.');
        
        $this->closeCreateModal();
    }

    public function openCreateModal()
    {
        $this->getEmployees();
        $this->getSuppliers();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->supplier_id) {
            $this->dispatchBrowserEvent('reset-selected-supplier');
        }

        if ($this->employee_id) {
            $this->dispatchBrowserEvent('reset-selected-employee');
        }

        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($expenseId)
    {
        $expense = Expense::find($expenseId);
        $this->expenseId = $expenseId;

        $this->employee_id = $expense->employee_id;
        $this->supplier_id = $expense->supplier_id;
        $this->reference = $expense->reference;
        $this->particulars = $expense->particulars;
        $this->expense_at = $expense->expense_at;
        $this->is_paid = $expense->is_paid;

        $this->isModal = true;
    }

    public function confirmDelete($expenseId)
    {
        session()->flash('message', 'Expense was deleted!');

        Expense::find($expenseId)->delete();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function confirm($expenseId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['expenseId' => $expenseId]);
    }

    public function render()
    {
        $expenses = Expense::searchExpenses($this->search)
            ->when($this->startDateRange && $this->endDateRange, function($query) {
                $query->whereDate('expense_at', '>=', $this->startDateRange)
                    ->whereDate('expense_at', '<=', $this->endDateRange);
            })->when($this->sortBy == 'desc' || $this->sortBy == 'asc', function($query) {
                $query->orderBy('expense_at', $this->sortBy);
            })->orderByDesc('id')->paginate();

        return view('livewire.expenses.index', compact('expenses'));
    }
}
