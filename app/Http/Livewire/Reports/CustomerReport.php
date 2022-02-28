<?php

namespace App\Http\Livewire\Reports;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerReport extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $selectedSupplier = 'All';

    public $selectedSalesperson = 'All';
    
    public $filter;

    public $startDate;

    public $endDate;

    public $search;

    public function updatingSearch()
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

        $suppliers = Supplier::where('is_principal', 1)->get();

        $customers = DB::table('customers')
                    ->selectRaw('customers.id,
                        customers.company,
                        customers.personnel_name,
                        customers.extension_name,
                        sum(cart_items.total_amount) as total_gross_sales')
                    ->join('carts', 'carts.customer_id', '=', 'customers.id')
                    ->join('cart_items', 'cart_items.cart_id', '=', 'carts.id')
                    ->whereDate('carts.receipt_date', '>=', $this->startDate)
                    ->whereDate('carts.receipt_date', '<=', $this->endDate)
                    ->where(function ($query) {
                        $query->when($this->search, function ($query) {
                            $query->where('personnel_name', 'LIKE', '%' . $this->search . '%')
                                ->orWhere('company', 'LIKE', '%' . $this->search . '%')
                                ->orWhere('extension_name', 'LIKE', '%' . $this->search . '%');
                        });
                    })->when($this->selectedSupplier != 'All', function ($query) {
                        $query->join('supplier_items', 'supplier_items.item_id', '=', 'cart_items.item_id')
                            ->where('supplier_items.supplier_id', $this->selectedSupplier);
                    })->when($this->selectedSalesperson != 'All', function ($query) {
                            $query->join('users', 'users.id', '=', 'carts.salesman_id')
                                ->where('users.id', $this->selectedSalesperson);
                    })->groupBy('cart_items.cart_id',
                        'customers.id',
                        'customers.company',
                        'customers.personnel_name',
                        'customers.extension_name')
                    ->orderBy('customers.company')
                    ->paginate();

        return view('livewire.reports.customer-report', compact('suppliers', 'customers', 'salespersons'));
    }
}
