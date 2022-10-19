<?php

namespace App\Http\Livewire\Customer;

use App\Models\Customer;
use App\Models\CustomerCategory;
use App\Models\Municipality;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    
    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    public $customerCategory = 'All';

    public $municipality = 'All';

    public $selectedAccount;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function confirmDelete($customerId)
    {
        session()->flash('status', 'Customer was deleted!');

        Customer::find($customerId)->delete();
    }

    public function confirm($customerId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['customerId' => $customerId]);
    }

    public function render()
    {
        $customerCategories = CustomerCategory::whereHas('customers')->get();

        $municipalities = Municipality::whereHas('customers')->get();

        $customers = Customer::searchCustomers($this->search)
            ->when($this->customerCategory != 'All', function($query) {
                $query->where('customer_category_id', $this->customerCategory);
            })->when($this->municipality != 'All', function($query) {
                $query->where('municipality_id', $this->municipality);
            })->when($this->selectedAccount == 'isKeyAccount', function($query){
                $query->where('is_key_account', 1);
            })->when($this->selectedAccount == 'isLocalAccount', function($query) {
                $query->where('is_key_account', 0);
            })->orderByDesc('created_at')->paginate(15);

        return view('livewire.customer.index', compact('customers', 'customerCategories', 'municipalities'));
    }
}
