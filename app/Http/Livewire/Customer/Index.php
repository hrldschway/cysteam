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

    public $searchCustomer;

    public $customerCategory = 'All';

    public function render(Request $request)
    {
        $customerCategories = CustomerCategory::whereHas('customers')->get();

        $customers = Customer::searchCustomers($request->get('searchCustomer'))
            ->when($this->customerCategory != 'All', function($query) {
                $query->where('customer_category_id', $this->customerCategory);
            })->orderByDesc('created_at')->paginate();

        return view('livewire.customer.index', compact('customers', 'customerCategories'));
    }
}
