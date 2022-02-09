<?php

namespace App\Traits;

use App\Enums\ItemHistoryType;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\ItemHistory;
use Illuminate\Support\Arr;

trait ItemHistoryTrait
{
    public function generateItemPriceHistory(Item $item, $previousPrice, $updatedPrice)
    {
        if ($updatedPrice && ($previousPrice != $updatedPrice)) {
            $itemHistory = new ItemHistory();
            $itemHistory->user_id = auth()->user()->id;
            $itemHistory->item_id = $item->id;
            $itemHistory->inventory_id = null;
            $itemHistory->type = ItemHistoryType::PRICE;
            $itemHistory->amount = $updatedPrice;
            $itemHistory->save();
        }
    }

    public function generateItemPurchasePriceHistory(Inventory $inventory, $previousPurchasePrice, $updatedPurchasePrice)
    {
        if ($updatedPurchasePrice && ($previousPurchasePrice != $updatedPurchasePrice)) {
            $itemHistory = new ItemHistory();
            $itemHistory->user_id = auth()->user()->id;
            $itemHistory->item_id = $inventory->item_id;
            $itemHistory->inventory_id = $inventory->id;
            $itemHistory->type = ItemHistoryType::COST;
            $itemHistory->amount = $updatedPurchasePrice;
            $itemHistory->save();
        }
    }
}
