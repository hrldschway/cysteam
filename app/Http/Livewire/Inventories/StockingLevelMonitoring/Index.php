<?php

namespace App\Http\Livewire\Inventories\StockingLevelMonitoring;

use App\Models\Item;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedSupplier' => ['except' => 'All']
    ];

    public $search;
    public $selectedSupplier = 'All';

    public function render()
    {
        $items = Item::select('items.id', 'items.name', 'items.reorder_point', DB::raw('SUM(inventories.quantity) as inventory_quantity'))
        ->leftJoin('inventories', 'items.id', '=', 'inventories.item_id')
        ->leftJoin('supplier_items', 'items.id', '=', 'supplier_items.item_id')
        ->when($this->selectedSupplier != 'All', function ($query) {
            $query->where('supplier_items.supplier_id', $this->selectedSupplier);
        })
        ->where('items.name', 'LIKE', '%' . $this->search . '%')
        ->groupBy('items.id', 'items.name', 'items.reorder_point')
        ->havingRaw('items.reorder_point >= inventory_quantity')
        ->orderByDesc('items.reorder_point')
        ->paginate();

        return view('livewire.inventories.stocking-level-monitoring.index', compact('items'));
    }
}
