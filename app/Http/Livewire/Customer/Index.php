<?php

namespace App\Http\Livewire\Customer;

use App\Models\Customer;
use App\Models\CustomerCategory;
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

    public $selectedMunicipality = 'All';


    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedMunicipality()
    {
        return $this->reset('page');
    }

    public function render()
    {
        $customerCategories = CustomerCategory::whereHas('customers')->get();

        $customerMunicipalities = DB::table('customers')->select('municipality')->groupBy('municipality')->get();

        $customers = Customer::searchCustomers($this->search)
            ->when($this->customerCategory != 'All', function($query) {
                $query->where('customer_category_id', $this->customerCategory);
            })->when($this->selectedMunicipality != 'All', function($query) {
                $query->where('municipality', $this->selectedMunicipality);
            })->orderByDesc('created_at')->paginate(15);

        return view('livewire.customer.index', compact('customers', 'customerCategories', 'customerMunicipalities'));
    }
}
