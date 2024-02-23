<?php

namespace App\Http\Livewire\Item\Suppliers;

use App\Models\Item;
use App\Models\SupplierItem;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $item;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'detachSupplier'
        ];
    }

    public function mount($itemId)
    {
        $this->item = Item::find($itemId);
    }

    public function updatedSearch($value)
    {
        $this->resetPage();
    }

    public function detach(SupplierItem $supplierItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Detach Item Supplier',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachSupplier',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Detach',
            'reverseButtons' => true,
            'data' => ['supplierItem' => $supplierItem->id]
        ]);
    }

    public function detachSupplier($data)
    {
        if ($supplierItem = supplierItem::find(Arr::get($data, 'data.supplierItem'))) {
            $supplierItem->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The item supplier was successfully detached.',
            ]);
        }
    }

    public function render()
    {
        $supplierItems = $this->item->supplierItems()
            ->searchSupplierItems($this->search)
                ->orderByDesc('id')
                    ->paginate();

        return view('livewire.item.suppliers.index', 
            compact('supplierItems'));
    }
}
