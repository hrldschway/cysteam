<?php

namespace App\Http\Livewire\Collection\CustomerGroups;

use App\Traits\AccountReceivableTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Details extends Component
{
    use WithPagination, AccountReceivableTrait;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $customerGroupId;

    public function mount($customerGroupId)
    {
        $this->customerGroupId = $customerGroupId;
    }

    public function fetchData()
    {
        $data = $this->accountReceivablesOverview($this->search, null, null, $this->customerGroupId);
        return $data;
    }

    public function render()
    {
        $customerGroupReceivables = $this->fetchData();

        return view('livewire.collection.customer-groups.details', 
            compact('customerGroupReceivables'));
    }
}
