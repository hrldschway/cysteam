<?php

namespace App\Http\Livewire\PurchaseRequestItems;

use App\Models\Inventory;
use App\Models\InventoryAdjustment;
use App\Models\Item;
use App\Models\SupplierItem;
use App\Services\CartItemInventoryService;
use App\Services\InventoryWithdrawalService;
use Carbon\Carbon;
use LivewireUI\Modal\ModalComponent;

class ItemDetails extends ModalComponent
{
    public $item;

    public function mount($itemId)
    {
        $this->item = Item::find($itemId);
    }
    
    public static function modalMaxWidth(): string
    {
        return '9xl';
    }

    public function close()
    {
        $this->closeModal();
    }

    public function render()
    {
        $supplierItem = SupplierItem::whereItemId($this->item->id)->orderBy('price')->first();

        $itemSizes = $supplierItem->item->sizes;
        $itemInsights = (new CartItemInventoryService())->itemInsights($this->item->id);
        $itemInventories = Inventory::whereItemId($this->item->id)
            ->orderByDesc('purchase_date')->take(5)->get();
        $expiryWatchers = Inventory::whereItemId($this->item->id)
            ->where('expiration_at', '>=', Carbon::today())
            ->orderByDesc('expiration_at')->take(5)->get();
        $inventoryAdjustments = InventoryAdjustment::whereItemId($this->item->id)
            ->orderByDesc('date')->take(5)->get();
        $inventoryWithdrawalItemInsights = (new InventoryWithdrawalService())->inventoryWithdrawalItemInsights($this->item->id);

        return view('livewire.purchase-request-items.item-details', 
            compact(
                'itemSizes',
                'itemInsights',
                'itemInventories',
                'expiryWatchers',
                'inventoryAdjustments',
                'inventoryWithdrawalItemInsights'
            )
        );
    }
}
