<?php

namespace App\Http\Livewire\Item;

use App\Models\AdjustmentRequestItem;
use App\Models\CartItem;
use App\Models\GeneralInventory;
use App\Models\Inventory;
use App\Models\InventoryCountDiscrepancy;
use App\Models\InventoryWithdrawalItem;
use App\Models\Item;
use App\Models\ReceiptEntry;
use App\Models\Refund;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class InventoryFlowIndex extends Component
{
    use LivewireAlert;
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $pageName = 'inventoryFlowPage';
    protected $queryString = [
        'selectedSource' => ['except' => 'All']
    ];

    public $itemId, $search, $selectedSource = 'All';
    public $generalInventorySources = [
        'Adjustment Request Item' => AdjustmentRequestItem::class,
        'Cart Item' => CartItem::class,
        'Inventory' => Inventory::class,
        'Inventory Count Discrepancy' => InventoryCountDiscrepancy::class,
        'Inventory Withdrawal Item' => InventoryWithdrawalItem::class,
        'Receipt Entry' => ReceiptEntry::class,
        'Refund' => Refund::class
    ];

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }

    protected function updatedSelectedSource()
    {
        $this->reset('inventoryFlowPage');
    }

    protected function getItemGeneralInventories()
    {
        return GeneralInventory::where('item_id', $this->itemId)
            ->when(in_array($this->selectedSource, $this->generalInventorySources), function ($query) {
                $query->where('source_type', $this->selectedSource);
            })->orderByDesc('id')->paginate();
    }

    public function render()
    {
        $item = Item::find($this->itemId);
        $generalInventories = $this->getItemGeneralInventories();
        return view('livewire.item.inventory-flow-index', compact(
            'generalInventories',
            'item'
        ));
    }
}
