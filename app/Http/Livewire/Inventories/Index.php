<?php

namespace App\Http\Livewire\Inventories;

use App\Models\Inventory;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedBrand' => ['except' => 'All'],
        'selectedSupplier' => ['except' => 'All'],
        'selectedPurchaseOrder' => ['except' => 'All'],
        'sortBy',
        'page' => ['except' => 1],
    ];

    public $search;
    public $selectedBrand = 'All';
    public $selectedSupplier = 'All';
    public $selectedPurchaseOrder = 'All';
    public $selectedFilter = 'All';
    public $sortBy = 'quantity-desc';
    public $isFiltered = false;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedSupplier($value)
    {
        if ($value == 'All') {
            $this->isFiltered = false;
        } else {
            $this->isFiltered = true;
        }
        $this->resetPage();
    }

    public function updatedSelectedPurchaseOrder($value)
    {
        if ($value == 'All') {
            $this->isFiltered = false;
        } else {
            $this->isFiltered = true;
        }
        $this->resetPage();
    }

    public function fetchData()
    {
        $arr = explode('-', $this->sortBy);
        $order = $arr[0];
        $sort = $arr[1];

        $data = Inventory::when($order == 'quantity', function ($query) use ($sort) {
                $query->orderBy('quantity', $sort);
            })
            ->when($order == 'item', function ($query) use ($sort) {
                $query->join('items', 'items.id', '=', 'inventories.item_id')
                    ->orderBy('items.name', $sort);
            })
            ->searchItems($this->search)
            ->when($this->selectedBrand != 'All', function ($query) {
                $query->whereHas('item', function ($query) {
                    $query->whereHas('brand', function ($query) {
                        $query->whereId($this->selectedBrand);
                    });
                });
            })
            ->when($this->selectedFilter == 'zero-cost', function($query) {
                $query->where('purchase_price', '==', 0);
            })
            ->where('quantity', '>', 0)
            ->select(
                'item_id',
                DB::raw('SUM(CASE WHEN purchase_price > 0 THEN purchase_price * quantity ELSE 0 END) / SUM(CASE WHEN purchase_price > 0 THEN quantity ELSE 0 END) as average_cost'),
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(CASE WHEN purchase_price > 0 THEN quantity ELSE 0 END) as with_cost_quantity')
            )
            ->groupBy('item_id')
            ->paginate();

        return $data;
    }

    public function fetchFilteredData()
    {
        $arr = explode('-', $this->sortBy);
        $order = $arr[0];
        $sort = $arr[1];

        $data = Inventory::when($order == 'quantity', function ($query) use ($sort) {
                $query->orderBy('quantity', $sort);
            })
            ->when($order == 'item', function ($query) use ($sort) {
                $query->join('items', 'items.id', '=', 'inventories.item_id')
                    ->orderBy('items.name', $sort);
            })
            ->searchItems($this->search)
            ->when($this->selectedBrand != 'All', function ($query) {
                $query->whereHas('item', function($query) {
                    $query->whereHas('brand', function($query) {
                            $query->whereId($this->selectedBrand);
                    });
                });
            })
            ->when($this->selectedFilter == 'zero-cost', function($query) {
                $query->where('purchase_price', '==', 0);
            })
            ->when($this->selectedSupplier != 'All', function ($query) {
                $query->whereHas('purchaseOrderItem', function ($query) {
                    $query->whereHas('purchaseOrder', function ($query) {
                        $query->where('supplier_id', $this->selectedSupplier);
                    });
                });
            })
            ->when($this->selectedPurchaseOrder != 'All', function ($query) {
                $query->whereHas('purchaseOrderItem', function ($query) {
                    $query->where('purchase_order_id', $this->selectedPurchaseOrder);
                });
            })
            ->where('quantity', '>', 0)
            ->paginate();

        return $data;
    }

    public function render()
    {
        $inventories = $this->isFiltered ? $this->fetchFilteredData() : $this->fetchData();

        return view('livewire.inventories.index', 
            compact('inventories'));
    }
}
