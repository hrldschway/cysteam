<?php

namespace App\Http\Livewire\Reports\SalesBy;

use App\Enums\CartState;
use App\Models\Customer;
use App\Models\CustomerCategory as CustomerCategoryModel;
use App\Models\Supplier;
use App\Models\User;
use Livewire\WithPagination;
use Livewire\Component;

class CustomerCategory extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $sortBy = 'name';

    public $startDate;

    public $endDate;

    public $filter;

    public $selectedSalesperson = 'All';

    public $selectedPrincipal = 0;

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
                    ->whereDate('receipt_date', '>=', $this->startDate)
                    ->whereDate('receipt_date', '<=', $this->endDate)
                    ->when($this->selectedSalesperson != 'All', function ($query) {
                        $query->whereHas('salesman', function ($query) {
                            $query->where('name', $this->selectedSalesperson);
                        });
                    })->when($this->selectedPrincipal != 0, function ($query) {
                        $query->whereHas('cartItems', function ($query) {
                            $query->whereHas('item', function ($query) {
                                $query->whereHas('supplierItems', function ($query) {
                                    $query->where('supplier_id', $this->selectedPrincipal);
                                });
                            });
                        });
                    })->sum('gross_profit');
            }

            if ($selectedCustomerCategory && $selectedCustomerCategory->customers->isNotEmpty()) {
                $customers = $selectedCustomerCategory->customers();
            } else {
                $customers = Customer::whereDoesntHave('customerCategory');
            }

            $totalCustomers = $customers->whereHas('customerCarts', function ($query) {
                $query->where('state', CartState::COMPLETED)
                    ->whereDate('receipt_date', '>=', $this->startDate)
                    ->whereDate('receipt_date', '<=', $this->endDate)
                    ->when($this->selectedSalesperson != 'All', function ($query) {
                        $query->whereHas('salesman', function ($query) {
                            $query->where('name', $this->selectedSalesperson);
                        });
                    })->when($this->selectedPrincipal != 0, function ($query) {
                        $query->whereHas('cartItems', function ($query) {
                            $query->whereHas('item', function ($query) {
                                $query->whereHas('supplierItems', function ($query) {
                                    $query->where('supplier_id', $this->selectedPrincipal);
                                });
                            });
                        });
                    });
            })->count();

            $categories->push([
                'id' => $customerCategoryId,
                'name' => object_get($selectedCustomerCategory, 'category', 'None'),
                'sales' => $totalSales,
                'total_customers' => $totalCustomers,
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
        $salespersons = User::all()->except(1);
        $principals = Supplier::whereHas('supplierItems')->get();

        $customerCategories = $this->getCustomerCategories();

        return view('livewire.reports.sales-by.customer-category', compact('customerCategories', 'salespersons', 'principals'));
    }
}
