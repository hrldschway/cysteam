<?php

namespace App\Http\Livewire\Reports\Details;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerReportDetails extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1]
    ];

    public $search;
    public $customerId, $start, $end, $supplierId, $salesPersonId;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount($customerId, $start, $end, $supplierId, $salesPersonId)
    {
        $this->customerId = $customerId;
        $this->start = $start;
        $this->end = $end;
        $this->supplierId = $supplierId;
        $this->salesPersonId = $salesPersonId;
    }

    public function render()
    {
        $items = DB::table('items')
            ->selectRaw('items.id,
                items.name,
                SUM(cart_items.quantity) as total_quantity,
                cart_items.price,
                SUM(cart_items.discount) as total_discount,
                SUM(cart_items.total_amount) as total_gross_sales')
            ->join('cart_items', 'cart_items.item_id', '=', 'items.id')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->join('customers', 'customers.id', '=', 'carts.customer_id')
            ->where('customers.id', $this->customerId)
            ->whereDate('carts.receipt_date', '>=', $this->start)
            ->whereDate('carts.receipt_date', '<=', $this->end)
            ->when($this->search, function ($query) {
                $query->where('items.name', 'LIKE', '%' . $this->search . '%');
            })->when($this->supplierId != 'All', function ($query) {
                $query->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
                    ->where('supplier_items.supplier_id', $this->supplierId);
            })->when($this->salesPersonId != 'All', function ($query) {
                    $query->join('users', 'users.id', '=', 'carts.salesman_id')
                        ->where('users.id', $this->salesPersonId);
            })->groupBy(
                'cart_items.price',
                'items.id',
                'items.name',
            )->orderBy('items.name')
            ->paginate();

        return view('livewire.reports.details.customer-report-details', compact('items'));
    }
}
