<?php

namespace App\Http\Livewire\Inventories;

use App\Enums\ItemHistoryType;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Models\Item;
use App\Models\Inventory;
use App\Models\Warehouse;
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

    protected function getItemTotalInventoryQuantity()
    {
        $totalInventoryQuantity = Inventory::where('item_id', $this->itemId)
            ->selectRaw('SUM(quantity) AS total_quantity')
            ->pluck('total_quantity')->first();
        return $totalInventoryQuantity;
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function openEditModal(Inventory $inventory)
    {
        $this->resetForm();

        $this->inventoryId = $inventory->id;
        $this->purchase_price = $inventory->purchase_price;
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
    }

    public function store()
    {
        $validated = $this->validate();

        $inventory = Inventory::find($this->inventoryId);
        $inventory->purchase_price = $validated['purchase_price'];
        $inventory->save();

        event(new ItemHistoryWasGenerated(ItemHistoryType::COST(), $inventory->id, 0, $inventory->purchase_price, auth()->user()->id));

        session()->flash('message', 'Cost was updated!');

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
        $totalInventoryQuantity = $this->getItemTotalInventoryQuantity();
        $warehouses = Warehouse::whereHas('inventories', function ($query) use ($item) {
            $query->whereHas('item', function ($query) use ($item)  {
                $query->where('id', $item->id);
            });
        })->get();
        
        return view('livewire.inventories.item-inventories', 
            compact(
                'item', 
                'inventories', 
                'totalInventoryQuantity', 
                'warehouses'
            )
        );
    }
}
