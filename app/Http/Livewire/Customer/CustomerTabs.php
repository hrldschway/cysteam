<?php

namespace App\Http\Livewire\Customer;

use App\Models\Customer;
use Livewire\Component;

class CustomerTabs extends Component
{
    protected $queryString = [
        'search' => ['except' => ''],
        'customerTab' => ['except' => 'transactions'],
    ];

    public $search;
    public $customer;
    public $customerTab = 'transactions';

    public function mount($customerId)
    {
        $this->customer = Customer::find($customerId);
    }

    public function updated($propertyName)
    {
        if ($propertyName === 'search') {
            $this->emit('searchUpdated', $this->search);
        }
    }

    public function changeTabDisplay($value)
    {
        $this->customerTab = $value;
        $this->dispatchBrowserEvent('wallet-transaction-selects');
    }

    public function render()
    {
        return view('livewire.customer.customer-tabs');
    }
}
