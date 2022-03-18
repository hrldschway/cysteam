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
        'search',
        'selectedCustomer'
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

    public function getCustomers()
    {
        $this->dispatchBrowserEvent('load-customers');
    }

    public function openCreateModal()
    {
        $this->getCustomers();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->resetForm();
        $this->isModal = false;
    }

    public function store()
    {
        $validated = $this->validate();

       Debt::updateOrCreate([
            'id' => $this->debtId,
            'customer_id' => $this->customer_id,
            'amount_due' => $this->amount_due,
            'due_date_at' => $this->due_date_at,
            'remarks' => $this->remarks,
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

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        return $this->customers = Customer::whereHas('debts')->get();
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
