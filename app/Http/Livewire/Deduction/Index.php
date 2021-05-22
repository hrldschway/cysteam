<?php

namespace App\Http\Livewire\Deduction;

use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public function updatedSearch()
    {
        return $this->resetPage();
    }

    public function render()
    {
        $customers = Customer::whereHas('deductions')->searchCustomers($this->search)->paginate();

        return view('livewire.deduction.index', compact('customers'));
    }
}
