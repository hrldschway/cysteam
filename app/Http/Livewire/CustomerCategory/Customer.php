<?php

namespace App\Http\Livewire\CustomerCategory;

use App\Models\CustomerCategory;
use Livewire\Component;
use Livewire\WithPagination;

class Customer extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $searchQuery;

    public $customerCategoryId;

    public function mount($customerCategoryId)
    {
        $this->customerCategoryId = $customerCategoryId;
    }

    public function render()
    {
        $category = CustomerCategory::find($this->customerCategoryId);

        $customers = $category->customers($this->searchQuery)->latest()->paginate(15);

        return view('livewire.customer-category.customer', compact('customers'));
    }
}
