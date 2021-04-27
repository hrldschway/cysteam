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
