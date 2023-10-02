<?php

namespace App\Http\Livewire\Supplier\Tabs\SupplierItems;

use App\Models\Supplier;
use App\Models\SupplierItem;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    public $search;
    public $supplier;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'searchUpdated' => 'updatedSearch',
            'deleteSupplierItem'
        ];
    }

    public function updatedSearch($search)
    {
        $this->search = $search;
    }

    public function mount($supplierId, $search)
    {
        $this->supplier = Supplier::find($supplierId);
        $this->search = $search;
    }

    public function delete(SupplierItem $supplierItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Supplier Item',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteSupplierItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['supplierItem' => $supplierItem->id]
        ]);
    }

    public function deleteSupplierItem($data)
    {
        if ($supplierItem = SupplierItem::find(Arr::get($data, 'data.supplierItem'))) {
            $supplierItem->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The supplier item has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $supplierItems = SupplierItem::where('supplier_id', $this->supplier->id)
            ->whereHas('item', function ($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%');
            })
            ->orderByDesc('id')->paginate();

        return view('livewire.supplier.tabs.supplier-items.index', 
            compact('supplierItems'));
    }
}
