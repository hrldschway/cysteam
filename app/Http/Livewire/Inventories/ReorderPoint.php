<?php

namespace App\Http\Livewire\Inventories;

use App\Models\Inventory;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class ReorderPoint extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'sort'
    ];

    public $search;
    public $sort = '<=-asc';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSort()
    {
        $this->resetPage();
    }

    public function filteredReorderPointItems()
    {
        $arr = explode('-', $this->sort);
        $order = $arr[0];
        $sort = $arr[1];

        $query = Inventory::searchItems($this->search)
            ->whereHas('item', function ($query) {
                $query->where('reorder_point', '>', 0);
            })
            ->with('item')
            ->leftJoin('items', 'inventories.item_id', '=', 'items.id')
            ->whereRaw('quantity ' . $order . ' items.reorder_point')
            ->orderBy('quantity', $sort)
            ->paginate();

        return $query;
    }

    public function render()
    {
        $reorderPointItems = $this->filteredReorderPointItems();

        return view(
            'livewire.inventories.reorder-point',
            compact('reorderPointItems')
        );
    }
}
