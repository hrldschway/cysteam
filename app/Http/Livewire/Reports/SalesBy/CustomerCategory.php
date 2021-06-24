<?php

namespace App\Http\Livewire\Reports\SalesBy;

use App\Enums\CartState;
use App\Models\Customer;
use App\Models\CustomerCategory as CustomerCategoryModel;
use Livewire\WithPagination;
use Livewire\Component;

class CustomerCategory extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        // 'filter' => ['except' => 'today'],
        // 'startDate',
        // 'endDate',
        // 'sortBy',
    ];

    public $search;

    public $sortBy = 'name';

    public $startDate;

    public $endDate;

    public $filter;

    protected function getCustomerCategories()
    {
        $customerCategories = Customer::select('id', 'customer_category_id')
            ->get()->groupBy('customer_category_id');
        
        $categories = collect();
        foreach($customerCategories as $customerCategoryId => $customerCategory) {
            $selectedCustomerCategory = CustomerCategoryModel::where('id', $customerCategoryId)->first();

            $totalSales = 0;

            foreach($customerCategory as $customer) {
                $totalSales += $customer->customerCarts()
                    ->where('state', CartState::COMPLETED)
                    ->whereDate('created_at', '>=', $this->startDate)
                    ->whereDate('created_at', '<=', $this->endDate)
                    ->sum('gross_profit');
            }

            $categories->push([
                'id' => $customerCategoryId,
                'name' => object_get($selectedCustomerCategory, 'category', 'None'),
                'sales' => $totalSales,
            ]);
        }
        
        $filtered = $categories;

        if($this->search) {
            $filtered = $categories->filter(function ($category) {
                return stripos($category['name'], $this->search) !== false;
            });

            $filtered->all();
        }

        if($this->sortBy == 'highest') {
            $sorted = $filtered->sortByDesc('sales');
        } elseif($this->sortBy) {
            $sorted = $filtered->sortBy('sales');
        } else {
            $sorted = $filtered->sortBy('name');
        }

        $sorted->values()->all();

        return $sorted->paginate(15);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSortBy()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->filter = request()->filter;
        $this->startDate = request()->start ? request()->start : date('Y-m-d');
        $this->endDate = request()->end ? request()->end : date('Y-m-d');
    }

    public function render()
    {
        $customerCategories = $this->getCustomerCategories();

        return view('livewire.reports.sales-by.customer-category', compact('customerCategories'));
    }
}
