<?php

namespace App\Http\Livewire\PurchaseOrderItems;

use App\Models\PurchaseOrderItem;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $search = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'sortBy' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc']
    ];

    public function sortByColumn($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = PurchaseOrderItem::with('purchaseOrder.supplier', 'item');

        if ($this->search) {
            $query->whereHas('purchaseOrder', function ($q) {
                $q->where('purchase_order_no', 'like', '%' . $this->search . '%');
            })->orWhereHas('item', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            })->orWhereHas('purchaseOrder.supplier', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            });
        }

        $purchaseOrderItems = $query->orderBy($this->sortBy, $this->sortDirection)->paginate();

        return view('livewire.purchase-order-items.index', compact('purchaseOrderItems'));
    }
}
