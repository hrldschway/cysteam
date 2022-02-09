<?php

namespace App\Traits;

use App\Enums\ItemHistoryType;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\ItemHistory;
use Illuminate\Support\Arr;

trait ItemHistoryTrait
{
    private function getItemPriceDescription(Item $item, $isNew = false)
    {
        if ($isNew) {
            $description = 'Created a new item with price ' . money(object_get($item, 'price_with_tax', 0), 'PHP') . '.';
        } else {
            $description = 'The selling price is set from ' . applyTax(Arr::get($item->getOriginal(), 'price', 0))
                . ' to ' . money(object_get($item, 'price_with_tax', 0), 'PHP') . '.';
        }
        return $description;
    }

    private function getItemPurchasePriceDescription(Inventory $inventory, $isNew = false)
    {
        if ($isNew) {
            $description = 'Added the inventory #' . $inventory->id . ' with purchase price of '
                . money(object_get($inventory, 'purchase_price', 0), 'PHP') . '.';
        } else {
            $description = 'The purchase price of inventory #' . $inventory->id . ' is set from '
                . money(Arr::get($inventory->getOriginal(), 'purchase_price', 0), 'PHP') . ' to '
                . money(object_get($inventory, 'purchase_price', 0), 'PHP') . '.';
        }
        return $description;
    }

    public function generateItemPriceHistory(Item $item, $isNew = false)
    {
        $itemHistory = new ItemHistory();
        $itemHistory->item_id = $item->id;
        $itemHistory->inventory_id = null;
        $itemHistory->type = ItemHistoryType::PRICE;
        $itemHistory->description = $this->getItemPriceDescription($item, $isNew);
        $itemHistory->save();
    }

    public function generateItemPurchasePriceHistory(Inventory $inventory, $isNew = false)
    {
        $itemHistory = new ItemHistory();
        $itemHistory->item_id = $inventory->item_id;
        $itemHistory->inventory_id = $inventory->id;
        $itemHistory->type = ItemHistoryType::COST;
        $itemHistory->description = $this->getItemPurchasePriceDescription($inventory, $isNew);
        $itemHistory->save();
    }
}
