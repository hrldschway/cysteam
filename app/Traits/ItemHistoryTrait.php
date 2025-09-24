<?php

namespace App\Traits;

use App\Enums\ItemHistoryType;
use App\Models\Inventory;
use App\Models\ItemHistory;

trait ItemHistoryTrait
{
    public function generateItemPriceHistory($itemId, $previousPrice, $updatedPrice, $userId)
    {
        if ($updatedPrice && ($previousPrice != $updatedPrice)) {
            $itemHistory = new ItemHistory();
            $itemHistory->user_id = $userId;
            $itemHistory->item_id = $itemId;
            $itemHistory->inventory_id = null;
            $itemHistory->type = ItemHistoryType::PRICE;
            $itemHistory->amount = $updatedPrice;
            $itemHistory->save();
        }
    }

    public function generateItemPurchasePriceHistory(Inventory $inventory, $previousPurchasePrice, $updatedPurchasePrice, $userId)
    {
        if ($updatedPurchasePrice && ($previousPurchasePrice != $updatedPurchasePrice)) {
            $itemHistory = new ItemHistory();
            $itemHistory->user_id = $userId;
            $itemHistory->item_id = $inventory->item_id;
            $itemHistory->inventory_id = $inventory->id;
            $itemHistory->type = ItemHistoryType::COST;
            $itemHistory->amount = $updatedPurchasePrice;
            $itemHistory->save();
        }
    }

    public function generateItemSupplierPriceHistory($itemId, $previousSupplierPrice, $updatedSupplierPrice, $userId)
    {
        if ($updatedSupplierPrice && ($previousSupplierPrice != $updatedSupplierPrice)) {
            $itemHistory = new ItemHistory();
            $itemHistory->user_id = $userId;
            $itemHistory->inventory_id = null;
            $itemHistory->item_id = $itemId;
            $itemHistory->type = ItemHistoryType::SUPPLIER;
            $itemHistory->amount = $updatedSupplierPrice;
            $itemHistory->save();
        }
    }

    public function generateItemNameHistory($itemId, $previousName, $updatedName, $userId)
    {
        if ($updatedName && ($previousName != $updatedName)) {
            $itemHistory = new ItemHistory();
            $itemHistory->user_id = $userId;
            $itemHistory->item_id = $itemId;
            $itemHistory->inventory_id = null;
            $itemHistory->type = ItemHistoryType::NAME;
            $itemHistory->item_name = $previousName;
            $itemHistory->save();
        }
    }
}
