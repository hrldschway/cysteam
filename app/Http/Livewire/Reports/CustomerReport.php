<?php

namespace App\Http\Livewire\Reports;

use App\Enums\CartState;
use App\Models\Salesperson;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerReport extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
        'selectedSupplier' => ['except' => 'All'],
        'selectedSalesperson' => ['except' => 'All'],
    ];

    public $search;
    public $selectedSupplier = 'All';
    public $selectedSalesperson = 'All';
    public $startDate, $endDate;


    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedSupplier()
    {
        $this->resetPage();
    }

    public function updatedSelectedSalesperson()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->startDate = request()->start ? request()->start : date('Y-m-d');
        $this->endDate = request()->end ? request()->end : date('Y-m-d');
        $this->selectedSupplier = request()->supplierId ? request()->supplierId : 'All';
        $this->selectedSalesperson = request()->salesPersonId ? request()->salesPersonId : 'All';
    }

    public function render()
    {
        $salespersons = Salesperson::all();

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
                    ->where('carts.state', CartState::COMPLETED)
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
                            $query->join('users', 'users.id', '=', 'carts.salesperson_id')
                                ->where('users.id', $this->selectedSalesperson);
                    })->groupBy(
                        'customers.id',
                        'customers.company',
                        'customers.personnel_name',
                        'customers.extension_name'
                    )->orderBy('customers.company')
                    ->paginate();

        return view('livewire.reports.customer-report', compact('suppliers', 'customers', 'salespersons'));
    }
}
