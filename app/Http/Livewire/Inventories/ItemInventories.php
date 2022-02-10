<?php

namespace App\Http\Livewire\Inventories;

use App\Models\Item;
use App\Models\Inventory;
use Livewire\Component;
use Livewire\WithPagination;

class ItemInventories extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'sortBy' => ['except' => 'none'],
    ];

    public $itemId;
    public $search;

    public $sortBy = 'none';
    public $selectedCostFilter = 'All';

    public $inventoryId;
    public $isModal = false;
    public $purchase_price;

    protected function rules()
    {       
        return [
            'purchase_price' => ['required', 'numeric'],
        ];
    }

    private function resetForm()
    {
        $this->reset([
            'purchase_price'
        ]);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function openEditModal(Inventory $inventory)
    {
        $this->inventoryId = $inventory->id;

        $this->purchase_price = $inventory->purchase_price;

        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
        $this->resetForm();
    }

    public function store()
    {   
        $validated = $this->validate();
        
        Inventory::updateOrCreate(['id' => $this->inventoryId], [
            'purchase_price' => $this->purchase_price,
        ]);

        session()->flash('message', 'purchase price was updated!');

        $this->resetForm();
        
        $this->closeCreateModal();

    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function getInventories($item)
    {
        $inventories = $item->inventories()->relatedInventoriesOfItem($this->search, $this->sortBy);

        if ($this->selectedCostFilter != 'All') {
            $inventories->where('purchase_price', 0);
        }

        return $inventories->paginate();
    }

    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }

    public function render()
    {
        $item = Item::find($this->itemId);
        $inventories = $this->getInventories($item);

        return view('livewire.inventories.item-inventories', compact('item', 'inventories'));
    }
}
