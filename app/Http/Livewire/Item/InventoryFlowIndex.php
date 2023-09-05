<?php

namespace App\Http\Livewire\Item;

use App\Models\AdjustmentRequestItem;
use App\Models\CartItem;
use App\Models\GeneralInventory;
use App\Models\Inventory;
use App\Models\InventoryCountDiscrepancy;
use App\Models\InventoryWithdrawalItem;
use App\Models\ReceiptEntry;
use App\Models\Refund;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class InventoryFlowIndex extends Component
{
    use LivewireAlert;
    use CustomWithPagination;

    public $itemId, $search, $selectedSource;
    protected $pageName = 'inventoryFlowPage';
    protected $paginationTheme = 'bootstrap';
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
        return [];
    }

    protected function updatedSelectedSource()
    {
        $this->reset('inventoryFlowPage');
    }

    protected function getItemGeneralInventories()
    {
        return $generalInventories = GeneralInventory::where('item_id', $this->itemId)
            ->when(in_array($this->selectedSource, $this->generalInventorySources), function ($query) {
                $query->where('source_type', $this->selectedSource);
            })->latest()->paginate();
    }

    public function render()
    {
        $generalInventories = $this->getItemGeneralInventories();
        return view('livewire.item.inventory-flow-index', compact(
            'generalInventories'
        ));
    }
}
