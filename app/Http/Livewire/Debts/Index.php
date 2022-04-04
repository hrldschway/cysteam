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

    public $customer_id, $user_id, $amount_due, $due_date_at, $remarks;

    protected function rules()
    {
        return [
            'customer_id' => ['required'],
            'amount_due' => ['numeric', 'required', 'gt:0'],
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
            'amount_due',
            'due_date_at',
            'remarks',
            'debtId'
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
        if ($this->customer_id) {
            $this->dispatchBrowserEvent('reset-selected-customer');
            $this->resetValidation();
        }

        $this->resetForm();
        $this->getCustomers();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;

        // if ($this->customer_id) {
        //     $this->dispatchBrowserEvent('reset-selected-customer');
        // }
        
        $this->getCustomerFilter();
        // $this->dispatchBrowserEvent('reset-customer-filter');
        $this->emit('reset-customer-filter');
        $this->emit('reset-selected-customer');
    }
    
    public function store()
    {
        $validated = $this->validate();
        
        $customer = Customer::find($validated['customer_id']);
        $outstandingBalance = $customer->collection
            ? $customer->collection->balance + floatval($validated['amount_due']) + floatval($validated['amount_due'])
            : floatval($validated['amount_due']);


        if ( $outstandingBalance > floatval($customer->credit_limit)) {
            $this->addError('amount_due', "Customer exceeds credit limit of " . number_format($customer->credit_limit));
            return;
        }

       Debt::updateOrCreate([
            'id' => $this->debtId,
            'customer_id' => $customer->id,
            'amount_due' => $validated['amount_due'],
            'due_date_at' => $validated['due_date_at'],
            'remarks' => $validated['remarks'],
            'user_id' => auth()->user()->id,
        ]);

        session()->flash('message', $this->debtId ? 'Debt was updated.' : 'Debt was created.');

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
        $selectedCustomer = $this->selectedCustomer;

        $debts = Debt::when($this->search, function($query) {
                $query->where('amount_due', $this->search);
            })->when($selectedCustomer != 'All', function($query) use($selectedCustomer) {
                $query->whereHas('customer', function($query) use($selectedCustomer) {
                    $query->where('id', $selectedCustomer);
                });
            })->orderBy('created_at')->paginate();

        return view('livewire.debts.index', compact('debts'));
    }
}
