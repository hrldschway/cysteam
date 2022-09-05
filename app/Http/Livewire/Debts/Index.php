<?php

namespace App\Http\Livewire\Debts;

use App\Models\Customer;
use App\Models\Debt;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCustomer' => ['except' => 'All'],
        'page' => ['except' => 1],
    ];

    public $search;

    public $selectedCustomer = 'All';

    public $customers;

    public $isModal = false;

    public $debtId;

    public $customer_id, $user_id, $receipt_number, $amount_due, $due_date_at, $remarks;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'customer_id' => ['required'],
            'receipt_number' => ['nullable'],
            'amount_due' => ['numeric', 'nullable', 'gt:0'],
            'due_date_at' => ['date', 'required'],
            'remarks' => ['nullable']
        ];
    }

    protected $validationAttributes = [
        'customer_id' => 'customer'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedCustomer()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->reset([
            'customer_id',
            'receipt_number',
            'amount_due',
            'due_date_at',
            'remarks',
            'debtId',
            'isButtonEnabled',
        ]);
    }
    
    public function getCustomerFilter()
    {
        $this->customers = Customer::whereHas('debts')->get();
    }

    public function getCustomers()
    {
        $this->dispatchBrowserEvent('load-customers');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getCustomers();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
        
        $this->getCustomerFilter();
        
        $this->emit('reset-customer-filter');
        $this->emit('reset-selected-customer');
    }
    
    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

       Debt::updateOrCreate([
            'id' => $this->debtId,
            'customer_id' => $validated['customer_id'],
            'receipt_number' => $validated['receipt_number'],
            'amount_due' => $validated['amount_due'] ?? 0,
            'due_date_at' => $validated['due_date_at'],
            'remarks' => $validated['remarks'],
            'user_id' => auth()->user()->id,
        ]);

        session()->flash('message', $this->debtId ? 'Debt was updated.' : 'Debt was created.');

        $this->isButtonEnabled = false;
        
        $this->closeCreateModal();
    }
    
    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount()
    {
        $this->getCustomerFilter();
    }

    public function render()
    {
        $customerCount = Customer::whereHas('debts', function ($query) {
            $query->where('is_submitted', 0);
        })->count();

        $selectedCustomer = $this->selectedCustomer;

        $debts = Debt::where('is_submitted', 0)->when($this->search, function($query) {
                $query->where('amount_due', $this->search);
            })->when($selectedCustomer != 'All', function($query) use($selectedCustomer) {
                $query->whereHas('customer', function($query) use($selectedCustomer) {
                    $query->where('id', $selectedCustomer);
                });
            })->orderByDesc('created_at')->paginate();

        return view('livewire.debts.index', compact('debts', 'customerCount'));
    }
}
