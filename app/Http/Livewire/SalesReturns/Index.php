<?php

namespace App\Http\Livewire\SalesReturns;

use App\Models\Customer;
use App\Models\SalesReturn;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $salesReturnId;

    public $customer_id, $date_at, $reference_number;

    public $customers;

    public $selectedCustomer;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'customer_id' => ['required'],
            'date_at' => ['date', 'required'],
            'reference_number' => ['nullable']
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
            'date_at',
            'reference_number',
            'salesReturnId',
            'customers',
            'isButtonEnabled',
            'selectedCustomer'
        ]);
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

        if ($this->customer_id) {
            $this->dispatchBrowserEvent('reset-selected-customer');
        }

        $this->resetForm();
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $salesReturn = SalesReturn::updateOrCreate(['id' => $this->salesReturnId],[
            'customer_id' => $validated['customer_id'],
            'reference_number' => $validated['reference_number'],
        ]);

        $salesReturn->date_at = $this->date_at;
        $salesReturn->save();

        session()->flash('message', $this->salesReturnId ? 'Sales Return was updated.' : 'Sales Return was created.');

        $this->isButtonEnabled = false;

        $this->closeCreateModal();
    }

    public function openEditModal($salesReturnId)
    {
        $this->reset('isButtonEnabled');

        $salesReturn = SalesReturn::find($salesReturnId);
        $this->salesReturnId = $salesReturnId;

        $this->customer_id = $salesReturn->customer_id;
        $this->date_at = Carbon::parse($salesReturn->date_at)->format('Y-m-d');
        $this->reference_number = $salesReturn->reference_number;

        $customer = $salesReturn->customer;
        $this->selectedCustomer = $customer->company;
        $this->getCustomers();

        $this->isModal = true;
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function confirmDelete($salesReturnId)
    {
        session()->flash('message', 'Sales Return was deleted!');

        SalesReturn::find($salesReturnId)->delete();
    }

    public function confirm($salesReturnId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['salesReturnId' => $salesReturnId]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $salesReturns = SalesReturn::when($this->search, function ($query) {
            $query->whereHas('customer', function ($query) {
                $query->searchCustomers($this->search);
            });
        })->orderBy('id', 'DESC')->paginate();

        return view('livewire.sales-returns.index', compact('salesReturns'));
    }
}
