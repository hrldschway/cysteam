<?php

namespace App\Http\Livewire\Collection;

use App\Models\Customer;
use Livewire\Component;

class QuickSearch extends Component
{
    protected $queryString = [
        'quickSearch' => ['except' => '']
    ];

    public $quickSearch;

    public function view($customerId)
    {
        $this->quickSearch = '';
        redirect()->route('collections.transactions', $customerId);
    }

    public function render()
    {
        $customers = Customer::searchCustomers($this->quickSearch)
            ->whereHas('collection')
            ->paginate(20);

        return view('livewire.collection.quick-search', 
            compact('customers'));
    }
}
