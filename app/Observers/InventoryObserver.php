<?php

namespace App\Observers;

use App\Enums\ItemHistoryType;
use App\Models\Inventory;
use App\Traits\ItemHistoryTrait;
use Illuminate\Support\Arr;

class InventoryObserver
{
    use ItemHistoryTrait;


    private function generateInventoryItemHistory(Inventory $inventory)
    {
        $latestInventory = Inventory::latest()->first();
        if ($latestInventory) {
            if (object_get($latestInventory, 'id', null) == $inventory->id) {
                $previousPurchasePrice = Arr::get($inventory->getOriginal(), 'purchase_price', 0);
                $updatedPurchasePrice = Arr::get($inventory->getDirty(), 'purchase_price', 0);
                $this->generateItemPurchasePriceHistory($inventory, $previousPurchasePrice, $updatedPurchasePrice);
            } else {
                $previousPurchasePrice = Arr::get($latestInventory, 'purchase_price', 0);
                $updatedPurchasePrice = Arr::get($inventory->getDirty(), 'purchase_price', 0);
                if ($previousPurchasePrice && $previousPurchasePrice != $updatedPurchasePrice) {
                    $this->generateItemPurchasePriceHistory($inventory, $previousPurchasePrice, $updatedPurchasePrice);
                }
            }
        }
    }

    public function created(Inventory $inventory)
    {
        $this->generateInventoryItemHistory($inventory);
    }

    public function updated(Inventory $inventory)
    {
        $this->generateInventoryItemHistory($inventory);
    }

    public function deleted(Inventory $inventory)
    {
        //
    }

    public function restored(Inventory $inventory)
    {
        //
    }

    public function forceDeleted(Inventory $inventory)
    {
        //
    }
}
