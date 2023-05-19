<?php

namespace App\Http\Livewire\Expenses;

use App\Models\Employee;
use App\Models\Expense;
use App\Models\Supplier;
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
        'selectedFilter' => ['except' => 'All']
    ];

    public $search;

    public $sortBy = 'all';

    public $selectedFilter = 'All';

    public $startDateRange;

    public $endDateRange;

    public $isModal = false;

    public $expenseId;

    public $selectedEmployee;

    public $selectedSupplier;

    public $employees;

    public $suppliers;

    public $employee_id, $supplier_id, $reference, $particulars, $expense_at, $is_paid = 0;
    public $isButtonEnabled = true;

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
    
    protected $validationAttributes = [
        'employee_id' => 'employee',
        'supplier_id' => 'supplier'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }
    
    public function updateSearch()
    {
        $this->resetPage();
    }
    
    public function getEmployees()
    {
        $this->dispatchBrowserEvent('load-employees');
    }

    public function getSuppliers()
    {
        $this->dispatchBrowserEvent('load-suppliers');
    }

    private function resetForm()
    {
        $this->reset([
            'employee_id',
            'supplier_id',
            'reference',
            'particulars',
            'expense_at',
            'is_paid',
            'expenseId',
            'isButtonEnabled',
            'selectedEmployee',
            'selectedSupplier',
            'employees',
            'suppliers'
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();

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

        $this->isModal = false;    
    }

    public function confirm($expenseId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['expenseId' => $expenseId]);
    }
    
    public function confirmDelete($expenseId)
    {
        session()->flash('message', 'Expense was deleted!');

        Expense::find($expenseId)->delete();
    }
    
    public function openEditModal($expenseId)
    {
        $this->reset('isButtonEnabled');

        $expense = Expense::find($expenseId);
        $this->expenseId = $expenseId;

        $this->employee_id = $expense->employee_id;
        $this->supplier_id = $expense->supplier_id;
        $this->reference = $expense->reference;
        $this->particulars = $expense->particulars;
        $this->expense_at = $expense->expense_at;
        $this->is_paid = $expense->is_paid;

        $employee = Employee::find($expense->employee->id);
        $this->selectedEmployee = $employee->full_name;

        $supplier = Supplier::find($expense->supplier->id);
        $this->selectedSupplier = $supplier->name;

        $this->isModal = true;
    }

    public function store()
    {
        $this->validate();
        
        if (!$this->isButtonEnabled) {
            return;
        }

        $expense = Expense::updateOrCreate(['id' => $this->expenseId], [
            'employee_id' => $this->employee_id,
            'supplier_id' => $this->supplier_id,
            'reference'   => $this->reference,
            'particulars' => $this->particulars,
            'expense_at'  => $this->expense_at,
            'is_paid'     => $this->is_paid,
            'user_id'     => auth()->user()->id
        ]);

        session()->flash('message', $this->expenseId ? 'Expense was updated.' : 'Expense was created.');
        
        $this->isButtonEnabled = false;
        
        $this->closeCreateModal();

        return redirect()->route('expenses.show', $expense->id);
    }
    
    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $expenses = Expense::searchExpenses($this->search)
            ->when($this->startDateRange && $this->endDateRange, function($query) {
                $query->whereDate('expense_at', '>=', $this->startDateRange)
                    ->whereDate('expense_at', '<=', $this->endDateRange);
            })->when($this->sortBy == 'desc' || $this->sortBy == 'asc', function($query) {
                $query->orderBy('expense_at', $this->sortBy);
            })->when($this->selectedFilter == 'submitted', function($query){
                $query->where('is_submitted', 1);
            })->when($this->selectedFilter == 'notSubmitted', function($query) {
                $query->where('is_submitted', 0);})
            ->orderByDesc('id')->paginate();

        $submitted = Expense::where('is_submitted', true)->count();

        $notSubmitted = Expense::where('is_submitted', false)->count();

        return view('livewire.expenses.index', compact('expenses', 'submitted', 'notSubmitted'));
    }
}
