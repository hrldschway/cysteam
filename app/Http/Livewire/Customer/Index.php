<?php

namespace App\Http\Livewire\Customer;

use App\Models\Customer;
use App\Models\CustomerCategory;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    
    protected $paginationTheme = 'bootstrap';

    public $search;

    public $filter;

    public $customerCategory = 'All';

    public $municipality = 'All';

    public function mount()
    {
        $this->municipalities = Customer::all('municipality');
    }

    public function render()
    {
        $customerCategories = CustomerCategory::whereHas('customers')->get();
        
        $customers = Customer::searchCustomers($this->search)
            ->when($this->customerCategory != 'All', function($query) {
                $query->where('customer_category_id', $this->customerCategory);
            })
            ->when($this->municipality != 'All', function($query) {
                $query->where('municipality', $this->municipality);
            })
            ->orderByDesc('created_at')->paginate(15);

        return view('livewire.customer.index', compact('customers', 'customerCategories'));
    }
}
